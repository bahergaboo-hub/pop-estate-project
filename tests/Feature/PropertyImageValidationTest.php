<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PropertyImageValidationTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_rejects_non_image_gallery_uploads(): void
    {
        $admin = $this->makeAdmin();

        Storage::fake('public');

        $response = $this->actingAs($admin)->post(route('properties.save'), [
            'title' => 'Validation Test Home',
            'property_type' => 'apartment',
            'status' => 'pending',
            'price' => 250000,
            'address' => '123 Main Street',
            'gallery_images' => [
                UploadedFile::fake()->create('malware.exe', 10, 'application/octet-stream'),
            ],
        ]);

        $response->assertSessionHasErrors(['gallery_images.0']);
    }

    #[Test]
    public function it_rejects_oversized_gallery_uploads(): void
    {
        $admin = $this->makeAdmin();

        Storage::fake('public');

        $response = $this->actingAs($admin)->post(route('properties.save'), [
            'title' => 'Oversized Upload Home',
            'property_type' => 'villa',
            'status' => 'pending',
            'price' => 250000,
            'address' => '456 Main Street',
            'gallery_images' => [
                UploadedFile::fake()->create('huge.png', 6000, 'image/png'),
            ],
        ]);

        $response->assertSessionHasErrors(['gallery_images.0']);
    }

    protected function makeAdmin(): User
    {
        Permission::create(['name' => 'manage properties', 'guard_name' => 'web']);
        Role::create(['name' => 'admin', 'guard_name' => 'web']);

        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
        ]);
        $admin->syncRoles('admin');
        $admin->givePermissionTo('manage properties');

        return $admin;
    }
}
