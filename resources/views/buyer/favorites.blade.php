@extends('layouts.app')

@section('title', 'Properti Favorit - RumahKita')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold">Properti Favorit</h2>
    <p class="text-muted">Daftar properti yang kamu simpan.</p>

    <div class="row g-4 mt-2">
        @forelse($favorites as $favorite)
            @php $property = $favorite->property; @endphp
            @if($property)
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        @if($property->images->isNotEmpty())
                            <img src="{{ asset('storage/'.$property->images->first()->image_path) }}"
                                 class="card-img-top" style="height:200px;object-fit:cover;">
                        @else
                            <div class="bg-light text-center p-5">Belum ada foto</div>
                        @endif
                        <div class="card-body">
                            <h5 class="fw-bold">{{ $property->title }}</h5>
                            <p class="text-muted">{{ $property->city }}</p>
                            <h5 class="text-success">Rp{{ number_format($property->price, 0, ',', '.') }}</h5>
                            <a href="{{ url('/properties/'.$property->id) }}" class="btn btn-success w-100">Detail</a>
                            <form method="POST" action="{{ url('/favorites/'.$property->id) }}" class="mt-2">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger w-100">Hapus Favorit</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        @empty
            <div class="col-12 text-center py-5">
                <h5>Belum ada properti favorit.</h5>
                <a href="{{ route('home') }}" class="btn btn-success mt-2">Cari Properti</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
