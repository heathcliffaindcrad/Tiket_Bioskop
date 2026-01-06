<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel')->handle(
    $request = Illuminate\Http\Request::capture()
);

$movie = \App\Models\Movie::find(6);
echo "Movie: " . $movie->title . "\n";
echo "Poster URL: " . $movie->poster_url . "\n";
echo "Full path: " . asset($movie->poster_url) . "\n";
?>
