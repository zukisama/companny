@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Daftar Layanan</h3>
        <a href="{{ route('layanan.create') }}" class="btn btn-primary">+ Tambah Layanan</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Deskripsi</th>
                    <th>Gambar</th>
                    <th>Status</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($layanans as $index => $layanan)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $layanan->title }}</td>
                        <td>{{ Str::limit($layanan->description, 50) }}</td>
                        <td>
                            @if ($layanan->image)
                                <img src="{{ asset('storage/' . $layanan->image) }}" alt="Image" width="60">
                            @else
                                <span class="text-muted">Tidak ada</span>
                            @endif
                        </td>
                        <td>
                            @if ($layanan->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Tidak Aktif</span>
                            @endif
                        </td>
                        <td>{{ $layanan->created_at->format('d-m-Y') }}</td>
                        <td>
                            <a href="{{ route('layanan.edit', $layanan->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('layanan.destroy', $layanan->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach

                @if ($layanans->isEmpty())
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada layanan yang ditambahkan.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
