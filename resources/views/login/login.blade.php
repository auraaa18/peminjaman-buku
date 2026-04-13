@include('partials.header_tags')
@extends('layouts.app')

@section('styles')
<style>
    .landing-wrapper {
        min-height: 100vh;
        background: linear-gradient(rgba(123, 92, 158, 0.7), rgba(173, 136, 198, 0.7)), 
                    url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?q=80&w=2070&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }
    .glass-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 2px solid var(--accent-purple);
        border-radius: 30px;
        padding: 35px 50px;
        max-width: 850px;
        width: 100%;
        text-align: center;
        box-shadow: 0 25px 50px rgba(108, 92, 231, 0.2);
    }
    .landing-logo {
        max-width: 450px;
        margin-bottom: 10px;
    }
    .landing-description {
        font-size: 1.15rem;
        line-height: 1.8;
        color: #2d3436;
        margin-bottom: 35px;
        text-align: justify;
    }
</style>
@endsection

@section('content')
<main class="landing-wrapper">
    <section class="glass-card shadow-lg animate__animated animate__fadeIn">
        <img src="{{ asset('img/logo.png') }}" alt="SIPENAKU Logo" class="landing-logo img-fluid">
        
        <p class="landing-description">
            <strong>SIPENAKU</strong> adalah sebuah sistem informasi berbasis aplikasi yang digunakan untuk mengelola proses peminjaman dan pengembalian buku secara terkomputerisasi. Sistem ini dibuat untuk memudahkan pengelolaan data buku, data pengguna, serta transaksi peminjaman agar lebih cepat, rapi, dan akurat dibandingkan cara manual.
        </p>

        <a href="{{ route('role.selection') }}" class="btn btn-purple px-5 py-3 shadow-lg" style="font-size: 1.3rem;">
            MULAI SEKARANG
        </a>

        <div class="mt-5 text-muted">
            <p class="mb-1 small">Scroll untuk informasi lebih lanjut</p>
            <i class="bi bi-chevron-double-down bounce" style="font-size: 1.2rem; color: var(--deep-purple);"></i>
        </div>
    </section>
</main>

<!-- Features Section -->
<section class="container py-5">
    <div class="row text-center mt-5">
        <article class="col-md-4 mb-4">
            <div class="card card-custom border-0 p-4 h-100 shadow-sm transition-hover">
                <div class="icon-box mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; background: var(--light-purple); border-radius: 50%; color: var(--deep-purple);">
                    <i class="bi bi-shield-check" style="font-size: 2.5rem;"></i>
                </div>
                <h4 class="fw-bold">Aman</h4>
                <p class="text-muted">Data peminjaman dan pengguna tersimpan dengan aman dalam sistem terenkripsi.</p>
            </div>
        </article>
        <article class="col-md-4 mb-4">
            <div class="card card-custom border-0 p-4 h-100 shadow-sm transition-hover">
                <div class="icon-box mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; background: var(--light-purple); border-radius: 50%; color: var(--deep-purple);">
                    <i class="bi bi-star-fill" style="font-size: 2.5rem;"></i>
                </div>
                <h4 class="fw-bold">Terpercaya</h4>
                <p class="text-muted">Telah digunakan dan dipercaya oleh banyak instansi untuk manajemen perpustakaan.</p>
            </div>
        </article>
        <article class="col-md-4 mb-4">
            <div class="card card-custom border-0 p-4 h-100 shadow-sm transition-hover">
                <div class="icon-box mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; background: var(--light-purple); border-radius: 50%; color: var(--deep-purple);">
                    <i class="bi bi-lightning-fill" style="font-size: 2.5rem;"></i>
                </div>
                <h4 class="fw-bold">Cepat & Mudah</h4>
                <p class="text-muted">Proses peminjaman buku hanya butuh hitungan detik dengan antarmuka yang simpel.</p>
            </div>
        </article>
    </div>
</section>

