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

        // resep hanya milik user login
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
        'deskripsi'    => 'nullable|string',
        'gambar'       => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
    ]);

    // ✅ Ambil id_user dari session (hasil login)
    $idUser = session('id_user');
    if (!$idUser) {
        return redirect()->route('login')->withErrors(['login' => 'Silakan login dulu']);
    }

    $data['id_user'] = $idUser;

    // ✅ Upload gambar kalau ada
    if ($request->hasFile('gambar')) {
$file = $request->file('gambar');
$filename = time() . '_' . $file->getClientOriginalName();
$file->move(public_path('images'), $filename);
$data['gambar'] = $filename;

    }

    // ✅ Simpan ke database
    Resep::create($data);

    // ✅ Setelah simpan redirect ke halaman makanan saya
    return redirect()->route('makanan.saya')->with('success', 'Resep berhasil ditambahkan!');
}

  public function makananSaya()
{
    $idUser = session('id_user');

    // Ambil user login
    $user = \App\Models\UserLogin::find($idUser);

    // Ambil resep milik user dengan relasi
    $resepUser = $user ? $user->resep : collect();

    return view('dashboard.makanan_saya', compact('resepUser'));
}
public function edit($id)
{
    $resep = Resep::findOrFail($id);

    return view('resep.edit', compact('resep'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'nama_makanan' => 'required|string|max:100',
        'asal_makanan' => 'required|string|max:100',
        'deskripsi'    => 'nullable|string',
        'gambar'       => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
    ]);

    $resep = Resep::findOrFail($id);

    $resep->nama_makanan = $request->nama_makanan;
    $resep->asal_makanan = $request->asal_makanan;
    $resep->deskripsi    = $request->deskripsi;

    if ($request->hasFile('gambar')) {
        $file = $request->file('gambar');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('images'), $filename);
        $resep->gambar = $filename;
    }

    $resep->save();

    return redirect()->route('makanan.saya')->with('success', 'Resep berhasil diperbarui!');
}
    public function destroy($id){
        $resep = resep::findorfail($id);
        if ($resep->gambar){
            $path = public_path('images/',$resep->gambar);
            if(is_file($path)){
                unlink($path);
            }
        }
        $resep->delete();
        return redirect()->route('makanan.saya')->with('success','Resep Telah Di Hapus');

    }
    public function kategori(Request $request, $kategori)
{
    $query = Resep::where('asal_makanan', $kategori);

    if ($request->has('search')) {
        $query->where('nama_makanan', 'like', '%' . $request->search . '%');
    }

    $resep = $query->latest()->get();

    return view('dashboard.index', [
        'resep' => $resep,
        'kategoriDipilih' => $kategori,
        'search' => $request->search
    ]);
}


}

