<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Resep;

class KategoriController extends Controller
{
    public function show($nama)
    {
        // Ambil resep berdasarkan kategori
        $reseps = Resep::where('kategori', $nama)->get();

        return view('kategori.show', compact('reseps', 'nama'));
    }
}
