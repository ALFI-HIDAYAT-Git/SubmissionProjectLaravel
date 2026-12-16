<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function inner() // 1. inner join
    {
        $data = Peminjaman::join('anggotas', 'anggotas.id', '=', 'peminjaman.anggota_id')
            ->join('bukus', 'bukus.id', '=', 'peminjaman.buku_id')
            ->select('anggotas.nama', 'bukus.judul', 'peminjaman.tanggal_pinjam')
            ->get();

        return view('join.inner', compact('data'));
    }

    public function left() // 2. left join
    {
        $data = Anggota::leftJoin('peminjaman', 'anggotas.id', '=', 'peminjaman.anggota_id')
            ->leftJoin('bukus', 'peminjaman.buku_id', '=', 'bukus.id')
            ->select('anggotas.nama', 'bukus.judul', 'peminjaman.tanggal_pinjam')
            ->get();

        return view('join.left', compact('data'));
    }

    public function relasi() // 3. eager loading
    {
        $data = Peminjaman::with(['anggota', 'buku'])->get();

        return view('join.relasi', compact('data'));
    }

    public function aktif() // 4. has()
    {
        $data = Anggota::has('peminjaman')->get();

        return view('join.aktif', compact('data'));
    }

    public function jumlah() // 5. withCount()
    {
        $data = Anggota::withCount('peminjaman')->get();

        return view('join.jumlah', compact('data'));
    }

    // Endpoint JSON Pertemuan IX
    public function apiInner()
    {
        $data = Peminjaman::join('anggotas', 'anggotas.id', '=', 'peminjaman.anggota_id')
            ->join('bukus', 'bukus.id', '=', 'peminjaman.buku_id')
            ->select('peminjaman.id', 'anggotas.nama', 'bukus.judul', 'peminjaman.tanggal_pinjam')
            ->get();

        return response()->json($data);
    }

    public function apiLeft()
    {
        $data = Anggota::leftJoin('peminjaman', 'anggotas.id', '=', 'peminjaman.anggota_id')
            ->leftJoin('bukus', 'peminjaman.buku_id', '=', 'bukus.id')
            ->select('anggotas.id', 'anggotas.nama', 'bukus.judul', 'peminjaman.tanggal_pinjam')
            ->get();

        return response()->json($data);
    }

    public function apiRelasi()
    {
        $data = Peminjaman::with(['anggota', 'buku'])->get();

        return response()->json($data);
    }

    public function apiAktif()
    {
        $data = Anggota::has('peminjaman')->get();

        return response()->json($data);
    }

    public function apiJumlah()
    {
        $data = Anggota::withCount('peminjaman')->get();

        return response()->json($data);
    }
}