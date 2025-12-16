<?php
$today = date("d.m.Y");
?>

@extends('layouts.main')

@section('title', 'NAJAVE LETOVA - IZVOZ')

@section('content')

<main class="flight-announcements-page">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="mt-5 mb-5 text-center">NAJAVE LETOVA - IZVOZ</h1>
                <h2 class="mb-3">Letovi: {{ $today }}</h2>
                <form id="flightForm">
                    <input type="hidden" id="flightId">
                    <div class="form-group">
                        <label>Broj leta:</label>
                        <select class="btn btn-primary" id="flight_number" required>
                            <option value="">--Izaberi let--</option>
                            @foreach ($flightsData as $fn => $data)
                                <option value="{{ $fn }}"
                                    data-time="{{ $data['time'] }}"
                                    data-prefix="{{ $data['prefix'] }}"
                                    data-destination="{{ $data['destination'] }}">
                                    {{ $fn }}
                                </option>
                            @endforeach
                        </select><br><br>
                    </div>
                    <div class="form-group">
                        <label>Vreme:</label>
                        <input class="btn btn-primary" type="time" id="time" readonly>
                        <label>Destinacija:</label>
                        <input class="btn btn-primary" type="text" id="destination" readonly><br><br>
                    </div>
                    <div class="form-check radio-group">
                        <label><input class="form-check-label" type="radio" name="shipment_type" value="bulk" required>
                            Bulk</label>
                        <label><input class="form-check-label" type="radio" name="shipment_type" value="uld">
                            ULD</label>
                    </div><br>
                    <div class="checkbox-group form-check">
                        <label><input class="form-check-label" type="checkbox" id="category_goods" value="Roba">
                            Roba</label>
                        <label><input class="form-check-label" type="checkbox" id="category_mail" value="Pošta">
                            Pošta</label>
                    </div><br>
                    <h3>AWB detlji</h3>
                    <div class="d-flex flex-wrap align-items-center">
                        <input class="btn btn-primary me-3" type="hidden" id="awbId">
                        <div class="form-group">
                            <label>Prefix:</label>
                            <input class="btn btn-primary me-3" type="text" id="awb_prefix" readonly>
                        </div>
                        <div class="form-group">
                            <label>Suffix:</label>
                            <input class="btn btn-primary me-3" type="text" id="awb_suffix" maxlength="4"
                                placeholder="Poslednja 4 broja">
                        </div>
                        <div class="form-group">
                            <label>Količina:</label>
                            <input class="btn btn-primary me-3" type="number" id="awb_quantity" placeholder="Količina">
                        </div>
                        <div class="form-group">
                            <label>Težina (kg):</label>
                            <input class="btn btn-primary me-3" type="number" step="0.01" id="awb_weight"
                                placeholder="Težina">
                        </div>
                        <div class="form-group">
                            <button class="btn btn-primary" type="button" id="addAwbBtn">Snimi</button>
                        </div>
                    </div>
                    <div id="awbList"></div><br>

                    <label>Napomene:</label><br>
                    <textarea class="btn btn-primary text-left" id="notes"></textarea><br><br>
                    <button class="btn btn-primary" type="submit">💾 Snimi najavu</button>
                </form>
            </div>
            <div class="col-12 mb-5">
                <h2 class="mt-5 mb-3">Najave:</h2>
                <div id="export-announcements" class="announcements"></div>

                <br><br>
                <button class="danger w-100" id="clearAllBtn">🗑️ Obriši sve letove</button>
            </div>
        </div>
    </div>
</main>
@endsection
@push('scripts')
<script>
    window.pageSettings = { mode: 'export' };
    window.apiRoutes = {
        flightAnnouncements: '/api/flight-export',
        deleteExport: '/api/flight-export',
        completeExport: '/api/flight-export',
        clearAll: '/api/flight-export/clear'
    };
</script>
<script src="{{ asset('assets/js/announcements.js') }}"></script>
@endpush