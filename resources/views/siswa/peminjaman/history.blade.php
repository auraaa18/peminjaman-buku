@include('partials.header_tags')
@extends('layouts.dashboard')

@php $role_title = 'Siswa'; @endphp

@section('page_title', 'Histori Peminjaman')

@section('sidebar_menu')
<li>
    <a href="{{ route('siswa.dashboard') }}">Dashboard</a>
</li>
<li>
    <a href="{{ route('peminjaman.index') }}">Peminjaman Buku</a>
</li>
<li>
    <a href="{{ route('peminjaman.pengembalian') }}">Pengembalian Buku</a>
</li>
<li class="active">
    <a href="{{ route('peminjaman.history') }}">Histori</a>
</li>
@endsection

@section('dashboard_content')
<section class="card card-custom border-0 shadow-sm p-4" style="background: white;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0 text-purple">Daftar Transaksi Peminjaman</h5>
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
                    <th class="text-purple">Nama Siswa</th>
                    <th class="text-purple">Buku</th>
                    <th class="text-purple">Tgl Pinjam</th>
                    <th class="text-purple">Tgl Kembali</th>
                    <th class="text-purple">Status</th>
                    <th class="text-purple text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $trx)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $trx->siswa->nama_siswa }}</td>
                    <td>
                        @foreach($trx->detailPeminjaman as $detail)
                            <span class="badge bg-secondary">{{ $detail->buku->judul_buku }}</span>
                        @endforeach
                    </td>
                    <td>{{ \Carbon\Carbon::parse($trx->tanggal_pinjam)->format('d/m/Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($trx->tanggal_kembali)->format('d/m/Y') }}</td>
                    <td>
                        @if($trx->status == 'Dipinjam')
                            <span class="badge bg-warning">Dipinjam</span>
                        @else
                            <span class="badge bg-success">Dikembalikan</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="btn-group" role="group">
                            <a href="{{ route('peminjaman.show', $trx->id_peminjaman) }}" class="btn btn-sm btn-outline-info">Detail</a>
                            @if($trx->status == 'Dipinjam')
                                <form action="{{ route('peminjaman.updateStatus', $trx->id_peminjaman) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-success" onclick="return confirm('Tandai sebagai sudah kembali?')">Kembali</button>
                                </form>
                            @endif
                            <form action="{{ route('peminjaman.destroy', $trx->id_peminjaman) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus transaksi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">Belum ada transaksi peminjaman.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
