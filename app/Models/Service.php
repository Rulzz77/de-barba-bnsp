<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Service extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'price', 'duration_minutes', 'is_active'];

    protected function casts(): array
    {
        return ['price' => 'integer', 'duration_minutes' => 'integer', 'is_active' => 'boolean'];
    }

    public function bookings(): BelongsToMany
    {
        return $this->belongsToMany(Booking::class, 'booking_details')
            ->withPivot(['price', 'duration_minutes'])
            ->withTimestamps();
    }
}
