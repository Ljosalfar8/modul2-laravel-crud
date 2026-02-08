<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

// Route untuk CRUD Mahasiswa
Route::resource('mahasiswa', MahasiswaController::class);

// Route default
Route::get('/', function () {
    return redirect()->route('mahasiswa.index');
});

Route::get('/tambah-data-test', function () {
   App\Models\Mahasiswa::create([
       'nim' => '20210001',
       'nama' => 'Andi Wijaya',
       'kelas' => 'TI-1A',
       'matakuliah' => 'Pemrograman Web'
   ]);

   App\Models\Mahasiswa::create([
       'nim' => '20210002',
       'nama' => 'Siti Nurhaliza',
       'kelas' => 'TI-1B',
       'matakuliah' => 'Basis Data'
   ]);

   App\Models\Mahasiswa::create([
       'nim' => '20210003',
       'nama' => 'Budi Santoso',
       'kelas' => 'TI-1C',
       'matakuliah' => 'Algoritma'
   ]);

   return 'Data berhasil ditambahkan!';
});