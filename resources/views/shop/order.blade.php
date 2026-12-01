@extends('layouts.shop')

@section('title', 'Pesan ' . $shoe->name)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm mb-3">
            @if ($shoe->photos->isNotEmpty())
                <div id="shoeCarousel" class="carousel slide">
                    <div class="carousel-inner">
                        @foreach ($shoe->photos as $photo)
                            <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                <img src="{{ $photo->url }}" alt="{{ $shoe->name }}" class="d-block w-100"
                                     style="height: 320px; object-fit: cover;">
                            </div>
                        @endforeach
                    </div>
                    @if ($shoe->photos->count() > 1)
                        <button class="carousel-control-prev" type="button" data-bs-target="#shoeCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#shoeCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    @endif
                </div>
            @endif
            <div class="card-body">
                <span class="badge text-bg-secondary mb-2">{{ $shoe->category->name ?? '-' }}</span>
                <h5 class="fw-semibold mb-0">{{ $shoe->name }}</h5>
                <div class="text-muted">{{ $shoe->brand }} &middot; Size {{ $shoe->size }}</div>
                <div class="fs-5 fw-bold mt-2">Rp {{ number_format($shoe->price, 0, ',', '.') }}
                    <small class="text-muted fs-6 fw-normal">(stok {{ $shoe->stock }})</small></div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white fw-bold">Pesan Sekarang</div>
            <div class="card-body">
                <dl class="row mb-3">
                    <dt class="col-sm-4">Atas nama</dt><dd class="col-sm-8">{{ $customer->name }}</dd>
                    <dt class="col-sm-4">Telepon</dt><dd class="col-sm-8">{{ $customer->phone }}</dd>
                    <dt class="col-sm-4">Alamat kirim</dt><dd class="col-sm-8">{{ $customer->address }}</dd>
                </dl>
                <form action="{{ route('shop.store', $shoe) }}" method="POST">
                    @csrf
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
