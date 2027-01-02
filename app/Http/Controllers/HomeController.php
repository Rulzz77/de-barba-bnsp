<?php

namespace App\Http\Controllers;

use App\Models\Barber;
use App\Models\BarbershopSetting;
use App\Models\Service;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'services' => Service::query()->where('is_active', true)->orderBy('name')->get(),
            'barbers' => Barber::query()->where('is_active', true)->orderBy('name')->get(),
            'settings' => BarbershopSetting::current(),
        ]);
    }
}
