@include('partials.header_tags')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SIPENAKU - Sistem Informasi Peminjaman Buku Sekolah">
    <meta name="author" content="SIPENAKU Team">
    <title>SIPENAKU - Sistem Peminjaman Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-purple: #AD88C6;
            --deep-purple: #7b5c9e;
            --light-purple: #E1AFD1;
            --soft-purple: #FFE6E6;
            --accent-purple: #AD88C6;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--soft-purple);
            color: #2d3436;
        }
        .purple-theme {
            background-color: var(--primary-purple);
            color: white;
        }
        .btn-purple {
            background-color: var(--deep-purple);
            color: white;
            border-radius: 12px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
        }
        .btn-purple:hover {
            background-color: #5849c4;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(108, 92, 231, 0.3);
            color: white;
        }
        .card-custom {
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(108, 92, 231, 0.1);
            border: none;
            transition: all 0.3s;
        }
        .text-purple {
            color: var(--deep-purple);
        }
        .bg-purple-gradient {
            background: linear-gradient(135deg, var(--primary-purple) 0%, var(--deep-purple) 100%);
        }
    </style>
    @yield('styles')
</head>
<body>
    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
