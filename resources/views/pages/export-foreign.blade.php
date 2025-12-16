@extends('layouts.main')

@section('title', 'IZVOZ - stranci')

<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-bottom">
    <div class="container-fluid"> <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarsExample08" aria-controls="navbarsExample08" aria-expanded="false"
            aria-label="Toggle navigation"> <span class="navbar-toggler-icon"></span> </button>
        <div class="collapse navbar-collapse justify-content-md-center" id="navbarsExample08">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="#aviocomp-table">Dokumentacija tabela</a>
                </li>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#accordionCargoDeclarationContainer">Prijavljivanje robe</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#accordionMailDeclarationContainer">Prijavljivanje pošte</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#accordionScannerSettingsContainer">Podešavanja pištolja za skeniranje
                        pošte</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#generalNotes">Opšte napomene</a>
                </li>
            </ul>
        </div>
    </div>
</nav>


@section('content')
<main class="my-5">
        <div class="container mb-5">
        <div class="row">
            <h1 class="display-6 text-center">IZVOZ - stranci</h1>
        </div>
    </div>
<div class="container-fluid shadow mb-5">
    <div class="row">
        <div class="responsive-table-wrap">
            <div class="responsive-table vh-50">
                <table id="export-foreign-doc-procedures-table" class="table text-center table-bordered table-striped vh-50">
                    <thead>
                        <tr>
                            <th class="text-start">DESTINACIJE</th>
                            <th>MANIFEST</th>
                            <th>GATEPASS</th>
                            <th>WEIGHT STATEMENT</th>
                            <th>NOTOC</th>
                            <th>DOKUMENTACIJA</th>
                            <th>TEGOVI</th>
                            <th>LETOVI</th>
                            <th>MEJL</th>
                            <th>NAPOMENE</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($procedures as $p)
                        <tr>
                            <th scope="row" class="text-start">{{ $p->code }}</th>
                            <td>{!! $p->manifest !!}</td>
                            <td>{!! $p->gatepass !!}</td>
                            <td>{!! $p->weight_statement !!}</td>
                            <td>{!! $p->notoc !!}</td>
                            <td>{!! $p->dokumentacija !!}</td>
                            <td>{!! $p->tegovi !!}</td>
                            <td>{!! $p->letovi !!}</td>
                            <td>{!! $p->mejlovi !!}</td>
                            <td>{!! $p->napomene !!}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
    <div class="container mb-5">
        <div class="row">
            <article id="accordionCargoDeclarationContainer">
                <h3 class="display-6 text-center mb-4">Prijavljivanje robe</h3>
                <div class="bd-example-snippet bd-code-snippet">
                    <div class="bd-example m-0 border-0">
                        <div class="accordion" id="accordionCargoDeclaration">
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseNotoc" aria-expanded="false"
                                        aria-controls="collapseNotoc">
                                        I Izrada Notoca
                                    </button>
                                </h4>
                                <div id="collapseNotoc" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc001">
                                            <label class="form-check-label" for="checkNotoc001">export</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc002">
                                            <label class="form-check-label" for="checkNotoc002">awb detail</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc003">
                                            <label class="form-check-label" for="checkNotoc003">ukucaj awb</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc004">
                                            <label class="form-check-label" for="checkNotoc004">enter</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc005">
                                            <label class="form-check-label" for="checkNotoc005">u commodity ukucati 142
                                                (kod za
                                                opasne materije - nalazi se ispod dimenzija)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc006">
                                            <label class="form-check-label" for="checkNotoc006">save</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc007">
                                            <label class="form-check-label" for="checkNotoc007">otvara se prozor dg
                                                details</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc008">
                                            <label class="form-check-label" for="checkNotoc008">popunjavati samo zuta
                                                polja</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc009">
                                            <label class="form-check-label" for="checkNotoc009">dg - popuniti broj koji
                                                je DG</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc010">
                                            <label class="form-check-label" for="checkNotoc010">origin: uvek
                                                beg</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc011">
                                            <label class="form-check-label" for="checkNotoc011">destination: popuniti
                                                sa tovarnog</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc012">
                                            <label class="form-check-label" for="checkNotoc012">shiper name: popuniti
                                                sa tovarnog prvo polje</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc013">
                                            <label class="form-check-label" for="checkNotoc013">consignee: popuniti sa
                                                tovarnog drugo polje - save dgr</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc014">
                                            <label class="form-check-label" for="checkNotoc014">ok</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc015">
                                            <label class="form-check-label" for="checkNotoc015">un broj (suvi led) 1845
                                                - pise na tovarnjaku</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc016">
                                            <label class="form-check-label" for="checkNotoc016">stiklirati onaj broj
                                                koji je dg</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc017">
                                            <label class="form-check-label" for="checkNotoc017">type of packing (4g
                                                uvek)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc018">
                                            <label class="form-check-label" for="checkNotoc018">shipment pkg: broj
                                                koleta koji je dg</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc019">
                                            <label class="form-check-label" for="checkNotoc019">shipment wt: klasa
                                                opasne materije</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc020">
                                            <label class="form-check-label" for="checkNotoc020">save</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc021">
                                            <label class="form-check-label" for="checkNotoc021">stiklirati</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc022">
                                            <label class="form-check-label" for="checkNotoc022">dg acceptance (novi
                                                prozor)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc023">
                                            <label class="form-check-label" for="checkNotoc023">complete
                                                acceptance</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc024">
                                            <label class="form-check-label" for="checkNotoc024">save</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc025">
                                            <label class="form-check-label" for="checkNotoc025">ok</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseCustomsClearance" aria-expanded="false"
                                        aria-controls="collapseCustomsClearance">
                                        II Carinsko razduženje
                                    </button>
                                </h4>
                                <div id="collapseCustomsClearance" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkCustomsClearance001">
                                            <label class="form-check-label"
                                                for="checkCustomsClearance001">export</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkCustomsClearance002">
                                            <label class="form-check-label" for="checkCustomsClearance002">awb
                                                detail</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkCustomsClearance003">
                                            <label class="form-check-label" for="checkCustomsClearance003">ukucati broj
                                                awb-a</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkCustomsClearance004">
                                            <label class="form-check-label" for="checkCustomsClearance004">ako je
                                                "pending"
                                                mora
                                                da
                                                se razduzi i da pise "permited"</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkCustomsClearance005">
                                            <label class="form-check-label" for="checkCustomsClearance005">customs
                                                info</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkCustomsClearance006">
                                            <label class="form-check-label" for="checkCustomsClearance006">customs
                                                status -
                                                odabrati permited</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkCustomsClearance007">
                                            <label class="form-check-label" for="checkCustomsClearance007">ubaciti u
                                                polja
                                                podatke
                                                u formi sa carinskog dokumenta:
                                                carinska_ispostava/tip_dokumenta/broj_deklaracije,<br>npr:
                                                11410/c1/15721
                                                (11410 - naša carinska ispostava)</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseCreateULD" aria-expanded="false"
                                        aria-controls="collapseCreateULD">
                                        III Kreiranje ULD opreme
                                    </button>
                                </h4>
                                <div id="collapseCreateULD" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCreateULD001">
                                            <label class="form-check-label" for="checkCreateULD001">export</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCreateULD002">
                                            <label class="form-check-label" for="checkCreateULD002">build
                                                manfest</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCreateULD003">
                                            <label class="form-check-label" for="checkCreateULD003">ukucati broj
                                                leta</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCreateULD004">
                                            <label class="form-check-label" for="checkCreateULD004">ukucati
                                                datum</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCreateULD005">
                                            <label class="form-check-label" for="checkCreateULD005">enter</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCreateULD006">
                                            <label class="form-check-label" for="checkCreateULD006">ukucati uld
                                                opremu</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCreateULD007">
                                            <label class="form-check-label" for="checkCreateULD007">odabrati LD ili
                                                MD</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCreateULD008">
                                            <label class="form-check-label" for="checkCreateULD008">add uld</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseAddShip" aria-expanded="false"
                                        aria-controls="collapseAddShip">
                                        IV Ubacivanje robe
                                    </button>
                                </h4>
                                <div id="collapseAddShip" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip001">
                                            <label class="form-check-label" for="checkAddShip001">add ship</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip002">
                                            <label class="form-check-label" for="checkAddShip002">show all</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip003">
                                            <label class="form-check-label" for="checkAddShip003">selektuj
                                                awb</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip004">
                                            <label class="form-check-label" for="checkAddShip004">upisi kolicinu i
                                                tezinu</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip005">
                                            <label class="form-check-label" for="checkAddShip005">save</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip006">
                                            <label class="form-check-label" for="checkAddShip006">ukoliko roba nece
                                                da se
                                                ubaci, tovarnjak nije razduzen na carini ili nije prosao kad ili nije
                                                uradjena naplata. to se moze videti kroz awb detail.</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseCloseULDCargo" aria-expanded="false"
                                        aria-controls="collapseCloseULDCargo">
                                        V Zatvaranje ULD-a
                                    </button>
                                </h4>
                                <div id="collapseCloseULDCargo" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCloseULDCargo001">
                                            <label class="form-check-label" for="checkCloseULDCargo001">klikni na zutu
                                                ikonicu</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCloseULDCargo002">
                                            <label class="form-check-label" for="checkCloseULDCargo002">scale weight
                                                (kod
                                                bulka
                                                se upise samo tezina robe, a kod ostalih ulda se dodaje i tezina
                                                kante i
                                                opreme)</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapsePrintManifestCargo" aria-expanded="false"
                                        aria-controls="collapsePrintManifestCargo">
                                        VI Štampanje manifesta
                                    </button>
                                </h4>
                                <div id="collapsePrintManifestCargo" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkPrintManifestCargo001">
                                            <label class="form-check-label" for="checkPrintManifestCargo001">manifest
                                                print
                                                dugme</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkPrintManifestCargo002">
                                            <label class="form-check-label" for="checkPrintManifestCargo002">štampanje
                                                current
                                                page
                                                7x roba
                                                | 6x posta (kod LH/OS 2x roba | 1x pošta)</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapsePrintWSCargo" aria-expanded="false"
                                        aria-controls="collapsePrintWSCargo">
                                        VII Štampanje Weight statementa
                                    </button>
                                </h4>
                                <div id="collapsePrintWSCargo" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo001">
                                            <label class="form-check-label" for="checkPrintWSCargo001">ikonica
                                                štampača</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo002">
                                            <label class="form-check-label" for="checkPrintWSCargo002">UWS
                                                Statement</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">print 4x</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapsePrintNotoc" aria-expanded="false"
                                        aria-controls="collapsePrintNotoc">
                                        VIII Štampanje Notoca
                                    </button>
                                </h4>
                                <div id="collapsePrintNotoc" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintNotoc001">
                                            <label class="form-check-label" for="checkPrintNotoc001">ikonica
                                                štampača</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintNotoc002">
                                            <label class="form-check-label" for="checkPrintNotoc002">selektovati
                                                NOTOC</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintNotoc003">
                                            <label class="form-check-label" for="checkPrintNotoc003">kliknuti na
                                                Proceed</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintNotoc004">
                                            <label class="form-check-label" for="checkPrintNotoc004">print 4x ()</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseSendMailCargo" aria-expanded="false"
                                        aria-controls="collapseSendMailCargo">
                                        IX Slanje dokumentacije mejlom
                                    </button>
                                </h4>
                                <div id="collapseSendMailCargo" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkSendMailCargo001">
                                            <label class="form-check-label" for="checkSendMailCargo001">snimiti pdf
                                                manifesta i weight statementa u formi:
                                                broj_leta-datum_vrsta_dokumenta lh1410-22-08-25-manifest (LH/OS se
                                                ne
                                                salje mejl vec se telefonom javlja)</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapsePrintTagCargo" aria-expanded="false"
                                        aria-controls="collapsePrintTagCargo">
                                        X Štampanje tegova
                                    </button>
                                </h4>
                                <div id="collapsePrintTagCargo" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintTagCargo001">
                                            <label class="form-check-label" for="checkPrintTagCargo001">ispisati i
                                                staviti
                                                u
                                                dzep od ULD-a (za DHL ne štampati tag)</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseGatePassCargo" aria-expanded="false"
                                        aria-controls="collapseGatePassCargo">
                                        XI Gate pass
                                    </button>
                                </h4>
                                <div id="collapseGatePassCargo" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkGatePassCargo001">
                                            <label class="form-check-label" for="checkGatePassCargo001">flight
                                                builder</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkGatePassCargo002">
                                            <label class="form-check-label" for="checkGatePassCargo002">selektuj
                                                sve</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkGatePassCargo003">
                                            <label class="form-check-label" for="checkGatePassCargo003">generate
                                                gatepase</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkGatePassCargo004">
                                            <label class="form-check-label" for="checkGatePassCargo004">stampaj 3x (za
                                                DHL
                                                se
                                                radi Gatepass tek kada se uradi i popodnevni tranzit)</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseReportLHOSCargo" aria-expanded="false"
                                        aria-controls="collapseReportLHOSCargo">
                                        XII Dnevni izveštaj za LH/OS
                                    </button>
                                </h4>
                                <div id="collapseReportLHOSCargo" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkReportLHOSCargo001">
                                            <label class="form-check-label" for="checkReportLHOSCargo001">upisati u
                                                dnevni
                                                izveštaj za LH/OS
                                                količinu
                                                i težinu robe</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseDOPCargo" aria-expanded="false"
                                        aria-controls="collapseDOPCargo">
                                        XIII DOP
                                    </button>
                                </h4>
                                <div id="collapseDOPCargo" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkDOPCargo001">
                                            <label class="form-check-label" for="checkDOPCargo001">upisati u DOP
                                                količinu
                                                i težinu porobe</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </article>
        </div>
    </div>
    <div class="container mb-5">
        <div class="row">
            <article id="accordionMailDeclarationContainer">
                <h3 class="display-6 text-center mb-4">Prijavljivanje pošte</h3>
                <div class="bd-example-snippet bd-code-snippet">
                    <div class="bd-example m-0 border-0">
                        <div class="accordion" id="accordionMailDeclaration">
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseMailDeclaration" aria-expanded="false"
                                        aria-controls="collapseMailDeclaration">
                                        I Kreiranje ULD opreme
                                    </button>
                                </h4>
                                <div id="collapseMailDeclaration" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionMailDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkMailDeclaration001">
                                            <label class="form-check-label" for="checkMailDeclaration001">export</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkMailDeclaration002">
                                            <label class="form-check-label" for="checkMailDeclaration002">build
                                                manfest</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkMailDeclaration003">
                                            <label class="form-check-label" for="checkMailDeclaration003">ukucati broj
                                                leta</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkMailDeclaration004">
                                            <label class="form-check-label" for="checkMailDeclaration004">ukucati
                                                datum</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkMailDeclaration005">
                                            <label class="form-check-label" for="checkMailDeclaration005">enter</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkMailDeclaration006">
                                            <label class="form-check-label" for="checkMailDeclaration006">ukucati uld
                                                opremu (ukoliko je BULK onda se ne kreira oprema)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkMailDeclaration007">
                                            <label class="form-check-label" for="checkMailDeclaration007">add
                                                uld</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseAddMail" aria-expanded="false"
                                        aria-controls="collapseAddMail">
                                        II Ubacivanje pošte
                                    </button>
                                </h4>
                                <div id="collapseAddMail" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionMailDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddMail001">
                                            <label class="form-check-label" for="checkAddMail001">selektuj
                                                ULD</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddMail002">
                                            <label class="form-check-label" for="checkAddMail002">add mail</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddMail003">
                                            <label class="form-check-label" for="checkAddMail003">cn38</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddMail004">
                                            <label class="form-check-label" for="checkAddMail004">po</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddMail005">
                                            <label class="form-check-label" for="checkAddMail005">destinacija</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddMail006">
                                            <label class="form-check-label" for="checkAddMail006">broj koleta iz
                                                pistolja</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddMail007">
                                            <label class="form-check-label" for="checkAddMail007">kilaza iz
                                                pistolja</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddMail008">
                                            <label class="form-check-label" for="checkAddMail008">save</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddMail009">
                                            <label class="form-check-label" for="checkAddMail009">back</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseCloseULDMail" aria-expanded="false"
                                        aria-controls="collapseCloseULDMail">
                                        III Zatvaranje ULD-a (ukoliko nije BULK)
                                    </button>
                                </h4>
                                <div id="collapseCloseULDMail" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionMailDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCloseULDMail001">
                                            <label class="form-check-label" for="checkCloseULDMail001">klikni na zutu
                                                ikonicu</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCloseULDMail002">
                                            <label class="form-check-label" for="checkCloseULDMail002">scale weight (kod
                                                bulka
                                                se upise samo tezina robe, a kod ostalih ulda se dodaje i tezina
                                                kante i
                                                opreme)</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapsePrintManifestMail" aria-expanded="false"
                                        aria-controls="collapsePrintManifestMail">
                                        IV Štampanje manifesta
                                    </button>
                                </h4>
                                <div id="collapsePrintManifestMail" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionMailDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkPrintManifestMail001">
                                            <label class="form-check-label" for="checkPrintManifestMail001">manifest
                                                print
                                                dugme</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkPrintManifestMail002">
                                            <label class="form-check-label" for="checkPrintManifestMail002">stampanje
                                                current
                                                page
                                                7x roba
                                                | 6x posta (kod LH/OS 2x roba | 1x pošta)</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapsePrintWSMail" aria-expanded="false"
                                        aria-controls="collapsePrintWSMail">
                                        V Štampanje Weight statementa
                                    </button>
                                </h4>
                                <div id="collapsePrintWSMail" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionMailDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSMail001">
                                            <label class="form-check-label" for="checkPrintWSMail001">ikonica
                                                stampaca</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSMail002">
                                            <label class="form-check-label" for="checkPrintWSMail002">UWS
                                                Statement</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSMail003">
                                            <label class="form-check-label" for="checkPrintWSMail003">print 4x</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseSendMailMail" aria-expanded="false"
                                        aria-controls="collapseSendMailMail">
                                        VI Slanje dokumentacije mejlom
                                    </button>
                                </h4>
                                <div id="collapseSendMailMail" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionMailDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkSendMailMail001">
                                            <label class="form-check-label" for="checkSendMailMail001">snimiti pdf
                                                manifesta i weight statementa u formi:
                                                broj_leta-datum_vrsta_dokumenta lh1410-22-08-25-manifest (LH/OS se
                                                ne
                                                salje mejl vec se telefonom javlja)</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapsePrintTagMail" aria-expanded="false"
                                        aria-controls="collapsePrintTagMail">
                                        VII Štampanje tegova samo za LH/OS
                                    </button>
                                </h4>
                                <div id="collapsePrintTagMail" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionMailDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintTagMail001">
                                            <label class="form-check-label" for="checkPrintTagMail001">ispisati mali teg
                                                za
                                                BULK i staviti u
                                                na kolica i veliki teg za kantu</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseGatePassMail" aria-expanded="false"
                                        aria-controls="collapseGatePassMail">
                                        VIII Gate pass
                                    </button>
                                </h4>
                                <div id="collapseGatePassMail" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionMailDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkcollapseGatePassMail001">
                                            <label class="form-check-label" for="checkcollapseGatePassMail001">flight
                                                builder</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkcollapseGatePassMail002">
                                            <label class="form-check-label" for="checkcollapseGatePassMail002">selektuj
                                                sve</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkcollapseGatePassMail003">
                                            <label class="form-check-label" for="checkcollapseGatePassMail003">generate
                                                gatepase</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkcollapseGatePassMail004">
                                            <label class="form-check-label" for="checkcollapseGatePassMail004">stampaj
                                                3x</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseReportLHOSMail" aria-expanded="false"
                                        aria-controls="collapseReportLHOSMail">
                                        IX Dnevni izveštaj za LH/OS
                                    </button>
                                </h4>
                                <div id="collapseReportLHOSMail" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionMailDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkReportLHOSMail001">
                                            <label class="form-check-label" for="checkReportLHOSMail001">upisati u
                                                izveštaj za
                                                LH/OS količinu
                                                i težinu pošte</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseDOPMail" aria-expanded="false"
                                        aria-controls="collapseDOPMail">
                                        X DOP
                                    </button>
                                </h4>
                                <div id="collapseDOPMail" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionMailDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkDOPMail001">
                                            <label class="form-check-label" for="checkDOPMail001">upisati u dop
                                                količinu
                                                i težinu pošte</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </article>
        </div>
    </div>
    <div class="container mb-5">
        <div class="row">
            <article id="accordionScannerSettingsContainer">
                <h3 class="display-6 text-center mb-4">Podešavanja pištolja za skeniranje pošte</h3>
                <div class="bd-example-snippet bd-code-snippet">
                    <div class="bd-example m-0 border-0">
                        <div class="accordion" id="accordionScannerSettings">
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseScannerLH" aria-expanded="false"
                                        aria-controls="collapseScannerLH">
                                        LH pištolj
                                    </button>
                                </h4>
                                <div id="collapseScannerLH" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionScannerSettings">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS001">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS001">Cargo
                                                Airmail
                                                Scanning</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS002">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS002">user:
                                                U199869HHT
                                                (opacic)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS003">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS003">pass:
                                                er8587</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS004">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLHOS004">login</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS005">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLHOS005">mailoutband</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS006">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS006">container:
                                                ubaciti
                                                bulk+broj kolica</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS007">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS007">outbound
                                                carrie/flight: os736</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS008">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLHOS008">destination:
                                                vie</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS009">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLHOS009">save</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS010">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLHOS010">next</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS011">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS011">security
                                                screening:
                                                x-ray equipment</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS012">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS012">ok</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS013">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS013">obrisati
                                                tekst</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS014">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS014">belgrade
                                                security</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS015">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLHOS015">scan</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseScannerSettingsLX" aria-expanded="false"
                                        aria-controls="collapseScannerSettingsLX">
                                        LX pištolj
                                    </button>
                                </h4>
                                <div id="collapseScannerSettingsLX" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionScannerSettings">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX001">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLX001">vmail</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX002">
                                            <label class="form-check-label" for="checkScannerSettingsLX002">user:
                                                habeg</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">pass:
                                                habeg1</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX004">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLX004">login</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX005">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLX005">receive</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX006">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLX006">habeg</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX007">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLX007">habeg</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX008">
                                            <label class="form-check-label" for="checkScannerSettingsLX008">(spx)
                                                secured for
                                                cargo and passenger air</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX009">
                                            <label class="form-check-label" for="checkScannerSettingsLX009">next</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX010">
                                            <label class="form-check-label" for="checkScannerSettingsLX010">xray
                                                equipment</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX011">
                                            <label class="form-check-label" for="checkScannerSettingsLX011">next</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX012">
                                            <label class="form-check-label" for="checkScannerSettingsLX012">next</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX013">
                                            <label class="form-check-label" for="checkScannerSettingsLX013">zrh</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX014">
                                            <label class="form-check-label" for="checkScannerSettingsLX014">other
                                                flight</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX015">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLX015">lx1414</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX016">
                                            <label class="form-check-label" for="checkScannerSettingsLX016">ok</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX017">
                                            <label class="form-check-label" for="checkScannerSettingsLX017">odabrati
                                                let</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX018">
                                            <label class="form-check-label" for="checkScannerSettingsLX018">ok</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX019">
                                            <label class="form-check-label" for="checkScannerSettingsLX019">new
                                                nest</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX020">
                                            <label class="form-check-label" for="checkScannerSettingsLX020">cart(kolica)
                                                /
                                                uld
                                                (kanta)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX021">
                                            <label class="form-check-label" for="checkScannerSettingsLX021">zrh</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX022">
                                            <label class="form-check-label" for="checkScannerSettingsLX022">number:
                                                bulk1419</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX023">
                                            <label class="form-check-label" for="checkScannerSettingsLX023">ok</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX024">
                                            <label class="form-check-label" for="checkScannerSettingsLX024">scan</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </article>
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
                        <li class="list-group-item">Pročitati se mejlove i proveriti odštampane najave u soškama.</li>
                        <li class="list-group-item">Ispisati na papiru letove koji idu za taj dan u formi broj leta,
                            vrsta robe/pošte, uld na koji se pakuje, awb, količine i težine i preneti te informacije
                            osobi iz Gate
                            passa.</li>
                        <li class="list-group-item">Pronaći tovarnjake.</li>
                        <li class="list-group-item">Pronaći robu.</li>
                        <li class="list-group-item">Spakovati robu.</li>
                        <li class="list-group-item">Uraditi dokumentaciju.</li>
                        <li class="list-group-item">Potpisati Gate pass i pokazati vozaču gde se roba nalazi.</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="row mb-5">
            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title text-center">PAKOVANJE DOKUMENTACIJE</h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text text-center">ZA NAS - ČANTRA</p>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">Manifest 1x</li>
                        <li class="list-group-item">Najava 1x</li>
                        <li class="list-group-item">Tovarni listovi 1x</li>
                        <li class="list-group-item">Notoc 1x</li>
                        <li class="list-group-item">Weight statement 1x</li>
                        <li class="list-group-item">Zahetovati dokumenta i staviti u čantru za "danas"</li>
                    </ul>
                    <div class="card-body">
                        <p class="card-text text-center">CARINA - KOVERTA</p>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">Manifest 1x - napisati carina</li>
                        <li class="list-group-item">Carinska dokumenta</li>
                        <li class="list-group-item">Zaheftovati dokumente i sve tako staviti na kovertu.</li>
                    </ul>
                    <div class="card-body">
                        <p class="card-text text-center">VOZAČ - FRIŽIDER</p>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item text-center">u koverti</li>
                        <li class="list-group-item">Manifest 1x</li>
                        <li class="list-group-item">Tovarni listovi ostatak i ostala dokumentacija</li>
                        <li class="list-group-item text-center">zaheftovano za kovertu</li>
                        <li class="list-group-item">Manifest 4x</li>
                        <li class="list-group-item">Weight statement 4x</li>
                        <li class="list-group-item">Notoc 4x</li>
                        <li class="list-group-item">Carinska dokumenta - bočno</li>
                        <li class="list-group-item">Gatepass 3x - bočno</li>
                        <li class="list-group-item">Staviti na frizider</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="row mb-5">
            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title text-center">PROCEDURA KOD POŠTE</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">Poštar donosi robu i dokumente.</li>
                        <li class="list-group-item">Potpisuju se dokumenti za svako koleto pojedinačno istavljaju u
                            plavu čantru iz koje ih kasnije uzimaju poštari.</li>
                        <li class="list-group-item">Roba se iskenira pištoljem.</li>
                        <li class="list-group-item">Ukucava se u Kale količina i težina.</li>
                        <li class="list-group-item">Šalje se na mejl manifest i weight statement predstavniku kompanije.
                            Za LH/OS se javlja telefonom stanje pošte.</li>
                        <li class="list-group-item">Upisuje se u dop. Ako je LH/OS onda se popunjava evidencija za
                            njihovu kompaniju.</li>
                        <li class="list-group-item">Potpisuje se gate pass i predaje pošta i dokumenta poštarima/vozaču
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="row mb-5">
            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title text-center">TURKIŠ POŠTA</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">Kopira se original dokumentacija.</li>
                        <li class="list-group-item">Original dokumentacija se potpisuju i stavlja u sošku za poštare.
                        </li>
                        <li class="list-group-item">Kopije dokumentacije se hefta i sa manifestom, weight
                            statementom i sa papirom
                            iz KD (consignment security declaration) stavlja u registrator.</li>
                        <li class="list-group-item">Prijavljuje se roba i radi dokumentacija</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="row mb-5">
            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title text-center">DHL i SAR (UPS)</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">Avion stize sa DHL tranzitom i SAR robom</li>
                        <li class="list-group-item">Import ga prima i salje na ACAC i radi transhipment</li>
                        <li class="list-group-item">Najave se dobijaju posebnim mejlovima</li>
                        <li class="list-group-item">*DHL</li>
                        <li class="list-group-item">Export proverava robu i ostavlja je na platformu</li>
                        <li class="list-group-item">Tovarnjaci dolaze sa Prijema ili se stampaju iz najave, a zatim se
                            odnose u KD da se overe</li>
                        <li class="list-group-item">Rade se papiri i spaja sa letom koji je uradjen ujutru na posebnom
                            manifestu</li>
                        <li class="list-group-item">*SAR</li>
                        <li class="list-group-item">roba se stavlja na kolica i spaja se sa robom koja dolazi sa PIR-a
                        </li>
                        <li class="list-group-item">Tovarnjaci dolaze sa PIR-a</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="row mb-5">
            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title text-center">PAKOVANJE ROBE</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">Pošta - papiri od pošte se potpisuju i stavljaju u čantru iznad
                            soške</li>
                        <li class="list-group-item">Gold Air kolica se koriste samo za DHL</li>
                        <li class="list-group-item">Kada se vrši izdizanje robe, kod pakovanja, prvo se stavlja
                            manja
                            roba da
                            bi moglo posle sa njom da se manipuliše kada se stavlja veća roba.</li>
                        <li class="list-group-item">Roba ne sme da dotacinje oplatu od kante
                        </li>
                        <li class="list-group-item">Ujutru se zovu disponenti za praznu uld opremu</li>
                        <li class="list-group-item">Daske gurtne podovi i kanapi se stavljaju na balk kada su koleta
                            na
                            bulku i teža su od 100kg
                        </li>
                        <li class="list-group-item">Pakovanje pkc - kod pkc tacni, tacne se postavljaju tako da
                            strana
                            sa rupicama bude ka rudi ???
                        </li>
                        <li class="list-group-item">Do 1.6m visine se pakuje roba na uldeu u izvozu</li>
                        <li class="list-group-item">Sva oprema se trazi telefonom od kordinatora iz baze sky partner
                            (LH/OS/LX)
                        </li>
                        <li class="list-group-item">Opremu ima samo LH/OS/LX i DHL</li>
                        <li class="list-group-item">Kada se pakuje oprema stavi se pet po podova celom duzinom pmca,
                            onda se pakuju pmceovi. vezuje se gurtna po vertikali da bi moglo da udje u kamion.
                            snale
                            idu samo sa jedne strane</li>
                        <li class="list-group-item">Pakovanje robe - kada se planira pakovanje robe. pogleda se
                            najava,
                            zatim se ispise u krsticu za svaki uld sta ide od robe u formi: zadnje cetiri cifre
                            awba,
                            kolicina, tezina za svaki awb ponaosob</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="row mb-5">
            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title text-center">PUSTANJE FFM</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-ffm se radi samo za letove koji trejsing (hu, lo, pc, dy, kl, ro)
                        </li>
                        <li class="list-group-item">-radi se vikendom ili posle 17h radnim danima kada ne radi trejsing
                        </li>
                        <li class="list-group-item">-ffm se radi tek kada je status aviona departed. mejl kao najava sa
                            trejsing kompjutera se salje ranije. nadje se neki mejl i prepravi prema pravim podacima
                        </li>
                        <li class="list-group-item">-da li je neki let departed gleda se u redu letenja</li>
                        <li class="list-group-item">I gate pass/flight number/stiklirati gate pass/release/</li>
                        <li class="list-group-item">II build manifest/popuniti ata datum i vreme</li>
                        <li class="list-group-item">III record ata (treba da bude departed)</li>
                        <li class="list-group-item">IV finalize / ok</li>
                        <li class="list-group-item">V resend ffm (ffm mesage sent succefully)</li>
                        <li class="list-group-item">VI sa tracing racunara naci mejl - proslediti dokumente odande</li>
                        <li class="list-group-item">VII kroz kale skinuti notoc i manifest i spojiti sa dokumentacijom
                            iz mejla i poslati</li>
                        <li class="list-group-item">*ffm i mail se radi za lota</li>
                        <li class="list-group-item">*samo ffm za kinzeza</li>

                    </ul>
                </div>
            </div>
        </div>
        <div class="row mb-5">
            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title text-center">PROVERA DA LI JE POSLAT FFM</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-more/edi/ edi dashboard/ukucati broj awba</li>
                        <li class="list-group-item">-pogledati da li je sve plavo. ako ima nesto crveno, ffm nije pusten
                        </li>

                    </ul>
                </div>
            </div>
        </div>
        <div class="row mb-5">
            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title text-center">lh/os: </h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-kada je val ne ide koverta </li>
                        <li class="list-group-item">-(EAW) - to znaci da ne ide kovarta</li>
                        <li class="list-group-item">-(EAP) - kada je P onda ide koverta</li>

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
                        <li class="list-group-item">kada je parcijala meri se paleta i oduzima 15-20kg</li>
                        <li class="list-group-item">sar - upisuje se tezina na weight statement.</li>
                        <li class="list-group-item">parcijala: kada se radi parcijala... iskopiraju se tovarni listovi u
                            5 primerka i stavi u sosku da ima za sledece slanje. kada dodje sledece slanje, u papirima
                            za carinu se stavlja tovarni list i pise part 2 kolicina i kilaza.</li>
                        <li class="list-group-item">kada se skida roba: stavlja se u reason "dfd" (nedostatak mesta).
                        </li>
                        <li class="list-group-item">tovarnjaci: kada se odvajaju tovarnjaci za nas, uzimaju se
                            iskljucivo kopije</li>
                        <li class="list-group-item">lh os: kada se salje stanje robe zaokruzuje se na 5kg u izvestaju za
                            njih. kod nas ide tacvno u sistem i u dop kada se salje stanje poste zaokruzuje se na prvi
                            veci broj kada ima decimalu. kod nas u sistem i u dop upisuje se tacno stanje.</li>
                        <li class="list-group-item">kada je hea i dg roba salju se gurtne, kanapi daske i podovi. dg
                            obavezno idu male grurtne</li>
                        <li class="list-group-item">skidanje robe sa leta: kada skidamo sa leta iz kaleta
                            -export/more/export offload/ broj leta i datum/selektuj kantu/get shipment/offload shipment
                        </li>
                        <li class="list-group-item">Samo boldirane stavke gledamo u DOP-u za srance.</li>
                        <li class="list-group-item">Rade se samo strani letovi.</li>
                        <li class="list-group-item">NOTOC se radi kad god ima neki poseban shc kod. DGR se radi kada
                            roba ima DGR koleta</li>
                        <li class="list-group-item">Najlon za mreze se sece u duzini od 6 koraka. najlon se prebacuje
                            preko robe tako da sira strana najlona ide preko sire strane palete. Usi od najlona se
                            savijaju prema unutra kako bi najlon pokrio nedostatak najlona tako gde je uzi</li>
                        <li class="list-group-item">Svaka kompanija ima svoju sosku za awb dokumentaciju.</li>
                        <li class="list-group-item">Odvaja se manifest i awb tovarnjaci za sefa smene. gatepass ide
                            u
                            posebnu
                            sosku.</li>
                        <li class="list-group-item">Weight statement - kada ima vise koleta, upisati za svako koleto
                            koliko je tesko.</li>

                        <li class="list-group-item">Tranzit je acace.</li>
                        <li class="list-group-item">Transfer je roba koja se skladisti u BGD i salje se dalje.</li>

                        <li class="list-group-item">Samo kod LH/OS se teŽina zaokruŽuje na 5kg. Svuda ostalo se
                            zaokružuje na prvi ceo broj.</li>
                        <li class="list-group-item">Tovarnjaci dolaze sa PIR-a.</li>
                        <li class="list-group-item">notoc: kada se radi notoc, prvo se uradi notoc pa onda dodaje roba
                            na bulk. inace awb bude manifestaran i moze praviti proble </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="container mb-5">
        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Gagi LH/OS pištolj za poštu:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">user: U199866HHT</li>
                        <li class="list-group-item">pass: nt4871</li>
                    </ul>
                    <div class="card-body">
                        <h5 class="card-title">Opačić LH/OS pištolj za poštu:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">user: U199869HHT</li>
                        <li class="list-group-item">pass: er8587</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Disponenti za strance</h5>
                        <p class="card-text">Sky Partner (poslati mejl - clc)</p>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">LX</li>
                        <li class="list-group-item">LH</li>
                        <li class="list-group-item">OS</li>
                    </ul>
                    <div class="card-body">
                        <p class="card-text">menzis (zvati disponenta iz baze)</p>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">HU</li>
                        <li class="list-group-item">PC</li>
                        <li class="list-group-item">LO</li>
                        <li class="list-group-item">KL</li>
                        <li class="list-group-item">TK</li>
                        <li class="list-group-item">RO</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Ne znam još uvek / proveriti:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">dozvola za viljuskar</li>
                        <li class="list-group-item">dozvola za trepel/platformu</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">prijem robe od navigatora:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">Stize roba iz Navigatora:</li>
                        <li class="list-group-item">-proverava se awb i kolicina</li>
                        <li class="list-group-item">-proveravaju se awb, csd, carinska dokumenta ili sazeta ako je
                            tranzit i manifest samo za Airserbiu</li>
                        <li class="list-group-item">-potpisuje se gornji dokument: datum, vreme, ime i prezime i potpis
                        </li>
                        <li class="list-group-item">-kopira se potpisani dokument i kopija daje navigatoru</li>
                        <li class="list-group-item">-provereni dokmenti salju se na PIR</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">HEA roba kod LH i OS:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">kada je roba hea iznad 150kg stavlja se pod u kantu</li>
                        <li class="list-group-item">kada je roba preko 20kg idu i pod i 8 daske unakrsno poredjane. idu
                            tri gurtne - 2 unakrsno i jedna po sredini</li>
                        <li class="list-group-item">8 daski je 20kg</li>
                        <li class="list-group-item">gurtne ne ulaze u tezinu</li>
                        <li class="list-group-item">-provereni dokmenti salju se na PIR</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">hu slanje opreme:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">Potrebno je uraditi njihov WS i njihov TAG.</li>
                        <li class="list-group-item">stampa se iz njihovog fodera u folderu cargo dokumenti u ws zameniti
                            broj leta, datum, noseci pmc oznaku, tezina ja 113, promeniti ukupnu tezinu, proemniti
                            content u X ako je oprema, promeniti remarks "empty pallet stack", isprazniti ld2 tabelu, u
                            tabeli empty pallet stacks upisati pmcove oznake.</li>
                        <li class="list-group-item">u polju prepared by potpisati svoje ime</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection