<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarbershopSetting extends Model
{
    protected $fillable = ['setting_key', 'open_time', 'close_time', 'closed_days'];

    protected function casts(): array
    {
        return ['closed_days' => 'array'];
    }

    public static function current(): self
    {
        return static::query()->firstOrCreate(
            ['setting_key' => 'main'],
            [
                'open_time' => config('barbershop.open_time', '09:00'),
                'close_time' => config('barbershop.close_time', '21:00'),
                'closed_days' => [],
            ],
        );
    }

    public static function lockCurrent(): self
    {
        $settings = static::current();

        return static::query()
            ->whereKey($settings->getKey())
            ->lockForUpdate()
            ->firstOrFail();
    }

    public function openingTime(): string
    {
        return substr((string) $this->open_time, 0, 5);
    }

    public function closingTime(): string
    {
        return substr((string) $this->close_time, 0, 5);
    }
}
