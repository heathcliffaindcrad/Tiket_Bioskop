@extends('layouts.app')

@section('title', 'Kelola Tiket')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2><i class="bi bi-ticket-perforated"></i> Kelola Tiket</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('admin.tickets.report') }}" class="btn btn-info">
                <i class="bi bi-file-earmark-bar-chart"></i> Laporan
            </a>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Nomor Tiket</th>
                        <th>Pengguna</th>
                        <th>Film</th>
                        <th>Kursi</th>
                        <th>Harga</th>
                        <th>Pembayaran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $ticket)
                        <tr>
                            <td><strong>{{ $ticket->ticket_number }}</strong></td>
                            <td>{{ $ticket->user->name }}</td>
                            <td>{{ $ticket->showtime->movie->title }}</td>
                            <td>{{ $ticket->seat_number }}</td>
                            <td>Rp {{ number_format($ticket->total_price, 0, ',', '.') }}</td>
                            <td>
                                @if($ticket->payment_status === 'paid')
                                    <span class="badge badge-success">Dibayar</span>
                                @elseif($ticket->payment_status === 'pending')
                                    <span class="badge badge-warning">Menunggu</span>
                                @else
                                    <span class="badge badge-danger">Dibatalkan</span>
                                @endif
                            </td>
                            <td>
                                @if($ticket->ticket_status === 'active')
                                    <span class="badge badge-info">Aktif</span>
                                @elseif($ticket->ticket_status === 'used')
                                    <span class="badge badge-success">Digunakan</span>
                                @else
                                    <span class="badge badge-danger">Dibatalkan</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.tickets.show', $ticket) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <form action="{{ route('admin.tickets.destroy', $ticket) }}" method="POST" class="d-inline" id="deleteForm{{ $ticket->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger" 
                                            onclick="return showDeleteConfirm(document.getElementById('deleteForm{{ $ticket->id }}'), 'Apakah Anda yakin ingin menghapus tiket {{ $ticket->ticket_number }}?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">Belum ada tiket</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-center">
        {{ $tickets->links() }}
    </div>
</div>
@endsection
