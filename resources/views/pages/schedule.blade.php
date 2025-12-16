@extends('layouts.main')

@section('title', 'RASPORED')

@section('content')
<main class="my-5">
    <div class="container mb-4">
        <h1 class="display-6 text-center">RASPORED SMENA</h1>
    </div>

    <div class="container mb-4">
        <div class="row justify-content-center g-3">
            <div class="col-auto">
                <label class="form-label">Godina</label>
                <select id="yearSelect" class="form-select">
                    @for ($y = date('Y') - 1; $y <= date('Y') + 1; $y++)
                        <option value="{{ $y }}" @if($y == date('Y')) selected @endif>{{ $y }}</option>
                    @endfor
                </select>
            </div>

            <div class="col-auto">
                <label class="form-label">Mesec</label>
                <select id="monthSelect" class="form-select">
                    @for ($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" @if($m == date('m')) selected @endif>
                            {{ str_pad($m, 2, '0', STR_PAD_LEFT) }}
                        </option>
                    @endfor
                </select>
            </div>

            <div class="col-auto d-flex align-items-end">
                <button class="btn btn-primary" id="loadBtn">Osveži</button>
            </div>
        </div>
    </div>

    <div class="container">
        <div id="scheduleContainer"></div>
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
    const loadUrl = "{{ route('schedule.load') }}";
    const updateUrl = "{{ route('schedule.update') }}";
    const workdaysUrl = "{{ route('workingHours.index') }}";
    const workdaysUpdateUrl = "{{ route('workingHours.update') }}";
</script>
<script src="/assets/js/schedules.js"></script>
<script src="/assets/js/workinghours.js"></script>
@endpush