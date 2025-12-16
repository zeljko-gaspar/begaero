@extends('layouts.main')

@section('title', 'Evidencija ULD-a')

@section('content')

<style>
    th, td { border:1px solid #ccc; padding:8px; text-align:center; }
    button { padding:5px 10px; margin:2px; cursor:pointer; }
    .zaduzen { color:green; font-weight:bold; }
    .razduzen { color:red; font-weight:bold; }
    .edit-row select, .edit-row input { width:90%; padding:2px; }
</style>

<main>
    <div class="container">
        <h1 class="my-5 text-center">Evidencija ULD opreme</h1>

        <form id="uldForm">
            <label>Avio kompanija:
                <select class="btn btn-primary" name="company" required>
                    <option value="">--Izaberi--</option>
                    <option>Air Serbia</option>
                    <option>Lufthansa</option>
                    <option>Turkish Airlines</option>
                    <option>Hainan Airlines</option>
                    <option>DHL</option>
                </select>
            </label>

            <label>Tip ULD-a:
                <select class="btn btn-primary" name="uldType" required>
                    <option value="">--Izaberi--</option>
                    <option>PMC</option>
                    <option>PKC</option>
                    <option>PAG</option>
                    <option>PGE</option>
                    <option>AKE</option>
                    <option>AKH</option>
                    <option>BULK</option>
                </select>
            </label>

            <label>Oznaka ULD-a:
                <input class="btn btn-primary" type="text" name="uldCode" required>
            </label>

            <button class="btn btn-primary">Dodaj</button>
        </form>

        <label class="mt-3">Filter po kompaniji:
            <select class="btn btn-primary" id="filterCompany">
                <option value="">Sve</option>
                <option>Air Serbia</option>
                <option>Lufthansa</option>
                <option>Turkish Airlines</option>
                <option>Hainan Airlines</option>
                <option>DHL</option>
            </select>
        </label>

        <table id="uldTable" class="mt-3 w-100">
            <thead>
                <tr>
                    <th>Kompanija</th>
                    <th>Tip</th>
                    <th>Oznaka</th>
                    <th>Status</th>
                    <th>Akcije</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>

        <button class="btn btn-danger mt-4" id="deleteRazduzeniBtn">Obriši sve razdužene za izabranu kompaniju</button>
    </div>
</main>
@endsection 

@push('scripts')
<script>
window.uldApi = {
    list: "{{ url('api/uld') }}",
    store: "{{ url('api/uld') }}",
    toggle: "{{ url('api/uld') }}/",
    update: "{{ url('api/uld') }}/",
    delete: "{{ url('api/uld') }}/",
    deleteRazduzeni: "{{ url('api/uld/company') }}/",
};
</script>
<script src="{{ asset('assets/js/uld.js') }}"></script>
@endpush