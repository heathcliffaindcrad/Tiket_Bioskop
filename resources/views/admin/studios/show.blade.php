@extends('layouts.app')

@section('title', $studio->name)

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <h2>{{ $studio->name }}</h2>

            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Tipe:</strong> {{ $studio->type }}</p>
                            <p><strong>Kapasitas:</strong> {{ $studio->capacity }} kursi</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Fasilitas:</strong> {{ $studio->facilities ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 mt-3">
                <a href="{{ route('admin.studios.edit', $studio) }}" class="btn btn-warning">
                    <i class="bi bi-pencil"></i> Edit
                </a>
                <a href="{{ route('admin.studios.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
