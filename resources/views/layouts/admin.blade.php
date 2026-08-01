<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Warkop Stencu</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- DataTables Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --primary-coffee: #3a2312;
            --primary-coffee-dark: #1e1107;
            --primary-coffee-light: #523a2f;
            --accent-cream: #efe5d4;
            --accent-gold: #c5a880;
            --dark-charcoal: #120905;
            --bg-light: #faf8f5;
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at top right, #24140b 0%, #120905 100%);
            color: #efe5d4;
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #120905;
        }
        ::-webkit-scrollbar-thumb {
            background: var(--accent-gold);
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-coffee-light);
        }

        /* Sidebar Styling */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: linear-gradient(180deg, var(--dark-charcoal) 0%, var(--primary-coffee-dark) 100%);
            color: var(--accent-cream);
            z-index: 1000;
            transition: all 0.3s ease;
            box-shadow: 4px 0 25px rgba(0,0,0,0.35);
            border-right: 1px solid rgba(197, 168, 128, 0.1);
        }

        .sidebar-brand {
            padding: 24px 25px;
            border-bottom: 1px solid rgba(197, 168, 128, 0.1);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-brand i {
            font-size: 1.8rem;
            color: var(--accent-gold);
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
        }

        .sidebar-brand span {
            font-weight: 700;
            font-size: 1.2rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            background: linear-gradient(45deg, var(--accent-cream), var(--accent-gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .sidebar-menu {
            padding: 20px 15px;
            list-style: none;
            margin: 0;
        }

        .sidebar-menu .menu-header {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: rgba(197, 168, 128, 0.5);
            margin: 20px 10px 8px 10px;
            font-weight: 700;
        }

        .sidebar-menu li a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            color: rgba(239, 229, 212, 0.75);
            text-decoration: none;
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.3s ease;
            margin-bottom: 5px;
            border: 1px solid transparent;
        }

        .sidebar-menu li a:hover {
            background-color: rgba(197, 168, 128, 0.08);
            color: var(--accent-gold);
            border-color: rgba(197, 168, 128, 0.1);
        }

        .sidebar-menu li {
            position: relative;
        }

        .sidebar-menu li.active::before {
            content: "";
            position: absolute;
            left: -15px;
            top: 15%;
            height: 70%;
            width: 4px;
            background-color: var(--accent-gold);
            border-radius: 0 4px 4px 0;
        }

        .sidebar-menu li.active a {
            background: linear-gradient(90deg, rgba(197, 168, 128, 0.12) 0%, rgba(197, 168, 128, 0.02) 100%) !important;
            color: var(--accent-gold) !important;
            border: 1px solid rgba(197, 168, 128, 0.15) !important;
            border-left: none !important;
            box-shadow: none !important;
            border-radius: 0 10px 10px 0 !important;
        }

        .sidebar-menu li a i {
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }

        .sidebar-menu .submenu {
            list-style: none;
            padding-left: 32px;
            margin-top: 4px;
            margin-bottom: 8px;
        }

        .sidebar-menu .submenu a {
            padding: 8px 15px;
            font-size: 0.9rem;
        }

        /* Top Navbar Styling */
        .top-navbar {
            margin-left: var(--sidebar-width);
            height: 70px;
            background-color: rgba(18, 9, 5, 0.8);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(197, 168, 128, 0.15);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            position: sticky;
            top: 0;
            z-index: 999;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
        }

        .top-navbar .dropdown-toggle {
            color: #efe5d4 !important;
        }

        .toggle-sidebar-btn {
            background: none;
            border: none;
            font-size: 1.3rem;
            color: var(--accent-gold);
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .toggle-sidebar-btn:hover {
            color: var(--accent-cream);
        }

        .user-dropdown img {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--accent-gold);
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        /* Main Content Styling */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 30px;
            min-height: calc(100vh - 70px);
            transition: all 0.3s ease;
        }

        /* Card Customizations */
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.05);
            background: linear-gradient(135deg, #24140b 0%, #1c0e07 100%);
            overflow: hidden;
            border: 1px solid rgba(197, 168, 128, 0.2);
            color: #efe5d4;
            transition: transform 0.3s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.3s ease;
        }
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.4);
            border-color: var(--accent-gold);
        }

        .card-header-coffee {
            background: linear-gradient(135deg, var(--primary-coffee) 0%, var(--primary-coffee-dark) 100%);
            color: var(--accent-cream);
            font-weight: 600;
            border-bottom: 1px solid rgba(197, 168, 128, 0.2);
            padding: 18px 24px;
        }
        .card-header {
            background-color: rgba(197, 168, 128, 0.05) !important;
            border-bottom: 1px solid rgba(197, 168, 128, 0.15) !important;
            color: var(--accent-cream) !important;
        }

        /* Button Customizations */
        .btn-coffee {
            background: linear-gradient(135deg, var(--primary-coffee) 0%, var(--primary-coffee-dark) 100%);
            border: none;
            color: var(--accent-cream);
            box-shadow: 0 4px 12px rgba(58, 35, 18, 0.15);
            transition: all 0.3s ease;
            font-weight: 500;
            border-radius: 8px;
            padding: 8px 16px;
        }

        .btn-coffee:hover {
            background: linear-gradient(135deg, var(--accent-gold) 0%, var(--primary-coffee) 100%);
            color: #fff;
            box-shadow: 0 6px 18px rgba(197, 168, 128, 0.3);
            transform: translateY(-2px);
        }

        .btn-outline-coffee {
            border: 1.5px solid var(--accent-gold);
            color: var(--accent-gold);
            transition: all 0.3s ease;
            font-weight: 500;
            border-radius: 8px;
            padding: 8px 16px;
            background: transparent;
        }

        .btn-outline-coffee:hover {
            background: linear-gradient(135deg, var(--accent-gold) 0%, var(--primary-coffee) 100%);
            color: #fff;
            border-color: transparent;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(197, 168, 128, 0.25);
        }

        /* Breadcrumb styling */
        .breadcrumb-item a {
            color: var(--accent-gold);
            text-decoration: none;
            font-weight: 500;
        }

        .breadcrumb-item.active {
            color: var(--accent-cream) !important;
            opacity: 0.8;
        }

        /* Text colors & Bootstrap Overrides */
        .text-coffee {
            color: var(--accent-gold) !important;
        }
        .text-dark {
            color: #fff !important;
        }
        .bg-light .text-dark,
        .bg-white .text-dark,
        .modal .text-dark,
        .swal2-html-container .text-dark {
            color: #212529 !important;
        }
        .text-muted {
            color: rgba(239, 229, 212, 0.6) !important;
        }
        .bg-white {
            background-color: transparent !important;
        }
        .bg-light {
            background-color: rgba(255, 255, 255, 0.05) !important;
        }

        /* Tables */
        .table {
            color: #efe5d4 !important;
            --bs-table-hover-bg: rgba(197, 168, 128, 0.08);
            --bs-table-striped-bg: rgba(197, 168, 128, 0.03);
            border-color: rgba(197, 168, 128, 0.15) !important;
            background-color: transparent !important;
        }
        .table th, .table td {
            border-bottom-color: rgba(197, 168, 128, 0.15) !important;
            background-color: transparent !important;
            color: #efe5d4 !important;
        }
        .table-striped>tbody>tr:nth-of-type(odd)>* {
            background-color: rgba(255, 255, 255, 0.02) !important;
            color: #efe5d4 !important;
            box-shadow: none !important;
        }
        .table-striped>tbody>tr:nth-of-type(even)>* {
            background-color: transparent !important;
            color: #efe5d4 !important;
            box-shadow: none !important;
        }
        .table-hover>tbody>tr:hover>* {
            background-color: rgba(197, 168, 128, 0.08) !important;
            color: #fff !important;
            box-shadow: none !important;
        }
        .table-coffee {
            background: linear-gradient(135deg, var(--primary-coffee) 0%, var(--primary-coffee-dark) 100%) !important;
        }
        .table-coffee th, .table-coffee td {
            background: transparent !important;
        }

        /* List Group Item dark theme */
        .list-group-item {
            background-color: rgba(255, 255, 255, 0.02) !important;
            border-color: rgba(197, 168, 128, 0.15) !important;
            color: #efe5d4 !important;
        }

        /* Inputs & Selects */
        .form-control, .form-select {
            background-color: rgba(255, 255, 255, 0.04) !important;
            border: 1.5px solid rgba(197, 168, 128, 0.2) !important;
            color: #fff !important;
            border-radius: 10px !important;
            padding: 10px 15px !important;
            transition: all 0.3s ease !important;
        }
        .form-control:focus, .form-select:focus {
            background-color: rgba(255, 255, 255, 0.08) !important;
            border-color: var(--accent-gold) !important;
            box-shadow: 0 0 0 0.25rem rgba(197, 168, 128, 0.15) !important;
            color: #fff !important;
        }

        /* Modal Customizations */
        .modal-content {
            background: linear-gradient(135deg, #24140b 0%, #1c0e07 100%) !important;
            border: 1px solid rgba(197, 168, 128, 0.25) !important;
            color: #efe5d4 !important;
            border-radius: 18px !important;
        }
        .modal-header {
            border-bottom: 1px solid rgba(197, 168, 128, 0.15) !important;
        }
        .modal-footer {
            border-top: 1px solid rgba(197, 168, 128, 0.15) !important;
        }

        /* DataTables Customizations */
        .dataTables_wrapper {
            color: #efe5d4 !important;
        }
        .dataTables_filter input {
            background-color: rgba(255, 255, 255, 0.04) !important;
            border: 1.5px solid rgba(197, 168, 128, 0.2) !important;
            color: #fff !important;
            border-radius: 8px !important;
            padding: 5px 10px !important;
        }
        .page-link {
            background-color: rgba(255, 255, 255, 0.04) !important;
            border-color: rgba(197, 168, 128, 0.2) !important;
            color: var(--accent-gold) !important;
        }
        .page-item.active .page-link {
            background: linear-gradient(135deg, var(--accent-gold) 0%, var(--primary-coffee) 100%) !important;
            border-color: transparent !important;
            color: #fff !important;
        }

        /* Responsive */
        @media (max-width: 991.98px) {
            .sidebar {
                left: calc(-1 * var(--sidebar-width));
            }
            .sidebar.active {
                left: 0;
            }
            .top-navbar {
                margin-left: 0;
                padding: 0 20px;
            }
            .main-content {
                margin-left: 0;
                padding: 20px 15px;
            }
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background-color: rgba(0,0,0,0.4);
                z-index: 998;
            }
            .sidebar-overlay.show {
                display: block;
            }
        }
    </style>
    @yield('styles')
