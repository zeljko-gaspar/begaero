@extends('layouts.main')

@section('title', 'STATISTIKA')

@section('content')


@section('content')

<main>
    <div class="container mb-5 mt-5">
        <div class="row">
            <h1 class="text-center mb-5">
                📈 STATISTIKA
                <small class="text-muted">{{ now()->format('d.m.Y. H:i') }}</small>
            </h1>

            @if($stats->isEmpty())
                <p class="text-center text-muted">Još uvek nema podataka.</p>
            @else
                <table id="statsTable" class="table table-bordered text-center shadow">
                    <thead>
                        <tr>
                            <th>Kategorija</th>
                            <th>Događaj</th>
                            <th>Broj korišćenja</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stats as $category => $events)
                            @foreach($events as $event => $count)
                                <tr>
                                    <td class="fw-bold text-primary">{{ $category }}</td>
                                    <td>{{ $event }}</td>
                                    <td>{{ $count }}</td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    <div class="container mb-5">
        <div class="row">
            <h3>KO-FI STATISTIKA</h3>
            <table class="table table-bordered w-50">
                <tr>
                    <th>Alat / Dugme</th>
                    <th>Broj klikova/donacija</th>
                </tr>
                <tr>
                    <td>Ko-fi donacija</td>
                    <td>{{ $kofi->total_clicks }}</td>
                </tr>
            </table>
        </div>
    </div>
</main>

@endsection
@push('scripts')
<script src="{{ asset('assets/js/stats.js') }}"></script>
@endpush