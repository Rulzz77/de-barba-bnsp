<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Booking extends Model
{
    use HasFactory;

    public const STATUSES = ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled'];

    protected $fillable = [
        'user_id', 'barber_id', 'booking_code', 'schedule_at',
        'total_price', 'duration_minutes', 'status', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'schedule_at' => 'datetime',
            'total_price' => 'integer',
            'duration_minutes' => 'integer',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function barber(): BelongsTo
    {
        return $this->belongsTo(Barber::class);
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'booking_details')
            ->withPivot(['price', 'duration_minutes'])
            ->withTimestamps();
    }
}
