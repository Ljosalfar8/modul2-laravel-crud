<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mahasiswa = Mahasiswa::all();
        return view('mahasiswa.index', compact('mahasiswa'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mahasiswa.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi data input
        $request->validate([
            'nim' => 'required|string|max:20|unique:mahasiswas',
            'nama' => 'required|string|max:100',
            'kelas' => 'required|string|max:10',
            'matakuliah' => 'required|string|max:50',
        ], [
            'nim.required' => 'NIM wajib diisi',
            'nim.unique' => 'NIM sudah terdaftar',
            'nama.required' => 'Nama wajib diisi',
            'kelas.required' => 'Kelas wajib diisi',
            'matakuliah.required' => 'Mata kuliah wajib diisi',
        ]);

        // Simpan data ke database
        Mahasiswa::create([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'matakuliah' => $request->matakuliah,
        ]);

        // Redirect dengan pesan sukses
        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Tidak digunakan untuk CRUD sederhana
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $nim)  // Parameter harus $nim, bukan $id
    {
        // Cari mahasiswa berdasarkan NIM
        $mahasiswa = Mahasiswa::findOrFail($nim);
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $nim)  // Parameter harus $nim, bukan $id
    {
        // Validasi data
        $request->validate([
            'nim' => 'required|string|max:20|unique:mahasiswas,nim,' . $nim . ',nim',
            'nama' => 'required|string|max:100',
            'kelas' => 'required|string|max:10',
            'matakuliah' => 'required|string|max:50',
        ], [
            'nim.required' => 'NIM wajib diisi',
            'nim.unique' => 'NIM sudah terdaftar',
            'nama.required' => 'Nama wajib diisi',
            'kelas.required' => 'Kelas wajib diisi',
            'matakuliah.required' => 'Mata kuliah wajib diisi',
        ]);

        // Cari data dan update
        $mahasiswa = Mahasiswa::findOrFail($nim);
        $mahasiswa->update([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'matakuliah' => $request->matakuliah,
        ]);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $nim)  // Parameter harus $nim, bukan $id
    {
        // Cari data dan hapus
        $mahasiswa = Mahasiswa::findOrFail($nim);
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus!');
    }
}