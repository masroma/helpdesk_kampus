<?php

namespace App\Models;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use Database\Factories\TicketFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['category_id', 'subject', 'description', 'priority'])]
class Ticket extends Model
{
    /** @use HasFactory<TicketFactory> */
    use HasFactory;

    protected $attributes = [
        'status' => TicketStatus::Baru->value,
        'priority' => TicketPriority::Sedang->value,
        'replies_count' => 0,
    ];

    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'assigned_to' => 'integer',
            'status' => TicketStatus::class,
            'priority' => TicketPriority::class,
            'last_activity_at' => 'datetime',
            'resolved_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    /**
     * Nomor tiket dibentuk dari id, jadi selalu unik tanpa kolom tambahan.
     *
     * @return Attribute<string, never>
     */
    protected function number(): Attribute
    {
        return Attribute::get(fn () => sprintf('HD-%05d', $this->id));
    }

    /** @return BelongsTo<User, $this> */
    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** @return BelongsTo<User, $this> */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /** @return BelongsTo<TicketCategory, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(TicketCategory::class);
    }

    /** @return HasMany<TicketReply, $this> */
    public function replies(): HasMany
    {
        return $this->hasMany(TicketReply::class)->oldest('id');
    }

    /** Petugas melihat semua tiket, pengguna lain hanya tiketnya sendiri. */
    public function scopeVisibleTo(Builder $query, User $user): void
    {
        if (! $user->isPetugas()) {
            $query->where('user_id', $user->id);
        }
    }

    /** Cari berdasarkan nomor tiket (HD-00012 atau 12) atau judul. */
    public function scopeSearch(Builder $query, string $term): void
    {
        if (preg_match('/^(?:HD-)?0*(\d{1,15})$/i', $term, $match)) {
            $query->where(fn (Builder $q) => $q
                ->whereKey((int) $match[1])
                ->orWhereLike('subject', '%'.addcslashes($term, '%_\\').'%'));

            return;
        }

        $query->whereLike('subject', '%'.addcslashes($term, '%_\\').'%');
    }
}
