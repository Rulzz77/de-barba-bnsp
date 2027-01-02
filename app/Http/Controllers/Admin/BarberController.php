<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BarberController extends Controller
{
    public function index(): View
    {
        return view('admin.barbers.index', ['barbers' => Barber::query()->orderBy('name')->paginate(15)]);
    }

    public function create(): View
    {
        return view('admin.barbers.form', ['barber' => new Barber(), 'formTitle' => 'Tambah Barber']);
    }

    public function store(Request $request): RedirectResponse
    {
        Barber::create($this->validated($request));

        return redirect()->route('admin.barbers.index')->with('success', 'Barber berhasil ditambahkan.');
    }

    public function edit(Barber $barber): View
    {
        return view('admin.barbers.form', compact('barber') + ['formTitle' => 'Ubah Barber']);
    }

    public function update(Request $request, Barber $barber): RedirectResponse
    {
        $barber->update($this->validated($request));

        return redirect()->route('admin.barbers.index')->with('success', 'Data barber berhasil diperbarui.');
    }

    public function destroy(Barber $barber): RedirectResponse
    {
        $deleted = DB::transaction(function () use ($barber): bool {
            $lockedBarber = Barber::query()
                ->whereKey($barber->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedBarber->bookings()->exists()) {
                return false;
            }

            $lockedBarber->delete();

            return true;
        }, 3);

        if (!$deleted) {
            return back()->with('error', 'Barber memiliki riwayat booking. Nonaktifkan barber agar riwayat tetap aman.');
        }

        return back()->with('success', 'Barber berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:25'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
