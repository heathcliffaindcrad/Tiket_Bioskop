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
                @elseif($movie->status === 'coming_soon')
                    <span class="badge badge-warning">Segera Hadir</span>
                @else
                    <span class="badge badge-danger">Berakhir</span>
                @endif
            </div>

            <h5>Sinopsis</h5>
            <p>{{ $movie->description }}</p>

            <div class="row">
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
                <a href="{{ route('admin.movies.edit', $movie) }}" class="btn btn-warning">
                    <i class="bi bi-pencil"></i> Edit
                </a>
                <a href="{{ route('admin.movies.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
