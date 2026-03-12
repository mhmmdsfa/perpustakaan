<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        /* Pengaturan Dasar */
        body {
            overflow-x: hidden;
            background-color: #f4f7f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Layout Wrapper */
        #wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
            transition: all 0.3s ease-in-out;
        }

        /* --- Desain Sidebar --- */
        #sidebar-wrapper {
            min-width: 260px;
            max-width: 260px;
            background: linear-gradient(180deg, #0d6efd 0%, #0043a8 100%);
            color: #fff;
            min-height: 100vh;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            z-index: 1000;
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
        }

        /* Animasi Sidebar Ditutup (Toggled) */
        #wrapper.toggled #sidebar-wrapper {
            margin-left: -260px;
        }

        /* Header Sidebar */
        .sidebar-heading {
            padding: 1.5rem 1.25rem;
            font-size: 1.25rem;
            font-weight: 700;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        /* Menu Sidebar */
        .sidebar-menu {
            padding: 0;
            margin: 0;
            list-style: none;
            flex-grow: 1;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 14px 25px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .sidebar-link i {
            font-size: 1.2rem;
            margin-right: 15px;
            transition: transform 0.3s ease;
        }

        /* Animasi Hover Menu */
        .sidebar-link:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.1);
            border-left: 4px solid #ffc107; /* Aksen kuning */
            padding-left: 30px; /* Efek bergeser ke kanan */
        }

        .sidebar-link:hover i {
            transform: scale(1.15); /* Ikon membesar sedikit saat dihover */
            color: #ffc107;
        }

        /* Container Logout */
        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.15);
        }

        /* --- Konten Utama --- */
        #page-content-wrapper {
            width: 100%;
            min-width: 0;
            transition: all 0.3s ease-in-out;
            display: flex;
            flex-direction: column;
        }

        /* Topbar (Navigasi Atas) */
        .top-navbar {
            background: #ffffff;
            padding: 15px 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* Tombol Toggle Hamburger */
        #menu-toggle {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            color: #0d6efd;
            font-size: 1.4rem;
            padding: 5px 12px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        #menu-toggle:hover {
            background: #0d6efd;
            color: #fff;
            border-color: #0d6efd;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(13, 110, 253, 0.2);
        }

        /* --- Responsif --- */
        @media (max-width: 768px) {
            #sidebar-wrapper {
                margin-left: -260px; /* Sembunyikan default di layar kecil */
                position: fixed;
                height: 100vh;
            }
            #wrapper.toggled #sidebar-wrapper {
                margin-left: 0; /* Tampilkan saat ditoggle di layar kecil */
            }
            /* Overlay gelap saat sidebar muncul di mobile */
            #wrapper.toggled::after {
                content: '';
                position: fixed;
                top: 0; left: 0; right: 0; bottom: 0;
                background: rgba(0,0,0,0.5);
                z-index: 999;
            }
        }
    </style>
</head>
<body>

    <div id="wrapper">
        <div id="sidebar-wrapper">
            <div class="sidebar-heading">
                <i class="bi bi-book-half me-2"></i> Library
            </div>

            @auth
            <div class="sidebar-menu mt-3">
                <a href="/dashboard" class="sidebar-link">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
                <a href="/buku" class="sidebar-link">
                    <i class="bi bi-journals"></i> Daftar Buku
                </a>

                @if(auth()->user()->role == 'administrator' || auth()->user()->role == 'petugas')
                <a href="/kategori" class="sidebar-link">
                    <i class="bi bi-tags-fill"></i> Kategori
                </a>
                <a href="/users" class="sidebar-link">
                    <i class="bi bi-people-fill"></i> Manajemen User
                </a>
                <a href="/laporan" class="sidebar-link">
                    <i class="bi bi-file-earmark-bar-graph-fill"></i> Laporan
                </a>
                @endif

                <a href="/peminjaman" class="sidebar-link">
                    <i class="bi bi-journal-arrow-up"></i> Peminjaman
                </a>

                @if(auth()->user()->role == 'peminjam')
                <a href="/koleksi" class="sidebar-link">
                    <i class="bi bi-bookmarks-fill"></i> Koleksi Pribadi
                </a>
                @endif
            </div>

            <div class="sidebar-footer">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-danger w-100 shadow-sm rounded-pill py-2" type="submit" style="transition: transform 0.2s;">
                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                    </button>
                </form>
            </div>
            @endauth
        </div>
        <div id="page-content-wrapper">
            <nav class="top-navbar">
                <div class="d-flex align-items-center">
                    <button id="menu-toggle" title="Toggle Sidebar">
                        <i class="bi bi-list"></i>
                    </button>
                    <h5 class="mb-0 ms-3 fw-bold text-primary d-md-none">
                        Perpus Digital
                    </h5>
                </div>

                @auth
                <div class="d-none d-md-flex align-items-center">
                    <div class="text-end me-3">
                        <div class="fw-bold text-dark lh-1" style="font-size: 0.95rem;">{{ auth()->user()->nama_lengkap ?? 'Pengguna' }}</div>
                        <small class="text-muted text-uppercase" style="font-size: 0.75rem;">{{ auth()->user()->role }}</small>
                    </div>
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;">
                        <i class="bi bi-person-fill fs-5"></i>
                    </div>
                </div>
                @endauth
            </nav>

            <div class="container-fluid py-4 px-4 px-md-5">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Script untuk animasi slider / toggle menu sidebar
        document.getElementById("menu-toggle").addEventListener("click", function(e) {
            e.preventDefault();
            document.getElementById("wrapper").classList.toggle("toggled");
        });

        // Menutup sidebar jika mengklik area overlay gelap (khusus mobile)
        document.addEventListener('click', function(event) {
            var wrapper = document.getElementById("wrapper");
            var isClickInside = document.getElementById("sidebar-wrapper").contains(event.target) || document.getElementById("menu-toggle").contains(event.target);

            if (!isClickInside && wrapper.classList.contains("toggled") && window.innerWidth <= 768) {
                wrapper.classList.remove("toggled");
            }
        });
    </script>
</body>
</html>