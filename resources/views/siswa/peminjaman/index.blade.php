@include('partials.header_tags')
@extends('layouts.dashboard')

@php $role_title = 'Siswa'; @endphp

@section('dashboard_styles')
<style>
    .book-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        cursor: pointer;
        border-radius: 15px;
        overflow: hidden;
    }
    .book-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(108, 92, 231, 0.2) !important;
    }
    .book-cover-placeholder {
        height: 200px;
        background: var(--light-purple);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .book-status-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 10;
    }
    .modal-content {
        border-radius: 20px;
        border: none;
    }
    .modal-header {
        border-bottom: none;
        padding: 25px 30px 10px;
    }
    .modal-body {
        padding: 10px 30px 30px;
    }
    .modal-footer {
        border-top: none;
        padding: 10px 30px 30px;
    }
    .text-purple-deep {
        color: var(--deep-purple);
    }
</style>
@endsection

@section('page_title', 'Peminjaman Buku')

@section('sidebar_menu')
<li>
    <a href="{{ route('siswa.dashboard') }}">Dashboard</a>
</li>
<li class="active">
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
<div class="row mb-4">
    <div class="col-12">
        <h5 class="text-purple-deep fw-bold">Daftar Buku Tersedia</h5>
        <p class="text-muted small">Pilih buku yang ingin Anda pinjam hari ini.</p>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row">
    @foreach($books as $book)
    <div class="col-md-3 mb-4">
        <div class="card book-card border-0 shadow-sm h-100" data-bs-toggle="modal" data-bs-target="#bookModal{{ $book->id_buku }}">
            <div class="book-status-badge">
                @if($book->stok > 0)
                    <span class="badge bg-success">Tersedia</span>
                @else
                    <span class="badge bg-danger">Tidak Tersedia</span>
                @endif
            </div>
            @if($book->gambar)
                <img src="{{ asset($book->gambar) }}" class="card-img-top" alt="{{ $book->judul_buku }}" style="height: 250px; object-fit: cover;">
            @else
                <div class="book-cover-placeholder">
                    <i class="bi bi-book-half text-purple" style="font-size: 3rem;"></i>
                </div>
            @endif
            <div class="card-body">
                <h6 class="fw-bold mb-1 text-truncate">{{ $book->judul_buku }}</h6>
                <p class="text-muted small mb-1">{{ $book->pengarang }}</p>
                <div class="d-flex justify-content-between align-items-center mt-2">
                    <span class="small fw-bold text-purple">Stok: {{ $book->stok }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Book Detail Modal -->
    <div class="modal fade" id="bookModal{{ $book->id_buku }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-purple-deep">Detail Buku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-5">
                            @if($book->gambar)
                                <img src="{{ asset($book->gambar) }}" class="img-fluid rounded shadow-sm w-100" alt="{{ $book->judul_buku }}">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center w-100" style="height: 350px;">
                                    <i class="bi bi-book-half text-muted" style="font-size: 5rem;"></i>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-7">
                            <h3 class="fw-bold text-purple-deep mb-3">{{ $book->judul_buku }}</h3>
                            <div class="book-info-list mt-4">
                                <div class="row mb-2">
                                    <div class="col-4 text-muted small">Penerbit</div>
                                    <div class="col-8 fw-bold">{{ $book->penerbit }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-4 text-muted small">Tahun Terbit</div>
                                    <div class="col-8 fw-bold">{{ $book->tahun_terbit }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-4 text-muted small">Pengarang</div>
                                    <div class="col-8 fw-bold">{{ $book->pengarang }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-4 text-muted small">Stok</div>
                                    <div class="col-8 fw-bold">
                                        {{ $book->stok }} 
                                        {!! $book->stok > 0 ? '<span class="badge bg-success ms-2">Tersedia</span>' : '<span class="badge bg-danger ms-2">Habis</span>' !!}
                                    </div>
                                </div>
                            </div>

                            <div class="borrow-form mt-4 pt-3 border-top">
                                <form action="{{ route('peminjaman.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id_buku[]" value="{{ $book->id_buku }}">
                                    <input type="hidden" name="tanggal_pinjam" value="{{ date('Y-m-d') }}">
                                    <input type="hidden" name="id_siswa" value="{{ $students[0]->id_siswa ?? '' }}">
                                    <div class="mb-3">
                                        <label class="form-label small text-muted">Rencana Kembali (7 hari kedepan)</label>
                                        <input type="date" name="tanggal_kembali" class="form-control form-control-sm" value="{{ date('Y-m-d', strtotime('+7 days')) }}" required>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary w-100 py-2 mt-2" style="background: var(--deep-purple); border: none;" {{ $book->stok <= 0 ? 'disabled' : '' }}>
                                        <i class="bi bi-bookmark-plus me-2"></i> Pinjam Sekarang
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
