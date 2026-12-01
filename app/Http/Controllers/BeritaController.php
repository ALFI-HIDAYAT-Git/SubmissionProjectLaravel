<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index()
    {
        $beritas = Berita::latest()->get();

        return view('berita.index', compact('beritas'));
    }

    public function create()
    {
        $kategoris = ['Politik', 'Ekonomi', 'Olahraga', 'Teknologi', 'Pendidikan'];

        return view('berita.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_berita' => 'required',
            'isi_berita' => 'required',
            'kategori_berita' => 'required',
        ]);

        Berita::create($validated);

        return redirect()->route('berita.index')
            ->with('success', 'Data berhasil ditambahkan');
    }
}
