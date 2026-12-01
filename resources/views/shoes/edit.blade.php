@extends('layouts.app')

@section('title', 'Edit Sepatu')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white fw-bold">Edit Sepatu</div>
            <div class="card-body">
                <form action="{{ route('shoes.update', $shoe) }}" method="POST" enctype="multipart/form-data">
                    @method('PUT')
                    @include('shoes._form')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
