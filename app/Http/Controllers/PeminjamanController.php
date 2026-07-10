<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Anggota;
use App\Models\Buku;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    // 1. Menampilkan Semua Transaksi Peminjaman
    public function index()
    {
        // Mengambil data peminjaman beserta relasi data anggota dan buku
        $peminjamans = Peminjaman::with(['anggota', 'buku'])->latest()->paginate(10);
        return view('peminjaman.index', compact('peminjamans'));
    }

    // 2. Menampilkan Form Transaksi Baru (Pilihan Dropdown)
    public function create()
    {
        $anggotas = Anggota::all();
        $bukus = Buku::where('stok', '>', 0)->get(); // Hanya buku yang stoknya ada
        return view('peminjaman.create', compact('anggotas', 'bukus'));
    }

    // 3. Menyimpan Transaksi Peminjaman Baru
    public function store(Request $request)
    {
        $request->validate([
            'anggota_id' => 'required',
            'buku_id'    => 'required',
            'tgl_pinjam' => 'required|date',
        ]);

        // Buat data transaksi
        Peminjaman::create([
            'anggota_id' => $request->anggota_id,
            'buku_id'    => $request->buku_id,
            'tgl_pinjam' => $request->tgl_pinjam,
            'status'     => 'Dipinjam',
        ]);

        // Kurangi stok buku otomatis sebesar 1
        $buku = Buku::findOrFail($request->buku_id);
        $buku->decrement('stok');

        return redirect()->route('peminjaman.index')->with('msg', 'Transaksi peminjaman berhasil dicatat!');
    }

    // 4. Proses Pengembalian Buku (Aksi Tombol Kembalikan)
    public function kembalikanBuku($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $peminjaman->update([
            'status'      => 'Dikembalikan',
            'tgl_kembali' => date('Y-m-d'),
        ]);

        // Kembalikan stok buku otomatis ditambah 1
        $buku = Buku::findOrFail($peminjaman->buku_id);
        $buku->increment('stok');

        return redirect()->route('peminjaman.index')->with('msg', 'Buku telah berhasil dikembalikan!');
    }

    // 5. ✅ BARU: Halaman Laporan Peminjaman
    public function laporan()
    {
        $peminjamans  = Peminjaman::with(['anggota', 'buku'])->latest()->get();
        $total_pinjam = Peminjaman::where('status', 'Dipinjam')->count();
        $total_kembali = Peminjaman::where('status', 'Dikembalikan')->count();

        return view('peminjaman.laporan', compact('peminjamans', 'total_pinjam', 'total_kembali'));
    }
}
