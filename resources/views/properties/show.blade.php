@extends('layouts.app')

@section('title', $property->title . ' - RumahKita')

@section('content')
<div class="container py-5">
    <a href="{{ route('home') }}" class="text-success text-decoration-none">← Kembali ke katalog</a>

    <div class="row g-4 mt-2">
        <div class="col-lg-7">
            @if($property->images->isNotEmpty())
                <img src="{{ asset('storage/'.$property->images->first()->image_path) }}"
                     class="w-100 rounded shadow-sm"
                     style="height: 420px; object-fit: cover;">
            @else
                <div class="bg-light rounded d-flex align-items-center justify-content-center"
                     style="height: 420px;">Belum ada foto properti</div>
            @endif

            @if($property->images->count() > 1)
                <div class="row g-2 mt-2">
                    @foreach($property->images->skip(1) as $image)
                        <div class="col-4">
                            <img src="{{ asset('storage/'.$image->image_path) }}"
                                 class="w-100 rounded"
                                 style="height: 110px; object-fit: cover;">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="col-lg-5">
            <span class="badge bg-success">{{ $property->category->name ?? 'Properti' }}</span>
            <h2 class="fw-bold mt-3">{{ $property->title }}</h2>
            <p class="text-muted">📍 {{ $property->address }}, {{ $property->city }}, {{ $property->province }}</p>
            <h3 class="text-success fw-bold">Rp{{ number_format($property->price, 0, ',', '.') }}</h3>
            <hr>
            <div class="row text-center g-3">
                <div class="col-4"><strong>{{ $property->bedrooms ?? 0 }}</strong><br><small>Kamar tidur</small></div>
                <div class="col-4"><strong>{{ $property->bathrooms ?? 0 }}</strong><br><small>Kamar mandi</small></div>
                <div class="col-4"><strong>{{ $property->building_area ?? 0 }} m²</strong><br><small>Luas bangunan</small></div>
            </div>
            <hr>
            <p class="text-muted">Dipasarkan oleh: {{ $property->user->name ?? 'Penjual' }}</p>
            <a href="#form-inquiry" class="btn btn-success w-100">Hubungi Penjual</a>
        </div>
    </div>

    <div class="card border-0 shadow-sm mt-4">
        <div class="card-body p-4">
            <h4 class="fw-bold">Deskripsi Properti</h4>
            <p>{{ $property->description }}</p>
            <p><strong>Luas tanah:</strong> {{ $property->land_area ?? '-' }} m²</p>
            <p><strong>Jumlah lantai:</strong> {{ $property->floors ?? '-' }}</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm mt-4" id="form-inquiry">
        <div class="card-body p-4">
            <h4 class="fw-bold">Tertarik dengan properti ini?</h4>
            <form method="POST" action="{{ url('/properties/'.$property->id.'/inquiries') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input name="name" class="form-control" value="{{ auth()->user()->name ?? old('name') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ auth()->user()->email ?? old('email') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Nomor HP</label>
                    <input name="phone" class="form-control" value="{{ old('phone') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Pesan</label>
                    <textarea name="message" class="form-control" rows="3">{{ old('message') }}</textarea>
                </div>
                <button class="btn btn-success">Kirim Inquiry</button>
            </form>
        </div>
    </div>
</div>
@endsection
