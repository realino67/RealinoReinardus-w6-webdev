@extends('layouts.app')

@section('title', 'Our Services')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="display-5 fw-bold text-dark">Our Packages</h1>
    </div>
    <div class="row g-4 justify-content-center">
        @foreach($packages as $p)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm {{ isset($p['popular']) ? 'border-warning border-2' : '' }}">
                <div class="card-header {{ $p['class'] }} text-center py-3 position-relative">
                    @if(isset($p['popular']))
                        <span class="position-absolute top-0 start-50 translate-middle badge rounded-pill bg-dark text-warning px-3 py-2">Most Popular</span>
                    @endif
                    <h4 class="my-0 fw-bold">{{ $p['name'] }}</h4>
                </div>
                <div class="card-body bg-white text-center d-flex flex-column">
                    <h1 class="card-title pricing-card-title h3">{{ $p['price'] }}<small class="text-muted fw-light">/{{ $p['duration'] }}</small></h1>
                    <ul class="list-unstyled mt-3 mb-4 text-start">
                        @foreach($p['features'] as $feature)
                            <li class="py-2 border-bottom text-muted">✔️ {{ $feature }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="w-100 btn btn-lg {{ isset($p['popular']) ? 'btn-warning' : 'btn-outline-dark' }} mt-auto">Choose {{ $p['name'] }}</button>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection