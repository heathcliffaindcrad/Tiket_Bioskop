<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Models\Showtime;
use App\Models\Studio;
use Illuminate\Http\Request;

class ShowtimeController extends Controller
{
    public function index()
    {
        $showtimes = Showtime::with(['movie', 'studio'])
            ->latest()
            ->paginate(10);
            
        return view('admin.showtimes.index', compact('showtimes'));
    }

    public function create()
    {
        $movies = Movie::where('status', '!=', 'ended')->get();
        $studios = Studio::all();
        return view('admin.showtimes.create', compact('movies', 'studios'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'movie_id' => 'required|exists:movies,id',
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'studio_id' => 'required|exists:studios,id',
            'price' => 'required|numeric|min:0',
            'available_seats' => 'required|integer|min:1',
        ]);

        $studio = Studio::find($validated['studio_id']);
        if ($validated['available_seats'] > $studio->capacity) {
            return back()->withErrors([
                'available_seats' => 'Jumlah kursi tidak boleh melebihi kapasitas studio.'
            ])->withInput();
        }

        // Cek konflik jadwal
        $conflict = Showtime::where('studio_id', $validated['studio_id'])
            ->where('date', $validated['date'])
            ->where(function($query) use ($validated) {
                $query->whereBetween('start_time', [
                    $validated['start_time'], 
                    date('H:i', strtotime($validated['start_time'] . ' + 2 hours'))
                ]);
            })
            ->exists();

        if ($conflict) {
            return back()->withErrors([
                'start_time' => 'Studio sudah digunakan pada waktu tersebut.'
            ])->withInput();
        }

        $validated['end_time'] = date('H:i', strtotime($validated['start_time'] . ' + 2 hours'));

        Showtime::create($validated);

        return redirect()->route('admin.showtimes.index')
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Showtime $showtime)
    {
        $movies = Movie::where('status', '!=', 'ended')->get();
        $studios = Studio::all();
        return view('admin.showtimes.edit', compact('showtime', 'movies', 'studios'));
    }

    public function update(Request $request, Showtime $showtime)
    {
        $validated = $request->validate([
            'movie_id' => 'required|exists:movies,id',
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'studio_id' => 'required|exists:studios,id',
            'price' => 'required|numeric|min:0',
            'available_seats' => 'required|integer|min:1',
        ]);

        $studio = Studio::find($validated['studio_id']);
        if ($validated['available_seats'] > $studio->capacity) {
            return back()->withErrors([
                'available_seats' => 'Jumlah kursi tidak boleh melebihi kapasitas studio.'
            ])->withInput();
        }

        // Cek konflik jadwal (kecuali dengan diri sendiri)
        $conflict = Showtime::where('studio_id', $validated['studio_id'])
            ->where('date', $validated['date'])
            ->where('id', '!=', $showtime->id)
            ->where(function($query) use ($validated) {
                $query->whereBetween('start_time', [
                    $validated['start_time'], 
                    date('H:i', strtotime($validated['start_time'] . ' + 2 hours'))
                ]);
            })
            ->exists();

        if ($conflict) {
            return back()->withErrors([
                'start_time' => 'Studio sudah digunakan pada waktu tersebut.'
            ])->withInput();
        }

        $validated['end_time'] = date('H:i', strtotime($validated['start_time'] . ' + 2 hours'));

        $showtime->update($validated);

        return redirect()->route('admin.showtimes.index')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Showtime $showtime)
    {
        if ($showtime->tickets()->exists()) {
            return redirect()->route('admin.showtimes.index')
                ->with('error', 'Tidak dapat menghapus jadwal yang sudah memiliki tiket.');
        }

        $showtime->delete();

        return redirect()->route('admin.showtimes.index')
            ->with('success', 'Jadwal berhasil dihapus.');
    }
}