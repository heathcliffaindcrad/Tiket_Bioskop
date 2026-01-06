@extends('layouts.app')

@section('title', $movie->title)

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-4">
            <div style="background: #2f2f2f; border-radius: 8px; overflow: hidden; aspect-ratio: 2/3; box-shadow: 0 4px 6px rgba(0,0,0,0.3);">
                @if($movie->poster_url)
                    <img src="{{ $movie->poster_url }}" alt="{{ $movie->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: #444;">
                        <i class="bi bi-image" style="font-size: 3rem; color: #888;"></i>
                    </div>
                @endif
            </div>
        </div>
        <div class="col-md-8">
            <h2>{{ $movie->title }}</h2>
            <div class="mb-3">
                <span class="badge badge-info me-2">{{ $movie->genre }}</span>
                <span class="badge badge-secondary">{{ $movie->duration }} menit</span>
                @if($movie->status === 'now_playing')
                    <span class="badge badge-success">Sedang Tayang</span>
                @endif
            </div>

            <h5>Sinopsis</h5>
            <p>{{ $movie->description }}</p>

            <div class="row mb-4">
                <div class="col-md-6">
                    <p><strong>Sutradara:</strong> {{ $movie->director }}</p>
                    <p><strong>Pemeran:</strong> {{ $movie->cast }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Tanggal Rilis:</strong> {{ $movie->release_date->format('d M Y') }}</p>
                    <p><strong>Rating:</strong> <i class="bi bi-star-fill" style="color: var(--primary);"></i> {{ $movie->rating ?? '-' }}/10</p>
                </div>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('home') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- Jadwal Tayang -->
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="mb-4"><i class="bi bi-calendar-event"></i> Jadwal Tayang</h3>
            
            @if($showtimes->isEmpty())
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle"></i> Belum ada jadwal tayang untuk film ini
                </div>
            @else
                <div class="row">
                    @foreach($showtimes as $showtime)
                        <div class="col-md-6 mb-3">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><strong>Studio:</strong> {{ $showtime->studio->name }}</p>
                                            <p><strong>Tanggal:</strong> {{ $showtime->date->format('d M Y') }}</p>
                                            <p><strong>Jam:</strong> {{ $showtime->start_time->format('H:i') }} - {{ $showtime->end_time->format('H:i') }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>Harga:</strong> <span style="color: var(--primary); font-size: 1.3rem;">Rp {{ number_format($showtime->price, 0, ',', '.') }}</span></p>
                                            <p><strong>Kursi Tersedia:</strong> {{ $showtime->availableSeats() }} / {{ $showtime->available_seats }}</p>
                                            <a href="{{ route('user.booking.show', $showtime) }}" class="btn btn-primary btn-sm">
                                                <i class="bi bi-ticket-perforated"></i> Pesan Sekarang
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
