@include('partials.header_tags')
@extends('layouts.dashboard')


@php $role_title = 'Administrator'; @endphp

@section('page_title', 'Admin Dashboard')

@section('sidebar_menu')
<li class="active">
    <a href="#">Dashboard</a>
</li>
<li>
    <a href="{{ route('buku.index') }}">Kelola Data Buku</a>
</li>
<li>
    <a href="{{ route('siswa.index') }}">Kelola Anggota</a>
</li>
@endsection

@section('dashboard_content')
<section class="row mb-4">
    <div class="col-md-4">
        <article class="card card-custom p-4 text-center border-0 mb-4" style="background: white;">
            <h3 class="fw-bold" style="color: var(--deep-purple);">120</h3>
            <p class="text-muted mb-0">Total Buku</p>
        </article>
    </div>
    <div class="col-md-4">
        <article class="card card-custom p-4 text-center border-0 mb-4" style="background: white;">
            <h3 class="fw-bold" style="color: var(--deep-purple);">45</h3>
            <p class="text-muted mb-0">Peminjaman Aktif</p>
        </article>
    </div>
    <div class="col-md-4">
        <article class="card card-custom p-4 text-center border-0 mb-4" style="background: white;">
            <h3 class="fw-bold" style="color: var(--deep-purple);">350</h3>
            <p class="text-muted mb-0">Total Anggota</p>
        </article>
    </div>
</section>

<section class="card card-custom border-0 shadow-sm p-4" style="background: white;">
    <h5 class="mb-4 text-purple">Aktivitas Terbaru</h5>
    <table class="table">
        <thead style="background: var(--light-purple);">
            <tr>
                <th class="text-purple">Nama Siswa</th>
                <th class="text-purple">Judul Buku</th>
                <th class="text-purple">Tanggal Pinjam</th>
                <th class="text-purple">Status</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="4" class="text-center text-muted">Belum ada aktivitas terbaru</td>
            </tr>
        </tbody>
    </table>
</section>
@endsection
