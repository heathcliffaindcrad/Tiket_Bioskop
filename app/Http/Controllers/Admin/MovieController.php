<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MovieController extends Controller
{
    public function index()
    {
        $movies = Movie::latest()->paginate(10);
        return view('admin.movies.index', compact('movies'));
    }

    public function create()
    {
        return view('admin.movies.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'genre' => 'required|string|max:100',
            'duration' => 'required|integer|min:1',
            'director' => 'required|string|max:100',
            'cast' => 'required|string',
            'release_date' => 'required|date',
            'rating' => 'nullable|numeric|min:0|max:10',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:now_playing,coming_soon,ended',
        ]);

        if ($request->hasFile('poster')) {
            $path = $request->file('poster')->store('posters', 'public');
            $validated['poster_url'] = Storage::url($path);
        }

        Movie::create($validated);

        return redirect()->route('admin.movies.index')
            ->with('success', 'Film berhasil ditambahkan.');
    }

    public function show(Movie $movie)
    {
        return view('admin.movies.show', compact('movie'));
    }

    public function edit(Movie $movie)
    {
        return view('admin.movies.edit', compact('movie'));
    }

    public function update(Request $request, Movie $movie)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'genre' => 'required|string|max:100',
            'duration' => 'required|integer|min:1',
            'director' => 'required|string|max:100',
            'cast' => 'required|string',
            'release_date' => 'required|date',
            'rating' => 'nullable|numeric|min:0|max:10',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:now_playing,coming_soon,ended',
        ]);

        if ($request->hasFile('poster')) {
            if ($movie->poster_url) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $movie->poster_url));
            }
            $path = $request->file('poster')->store('posters', 'public');
            $validated['poster_url'] = Storage::url($path);
        }

        $movie->update($validated);

        return redirect()->route('admin.movies.index')
            ->with('success', 'Film berhasil diperbarui.');
    }

    public function destroy(Movie $movie)
    {
        // Check if movie has active showtimes
        $activeShowtimes = $movie->showtimes()
            ->where('date', '>=', now()->toDateString())
            ->count();

        if ($activeShowtimes > 0) {
            return redirect()->route('admin.movies.index')
                ->with('error', 'Film ' . $movie->title . ' tidak dapat dihapus karena masih memiliki ' . $activeShowtimes . ' jadwal aktif. Hapus jadwal terlebih dahulu sebelum menghapus film.');
        }

        if ($movie->poster_url) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $movie->poster_url));
        }
        
        $movie->delete();

        return redirect()->route('admin.movies.index')
            ->with('success', 'Film berhasil dihapus.');
    }
}