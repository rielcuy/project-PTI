@extends('layouts.shop')

@section('title', 'Katalog Sepatu')

@section('content')
<h4 class="fw-bold mb-3">Katalog Sepatu</h4>

<form method="GET" class="row g-2 mb-4">
    <div class="col-md-5">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama / brand...">
    </div>
    <div class="col-md-4">
        <select name="category" class="form-select">
            <option value="">Semua kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3 d-grid">
        <button class="btn btn-dark">Cari</button>
    </div>
</form>

<div class="row g-3">
    @forelse ($shoes as $shoe)
        <div class="col-sm-6 col-lg-4">
            <div class="card shadow-sm h-100">
                @if ($shoe->photos->isNotEmpty())
                    <img src="{{ $shoe->photos->first()->url }}" alt="{{ $shoe->name }}" class="card-img-top"
                         style="height: 200px; object-fit: cover;">
                @else
                    <div class="bg-secondary-subtle text-muted d-flex align-items-center justify-content-center"
                         style="height: 200px;">Tidak ada foto</div>
                @endif
                <div class="card-body d-flex flex-column">
                    <span class="badge text-bg-secondary align-self-start mb-2">{{ $shoe->category->name ?? '-' }}</span>
                    <h5 class="card-title fw-semibold mb-0">{{ $shoe->name }}</h5>
                    <div class="text-muted mb-2">{{ $shoe->brand }} &middot; Size {{ $shoe->size }}</div>
                    <p class="card-text small text-muted">{{ \Illuminate\Support\Str::limit($shoe->description, 80) }}</p>
                    <div class="mt-auto">
                        <div class="fs-5 fw-bold">Rp {{ number_format($shoe->price, 0, ',', '.') }}</div>
                        <div class="small mb-3 {{ $shoe->stock > 0 ? 'text-success' : 'text-danger' }}">
                            {{ $shoe->stock > 0 ? 'Stok: ' . $shoe->stock : 'Stok habis' }}
                        </div>
                        @if ($shoe->stock > 0)
                            <a href="{{ route('shop.create', $shoe) }}" class="btn btn-dark w-100">Pesan</a>
                        @else
                            <button class="btn btn-secondary w-100" disabled>Habis</button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="text-center text-muted py-5">Sepatu tidak ditemukan.</div>
        </div>
    @endforelse
</div>
@endsection
