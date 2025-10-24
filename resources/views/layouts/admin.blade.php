<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Admin</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">

    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

  

    @stack('styles') 
</head>
<body>
    <nav>
    <div class="logo">E-KOP</div>
    <ul class="d-flex">
        <li><a class="nav-link" href="{{ route('admin.dashboard') }}">Beranda</a></li>
        <!-- <li><a class="nav-link" href="{{ route('admin.upload.form') }}">Unggah Surat Masuk</a></li> -->
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.daftar_surat_masuk') }}">Daftar Surat Masuk</a>
        </li>
        <!-- <li>
            <a href="{{ route('register') }}" class="">
                <i class="fas fa-user-plus"></i> Daftarkan Akun
            </a>
        </li> -->
        <!-- <li class="dropdown">
            <a href="#">Nomor Surat ▼ <i class="fas fa-caret-down"></i></a>
            <ul class="dropdown-menu">
                <li><a href="#">Bagian HI</a></li>
                <li><a href="#">Bagian P3KUM</a></li>
                <li><a href="#">Bagian PENTA</a></li>
                <li><a href="#">Bagian Sekretariat</a></li>
                <li><a href="#">Bagian Lembaga</a></li>
            </ul>
        </li> -->
        <li><form method="POST" action="{{ route('logout') }}">
                @csrf
                <a class="nav-link" href="#" onclick="event.preventDefault(); this.closest('form').submit();">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
        </form></li>
        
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
        background-color: #2e6c70; /* Warna hijau gelap */
        height: 80px;
        display: flex;
        justify-content: space-between;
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
    nav ul li {
        position: relative; /* Penting untuk dropdown */
    }
    nav ul li a {
        color: white;
        text-decoration: none;
        padding: 10px 15px;
        display: block;
        transition: background-color 0.3s ease;
    }
    nav ul li a:hover {
        background-color: #3b8e92;
        opacity: 0.9;
        border-radius: 10px;
        transition: background-color 0.3s ease-in-out, opacity 0.3s ease-in-out, border-radius 0.3s ease-in-out;
        color: aliceblue;
        }

    /* Styling Dropdown Menu */
    .dropdown-menu {
        display: none;
        position: absolute;
        background-color: #2e6c70;
        min-width: 200px;
        box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
        z-index: 1;
        top: 100%; 
        right: 0; 
        border-radius: 0 0 5px 5px; 
        padding: 10px 0;
        list-style: none; 
    }
    
    .dropdown-menu li a {
        color: white;
        padding: 12px 20px;
        text-align: left;
    }

    .dropdown-menu li a:hover {
        background-color: #ffffffff;
    }

    .dropdown:hover .dropdown-menu {
        display: block;
    }
</style>