<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Login') - Warkop Stencu</title>
    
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
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, var(--dark-charcoal) 0%, var(--primary-coffee-dark) 50%, var(--primary-coffee) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: radial-gradient(circle, rgba(245,235,214,0.03) 10%, transparent 10.01%);
            background-size: 20px 20px;
            pointer-events: none;
            z-index: 0;
        }

        .auth-container {
            z-index: 1;
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }

        .auth-card {
            background: rgba(26, 17, 11, 0.85);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(245, 235, 214, 0.15);
            border-radius: 20px;
            padding: 40px 30px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .auth-card:hover {
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6);
        }

        .auth-logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .auth-logo i {
            font-size: 3rem;
            color: var(--accent-gold);
            background: linear-gradient(45deg, var(--accent-cream), var(--accent-gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 10px;
            display: inline-block;
            filter: drop-shadow(0 2px 5px rgba(0,0,0,0.3));
        }

        .auth-logo h2 {
            font-weight: 700;
            letter-spacing: 1px;
            color: var(--accent-cream);
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .auth-logo p {
            color: rgba(245, 235, 214, 0.7);
            font-size: 0.9rem;
        }

        .form-label {
            color: var(--accent-cream);
            font-weight: 500;
            font-size: 0.85rem;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .form-control {
            background-color: rgba(255, 255, 255, 0.04);
            border: 1.5px solid rgba(197, 168, 128, 0.2);
            color: #fff;
            border-radius: 10px;
            padding: 12px 16px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            background-color: rgba(255, 255, 255, 0.08);
            border-color: var(--accent-gold);
            box-shadow: 0 0 0 0.25rem rgba(197, 168, 128, 0.15);
            color: #fff;
        }

        .btn-coffee {
            background: linear-gradient(135deg, var(--primary-coffee) 0%, var(--primary-coffee-dark) 100%);
            border: none;
            color: var(--accent-cream);
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(58, 35, 18, 0.4);
        }

        .btn-coffee:hover {
            background: linear-gradient(135deg, var(--accent-gold) 0%, var(--primary-coffee) 100%);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(197, 168, 128, 0.4);
        }

        .btn-coffee:active {
            transform: translateY(0);
        }

        .form-check-input {
            background-color: rgba(255, 255, 255, 0.05);
            border-color: rgba(245, 235, 214, 0.3);
        }

        .form-check-input:checked {
            background-color: var(--primary-coffee-light);
            border-color: var(--primary-coffee-light);
        }

        .form-check-label {
            color: rgba(245, 235, 214, 0.8);
            font-size: 0.875rem;
        }

        .text-cream {
            color: var(--accent-cream) !important;
        }
    </style>
</head>
<body>

    <div class="auth-container">
        @yield('content')
    </div>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- SweetAlert2 Toast Session script -->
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
</body>
</html>
