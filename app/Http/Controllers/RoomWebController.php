<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomWebController extends Controller
{
    public function index()
    {
        $rooms = Room::latest()->get();

        return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('rooms.create');
    }

    public function store(Request $request)
    {
        // Hapus titik pemisah ribuan dari harga sebelum validasi
        $request->merge([
            'price_per_hour' => str_replace('.', '', $request->price_per_hour ?? ''),
        ]);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'price_per_hour' => 'required|integer|min:0',
            'facilities' => 'nullable|string',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Upload foto ruangan
        $validated['image'] = $request->file('image')->store('rooms', 'public');

        // Ubah fasilitas menjadi array
        $validated['facilities'] = $request->facilities
            ? array_map('trim', explode(',', $request->facilities))
            : [];

        Room::create($validated);

        return redirect()->route('rooms.index')
            ->with('success', 'Room successfully added!');
    }

    public function edit(Room $room)
    {
        return view('rooms.edit', compact('room'));
    }

    public function update(Request $request, Room $room)
    {
        $request->merge([
            'price_per_hour' => str_replace('.', '', $request->price_per_hour ?? ''),
        ]);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'price_per_hour' => 'required|integer|min:0',
            'facilities' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $validated['facilities'] = $request->facilities
            ? array_map('trim', explode(',', $request->facilities))
            : [];

        $room->update($validated);

        return redirect()->route('rooms.index')
            ->with('success', 'Room successfully updated!');
    }

    public function destroy(Room $room)
    {
        if ($room->bookings()->where('status', 'confirmed')->exists()) {
            return redirect()->route('rooms.index')
                ->with('error', 'Room cannot be deleted because it has active bookings.');
        }

        $room->delete();

        return redirect()->route('rooms.index')
            ->with('success', 'Room successfully deleted!');
    }
    // GET: Mengecek ketersediaan ruang untuk Kalender (mereturn JSON)
    public function ketersediaan(Request $request, $id)
    {
        $tanggal = $request->query('tanggal', now()->format('Y-m-d'));

        // Asumsi nama kolom di tabel bookings yang baru: room_id, start_time, end_time
        $bookings = \App\Models\Booking::where('room_id', $id)
            ->where('status', 'confirmed') // Mengikuti status dari fungsi destroy()
            ->whereDate('start_time', $tanggal)
            ->get(['start_time', 'end_time']);

        return response()->json([
            'room_id' => (int) $id,
            'tanggal' => $tanggal,
            'jadwal_terpakai' => $bookings
        ], 200);
    }
}

