@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="container-fluid">
    <!-- Hero Section -->
    <div class="hero">
        <h1><i class="bi bi-play-circle"></i> Pesan Tiket Bioskop Anda Sekarang</h1>
        <p>Nikmati pengalaman menonton film terbaik dengan sistem pemesanan yang mudah dan terpercaya</p>
    </div>

    <!-- Sedang Tayang -->
    <div class="container mb-5">
        <h3 class="mb-4"><i class="bi bi-star"></i> Film Sedang Tayang</h3>
        <div class="row">
            @forelse($nowPlayingMovies as $movie)
                <div class="col-md-4 mb-4">
                    <div class="card movie-card">
                        @if($movie->poster_url)
                            <img src="{{ $movie->poster_url }}" alt="{{ $movie->title }}">
                        @else
                            <div style="width: 100%; height: 300px; background-color: #444; display: flex; align-items: center; justify-content: center;">
                                <span class="text-muted">Tidak ada poster</span>
                            </div>
                        @endif
                        <div class="movie-info">
                            <h5 class="movie-title">{{ $movie->title }}</h5>
                            <div class="movie-meta mb-2">
                                <span class="badge badge-secondary">{{ $movie->genre }}</span>
                            </div>
                            <p class="movie-meta mb-3">{{ Str::limit($movie->description, 80) }}</p>
                            <a href="{{ route('user.movie.show', $movie) }}" class="btn btn-primary w-100">
                                <i class="bi bi-ticket-perforated"></i> Pesan Tiket
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center text-muted">Belum ada film yang sedang tayang</p>
                </div>
            @endforelse
        </div>
        @if($nowPlayingMovies->hasPages())
            <div class="d-flex justify-content-center">
                {{ $nowPlayingMovies->links() }}
            </div>
        @endif
    </div>

    <!-- Segera Hadir -->
    <div class="container">
        <h3 class="mb-4"><i class="bi bi-calendar-plus"></i> Film Segera Hadir</h3>
        <div class="row">
            @forelse($comingSoonMovies as $movie)
                <div class="col-md-4 mb-4">
                    <div class="card movie-card" style="opacity: 0.7;">
                        @if($movie->poster_url)
                            <img src="{{ $movie->poster_url }}" alt="{{ $movie->title }}">
                        @else
                            <div style="width: 100%; height: 300px; background-color: #444; display: flex; align-items: center; justify-content: center;">
                                <span class="text-muted">Tidak ada poster</span>
                            </div>
                        @endif
                        <div class="movie-info">
                            <h5 class="movie-title">{{ $movie->title }}</h5>
                            <div class="movie-meta mb-2">
                                <span class="badge badge-warning">Segera Hadir</span>
                            </div>
                            <p class="movie-meta mb-3">{{ $movie->release_date->format('d M Y') }}</p>
                            <button class="btn btn-secondary w-100" disabled>
                                <i class="bi bi-calendar"></i> Jadwal Belum Ada
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center text-muted">Belum ada film yang akan datang</p>
                </div>
            @endforelse
        </div>
        @if($comingSoonMovies->hasPages())
            <div class="d-flex justify-content-center">
                {{ $comingSoonMovies->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
