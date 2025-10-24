<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    <nav>
        <div class="logo">E-KOP</div>
        <ul class="d-flex">
            <li><a href="{{ route('anggota.dashang') }}">Beranda</a></li>
            <li><a href="{{ route('anggota.dashang') }}">Surat Masuk</a></li>
            <li><a href="{{ route('anggota.dashang') }}">Nomor Surat</a></li>
            
        </ul>
    </nav>
    <main class="py-4">
        @yield('content')
        @stack('scripts')
    </main>
</body>
</html>

<style>
    body {
        font-family: 'Montserrat', sans-serif;
    }
    nav {
        /* WARNA UNGU UTAMA */
        background-color: #753EC3; 
        height: 80px;
        display: flex;
        justify-content: space-between; /* Menempatkan logo dan menu di ujung */
        align-items: center;
        padding: 0 20px;
    }
    nav .logo {
        font-size: 24px;
        color: white;
        font-weight: bold;
    }
    nav ul {
        list-style-type: none;
        margin: 0;
        padding: 0;
        display: flex;
    }
    nav ul li a {
        color: white;
        text-decoration: none;
        padding: 10px 15px;
        display: block;
        transition: background-color 0.3s ease;
    }
    nav ul li a:hover {
        /* WARNA UNGU HOVER */
        background-color: #5b2d99; 
    }
</style>
