@extends('layouts.app')

@section('title', 'Laporan Tiket')

@section('content')
<div class="container">
    <h2 class="mb-4"><i class="bi bi-file-earmark-bar-chart"></i> Laporan Tiket</h2>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-ticket-perforated" style="font-size: 2rem; color: var(--primary);"></i>
                    <h5 class="mt-3">Total Tiket</h5>
                    <h2 style="color: var(--primary);">{{ $totalTickets }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-check-circle" style="font-size: 2rem; color: var(--primary);"></i>
                    <h5 class="mt-3">Tiket Terjual</h5>
                    <h2 style="color: var(--primary);">{{ $paidTickets }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-cash-coin" style="font-size: 2rem; color: var(--primary);"></i>
                    <h5 class="mt-3">Total Pendapatan</h5>
                    <h2 style="color: var(--primary);">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-check-all" style="font-size: 2rem; color: var(--primary);"></i>
                    <h5 class="mt-3">Tiket Digunakan</h5>
                    <h2 style="color: var(--primary);">{{ $usedTickets }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header border-bottom border-secondary">
            <h5>Ringkasan Laporan</h5>
        </div>
        <div class="card-body">
            <ul class="list-unstyled">
                <li class="mb-2">Total tiket yang telah dibuat: <strong>{{ $totalTickets }}</strong></li>
                <li class="mb-2">Total tiket yang sudah dibayar: <strong>{{ $paidTickets }}</strong></li>
                <li class="mb-2">Total tiket yang telah digunakan: <strong>{{ $usedTickets }}</strong></li>
                <li class="mb-2">Persentase penggunaan: <strong>{{ $totalTickets > 0 ? round(($usedTickets / $totalTickets) * 100, 2) : 0 }}%</strong></li>
                <li><strong style="color: var(--primary);">Total Pendapatan: Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong></li>
            </ul>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('admin.tickets.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>
@endsection
