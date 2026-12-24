@extends('layouts.app')

@section('title', 'Beranda - RumahKita')

@section('content')
<div class="bg-success text-white py-5">
    <div class="container py-4">
        <div class="row align-items-center">
            <div class="col-md-7">
                <h1 class="fw-bold display-5">Temukan Rumah Impianmu</h1>
                <p class="lead">Cari dan temukan properti terbaik sesuai kebutuhan dan budget kamu.</p>
                <a href="#katalog" class="btn btn-light btn-lg text-success fw-semibold">
                    Lihat Properti
                </a>
            </div>
            <div class="col-md-5 text-center mt-4 mt-md-0">
                <h1 style="font-size: 100px;">🏡</h1>
            </div>
        </div>
    </div>
</div>

<div class="container py-5" id="katalog">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Properti Terbaru</h2>
            <p class="text-muted">Temukan pilihan properti terbaru dari RumahKita.</p>
        </div>
    </div>

    <div class="row g-4">
        @forelse($properties as $property)
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm border-0">

                    {{-- Foto properti --}}
                    @if($property->images->isNotEmpty())
                        <img src="{{ asset('storage/'.$property->images->first()->image_path) }}"
                             class="card-img-top"
                             style="height: 220px; object-fit: cover;"
                             alt="{{ $property->title }}">
                    @else
                        <img src="{{ asset('images/rumah-default.png') }}"
                             class="card-img-top"
                             style="height: 220px; object-fit: cover;"
                             alt="Foto rumah">
                    @endif

                    <div class="card-body">
                        <span class="badge bg-success mb-2">
                            {{ $property->category->name ?? 'Properti' }}
                        </span>

                        <h5 class="card-title fw-bold">{{ $property->title }}</h5>

                        <p class="text-muted small mb-2">
                            📍 {{ $property->city }}, {{ $property->province }}
                        </p>

                        <h5 class="text-success fw-bold">
                            Rp{{ number_format($property->price, 0, ',', '.') }}
                        </h5>

                        <hr>

                        <div class="d-flex justify-content-between text-muted small">
                            <span>{{ $property->bedrooms ?? 0 }} Kamar Tidur</span>
                            <span>{{ $property->building_area ?? 0 }} m²</span>
                        </div>
                    </div>

                    <div class="card-footer bg-white border-0 pb-3">
                        <a href="{{ url('/properties/'.$property->id) }}"
                           class="btn btn-success w-100">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <h5>Belum ada properti tersedia.</h5>
                <p class="text-muted">Properti yang sudah diverifikasi akan tampil di sini.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
