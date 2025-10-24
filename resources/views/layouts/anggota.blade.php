<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Anggota</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #f4f7f6;
        }
        nav {
            background-color: rgba(117, 62, 195, 1);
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
            gap: 20px;
        }
        nav ul li a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            display: flex;
            align-items: center;
            transition: background-color 0.3s ease;
        }
        nav ul li a:hover {
            background-color: rgba(75, 24, 148, 1);
            opacity: 0.9;
            border-radius: 10px;
            color: aliceblue;
        }
        .main-content {
            padding: 20px;
        }
        /* Tambahkan CSS untuk header, cards, dll. di sini */
        .header {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }
        .cards {
            display: flex;
            gap: 20px;
        }
        .card {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            flex: 1;
            box-sizing: border-box;
        }
        .card h3 {
            margin-top: 0;
            color: #0c6a71;
        }
        .card p {
            font-size: 24px;
            font-weight: bold;
            margin: 0;
            color: #555;
        }
    </style>
</head>
<body>
    <nav>
        <div class="logo">E-KOP</div>
        <ul>
            <li><a class="nav-link" href="{{ route('anggota.dashang') }}"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a class="nav-link" href="{{ route('anggota.form_upload') }}"><i class="fas fa-file-upload"></i> Upload Surat</a></li>
            <li><a class="nav-link" href="{{ route('anggota.surat_masuk') }}"><i class="fas fa-file-invoice"></i> Surat Masuk</a></li>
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
    </main>

</body>
</html>