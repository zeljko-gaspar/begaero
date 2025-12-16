@extends('layouts.main')

@section('title', 'Plate')

@section('content')
<main>
    <div class="container mt-5">
        <div class="row g-2 mb-3">
            <div class="col-12 text-center mb-5">
                <h1>PLATE</h1>
            </div>
            <div class="col-md-6 offset-md-3">
                @php
                    $currentYear = date('Y');
                    $currentMonth = date('m');
                @endphp
                <select id="monthSelect" class="form-select mb-2 btn btn-primary">
                    @for ($m = 1; $m <= 12; $m++)
                        @php $val = str_pad($m,2,'0',STR_PAD_LEFT); @endphp
                        <option value="{{ $val }}" {{ $currentMonth == $val ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                        </option>
                    @endfor
                </select>
                <select id="yearSelect" class="form-select btn btn-primary">
                    @for ($y = 2024; $y <= 2027; $y++)
                        <option value="{{ $y }}" {{ $currentYear == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
        </div>

        <div class="row mb-2">
            <div class="col-md-6 offset-md-3">
                <div id="salaryContainer"></div>
            </div>
        </div>
        <div class="row mb-5">
            <div class="col-md-6 offset-md-3">
                <div class="fw-bold">Ukupno tekuće godine: </div>
                <div class="mb-2" id="yearTotal">0.00 RSD</div>

                <div class="fw-bold">Ukupno svih godina: </div>
                <div class="mb-3" id="allTotal">0.00 RSD</div>
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
    window.salaryRoutes = {
        fetch: "{{ url('api/salary') }}",
        store: "{{ url('api/salary') }}",
        delete: "{{ url('api/salary') }}/"
    };
</script>
<script src="{{ asset('assets/js/salary.js') }}"></script>
@endpush