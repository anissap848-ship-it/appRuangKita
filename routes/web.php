<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json(['message' => 'Welcome to RuangKita API']);
});

Route::get('/health', function () {
    try {
        DB::connection()->getPdo();
        return response()->json(['status' => 'healthy', 'database' => 'ok'], 200);
    } catch (\Exception $e) {
        return response()->json(['status' => 'unhealthy', 'database' => 'error'], 500);
    }
});
