<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>POS Kasir - Warkop Stencu</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --primary-coffee: #3a2312;
            --primary-coffee-dark: #1e1107;
            --primary-coffee-light: #523a2f;
            --accent-cream: #efe5d4;
            --accent-gold: #c5a880;
            --dark-charcoal: #120905;
            --bg-light: #f7f3eb;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at top right, #24140b 0%, #120905 100%);
            color: #efe5d4;
            height: 100vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .pos-navbar {
            background-color: var(--dark-charcoal);
            color: var(--accent-cream);
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.35);
            z-index: 10;
            border-bottom: 1px solid rgba(197, 168, 128, 0.15);
        }

        .pos-navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.3rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .pos-navbar-brand i {
            color: var(--accent-cream);
        }

        .pos-container {
            flex: 1;
            display: flex;
            overflow: hidden;
            height: calc(100vh - 70px);
        }

        .pos-menu-section {
            flex: 7;
            padding: 20px;
            overflow-y: auto;
            height: 100%;
        }

        .pos-cart-section {
            flex: 5;
            background: linear-gradient(180deg, #24140b 0%, #1c0e07 100%);
            border-left: 1px solid rgba(197, 168, 128, 0.15);
            box-shadow: -5px 0 15px rgba(0, 0, 0, 0.2);
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        /* Category buttons */
        .category-btn {
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(197, 168, 128, 0.2);
            color: var(--accent-gold);
            border-radius: 30px;
            padding: 8px 20px;
            font-weight: 600;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .category-btn.active, .category-btn:hover {
            background: linear-gradient(135deg, var(--accent-gold) 0%, var(--primary-coffee) 100%);
            border-color: transparent;
            color: #fff;
            box-shadow: 0 6px 15px rgba(197, 168, 128, 0.25);
        }

        /* Menu card style */
        .menu-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            background: linear-gradient(135deg, #2d1a10 0%, #1c0e07 100%);
            overflow: hidden;
            transition: all 0.2s ease;
            cursor: pointer;
            border: 1px solid rgba(197, 168, 128, 0.15);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(197, 168, 128, 0.25);
            border-color: var(--accent-gold);
        }

        .menu-card-img {
            height: 140px;
            object-fit: cover;
            background-color: #24140b;
        }

        .menu-card-body {
            padding: 15px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .menu-card-title {
            font-weight: 700;
            font-size: 0.95rem;
            color: #efe5d4;
            margin-bottom: 5px;
            line-height: 1.3;
        }

        .menu-card-price {
            font-weight: 700;
            color: var(--accent-gold);
            font-size: 1.05rem;
        }

        /* Cart layout styling */
        .cart-header {
            padding: 20px;
            border-bottom: 1px solid rgba(197, 168, 128, 0.15);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .cart-items {
            flex: 1;
            overflow-y: auto;
            padding: 15px 20px;
        }

        .cart-item {
            padding: 12px 0;
            border-bottom: 1px solid rgba(197, 168, 128, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .cart-checkout-form {
            padding: 20px;
            border-top: 1px solid rgba(197, 168, 128, 0.15);
            background-color: rgba(0, 0, 0, 0.15);
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .quantity-btn {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: 1px solid var(--accent-gold);
            background-color: transparent;
            color: var(--accent-gold);
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .quantity-btn:hover {
            background-color: var(--primary-coffee);
            color: #fff;
        }

        .quantity-val {
            font-weight: 600;
            min-width: 25px;
            text-align: center;
            color: #fff;
        }

        /* Payment Buttons styling */
        .payment-method-btn {
            flex: 1;
            border: 1.5px solid rgba(197, 168, 128, 0.2);
            background-color: rgba(255, 255, 255, 0.04);
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            color: var(--accent-gold);
            transition: all 0.2s ease;
        }

        .payment-method-btn.active {
            background: linear-gradient(135deg, var(--accent-gold) 0%, var(--primary-coffee) 100%);
            border-color: transparent;
            color: #fff;
            box-shadow: 0 6px 15px rgba(197, 168, 128, 0.25);
        }

        /* Sidebar Styling */
        .pos-sidebar {
            width: 250px;
            background-color: var(--dark-charcoal);
            color: var(--accent-cream);
            height: 100%;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(197, 168, 128, 0.15);
            transition: all 0.3s ease;
            z-index: 99;
        }

        .pos-sidebar-menu {
            list-style: none;
            padding: 20px 15px;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .pos-sidebar-menu li a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            color: rgba(245, 235, 214, 0.8);
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s ease;
            border: 1px solid transparent;
        }

        .pos-sidebar-menu li {
            position: relative;
        }

        .pos-sidebar-menu li.active::before {
            content: "";
            position: absolute;
            left: -15px;
            top: 15%;
            height: 70%;
            width: 4px;
            background-color: var(--accent-gold);
            border-radius: 0 4px 4px 0;
        }

        .pos-sidebar-menu li.active a {
            background: linear-gradient(90deg, rgba(197, 168, 128, 0.12) 0%, rgba(197, 168, 128, 0.02) 100%) !important;
            color: var(--accent-gold) !important;
            border: 1px solid rgba(197, 168, 128, 0.15) !important;
            border-left: none !important;
            box-shadow: none !important;
            border-radius: 0 8px 8px 0 !important;
        }

        .pos-sidebar-menu li a i {
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }

        /* Card Customizations to match dark theme */
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.05);
            background: linear-gradient(135deg, #24140b 0%, #1c0e07 100%) !important;
            overflow: hidden;
            border: 1px solid rgba(197, 168, 128, 0.2) !important;
            color: #efe5d4 !important;
            transition: transform 0.3s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.3s ease;
        }
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.4);
            border-color: var(--accent-gold);
        }
        .card-header {
            background-color: rgba(197, 168, 128, 0.05) !important;
            border-bottom: 1px solid rgba(197, 168, 128, 0.15) !important;
            color: var(--accent-cream) !important;
        }
        .card-footer {
            border-top: 1px solid rgba(197, 168, 128, 0.15) !important;
            background-color: rgba(197, 168, 128, 0.02) !important;
        }

        /* Forms & Inputs in POS */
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
        .bg-white {
            background-color: transparent !important;
        }
        .text-dark {
            color: #efe5d4 !important;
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

        .pos-content-wrapper {
            flex: 1;
            display: flex;
            overflow: hidden;
            height: 100%;
        }

        /* Responsive breakpoints */
        @media (max-width: 991.98px) {
            .pos-container {
                flex-direction: column;
                overflow-y: auto;
                height: auto;
            }
            .pos-menu-section {
                flex: none;
                height: auto;
                overflow-y: visible;
            }
            .pos-cart-section {
                flex: none;
                height: auto;
                border-left: none;
                border-top: 1px solid rgba(0, 0, 0, 0.08);
            }
            .pos-content-wrapper {
                flex-direction: column;
                overflow-y: auto;
                height: auto;
            }
        }

        @media (max-width: 767.98px) {
            .pos-sidebar {
                position: fixed;
                top: 70px;
                left: -250px;
                height: calc(100vh - 70px);
                z-index: 1000;
            }
            .pos-sidebar.active {
                left: 0;
            }
        }

        /* Tables Custom styling to prevent unreadable white rows */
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
            color: var(--accent-cream) !important;
        }

        /* List Group Item dark theme */
        .list-group-item {
            background-color: rgba(255, 255, 255, 0.02) !important;
            border-color: rgba(197, 168, 128, 0.15) !important;
            color: #efe5d4 !important;
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- POS Header -->
    <div class="pos-navbar">
        <div class="pos-navbar-brand">
            <button class="btn text-light me-2 border-0 d-md-none" id="toggle-pos-sidebar" style="padding: 0;">
                <i class="fa-solid fa-bars fs-4 text-cream"></i>
            </button>
            <i class="fa-solid fa-mug-hot"></i>
            <span>Warkop Stencu (POS Kasir)</span>
        </div>
        
        <div class="d-flex align-items-center gap-3">
            <span class="d-none d-sm-inline text-light text-opacity-75" id="live-clock">
                Loading...
            </span>
            <div class="vr bg-light d-none d-sm-block"></div>
            <div class="d-flex align-items-center gap-2">
                <i class="fa-solid fa-user-circle text-cream" style="font-size: 1.2rem;"></i>
                <span class="fw-semibold text-cream">{{ Auth::user()->name }}</span>
            </div>
            <a href="javascript:void(0);" onclick="confirmLogout()" class="btn btn-sm btn-outline-danger border-0">
                <i class="fa-solid fa-right-from-bracket"></i>
            </a>
        </div>
    </div>

    <!-- Hidden Logout form -->
    <form id="logoutForm" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <!-- Main Section -->
    <div class="pos-container">
        <!-- Sidebar -->
        <div class="pos-sidebar" id="posSidebar">
            <ul class="pos-sidebar-menu">
                <li class="{{ Request::routeIs('pos') ? 'active' : '' }}">
                    <a href="{{ route('pos') }}">
                        <i class="fa-solid fa-cash-register"></i>
                        <span>POS Kasir</span>
                    </a>
                </li>
                <li class="{{ Request::routeIs('pos.transaksi') ? 'active' : '' }}">
                    <a href="{{ route('pos.transaksi') }}">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                        <span>Data Transaksi</span>
                    </a>
                </li>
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

        <div class="pos-content-wrapper">
            @yield('content')
        </div>
    </div>

    <!-- jQuery & Bootstrap 5 JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Clock, Sidebar Toggle & Logout confirmations -->
    <script>
        $(document).ready(function() {
            $('#toggle-pos-sidebar').on('click', function(e) {
                e.stopPropagation();
                $('#posSidebar').toggleClass('active');
            });
            $(document).on('click', function(e) {
                if (!$(e.target).closest('#posSidebar, #toggle-pos-sidebar').length) {
                    $('#posSidebar').removeClass('active');
                }
            });
        });

        function updateClock() {
            const now = new Date();
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const dayName = days[now.getDay()];
            const timeStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            const dateStr = now.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
            document.getElementById('live-clock').innerText = `${dayName}, ${dateStr} - ${timeStr}`;
        }
        setInterval(updateClock, 1000);
        updateClock();

        function confirmLogout() {
            Swal.fire({
                title: 'Konfirmasi Keluar',
                text: "Anda akan keluar dari sesi Kasir.",
                icon: 'question',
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

    @yield('scripts')
</body>
</html>
