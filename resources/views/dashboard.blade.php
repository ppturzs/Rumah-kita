@extends('layouts.app')

@section('title', 'Dashboard - RumahKita')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold">Dashboard</h2>
    <p class="text-muted">Selamat datang, {{ auth()->user()->name }}!</p>

    @php $role = auth()->user()->role; @endphp

    <div class="row g-3 mt-3">
        @if($role === 'buyer')
            <div class="col-md-6">
                <div class="card shadow-sm border-0"><div class="card-body">
                    <h5>Properti Favorit</h5>
                    <p class="text-muted">Lihat properti yang kamu simpan.</p>
                    <a href="{{ route('buyer.favorites') }}" class="btn btn-success">Lihat Favorit</a>
                </div></div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm border-0"><div class="card-body">
                    <h5>Cari Properti</h5>
                    <p class="text-muted">Temukan rumah sesuai kebutuhanmu.</p>
                    <a href="{{ route('home') }}" class="btn btn-outline-success">Jelajahi Properti</a>
                </div></div>
            </div>
        @elseif(in_array($role, ['seller', 'developer']))
            <div class="col-md-6">
                <div class="card shadow-sm border-0"><div class="card-body">
                    <h5>Kelola Properti</h5>
                    <p class="text-muted">Tambahkan properti yang ingin dipasarkan.</p>
                    <a href="{{ route('properties.create') }}" class="btn btn-success">Tambah Properti</a>
                </div></div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm border-0"><div class="card-body">
                    <h5>Inquiry Masuk</h5>
                    <p class="text-muted">Lihat pesan dari calon pembeli.</p>
                    <a href="{{ route('seller.inquiries') }}" class="btn btn-outline-success">Lihat Inquiry</a>
                </div></div>
            </div>
        @elseif($role === 'admin')
            <div class="col-md-6">
                <div class="card shadow-sm border-0"><div class="card-body">
                    <h5>Verifikasi Properti</h5>
                    <p class="text-muted">Periksa dan verifikasi pengajuan properti.</p>
                    <a href="{{ route('admin.verifications') }}" class="btn btn-success">Buka Verifikasi</a>
                </div></div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm border-0"><div class="card-body">
                    <h5>Manajemen Pengguna</h5>
                    <p class="text-muted">Kelola akun dan role pengguna.</p>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-success">Kelola Pengguna</a>
                </div></div>
            </div>
        @endif
    </div>
</div>
@endsection
