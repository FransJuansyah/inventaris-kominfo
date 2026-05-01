<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));

// Auth
Route::get('/login', fn() => view('auth.login'))->name('login');
Route::post('/login', function () {
    return back()->withErrors(['username' => 'Back-end belum aktif.']);
})->name('login.post');

// Dashboard
Route::get('/dashboard', fn() => view('dashboard.index'))->name('dashboard');

// Perangkat
Route::get('/perangkat', fn() => view('perangkat.index'))->name('perangkat.index');
Route::get('/perangkat/create', fn() => view('perangkat.create'))->name('perangkat.create');
Route::get('/perangkat/{id}/edit', fn($id) => view('perangkat.edit'))->name('perangkat.edit');

// Pegawai
Route::get('/pegawai', fn() => view('pegawai.index'))->name('pegawai.index');
Route::get('/pegawai/create', fn() => view('pegawai.create'))->name('pegawai.create');
Route::get('/pegawai/{id}/edit', fn($id) => view('pegawai.edit'))->name('pegawai.edit');

// Peminjaman
Route::get('/peminjaman', fn() => view('dashboard.index'))->name('peminjaman.index');
Route::get('/peminjaman/create', fn() => view('dashboard.index'))->name('peminjaman.create');

// Laporan
Route::get('/laporan', fn() => view('dashboard.index'))->name('laporan.index');

// User
Route::get('/user', fn() => view('dashboard.index'))->name('user.index');