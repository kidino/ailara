<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Room extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'description',
        'capacity',
        'location',
        'equipment',
        'availability_hours',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'equipment' => 'array',
            'availability_hours' => 'array',
            'is_active' => 'boolean',
            'capacity' => 'integer',
        ];
    }

    /**
     * Get all bookings for this room.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Get active bookings for this room.
     */
    public function activeBookings(): HasMany
    {
        return $this->hasMany(Booking::class)
            ->whereIn('status', ['confirmed', 'completed']);
    }

    /**
     * Get confirmed bookings for this room.
     */
    public function confirmedBookings(): HasMany
    {
        return $this->hasMany(Booking::class)
            ->where('status', 'confirmed');
    }

    /**
     * Scope a query to only include active rooms.
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /**
     * Scope a query to filter by capacity.
     */
    public function scopeMinCapacity(Builder $query, int $capacity): void
    {
        $query->where('capacity', '>=', $capacity);
    }

    /**
     * Check if room is available at a specific time.
     */
    public function isAvailableAt(\DateTime $startTime, \DateTime $endTime, ?int $excludeBookingId = null): bool
    {
        $query = $this->bookings()
            ->where('status', 'confirmed')
            ->where(function ($query) use ($startTime, $endTime) {
                $query->whereBetween('start_datetime', [$startTime, $endTime])
                    ->orWhereBetween('end_datetime', [$startTime, $endTime])
                    ->orWhere(function ($query) use ($startTime, $endTime) {
                        $query->where('start_datetime', '<=', $startTime)
                            ->where('end_datetime', '>=', $endTime);
                    });
            });

        if ($excludeBookingId) {
            $query->where('id', '!=', $excludeBookingId);
        }

        return $query->count() === 0;
    }

    /**
     * Check if room is available right now (simplified version).
     */
    public function isCurrentlyAvailable(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $now = now();

        // Check if there's any confirmed booking happening right now
        $hasCurrentBooking = $this->bookings()
            ->where('status', 'confirmed')
            ->where('start_datetime', '<=', $now)
            ->where('end_datetime', '>=', $now)
            ->exists();

        return !$hasCurrentBooking;
    }

    /**
     * Get room utilization percentage for a date range.
     */
    public function getUtilizationRate(\DateTime $startDate, \DateTime $endDate): float
    {
        $totalMinutes = $startDate->diff($endDate)->days * 24 * 60;
        
        $bookedMinutes = $this->bookings()
            ->where('status', 'confirmed')
            ->whereBetween('start_datetime', [$startDate, $endDate])
            ->get()
            ->sum(function ($booking) {
                return $booking->start_datetime->diffInMinutes($booking->end_datetime);
            });

        return $totalMinutes > 0 ? round(($bookedMinutes / $totalMinutes) * 100, 2) : 0;
    }

    /**
     * Get equipment list as a comma-separated string.
     */
    public function getEquipmentListAttribute(): string
    {
        return is_array($this->equipment) ? implode(', ', $this->equipment) : '';
    }

    /**
     * Get availability hours as formatted string.
     */
    public function getAvailabilityHoursTextAttribute(): string
    {
        if (!is_array($this->availability_hours)) {
            return 'Not specified';
        }

        $start = $this->availability_hours['start'] ?? '00:00';
        $end = $this->availability_hours['end'] ?? '23:59';
        $days = $this->availability_hours['days'] ?? [];

        $daysText = empty($days) ? 'All days' : implode(', ', array_map('ucfirst', $days));

        return "{$start} - {$end} ({$daysText})";
    }
}
