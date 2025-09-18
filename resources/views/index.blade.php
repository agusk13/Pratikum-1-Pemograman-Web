
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<script src="{{ asset('js/script.js') }}"></script>

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}
<!-- resources/views/index.blade.php -->
@extends('layouts.app')

@section('title', 'Home - Ikan Asin POLBENG')

@section('content')
<div class="text-center">
    <img src="{{ asset('images/logo.png') }}" class="img-fluid mb-3" style="max-width:200px;">
    <h1>Selamat Datang di Ikan Asin POLBENG</h1>
    <p>Website resmi penjualan ikan asin produk lokal Politeknik POLBENG</p>
</div>
@endsection

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
