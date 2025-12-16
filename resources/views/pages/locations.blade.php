@extends('layouts.main')

@section('title', 'OSTALO')

@section('content')
@if(auth()->user()->can('locations.delete'))
    <p>Mogu da brišem</p>
@endif
<main class="container mt-5">
    <h1 class="text-center mb-5">POZICIJE U MAGACINU</h1>

    <div class="row mb-4">
        <div class="col-md-3">
            <label class="fw-bold">Filter po statusu:</label>
            <select id="filterStatus" class="form-select">
                <option value="sve">Sve</option>
                <option value="slobodne">Samo slobodne</option>
                <option value="zauzete">Samo zauzete</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="fw-bold">Filter po visini:</label>
            <select id="filterVisina" class="form-select">
                <option value="sve">Sve</option>
                <option value="niske">Niske</option>
                <option value="visoke">Visoke</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="fw-bold">Filter po tipu:</label>
            <select id="filterTip" class="form-select">
                <option value="sve">Sve</option>
                <option value="uvozna">Uvozne</option>
                <option value="izvozna">Izvozne</option>
            </select>
        </div>
        <div class="col-md-3 align-self-end">
            <button id="btnReset" class="btn btn-secondary">Resetuj filtere</button>
        </div>
    </div>

    <div class="mb-3 text-center">
        <button id="btnAdd" class="btn btn-primary btn-sm">Dodaj poziciju</button>
    </div>

    <div id="statistika" class="mb-4 fw-bold text-center"></div>
    <div class="mb-4 fw-bold text-center">
        <p id="lastModified" class="text-muted"></p>
    </div>

    <h4>Uvozne pozicije</h4>
    <div id="uvozne" class="mb-5"></div>
    <h4>Izvozne pozicije</h4>
    <div id="izvozne"></div>
</main>

@include('components.locationModal')

@endsection
@push('scripts')
<script>
    window.APP = {
        page: {
            name: 'locations',
            isAdminView: {{ request()->is('admin/*') ? 'true' : 'false' }},
        },
        api: {
            locations: "{{ url('/api/locations') }}"
        }
    };
</script>
<script src="{{ asset('assets/js/locations.js') }}"></script>
@endpush
