<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    public const STARTS = ['08:00', '10:00', '13:00', '15:00', '17:00'];
    public const STATUSES = ['pending' => 'Menunggu DP', 'confirmed' => 'Terkonfirmasi', 'shot' => 'Sudah dipotret', 'delivered' => 'Foto dikirim', 'cancelled' => 'Dibatalkan'];
    public const TONES = ['pending' => 'warn', 'confirmed' => 'brand', 'shot' => 'brand', 'delivered' => 'ok', 'cancelled' => 'neutral'];
    /** Statuses that hold the photographer's time. */
    public const BLOCKING = ['pending', 'confirmed', 'shot', 'delivered'];
    /** Allowed admin transitions. */
    public const FLOW = ['pending' => ['cancelled'], 'confirmed' => ['shot', 'cancelled'], 'shot' => ['delivered'], 'delivered' => [], 'cancelled' => []];

    protected $fillable = ['user_id', 'package_id', 'photographer_id', 'date', 'start', 'end', 'location', 'notes', 'total', 'dp_amount', 'status', 'dp_paid_at', 'paid_off_at', 'gallery_url', 'admin_note', 'created_at'];

    protected function casts(): array
    {
        return ['date' => 'date', 'dp_paid_at' => 'datetime', 'paid_off_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::creating(function (Booking $b) {
            $year = now()->year;
            $n = static::where('code', 'like', "FS-$year-%")->count() + 1;
            $b->code = sprintf('FS-%d-%03d', $year, $n);
        });
    }

    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function photographer(): BelongsTo
    {
        return $this->belongsTo(Photographer::class);
    }

    public static function endFor(string $start, int $hours): string
    {
        return sprintf('%02d:%s', (int) substr($start, 0, 2) + $hours, substr($start, 3, 2));
    }

    public function paid(): int
    {
        return $this->paid_off_at ? $this->total : ($this->dp_paid_at ? $this->dp_amount : 0);
    }

    public function balance(): int
    {
        return $this->total - $this->paid();
    }

    public function cancellable(): bool
    {
        return in_array($this->status, ['pending', 'confirmed']) && $this->date->gt(today()->addDays(2));
    }
}
