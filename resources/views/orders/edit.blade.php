@extends('layouts.app')

@section('title', 'Edit Order')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white fw-bold">Edit Order {{ $order->number }}</div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-4">Customer</dt><dd class="col-sm-8">{{ $order->customer->name ?? '-' }}</dd>
                    <dt class="col-sm-4">Sepatu</dt><dd class="col-sm-8">{{ $order->shoe->name ?? '-' }}</dd>
                    <dt class="col-sm-4">Jumlah</dt><dd class="col-sm-8">{{ $order->quantity }}</dd>
                    <dt class="col-sm-4">Total</dt><dd class="col-sm-8">Rp {{ number_format($order->total_price, 0, ',', '.') }}</dd>
                </dl>
                <hr>
                <form action="{{ route('orders.update', $order) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}" @selected(old('status', $order->status) === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Order</label>
                        <input type="date" name="order_date" value="{{ old('order_date', $order->order_date->format('Y-m-d')) }}"
                               class="form-control @error('order_date') is-invalid @enderror" required>
                        @error('order_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-dark">Simpan</button>
                        <a href="{{ route('orders.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
