<?php

namespace App\Http\Controllers;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Http\Requests\StoreTicketRequest;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\User;
use App\Services\TicketWorkflow;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TicketController extends Controller
{
    private const PER_PAGE = 15;

    public function index(Request $request): View
    {
        $user = $request->user();

        $filters = [
            // Petugas mulai dari antrean yang masih aktif, pelapor dari semua tiketnya.
            'status' => $this->choice($request, 'status', ['semua', 'aktif', ...array_column(TicketStatus::cases(), 'value')])
                ?? ($user->isPetugas() ? 'aktif' : 'semua'),
            'penanganan' => $user->isPetugas() ? $this->choice($request, 'penanganan', ['saya', 'belum']) : null,
            'prioritas' => $this->choice($request, 'prioritas', array_column(TicketPriority::cases(), 'value')),
            'cari' => mb_substr(trim($request->string('cari')->value()), 0, 100),
        ];

        $tickets = Ticket::query()
            ->visibleTo($user)
            ->select(['id', 'user_id', 'category_id', 'assigned_to', 'subject', 'priority', 'status', 'replies_count', 'last_activity_at'])
            ->with(['category:id,name', 'reporter:id,name,role', 'assignee:id,name'])
            ->when($filters['status'] === 'aktif', fn (Builder $q) => $q->whereIn('status', TicketStatus::aktif()))
            ->when(TicketStatus::tryFrom($filters['status']), fn (Builder $q, TicketStatus $s) => $q->where('status', $s))
            ->when($filters['penanganan'] === 'saya', fn (Builder $q) => $q->where('assigned_to', $user->id))
            ->when($filters['penanganan'] === 'belum', fn (Builder $q) => $q->whereNull('assigned_to'))
            ->when($filters['prioritas'], fn (Builder $q, string $p) => $q->where('priority', $p))
            ->when($filters['cari'] !== '', fn (Builder $q) => $q->search($filters['cari']))
            ->latest('last_activity_at')
            ->latest('id')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('tickets.index', ['tickets' => $tickets, 'filters' => $filters]);
    }

    public function create(): View
    {
        Gate::authorize('create', Ticket::class);

        return view('tickets.create', [
            'categories' => TicketCategory::query()->active()->pluck('name', 'id'),
        ]);
    }

    public function store(StoreTicketRequest $request, TicketWorkflow $workflow): RedirectResponse
    {
        Gate::authorize('create', Ticket::class);

        $ticket = $workflow->open($request->user(), $request->validated());

        return to_route('tickets.show', $ticket)->with('status', "Tiket {$ticket->number} berhasil dikirim.");
    }

    public function show(Request $request, Ticket $ticket): View
    {
        Gate::authorize('view', $ticket);

        $ticket->load(['category:id,name', 'reporter:id,name,role,nomor_induk,unit', 'assignee:id,name', 'replies.user:id,name,role']);

        $isPetugas = $request->user()->isPetugas();

        return view('tickets.show', [
            'ticket' => $ticket,
            'isPetugas' => $isPetugas,
            'staff' => $isPetugas
                ? User::query()->where('role', UserRole::Petugas)->where('is_active', true)->orderBy('name')->pluck('name', 'id')
                : [],
            'categories' => $isPetugas ? TicketCategory::query()->active()->pluck('name', 'id') : [],
        ]);
    }

    /** Petugas membetulkan kategori, prioritas, atau penanggung jawab. */
    public function update(Request $request, Ticket $ticket, TicketWorkflow $workflow): RedirectResponse
    {
        Gate::authorize('handle', $ticket);

        $data = $request->validate([
            'category_id' => ['required', 'integer', Rule::exists('ticket_categories', 'id')],
            'priority' => ['required', Rule::enum(TicketPriority::class)],
            'assigned_to' => ['nullable', 'integer', Rule::exists('users', 'id')
                ->where('role', UserRole::Petugas->value)
                ->where('is_active', true)],
        ]);

        $workflow->update($ticket, $data);

        return to_route('tickets.show', $ticket)->with('status', 'Rincian tiket diperbarui.');
    }

    /** @param list<string> $allowed */
    private function choice(Request $request, string $key, array $allowed): ?string
    {
        $value = $request->query($key);

        return is_string($value) && in_array($value, $allowed, true) ? $value : null;
    }
}
