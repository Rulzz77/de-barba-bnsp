<?php

return [
    'open_time' => env('BARBERSHOP_OPEN_TIME', '09:00'),
    'close_time' => env('BARBERSHOP_CLOSE_TIME', '21:00'),
    'buffer_minutes' => (int) env('BARBERSHOP_BUFFER_MINUTES', 10),
    'minimum_notice_minutes' => (int) env('BARBERSHOP_MINIMUM_NOTICE_MINUTES', 30),
    'booking_cancellation_cutoff_minutes' => (int) env('BARBERSHOP_CANCELLATION_CUTOFF_MINUTES', 60),
];
