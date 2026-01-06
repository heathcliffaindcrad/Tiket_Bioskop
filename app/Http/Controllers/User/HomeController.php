<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Models\Showtime;

class HomeController extends Controller
{
    public function index()
    {
        $nowPlayingMovies = Movie::where('status', 'now_playing')
            ->latest()
            ->paginate(6);

        $comingSoonMovies = Movie::where('status', 'coming_soon')
            ->latest()
            ->paginate(6);

        return view('user.home', compact('nowPlayingMovies', 'comingSoonMovies'));
    }

    public function showMovie(Movie $movie)
    {
        $movie->load('showtimes.studio');
        $showtimes = $movie->showtimes()
            ->where('date', '>=', now())
            ->with('studio')
            ->get();

        return view('user.movie.show', compact('movie', 'showtimes'));
    }

    public function dashboard()
    {
        $user = auth()->user();
        $tickets = $user->tickets()
            ->with(['showtime.movie', 'showtime.studio'])
            ->latest()
            ->paginate(10);

        $upcomingTickets = $user->tickets()
            ->whereHas('showtime', function($query) {
                $query->where('date', '>=', now());
            })
            ->with(['showtime.movie', 'showtime.studio'])
            ->count();

        return view('user.dashboard', compact('tickets', 'upcomingTickets'));
    }
}
