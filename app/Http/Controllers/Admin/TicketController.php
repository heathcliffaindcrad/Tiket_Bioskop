<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with(['user', 'showtime.movie', 'showtime.studio'])
            ->latest()
            ->paginate(15);
        
        return view('admin.tickets.index', compact('tickets'));
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(['user', 'showtime.movie', 'showtime.studio']);
        return view('admin.tickets.show', compact('ticket'));
    }

    public function updatePaymentStatus(Request $request, Ticket $ticket)
    {
        $request->validate([
            'payment_status' => 'required|in:pending,paid,cancelled',
        ]);

        $ticket->payment_status = $request->payment_status;
        $ticket->save();

        return back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }


    public function updateTicketStatus(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'ticket_status' => 'required|in:active,used,cancelled',
        ]);

        $ticket->update($validated);

        return redirect()->back()->with('success', 'Status tiket diperbarui.');
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();

        return redirect()->route('admin.tickets.index')
            ->with('success', 'Tiket berhasil dihapus.');
    }

    public function report()
    {
        $totalTickets = Ticket::count();
        $paidTickets = Ticket::where('payment_status', 'paid')->count();
        $totalRevenue = Ticket::where('payment_status', 'paid')
            ->sum('total_price');
        $usedTickets = Ticket::where('ticket_status', 'used')->count();

        return view('admin.tickets.report', compact(
            'totalTickets',
            'paidTickets',
            'totalRevenue',
            'usedTickets'
        ));
    }
}
