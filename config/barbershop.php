<?php

return [
    'open_time' => env('BARBERSHOP_OPEN_TIME', '09:00'),
    'close_time' => env('BARBERSHOP_CLOSE_TIME', '21:00'),
    'buffer_minutes' => (int) env('BARBERSHOP_BUFFER_MINUTES', 10),
];
