<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoomDeleteTest extends TestCase
{
    use RefreshDatabase;

    private function buatRoom(): Room
    {
        return Room::forceCreate([
            'name' => 'Ruang A',
            'capacity' => 10,
            'price_per_hour' => 100000,
        ]);
    }

    private function buatBooking(Room $room, string $status): Booking
    {
        return Booking::create([
            'room_id' => $room->id,
            'customer_name' => 'Rani',
            'participants' => 5,
            'booking_date' => '2026-12-05',
            'start_time' => '2026-12-05 09:00:00',
            'end_time' => '2026-12-05 11:00:00',
            'total_price' => 200000,
            'status' => $status,
        ]);
    }

    public function test_ruangan_dengan_booking_confirmed_tidak_boleh_dihapus(): void
    {
        $user = User::factory()->create();
        $room = $this->buatRoom();
        $this->buatBooking($room, 'confirmed');

        $response = $this->actingAs($user)->delete('/rooms/' . $room->id);

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('rooms', ['id' => $room->id]);
    }

    public function test_ruangan_dengan_booking_cancelled_boleh_dihapus(): void
    {
        $user = User::factory()->create();
        $room = $this->buatRoom();
        $this->buatBooking($room, 'cancelled');

        $response = $this->actingAs($user)->delete('/rooms/' . $room->id);

        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('rooms', ['id' => $room->id]);
    }

    public function test_ruangan_tanpa_booking_boleh_dihapus(): void
    {
        $user = User::factory()->create();
        $room = $this->buatRoom();

        $response = $this->actingAs($user)->delete('/rooms/' . $room->id);

        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('rooms', ['id' => $room->id]);
    }
}
