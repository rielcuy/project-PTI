@extends('layouts.shop')

@section('title', 'Lacak Pesanan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white fw-bold">Lacak Pesanan</div>
            <div class="card-body">
                <form method="GET" action="{{ route('shop.track') }}" class="row g-2">
                    <div class="col-md-5">
                        <input type="email" name="email" value="{{ request('email') }}" placeholder="Email saat memesan"
                               class="form-control @error('email') is-invalid @enderror" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="phone" value="{{ request('phone') }}" placeholder="No. telepon"
                               class="form-control @error('phone') is-invalid @enderror" required>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-3 d-grid">
                        <button class="btn btn-dark">Cari</button>
                    </div>
                </form>
            </div>
        </div>

        @if (!is_null($orders))
            <div class="card shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>No. Order</th>
                                    <th>Sepatu</th>
                                    <th>Qty</th>
                                    <th>Total</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($orders as $order)
                                    <tr>
                                        <td class="fw-semibold">{{ $order->number }}</td>
                                        <td>{{ $order->shoe->name ?? '-' }}</td>
                                        <td>{{ $order->quantity }}</td>
                                        <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                        <td>{{ $order->order_date->format('d M Y') }}</td>
                                        <td><span class="badge text-bg-{{ $order->status_badge }}">{{ ucfirst($order->status) }}</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            Pesanan tidak ditemukan. Pastikan email dan telepon sama dengan saat memesan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
