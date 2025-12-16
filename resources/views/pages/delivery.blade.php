@extends('layouts.main')

@section('title', 'IZDAVANJE')

@section('content')
<main class="my-5">
    <div class="container mb-5">
        <div class="row">
            <h1 class="display-6 text-center">IZDAVANJE</h1>
        </div>
    </div>
    <div class="container mb-5">
        <div class="row mb-5">
            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title text-center">NAJAVE</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">111</li>
                        <li class="list-group-item">222</li>
                        <li class="list-group-item">333</li>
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
                        <li class="list-group-item">111</li>
                        <li class="list-group-item">222</li>
                        <li class="list-group-item">333</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection