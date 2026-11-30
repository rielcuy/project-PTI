@extends('layouts.app')

@section('title', 'Sepatu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Data Sepatu</h4>
    <a href="{{ route('shoes.create') }}" class="btn btn-dark">+ Tambah Data Sepatu</a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th width="60">No</th>
                        <th>Nama</th>
                        <th>Brand</th>
                        <th>Kategori</th>
                        <th>Ukuran</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th width="180" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($shoes as $shoe)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $shoe->name }}</td>
                            <td>{{ $shoe->brand }}</td>
                            <td>{{ $shoe->category->name ?? '-' }}</td>
                            <td>{{ $shoe->size }}</td>
                            <td>Rp {{ number_format($shoe->price, 0, ',', '.') }}</td>
                            <td>{{ $shoe->stock }}</td>
                            <td class="text-center">
                                <a href="{{ route('shoes.edit', $shoe) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('shoes.destroy', $shoe) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Belum ada data sepatu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
