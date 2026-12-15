<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HewanController;
use App\Models\Hewan;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('public.home', [
        'hewans' => Hewan::latest()->get(),
        'totalHewan' => Hewan::count(),
        'totalJenis' => Hewan::query()->distinct('jenis')->count('jenis'),
    ]);
})->name('home');

Route::get('/hewan/{hewan}', function (Hewan $hewan) {
    return view('public.show', compact('hewan'));
})->name('public.hewan.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth')
    ->group(function () {
        Route::get('/', fn () => redirect()->route('admin.hewans.index'))->name('dashboard');
        Route::get('/laporan/pdf', [HewanController::class, 'exportPdf'])->name('hewans.pdf');
        Route::resource('hewans', HewanController::class);
    });
Route::get('/test-db', function () {
    try {
        \Illuminate\Support\Facades\DB::connection('mysql')->getPdo();

        return response()->json([
            'default_connection' => config('database.default'),
            'mysql_connection' => 'Connected',
            'database' => config('database.connections.mysql.database'),
        ]);

    } catch (\Throwable $e) {
        return response()->json([
            'default_connection' => config('database.default'),
            'mysql_connection' => 'Failed',
            'error' => $e->getMessage(),
        ], 500);
    }
});