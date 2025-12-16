@extends('layouts.main')

@section('title', 'PARAMETRI')

@section('content')

<main class="my-5">
    <div class="container mb-5">
        <div class="row">
            <h1 class="display-6 text-center">PARAMETRI</h1>
        </div>
    </div>

    <div class="container mb-5">
        <div class="row">
            <div class="bd-example-snippet bd-code-snippet">
                <div id="parameters-container" class="bd-example border-0">

                    @foreach($items as $item)
                        <div class="card-body">
                            <h5 class="card-title text-center">{{ $item->title }}</h5>
                        </div>

                        <ul class="list-group list-group-flush mb-5">
                            <li class="list-group-item"><b>username:</b> {{ $item->username }}</li>
                            <li class="list-group-item"><b>password:</b> {{ $item->password }}</li>

                            <li class="list-group-item">
                                <b>url:</b>
                                @if($item->url)
                                    <a href="https://{{ $item->url }}" target="_blank">{{ $item->url }}</a>
                                @else
                                    <em>nema</em>
                                @endif
                            </li>

                            <li class="list-group-item">
                                <b><em>napomena:</em></b>
                                <em>{{ $item->note }}</em>
                            </li>
                        </ul>
                    @endforeach

                </div>
            </div>
        </div>
    </div>
</main>
@endsection