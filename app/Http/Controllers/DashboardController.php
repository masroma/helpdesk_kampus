<?php

namespace App\Http\Controllers;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        // Satu query untuk semua angka, bukan satu query per status.
        $counts = Ticket::query()->visibleTo($user)->toBase()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $recent = Ticket::query()->visibleTo($user)
            ->latest('last_activity_at')
            ->latest('id')
            ->limit(5)
            ->get(['id', 'subject', 'status', 'last_activity_at']);

        return view('dashboard', [
            'stats' => [
                'Baru' => $counts->get(TicketStatus::Baru->value, 0),
                'Diproses' => $counts->get(TicketStatus::Diproses->value, 0),
                'Menunggu balasan' => $counts->get(TicketStatus::Menunggu->value, 0),
                'Selesai' => $counts->get(TicketStatus::Selesai->value, 0),
            ],
            'recentTickets' => $recent->map(fn (Ticket $ticket) => [
                'number' => $ticket->number,
                'subject' => $ticket->subject,
                'status' => $ticket->status->value,
                'updated_at' => $ticket->last_activity_at,
                'url' => route('tickets.show', $ticket),
            ])->all(),
        ]);
    }
}
