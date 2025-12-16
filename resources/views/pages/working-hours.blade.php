@extends('layouts.main')

@section('title', 'RADNI SATI')

@section('content')
<main class="my-5">
    <div class="container mb-4">
        <h1 class="display-6 text-center">RADNI SATI</h1>
    </div>
    <div class="container mb-4"></div>
        <div class="row mb-5">
            <h3 class="mb-2">Ovaj mesec</h3>
            <iframe src="https://app.clockify.me/shared/68d6968572d8a82565aba46e" width="100%" height="450"
                style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        <div class="row mb-5">
            <h3 class="mb-2">Predhodni mesec</h3>
            <iframe src="https://app.clockify.me/shared/68bafc3496236270276b9084" width="100%" height="450"
                style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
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
<script src="{{ asset('assets/js/workinghours.js') }}"></script>
@endpush