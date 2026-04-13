@include('partials.header_tags')
@extends('layouts.dashboard')

@php $role_title = 'Siswa'; @endphp

@section('page_title', 'Pengembalian Buku')

@section('sidebar_menu')
<li>
    <a href="{{ route('siswa.dashboard') }}">Dashboard</a>
</li>
<li>
    <a href="{{ route('peminjaman.index') }}">Peminjaman Buku</a>
</li>
<li class="active">
    <a href="{{ route('peminjaman.pengembalian') }}">Pengembalian Buku</a>
</li>
<li>
    <a href="{{ route('peminjaman.history') }}">Histori</a>
</li>
@endsection

@section('dashboard_content')
<section class="card card-custom border-0 shadow-sm p-4" style="background: white;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0 text-purple">Daftar Buku yang Harus Dikembalikan</h5>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-hover">
            <thead style="background: var(--light-purple);">
                <tr>
                    <th class="text-purple">No</th>
                    <th class="text-purple">Cover</th>
                    <th class="text-purple">Judul Buku</th>
                    <th class="text-purple">Tgl Pinjam</th>
                    <th class="text-purple">Tgl Kembali</th>
                    <th class="text-purple text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $trx)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        @foreach($trx->detailPeminjaman as $detail)
                            @if($detail->buku->gambar)
                                <img src="{{ asset($detail->buku->gambar) }}" class="img-fluid rounded" alt="{{ $detail->buku->judul_buku }}" style="max-height: 50px; object-fit: cover;">
                            @else
                                -
                            @endif
                        @endforeach
                    </td>
                    <td>
                        @foreach($trx->detailPeminjaman as $detail)
                            <div class="fw-bold">{{ $detail->buku->judul_buku }}</div>
                            <small class="text-muted">{{ $detail->buku->pengarang }}</small>
                        @endforeach
                    </td>
                    <td>{{ \Carbon\Carbon::parse($trx->tanggal_pinjam)->format('d/m/Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($trx->tanggal_kembali)->format('d/m/Y') }}</td>
                    <td class="text-center">
                        <form action="{{ route('peminjaman.updateStatus', $trx->id_peminjaman) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm btn-outline-success px-3" onclick="return confirm('Kembalikan buku ini?')">
                                <i class="bi bi-arrow-return-left me-1"></i> Kembali
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Anda tidak memiliki pinjaman aktif saat ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
