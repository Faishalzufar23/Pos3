<?php

use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\InventoryController;
use Illuminate\Support\Facades\Route;

$panel = trim(config('filament.path', env('FILAMENT_PATH', 'admin')), '/');

Route::get('login', function () {
    // redirect ke Filament login (mengambil path dari config/filament.php atau .env)
    $panel = trim(config('filament.path', env('FILAMENT_PATH', 'admin')), '/');
    return redirect()->to("/{$panel}/login");
})->name('login');

Route::get("/{$panel}/logout", function (Request $request) {
    $guard = config('filament.auth.guard', env('FILAMENT_AUTH_GUARD', 'web'));
    auth()->guard($guard)->logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/'); // kembali ke landing page
})->name('filament.logout');

// root hanya boleh diakses user yang sudah login
Route::get('/', function () {
    return view('welcome'); // ganti dengan view landing Anda jika perlu
})->middleware('auth')->name('home');

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/kasir', [KasirController::class, 'index'])->name('kasir');

Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi');

Route::resource('kategori', KategoriController::class);

Route::resource('produk', ProdukController::class);

Route::resource('inventory', InventoryController::class);
