@extends('layouts.app')

@section('title', 'Detail Tiket')

@section('content')
@php
    use Illuminate\Support\Str;
@endphp

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h2 class="mb-4"><i class="bi bi-ticket-perforated"></i> Detail Tiket</h2>

            <div class="card mb-4">
                <div class="card-header border-bottom border-secondary">
                    <h5>Informasi Tiket</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Nomor Tiket:</strong> {{ $ticket->ticket_number }}</p>
                            <p><strong>Pengguna:</strong> {{ $ticket->user->name }} ({{ $ticket->user->email }})</p>
                            <p><strong>Film:</strong> {{ $ticket->showtime->movie->title }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Studio:</strong> {{ $ticket->showtime->studio->name }}</p>
                            <p><strong>Kursi:</strong> {{ $ticket->seat_number }}</p>
                            <p><strong>Harga:</strong> Rp {{ number_format($ticket->total_price, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- BUKTI PEMBAYARAN --}}
            <div class="card mb-4">
                <div class="card-header border-bottom border-secondary">
                    <h5>Bukti Pembayaran</h5>
                </div>

                <div class="card-body">

                    @if ($ticket->payment_proof)

                        @php
                            $proofUrl = asset('storage/' . $ticket->payment_proof);
                            $isPdf = Str::endsWith($ticket->payment_proof, '.pdf');
                        @endphp

                        @if($isPdf)
                            <p class="text-muted mb-2">
                                File PDF — klik tombol di bawah untuk membuka
                            </p>

                            <a href="{{ $proofUrl }}"
                            target="_blank"
                            class="btn btn-sm btn-primary">
                                <i class="bi bi-file-earmark-pdf"></i>
                                Lihat Bukti Pembayaran (PDF)
                            </a>

                        @else
                            <div class="text-center">
                                <img src="{{ $proofUrl }}"
                                    class="img-fluid rounded border"
                                    style="max-height: 320px">
                            </div>
                        @endif

                    @else

                        <p class="text-muted m-0">
                            Belum ada bukti pembayaran yang diupload pengguna.
                        </p>

                    @endif

                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header border-bottom border-secondary">
                    <h5>Status</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Status Pembayaran:</strong>
                            <form action="{{ route('admin.tickets.updatePayment', $ticket) }}" method="POST" class="mt-2">
                                @csrf
                                @method('PUT')
                                <div class="input-group">
                                    <select name="payment_status" class="form-select">
                                        <option value="pending" {{ $ticket->payment_status === 'pending' ? 'selected' : '' }}>Menunggu</option>
                                        <option value="paid" {{ $ticket->payment_status === 'paid' ? 'selected' : '' }}>Dibayar</option>
                                        <option value="cancelled" {{ $ticket->payment_status === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                                    </select>
                                    <button class="btn btn-primary" type="submit">Update</button>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-6">
                            <strong>Status Tiket:</strong>
                            <form action="{{ route('admin.tickets.updateStatus', $ticket) }}" method="POST" class="mt-2">
                                @csrf
                                @method('PUT')
                                <div class="input-group">
                                    <select name="ticket_status" class="form-select">
                                        <option value="active" {{ $ticket->ticket_status === 'active' ? 'selected' : '' }}>Aktif</option>
                                        <option value="used" {{ $ticket->ticket_status === 'used' ? 'selected' : '' }}>Digunakan</option>
                                        <option value="cancelled" {{ $ticket->ticket_status === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                                    </select>
                                    <button class="btn btn-primary" type="submit">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.tickets.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
