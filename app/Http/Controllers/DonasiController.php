<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donasi;
use App\Models\KategoriDonasi;
use App\Models\Donatur;

class DonasiController extends Controller
{
    
    public function beranda()
    {
        return view('beranda');
    }

    
    public function create()
    {
        
        $categories = KategoriDonasi::all();

        return view('donasi.form', compact('categories')); // Ganti 'form' dengan 'donasi.form'
    }

    
    public function store(Request $request)
    {
        
        $validated = $request->validate([
            'nama_donatur' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'no_hp' => 'required|string|max:15',
            'kategori_id' => 'required|exists:kategori_donasi,id',
            'nominal' => 'required|integer|min:1',
            'tanggal_donasi' => 'required|date',
            'pesan' => 'nullable|string'
        ]);

        
        $donatur = Donatur::firstOrCreate(
            ['email' => $validated['email']],
            [
                'nama_donatur' => $validated['nama_donatur'],
                'no_hp' => $validated['no_hp']
            ]
        );

        
        $donasi = new Donasi();
        $donasi->donatur_id = $donatur->id;
        $donasi->kategori_id = $validated['kategori_id'];
        $donasi->nominal = $validated['nominal'];
        $donasi->tanggal_donasi = $validated['tanggal_donasi'];
        $donasi->pesan = $validated['pesan'] ?? null;
        $donasi->save();

        
        return redirect()->route('home')->with('success', 'Donasi berhasil dikirim! Terima kasih atas kontribusi Anda.');
    }

    
    public function daftarDonasi()
    {
        
        $donations = Donasi::with(['donatur', 'kategori'])->latest()->get();

        return view('donasi.index', compact('donations'));
    }
}