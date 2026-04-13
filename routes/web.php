<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController;

Route::get('/', function () {
    return view('login.login');
})->name('landing');

Route::get('/role', function () {
    return view('login.role');
})->name('role.selection');

Route::get('/login/{role}', function ($role) {
    return view('login.auth', compact('role'));
})->name('login.form');

Route::post('/login', function () {
    // Placeholder login logic
    $role = request('role');
    if ($role == 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('siswa.dashboard');
})->name('login.submit');

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

Route::get('/siswa/dashboard', function () {
    $books = App\Models\Buku::all();
    return view('siswa.dashboard', compact('books'));
})->name('siswa.dashboard');

Route::resource('books', BukuController::class)->names([
    'index' => 'buku.index',
    'create' => 'buku.create',
    'store' => 'buku.store',
    'show' => 'buku.show',
    'edit' => 'buku.edit',
    'update' => 'buku.update',
    'destroy' => 'buku.destroy',
]);

Route::get('siswa/pengembalian', [PeminjamanController::class, 'pengembalian'])->name('peminjaman.pengembalian');
Route::get('siswa/history', [PeminjamanController::class, 'history'])->name('peminjaman.history');
Route::resource('admin/siswa', App\Http\Controllers\SiswaController::class)->names([
    'index' => 'siswa.index',
    'create' => 'siswa.create',
    'store' => 'siswa.store',
    'show' => 'siswa.show',
    'edit' => 'siswa.edit',
    'update' => 'siswa.update',
    'destroy' => 'siswa.destroy',
]);

Route::resource('siswa/peminjaman', PeminjamanController::class)->names([
    'index' => 'peminjaman.index',
    'create' => 'peminjaman.create',
    'store' => 'peminjaman.store',
    'show' => 'peminjaman.show',
    'edit' => 'peminjaman.edit',
    'update' => 'peminjaman.update',
    'destroy' => 'peminjaman.destroy',
]);

Route::patch('admin/peminjaman/{id}/status', [PeminjamanController::class, 'updateStatus'])->name('peminjaman.updateStatus');
