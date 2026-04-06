@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active text-white text-center py-5" style="height: 60vh; background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('{{ asset('img/hero1.jpg') }}') center/cover;">
                <div class="container h-100 d-flex flex-column justify-content-center align-items-center">
                    <h1 class="display-3 fw-bold mb-4">Capture Your Best Moments</h1>
                    <a href="{{ url('/services') }}" class="btn btn-warning btn-lg rounded-pill shadow text-dark fw-bold">View Packages</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="container my-5 py-5 text-center">
        <h2 class="mb-4 fw-bold text-dark">Why Choose Us?</h2>
        <div class="row g-4 mt-2">
            @foreach($features as $f)
            <div class="col-md-4">
                <div class="p-4 border rounded shadow-sm bg-white h-100 border-top border-warning border-3">
                    <h4 class="text-dark fw-bold mb-3">{{ $f['title'] }}</h4>
                    <p class="text-muted">{{ $f['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
@endsection