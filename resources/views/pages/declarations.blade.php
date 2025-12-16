@extends('layouts.main')

@section('title', 'DEKLARACIJE')

@section('content')
<main>
    <div class="container mb-5">
        <div class="row">
            <h1 class="text-center my-5">DEKLARACIJE</h1>
            <div class="flex">
                <span>Unesi sufix poslednje deklaracije (4 cifre) za koju je odštampana nalepnica:</span>
                <input type="number" id="declaration" maxlength="4" placeholder="0000" min="0" max="9999"
                    style="width:100px; text-align:center;">
            </div>

            <p id="status"></p>
            <p><strong>Poslednje sačuvano:</strong> <span id="last"></span></p>
        </div>
    </div>
</main>

@endsection
@push('scripts')
<script src="{{ asset('assets/js/declarations.js') }}"></script>
@endpush