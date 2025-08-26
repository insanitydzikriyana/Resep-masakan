<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Resep;

class ResepController extends Controller
{
    public function index(Request $request)
{
    $query = $request->input('search');
    $resep = \App\Models\Resep::when($query, function($q) use ($query) {
        $q->where('nama_makanan', 'like', "%$query%");
    })->get();

    return view('dashboard.index', compact('resep'));
}

}
