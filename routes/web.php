<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoomWebController;

// LOGIN & REGISTER (khusus pengguna yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'loginProcess'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'register'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'registerProcess'])
        ->name('register.process');
});

// LOGOUT (khusus pengguna yang sudah login)
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// CRUD RUANGAN (harus login)
Route::middleware('auth')->group(function () {
    Route::get('/', [RoomWebController::class, 'index'])
        ->name('rooms.index');

    Route::get('/rooms/create', [RoomWebController::class, 'create'])
        ->name('rooms.create');

    Route::post('/rooms', [RoomWebController::class, 'store'])
        ->name('rooms.store');

    Route::get('/rooms/{room}/edit', [RoomWebController::class, 'edit'])
        ->name('rooms.edit');

    Route::put('/rooms/{room}', [RoomWebController::class, 'update'])
        ->name('rooms.update');

    Route::delete('/rooms/{room}', [RoomWebController::class, 'destroy'])
        ->name('rooms.destroy');

    Route::get('/rooms/{id}/ketersediaan', [\App\Http\Controllers\RoomWebController::class, 'ketersediaan'])
        ->name('rooms.ketersediaan');
});

// HEALTH CHECK (untuk DevOps)
Route::get('/health', function () {
    // Sengaja dirusak untuk demo rollback (aktif jika file penanda ada di image)
    if (file_exists(base_path('.break_health'))) {
        return response()->json([
            'status' => 'unhealthy',
            'reason' => 'sengaja dirusak untuk demo rollback'
        ], 500);
    }

    try {
        DB::connection()->getPdo();

        return response()->json([
            'status' => 'healthy',
            'database' => 'ok'
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'unhealthy',
            'database' => 'error'
        ], 500);
    }
});
