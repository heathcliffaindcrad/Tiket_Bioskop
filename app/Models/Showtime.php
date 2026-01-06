<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Showtime extends Model
{
    use HasFactory;

    protected $fillable = [
        'movie_id',
        'date',
        'start_time',
        'end_time',
        'studio_id',
        'price',
        'available_seats',
    ];

    protected $casts = [
        'date' => 'date',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }

    public function studio()
    {
        return $this->belongsTo(Studio::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function availableSeats()
    {
        $bookedSeats = $this->tickets()->where('ticket_status', '!=', 'cancelled')->count();
        return $this->available_seats - $bookedSeats;
    }
}