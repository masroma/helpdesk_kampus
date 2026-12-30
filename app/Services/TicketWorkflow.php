<?php

namespace App\Services;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\TicketReply;
use App\Models\User;
use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Satu-satunya tempat status tiket berubah.
 *
 * baru -> diproses -> (menunggu <-> diproses) -> selesai -> ditutup
 * Balasan pelapor atau tombol "Buka kembali" mengembalikan tiket selesai ke diproses.
 */
class TicketWorkflow
{
    /** @param array{category_id: int, subject: string, description: string, priority: string} $data */
    public function open(User $reporter, array $data): Ticket
    {
        $ticket = new Ticket($data);
        $ticket->user_id = $reporter->id;
        $ticket->last_activity_at = now();
        $ticket->save();

        return $ticket;
    }

    public function claim(Ticket $ticket, User $petugas): void
    {
        $this->change($ticket, function (Ticket $ticket) use ($petugas) {
            $this->ensure($ticket->status->isAktif(), 'Tiket ini sudah tidak aktif.');
            $this->ensure($ticket->assigned_to === null, 'Tiket ini sudah diambil petugas lain.');

            $ticket->assigned_to = $petugas->id;
            $this->startIfNew($ticket);
        });
    }

    public function reply(Ticket $ticket, User $author, string $body, bool $waitForReporter = false): TicketReply
    {
        return $this->change($ticket, function (Ticket $ticket) use ($author, $body, $waitForReporter) {
            $this->ensure($ticket->status !== TicketStatus::Ditutup, 'Tiket ini sudah ditutup.');

            $reply = $ticket->replies()->create(['user_id' => $author->id, 'body' => $body]);
            $ticket->replies_count++;

            if ($author->id === $ticket->user_id) {
                $this->reporterReplied($ticket);
            } else {
                $ticket->assigned_to ??= $author->id;
                $this->startIfNew($ticket);

                if ($waitForReporter && $ticket->status->isAktif()) {
                    $ticket->status = TicketStatus::Menunggu;
                }
            }

            return $reply;
        });
    }

    public function resolve(Ticket $ticket, User $petugas): void
    {
        $this->change($ticket, function (Ticket $ticket) use ($petugas) {
            $this->ensure($ticket->status->isAktif(), 'Tiket ini sudah tidak aktif.');

            $ticket->assigned_to ??= $petugas->id;
            $ticket->status = TicketStatus::Selesai;
            $ticket->resolved_at = now();
        });
    }

    /** @param array{category_id: int, priority: string, assigned_to?: int|null} $data */
    public function update(Ticket $ticket, array $data): void
    {
        $this->change($ticket, function (Ticket $ticket) use ($data) {
            $ticket->category_id = $data['category_id'];
            $ticket->priority = $data['priority'];

            if (array_key_exists('assigned_to', $data)) {
                $ticket->assigned_to = $data['assigned_to'];

                if ($ticket->assigned_to) {
                    $this->startIfNew($ticket);
                } elseif ($ticket->status === TicketStatus::Diproses) {
                    // Tiket yang dilepas kembali ke antrean.
                    $ticket->status = TicketStatus::Baru;
                }
            }
        });
    }

    public function reopen(Ticket $ticket): void
    {
        $this->change($ticket, function (Ticket $ticket) {
            $this->ensure(! $ticket->status->isAktif(), 'Tiket ini masih aktif.');
            $this->backToWork($ticket);
        });
    }

    public function close(Ticket $ticket): void
    {
        $this->change($ticket, function (Ticket $ticket) {
            $this->ensure($ticket->status === TicketStatus::Selesai, 'Hanya tiket selesai yang bisa ditutup.');

            $ticket->status = TicketStatus::Ditutup;
            $ticket->closed_at = now();
        });
    }

    private function reporterReplied(Ticket $ticket): void
    {
        if (in_array($ticket->status, [TicketStatus::Menunggu, TicketStatus::Selesai], true)) {
            $this->backToWork($ticket);
        }
    }

    private function backToWork(Ticket $ticket): void
    {
        $ticket->status = $ticket->assigned_to ? TicketStatus::Diproses : TicketStatus::Baru;
        $ticket->resolved_at = null;
        $ticket->closed_at = null;
    }

    private function startIfNew(Ticket $ticket): void
    {
        if ($ticket->status === TicketStatus::Baru) {
            $ticket->status = TicketStatus::Diproses;
        }
    }

    /**
     * Kunci baris tiket supaya dua orang yang bertindak bersamaan tidak saling menimpa.
     *
     * @template T
     *
     * @param  Closure(Ticket): T  $callback
     * @return T
     */
    private function change(Ticket $ticket, Closure $callback): mixed
    {
        return DB::transaction(function () use ($ticket, $callback) {
            $locked = Ticket::query()->lockForUpdate()->findOrFail($ticket->id);
            $result = $callback($locked);
            $locked->last_activity_at = now();
            $locked->save();
            $ticket->setRawAttributes($locked->getAttributes(), true);

            return $result;
        });
    }

    private function ensure(bool $condition, string $message): void
    {
        if (! $condition) {
            throw ValidationException::withMessages(['ticket' => $message]);
        }
    }
}
