<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    // 1. Menampilkan Tabel Semua Buku
    public function index(Request $request)
{
    $search = $request->get('search');
    
    // Jika ada kata kunci pencarian, filter berdasarkan judul atau kode buku
    if ($search) {
        $bukus = Buku::where('judul', 'LIKE', "%$search%")
                     ->orWhere('kode_buku', 'LIKE', "%$search%")
                     ->get();
    } else {
        $bukus = Buku::all();
    }

    return view('buku.index', compact('bukus', 'search'));
}

    // 2. Menampilkan Form Tambah Buku
    public function create()
    {
        return view('buku.create');
    }

    // 3. Menyimpan Buku Baru ke Database
    public function store(Request $request)
    {
        $request->validate([
            'kode_buku' => 'required|unique:bukus,kode_buku',
            'judul' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun' => 'required|numeric',
            'stok' => 'required|numeric',
        ]);

        Buku::create($request->all());
        return redirect()->route('buku.index')->with('msg', 'Buku baru berhasil ditambahkan!');
    }

    // 4. Menampilkan Form Edit Buku
    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        return view('buku.edit', compact('buku'));
    }

    // 5. Mengupdate Data Buku di Database
    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);
        
        $request->validate([
            'kode_buku' => 'required|unique:bukus,kode_buku,'.$id,
            'judul' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun' => 'required|numeric',
            'stok' => 'required|numeric',
        ]);

        $buku->update($request->all());
        return redirect()->route('buku.index')->with('msg', 'Data buku berhasil diperbarui!');
    }

    // 6. Menghapus Buku
    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();
        return redirect()->route('buku.index')->with('msg', 'Buku berhasil dihapus!');
    }
}