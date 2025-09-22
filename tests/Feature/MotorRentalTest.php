<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Motor;
use App\Models\Booking;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class MotorRentalTest extends TestCase
{
    use RefreshDatabase;

    private $owner;
    private $renter;
    private $admin;
    private $motor;

    protected function setUp(): void
    {
        parent::setUp();

        // Create test users
        $this->owner = User::factory()->create(['role' => 'pemilik']);
        $this->renter = User::factory()->create(['role' => 'penyewa']);
        $this->admin = User::factory()->create(['role' => 'admin']);

        // Create a test motor
        $this->motor = Motor::factory()->create([
            'owner_id' => $this->owner->id,
            'status' => 'available'
        ]);
    }

    public function test_owner_can_list_motors()
    {
        $response = $this->actingAs($this->owner)
            ->getJson('/api/owner/motors');

        $response->assertOk()
            ->assertJsonStructure(['motors']);
    }

    public function test_owner_can_add_motor()
    {
        $response = $this->actingAs($this->owner)
            ->postJson('/api/owner/motors', [
                'brand' => 'Honda',
                'type_cc' => '125cc',
                'plate_number' => 'B1234CD',
                'base_price' => 50000,
                'daily_rate' => 75000,
                'weekly_rate' => 450000,
                'monthly_rate' => 1500000,
                'photo' => $this->createTestImage()
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'motor' => [
                    'id',
                    'brand',
                    'type_cc',
                    'plate_number',
                    'rental_rates'
                ]
            ]);
    }

    public function test_renter_can_view_available_motors()
    {
        $response = $this->actingAs($this->renter)
            ->getJson('/api/motors');

        $response->assertOk()
            ->assertJsonStructure([
                'data',
                'current_page',
                'total'
            ]);
    }

    public function test_renter_can_book_motor()
    {
        $response = $this->actingAs($this->renter)
            ->postJson('/api/bookings', [
                'motor_id' => $this->motor->id,
                'start_date' => now()->addDay()->format('Y-m-d'),
                'duration_type' => 'daily',
                'duration' => 3
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'booking' => [
                    'id',
                    'start_date',
                    'end_date',
                    'price',
                    'status'
                ]
            ]);
    }

    public function test_admin_can_confirm_booking()
    {
        $booking = Booking::factory()->create([
            'motor_id' => $this->motor->id,
            'renter_id' => $this->renter->id,
            'status' => 'pending'
        ]);

        $response = $this->actingAs($this->admin)
            ->patchJson("/api/admin/bookings/{$booking->id}/confirm");

        $response->assertOk()
            ->assertJsonStructure([
                'message',
                'booking' => [
                    'id',
                    'status',
                    'revenue_sharing'
                ]
            ]);

        $this->assertEquals('confirmed', $booking->fresh()->status);
    }

    private function createTestImage()
    {
        return new \Illuminate\Http\UploadedFile(
            storage_path('testing/test-image.jpg'),
            'test-image.jpg',
            'image/jpeg',
            null,
            true
        );
    }
}