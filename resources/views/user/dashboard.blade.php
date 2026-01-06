@extends('layouts.app')

@section('title', 'Dashboard Pengguna')

@section('content')
<div class="container-fluid">
    <div class="hero">
        <h1><i class="bi bi-person-circle"></i> Dashboard Saya</h1>
        <p>Kelola pemesanan dan tiket Anda</p>
    </div>

    <!-- Statistik -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-ticket-perforated" style="font-size: 2rem; color: var(--primary);"></i>
                    <h5 class="mt-3">Tiket Saya</h5>
                    <h2 style="color: var(--primary);">{{ $tickets->total() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-calendar" style="font-size: 2rem; color: var(--primary);"></i>
                    <h5 class="mt-3">Jadwal Mendatang</h5>
                    <h2 style="color: var(--primary);">{{ $upcomingTickets }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-house" style="font-size: 2rem; color: var(--primary);"></i>
                    <h5 class="mt-3">Selamat Datang</h5>
                    <p style="color: var(--primary);">{{ auth()->user()->name }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tiket Saya -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header border-bottom border-secondary d-flex justify-content-between align-items-center">
                    <h5><i class="bi bi-ticket-perforated"></i> Tiket Saya</h5>
                    <a href="{{ route('home') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-circle"></i> Pesan Tiket Baru
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Nomor Tiket</th>
                                <th>Film</th>
                                <th>Studio</th>
                                <th>Tanggal & Jam</th>
                                <th>Kursi</th>
                                <th>Harga</th>
                                <th>Pembayaran</th>
                                <th>Status</th>
                                <th>Bukti Pembayaran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tickets as $ticket)
                                <tr>
                                    <td><strong>{{ $ticket->ticket_number }}</strong></td>
                                    <td>{{ $ticket->showtime->movie->title }}</td>
                                    <td>{{ $ticket->showtime->studio->name }}</td>
                                    <td>
                                        <small>{{ $ticket->showtime->date->format('d M Y') }}</small><br>
                                        <small class="text-muted">{{ $ticket->showtime->start_time->format('H:i') }}</small>
                                    </td>
                                    <td><strong>{{ $ticket->seat_number }}</strong></td>
                                    <td>Rp {{ number_format($ticket->total_price, 0, ',', '.') }}</td>
                                    <td>
                                        @if($ticket->payment_status === 'paid')
                                            <span class="badge badge-success">
                                                <i class="bi bi-check-circle"></i> Dibayar
                                            </span>
                                        @elseif($ticket->payment_status === 'pending')
                                            <span class="badge badge-warning">
                                                <i class="bi bi-clock"></i> Menunggu
                                            </span>
                                        @else
                                            <span class="badge badge-danger">
                                                <i class="bi bi-x-circle"></i> Dibatalkan
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($ticket->ticket_status === 'active')
                                            <span class="badge badge-info">
                                                <i class="bi bi-check2"></i> Aktif
                                            </span>
                                        @elseif($ticket->ticket_status === 'used')
                                            <span class="badge badge-success">
                                                <i class="bi bi-check-all"></i> Digunakan
                                            </span>
                                        @else
                                            <span class="badge badge-danger">
                                                <i class="bi bi-x-circle"></i> Dibatalkan
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($ticket->payment_proof)
                                            <a href="{{ asset('storage/' . $ticket->payment_proof) }}"
                                            target="_blank"
                                            class="btn btn-sm btn-success">
                                                <i class="bi bi-image"></i> Lihat payment
                                            </a>
                                        @elseif($ticket->payment_status === 'pending')
                                            <span class="text-muted">Belum diupload</span>
                                        @else
                                            <span class="text-muted">Tidak tersedia</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="btn-group" role="group">
                                            @if($ticket->ticket_status !== 'used' && $ticket->payment_status !== 'cancelled')
                                                <form action="{{ route('user.ticket.cancel', $ticket) }}" method="POST" class="d-inline" id="cancelForm{{ $ticket->id }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-sm btn-danger" title="Batalkan Tiket"
                                                            onclick="return showDeleteConfirm(document.getElementById('cancelForm{{ $ticket->id }}'), 'Apakah Anda yakin ingin membatalkan tiket {{ $ticket->ticket_number }}?')">
                                                        <i class="bi bi-x-circle"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5">
                                        <i class="bi bi-inbox" style="font-size: 3rem; color: #666;"></i>
                                        <p class="text-muted mt-3 mb-0">Belum ada tiket. <a href="{{ route('home') }}">Pesan tiket sekarang!</a></p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($tickets->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $tickets->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
