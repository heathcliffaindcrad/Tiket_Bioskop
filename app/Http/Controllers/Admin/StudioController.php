<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Studio;
use Illuminate\Http\Request;

class StudioController extends Controller
{
    public function index()
    {
        $studios = Studio::latest()->paginate(10);
        return view('admin.studios.index', compact('studios'));
    }

    public function create()
    {
        return view('admin.studios.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:studios',
            'capacity' => 'required|integer|min:1',
            'type' => 'required|string|max:255',
            'facilities' => 'nullable|string',
        ]);

        Studio::create($validated);

        return redirect()->route('admin.studios.index')
            ->with('success', 'Studio berhasil ditambahkan!');
    }

    public function show(Studio $studio)
    {
        return view('admin.studios.show', compact('studio'));
    }

    public function edit(Studio $studio)
    {
        return view('admin.studios.edit', compact('studio'));
    }

    public function update(Request $request, Studio $studio)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:studios,name,' . $studio->id,
            'capacity' => 'required|integer|min:1',
            'type' => 'required|string|max:255',
            'facilities' => 'nullable|string',
        ]);

        $studio->update($validated);

        return redirect()->route('admin.studios.index')
            ->with('success', 'Studio berhasil diperbarui!');
    }

    public function destroy(Studio $studio)
    {
        // Check if studio has active showtimes
        $activeShowtimes = $studio->showtimes()
            ->where('date', '>=', now()->toDateString())
            ->count();

        if ($activeShowtimes > 0) {
            return redirect()->route('admin.studios.index')
                ->with('error', 'Studio ' . $studio->name . ' tidak dapat dihapus karena masih memiliki ' . $activeShowtimes . ' jadwal aktif. Hapus jadwal terlebih dahulu sebelum menghapus studio.');
        }

        $studio->delete();

        return redirect()->route('admin.studios.index')
            ->with('success', 'Studio berhasil dihapus!');
    }
}
