@extends('layouts.app')

@section('title', 'Makanan Saya')

@section('content')
<div class="card shadow p-4">
    <h3 class="mb-4">Makanan Saya</h3>

    {{-- Flash message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($resepUser->isEmpty())
        <p class="text-muted">Belum ada resep yang kamu buat.</p>
        <a href="{{ route('resep.create') }}" class="btn btn-primary">+ Tambah Resep</a>
    @else
        <a href="{{ route('resep.create') }}" class="btn btn-primary mb-3">+ Tambah Resep</a>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama Makanan</th>
                        <th>Asal</th>
                        <th>Deskripsi</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($resepUser as $index => $r)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $r->nama_makanan }}</td>
                            <td>{{ $r->asal_makanan }}</td>
                            <td>{{ Str::limit($r->deskripsi, 50) }}</td>
                            <td>
                                @if($r->gambar)
                                    <img src="{{ asset('images/'.$r->gambar) }}" alt="gambar" width="80" class="rounded">
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('resep.edit', $r->id_resep) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="{{ route('resep.destroy', $r->id_resep) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus resep ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
