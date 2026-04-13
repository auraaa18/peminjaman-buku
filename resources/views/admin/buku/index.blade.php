@extends('layouts.dashboard')

@php $role_title = 'Administrator'; @endphp

@section('page_title', 'Kelola Data Buku')

@section('sidebar_menu')
<li>
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
</li>
<li>
    <a href="{{ route('buku.index') }}">Kelola Data Buku</a>
</li>
<li>
    <a href="{{ route('siswa.index') }}">Kelola Anggota</a>
</li>
@endsection

@section('dashboard_content')
<section class="card card-custom border-0 shadow-sm p-4" style="background: white;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0 text-purple">Daftar Buku (Total: {{ count($books) }})</h5>
        <a href="{{ route('buku.create') }}" class="btn btn-primary" style="background: var(--deep-purple); border: none;">
            <i class="fas fa-plus"></i> Tambah Buku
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
                    <th class="text-purple">No</th>
                    <th class="text-purple">Foto</th>
                    <th class="text-purple">Judul</th>
                    <th class="text-purple">Kategori</th>
                    <th class="text-purple">Pengarang</th>
                    <th class="text-purple">Stok</th>
                    <th class="text-purple text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($books as $book)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        @if($book->gambar)
                            <img src="{{ asset($book->gambar) }}" alt="{{ $book->judul_buku }}" style="width: 50px; height: 70px; object-fit: cover; border-radius: 5px;">
                        @else
                            <div style="width: 50px; height: 70px; background: #eee; display: flex; align-items: center; justify-content: center; border-radius: 5px; font-size: 10px; color: #999;">No Image</div>
                        @endif
                    </td>
                    <td>{{ $book->judul_buku }}</td>
                    <td>{{ $book->kategori->nama_kategori ?? '-' }}</td>
                    <td>{{ $book->pengarang }}</td>
                    <td>{{ $book->stok }}</td>
                    <td class="text-center">
                        <div class="btn-group" role="group">
                            <a href="{{ route('buku.edit', $book->id_buku) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('buku.destroy', $book->id_buku) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Belum ada data buku.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
