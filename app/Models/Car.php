<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Car extends Model
{
    public const TYPES = ['Economy', 'Sedan', 'SUV', 'MPV', 'Luxury'];
    public const TRANSMISSIONS = ['Automatic', 'Manual'];
    public const STATUSES = ['available', 'maintenance'];

    protected $fillable = [
        'brand',
        'model',
        'plate_number',
        'type',
        'seats',
        'transmission',
        'daily_rate',
        'status',
        'image',
    ];

    protected $casts = [
        'daily_rate' => 'decimal:2',
        'seats' => 'integer',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function getNameAttribute(): string
    {
        return "{$this->brand} {$this->model}";
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('status', 'available');
    }

    /**
     * True when no active booking (pending / approved) overlaps the given dates.
     * Two ranges overlap when: existing.start <= new.end AND existing.end >= new.start
     */
    public function isFreeBetween(string $start, string $end, ?int $ignoreBookingId = null): bool
    {
        return ! $this->bookings()
            ->whereIn('status', Booking::ACTIVE_STATUSES)
            ->when($ignoreBookingId, fn ($q) => $q->where('id', '!=', $ignoreBookingId))
            ->where('start_date', '<=', $end)
            ->where('end_date', '>=', $start)
            ->exists();
    }
}