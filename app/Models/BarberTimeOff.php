<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BarberTimeOff extends Model
{
    protected $fillable = ['barber_id', 'off_date', 'start_time', 'end_time', 'reason'];

    protected function casts(): array
    {
        return ['off_date' => 'date'];
    }

    public function barber(): BelongsTo
    {
        return $this->belongsTo(Barber::class);
    }
}