<!-- Footer Section -->
<footer class="pt-5 pb-3" style="background-color: var(--deep-purple); color: white; box-shadow: 0 -10px 30px rgba(108, 92, 231, 0.1);">
    <div class="container pb-4">
        <div class="row g-4">
            <!-- Brand & Description -->
            <div class="col-lg-4 col-md-6">
                <h3 class="fw-bold mb-4 text-white" style="letter-spacing: 1px;">SIPENAKU</h3>
                <p class="small text-white" style="text-align: justify; line-height: 1.8;">
                    SIPENAKU adalah solusi digital terbaik untuk manajemen perpustakaan sekolah. Kami berkomitmen untuk meningkatkan literasi melalui teknologi yang mudah digunakan dan efisien untuk seluruh siswa dan pengajar.
                </p>
                <div class="d-flex gap-3 mt-4">
                    <a href="#" class="btn btn-sm btn-outline-light rounded-circle shadow-sm"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="btn btn-sm btn-outline-light rounded-circle shadow-sm"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="btn btn-sm btn-outline-light rounded-circle shadow-sm"><i class="bi bi-twitter-x"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6">
                <h5 class="fw-bold mb-4 text-white">Navigasi</h5>
                <ul class="list-unstyled">
                    <li class="mb-3"><a href="#" class="text-white text-decoration-none hover-accent link-footer">Beranda</a></li>
                    <li class="mb-3"><a href="#" class="text-white text-decoration-none hover-accent link-footer">Tentang Kami</a></li>
                    <li class="mb-3"><a href="#" class="text-white text-decoration-none hover-accent link-footer">Fitur</a></li>
                    <li class="mb-3"><a href="{{ route('role.selection') }}" class="text-white text-decoration-none hover-accent link-footer">Login</a></li>
                </ul>
            </div>

            <!-- Newsletter -->
            <div class="col-lg-4 col-md-6">
                <h5 class="fw-bold mb-4 text-white">Berlangganan</h5>
                <p class="small text-white mb-4">Dapatkan update terbaru mengenai koleksi buku dan fitur sistem kami langsung di email anda.</p>
                <form action="#" class="input-group mb-3 shadow-sm">
                    <input type="email" class="form-control border-0 px-4" placeholder="Email Anda" style="border-radius: 30px 0 0 30px; padding: 12px; background: rgba(255,255,255,0.9);">
                    <button class="btn btn-white border-0 px-4" type="submit" style="border-radius: 0 30px 30px 0; background-color: white; color: var(--deep-purple); font-weight: bold;">
                        <i class="bi bi-send-fill"></i>
                    </button>
                </form>
            </div>

            <!-- Contact info -->
            <div class="col-lg-2 col-md-6">
                <h5 class="fw-bold mb-4 text-white">Kontak</h5>
                <p class="small text-white mb-3">
                    <i class="bi bi-geo-alt-fill me-2 text-white"></i> Jl. Pendidikan No. 123, Jakarta
                </p>
                <p class="small text-white mb-3">
                    <i class="bi bi-envelope-fill me-2 text-white"></i> info@sipenaku.sch.id
                </p>
                <p class="small text-white mb-3">
                    <i class="bi bi-telephone-fill me-2 text-white"></i> (021) 1234-5678
                </p>
            </div>
        </div>
    </div>
    
    <div class="container">
        <hr class="bg-white opacity-25">
    </div>
    
    <div class="container text-center pt-2">
        <p class="small text-white opacity-75 mb-0">
            &copy; 2026 SIPENAKU. All rights reserved. Designed with <i class="bi bi-heart-fill text-danger"></i> for education.
        </p>
    </div>
</footer>
<style>
    .hover-opacity-100:hover {
        opacity: 1 !important;
        transition: 0.3s;
    }
    .bounce {
        animation: bounce 2s infinite;
    }
    @keyframes bounce {
        0%, 20%, 50%, 80%, 100% {transform: translateY(0);}
        40% {transform: translateY(-10px);}
        60% {transform: translateY(-5px);}
    }
    .transition-hover {
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .transition-hover:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important;
    }
</style>
@endsection
