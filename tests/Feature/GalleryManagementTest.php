<?php

namespace Tests\Feature;

use App\Models\Gallery;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GalleryManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create([
            'name' => 'Admin Galeri',
            'email' => 'admin-gallery@example.test',
            'phone' => '0800',
            'password' => 'password123',
            'role' => 'admin',
        ]);
    }

    public function test_public_gallery_displays_an_empty_state_without_photos(): void
    {
        $this->get(route('gallery.index'))
            ->assertOk()
            ->assertSee('Galeri belum diisi');
    }

    public function test_admin_can_upload_a_photo_to_the_gallery(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())
            ->post(route('admin.galleries.store'), [
                'title' => 'Low fade',
                'image' => UploadedFile::fake()->image('low-fade.jpg'),
            ])
            ->assertRedirect(route('admin.galleries.index'));

        $gallery = Gallery::query()->firstOrFail();

        $this->assertSame('Low fade', $gallery->title);
        Storage::disk('public')->assertExists($gallery->image_path);
    }

    public function test_admin_can_replace_a_gallery_photo_and_old_file_is_removed(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('gallery/old.jpg', 'old-image');

        $gallery = Gallery::create([
            'title' => 'Foto lama',
            'image_path' => 'gallery/old.jpg',
        ]);

        $this->actingAs($this->admin())
            ->put(route('admin.galleries.update', $gallery), [
                'title' => 'Foto baru',
                'image' => UploadedFile::fake()->image('new.jpg'),
            ])
            ->assertRedirect(route('admin.galleries.index'));

        $gallery->refresh();

        $this->assertSame('Foto baru', $gallery->title);
        $this->assertNotSame('gallery/old.jpg', $gallery->image_path);
        Storage::disk('public')->assertMissing('gallery/old.jpg');
        Storage::disk('public')->assertExists($gallery->image_path);
    }

    public function test_admin_can_delete_a_gallery_photo_and_its_file(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('gallery/remove.jpg', 'image-data');

        $gallery = Gallery::create([
            'title' => 'Akan dihapus',
            'image_path' => 'gallery/remove.jpg',
        ]);

        $this->actingAs($this->admin())
            ->delete(route('admin.galleries.destroy', $gallery))
            ->assertRedirect(route('admin.galleries.index'));

        $this->assertDatabaseMissing('galleries', ['id' => $gallery->id]);
        Storage::disk('public')->assertMissing('gallery/remove.jpg');
    }

    public function test_guest_cannot_manage_gallery_photos(): void
    {
        $this->get(route('admin.galleries.index'))
            ->assertRedirect(route('login'));
    }

    public function test_customer_cannot_manage_gallery_photos(): void
    {
        $customer = User::create([
            'name' => 'Pelanggan',
            'email' => 'customer-gallery@example.test',
            'phone' => '0812',
            'password' => 'password123',
            'role' => 'customer',
        ]);

        $this->actingAs($customer)
            ->get(route('admin.galleries.index'))
            ->assertForbidden();
    }

    public function test_gallery_upload_rejects_non_image_files(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())
            ->post(route('admin.galleries.store'), [
                'title' => 'File tidak valid',
                'image' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors('image');

        $this->assertDatabaseCount('galleries', 0);
    }
}
