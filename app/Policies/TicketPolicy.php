<?php

namespace App\Policies;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TicketPolicy
{
    /** Tiket orang lain dijawab 404 supaya nomornya tidak bisa ditebak-tebak. */
    public function view(User $user, Ticket $ticket): Response
    {
        return $user->isPetugas() || $ticket->user_id === $user->id
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    public function create(User $user): bool
    {
        return ! $user->isPetugas();
    }

    public function reply(User $user, Ticket $ticket): Response
    {
        $view = $this->view($user, $ticket);

        if ($view->denied()) {
            return $view;
        }

        return $ticket->status === TicketStatus::Ditutup
            ? Response::deny('Tiket ini sudah ditutup.')
            : Response::allow();
    }

    /** Mengambil, mengubah, menyelesaikan, dan membuka kembali tiket. */
    public function handle(User $user, Ticket $ticket): Response
    {
        if ($user->isPetugas()) {
            return Response::allow();
        }

        $view = $this->view($user, $ticket);

        return $view->denied() ? $view : Response::deny();
    }

    /** Pelapor menutup tiketnya setelah masalahnya beres. */
    public function close(User $user, Ticket $ticket): Response
    {
        $view = $this->view($user, $ticket);

        if ($view->denied()) {
            return $view;
        }

        return $ticket->user_id === $user->id ? Response::allow() : Response::deny();
    }
}
