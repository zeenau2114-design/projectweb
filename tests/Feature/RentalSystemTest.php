<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RentalSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_customer_can_create_rental_booking(): void
    {
        $user = User::factory()->create([
            'role' => 'customer',
        ]);

        $car = Car::create([
            'brand' => 'Toyota',
            'model' => 'Avanza',
            'year' => 2022,
            'price_per_day' => 350000,
            'description' => 'Mobil keluarga nyaman',
            'status' => 'available',
        ]);

        $response = $this->actingAs($user)->post(route('rentals.store', $car), [
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDays(3)->toDateString(),
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('rentals', [
            'user_id' => $user->id,
            'car_id' => $car->id,
            'status' => 'pending',
            'payment_status' => 'pending',
        ]);
    }
}
