<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    // Tampilkan semua buku
    public function index()
    {
        $bukus = Buku::with('kategori')->get();
        return view('buku.index', compact('bukus'));
    }

    // Tampilkan form tambah buku
    public function create()
    {
        $kategoris = Kategori::all();
        return view('buku.create', compact('kategoris'));
    }

    // Simpan buku
    public function store(Request $request)
    {
        $request->validate([
            'kode_buku' => 'required',
            'pengarang' => 'required',
            'id_kategori' => 'required'
        ]);

        Buku::create([
            'kode_buku' => $request->kode_buku,
            'pengarang' => $request->pengarang,
            'id_kategori' => $request->id_kategori
        ]);

        return redirect()->route('buku.index')
        ->with('success', 'Buku berhasil ditambahkan');
    }

    // Hapus buku
    public function destroy(Buku $buku)
    {
        $buku->delete();

        return redirect()->route('buku.index')
        ->with('success', 'Buku berhasil dihapus');
    }
}
