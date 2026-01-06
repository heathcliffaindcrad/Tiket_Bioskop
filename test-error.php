<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    require 'bootstrap/app.php';
    echo "Bootstrap loaded successfully<br>";
    
    require 'vendor/autoload.php';
    echo "Autoload loaded successfully<br>";
    
    $app = app();
    echo "App instantiated successfully<br>";
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "<br>";
    echo "File: " . $e->getFile() . "<br>";
    echo "Line: " . $e->getLine() . "<br>";
}
?>
