@include('partials.header_tags')
@extends('layouts.dashboard')

@php $role_title = 'Administrator'; @endphp

@section('page_title', 'Edit Anggota')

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
    <h5 class="mb-4 text-purple">Form Edit Data Anggota</h5>

    <form action="{{ route('siswa.update', $student->id_siswa) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="nis" class="form-label">NIS</label>
                <input type="text" class="form-control @error('nis') is-invalid @enderror" id="nis" name="nis" value="{{ old('nis', $student->nis) }}" required>
                @error('nis') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="nama_siswa" class="form-label">Nama Siswa</label>
                <input type="text" class="form-control @error('nama_siswa') is-invalid @enderror" id="nama_siswa" name="nama_siswa" value="{{ old('nama_siswa', $student->nama_siswa) }}" required>
                @error('nama_siswa') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="kelas" class="form-label">Kelas</label>
                <input type="text" class="form-control @error('kelas') is-invalid @enderror" id="kelas" name="kelas" value="{{ old('kelas', $student->kelas) }}" required>
                @error('kelas') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="jurusan" class="form-label">Jurusan</label>
                <input type="text" class="form-control @error('jurusan') is-invalid @enderror" id="jurusan" name="jurusan" value="{{ old('jurusan', $student->jurusan) }}" required>
                @error('jurusan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-4">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password">
            <small class="text-muted">Kosongkan jika tidak ingin mengubah password. Minimal 6 karakter.</small>
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary px-4" style="background: var(--deep-purple); border: none;">Perbarui</button>
            <a href="{{ route('siswa.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
        </div>
    </form>
</section>
@endsection
