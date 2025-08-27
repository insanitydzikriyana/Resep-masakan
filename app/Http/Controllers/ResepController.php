<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Resep;

class ResepController extends Controller
{
public function index(Request $request)
{
    $search = $request->input('search');

    $resep = Resep::query()
        ->when($search, function($query, $search) {
            return $query->where('nama_makanan', 'like', "%{$search}%")
                         ->orWhere('asal_makanan', 'like', "%{$search}%");
        })
        ->get();

    // Resep hanya milik user login
    $resepUser = Resep::where('id_user', session('id_user'))->get();

    return view('dashboard.index', compact('resep', 'resepUser', 'search'));
}



public function create()
{
    return view('resep.create');
}

public function store(Request $request)
{
    $data = $request->validate([
        'nama_makanan' => 'required|string|max:100',
        'asal_makanan' => 'required|string|max:100',
        'deskripsi' => 'nullable|string',
        'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
    ]);

    // simpan id user pemilik resep
    $data['id_user'] = session('id_user');

    if ($request->hasFile('gambar')) {
        $file = $request->file('gambar');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('images'), $filename);
        $data['gambar'] = $filename;
    }

    Resep::create($data);

    return redirect()->route('makanan.saya')->with('success', 'Resep berhasil ditambahkan!');
}


public function destroy($id)
{
    $resep = resep::findorfail($id);
    //kalau ada gambar ,hapus juga dar folder
     if ($resep->gambar) {
        $path = public_path('images/' . $resep->gambar);
        if (is_file($path)) {
            @unlink($path);
        }
    }
    $resep->delete();
    return redirect()->route('dashboard')->with('success','resep berhasil di hapus');
}
public function edit($id)
{
    $resep = resep::findorfail($id);
    return view('resep.edit', compact('resep'));
}

public function update(request $request , $id)
{
    $request->validate([
        'nama_makanan'=>'required|string|max:255',
        'asal_makanan'=>'required|string|max:255',
        'deskripsi'=>'required|string',
        'gambar'=>'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);
    $resep = resep::findorfail($id);

    // update field
    $resep->nama_makanan = $request->nama_makanan;
    $resep->asal_makanan = $request->asal_makanan;
    $resep->deskripsi = $request->deskripsi;

    //jika ada gambar baru
    if ($request->hasfile('gambar')){
        //hapus gambar lama
        if ($resep->gambar && file_exists(Public_path('images/', $resep->gambar))){
            unlink(public_path('images/',$resep->gambar));
        }
        
        //upload baru
        $file =$request->file('gambar');
        $filename =time().'-'. $file->getclientoriginalname();
        $file->move(public_path('images'), $filename);

        $resep->gambar = $filename;

    }
    $resep->save();
    return redirect()->route('dashboard')->with('success',' Resep Telah di Perbaharui');

}

public function makananSaya()
{
    // Ambil id user dari session
    $idUser = session('id_user');

    // Ambil resep hanya milik user ini
    $resepUser = \App\Models\Resep::where('id_user', $idUser)->get();

    // Kirim ke view
    return view('dashboard.makanan_saya', compact('resepUser'));
}


}
