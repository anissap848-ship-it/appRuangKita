<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Room;
use App\Models\Booking;

class RoomBusinessTest extends TestCase
{
    use RefreshDatabase; // Memastikan database di-reset setelah di-test agar tidak nyampah

    public function test_guest_cannot_access_dashboard_and_redirected_to_login()
    {
        // Akses route '/' (rooms.index) tanpa login
        $response = $this->get('/');

        // Harus dilempar ke halaman login
        $response->assertRedirect('/login');
    }

    public function test_room_cannot_be_deleted_if_has_confirmed_booking()
    {
        // 1. Buat user dan login
        $user = User::factory()->create();

        // 2. Buat data ruangan buatan
        $room = Room::create([
            'name' => 'Ruang Rapat Eksekutif',
            'capacity' => 10,
            'price_per_hour' => 50000,
            'description' => 'Ruang testing',
            'image' => 'dummy.png'
        ]);

        // 3. Buat booking dengan status confirmed untuk ruangan tersebut
        Booking::create([
            'room_id' => $room->id,
            'user_id' => $user->id,
            'start_time' => now()->addDay(),
            'end_time' => now()->addHours(26),
            'status' => 'confirmed'
        ]);

        // 4. Coba hapus ruangan
        $response = $this->actingAs($user)->delete('/rooms/' . $room->id);

        // 5. Harus gagal dihapus dan muncul pesan error
        $response->assertRedirect(route('rooms.index'));
        $response->assertSessionHas('error', 'Room cannot be deleted because it has active bookings.');

        // Pastikan ruangan masih ada di database
        $this->assertDatabaseHas('rooms', ['id' => $room->id]);
    }

    public function test_ketersediaan_kalender_endpoint_returns_valid_json()
    {
        $user = User::factory()->create();

        $room = Room::create([
            'name' => 'Ruang Rapat B',
            'capacity' => 5,
            'price_per_hour' => 30000,
            'image' => 'dummy2.png'
        ]);

        // Akses endpoint ketersediaan yang tadi kamu buat
        $response = $this->actingAs($user)->getJson('/rooms/' . $room->id . '/ketersediaan?tanggal=' . now()->format('Y-m-d'));

        // Harus mengembalikan HTTP 200 dan struktur JSON kalender
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'room_id',
            'tanggal',
            'jadwal_terpakai'
        ]);
    }
}
