<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'booknest');
define('DB_USER', 'root');
define('DB_PASS', '');

// Google Books API configuration
define('GOOGLE_BOOKS_API_KEY', 'AIzaSyCV8DMDVCupgB879fuEsXoEUXSht4FQBM4'); 
define('GOOGLE_BOOKS_API_URL', 'https://www.googleapis.com/books/v1/volumes');

// Base URL
define('BASE_URL', 'http://localhost/book-nest/public/');

// Error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
