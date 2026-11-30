@extends('layouts.app')

@section('title', 'Tambah Customer')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white fw-bold">Tambah Customer</div>
            <div class="card-body">
                <form action="{{ route('customers.store') }}" method="POST">
                    @include('customers._form')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
