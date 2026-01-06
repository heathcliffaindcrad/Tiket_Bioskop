<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Models\Studio;
use App\Models\Showtime;
use App\Models\Ticket;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMovies = Movie::count();
        $totalStudios = Studio::count();
        $totalShowtimes = Showtime::count();
        $totalTickets = Ticket::count();
        $totalUsers = User::where('role', 'user')->count();
        $totalAdmins = User::where('role', 'admin')->count();
        
        $paidTickets = Ticket::where('payment_status', 'paid')->count();
        $totalRevenue = Ticket::where('payment_status', 'paid')->sum('total_price');
        
        $recentTickets = Ticket::with(['user', 'showtime.movie'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalMovies',
            'totalStudios',
            'totalShowtimes',
            'totalTickets',
            'totalUsers',
            'totalAdmins',
            'paidTickets',
            'totalRevenue',
            'recentTickets'
        ));
    }
}
