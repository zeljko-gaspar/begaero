

@extends('layouts.main')

@section('title', 'PREUZIMANJA')

@section('content')

<main class="my-5">
    <div class="container mb-5">
        <div class="row">
            <h1 class="display-6 text-center">PREUZIMANJA</h1>
        </div>
    </div>

    <div class="container my-5">
        <div class="row row-cols-1 row-cols-lg-4 g-4">
            @foreach($items as $item)
                <div class="col">
                    <a target="_blank" href="{{ $item->link === '#' ? '#' : asset($item->link) }}" class="card text-decoration-none">
                        <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="180">
                            <defs>
                                <linearGradient id="bg-gradient" x1="1" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#481780" />
                                    <stop offset="100%" stop-color="#00a0fe" />
                                </linearGradient>
                            </defs> 
                            <rect width="100%" height="100%" fill="url(#bg-gradient)" />
                            <text x="50%" y="50%" text-anchor="middle" dominant-baseline="middle" font-size="12" fill="#dee2e6">
                                {{ $item->name }}
                            </text>
                        </svg>
                        <div class="card-body text-center">
                            <span class="btn btn-primary">PREUZMI</span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</main>
@endsection
