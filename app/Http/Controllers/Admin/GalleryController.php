<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class GalleryController extends Controller
{
    public function index(): View
    {
        return view('admin.galleries.index', [
            'galleries' => Gallery::query()->latest()->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('admin.galleries.form', [
            'gallery' => new Gallery(),
            'formTitle' => 'Tambah Foto',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:120'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $imagePath = $request->file('image')->store('gallery', 'public');

        try {
            DB::transaction(function () use ($data, $imagePath): void {
                Gallery::create([
                    'title' => $data['title'] ?? null,
                    'image_path' => $imagePath,
                ]);
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($imagePath);
            throw $exception;
        }

        return redirect()->route('admin.galleries.index')->with('success', 'Foto berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery): View
    {
        return view('admin.galleries.form', [
            'gallery' => $gallery,
            'formTitle' => 'Ubah Foto',
        ]);
    }

    public function update(Request $request, Gallery $gallery): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:120'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $oldImagePath = $gallery->image_path;
        $newImagePath = $request->hasFile('image')
            ? $request->file('image')->store('gallery', 'public')
            : null;

        try {
            DB::transaction(function () use ($gallery, $data, $newImagePath): void {
                $gallery->title = $data['title'] ?? null;

                if ($newImagePath !== null) {
                    $gallery->image_path = $newImagePath;
                }

                $gallery->save();
            });
        } catch (Throwable $exception) {
            if ($newImagePath !== null) {
                Storage::disk('public')->delete($newImagePath);
            }
            throw $exception;
        }

        if ($newImagePath !== null) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return redirect()->route('admin.galleries.index')->with('success', 'Foto berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        $imagePath = $gallery->image_path;

        DB::transaction(function () use ($gallery): void {
            Gallery::query()
                ->whereKey($gallery->getKey())
                ->lockForUpdate()
                ->firstOrFail()
                ->delete();
        }, 3);

        Storage::disk('public')->delete($imagePath);

        return redirect()->route('admin.galleries.index')->with('success', 'Foto berhasil dihapus.');
    }
}
