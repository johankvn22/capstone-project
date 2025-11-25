<?php

use App\Livewire\Auth\LoginPage;
use App\Livewire\HomePage;
use App\Livewire\Properti\Detail;
use App\Livewire\Properti\Search;
use Illuminate\Support\Facades\Route;

Route::get('/', HomePage::class);
Route::get('/properti', Detail::class)->name('properti');
Route::get('/search', Search::class)->name('search');
Route::get('/login', LoginPage::class)->name('login');
Route::get('/logout', function() {
    auth()->logout();
    return redirect('/');
})->middleware('auth')->name('logout');

Route::group([
    'prefix' => 'kos',
    'middleware' => ['auth'],
], function() {
    Route::get('/dashboard', App\Livewire\Overkos\Dashboard::class)->name('overkos.dashboard');
    Route::get('/tambah-properti', App\Livewire\Overkos\TambahProperti::class)->name('overkos.tambahProperti');
    Route::get('/kelola-properti', App\Livewire\Overkos\KelolaProperti::class)->name('overkos.kelolaProperti');
    Route::get('/kelola-properti/detail', App\Livewire\Overkos\KelolaPropertiEdit::class)->name('overkos.kelolaPropertiDetail');
});
Route::group([
    'prefix' => 'admin',
    'middleware' => ['auth'],
], function() {
    Route::get('/dashboard', App\Livewire\Admin\Dashboard::class)->name('admin.dashboard');
    Route::get('/cek-perubahan-data', App\Livewire\Admin\CekPerubahanData::class)->name('admin.cekPerubahanData');
    Route::get('/cek-perubahan-data/detail', App\Livewire\Admin\CekPerubahanDataDetail::class)->name('admin.cekPerubahanDataDetail');
    Route::get('/cek-validasi-data', App\Livewire\Admin\CekValidasiData::class)->name('admin.cekValidasiData');
    Route::get('/cek-validasi-data/detail', App\Livewire\Admin\CekValidasiDataDetail::class)->name('admin.cekValidasiDataDetail');
    Route::get('/kelola-akun', App\Livewire\Admin\KelolaAkun::class)->name('admin.kelolaAkun');
    Route::get('/kelola-akun/tambah', App\Livewire\Admin\KelolaAkun\Tambah::class)->name('admin.kelolaAkunTambah');
    Route::get('/kelola-akun/detail', App\Livewire\Admin\KelolaAkun\Detail::class)->name('admin.kelolaAkunDetail');
    Route::get('/kelola-akun/edit', App\Livewire\Admin\KelolaAkun\Edit::class)->name('admin.kelolaAkunEdit');
    Route::get('/atur-kategori', App\Livewire\Admin\AturKategori::class)->name('admin.aturKategori');
});

Route::post('/remove-flash', function () {
    session()->forget('success');
    session()->forget('error');
    return response()->json(['status' => 'Flash removed']);
});