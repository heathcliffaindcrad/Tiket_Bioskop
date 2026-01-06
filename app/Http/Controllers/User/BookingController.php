<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Showtime;
use App\Models\Ticket;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function show(Showtime $showtime)
    {
        $showtime->load(['movie', 'studio']);
        
        // Get booked seats
        $bookedSeats = $showtime->tickets()
            ->where('ticket_status', '!=', 'cancelled')
            ->pluck('seat_number')
            ->toArray();

        $availableSeats = $showtime->availableSeats();

        return view('user.booking.show', compact('showtime', 'bookedSeats', 'availableSeats'));
    }

    public function store(Request $request, Showtime $showtime)
    {
        $validated = $request->validate([
            'seats' => 'required|array|min:1',
            'seats.*' => 'required|integer|min:1',
        ]);

        $seats = $validated['seats'];
        $user = auth()->user();

        // Check if all seats are available
        $bookedSeats = $showtime->tickets()
            ->where('ticket_status', '!=', 'cancelled')
            ->pluck('seat_number')
            ->toArray();

        foreach ($seats as $seat) {
            if (in_array($seat, $bookedSeats)) {
                return back()->with('error', 'Kursi ' . $seat . ' sudah dipesan.');
            }
            if ($seat > $showtime->available_seats || $seat < 1) {
                return back()->with('error', 'Nomor kursi tidak valid.');
            }
        }

        // Create tickets
        $totalPrice = count($seats) * $showtime->price;
        
        foreach ($seats as $seat) {
            Ticket::create([
                'user_id' => $user->id,
                'showtime_id' => $showtime->id,
                'seat_number' => $seat,
                'total_price' => $showtime->price,
                'payment_status' => 'pending',
                'ticket_status' => 'active',
                'payment_proof' =>  null,
            ]);
        }

        return redirect()->route('user.tickets.checkout')
            ->with('success', count($seats) . ' tiket berhasil dipesan. Silakan lakukan pembayaran.');
    }

    public function checkout()
    {
        $user = auth()->user();
        $pendingTickets = $user->tickets()
            ->where('payment_status', 'pending')
            ->with(['showtime.movie', 'showtime.studio'])
            ->latest()
            ->get();

        $totalPrice = $pendingTickets->sum('total_price');

        return view('user.booking.checkout', compact('pendingTickets', 'totalPrice'));
    }

    public function confirmPayment(Request $request)
    {
        $request->validate([
            'payment_proof' => 'required|file|mimes:jpg,jpeg,png,pdf',
        ]);

        $user = auth()->user();

        // Simpan file ke storage
        $path = $request->file('payment_proof')->store('payment_proofs', 'public');

        $user->tickets()
            ->where('payment_status', 'pending')
            ->whereNull('payment_proof')
            ->update([
                'payment_proof'  => $path,
                'payment_status' => 'pending',
            ]);


        return redirect()->route('user.dashboard')
            ->with('success', 'Bukti pembayaran berhasil diupload. Menunggu verifikasi admin.');
    }


    public function cancel(Ticket $ticket)
    {
        if ($ticket->user_id !== auth()->id()) {
            return redirect()->back()->with('error', 'Unauthorized');
        }

        $ticket->update([
            'ticket_status' => 'cancelled',
            'payment_status' => 'cancelled',
        ]);

        return redirect()->back()->with('success', 'Tiket berhasil dibatalkan.');
    }
}
