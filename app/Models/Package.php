<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Package extends Model
{
    public const CATEGORIES = ['wedding' => 'Pernikahan', 'portrait' => 'Portrait', 'family' => 'Keluarga', 'product' => 'Produk', 'studio' => 'Studio'];

    protected $fillable = ['name', 'category', 'tagline', 'description', 'hours', 'price', 'edited_photos', 'includes', 'photos', 'active'];

    protected function casts(): array
    {
        return ['includes' => 'array', 'photos' => 'array', 'active' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::saving(function (Package $p) {
            if (! $p->slug || $p->isDirty('name')) {
                $base = Str::slug($p->name);
                $slug = $base;
                for ($i = 2; static::where('slug', $slug)->where('id', '!=', $p->id ?? 0)->exists(); $i++) {
                    $slug = "$base-$i";
                }
                $p->slug = $slug;
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function photoUrl(int $i = 0, int $w = 900, int $h = 1100): string
    {
        $id = $this->photos[$i] ?? $this->photos[0] ?? '1471341971476-ae15ff5dd4ea';

        return "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w={$w}&h={$h}&q=75";
    }

    /** Session start times that leave the shoot finished by 21:00. */
    public function startTimes(): array
    {
        return array_values(array_filter(Booking::STARTS, fn ($s) => (int) substr($s, 0, 2) + $this->hours <= 21));
    }
}
