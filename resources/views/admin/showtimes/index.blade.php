@extends('layouts.app')

@section('title', 'Kelola Jadwal')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2><i class="bi bi-calendar-event"></i> Kelola Jadwal</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('admin.showtimes.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Jadwal
            </a>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Film</th>
                        <th>Studio</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Harga</th>
                        <th>Kursi Tersedia</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($showtimes as $showtime)
                        <tr>
                            <td><strong>{{ $showtime->movie->title }}</strong></td>
                            <td>{{ $showtime->studio->name }}</td>
                            <td>{{ $showtime->date->format('d M Y') }}</td>
                            <td>{{ $showtime->start_time->format('H:i') }} - {{ $showtime->end_time->format('H:i') }}</td>
                            <td>Rp {{ number_format($showtime->price, 0, ',', '.') }}</td>
                            <td>{{ $showtime->availableSeats() }} / {{ $showtime->available_seats }}</td>
                            <td>
                                <a href="{{ route('admin.showtimes.edit', $showtime) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.showtimes.destroy', $showtime) }}" method="POST" class="d-inline" id="deleteForm{{ $showtime->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger" 
                                            onclick="return showDeleteConfirm(document.getElementById('deleteForm{{ $showtime->id }}'), 'Apakah Anda yakin ingin menghapus jadwal ini?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">Belum ada jadwal</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-center">
        {{ $showtimes->links() }}
    </div>
</div>
@endsection
