@extends('layouts.app')

@section('styles')
<style>
    .auth-wrapper {
        min-height: 100vh;
        background: linear-gradient(rgba(108, 92, 231, 0.7), rgba(155, 106, 179, 0.7)), 
                    url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?q=80&w=2070&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }
    .auth-card {
        background: white;
        border-radius: 30px;
        padding: 30px 25px;
        max-width: 360px;
        width: 100%;
        box-shadow: 0 20px 60px rgba(123, 92, 158, 0.2);
    }
    .auth-logo {
        max-width: 100%;
        margin-bottom: 25px;
    }
    .form-control-custom {
        background: #f8f9fa;
        border: 2px solid #eee;
        border-radius: 12px;
        padding: 12px 20px;
        transition: 0.3s;
    }
    .form-control-custom:focus {
        border-color: var(--deep-purple);
        background: white;
        box-shadow: 0 0 0 4px rgba(108, 92, 231, 0.1);
    }
    .auth-title {
        color: var(--deep-purple);
        font-weight: 700;
        margin-bottom: 25px;
    }
</style>
@endsection

@section('content')
<main class="auth-wrapper">
    <section class="auth-card text-center shadow-lg">
        <a href="{{ route('landing') }}">
            <img src="{{ asset('img/logo.png') }}" alt="SIPENAKU Logo" class="auth-logo img-fluid">
        </a>
        
        <h1 class="auth-title h3">Login {{ ucfirst($role) }}</h1>
        
        <form action="{{ route('login.submit') }}" method="POST" class="text-start">
            @csrf
            <input type="hidden" name="role" value="{{ $role }}">
            
            @if($role == 'admin')
            <div class="mb-3">
                <label class="form-label fw-bold text-muted small">EMAIL</label>
                <input type="email" name="email" class="form-control form-control-custom" placeholder="Ketik email anda" required>
            </div>
            @else
            <div class="mb-3">
                <label class="form-label fw-bold text-muted small">NIS</label>
                <input type="text" name="nis" class="form-control form-control-custom" placeholder="Ketik NIS anda" required>
            </div>
            @endif

            <div class="mb-4">
                <label class="form-label fw-bold text-muted small">PASSWORD</label>
                <input type="password" name="password" class="form-control form-control-custom" placeholder="Ketik password anda" required>
            </div>

            <button type="submit" class="btn btn-purple w-100 py-3 shadow">
                MASUK SEKARANG
            </button>
            
            @if($role == 'siswa')
            <div class="text-center mt-4">
                <p class="text-muted small">Belum punya akun? <a href="#" class="text-purple fw-bold text-decoration-none">Daftar di sini</a></p>
            </div>
            @endif
        </form>
    </section>
</main>
@endsection
