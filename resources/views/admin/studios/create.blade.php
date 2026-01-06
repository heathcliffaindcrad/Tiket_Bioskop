@extends('layouts.app')

@section('title', 'Tambah Studio')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h2 class="mb-4"><i class="bi bi-building"></i> Tambah Studio Baru</h2>

            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.studios.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Studio</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="capacity" class="form-label">Kapasitas Kursi</label>
                            <input type="number" class="form-control @error('capacity') is-invalid @enderror" 
                                   id="capacity" name="capacity" value="{{ old('capacity') }}" min="1" required>
                            @error('capacity')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="type" class="form-label">Tipe Studio</label>
                            <input type="text" class="form-control @error('type') is-invalid @enderror" 
                                   id="type" name="type" placeholder="Contoh: 2D, 3D, IMAX" value="{{ old('type') }}" required>
                            @error('type')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="facilities" class="form-label">Fasilitas</label>
                            <textarea class="form-control @error('facilities') is-invalid @enderror" 
                                      id="facilities" name="facilities" rows="3" placeholder="Contoh: Sound System Dolby, Layar Lebar, Kursi Reclining">{{ old('facilities') }}</textarea>
                            @error('facilities')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Simpan
                            </button>
                            <a href="{{ route('admin.studios.index') }}" class="btn btn-secondary">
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
