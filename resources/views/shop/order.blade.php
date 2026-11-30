@extends('layouts.shop')

@section('title', 'Pesan ' . $shoe->name)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <span class="badge text-bg-secondary mb-2">{{ $shoe->category->name ?? '-' }}</span>
                <h5 class="fw-semibold mb-0">{{ $shoe->name }}</h5>
                <div class="text-muted">{{ $shoe->brand }} &middot; Size {{ $shoe->size }}</div>
                <div class="fs-5 fw-bold mt-2">Rp {{ number_format($shoe->price, 0, ',', '.') }}
                    <small class="text-muted fs-6 fw-normal">(stok {{ $shoe->stock }})</small></div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white fw-bold">Data Pemesan</div>
            <div class="card-body">
                <form action="{{ route('shop.store', $shoe) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                               class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No. Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx"
                               class="form-control @error('phone') is-invalid @enderror" required>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat Pengiriman</label>
                        <textarea name="address" rows="3"
                                  class="form-control @error('address') is-invalid @enderror" required>{{ old('address') }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="quantity" min="1" max="{{ $shoe->stock }}" value="{{ old('quantity', 1) }}"
                               class="form-control @error('quantity') is-invalid @enderror" required>
                        @error('quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-dark">Pesan Sekarang</button>
                        <a href="{{ route('shop.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
