<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Car;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RodaLinkTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->role = 'admin';
        $user->save();

        return $user->fresh();
    }

    private function customer(array $overrides = []): User
    {
        static $n = 0;
        $n++;

        return User::factory()->create(array_merge([
            'phone' => '012-345678' . $n,
            'ic_number' => '010203-14-' . str_pad((string) $n, 4, '0', STR_PAD_LEFT),
            'address' => 'Petaling Jaya',
            'emergency_contact_name' => 'Ahmad',
            'emergency_contact_phone' => '019-8765432',
            'ic_image' => 'documents/ic/test.png',
            'license_image' => 'documents/license/test.png',
        ], $overrides))->fresh();
    }

    private function car(array $overrides = []): Car
    {
        return Car::create(array_merge([
            'brand' => 'Perodua',
            'model' => 'Myvi',
            'plate_number' => 'VBN 4521',
            'type' => 'Economy',
            'seats' => 5,
            'transmission' => 'Automatic',
            'daily_rate' => 120,
            'status' => 'available',
        ], $overrides));
    }

    private function carData(array $overrides = []): array
    {
        return array_merge([
            'brand' => 'Honda',
            'model' => 'City',
            'plate_number' => 'WXY 1234',
            'type' => 'Sedan',
            'seats' => 5,
            'transmission' => 'Automatic',
            'daily_rate' => 150,
            'status' => 'available',
        ], $overrides);
    }

    /* ---------- Access control ---------- */

    public function test_customer_cannot_open_admin_pages(): void
    {
        $this->actingAs($this->customer())->get('/admin/cars')->assertForbidden();
    }

    public function test_guest_is_sent_to_login(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
    }

    /* ---------- Car CRUD (admin) ---------- */

    public function test_admin_can_create_car(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/cars', $this->carData())
            ->assertRedirect('/admin/cars')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('cars', ['plate_number' => 'WXY 1234']);
    }

    public function test_duplicate_plate_number_is_rejected(): void
    {
        $this->car(['plate_number' => 'WXY 1234']);

        $this->actingAs($this->admin())
            ->post('/admin/cars', $this->carData())
            ->assertSessionHasErrors('plate_number');
    }

    public function test_daily_rate_must_be_more_than_zero(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/cars', $this->carData(['daily_rate' => 0]))
            ->assertSessionHasErrors('daily_rate');
    }

    public function test_admin_can_update_car(): void
    {
        $car = $this->car();

        $this->actingAs($this->admin())
            ->put("/admin/cars/{$car->id}", $this->carData(['plate_number' => 'VBN 4521', 'daily_rate' => 135]))
            ->assertRedirect('/admin/cars');

        $this->assertEquals(135, (float) $car->fresh()->daily_rate);
    }

    public function test_car_with_bookings_cannot_be_deleted(): void
    {
        $car = $this->car();
        Booking::create([
            'user_id' => $this->customer()->id, 'car_id' => $car->id,
            'start_date' => now()->addDay(), 'end_date' => now()->addDays(2),
            'total_days' => 2, 'total_price' => 240,
        ]);

        $this->actingAs($this->admin())->delete("/admin/cars/{$car->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('cars', ['id' => $car->id]);
    }

    public function test_admin_can_delete_car_without_bookings(): void
    {
        $car = $this->car();

        $this->actingAs($this->admin())->delete("/admin/cars/{$car->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('cars', ['id' => $car->id]);
    }

    /* ---------- Booking (customer) ---------- */

    public function test_customer_can_book_a_car(): void
    {
        $car = $this->car();

        $this->actingAs($this->customer())->post("/cars/{$car->id}/book", [
            'start_date' => now()->addDays(1)->toDateString(),
            'end_date' => now()->addDays(3)->toDateString(),
            'payment_method' => 'cash',
        ])->assertRedirect('/my-bookings');

        $booking = Booking::first();
        $this->assertEquals(3, $booking->total_days);
        $this->assertEquals(360, (float) $booking->total_price);
        $this->assertEquals('cash', $booking->payment->method);
    }

    public function test_overlapping_dates_are_rejected(): void
    {
        $car = $this->car();
        $data = [
            'start_date' => now()->addDays(1)->toDateString(),
            'end_date' => now()->addDays(3)->toDateString(),
            'payment_method' => 'cash',
        ];

        $this->actingAs($this->customer())->post("/cars/{$car->id}/book", $data);

        $this->actingAs($this->customer())->post("/cars/{$car->id}/book", array_merge($data, [
            'start_date' => now()->addDays(3)->toDateString(),
            'end_date' => now()->addDays(5)->toDateString(),
        ]))->assertSessionHasErrors('start_date');

        $this->assertEquals(1, Booking::count());
    }

    public function test_return_date_before_pickup_is_rejected(): void
    {
        $car = $this->car();

        $this->actingAs($this->customer())->post("/cars/{$car->id}/book", [
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'payment_method' => 'cash',
        ])->assertSessionHasErrors('end_date');
    }

    /* ---------- Payment and approval ---------- */

    public function test_online_booking_cannot_be_approved_before_payment_is_verified(): void
    {
        $car = $this->car();
        $this->actingAs($this->customer())->post("/cars/{$car->id}/book", [
            'start_date' => now()->addDays(1)->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'payment_method' => 'online_transfer',
        ]);
        $booking = Booking::first();
        $admin = $this->admin();

        $this->actingAs($admin)->patch("/admin/bookings/{$booking->id}/approve")->assertSessionHas('error');
        $this->assertEquals('pending', $booking->fresh()->status);

        $booking->payment->update(['status' => 'pending_verification']);
        $this->actingAs($admin)->patch("/admin/bookings/{$booking->id}/verify-payment");
        $this->actingAs($admin)->patch("/admin/bookings/{$booking->id}/approve")->assertSessionHas('success');

        $this->assertEquals('approved', $booking->fresh()->status);
        $this->assertEquals('paid', $booking->payment->fresh()->status);
    }

    /* ---------- Profile and documents ---------- */

    public function test_customer_with_incomplete_profile_cannot_book(): void
    {
        $car = $this->car();

        $this->actingAs($this->customer(['ic_image' => null]))->post("/cars/{$car->id}/book", [
            'start_date' => now()->addDays(1)->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'payment_method' => 'cash',
        ])->assertSessionHasErrors('start_date');

        $this->assertEquals(0, Booking::count());
    }

    public function test_customer_cannot_view_another_customers_ic(): void
    {
        $owner = $this->customer();

        $this->actingAs($this->customer())->get("/documents/{$owner->id}/ic")->assertForbidden();
    }

    public function test_register_requires_ic_and_licence(): void
    {
        $this->post('/register', [
            'name' => 'Test User', 'email' => 'test@rodalink.test',
            'password' => 'password', 'password_confirmation' => 'password',
        ])->assertSessionHasErrors(['ic_number', 'phone', 'address', 'ic_image', 'license_image']);
    }

    public function test_wrong_ic_format_is_rejected(): void
    {
        $this->actingAs($this->customer())->put('/profile', [
            'name' => 'Aina', 'email' => 'aina2@rodalink.test', 'ic_number' => '0102031456',
            'phone' => '012-3456789', 'address' => 'PJ',
            'emergency_contact_name' => 'Ahmad', 'emergency_contact_phone' => '019-8765432',
        ])->assertSessionHasErrors('ic_number');
    }

    /* ---------- API ---------- */

    public function test_api_lists_cars_filtered_by_type(): void
    {
        $this->car();
        $this->car(['plate_number' => 'WTA 5090', 'model' => 'X70', 'brand' => 'Proton', 'type' => 'SUV']);

        $this->getJson('/api/cars?type=SUV')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.type', 'SUV');
    }

    public function test_api_availability_shows_clash(): void
    {
        $car = $this->car();
        Booking::create([
            'user_id' => $this->customer()->id, 'car_id' => $car->id,
            'start_date' => now()->addDays(2), 'end_date' => now()->addDays(4),
            'total_days' => 3, 'total_price' => 360,
        ]);

        $this->getJson("/api/cars/{$car->id}/availability?start=" . now()->addDays(3)->toDateString() . '&end=' . now()->addDays(6)->toDateString())
            ->assertOk()
            ->assertJsonPath('available', false);
    }

    public function test_api_unknown_car_returns_404_json(): void
    {
        $this->get('/api/cars/999/availability?start=' . now()->toDateString() . '&end=' . now()->toDateString())
            ->assertNotFound()
            ->assertJsonStructure(['message']);
    }

    public function test_api_booking_needs_token(): void
    {
        $this->postJson('/api/bookings', [])->assertUnauthorized();
    }

    public function test_api_customer_can_book_with_token(): void
    {
        $car = $this->car();
        $this->customer()->forceFill(['email' => 'aina@rodalink.test'])->save();

        $token = $this->postJson('/api/login', ['email' => 'aina@rodalink.test', 'password' => 'password'])
            ->assertOk()
            ->json('token');

        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/bookings', [
                'car_id' => $car->id,
                'start_date' => now()->addDays(1)->toDateString(),
                'end_date' => now()->addDays(2)->toDateString(),
                'payment_method' => 'cash',
            ])
            ->assertCreated()
            ->assertJsonPath('data.total_days', 2)
            ->assertJsonPath('data.status', 'pending');
    }
}