@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid">
    <div class="hero">
        <h1><i class="bi bi-speedometer2"></i> Admin Dashboard</h1>
        <p>Kelola semua data tiket bioskop Anda</p>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-film" style="font-size: 2rem; color: var(--primary);"></i>
                    <h5 class="mt-3">Total Film</h5>
                    <h2 style="color: var(--primary);">{{ $totalMovies }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-building" style="font-size: 2rem; color: var(--primary);"></i>
                    <h5 class="mt-3">Total Studio</h5>
                    <h2 style="color: var(--primary);">{{ $totalStudios }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-calendar-event" style="font-size: 2rem; color: var(--primary);"></i>
                    <h5 class="mt-3">Total Jadwal</h5>
                    <h2 style="color: var(--primary);">{{ $totalShowtimes }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-ticket-perforated" style="font-size: 2rem; color: var(--primary);"></i>
                    <h5 class="mt-3">Total Tiket</h5>
                    <h2 style="color: var(--primary);">{{ $totalTickets }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Revenue & Users -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header border-bottom border-secondary">
                    <h5><i class="bi bi-cash-coin"></i> Statistik Pendapatan</h5>
                </div>
                <div class="card-body">
                    <p><strong>Total Pendapatan:</strong> <span style="color: var(--primary); font-size: 1.5rem;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span></p>
                    <p><strong>Tiket Terjual (Bayar):</strong> <span style="color: var(--primary);">{{ $paidTickets }}</span></p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header border-bottom border-secondary">
                    <h5><i class="bi bi-people"></i> Statistik Pengguna</h5>
                </div>
                <div class="card-body">
                    <p><strong>Total Pengguna:</strong> <span style="color: var(--primary); font-size: 1.2rem;">{{ $totalUsers }}</span></p>
                    <p><strong>Total Admin:</strong> <span style="color: var(--primary);">{{ $totalAdmins }}</span></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Management Links -->
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="mb-3">Menu Manajemen</h4>
        </div>
        <div class="col-md-3">
            <a href="{{ route('admin.movies.index') }}" class="btn btn-outline-primary w-100 py-3 mb-2">
                <i class="bi bi-film"></i><br>Kelola Film
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('admin.studios.index') }}" class="btn btn-outline-primary w-100 py-3 mb-2">
                <i class="bi bi-building"></i><br>Kelola Studio
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('admin.showtimes.index') }}" class="btn btn-outline-primary w-100 py-3 mb-2">
                <i class="bi bi-calendar-event"></i><br>Kelola Jadwal
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('admin.tickets.index') }}" class="btn btn-outline-primary w-100 py-3 mb-2">
                <i class="bi bi-ticket-perforated"></i><br>Kelola Tiket
            </a>
        </div>
    </div>

    <!-- Recent Tickets -->
    <div class="row">
        <div class="col-12">
            <div class="card glass-card shadow-lg border-0">
                <div class="card-header border-bottom border-secondary">
                    <h5><i class="bi bi-clock-history"></i> Tiket Terbaru</h5>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Nomor Tiket</th>
                                <th>Pengguna</th>
                                <th>Film</th>
                                <th>Harga</th>
                                <th>Status Pembayaran</th>
                                <th>Status Tiket</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentTickets as $ticket)
                                <tr>
                                    <td><strong>{{ $ticket->ticket_number }}</strong></td>
                                    <td>{{ $ticket->user->name }}</td>
                                    <td>{{ $ticket->showtime->movie->title }}</td>
                                    <td>Rp {{ number_format($ticket->total_price, 0, ',', '.') }}</td>
                                    <td>
                                        @if($ticket->payment_status === 'paid')
                                            <span class="badge badge-success">Dibayar</span>
                                        @elseif($ticket->payment_status === 'pending')
                                            <span class="badge badge-warning">Menunggu</span>
                                        @else
                                            <span class="badge badge-danger">Dibatalkan</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($ticket->ticket_status === 'active')
                                            <span class="badge badge-info">Aktif</span>
                                        @elseif($ticket->ticket_status === 'used')
                                            <span class="badge badge-success">Digunakan</span>
                                        @else
                                            <span class="badge badge-danger">Dibatalkan</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">Belum ada tiket</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
