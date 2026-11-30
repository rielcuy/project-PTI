@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white fw-bold">Edit User</div>
            <div class="card-body">
                <form action="{{ route('users.update', $user) }}" method="POST">
                    @method('PUT')
                    @include('users._form')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
