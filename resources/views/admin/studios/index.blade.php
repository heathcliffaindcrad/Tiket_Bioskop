@extends('layouts.app')

@section('title', 'Kelola Studio')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2><i class="bi bi-building"></i> Kelola Studio</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('admin.studios.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Studio
            </a>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Nama Studio</th>
                        <th>Tipe</th>
                        <th>Kapasitas</th>
                        <th>Fasilitas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($studios as $studio)
                        <tr>
                            <td><strong>{{ $studio->name }}</strong></td>
                            <td>{{ $studio->type }}</td>
                            <td>{{ $studio->capacity }} kursi</td>
                            <td>{{ $studio->facilities ?? '-' }}</td>
                            <td>
                                <a href="{{ route('admin.studios.show', $studio) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.studios.edit', $studio) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.studios.destroy', $studio) }}" method="POST" class="d-inline" id="deleteForm{{ $studio->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger" 
                                            onclick="return showDeleteConfirm(document.getElementById('deleteForm{{ $studio->id }}'), 'Apakah Anda yakin ingin menghapus studio {{ $studio->name }}?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">Belum ada studio</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-center">
        {{ $studios->links() }}
    </div>
</div>
@endsection
