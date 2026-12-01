@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white fw-bold">Tambah User</div>
            <div class="card-body">
                <form action="{{ route('users.store') }}" method="POST">
                    @include('users._form')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
