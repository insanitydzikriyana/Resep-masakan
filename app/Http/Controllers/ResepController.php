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
            ->orderBy('id_resep', 'desc')
            ->get();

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
            'bahan'        => 'nullable|string',
            'cara_masak'   => 'nullable|string',
            'gambar'       => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $idUser = session('id_user');
        if (!$idUser) {
            return redirect()->route('login')->withErrors(['login' => 'Silakan login dulu']);
        }

        $data['id_user'] = $idUser;

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $data['gambar'] = $filename;
        }

        Resep::create($data);

        return redirect()->route('makanan.saya')->with('success', 'Resep berhasil ditambahkan!');
    }

    public function makananSaya()
    {
        $userId = session('id_user');
        $reseps = Resep::where('id_user', $userId)
                       ->orderBy('id_resep', 'desc')
                       ->get();

        return view('dashboard.makanan_saya', compact('reseps'));
    }

    public function edit($id)
    {
        $resep = Resep::findOrFail($id);
        return view('resep.edit', compact('resep'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'nama_makanan' => 'required|string|max:100',
            'asal_makanan' => 'required|string|max:100',
            'deskripsi'    => 'nullable|string',
            'bahan'        => 'nullable|string',
            'cara_masak'   => 'nullable|string',
            'gambar'       => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $resep = Resep::findOrFail($id);

        $resep->fill($data);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $resep->gambar = $filename;
        }

        $resep->save();

        return redirect()->route('makanan.saya')->with('success', 'Resep berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $resep = Resep::findOrFail($id);

        if ($resep->gambar) {
            $path = public_path('images/' . $resep->gambar);
            if (file_exists($path)) {
                unlink($path);
            }
        }

        $resep->delete();

        return redirect()->route('makanan.saya')->with('success', 'Resep berhasil dihapus!');
    }
    public function show($id)
{
    $resep = Resep::findOrFail($id);

    // Ambil 4 resep lain selain yang sedang dibuka
    $resepLainnya = Resep::where('id_resep', '!=', $id)
                        ->inRandomOrder()
                        ->take(4)
                        ->get();

    return view('reseps.show', compact('resep', 'resepLainnya'));
}

}

   