</head>
<body>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <i class="fa-solid fa-mug-hot"></i>
            <span>Warkop Stencu</span>
        </div>
        <ul class="sidebar-menu">
            <li class="{{ Request::routeIs('dashboard') ? 'active' : '' }}">
                <a href="{{ route('dashboard') }}">
                    <i class="fa-solid fa-gauge"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <div class="menu-header">Master Data</div>
            <li class="{{ Request::routeIs('kategori.*') ? 'active' : '' }}">
                <a href="{{ route('kategori.index') }}">
                    <i class="fa-solid fa-tags"></i>
                    <span>Kategori Menu</span>
                </a>
            </li>
            <li class="{{ Request::routeIs('menu.*') ? 'active' : '' }}">
                <a href="{{ route('menu.index') }}">
                    <i class="fa-solid fa-bowl-food"></i>
                    <span>Menu</span>
                </a>
            </li>
            <li class="{{ Request::routeIs('meja.*') ? 'active' : '' }}">
                <a href="{{ route('meja.index') }}">
                    <i class="fa-solid fa-chair"></i>
                    <span>Meja Pelanggan</span>
                </a>
            </li>
            <li class="{{ Request::routeIs('bahan_baku.*') ? 'active' : '' }}">
                <a href="{{ route('bahan_baku.index') }}">
                    <i class="fa-solid fa-cubes"></i>
                    <span>Bahan Baku</span>
                </a>
            </li>
            <li class="{{ Request::routeIs('karyawan.*') ? 'active' : '' }}">
                <a href="{{ route('karyawan.index') }}">
                    <i class="fa-solid fa-users"></i>
                    <span>Data Karyawan</span>
                </a>
            </li>


            <div class="menu-header">Transaksi & Keuangan</div>
            <li class="{{ Request::routeIs('transaksi.*') ? 'active' : '' }}">
                <a href="{{ route('transaksi.index') }}">
                    <i class="fa-solid fa-receipt"></i>
                    <span>Data Transaksi</span>
                </a>
            </li>
            <li class="{{ Request::routeIs('laporan.*') ? 'active' : '' }}">
                <a href="{{ route('laporan.index') }}">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>Laporan Penjualan</span>
                </a>
            </li>

                <li class="{{ Request::routeIs('mutasi-stok.*') ? 'active' : '' }}">
                    <a href="{{ route('mutasi-stok.index') }}">
                        <i class="fa-solid fa-shuffle"></i>
                        <span>Mutasi Stok</span>
                    </a>
                </li>
                <li class="{{ Request::routeIs('mutasi-stok.create') ? 'active' : '' }}">
                    <a href="{{ route('mutasi-stok.create') }}">
                        <i class="fa-solid fa-plus-circle"></i>
                        <span>Tambah Mutasi</span>
                    </a>
                </li>
                <div class="menu-header">Pengguna</div>
            <li class="{{ Request::routeIs('profile') ? 'active' : '' }}">
                <a href="{{ route('profile') }}">
                    <i class="fa-solid fa-user-gear"></i>
                    <span>Profil Saya</span>
                </a>
            </li>
            <li>
                <a href="javascript:void(0);" onclick="confirmLogout()">
                    <i class="fa-solid fa-right-from-bracket text-danger"></i>
                    <span class="text-danger">Keluar</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Top Navbar -->
    <div class="top-navbar" id="topNavbar">
        <button class="toggle-sidebar-btn" id="toggleSidebar">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="d-flex align-items-center gap-3">
            <span class="d-none d-md-inline text-muted">
                Hari ini: <strong>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</strong>
            </span>
            <div class="dropdown user-dropdown">
                <a href="#" class="d-flex align-items-center gap-2 text-decoration-none dropdown-toggle text-dark" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=4e3629&color=f5ebd6" alt="Avatar">
                    <div class="d-none d-sm-block text-start">
                        <h6 class="mb-0 fw-semibold" style="font-size: 0.9rem;">{{ Auth::user()->name }}</h6>
                        <small class="text-muted text-uppercase" style="font-size: 0.75rem;">{{ Auth::user()->role === 'boss' ? 'Boss' : 'Asisten' }}</small>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow" style="border-radius: 10px;">
                    <li><a class="dropdown-item" href="{{ route('profile') }}"><i class="fa-solid fa-user me-2"></i> Profil</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="javascript:void(0);" onclick="confirmLogout()"><i class="fa-solid fa-right-from-bracket me-2"></i> Keluar</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <div class="container-fluid">
            <!-- Page Title & Breadcrumb -->
            <div class="row mb-4">
                <div class="col-12 d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">
                    <h3 class="fw-bold mb-0">@yield('page_title', 'Dashboard')</h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Stencu</a></li>
                            @yield('breadcrumb')
                        </ol>
                    </nav>
                </div>
            </div>

            @yield('content')
        </div>
    </div>

    <!-- Form helper for Logout -->
    <form id="logoutForm" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <!-- jQuery & Bootstrap 5 JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <!-- Sidebar Toggler script -->
    <script>
        $(document).ready(function() {
            $('#toggleSidebar').on('click', function() {
                $('#sidebar').toggleClass('active');
                $('#sidebarOverlay').toggleClass('show');
            });

            $('#sidebarOverlay').on('click', function() {
                $('#sidebar').removeClass('active');
                $(this).removeClass('show');
            });
        });

        function confirmLogout() {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Anda akan keluar dari sesi Sistem Informasi Warkop Stencu.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#4e3629',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Keluar!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('logoutForm').submit();
                }
            });
        }
    </script>

    <!-- SweetAlert Toast script -->
    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        @if(session('swal_success'))
            Toast.fire({
                icon: 'success',
                title: "{{ session('swal_success') }}"
            });
        @endif

        @if(session('swal_info'))
            Toast.fire({
                icon: 'info',
                title: "{{ session('swal_info') }}"
            });
        @endif

        @if(session('swal_error'))
            Toast.fire({
                icon: 'error',
                title: "{{ session('swal_error') }}"
            });
        @endif
    </script>

    @yield('scripts')
</body>
</html>
