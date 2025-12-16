@extends('layouts.main')

@section('title', 'RADNI SATI')

@section('content')
<main class="my-5">
    <div class="container mb-4">
        <h1 class="display-6 text-center">RADNI SATI</h1>
    </div>
    <div class="container mb-4 earnings-container">
        <div class="row mb-5">
            <div class="col-md-6 offset-md-3">
                <h2>Obračun plate</h2>
                <form id="salaryForm">
                    <section class="group">
                        <h3>Redovan rad</h3>
                        <label>Osnovna bruto zarada (RSD)</label>
                        <input class="btn btn-primary" id="osnovna_bruto" type="number" value="98405" required>

                        <label>Broj radnih sati u mesecu</label>
                        <input class="btn btn-primary" id="radni_sati" type="number" value="" required>

                        <label>Ostvareni radni sati</label>
                        <input class="btn btn-primary" id="ostvareni_sati" type="number" value="" step="0.5">
                    </section>
                    <section class="group">
                        <h3>Naknade zarade</h3>

                        <label><input id="stimulacija_cb" type="checkbox"> Uključi stimulaciju (10% od osnovne)</label>
                        <input class="btn btn-primary" id="stimulacija" type="number" value="0" readonly>

                        <label>Broj noćnih sati</label>
                        <input class="btn btn-primary" id="nocni_sati" type="number" step="0.5" value="0">

                        <label>Prekovremeni sati (opciono, ako želiš ručno)</label>
                        <input class="btn btn-primary" id="prekovremeni_sati" type="number" step="0.5" value="0"
                            placeholder="ako polje ostane 0, računa se automatski">

                        <label>Rad na praznike (sati)</label>
                        <input class="btn btn-primary" id="praznici_sati" type="number" step="0.5" value="0">

                        <label>Plaćeno odsustvo (sati)</label>
                        <input class="btn btn-primary" id="odsustvo_sati" type="number" step="0.5" value="0">

                        <label>Sezonski bonus</label>
                        <input class="btn btn-primary" id="sezonski_bonus" type="number" value="0">

                        <label>Minuli rad (%)</label>
                        <input class="btn btn-primary" id="minuli_rad" type="number" value="0" step="0.1">
                    </section>

                    <section class="group">
                        <h3>Naknada troškova i ostalo</h3>
                        <label>Topli obrok (fiksno)</label>
                        <input class="btn btn-primary" id="topli_obrok" type="number" value="9586">

                        <label>Regres (fiksno)</label>
                        <input class="btn btn-primary" id="regres" type="number" value="8987.16">

                        <label>Bonus bruto</label>
                        <input class="btn btn-primary" id="bonus_bruto" type="number" value="6888" step="0.01">

                        <label>Bonus ispravka (fiksno)</label>
                        <input class="btn btn-primary" id="bonus_ispravka" type="number" value="1906">
                    </section>

                    <section class="group">
                        <h3>Porezi i obustave</h3>
                        <label>Neoporezivi deo</label>
                        <input class="btn btn-primary" id="neoporezivi_deo" type="number" value="28423">

                        <label>Obustave</label>
                        <input class="btn btn-primary" id="obustave" type="number" value="0">
                    </section>

                    <div class="actions">
                        <button class="btn btn-success" type="submit">Izračunaj</button>
                        <button class="btn btn-danger" type="button" id="resetBtn">Resetuj</button>
                    </div>
                </form>

                <div id="rezultat" class="rezultat"></div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h3 class="mb-2">Broj radnih dana i časova po mesecima u 2025.</h3>
                <div class="responsive-table-wrap mb-5">
                    <div class="responsive-table">
                        <table class="col table text-center table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th class="text-center w-20"><strong>Meseci 2025.</strong></th>
                                    <th class="text-center"><strong>Broj radnih dana</strong></th>
                                    <th class="text-center"><strong>Časovi rada</strong></th>
                                </tr>
                            </thead>
                            <tbody id="workdays-body"></tbody>
                        </table>
                        <div class="text-center mt-3">
                            <button id="saveBtn" class="btn btn-success">💾 Sačuvaj izmene</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

@endsection
@push('scripts')
<script>
    const workdaysUrl = "{{ route('workingHours.index') }}"; 
    const workdaysUpdateUrl = "{{ route('workingHours.update') }}";
</script>
<script src="/assets/js/earnings.js"></script>
<script src="/assets/js/workinghours.js"></script>
@endpush