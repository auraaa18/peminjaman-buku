@include('partials.header_tags')
@extends('layouts.dashboard')

@php $role_title = 'Administrator'; @endphp

@section('page_title', 'Kelola Anggota')

@section('sidebar_menu')
<li>
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
</li>
<li>
    <a href="{{ route('buku.index') }}">Kelola Data Buku</a>
</li>
<li class="active">
    <a href="{{ route('siswa.index') }}">Kelola Anggota</a>
</li>
@endsection

@section('dashboard_content')
<section class="card card-custom border-0 shadow-sm p-4" style="background: white;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0 text-purple">Daftar Anggota (Siswa)</h5>
        <a href="{{ route('siswa.create') }}" class="btn btn-primary" style="background: var(--deep-purple); border: none;">
            <i class="fas fa-plus"></i> Tambah Anggota
        </a>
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
                    <th class="text-purple">NIS</th>
                    <th class="text-purple">Nama Siswa</th>
                    <th class="text-purple">Kelas</th>
                    <th class="text-purple">Jurusan</th>
                    <th class="text-purple text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $s)
                <tr>
                    <td>{{ $s->nis }}</td>
                    <td>{{ $s->nama_siswa }}</td>
                    <td>{{ $s->kelas }}</td>
                    <td>{{ $s->jurusan }}</td>
                    <td class="text-center">
                        <div class="btn-group" role="group">
                            <a href="{{ route('siswa.edit', $s->id_siswa) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                            <form action="{{ route('siswa.destroy', $s->id_siswa) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus anggota ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada data anggota.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
