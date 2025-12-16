@extends('layouts.main')

@section('title', 'GATEPASS')

@section('content')
<main class="my-5">
    <div class="container mb-5">
        <div class="row">
            <h1 class="display-6 text-center">GATEPASS</h1>
        </div>
    </div>
    <div class="container mb-5">
        <div class="row">
            <div class="bd-example-snippet bd-code-snippet">
                <div class="bd-example m-0 border-0">
                    <div class="card-body" id="generalNotes">
                        <h5 class="card-title text-center">OPŠTE NAPOMENE</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">objedinjuje ju postu i robu + strance postu i robu sa supervizora
                            koji hendluju let.</li>
                        <li class="list-group-item">vodi se evidencija kriz dop o letovima i tipu posiljku</li>
                        <li class="list-group-item">osoba na gate pasu pokazuje robu vozacu, daje mu papire, potpisuje
                            gate pass, jablja disponentima stanje.</li>
                        <li class="list-group-item">disponenti: menzis, sky partner, goldeair</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection