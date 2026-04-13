@extends('layouts.app')

@section('styles')
<style>
    .wrapper {
        display: flex;
        width: 100%;
        align-items: stretch;
    }
    #sidebar {
        min-width: 280px;
        max-width: 280px;
        background: linear-gradient(180deg, var(--deep-purple) 0%, var(--primary-purple) 100%);
        color: #fff;
        transition: all 0.3s;
        position: sticky;
        top: 0;
        height: 100vh;
        align-self: flex-start;
        box-shadow: 4px 0 10px rgba(108, 92, 231, 0.1);
    }
    #sidebar .sidebar-header {
        padding: 30px 20px;
        background: rgba(0, 0, 0, 0.1);
        text-align: center;
    }
    #sidebar ul.components {
        padding: 20px 0;
    }
    #sidebar ul li a {
        padding: 15px 25px;
        font-size: 1.1em;
        display: block;
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        transition: 0.3s;
    }
    #sidebar ul li a:hover {
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
        padding-left: 30px;
    }
    #sidebar ul li.active > a {
        background: rgba(255, 255, 255, 0.2);
        color: #fff;
        border-right: 5px solid white;
    }
    #content {
        width: 100%;
        padding: 30px;
        background: var(--soft-purple);
    }
    .navbar-dashboard {
        background: white;
        border: none;
        padding: 15px 25px;
        margin-bottom: 30px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(108, 92, 231, 0.05);
    }
</style>
@yield('dashboard_styles')
@endsection

@section('content')
<div class="wrapper">
    <!-- Sidebar -->
    <nav id="sidebar">
        <div class="sidebar-header">
            <h5 class="mb-0">SIPENAKU</h5>
            <small>{{ $role_title ?? 'User' }}</small>
        </div>

        <ul class="list-unstyled components">
            @yield('sidebar_menu')
            <li>
                <a href="{{ route('landing') }}">Logout</a>
            </li>
        </ul>
    </nav>

    <!-- Page Content -->
    <main id="content">
        <header class="navbar-dashboard d-flex justify-content-between align-items-center shadow-sm">
            <h4 class="mb-0">@yield('page_title')</h4>
            <div class="user-info">
                <span>Welcome, <strong>{{ Auth::user()->name ?? 'Aura' }}</strong></span>
            </div>
        </header>

        <div class="container-fluid">
            @yield('dashboard_content')
        </div>
    </main>
</div>
@endsection
