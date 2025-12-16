@extends('layouts.main')

@section('title', 'POŠTA')

@section('content')
<main class="my-5">
    <div class="container mb-5">
        <div class="row">
            <h1 class="display-6 text-center">POŠTA</h1>
        </div>
    </div>
    <div class="container mb-5">
        <div class="row mb-5">
            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title text-center">POSTUPAK KOD POŠTE</h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text text-center">ODLAZNA POSTA</p>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-prima se na PIRu i nosi h postu</li>
                        <li class="list-group-item">-u posti se sortira i donosi kod nas</li>
                        <li class="list-group-item">-kod nas se skenira i provlaci kriz rengen</li>
                        <li class="list-group-item">-pakuje se na bulk ili kolica kod nas za odredjeni let</li>
                        <li class="list-group-item">-vozaci odvoze postu na let sa covekom iz gatepassa koji im pokazuje
                            robu</li>
                    </ul>
                    <div class="card-body">
                        <p class="card-text text-center">DOLAZNA POSTA - BG</p>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-iz aviona ground hendler dovozi na platformu postu</li>
                        <li class="list-group-item">-mi je skeniramo i provlacimo kroz rengen</li>
                        <li class="list-group-item">-odvozi se na postu</li>
                    </ul>
                    <div class="card-body">
                        <p class="card-text text-center">DOLAZNA POSTA - TRANZIT</p>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-iz aviona ground hendler dovozi na platformu postu</li>
                        <li class="list-group-item">-mi je skeniramo i provlacimo kroz rengen</li>
                        <li class="list-group-item">-odvozi se na postu tamo sortira po destinacijama</li>
                        <li class="list-group-item">-postari dovoze postu po destinacijama, skeniramo robu, provlacimo
                            kroz rengen i pakujemo na let</li>
                        <li class="list-group-item">-dolazi vozac i uz pomoc gatepassa odvozi robu na let</li>
                    </ul>
                </div>
            </div>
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
                        <li class="list-group-item">neparni brojevi leta su dolazni posta, a neparni brojevi leta
                            odlazna posta.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
