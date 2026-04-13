@extends('layouts.dashboard')

@php $role_title = 'Siswa'; @endphp

@section('page_title', 'Detail Transaksi')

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
<li>
    <a href="{{ route('peminjaman.history') }}">Histori</a>
</li>
@endsection

@section('dashboard_content')
<section class="card card-custom border-0 shadow-sm p-4" style="background: white;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0 text-purple">Detail Peminjaman #{{ $transaction->id_peminjaman }}</h5>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <table class="table table-borderless">
                <tr>
                    <td style="width: 150px;"><strong>Nama Siswa</strong></td>
                    <td>: {{ $transaction->siswa->nama_siswa }}</td>
                </tr>
                <tr>
                    <td><strong>NIS</strong></td>
                    <td>: {{ $transaction->siswa->nis }}</td>
                </tr>
                <tr>
                    <td><strong>Kelas/Jurusan</strong></td>
                    <td>: {{ $transaction->siswa->kelas }} - {{ $transaction->siswa->jurusan }}</td>
                </tr>
            </table>
        </div>
        <div class="col-md-6">
            <table class="table table-borderless">
                <tr>
                    <td style="width: 150px;"><strong>Tgl Pinjam</strong></td>
                    <td>: {{ \Carbon\Carbon::parse($transaction->tanggal_pinjam)->format('d F Y') }}</td>
                </tr>
                <tr>
                    <td><strong>Tgl Kembali</strong></td>
                    <td>: {{ \Carbon\Carbon::parse($transaction->tanggal_kembali)->format('d F Y') }}</td>
                </tr>
                <tr>
                    <td><strong>Status</strong></td>
                    <td>: 
                        @if($transaction->status == 'Dipinjam')
                            <span class="badge bg-warning">Dipinjam</span>
                        @else
                            <span class="badge bg-success">Dikembalikan</span>
                        @endif
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <h6 class="text-purple mb-3">Daftar Buku yang Dipinjam</h6>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead style="background: var(--light-purple);">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Judul Buku</th>
                    <th>Pengarang</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaction->detailPeminjaman as $index => $detail)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        @if($detail->buku->gambar)
                            <img src="{{ asset($detail->buku->gambar) }}" class="img-fluid rounded shadow-sm" alt="{{ $detail->buku->judul_buku }}" style="max-height: 50px; object-fit: cover;">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $detail->buku->judul_buku }}</td>
                    <td>{{ $detail->buku->pengarang }}</td>
                    <td>{{ $detail->jumlah }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($transaction->status == 'Dipinjam')
    <div class="mt-4 text-end">
        <form action="{{ route('peminjaman.updateStatus', $transaction->id_peminjaman) }}" method="POST">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-success" onclick="return confirm('Tandai sebagai sudah kembali?')">Tandai Sudah Kembali</button>
        </form>
    </div>
    @endif
</section>
@endsection
