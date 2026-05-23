<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| CONTROLLER
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\BarangMasukPabrikController;
use App\Http\Controllers\BarangMasukVanSalesController;
use App\Http\Controllers\BarangKeluarDistribusiController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\VanSalesController;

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
| AUTH
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | LOGIN PAGE
    |--------------------------------------------------------------------------
    */

    Route::get('/login', function () {

        return view('auth.login');

    })->name('login');

    /*
    |--------------------------------------------------------------------------
    | LOGIN PROCESS
    |--------------------------------------------------------------------------
    */

    Route::post('/login', function (Request $request) {

        $credentials = $request->validate([

            'email'    => ['required', 'email'],
            'password' => ['required']

        ]);

        if (Auth::attempt($credentials, $request->remember)) {

            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        return back()->with(
            'error',
            'Email atau Password salah'
        );

    })->name('login.process');

    /*
    |--------------------------------------------------------------------------
    | REGISTER PAGE
    |--------------------------------------------------------------------------
    */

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
| AUTHENTICATED PAGES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', function () {

        return view('layout.dashboard');

    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | MASTER DATA
    |--------------------------------------------------------------------------
    */

    /*
    |--------------------------------------------------------------------------
    | VAN SALES
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/vansales',
        [VanSalesController::class, 'index']
    )->name('vansales');

    Route::post(
        '/vansales',
        [VanSalesController::class, 'store']
    )->name('vansales.store');

    Route::put(
        '/vansales/{id}',
        [VanSalesController::class, 'update']
    )->name('vansales.update');

    Route::delete(
        '/vansales/{id}',
        [VanSalesController::class, 'destroy']
    )->name('vansales.destroy');

    /*
    |--------------------------------------------------------------------------
    | STOK GUDANG
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/stok-gudang',
        [StokController::class, 'index']
    )->name('stok');

    /*
    |--------------------------------------------------------------------------
    | BARANG MASUK
    |--------------------------------------------------------------------------
    */

    /*
    |--------------------------------------------------------------------------
    | BARANG MASUK DARI PABRIK
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/barang-masuk/pabrik',
        [BarangMasukPabrikController::class, 'index']
    )->name('barang.masuk.pabrik');

    Route::post(
        '/barang-masuk/pabrik',
        [BarangMasukPabrikController::class, 'store']
    )->name('barang.masuk.pabrik.store');

    /*
    |--------------------------------------------------------------------------
    | BARANG MASUK DARI VAN SALES
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/barang-masuk/van-sales',
        [BarangMasukVanSalesController::class, 'index']
    )->name('barang.masuk.vansales');

    Route::post(
        '/barang-masuk/van-sales',
        [BarangMasukVanSalesController::class, 'store']
    )->name('barang.masuk.vansales.store');

    /*
    |--------------------------------------------------------------------------
    | BARANG KELUAR
    |--------------------------------------------------------------------------
    */

    /*
    |--------------------------------------------------------------------------
    | BARANG KELUAR DISTRIBUSI
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/barang-keluar/distribusi',
        [BarangKeluarDistribusiController::class, 'index']
    )->name('barang.keluar.distribusi');

    Route::post(
        '/barang-keluar/distribusi',
        [BarangKeluarDistribusiController::class, 'store']
    )->name('barang.keluar.distribusi.store');

    /*
    |--------------------------------------------------------------------------
    | KIRIM GALON KOSONG KE PABRIK
    |--------------------------------------------------------------------------
    */

    Route::get('/barang-keluar/pabrik', function () {

        return view('layout.barang_keluar_pabrik');

    })->name('barang.keluar.pabrik');

    /*
    |--------------------------------------------------------------------------
    | TRIP VAN SALES
    |--------------------------------------------------------------------------
    */

    Route::get('/trip-vansales', function () {

        return view('layout.trip_vansales');

    })->name('trip.vansales');

});