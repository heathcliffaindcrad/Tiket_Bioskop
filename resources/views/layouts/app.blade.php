<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Tiket Bioskop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #e50914;
            --dark: #1f1f1f;
            --light: #f5f5f5;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--dark);
            color: #fff;
        }

        /* Navbar */
        .navbar {
            background-color: var(--dark);
            border-bottom: 2px solid var(--primary);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary) !important;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .nav-link {
            color: #fff !important;
            margin: 0 10px;
            transition: color 0.3s;
        }

        .nav-link:hover {
            color: var(--primary) !important;
        }

        .nav-link.active {
            color: var(--primary) !important;
            border-bottom: 2px solid var(--primary);
        }

        /* Button */
        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
            font-weight: 600;
        }

        .btn-primary:hover {
            background-color: #c2040a;
            border-color: #c2040a;
        }

        /* Card */
        .card {
            background-color: #2f2f2f;
            border: 1px solid #444;
            color: #fff;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(229, 9, 20, 0.2);
        }

        /* Alert */
        .alert {
            border-radius: 0.5rem;
        }

        .alert-success {
            background-color: #28a745;
            color: #fff;
            border-color: #20c997;
        }

        .alert-danger {
            background-color: #dc3545;
            color: #fff;
            border-color: #721c24;
        }

        /* Footer */
        .footer {
            background-color: #1a1a1a;
            border-top: 2px solid var(--primary);
            padding: 2rem 0;
            margin-top: 4rem;
        }

        /* Main content */
        .main-content {
            min-height: calc(100vh - 200px);
            padding: 2rem 0;
        }

        /* Table */
        .table {
            color: #fff;
        }

        .table-dark {
            background-color: #2f2f2f;
        }

        .table thead th {
            border-bottom: 2px solid var(--primary);
            color: var(--primary);
        }

        .table tbody tr {
            border-bottom: 1px solid #444;
        }

        .table tbody tr:hover {
            background-color: #3a3a3a;
        }

        /* Badge */
        .badge {
            padding: 0.5rem 0.75rem;
            font-weight: 600;
        }

        .badge-success {
            background-color: #28a745;
        }

        .badge-warning {
            background-color: #ffc107;
            color: #000;
        }

        .badge-danger {
            background-color: #dc3545;
        }

        .badge-info {
            background-color: #17a2b8;
        }

        /* Form */
        .form-control, .form-select {
            background-color: #3a3a3a;
            border: 1px solid #555;
            color: #fff;
        }

        .form-control:focus, .form-select:focus {
            background-color: #3a3a3a;
            border-color: var(--primary);
            color: #fff;
            box-shadow: 0 0 0 0.2rem rgba(229, 9, 20, 0.25);
        }

        .form-label {
            color: #fff;
            font-weight: 500;
        }

        /* Pagination */
        .pagination {
            margin-top: 2rem;
        }

        .page-link {
            background-color: #2f2f2f;
            color: var(--primary);
            border: 1px solid #444;
        }

        .page-link:hover {
            background-color: var(--primary);
            color: #fff;
            border-color: var(--primary);
        }

        .page-item.active .page-link {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, rgba(229, 9, 20, 0.2) 0%, rgba(31, 31, 31, 0.8) 100%);
            padding: 4rem 0;
            text-align: center;
            margin-bottom: 3rem;
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: bold;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .hero p {
            font-size: 1.2rem;
            color: #ccc;
        }

        /* Movie Card */
        .movie-card {
            position: relative;
            overflow: hidden;
            border-radius: 0.5rem;
        }

        .movie-card img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .movie-card:hover img {
            transform: scale(1.05);
        }

        .movie-info {
            padding: 1rem;
        }

        .movie-title {
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .movie-meta {
            font-size: 0.9rem;
            color: #aaa;
        }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">
                <i class="bi bi-film"></i> CinemaHub
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-speedometer2"></i> Admin Panel
                                </a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('home') }}">
                                    <i class="bi bi-house"></i> Home
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('user.dashboard') }}">
                                    <i class="bi bi-ticket"></i> Dashboard
                                </a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <a class="nav-link" href="#">{{ auth()->user()->name }}</a>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="nav-link btn btn-link">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">
                                <i class="bi bi-person-plus"></i> Register
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Alert Messages -->
    @if($errors->any())
        <div class="container mt-3">
            <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-left: 4px solid var(--primary); background-color: rgba(220, 53, 69, 0.1);">
                <strong><i class="bi bi-exclamation-circle"></i> Terjadi Kesalahan!</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li style="margin-bottom: 0.5rem;">{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    @if(session('success'))
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-left: 4px solid #28a745; background-color: rgba(40, 167, 69, 0.1);">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="container mt-3">
            <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-left: 4px solid var(--primary); background-color: rgba(220, 53, 69, 0.1);">
                <i class="bi bi-exclamation-triangle"></i> <strong>Peringatan!</strong><br>
                {{ session('error') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Modal Konfirmasi Delete -->
    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background-color: #2f2f2f; border-color: #444;">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title" id="deleteConfirmLabel" style="color: var(--primary);">
                        <i class="bi bi-exclamation-triangle"></i> Konfirmasi Penghapusan
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="color: #fff;">
                    <p id="deleteConfirmMessage">Apakah Anda yakin ingin menghapus item ini?</p>
                    <p style="color: #aaa; font-size: 0.9rem;">
                        <i class="bi bi-info-circle"></i> Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Batal
                    </button>
                    <button type="button" class="btn btn-danger" id="deleteConfirmBtn" onclick="confirmDelete()">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h5><i class="bi bi-film"></i> CinemaHub</h5>
                    <p>Platform pemesanan tiket bioskop terpercaya dan mudah digunakan.</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Link Cepat</h5>
                    <ul class="list-unstyled">
                        <li><a href="/" class="text-decoration-none text-white">Beranda</a></li>
                        <li><a href="#" class="text-decoration-none text-white">Tentang Kami</a></li>
                        <li><a href="#" class="text-decoration-none text-white">Kontak</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Kontak</h5>
                    <p class="text-white">
                        <i class="bi bi-telephone"></i> +62 123 4567 8900<br>
                        <i class="bi bi-envelope"></i> info@cinemahub.com
                    </p>
                </div>
            </div>
            <hr class="bg-secondary">
            <div class="text-center text-white">
                <p>&copy; 2026 CinemaHub. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        let pendingDeleteForm = null;
        
        function showDeleteConfirm(form, message = null) {
            pendingDeleteForm = form;
            const modal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
            
            const defaultMessage = 'Apakah Anda yakin ingin menghapus item ini?';
            if (message) {
                document.getElementById('deleteConfirmMessage').textContent = message;
            } else {
                document.getElementById('deleteConfirmMessage').textContent = defaultMessage;
            }
            
            modal.show();
            return false;
        }
        
        function confirmDelete() {
            if (pendingDeleteForm) {
                pendingDeleteForm.submit();
            }
        }
    </script>
    
    @yield('scripts')
</body>
</html>
