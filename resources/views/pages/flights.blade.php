@extends('layouts.main')

@section('title', 'RED LETENJA')

@section('content')
<main>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="my-5 text-center">RED LETENJA</h1>

                <div class="controls mb-3">
                    <label><input type="checkbox" id="chkDolazak" checked> Dolasci</label>
                    <label><input type="checkbox" id="chkOdlazak" checked> Odlasci</label>
                    <input type="date" id="datumFilter" class="form-control d-inline-block w-auto">
                    <input type="text" id="letFilter" placeholder="Broj leta (JU, W6...)" class="form-control d-inline-block w-auto">
                    <input type="text" id="statusFilter" placeholder="Status (LAN, DEP...)" class="form-control d-inline-block w-auto">
                    <button class="btn btn-primary" id="resetBtn">Resetuj</button>
                    <button class="btn btn-primary" id="refreshBtn">Osveži</button>
                </div>

                <div class="status mb-2" id="lastUpdate">Učitavam podatke...</div>

                <div class="responsive-table-wrap">
                    <table class="table table-striped flight-table" id="tabela">
                        <thead>
                            <tr>
                                <th data-sort="tip">Tip</th>
                                <th data-sort="broj_leta">Broj leta</th>
                                <th data-sort="destinacija">Destinacija</th>
                                <th data-sort="st">Planirano</th>
                                <th>Očekivano</th>
                                <th data-sort="remark">Status</th>
                                <th>Datum</th>
                                <th>Gate/Bay</th>
                                <th>Terminal</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

@endsection
@push('scripts')
<script src="{{ asset('assets/js/flights.js') }}"></script>
@endpush