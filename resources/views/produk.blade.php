@extends('layouts.app')

@section('title', 'Produk')

@section('content')
<div class="mt-4">
    <h2>Produk Ikan Asin</h2>
    <div class="row mt-3">
        <div class="col-md-4 mb-3">
            <div class="card">
                <img src="{{ asset('images/produk1.jpg') }}" class="card-img-top" alt="Ikan Asin Pedas">
                <div class="card-body">
                    <h5 class="card-title">Ikan Asin Pedas</h5>
                    <p class="card-text">Ikan asin dengan rasa pedas khas POLBENG.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card">
                <img src="{{ asset('images/produk2.jpg') }}" class="card-img-top" alt="Ikan Asin Original">
                <div class="card-body">
                    <h5 class="card-title">Ikan Asin Original</h5>
                    <p class="card-text">Rasa asin alami tanpa tambahan bumbu pedas.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card">
                <img src="{{ asset('images/produk3.jpg') }}" class="card-img-top" alt="Ikan Asin Manis">
                <div class="card-body">
                    <h5 class="card-title">Ikan Asin Manis</h5>
                    <p class="card-text">Kombinasi asin dan manis yang unik dan lezat.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
