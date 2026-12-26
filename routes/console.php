<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('barbershop:about', function () {
    $this->info('De Barba BNSP - Sistem Informasi Booking Barbershop.');
})->purpose('Menampilkan informasi singkat proyek.');
