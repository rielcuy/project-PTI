@extends('layouts.shop')

@section('title', 'Pesanan Saya')

@section('content')
<h4 class="fw-bold mb-3">Pesanan Saya</h4>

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
                                Belum ada pesanan. <a href="{{ route('shop.index') }}">Lihat katalog</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
