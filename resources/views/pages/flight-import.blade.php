@extends('layouts.main')

@section('title', 'NAJAVE LETOVA - UVOZ')

@section('content')

<main class="flight-announcements-page">
    <div class="container">
        <div class="row">
            <div class="col-12 mb-5">
                <h1 class="mt-5 mb-5 text-center">NAJAVE LETOVA - UVOZ</h1>

                <h2 class="mb-3">Letovi: {{ $today }}</h2>

                <form id="importForm">
                    <input class="btn btn-primary" type="hidden" id="flightId">

                    <label>Flight Number:</label>
                    <select class="btn btn-primary" id="flight_number" required>
                        <option value="">--Izaberi let--</option>

                        @foreach ($flightsData as $fn => $d)
                            <option value="{{ $fn }}"
                                data-arrival="{{ $d['arrival_time'] }}"
                                data-origin="{{ $d['origin'] }}">
                                {{ $fn }} ({{ $d['origin'] }})
                            </option>
                        @endforeach
                    </select>
                    <br><br>

                    <label>Arrival Time:</label>
                    <input class="btn btn-primary" type="time" id="arrival_time" readonly>

                    <label>Origin:</label>
                    <input class="btn btn-primary" type="text" id="origin" readonly>
                    <br><br>

                    <h3>ULD Type</h3>

                    <label>
                        <input class="btn btn-primary" type="checkbox" checked value="Bulk" id="uld_bulk">
                        Bulk
                    </label>

                    <label>
                        <input class="btn btn-primary" type="checkbox" value="PMC" id="uld_pmc">
                        PMC (Qty)
                    </label>
                    <input class="btn btn-primary" type="number" id="pmc_qty" value="1" style="width:80px;">

                    <label>
                        <input class="btn btn-primary" type="checkbox" value="AKA" id="uld_aka">
                        AKA (Qty)
                    </label>
                    <input class="btn btn-primary" type="number" id="aka_qty" value="1" style="width:80px;">
                    <br><br>

                    <label>Total AWB:</label>
                    <input class="btn btn-primary" type="number" id="total_awb" required>

                    <label>Total PCs:</label>
                    <input class="btn btn-primary" type="number" id="total_pcs" required>

                    <label>Total Weight (kg):</label>
                    <input class="btn btn-primary" type="number" step="0.01" id="total_weight" required>
                    <br><br>

                    <label>Notes:</label><br>
                    <textarea class="btn btn-primary text-left" id="notes"></textarea>
                    <br><br>

                    <button class="btn btn-primary" type="submit">💾 Snimi najavu</button>
                </form>
            </div>

            <div class="col-12 mb-5">
                <h2 class="mt-5 mb-3">Najave:</h2>
                <div id="import-announcements" class="announcements mb-5"></div>

                <button id="clearAll" class="danger w-100">🗑️ Obriši sve letove</button>
            </div>
        </div>
    </div>
</main>
@endsection
@push('scripts')
<script>
    window.pageSettings = { mode: 'import' };
    window.apiRoutes = {
        flightImports: '/api/flight-imports',
        deleteImport: '/api/flight-imports',
        completeImport: '/api/flight-imports',
        clearImports: '/api/flight-imports/clear'
    };
</script>
<script src="{{ asset('assets/js/announcements.js') }}"></script>
@endpush