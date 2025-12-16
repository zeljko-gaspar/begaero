@extends('layouts.main')

@section('content')
<main class="my-5">
    <div class="container">
        <div class="row">
            <div class="col">
                <h1 class="mb-5 text-center">BELEŠKE</h1>

                <form id="noteForm" class="mb-5">
                    <input type="hidden" id="noteId">

                    <div class="form-group">
                        <label>Naslov:</label>
                        <input class="btn btn-primary text-left" type="text" id="subject" placeholder="Naslov"
                            required><br><br>
                    </div>

                    <div class="form-check radio-group">
                        <label><input type="radio" name="category" value="Ostalo" checked required> Ostalo</label>
                        <label><input type="radio" name="category" value="Export stranci"> Export stranci</label>
                        <label><input type="radio" name="category" value="Export AirSerbia"> Export AirSerbia</label>
                        <label><input type="radio" name="category" value="Uvoz"> Uvoz</label>
                        <label><input type="radio" name="category" value="Blagajna uvoz"> Blagajna import</label>
                        <label><input type="radio" name="category" value="Blagajna izvoz"> Blagajna export</label>
                        <label><input type="radio" name="category" value="Gatepass"> Gatepass</label>
                        <label><input type="radio" name="category" value="Izdavanje"> Izdavanje</label>
                        <label><input type="radio" name="category" value="Pošta"> Pošta</label>
                        <label><input type="radio" name="category" value="Tracing"> Tracing</label>
                    </div>

                    <div class="mb-3 form-check">
                        <label><input type="checkbox" id="important"> Important</label><br><br>
                    </div>

                    <div class="form-group">
                        <label>Beleška:</label><br>
                        <textarea class="btn btn-primary text-left" id="note" placeholder="Beleška"
                            required></textarea><br><br>
                    </div>

                    <div class="form-group">
                        <button class="btn btn-primary" type="submit">Sačuvaj</button>
                    </div>
                </form>

                <div id="notes"></div>
            </div>
        </div>
    </div>
</main>
@endsection
@push('scripts')
<script src="{{ asset('assets/js/notes.js') }}"></script>
@endpush