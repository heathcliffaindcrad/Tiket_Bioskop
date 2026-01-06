@extends('layouts.app')

@section('title', 'Kelola Film')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2><i class="bi bi-film"></i> Kelola Film</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('admin.movies.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Film
            </a>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Genre</th>
                        <th>Durasi</th>
                        <th>Tanggal Rilis</th>
                        <th>Rating</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movies as $movie)
                        <tr>
                            <td><strong>{{ $movie->title }}</strong></td>
                            <td>{{ $movie->genre }}</td>
                            <td>{{ $movie->duration }} menit</td>
                            <td>{{ $movie->release_date->format('d M Y') }}</td>
                            <td>
                                <i class="bi bi-star-fill" style="color: var(--primary);"></i>
                                {{ $movie->rating ?? '-' }}
                            </td>
                            <td>
                                @if($movie->status === 'now_playing')
                                    <span class="badge badge-success">Sedang Tayang</span>
                                @elseif($movie->status === 'coming_soon')
                                    <span class="badge badge-warning">Segera Hadir</span>
                                @else
                                    <span class="badge badge-danger">Berakhir</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.movies.show', $movie) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.movies.edit', $movie) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.movies.destroy', $movie) }}" method="POST" class="d-inline" id="deleteForm{{ $movie->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger" 
                                            onclick="return showDeleteConfirm(document.getElementById('deleteForm{{ $movie->id }}'), 'Apakah Anda yakin ingin menghapus film {{ $movie->title }}?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">Belum ada film</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-center">
        {{ $movies->links() }}
    </div>
</div>
@endsection
