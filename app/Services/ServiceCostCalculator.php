<?php

namespace App\Services;

use InvalidArgumentException;

class ServiceCostCalculator
{
    /** Calculate the transaction value from database service records. */
    public function total(iterable $services): int
    {
        $total = 0;
        $count = 0;

        foreach ($services as $service) {
            $price = (int) data_get($service, 'price', -1);
            if ($price < 0) {
                throw new InvalidArgumentException('Harga layanan tidak boleh negatif.');
            }
            $total += $price;
            $count++;
        }

        if ($count === 0) {
            throw new InvalidArgumentException('Minimal satu layanan harus dipilih.');
        }

        return $total;
    }

    public function duration(iterable $services): int
    {
        $duration = 0;
        $count = 0;

        foreach ($services as $service) {
            $minutes = (int) data_get($service, 'duration_minutes', 0);
            if ($minutes <= 0) {
                throw new InvalidArgumentException('Durasi layanan harus lebih dari nol.');
            }
            $duration += $minutes;
            $count++;
        }

        if ($count === 0) {
            throw new InvalidArgumentException('Minimal satu layanan harus dipilih.');
        }

        return $duration;
    }
}
