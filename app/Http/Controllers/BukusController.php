<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;

class BukusController extends Controller
{
    // Menampilkan daftar buku
    public function index()
    {
        $bukus = Buku::all();
        return view('bukus.index', compact('bukus'));
    }

    // Menampilkan form tambah buku
    public function create()
    {
        return view('bukus.create');
    }

    // Menyimpan data buku baru
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'judul' => 'required|min:5',
            'pengarang' => ['required', 'regex:/^[a-zA-Z\s]+$/'],
            'tahun_terbit' => 'required|numeric|min:1900|max:2026',
            'sinopsis' => 'nullable|string'
        ], [
            'judul.required' => 'Judul buku wajib diisi!',
            'judul.min' => 'Judul buku minimal 5 karakter!',

            'pengarang.required' => 'Pengarang wajib diisi!',
            'pengarang.regex' => 'Pengarang hanya boleh berisi huruf!',

            'tahun_terbit.required' => 'Tahun terbit wajib diisi!',
            'tahun_terbit.numeric' => 'Tahun terbit harus berupa angka!',
            'tahun_terbit.min' => 'Tahun terbit minimal 1900!',
            'tahun_terbit.max' => 'Tahun terbit maksimal 2026!'
        ]);

        Buku::create($validatedData);

        return redirect('/bukus')
            ->with('success', 'Buku berhasil ditambahkan!');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        return view('bukus.edit', compact('buku'));
    }

    // Memproses update data buku
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'judul' => 'required|min:5',
            'pengarang' => ['required', 'regex:/^[a-zA-Z\s]+$/'],
            'tahun_terbit' => 'required|numeric|min:1900|max:2026',
            'sinopsis' => 'nullable|string'
        ], [
            'judul.required' => 'Judul buku wajib diisi!',
            'judul.min' => 'Judul buku minimal 5 karakter!',

            'pengarang.required' => 'Pengarang wajib diisi!',
            'pengarang.regex' => 'Pengarang hanya boleh berisi huruf!',

            'tahun_terbit.required' => 'Tahun terbit wajib diisi!',
            'tahun_terbit.numeric' => 'Tahun terbit harus berupa angka!',
            'tahun_terbit.min' => 'Tahun terbit minimal 1900!',
            'tahun_terbit.max' => 'Tahun terbit maksimal 2026!'
        ]);

        $buku = Buku::findOrFail($id);
        $buku->update($validatedData);

        return redirect('/bukus')
            ->with('success', 'Data buku berhasil diubah!');
    }

    // Menghapus data buku
    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();

        return redirect('/bukus')
            ->with('success', 'Buku berhasil dihapus!');
    }
}