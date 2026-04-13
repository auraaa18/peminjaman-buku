@include('partials.header_tags')
@extends('layouts.dashboard')


@php $role_title = 'Siswa'; @endphp

@section('page_title', 'Dashboard Siswa')

@section('sidebar_menu')
<li class="active">
    <a href="#">Dashboard</a>
</li>
<li>
    <a href="{{ route('peminjaman.index') }}">Peminjaman Buku</a>
</li>
<li>
    <a href="{{ route('peminjaman.pengembalian') }}">Pengembalian Buku</a>
</li>
<li>
    <a href="{{ route('peminjaman.history') }}">Histori</a>
</li>
@endsection

@section('dashboard_content')
<section class="row mb-4">
    <div class="col-md-6">
        <article class="card card-custom p-4 border-0 mb-4 bg-purple-gradient text-white shadow">
            <h5>Halo, Siswa!</h5>
            <p class="mb-0">Selamat datang di Sistem Peminjaman Buku Sekolah.</p>
        </article>
    </div>
    <div class="col-md-6">
        <article class="card card-custom p-4 border-0 mb-4 bg-white shadow-sm">
            <h5 class="text-muted">Buku yang anda pinjam</h5>
            <h2 class="fw-bold" style="color: var(--deep-purple);">2</h2>
        </article>
    </div>
</section>

<section class="card card-custom border-0 shadow-sm p-4" style="background: white;">
    <h5 class="mb-4 text-purple">Daftar Buku Tersedia</h5>
    <div class="row">
        @foreach($books as $book)
        <article class="col-md-3 mb-3">
            <div class="card h-100 border-0 shadow-sm transition-hover">
                <div class="card-body text-center">
                    @if($book->gambar)
                        <img src="{{ asset($book->gambar) }}" class="img-fluid rounded mb-3" style="height: 150px; object-fit: cover;" alt="{{ $book->judul_buku }}">
                    @else
                        <div class="p-4 mb-3 rounded-circle mx-auto d-flex align-items-center justify-content-center" style="background: var(--light-purple); width: 80px; height: 80px;">
                            <i class="bi bi-book" style="font-size: 2rem; color: var(--deep-purple);"></i>
                        </div>
                    @endif
                    <h6 class="fw-bold mb-1">{{ $book->judul_buku }}</h6>
                    <p class="text-muted small">{{ $book->pengarang }}</p>
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-purple btn-sm mt-2 px-4">Pinjam</a>
                </div>
            </div>
        </article>
        @endforeach
    </div>
</section>
@endsection
