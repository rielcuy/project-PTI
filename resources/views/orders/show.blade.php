@extends('layouts.app')

@section('title', 'Detail Order')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white fw-bold">Detail Order {{ $order->number }}</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Status</dt>
                    <dd class="col-sm-8"><span class="badge text-bg-{{ $order->status_badge }}">{{ ucfirst($order->status) }}</span></dd>
                    <dt class="col-sm-4">Tanggal</dt><dd class="col-sm-8">{{ $order->order_date->format('d M Y') }}</dd>
                    <dt class="col-sm-4">Customer</dt><dd class="col-sm-8">{{ $order->customer->name ?? '-' }}</dd>
                    <dt class="col-sm-4">Email</dt><dd class="col-sm-8">{{ $order->customer->email ?? '-' }}</dd>
                    <dt class="col-sm-4">Telepon</dt><dd class="col-sm-8">{{ $order->customer->phone ?? '-' }}</dd>
                    <dt class="col-sm-4">Alamat</dt><dd class="col-sm-8">{{ $order->customer->address ?? '-' }}</dd>
                    <dt class="col-sm-4">Sepatu</dt>
                    <dd class="col-sm-8">{{ $order->shoe->name ?? '-' }} ({{ $order->shoe->brand ?? '-' }}, size {{ $order->shoe->size ?? '-' }})</dd>
                    <dt class="col-sm-4">Jumlah</dt><dd class="col-sm-8">{{ $order->quantity }}</dd>
                    <dt class="col-sm-4">Total</dt><dd class="col-sm-8 fw-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</dd>
                    <dt class="col-sm-4">Ditangani</dt><dd class="col-sm-8">{{ $order->user->name ?? 'Belum ada (order dari pelanggan)' }}</dd>
                </dl>
            </div>
        </div>
        <div class="d-flex gap-2 mt-3">
            <a href="{{ route('orders.edit', $order) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
@endsection
