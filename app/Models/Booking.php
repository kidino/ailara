<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class Booking extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'room_id',
        'title',
        'description',
        'start_datetime',
        'end_datetime',
        'attendee_count',
        'organizer_name',
        'organizer_email',
        'status',
        'recurring_pattern',
        'cancellation_reason',
        'created_by',
    ];

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'start_datetime' => 'datetime',
            'end_datetime' => 'datetime',
            'recurring_pattern' => 'array',
            'attendee_count' => 'integer',
            'room_id' => 'integer',
            'created_by' => 'integer',
        ];
    }

    /**
     * Get the room that this booking belongs to.
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * Get the user who created this booking.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who created this booking (alias for creator).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Scope a query to only include confirmed bookings.
     */
    public function scopeConfirmed(Builder $query): void
    {
        $query->where('status', 'confirmed');
    }

    /**
     * Scope a query to only include cancelled bookings.
     */
    public function scopeCancelled(Builder $query): void
    {
        $query->where('status', 'cancelled');
    }

    /**
     * Scope a query to only include completed bookings.
     */
    public function scopeCompleted(Builder $query): void
    {
        $query->where('status', 'completed');
    }

    /**
     * Scope a query to filter by date range.
     */
    public function scopeDateRange(Builder $query, \DateTime $start, \DateTime $end): void
    {
        $query->where(function ($query) use ($start, $end) {
            $query->whereBetween('start_datetime', [$start, $end])
                ->orWhereBetween('end_datetime', [$start, $end])
                ->orWhere(function ($query) use ($start, $end) {
                    $query->where('start_datetime', '<=', $start)
                        ->where('end_datetime', '>=', $end);
                });
        });
    }

    /**
     * Scope a query for today's bookings.
     */
    public function scopeToday(Builder $query): void
    {
        $query->whereDate('start_datetime', Carbon::today());
    }

    /**
     * Scope a query for upcoming bookings.
     */
    public function scopeUpcoming(Builder $query): void
    {
        $query->where('start_datetime', '>', Carbon::now());
    }

    /**
     * Scope a query for current ongoing bookings.
     */
    public function scopeOngoing(Builder $query): void
    {
        $now = Carbon::now();
        $query->where('start_datetime', '<=', $now)
            ->where('end_datetime', '>=', $now)
            ->where('status', 'confirmed');
    }

    /**
     * Check if this booking conflicts with another booking.
     */
    public function conflictsWith(Booking $other): bool
    {
        return $this->room_id === $other->room_id
            && $this->id !== $other->id
            && $this->status === 'confirmed'
            && $other->status === 'confirmed'
            && (
                ($this->start_datetime >= $other->start_datetime && $this->start_datetime < $other->end_datetime)
                || ($this->end_datetime > $other->start_datetime && $this->end_datetime <= $other->end_datetime)
                || ($this->start_datetime <= $other->start_datetime && $this->end_datetime >= $other->end_datetime)
            );
    }

    /**
     * Get booking duration in minutes.
     */
    public function getDurationInMinutes(): int
    {
        return $this->start_datetime->diffInMinutes($this->end_datetime);
    }

    /**
     * Get formatted duration string.
     */
    public function getDurationAttribute(): string
    {
        $minutes = $this->getDurationInMinutes();
        $hours = intval($minutes / 60);
        $remainingMinutes = $minutes % 60;

        if ($hours > 0 && $remainingMinutes > 0) {
            return "{$hours}h {$remainingMinutes}m";
        } elseif ($hours > 0) {
            return "{$hours}h";
        } else {
            return "{$remainingMinutes}m";
        }
    }

    /**
     * Get formatted date and time string.
     */
    public function getFormattedScheduleAttribute(): string
    {
        return $this->start_datetime->format('M j, Y') . ' from ' .
               $this->start_datetime->format('g:i A') . ' to ' .
               $this->end_datetime->format('g:i A');
    }

    /**
     * Check if booking is recurring.
     */
    public function getIsRecurringAttribute(): bool
    {
        return !empty($this->recurring_pattern);
    }

    /**
     * Get status with proper formatting.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'confirmed' => 'Confirmed',
            'cancelled' => 'Cancelled',
            'completed' => 'Completed',
            default => ucfirst($this->status),
        };
    }

    /**
     * Get status color for UI.
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'confirmed' => 'green',
            'cancelled' => 'red',
            'completed' => 'blue',
            default => 'gray',
        };
    }
}
