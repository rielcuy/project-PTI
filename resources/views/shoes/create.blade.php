@extends('layouts.app')

@section('title', 'Tambah Sepatu')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white fw-bold">Tambah Sepatu</div>
            <div class="card-body">
                <form action="{{ route('shoes.store') }}" method="POST" enctype="multipart/form-data">
                    @include('shoes._form')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
