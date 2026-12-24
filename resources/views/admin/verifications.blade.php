@extends('layouts.app')

@section('title', 'Verifikasi Properti - RumahKita')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold">Verifikasi Properti</h2>
    <p class="text-muted">Periksa pengajuan properti sebelum ditampilkan kepada publik.</p>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-4 mt-2">
        @forelse($properties as $property)
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    @if($property->images->isNotEmpty())
                        <img src="{{ asset('storage/'.$property->images->first()->image_path) }}"
                             class="card-img-top" style="height:220px;object-fit:cover;">
                    @endif
                    <div class="card-body">
                        <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                        <h5 class="fw-bold mt-2">{{ $property->title }}</h5>
                        <p class="text-muted">{{ $property->city }}, {{ $property->province }}</p>
                        <h5 class="text-success">Rp{{ number_format($property->price, 0, ',', '.') }}</h5>
                        <p>{{ $property->description }}</p>
                        <p class="small text-muted">Pengaju: {{ $property->user->name ?? '-' }}</p>

                        <form method="POST" action="{{ url('/admin/verifications/'.$property->id.'/approve') }}" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-success">Setujui</button>
                        </form>

                        <form method="POST" action="{{ url('/admin/verifications/'.$property->id.'/reject') }}" class="mt-3">
                            @csrf
                            @method('PATCH')
                            <label class="form-label">Alasan penolakan</label>
                            <textarea name="rejection_reason" class="form-control mb-2" rows="2" required></textarea>
                            <button class="btn btn-outline-danger">Tolak Properti</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <h5>Tidak ada pengajuan yang menunggu verifikasi.</h5>
            </div>
        @endforelse
    </div>
</div>
@endsection
