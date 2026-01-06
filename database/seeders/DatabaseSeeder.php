<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Movie;
use App\Models\Studio;
use App\Models\Showtime;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin Tiket',
            'email' => 'admin@cinemahub.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Create Regular Users
        User::create([
            'name' => 'user',
            'email' => 'user@cinemahub.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        // Create Studios
        Studio::create([
            'name' => 'Studio 1 (2D Regular)',
            'capacity' => 100,
            'type' => '2D',
            'facilities' => 'Sound System Dolby, Layar LED, Kursi Standar',
        ]);

        Studio::create([
            'name' => 'Studio 2 (3D Premium)',
            'capacity' => 80,
            'type' => '3D',
            'facilities' => 'Sound System Dolby Atmos, Layar 4K, Kursi Recline',
        ]);

        Studio::create([
            'name' => 'Studio 3 (IMAX)',
            'capacity' => 150,
            'type' => 'IMAX',
            'facilities' => 'Layar IMAX Raksasa, Sound System Premium, Kursi Nyaman',
        ]);

        // Create Movies
        Movie::create([
            'title' => 'Avengers: The Final Battle',
            'description' => 'Film superhero terbaru dengan efek visual yang spektakuler menampilkan pertarungan final antara pahlawan dan penjahat yang paling kuat.',
            'genre' => 'Action, Adventure, Sci-Fi',
            'duration' => 180,
            'director' => 'Steven Spielberg',
            'cast' => 'Tom Holland, Robert Downey Jr., Chris Evans',
            'release_date' => now()->addDays(10),
            'rating' => 9.2,
            'poster_url' => null,
            'status' => 'now_playing',
        ]);

        Movie::create([
            'title' => 'Cinta di Tengah Hujan',
            'description' => 'Drama romantis yang menyentuh hati tentang cinta yang tulus di tengah cobaan kehidupan yang berat.',
            'genre' => 'Romance, Drama',
            'duration' => 120,
            'director' => 'Adi Pratama',
            'cast' => 'Dian Sastro, Reza Rahadian',
            'release_date' => now()->addDays(5),
            'rating' => 8.5,
            'poster_url' => null,
            'status' => 'now_playing',
        ]);

        Movie::create([
            'title' => 'Misteri Rumah Tua',
            'description' => 'Film horror yang mendebarkan tentang sekelompok remaja yang terjebak di rumah berhantu dengan rahasia seram.',
            'genre' => 'Horror, Mystery',
            'duration' => 110,
            'director' => 'Awi Suryanto',
            'cast' => 'Vino G. Bastian, Shandy Aulia',
            'release_date' => now()->subDays(15),
            'rating' => 7.8,
            'poster_url' => null,
            'status' => 'now_playing',
        ]);

        Movie::create([
            'title' => 'The Next Big Thing',
            'description' => 'Film blockbuster yang dinanti-nanti dengan teknologi CGI terdepan dan cerita yang mengguncang dunia.',
            'genre' => 'Action, Thriller',
            'duration' => 150,
            'director' => 'Christopher Nolan',
            'cast' => 'Leonardo DiCaprio, Emma Stone',
            'release_date' => now()->addDays(30),
            'rating' => 8.5,
            'poster_url' => null,
            'status' => 'coming_soon',
        ]);

        Movie::create([
            'title' => 'Petualangan di Hutan Ajaib',
            'description' => 'Film petualangan keluarga yang menyenangkan dengan animasi yang memukau.',
            'genre' => 'Adventure, Fantasy, Family',
            'duration' => 100,
            'director' => 'Pixar Studios',
            'cast' => 'Voice Acting: Tom Hanks, Meg Ryan',
            'release_date' => now()->addDays(60),
            'rating' => 8.2,
            'poster_url' => null,
            'status' => 'coming_soon',
        ]);

        // Create Showtimes for Movie 1
        Showtime::create([
            'movie_id' => 1,
            'studio_id' => 1,
            'date' => now()->addDays(1),
            'start_time' => now()->addDays(1)->setTime(10, 0),
            'end_time' => now()->addDays(1)->setTime(12, 30),
            'price' => 50000,
            'available_seats' => 100,
        ]);

        Showtime::create([
            'movie_id' => 1,
            'studio_id' => 2,
            'date' => now()->addDays(1),
            'start_time' => now()->addDays(1)->setTime(13, 0),
            'end_time' => now()->addDays(1)->setTime(15, 30),
            'price' => 75000,
            'available_seats' => 80,
        ]);

        Showtime::create([
            'movie_id' => 1,
            'studio_id' => 3,
            'date' => now()->addDays(1),
            'start_time' => now()->addDays(1)->setTime(16, 0),
            'end_time' => now()->addDays(1)->setTime(18, 30),
            'price' => 100000,
            'available_seats' => 150,
        ]);

        // Create Showtimes for Movie 2
        Showtime::create([
            'movie_id' => 2,
            'studio_id' => 1,
            'date' => now()->addDays(2),
            'start_time' => now()->addDays(2)->setTime(14, 0),
            'end_time' => now()->addDays(2)->setTime(16, 0),
            'price' => 50000,
            'available_seats' => 100,
        ]);

        Showtime::create([
            'movie_id' => 2,
            'studio_id' => 2,
            'date' => now()->addDays(2),
            'start_time' => now()->addDays(2)->setTime(19, 0),
            'end_time' => now()->addDays(2)->setTime(21, 0),
            'price' => 75000,
            'available_seats' => 80,
        ]);

        // Create Showtimes for Movie 3
        Showtime::create([
            'movie_id' => 3,
            'studio_id' => 1,
            'date' => now(),
            'start_time' => now()->setTime(19, 30),
            'end_time' => now()->setTime(21, 30),
            'price' => 50000,
            'available_seats' => 100,
        ]);

        Showtime::create([
            'movie_id' => 3,
            'studio_id' => 3,
            'date' => now()->addDays(3),
            'start_time' => now()->addDays(3)->setTime(21, 0),
            'end_time' => now()->addDays(3)->setTime(23, 0),
            'price' => 100000,
            'available_seats' => 150,
        ]);
    }
}
