<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/*
|--------------------------------------------------------------------------
| CONTROLLER
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\LaporanVanSalesController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DistribusiController;
use App\Http\Controllers\admin\AdminDashboardController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\VanSalesController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\BarangMasukPabrikController;
use App\Http\Controllers\BarangMasukVanSalesController;
use App\Http\Controllers\BarangKeluarDistribusiController;
use App\Http\Controllers\BarangKeluarPabrikController;

/*
|--------------------------------------------------------------------------
| WELCOME
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect('/login');
});

/*
|--------------------------------------------------------------------------
| GUEST (TIDAK LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/login', function (Request $request) {
        $request->validate([
            'nik'      => 'required',
            'password' => 'required'
        ]);

        $user = \App\Models\User::where('nik', $request->nik)->first();

        if (!$user) {
            return back()->with('error', 'NIK tidak ditemukan');
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Password salah');
        }

        Auth::login($user, $request->remember);
        $request->session()->regenerate();

        if ($user->role == 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('dashboard');
    })->name('login.process');

    Route::get('/register', function () {
        return view('auth.register');
    })->name('register');
});

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
})->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| ROUTE YANG MEMERLUKAN LOGIN + PREVENT BACK
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'prevent.back'])->group(function () {

    // DASHBOARD STAFF
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // DASHBOARD ADMIN
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    // =============================================================
    // DATA STAFF (LENGKAP)
    // =============================================================
    Route::get('/staff', [StaffController::class, 'index'])->name('staff');
    Route::get('/staff/tambah', function () {
        return view('admin.tambah_staff');
    })->name('staff.create');
    Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
    Route::delete('/staff/{id}', [StaffController::class, 'destroy'])->name('staff.destroy'); // PERBAIKAN: tambah route hapus
    Route::get('/staff/{staff}/edit', [StaffController::class, 'edit'])->name('staff.edit');
    Route::put('/staff/{staff}', [StaffController::class, 'update'])->name('staff.update');
    // =============================================================
    // VAN SALES
    // =============================================================
    Route::get('/vansales', [VanSalesController::class, 'index'])->name('vansales');
    Route::post('/vansales', [VanSalesController::class, 'store'])->name('vansales.store');
    Route::put('/vansales/{id}', [VanSalesController::class, 'update'])->name('vansales.update');
    Route::delete('/vansales/{id}', [VanSalesController::class, 'destroy'])->name('vansales.destroy');

    // LAPORAN VAN SALES PDF
    Route::get('/vansales/laporan', [VanSalesController::class, 'laporan'])->name('vansales.laporan');
    Route::get('/vansales/pdf-harian', [BarangKeluarDistribusiController::class, 'pdfHarian'])->name('vansales.pdf.harian');

    // =============================================================
    // STOK GUDANG (STAFF)
    // =============================================================
    Route::get('/stok-gudang', [StokController::class, 'index'])->name('stok');

    // =============================================================
    // ADMIN STOK (khusus admin)
    // =============================================================
    Route::get('/admin/stok', [StokController::class, 'adminIndex'])->name('admin.stok');

    // =============================================================
    // BARANG MASUK PABRIK
    // =============================================================
    Route::get('/barang-masuk/pabrik', [BarangMasukPabrikController::class, 'index'])->name('barang.masuk.pabrik');
    Route::post('/barang-masuk/pabrik', [BarangMasukPabrikController::class, 'store'])->name('barang.masuk.pabrik.store');

    // =============================================================
    // BARANG MASUK VAN SALES
    // =============================================================
    Route::get('/barang-masuk/van-sales', [BarangMasukVanSalesController::class, 'index'])->name('barang.masuk.vansales');
    Route::post('/barang-masuk/van-sales', [BarangMasukVanSalesController::class, 'store'])->name('barang.masuk.vansales.store');

    // =============================================================
    // BARANG KELUAR DISTRIBUSI
    // =============================================================
    Route::get('/barang-keluar/distribusi', [BarangKeluarDistribusiController::class, 'index'])->name('barang.keluar.distribusi');
    Route::post('/barang-keluar/distribusi', [BarangKeluarDistribusiController::class, 'store'])->name('barang.keluar.distribusi.store');
    Route::get('/barang-keluar/distribusi/cetak/{id}', [BarangKeluarDistribusiController::class, 'cetak'])->name('barang.keluar.distribusi.cetak');

    // =============================================================
    // BARANG KELUAR PABRIK
    // =============================================================
    Route::get('/barang-keluar/pabrik', [BarangKeluarPabrikController::class, 'index'])->name('barang.keluar.pabrik');
    Route::post('/barang-keluar/pabrik', [BarangKeluarPabrikController::class, 'store'])->name('barang.keluar.pabrik.store');

    // =============================================================
    // TRIP VAN SALES
    // =============================================================
    Route::get('/trip-vansales', function () {
        return view('layout.trip_vansales');
    })->name('trip.vansales');

    // =============================================================
    // HISTORI DISTRIBUSI (ADMIN)
    // =============================================================
    Route::get('/admin/distribusi', [DistribusiController::class, 'index'])->name('admin.distribusi');

// LAPORAN PENJUALAN VAN SALES
Route::get('/laporan-van-sales', [LaporanVanSalesController::class, 'index'])->name('laporan.van-sales');
Route::post('/laporan-van-sales', [LaporanVanSalesController::class, 'index'])->name('laporan.van-sales.update'); // <-- beri nama
Route::get('/laporan-van-sales/export', [LaporanVanSalesController::class, 'export'])->name('laporan.van-sales.export');
});