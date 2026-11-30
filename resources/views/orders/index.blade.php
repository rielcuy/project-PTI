@extends('layouts.app')

@section('title', 'Order')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Data Order</h4>
    <a href="{{ route('orders.create') }}" class="btn btn-dark">+ Tambah Order</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-auto">
        <select name="status" class="form-select" onchange="this.form.submit()">
            <option value="">Semua status</option>
            @foreach ($statuses as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
    </div>
</form>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th width="60">No</th>
                        <th>No. Order</th>
                        <th>Customer</th>
                        <th>Sepatu</th>
                        <th>Qty</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th width="200" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $order->number }}</td>
                            <td>{{ $order->customer->name ?? '-' }}</td>
                            <td>{{ $order->shoe->name ?? '-' }}</td>
                            <td>{{ $order->quantity }}</td>
                            <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td><span class="badge text-bg-{{ $order->status_badge }}">{{ ucfirst($order->status) }}</span></td>
                            <td>{{ $order->order_date->format('d M Y') }}</td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-info text-white">Detail</a>
                                <a href="{{ route('orders.edit', $order) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('orders.destroy', $order) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus order ini? Stok akan dikembalikan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">Belum ada data order.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
