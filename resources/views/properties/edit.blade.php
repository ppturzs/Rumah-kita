@extends('layouts.app')

@section('title', 'Edit Properti - RumahKita')

@section('content')
<div class="container py-5">
    <div class="card border-0 shadow-sm mx-auto" style="max-width: 850px;">
        <div class="card-body p-4">
            <h2 class="fw-bold">Edit Properti</h2>
            <p class="text-muted">Perbarui informasi properti.</p>

            <form method="POST" action="{{ route('properties.update', $property->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('properties._form')
                <button class="btn btn-success mt-3">Simpan Perubahan</button>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary mt-3">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
