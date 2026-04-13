@extends('layouts.app')

@section('styles')
<style>
    .role-wrapper {
        min-height: 100vh;
        background: linear-gradient(rgba(123, 92, 158, 0.7), rgba(173, 136, 198, 0.7)), 
                    url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?q=80&w=2070&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }
    .role-card {
        background: white;
        border-radius: 30px;
        padding: 50px;
        max-width: 600px;
        width: 100%;
        text-align: center;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    }
    .role-logo {
        max-width: 250px;
        margin-bottom: 40px;
    }
    .role-title {
        color: var(--deep-purple);
        font-weight: 700;
        margin-bottom: 30px;
    }
</style>
@endsection

@section('content')
<main class="role-wrapper">
    <div class="role-card shadow-lg">
        <a href="{{ route('landing') }}">
            <img src="{{ asset('img/logo.png') }}" alt="SIPENAKU Logo" class="role-logo img-fluid">
        </a>
        
        <h1 class="role-title h3">Pilih Role Anda</h1>
        
        <section class="row g-4">
            <div class="col-md-6">
                <a href="{{ route('login.form', ['role' => 'admin']) }}" class="btn btn-purple w-100 py-4 shadow transition-hover d-flex flex-column align-items-center">
                    <i class="bi bi-person-workspace mb-2" style="font-size: 2rem;"></i>
                    <span style="font-size: 1.2rem;">ADMIN</span>
                </a>
            </div>
            <div class="col-md-6">
                <a href="{{ route('login.form', ['role' => 'siswa']) }}" class="btn btn-purple w-100 py-4 shadow transition-hover d-flex flex-column align-items-center">
                    <i class="bi bi-person-video3 mb-2" style="font-size: 2rem;"></i>
                    <span style="font-size: 1.2rem;">SISWA</span>
                </a>
            </div>
        </section>

        <div class="mt-5">
            <a href="{{ route('landing') }}" class="text-muted text-decoration-none small">
                <i class="bi bi-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</main>
@endsection
