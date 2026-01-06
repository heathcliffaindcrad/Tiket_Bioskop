@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="container">
    <h2 class="mb-4"><i class="bi bi-credit-card"></i> Checkout</h2>

    @if($pendingTickets->isEmpty())
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle"></i> Belum ada tiket yang menunggu pembayaran.
        </div>
        <a href="{{ route('home') }}" class="btn btn-primary">
            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
        </a>
    @else
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header border-bottom border-secondary">
                        <h5>Detail Pemesanan</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Nomor Tiket</th>
                                        <th>Film</th>
                                        <th>Kursi</th>
                                        <th>Harga</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pendingTickets as $ticket)
                                        <tr>
                                            <td><strong>{{ $ticket->ticket_number }}</strong></td>
                                            <td>{{ $ticket->showtime->movie->title }}</td>
                                            <td>{{ $ticket->seat_number }}</td>
                                            <td>Rp {{ number_format($ticket->total_price, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            <div class="card">
                <div class="card-header border-bottom border-secondary">
                    <h5>Metode Pembayaran</h5>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('user.confirm-payment') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <p class="text-white">
                                <i class="bi bi-info-circle"></i>
                                Silakan lakukan pembayaran ke salah satu metode berikut,
                                kemudian upload bukti pembayaran. Status akan tetap
                                <strong>Pending</strong> sampai diverifikasi Admin.
                            </p>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method"
                                    id="bank_transfer" value="bank_transfer" checked>
                                <label class="form-check-label text-white" for="bank_transfer">
                                    <strong>Transfer Bank</strong> (BCA / Mandiri / BNI)
                                </label>

                                <div class="mt-2 ms-4 text-info">
                                    Kirim ke:
                                    <br><strong>5738275648374658</strong>
                                    <br>a.n <strong>CINEMA</strong>
                                </div>
                            </div>
                        </div>

                        <hr class="text-white">

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method"
                                    id="e_wallet" value="e_wallet">
                                <label class="form-check-label text-white" for="e_wallet">
                                    <strong>E-Wallet</strong> (OVO / Dana / Gopay)
                                </label>

                                <div class="mt-2 ms-4 text-info">
                                    Kirim ke:
                                    <br><strong>082124576384</strong>
                                    <br>a.n <strong>CINEMA</strong>
                                </div>
                            </div>
                        </div>

                        <hr class="text-white">

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method"
                                    id="credit_card" value="credit_card">
                                <label class="form-check-label text-white" for="credit_card">
                                    <strong>Kartu Kredit</strong> (Visa / Mastercard)
                                </label>

                                <div class="mt-2 ms-4 text-info">
                                    Nomor Virtual:
                                    <br><strong>6372839875646537</strong>
                                    <br>a.n <strong>CINEMA</strong>
                                </div>
                            </div>
                        </div>

                        <!-- UPLOAD BUKTI -->
                        <div class="mb-3 mt-3">
                            <label class="form-label text-white">
                                Upload Bukti Pembayaran
                            </label>

                            <input type="file" name="payment_proof"
                                class="form-control"
                                accept="image/*,application/pdf"
                                required>

                            <small class="text-warning">
                                Upload File: JPG / PNG / PDF — maks 2MB
                            </small>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="bi bi-check-circle"></i> Konfirmasi Pembayaran
                        </button>
                    </form>
                </div>
            </div>
            </div>

            <div class="col-md-4">
                <div class="card sticky-top" style="top: 20px;">
                    <div class="card-header border-bottom border-secondary">
                        <h5>Ringkasan Pembayaran</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Jumlah Tiket:</strong> {{ $pendingTickets->count() }}</p>
                        <hr>
                        <h5 style="color: var(--primary);">
                            <strong>Total Pembayaran:</strong><br>
                            Rp {{ number_format($totalPrice, 0, ',', '.') }}
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
