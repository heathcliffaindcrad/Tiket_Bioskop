@extends('layouts.app')

@section('title', 'Pesan Tiket - ' . $showtime->movie->title)

@section('content')
<div class="container">
    <h2 class="mb-4"><i class="bi bi-ticket-perforated"></i> Pilih Kursi</h2>

    <div class="row">
        <div class="col-md-8">
            <!-- Informasi Film -->
            <div class="card mb-4">
                <div class="card-header border-bottom border-secondary">
                    <h5>{{ $showtime->movie->title }}</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Studio:</strong> {{ $showtime->studio->name }} ({{ $showtime->studio->type }})</p>
                            <p><strong>Tanggal:</strong> {{ $showtime->date->format('d M Y') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Jam:</strong> {{ $showtime->start_time->format('H:i') }} - {{ $showtime->end_time->format('H:i') }}</p>
                            <p><strong>Harga per Kursi:</strong> Rp {{ number_format($showtime->price, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pemilihan Kursi -->
            <div class="card mb-4">
                <div class="card-header border-bottom border-secondary">
                    <h5>Pilih Kursi Anda</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div style="display: inline-block; border: 2px solid var(--primary); padding: 10px; border-radius: 50%; width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <span style="font-size: 0.8rem;">LAYAR</span>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('user.booking.store', $showtime) }}" id="bookingForm">
                        @csrf

                        <div class="seat-grid mb-4" style="display: grid; grid-template-columns: repeat(10, 1fr); gap: 10px; max-width: 600px; margin: 0 auto;">
                            @for($i = 1; $i <= $showtime->available_seats; $i++)
                                @php
                                    $isBooked = in_array($i, $bookedSeats);
                                @endphp
                                <div>
                                    <input 
                                        type="checkbox" 
                                        name="seats[]" 
                                        value="{{ $i }}" 
                                        id="seat{{ $i }}"
                                        {{ $isBooked ? 'disabled' : '' }}
                                        class="d-none"
                                        onchange="updateLabel(this)"
                                    >
                                    <label for="seat{{ $i }}" 
                                           style="
                                               display: block; 
                                               padding: 8px; 
                                               text-align: center; 
                                               border: 1px solid {{ $isBooked ? '#666' : '#888' }}; 
                                               border-radius: 4px;
                                               cursor: {{ $isBooked ? 'not-allowed' : 'pointer' }};
                                               background-color: {{ $isBooked ? '#444' : '#2f2f2f' }};
                                               color: {{ $isBooked ? '#666' : '#fff' }};
                                               font-size: 0.8rem;
                                               transition: all 0.3s;
                                               opacity: {{ $isBooked ? '0.5' : '1' }};
                                           "
                                    >
                                        {{ $i }}
                                    </label>
                                </div>
                            @endfor
                        </div>

                        <div class="text-center mb-4">
                            <p><strong>Legenda:</strong></p>
                            <span style="display: inline-block; margin: 0 10px;">
                                <span style="display: inline-block; width: 20px; height: 20px; background-color: #2f2f2f; border: 1px solid #888; margin-right: 5px; vertical-align: middle;"></span>
                                Tersedia
                            </span>
                            <span style="display: inline-block; margin: 0 10px;">
                                <span style="display: inline-block; width: 20px; height: 20px; background-color: var(--primary); border: 1px solid var(--primary); margin-right: 5px; vertical-align: middle;"></span>
                                Dipilih
                            </span>
                            <span style="display: inline-block; margin: 0 10px;">
                                <span style="display: inline-block; width: 20px; height: 20px; background-color: #444; border: 1px solid #666; margin-right: 5px; vertical-align: middle;"></span>
                                Terjual
                            </span>
                        </div>

                        <div class="alert alert-info d-none" id="selectedAlert">
                            Kursi yang dipilih: <strong id="selectedSeats"></strong><br>
                            Total harga: <strong id="totalPrice">Rp 0</strong>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-primary btn-lg" id="submitBtn" disabled>
                                <i class="bi bi-check-circle"></i> Lanjutkan ke Pembayaran
                            </button>
                            <a href="{{ route('home') }}" class="btn btn-secondary btn-lg">
                                <i class="bi bi-x-circle"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card sticky-top" style="top: 20px;">
                <div class="card-header border-bottom border-secondary">
                    <h5>Ringkasan Pemesanan</h5>
                </div>
                <div class="card-body">
                    <p><strong>Film:</strong> {{ $showtime->movie->title }}</p>
                    <p><strong>Studio:</strong> {{ $showtime->studio->name }}</p>
                    <p><strong>Tanggal:</strong> {{ $showtime->date->format('d M Y') }}</p>
                    <p><strong>Jam:</strong> {{ $showtime->start_time->format('H:i') }}</p>
                    <hr>
                    <p><strong>Harga Satuan:</strong> Rp {{ number_format($showtime->price, 0, ',', '.') }}</p>
                    <p><strong>Jumlah Kursi:</strong> <span id="jumlahKursi">0</span></p>
                    <hr>
                    <h5 style="color: var(--primary);">
                        <strong>Total:</strong> 
                        <span id="totalPriceDisplay">Rp 0</span>
                    </h5>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const pricePerSeat = {{ $showtime->price }};

function updateLabel(input) {
    const label = document.querySelector(`label[for="${input.id}"]`);
    if (!label) return;
    
    if (input.checked) {
        label.style.backgroundColor = 'var(--primary)';
        label.style.borderColor = 'var(--primary)';
        label.style.color = '#fff';
    } else {
        label.style.backgroundColor = '#2f2f2f';
        label.style.borderColor = '#888';
        label.style.color = '#fff';
    }
    updateSummary();
}

function updateSummary() {
    const checkboxes = document.querySelectorAll('input[name="seats[]"]:checked');
    const selectedSeats = Array.from(checkboxes).map(cb => cb.value);
    const totalPrice = selectedSeats.length * pricePerSeat;
    
    const jumlahKursi = document.getElementById('jumlahKursi');
    const totalPriceDisplay = document.getElementById('totalPriceDisplay');
    const selectedAlert = document.getElementById('selectedAlert');
    const submitBtn = document.getElementById('submitBtn');
    const selectedSeatsSpan = document.getElementById('selectedSeats');
    const totalPriceAlert = document.getElementById('totalPrice');
    
    jumlahKursi.textContent = selectedSeats.length;
    
    if (selectedSeats.length > 0) {
        totalPriceDisplay.textContent = new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR'
        }).format(totalPrice);
        selectedAlert.classList.remove('d-none');
        selectedSeatsSpan.textContent = selectedSeats.join(', ');
        totalPriceAlert.textContent = new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR'
        }).format(totalPrice);
        submitBtn.disabled = false;
    } else {
        totalPriceDisplay.textContent = 'Rp 0';
        selectedAlert.classList.add('d-none');
        submitBtn.disabled = true;
    }
}

// Initialize
updateSummary();
</script>

<style>
#bookingForm input[type="checkbox"]:checked + label {
    background-color: var(--primary) !important;
    border-color: var(--primary) !important;
    color: #fff !important;
}
</style>
@endsection
