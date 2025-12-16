@extends('layouts.main')

@section('content')
<main class="my-5">
    <div class="container mb-5">
        <div class="row">
            <h1 class="display-6 text-center">BLAGAJNA uvoz</h1>
        </div>
    </div>
    @include('sections.billing_import_cargo_declaration_section')
    @include('sections.billing_import_procedure_hum_section')
    @include('sections.billing_import_general_notes_section')
    @include('sections.billing_import_to_check_section')
</main>
@endsection