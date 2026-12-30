<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Services\TicketWorkflow;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TicketActionController extends Controller
{
    public function __construct(private readonly TicketWorkflow $workflow) {}

    public function reply(Request $request, Ticket $ticket): RedirectResponse
    {
        Gate::authorize('reply', $ticket);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:10000'],
            'wait_for_reporter' => ['sometimes', 'boolean'],
        ]);

        $reply = $this->workflow->reply(
            $ticket,
            $request->user(),
            $data['body'],
            $request->user()->isPetugas() && $request->boolean('wait_for_reporter'),
        );

        return redirect(route('tickets.show', $ticket).'#balasan-'.$reply->id)->with('status', 'Balasan terkirim.');
    }

    public function claim(Request $request, Ticket $ticket): RedirectResponse
    {
        Gate::authorize('handle', $ticket);
        $this->workflow->claim($ticket, $request->user());

        return to_route('tickets.show', $ticket)->with('status', 'Tiket sekarang kamu tangani.');
    }

    public function resolve(Request $request, Ticket $ticket): RedirectResponse
    {
        Gate::authorize('handle', $ticket);
        $this->workflow->resolve($ticket, $request->user());

        return to_route('tickets.show', $ticket)->with('status', 'Tiket ditandai selesai.');
    }

    public function reopen(Ticket $ticket): RedirectResponse
    {
        Gate::authorize('handle', $ticket);
        $this->workflow->reopen($ticket);

        return to_route('tickets.show', $ticket)->with('status', 'Tiket dibuka kembali.');
    }

    public function close(Ticket $ticket): RedirectResponse
    {
        Gate::authorize('close', $ticket);
        $this->workflow->close($ticket);

        return to_route('tickets.show', $ticket)->with('status', 'Tiket ditutup. Terima kasih.');
    }
}
