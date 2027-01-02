<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('admin.services.index', ['services' => Service::query()->orderBy('name')->paginate(15)]);
    }

    public function create(): View
    {
        return view('admin.services.form', ['service' => new Service(), 'formTitle' => 'Tambah Layanan']);
    }

    public function store(Request $request): RedirectResponse
    {
        Service::create($this->validated($request));

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.form', compact('service') + ['formTitle' => 'Ubah Layanan']);
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $service->update($this->validated($request, $service));

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $deleted = DB::transaction(function () use ($service): bool {
            $lockedService = Service::query()
                ->whereKey($service->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedService->bookings()->exists()) {
                return false;
            }

            $lockedService->delete();

            return true;
        }, 3);

        if (!$deleted) {
            return back()->with('error', 'Layanan memiliki riwayat booking. Nonaktifkan layanan agar data transaksi tetap aman.');
        }

        return back()->with('success', 'Layanan berhasil dihapus.');
    }

    private function validated(Request $request, ?Service $service = null): array
    {
        $uniqueName = Rule::unique('services', 'name');

        if ($service?->exists) {
            $uniqueName->ignore($service->getKey());
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', $uniqueName],
            'description' => ['nullable', 'string', 'max:500'],
            'price' => ['required', 'integer', 'min:0'],
            'duration_minutes' => ['required', 'integer', 'min:5', 'max:360'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
