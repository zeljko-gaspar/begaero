@extends('layouts.main')

@section('content')
<main class="my-5">
    <div class="container mb-5">
        <div class="row">
            <h1 class="display-6 text-center">BLAGAJNA export</h1>
        </div>
    </div>
    <div class="container mb-5">
        <div class="row">
            <article id="accordionCargoDeclarationContainer">
                <h3 class="display-6 text-center mb-4">Prijavljivanje robe</h3>

                <div class="accordion" id="accordionCargoDeclaration">
                    @include('sections.billing_export_unosenje_section')
                    @include('sections.billing_export_vct_acceptance_section')
                    @include('sections.billing_export_potvrda_dimenzija_section')
                    @include('sections.billing_export_pozicije_section')
                    @include('sections.billing_export_racun_section')
                    @include('sections.billing_export_stampanje_racuna_section')
                    @include('sections.billing_export_dokumentacija_section')
                </div>
            </article>
        </div>
    </div>
    @include('sections.billing_export_general_notes_section')
    @include('sections.billing_export_to_check_section')
</main>
@endsection