<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Photographer extends Model
{
    protected $fillable = ['name', 'specialty', 'bio', 'active'];

    protected function casts(): array
    {
        return ['active' => 'boolean'];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function initials(): string
    {
        return collect(explode(' ', $this->name))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->join('');
    }

    /** True when no active booking overlaps [start, end) on that date. */
    public function isFree(string $date, string $start, string $end, ?int $ignore = null): bool
    {
        return ! $this->bookings()->whereDate('date', $date)->whereIn('status', Booking::BLOCKING)
            ->when($ignore, fn ($q) => $q->whereKeyNot($ignore))
            ->where('start', '<', $end)->where('end', '>', $start)->exists();
    }
}
