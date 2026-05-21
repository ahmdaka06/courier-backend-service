<?php

namespace Tests\Feature;

use App\Models\Courier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CourierTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_get_courier_list_with_pagination(): void
    {
        Courier::factory()->count(20)->create();

        $response = $this->getJson('/api/couriers?per_page=10');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Courier list retrieved successfully.')
            ->assertJsonPath('meta.per_page', 10)
            ->assertJsonPath('meta.total', 20);

        $this->assertCount(10, $response->json('data'));
    }

    public function test_courier_list_default_sorted_by_name(): void
    {
        Courier::factory()->create([
            'name' => 'Zebra Courier',
        ]);

        Courier::factory()->create([
            'name' => 'Alpha Courier',
        ]);

        Courier::factory()->create([
            'name' => 'Mega Courier',
        ]);

        $response = $this->getJson('/api/couriers');

        $response->assertOk();

        $this->assertSame('Alpha Courier', $response->json('data.0.name'));
        $this->assertSame('Mega Courier', $response->json('data.1.name'));
        $this->assertSame('Zebra Courier', $response->json('data.2.name'));
    }

    public function test_courier_list_can_be_sorted_by_registered_at(): void
    {
        Courier::factory()->create([
            'name' => 'Old Courier',
            'registered_at' => now()->subDays(3),
        ]);

        Courier::factory()->create([
            'name' => 'Newest Courier',
            'registered_at' => now(),
        ]);

        Courier::factory()->create([
            'name' => 'Middle Courier',
            'registered_at' => now()->subDay(),
        ]);

        $response = $this->getJson('/api/couriers?sort=registered_at&direction=desc');

        $response->assertOk();

        $this->assertSame('Newest Courier', $response->json('data.0.name'));
        $this->assertSame('Middle Courier', $response->json('data.1.name'));
        $this->assertSame('Old Courier', $response->json('data.2.name'));
    }

    public function test_courier_list_can_search_by_multiple_keywords(): void
    {
        Courier::factory()->create([
            'name' => 'Budiono Hadi Agung',
        ]);

        Courier::factory()->create([
            'name' => 'Budi Santoso',
        ]);

        Courier::factory()->create([
            'name' => 'Agung Pratama',
        ]);

        $response = $this->getJson('/api/couriers?search=budi+agung');

        $response->assertOk();

        $this->assertCount(1, $response->json('data'));
        $this->assertSame('Budiono Hadi Agung', $response->json('data.0.name'));
    }

    public function test_courier_list_can_filter_by_level(): void
    {
        Courier::factory()->create([
            'name' => 'Level One Courier',
            'level' => 1,
        ]);

        Courier::factory()->create([
            'name' => 'Level Two Courier',
            'level' => 2,
        ]);

        Courier::factory()->create([
            'name' => 'Level Three Courier',
            'level' => 3,
        ]);

        Courier::factory()->create([
            'name' => 'Level Five Courier',
            'level' => 5,
        ]);

        $response = $this->getJson('/api/couriers?level=2,3');

        $response->assertOk();

        $levels = collect($response->json('data'))
            ->pluck('level')
            ->values()
            ->all();

        $this->assertContains(2, $levels);
        $this->assertContains(3, $levels);
        $this->assertNotContains(1, $levels);
        $this->assertNotContains(5, $levels);
    }

    public function test_can_create_courier(): void
    {
        $payload = [
            'code' => 'JNE-001',
            'name' => 'JNE Express',
            'phone' => '08123456789',
            'email' => 'jne@example.com',
            'level' => 3,
            'is_active' => true,
            'address' => 'Jakarta',
        ];

        $response = $this->postJson('/api/couriers', $payload);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Courier created successfully.')
            ->assertJsonPath('data.code', 'JNE-001')
            ->assertJsonPath('data.name', 'JNE Express')
            ->assertJsonPath('data.level', 3);

        $this->assertDatabaseHas('couriers', [
            'code' => 'JNE-001',
            'name' => 'JNE Express',
            'level' => 3,
        ]);

        $this->assertNotNull(
            Courier::query()->where('code', 'JNE-001')->first()?->registered_at
        );
    }

    public function test_store_courier_requires_json_request(): void
    {
        $response = $this->post('/api/couriers', [
            'code' => 'JNE-001',
            'name' => 'JNE Express',
            'level' => 3,
        ], [
            'Accept' => 'application/json',
        ]);

        $response->assertStatus(415)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Request body must be JSON.');
    }

    public function test_store_courier_validation_failed(): void
    {
        $response = $this->postJson('/api/couriers', [
            'name' => '',
            'level' => 9,
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonValidationErrors([
                'code',
                'name',
                'level',
            ]);
    }

    public function test_can_show_courier(): void
    {
        $courier = Courier::factory()->create([
            'code' => 'JNT-001',
            'name' => 'JNT Express',
            'level' => 2,
        ]);

        $response = $this->getJson("/api/couriers/{$courier->id}");

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.id', $courier->id)
            ->assertJsonPath('data.code', 'JNT-001')
            ->assertJsonPath('data.name', 'JNT Express')
            ->assertJsonPath('data.level', 2);
    }

    public function test_can_update_partial_courier_attributes(): void
    {
        $courier = Courier::factory()->create([
            'code' => 'OLD-001',
            'name' => 'Old Courier',
            'level' => 1,
        ]);

        $response = $this->patchJson("/api/couriers/{$courier->id}", [
            'name' => 'Updated Courier',
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Courier updated successfully.')
            ->assertJsonPath('data.name', 'Updated Courier')
            ->assertJsonPath('data.level', 1);

        $this->assertDatabaseHas('couriers', [
            'id' => $courier->id,
            'code' => 'OLD-001',
            'name' => 'Updated Courier',
            'level' => 1,
        ]);
    }

    public function test_can_update_all_courier_attributes(): void
    {
        $courier = Courier::factory()->create([
            'code' => 'OLD-001',
            'name' => 'Old Courier',
            'level' => 1,
        ]);

        $response = $this->patchJson("/api/couriers/{$courier->id}", [
            'code' => 'NEW-999',
            'name' => 'Updated Courier',
            'level' => 5,
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Courier updated successfully.')
            ->assertJsonPath('data.code', 'NEW-999')
            ->assertJsonPath('data.name', 'Updated Courier')
            ->assertJsonPath('data.level', 5);

        $this->assertDatabaseHas('couriers', [
            'id' => $courier->id,
            'code' => 'NEW-999',
            'name' => 'Updated Courier',
            'level' => 5,
        ]);
    }

    public function test_update_courier_requires_json_request(): void
    {
        $courier = Courier::factory()->create();

        $response = $this->patch("/api/couriers/{$courier->id}", [
            'name' => 'Updated Courier',
        ], [
            'Accept' => 'application/json',
        ]);

        $response->assertStatus(415)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Request body must be JSON.');
    }

    public function test_can_delete_courier(): void
    {
        $courier = Courier::factory()->create();

        $response = $this->deleteJson("/api/couriers/{$courier->id}");

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Courier deleted successfully.');

        $this->assertSoftDeleted('couriers', [
            'id' => $courier->id,
        ]);
    }

    public function test_can_upload_courier_image(): void
    {
        Storage::fake('public');

        $courier = Courier::factory()->create();

        $response = $this->postJson("/api/couriers/{$courier->id}/image", [
            'image' => UploadedFile::fake()->image('courier.jpg'),
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Courier image uploaded successfully.')
            ->assertJsonPath('data.image.collection', 'primary');

        $courier->refresh();

        $this->assertNotNull($courier->image);

        $this->assertDatabaseHas('images', [
            'imageable_type' => Courier::class,
            'imageable_id' => $courier->id,
            'collection' => 'primary',
            'disk' => 'public',
        ]);

        Storage::disk('public')->assertExists($courier->image->path);
    }

    public function test_upload_courier_image_will_replace_old_image(): void
    {
        Storage::fake('public');

        $courier = Courier::factory()->create();

        $this->postJson("/api/couriers/{$courier->id}/image", [
            'image' => UploadedFile::fake()->image('old.jpg'),
        ]);

        $oldImage = $courier->fresh()->image;

        Storage::disk('public')->assertExists($oldImage->path);

        $this->postJson("/api/couriers/{$courier->id}/image", [
            'image' => UploadedFile::fake()->image('new.jpg'),
        ]);

        $newImage = $courier->fresh()->image;

        Storage::disk('public')->assertMissing($oldImage->path);
        Storage::disk('public')->assertExists($newImage->path);

        $this->assertSame($oldImage->id, $newImage->id);
    }

    public function test_can_delete_courier_image(): void
    {
        Storage::fake('public');

        $courier = Courier::factory()->create();

        $this->postJson("/api/couriers/{$courier->id}/image", [
            'image' => UploadedFile::fake()->image('courier.jpg'),
        ]);

        $image = $courier->fresh()->image;

        Storage::disk('public')->assertExists($image->path);

        $response = $this->deleteJson("/api/couriers/{$courier->id}/image");

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Courier image deleted successfully.');

        Storage::disk('public')->assertMissing($image->path);

        $this->assertDatabaseMissing('images', [
            'id' => $image->id,
        ]);
    }

    public function test_delete_courier_image_returns_not_found_when_image_does_not_exist(): void
    {
        $courier = Courier::factory()->create();

        $response = $this->deleteJson("/api/couriers/{$courier->id}/image");

        $response->assertNotFound()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Courier image not found.');
    }
}
