@extends('layouts.main')

@section('title', 'OSTALO')

@section('content')
<main class="my-5">
    <div class="container mb-5">
        <div class="row">
            <h1 class="display-6 text-center">OSTALO</h1>
        </div>
    </div>

    <div class="container mb-5">
        <div class="row">
            <div class="bd-example-snippet bd-code-snippet">
                <div class="bd-example m-0 border-0">
                    <div class="card-body" id="generalNotes">
                        <h5 class="card-title text-center">Lokacije na aerodromu</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">modularna zgrada - gde smo potpisivali ugovor</li>
                        <li class="list-group-item">c prolaz - gde su ucionice</li>
                        <li class="list-group-item">d rampa - pored modularne zgrade</li>
                        <li class="list-group-item">d prolaz - robni magacin restriktivna zona</li>
                        <li class="list-group-item">e - preko puta magacina</li>
                        <li class="list-group-item">b - pored e</li>
                        <li class="list-group-item">a - pored d</li>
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
                        <h5 class="card-title text-center">Aerodrom Nikola Tesla - kompanije koje posluju na aerodromu
                        </h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">air serbia</li>
                        <li class="list-group-item">vinci - francuska - aerodrom</li>
                        <li class="list-group-item">sky partners - francuska - zemaljsko opsluzivanje</li>
                        <li class="list-group-item">menzies - britanska - cekin i prtljag</li>
                        <li class="list-group-item">goldair handling - grcka - opsluzivanje putnika i tereta</li>
                        <li class="list-group-item">air pink - domaca</li>
                        <li class="list-group-item">jat tehnika</li>
                        <li class="list-group-item">aerodrom parking</li>
                        <li class="list-group-item">air serbia catering - ketering</li>
                        <li class="list-group-item">dnata catering - ketering</li>
                        <li class="list-group-item">navigator - skladistenje i zemaljsko opsluzivanje</li>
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
                        <h5 class="card-title text-center">Oznake za rahladne pozicije</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">crt - 1525</li>
                        <li class="list-group-item">col - frižider 2-8</li>
                        <li class="list-group-item">ice - frižider minus</li>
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
                        <h5 class="card-title text-center">VAŽNI TELEFONI</h5>
                    </div>
                    <ul id="phones-list" class="list-group list-group-flush text-center"></ul>
					<ul class="list-group list-group-flush text-center">
    @foreach($phones as $p)
        <li class="list-group-item">
            <strong>{{ $p->label }}</strong> - {{ $p->value }}
        </li>
    @endforeach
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
                        <h5 class="card-title text-center">VAŽNI EMAILOVI</h5>
                    </div>
                    <ul id="emails-list" class="list-group list-group-flush text-center"></ul>
					<ul class="list-group list-group-flush text-center">
    @foreach($emails as $e)
        <li class="list-group-item">
            <strong>{{ $e->label }}</strong> - {{ $e->value }}
        </li>
    @endforeach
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
                        <h5 class="card-title text-center">SHC kodovi</h5>
                    </div>
                    <ul id="shc-list" class="list-group list-group-flush"></ul>
					<ul class="list-group list-group-flush">
    @foreach($shc as $code)
        <li class="list-group-item">
            <strong>{{ $code->label }}</strong> - {{ $code->value }}
        </li>
    @endforeach
</ul>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection