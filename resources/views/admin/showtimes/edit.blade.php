@extends('layouts.app')

@section('title', 'Edit Jadwal')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h2 class="mb-4"><i class="bi bi-calendar-event"></i> Edit Jadwal</h2>

            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.showtimes.update', $showtime) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="movie_id" class="form-label">Film</label>
                            <select class="form-select @error('movie_id') is-invalid @enderror" 
                                    id="movie_id" name="movie_id" required>
                                @foreach($movies as $movie)
                                    <option value="{{ $movie->id }}" {{ old('movie_id', $showtime->movie_id) == $movie->id ? 'selected' : '' }}>
                                        {{ $movie->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('movie_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="studio_id" class="form-label">Studio</label>
                            <select class="form-select @error('studio_id') is-invalid @enderror" 
                                    id="studio_id" name="studio_id" required>
                                @foreach($studios as $studio)
                                    <option value="{{ $studio->id }}" {{ old('studio_id', $showtime->studio_id) == $studio->id ? 'selected' : '' }}>
                                        {{ $studio->name }} ({{ $studio->capacity }} kursi)
                                    </option>
                                @endforeach
                            </select>
                            @error('studio_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="date" class="form-label">Tanggal</label>
                            <input type="date" class="form-control @error('date') is-invalid @enderror" 
                                   id="date" name="date" value="{{ old('date', $showtime->date->format('Y-m-d')) }}" required>
                            @error('date')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="start_time" class="form-label">Jam Mulai</label>
                            <input type="time" class="form-control @error('start_time') is-invalid @enderror" 
                                   id="start_time" name="start_time" value="{{ old('start_time', $showtime->start_time->format('H:i')) }}" required>
                            @error('start_time')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label">Harga (Rp)</label>
                            <input type="number" class="form-control @error('price') is-invalid @enderror" 
                                   id="price" name="price" value="{{ old('price', $showtime->price) }}" min="0" required>
                            @error('price')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="available_seats" class="form-label">Jumlah Kursi</label>
                            <input type="number" class="form-control @error('available_seats') is-invalid @enderror" 
                                   id="available_seats" name="available_seats" value="{{ old('available_seats', $showtime->available_seats) }}" min="1" required>
                            @error('available_seats')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Simpan
                            </button>
                            <a href="{{ route('admin.showtimes.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
