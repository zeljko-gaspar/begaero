@extends('layouts.main')

@section('title', 'IZVOZ - AirSerbia')

<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-bottom">
    <div class="container-fluid"> <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
        data-bs-target="#navbarsExample08" aria-controls="navbarsExample08" aria-expanded="false"
        aria-label="Toggle navigation"> <span class="navbar-toggler-icon"></span> </button>
        <div class="collapse navbar-collapse justify-content-md-center" id="navbarsExample08">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="#export-as-doc-procedures-table">Dokumentacija tabela</a>
                </li>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#accordionCargoDeclarationContainer">Prijavljivanje robe</a>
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
        <h1 class="display-6 text-center">IZVOZ - AirSerbia</h1>
    </div>
</div>
<div class="container-fluid shadow mb-5">
    <div class="row">
        <div class="responsive-table-wrap">
            <div class="responsive-table vh-50">
                <table id="export-as-doc-procedures-table" class="table text-center table-bordered table-striped vh-50">
                    <thead>
                        <tr>
                            <th class="text-start">DESTINACIJE</th>
                            <th>PRIPRIPREMA<br>DOKUMENTACIJE</th>
                            <th>REGISTRATOR</th>
                            <th>KOS</th>
                            <th>CARINA</th>
                            <th>KOVERTA</th>
                            <th>NA KOVERTI</th>
                            <th>ŠEF SMENE</th>
                            <th>PIR</th>
                            <th>ULD</th>
                            <th>LETOVI</th>
                            <th>Napomene</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($procedures as $p)
                        <tr>
                            <th scope="row" class="text-start">{{ $p->destination }}</th>
                            <td>{!! $p->doc_prepare !!}</td>
                            <td>{!! $p->binder !!}</td>
                            <td>{!! $p->kos !!}</td>
                            <td>{!! $p->customs !!}</td>
                            <td>{!! $p->envelope !!}</td>
                            <td>{!! $p->above_envelope !!}</td>
                            <td>{!! $p->coordinator !!}</td>
                            <td>{!! $p->pir !!}</td>
                            <td>{!! $p->uld !!}</td>
                            <td>{!! $p->flights !!}</td>
                            <td>{!! $p->notes !!}</td>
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
                                        I Cargo spot (I Acceptance - prihvat robe na let)
                                    </button>
                                </h4>
                                <div id="collapseNotoc" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc001">
                                            <label class="form-check-label" for="checkNotoc001">export cargo
                                                acceptance</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc002">
                                            <label class="form-check-label" for="checkNotoc002">add</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc003">
                                            <label class="form-check-label" for="checkNotoc003">ukucati awb
                                                /enter</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc004">
                                            <label class="form-check-label" for="checkNotoc004">štiklirati chekboxove
                                                docs, goods i rcs</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc005">
                                            <label class="form-check-label" for="checkNotoc005">proveriti količine i
                                                težine</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc006">
                                            <label class="form-check-label" for="checkNotoc006">ukucati datum i vreme
                                                ("0" je za današnji datum i za trenutno vreme)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc007">
                                            <label class="form-check-label" for="checkNotoc007">u lokaciji ukucati
                                                lokaciju sa #, npr #G</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc008">
                                            <label class="form-check-label" for="checkNotoc008">u customs ukucati "x", a
                                                ako je destinacija Evropska unija, onda "t1" </label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc009">
                                            <label class="form-check-label" for="checkNotoc009">u polja za xray, ukucati
                                                "y" i štiklirati</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc010">
                                            <label class="form-check-label" for="checkNotoc010">u polju remarks u kucati
                                                sxc kodove. ako je obična roba onda "spx" </label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc011">
                                            <label class="form-check-label" for="checkNotoc011">u polju manifest remark
                                                ukucati carinsko razduzenje + poziciju robe u magacinu, npr:
                                                SD/1141/2025/1383012 G</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc012">
                                            <label class="form-check-label" for="checkNotoc012">ok</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc013">
                                            <label class="form-check-label" for="checkNotoc013">klik na awb za sledeći
                                                korak</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseCustomsClearance" aria-expanded="false"
                                        aria-controls="collapseCustomsClearance">
                                        II Charges - Naplata
                                    </button>
                                </h4>
                                <div id="collapseCustomsClearance" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkCustomsClearance001">
                                            <label class="form-check-label" for="checkCustomsClearance001">export cargo
                                                acceptance</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkCustomsClearance002">
                                            <label class="form-check-label" for="checkCustomsClearance002">kliknuti na
                                                awb</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkCustomsClearance003">
                                            <label class="form-check-label" for="checkCustomsClearance003">edit</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkCustomsClearance004">
                                            <label class="form-check-label" for="checkCustomsClearance004">proveriti
                                                datume</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkCustomsClearance004">
                                            <label class="form-check-label" for="checkCustomsClearance004">proveriti
                                                primaoca (conseegne)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkCustomsClearance004">
                                            <label class="form-check-label" for="checkCustomsClearance004">moraju da se
                                                poklapaju troskovi sa troskovima koji stoje na tovarnom
                                                listu</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkCustomsClearance005">
                                            <label class="form-check-label" for="checkCustomsClearance005">charges (mora
                                                da stoji PP)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkCustomsClearance006">
                                            <label class="form-check-label" for="checkCustomsClearance006">uporediti
                                                cifre na tovarnjaku i u cargo spotu</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkCustomsClearance007">
                                            <label class="form-check-label" for="checkCustomsClearance007">kada je
                                                consolidacija - haus mora da je u cargo spotu ispisan crnim slovima
                                                (haus je uvek NC)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkCustomsClearance008">
                                            <label class="form-check-label"
                                                for="checkCustomsClearance008">ok/enter/ok</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkCustomsClearance008">
                                            <label class="form-check-label" for="checkCustomsClearance008">exit
                                                screen</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkCustomsClearance009">
                                            <label class="form-check-label" for="checkCustomsClearance009">*ako se menja
                                                nesto u naplati, stiska se "Cancel" da bi se prihvatile izmene.</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseCreateULD" aria-expanded="false"
                                        aria-controls="collapseCreateULD">
                                        III Pre manifest
                                    </button>
                                </h4>
                                <div id="collapseCreateULD" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCreateULD001">
                                            <label class="form-check-label" for="checkCreateULD001">flight
                                                export</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCreateULD002">
                                            <label class="form-check-label" for="checkCreateULD002">add</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCreateULD003">
                                            <label class="form-check-label" for="checkCreateULD003">flight date. ukucati
                                                samo broj za dan u tekucem mesecu. ako zelimo datum iz nekog drugog
                                                meseca onda pisemo dan+mesec, npr 1209</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCreateULD004">
                                            <label class="form-check-label" for="checkCreateULD004">ukucati u carrier
                                                "ju"</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCreateULD005">
                                            <label class="form-check-label" for="checkCreateULD005">popuniti broj
                                                leta</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCreateULD006">
                                            <label class="form-check-label" for="checkCreateULD006">pre manifest</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCreateULD007">
                                            <label class="form-check-label" for="checkCreateULD007">kliknuti 2x na
                                                prazno polje u koloni new status. treba da se status promeni u
                                                pre</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCreateULD008">
                                            <label class="form-check-label" for="checkCreateULD008">commit print
                                                /ok</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCreateULD009">
                                            <label class="form-check-label" for="checkCreateULD009">oznaciti robu /view
                                                report</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCreateULD010">
                                            <label class="form-check-label" for="checkCreateULD010">odstampati pre
                                                manifest</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseAddShip" aria-expanded="false"
                                        aria-controls="collapseAddShip">
                                        IV Manifestiranje
                                    </button>
                                </h4>
                                <div id="collapseAddShip" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip001">
                                            <label class="form-check-label" for="checkAddShip001">a) ubacivanje uld
                                                opreme</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip002">
                                            <label class="form-check-label" for="checkAddShip002">flight export</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip003">
                                            <label class="form-check-label" for="checkAddShip003">datum</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip004">
                                            <label class="form-check-label" for="checkAddShip004">broj leta /
                                                enter</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip005">
                                            <label class="form-check-label" for="checkAddShip005">uld assigment
                                                (tab)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip006">
                                            <label class="form-check-label" for="checkAddShip006">add</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip007">
                                            <label class="form-check-label" for="checkAddShip007">ubaciti pmc na koji se
                                                spakovala roba</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip008">
                                            <label class="form-check-label" for="checkAddShip008">release dugme</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip009">
                                            <label class="form-check-label" for="checkAddShip009">assign to "ju500". sa
                                                desne strane pored pmc treba da se iz minusa prebaci u plus</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip010">
                                            <label class="form-check-label" for="checkAddShip010">b) raspored robe po
                                                uld</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip010">
                                            <label class="form-check-label" for="checkAddShip010">flight export</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip010">
                                            <label class="form-check-label" for="checkAddShip010">load uld (gore je
                                                roba, dole je uld)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip010">
                                            <label class="form-check-label" for="checkAddShip010">odabrati uld
                                                (selektovati u donjem delu prozora)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip010">
                                            <label class="form-check-label" for="checkAddShip010">zatim kliknuti na robu
                                                koja pripada tom uldu u koloni new uld (status je man)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip010">
                                            <label class="form-check-label" for="checkAddShip010">commit print/
                                                ok</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip010">
                                            <label class="form-check-label" for="checkAddShip010">prints</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip010">
                                            <label class="form-check-label" for="checkAddShip010">manifest by
                                                destination / ok</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip010">
                                            <label class="form-check-label" for="checkAddShip010">stampati u 11
                                                primeraka. ako ima poste onda u 14x</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip010">
                                            <label class="form-check-label" for="checkAddShip010">*bulk je rastresiti
                                                roba i pise se broj komada, uld se ne pise koliko ima komada
                                                (PCS)</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseAddShip" aria-expanded="false"
                                        aria-controls="collapseAddShip">
                                        V SABRA - Ubacivanje kilaze za Locid
                                    </button>
                                </h4>
                                <div id="collapseAddShip" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip001">
                                            <label class="form-check-label" for="checkAddShip001">ulogovati se</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip002">
                                            <label class="form-check-label" for="checkAddShip002">broj leta naci</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip003">
                                            <label class="form-check-label" for="checkAddShip003">kliknuti na broj
                                                leta</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip004">
                                            <label class="form-check-label" for="checkAddShip004">dead load</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip005">
                                            <label class="form-check-label" for="checkAddShip005">new item</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip006">
                                            <label class="form-check-label" for="checkAddShip006">pmc/tab/broj
                                                leta/tab/ju/tab/c/tab/120/tab/kilaza</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip007">
                                            <label class="form-check-label" for="checkAddShip007">save</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip008">
                                            <label class="form-check-label" for="checkAddShip008">prepisati podatke u
                                                statement iz sabre</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseCloseULDCargo" aria-expanded="false"
                                        aria-controls="collapseCloseULDCargo">
                                        VI Izrada Weight Statementa
                                    </button>
                                </h4>
                                <div id="collapseCloseULDCargo" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCloseULDCargo001">
                                            <label class="form-check-label" for="checkCloseULDCargo001">station:
                                                npr.beg</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCloseULDCargo002">
                                            <label class="form-check-label" for="checkCloseULDCargo002">flight no:
                                                npr.ju506</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCloseULDCargo003">
                                            <label class="form-check-label" for="checkCloseULDCargo003">date:</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCloseULDCargo004">
                                            <label class="form-check-label" for="checkCloseULDCargo004">iata uld code
                                                pmc:</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCloseULDCargo005">
                                            <label class="form-check-label" for="checkCloseULDCargo005">gross weight
                                                kg:</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCloseULDCargo006">
                                            <label class="form-check-label" for="checkCloseULDCargo006">weight
                                                kg:</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCloseULDCargo007">
                                            <label class="form-check-label" for="checkCloseULDCargo007">station of
                                                unloading:</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCloseULDCargo008">
                                            <label class="form-check-label" for="checkCloseULDCargo008">remarks shc:
                                                (samo shc kodivi koji su bitni)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCloseULDCargo009">
                                            <label class="form-check-label"
                                                for="checkCloseULDCargo009">signature:</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCloseULDCargo010">
                                            <label class="form-check-label" for="checkCloseULDCargo010">totals:</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCloseULDCargo010">
                                            <label class="form-check-label" for="checkCloseULDCargo010">kopirati u 5x
                                                primeraka</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapsePrintManifestCargo" aria-expanded="false"
                                        aria-controls="collapsePrintManifestCargo">
                                        VII Koporanje dokumentacije
                                    </button>
                                </h4>
                                <div id="collapsePrintManifestCargo" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkPrintManifestCargo001">
                                            <label class="form-check-label" for="checkPrintManifestCargo001">*kopira se
                                                dokumentacija sledecih dokumenata koje ostaju za nas: </label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkPrintManifestCargo002">
                                            <label class="form-check-label" for="checkPrintManifestCargo002">manifest
                                                11x + 3x ako ima posta</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkPrintManifestCargo002">
                                            <label class="form-check-label" for="checkPrintManifestCargo002">master
                                                2x</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkPrintManifestCargo002">
                                            <label class="form-check-label"
                                                for="checkPrintManifestCargo002">haus</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkPrintManifestCargo002">
                                            <label class="form-check-label" for="checkPrintManifestCargo002">weight
                                                statement 6x</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkPrintManifestCargo002">
                                            <label class="form-check-label" for="checkPrintManifestCargo002">tsa
                                                nas</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkPrintManifestCargo002">
                                            <label class="form-check-label" for="checkPrintManifestCargo002">tsa
                                                dolazni</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkPrintManifestCargo002">
                                            <label class="form-check-label" for="checkPrintManifestCargo002">jemen
                                                dokument</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkPrintManifestCargo002">
                                            <label class="form-check-label"
                                                for="checkPrintManifestCargo002">maas</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapsePrintWSCargo" aria-expanded="false"
                                        aria-controls="collapsePrintWSCargo">
                                        VIII Pakovanje dokumentacije
                                    </button>
                                </h4>
                                <div id="collapsePrintWSCargo" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo001">
                                            <label class="form-check-label" for="checkPrintWSCargo001">CARINA</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo002">
                                            <label class="form-check-label" for="checkPrintWSCargo002">-manifest
                                                (CARINA)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-carinski
                                                dokumenti/sažeta deklaracija</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">KOS (braon
                                                koverta)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-manifest (pise
                                                se K)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-kopija
                                                mastera</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label"
                                                for="checkPrintWSCargo003">REGISTRATOR</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-manifest
                                                (J)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-fbl
                                                najava</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label"
                                                for="checkPrintWSCargo003">-premanifest</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-haus
                                                (kopija)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-haus manifest
                                                (kopija)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-weight statement
                                                (kopija)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-tovarni listovi
                                                (kopije)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-tsa nas
                                                (kopija)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-tsa
                                                dolazni (kopija)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-jemen
                                                dokument (kopija)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-maas (ako je
                                                tranzit)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-NOTOC (ako ima -
                                                kopija)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">KOVERTA</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-sva ostala
                                                original dokumenta</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-manifest 3x u
                                                kovertu</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">ZA
                                                KOVERTU</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-4x
                                                manifest</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-6x weight
                                                statement</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-carinski
                                                papiri</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-gate pass
                                                2x</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-NOTOC
                                                2x (ako ima)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">TAG</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-zakaciti na PMC
                                                sa strane gde je ruda</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">GATEPASS</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-2x
                                                odstampati</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">PIR</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-original naseg
                                                tsa</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-kopija dolaznog
                                                tsa</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">*ws se popunjava
                                                i kopira u 6x (popunjavaju se 9 polja)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">*teg (popunjavaju
                                                se 7 polja na prvoj strani, I popunjavaju se 4 polja na drugosj strani +
                                                awb brojevi)</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapsePrintNotoc" aria-expanded="false"
                                        aria-controls="collapsePrintNotoc">
                                        IX Notoc (punjava se ručno)
                                    </button>
                                </h4>
                                <div id="collapsePrintNotoc" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintNotoc001">
                                            <label class="form-check-label" for="checkPrintNotoc001">station of
                                                loading</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintNotoc002">
                                            <label class="form-check-label" for="checkPrintNotoc002">flight
                                                number</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintNotoc003">
                                            <label class="form-check-label" for="checkPrintNotoc003">date</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintNotoc004">
                                            <label class="form-check-label" for="checkPrintNotoc004">aircraft
                                                registration</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintNotoc005">
                                            <label class="form-check-label" for="checkPrintNotoc005">prepared by</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintNotoc006">
                                            <label class="form-check-label" for="checkPrintNotoc006">station of
                                                loading</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintNotoc007">
                                            <label class="form-check-label" for="checkPrintNotoc007">other special
                                                load</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintNotoc008">
                                            <label class="form-check-label" for="checkPrintNotoc008">destinacija</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintNotoc009">
                                            <label class="form-check-label" for="checkPrintNotoc009">awb</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintNotoc010">
                                            <label class="form-check-label" for="checkPrintNotoc010">contests</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintNotoc011">
                                            <label class="form-check-label" for="checkPrintNotoc011">kolicina</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintNotoc012">
                                            <label class="form-check-label" for="checkPrintNotoc012">tezina</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintNotoc013">
                                            <label class="form-check-label" for="checkPrintNotoc013">spx</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintNotoc014">
                                            <label class="form-check-label" for="checkPrintNotoc014">print 3x za special
                                                load (ako je dg
                                                onda 4x)</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapsePrintTagCargo" aria-expanded="false"
                                        aria-controls="collapsePrintTagCargo">
                                        X Popunjavanje tegova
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
                                                dzep od ULD-a. na pmc se stavlja sa sire strane pmca</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseGatePassCargo" aria-expanded="false"
                                        aria-controls="collapseGatePassCargo">
                                        XI Gate pass (uradiiti i otpusivanje kante)
                                    </button>
                                </h4>
                                <div id="collapseGatePassCargo" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkGatePassCargo001">
                                            <label class="form-check-label" for="checkGatePassCargo001"></label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkGatePassCargo002">
                                            <label class="form-check-label" for="checkGatePassCargo002">awb detail
                                                (proveri da li je ubacena carina)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkGatePassCargo003">
                                            <label class="form-check-label" for="checkGatePassCargo003">create
                                                manifest</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkGatePassCargo004">
                                            <label class="form-check-label" for="checkGatePassCargo004">uci u
                                                bulk</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkGatePassCargo005">
                                            <label class="form-check-label" for="checkGatePassCargo005">ukucati k000
                                                123(obicno broj leta)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkGatePassCargo006">
                                            <label class="form-check-label" for="checkGatePassCargo006">dodati
                                                robu</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkGatePassCargo007">
                                            <label class="form-check-label" for="checkGatePassCargo007">zatvoriti
                                                let</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkGatePassCargo008">
                                            <label class="form-check-label" for="checkGatePassCargo008">ukucati samo
                                                kolicinu sa manifesta</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkGatePassCargo009">
                                            <label class="form-check-label" for="checkGatePassCargo009">close</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkGatePassCargo010">
                                            <label class="form-check-label" for="checkGatePassCargo010">ok</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkGatePassCargo011">
                                            <label class="form-check-label" for="checkGatePassCargo011">flight build
                                                (kreiranje gate pass)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkGatePassCargo012">
                                            <label class="form-check-label" for="checkGatePassCargo012">selektuj
                                                sve</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkGatePassCargo013">
                                            <label class="form-check-label" for="checkGatePassCargo013">generate
                                                gatepase</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkGatePassCargo014">
                                            <label class="form-check-label" for="checkGatePassCargo014">stampanje
                                                2x</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkGatePassCargo015">
                                            <label class="form-check-label" for="checkGatePassCargo015">save and
                                                close</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkGatePassCargo016">
                                            <label class="form-check-label" for="checkGatePassCargo016">export</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkGatePassCargo017">
                                            <label class="form-check-label" for="checkGatePassCargo017">gatepass</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkGatePassCargo018">
                                            <label class="form-check-label" for="checkGatePassCargo018">broj
                                                leta</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkGatePassCargo019">
                                            <label class="form-check-label" for="checkGatePassCargo019">obeleziti
                                                bulk</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkGatePassCargo020">
                                            <label class="form-check-label" for="checkGatePassCargo020">release</label>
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
                        <h5 class="card-title text-center">PROCEDURA KOD PRIJAVE LETA</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-Pročitati se mejlove koji imaju fbl u poruci.</li>
                        <li class="list-group-item">-Odštampati najave</li>
                        <li class="list-group-item">-Ispisati na papiru letove koji idu za taj dan u formi: broj leta,
                            vrsta posiljke (roba/pošte), uld na koji se pakuje (bul, uld), awb, količine i težine i
                            preneti te informacije
                            osobi iz Gate
                            passa.</li>
                        <li class="list-group-item">Pronaći tovarnjake.</li>
                        <li class="list-group-item">Proveriti tovarnjake u soški gde su tranziti</li>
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
                        <h5 class="card-title text-center">Letovi koji se spremaju nocu</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">ju500 - new york (amerika)</li>
                        <li class="list-group-item">ju506 - cikago (amerika)</li>
                        <li class="list-group-item">ju986 - pvg (kinez)</li>
                        <li class="list-group-item">ju988 - can (kinez)</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="row mb-5">
            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title text-center">CARGO SPOT - najave</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">Ulogovati se preko linka:
                            https://cargospot-web.cscloud.champ.aero/ju-prod-mt/?args={%22m%22:%22C%22}</li>
                        <li class="list-group-item">Booking</li>
                        <li class="list-group-item">Availability</li>
                        <li class="list-group-item">Dest: (ukucati zeljenu destinaciju)</li>
                        <li class="list-group-item">Show flights</li>
                        <li class="list-group-item">Show/Refresh Shipments cekirati</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="row mb-5">
            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title text-center">Obaveze u nocnoj smeni</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">ketering</li>
                        <li class="list-group-item">gatepass</li>
                        <li class="list-group-item">depovi</li>
                        <li class="list-group-item">sabra</li>
                        <li class="list-group-item">hitna izdavanja</li>
                        <li class="list-group-item">prijem</li>
                        <li class="list-group-item">pakovanje amerike i kine</li>
                        <li class="list-group-item">stranci</li>
                        <li class="list-group-item">posta</li>
                        <li class="list-group-item">sortirnica</li>
                        <li class="list-group-item">tranziti</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="row mb-5">
            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title text-center">Stampanje tovarnjaka u cargo spotu za prijem</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">full awb</li>
                        <li class="list-group-item">query</li>
                        <li class="list-group-item">ukucati awb</li>
                        <li class="list-group-item">ok</li>
                        <li class="list-group-item">prints</li>
                        <li class="list-group-item">awb pdf print</li>
                        <li class="list-group-item">y</li>
                        <li class="list-group-item">ok</li>
                        <li class="list-group-item">stampaj</li>
                        <li class="list-group-item">exit screen</li>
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
                        <li class="list-group-item">Daske gurtne podovi i kanapi se stavljaju na balk kada su koleta
                            na
                            bulku i teža su od 100kg
                        </li>
                        <li class="list-group-item">Do 1.6m visine se pakuje roba na uldeu u izvozu</li>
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
    </div>

    <div class="container mb-5">
        <div class="row">
            <div class="bd-example-snippet bd-code-snippet">
                <div class="bd-example m-0 border-0">
                    <div class="card-body">
                        <h5 class="card-title text-center">Statusi leta:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-fbl</li>
                        <li class="list-group-item">-acc</li>
                        <li class="list-group-item">-pre manifest</li>
                        <li class="list-group-item">-manifestv</li>
                        <li class="list-group-item">-dep</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="container mb-5">
        <div class="row">
            <div class="bd-example-snippet bd-code-snippet">
                <div class="bd-example m-0 border-0">
                    <div class="card-body">
                        <h5 class="card-title text-center">Pustanje depa</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-u redu letenja proverimo letove koji imaju status "departure"</li>
                        <li class="list-group-item">-cargo spot</li>
                        <li class="list-group-item">-export manifest</li>
                        <li class="list-group-item">-query</li>
                        <li class="list-group-item">-datum</li>
                        <li class="list-group-item">-let</li>
                        <li class="list-group-item">-set departure</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="container mb-5">
        <div class="row">
            <div class="bd-example-snippet bd-code-snippet">
                <div class="bd-example m-0 border-0">
                    <div class="card-body">
                        <h5 class="card-title text-center">izdizanje na pmcu:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">kada se radi izdizanje, dodaje se 100kg. ide 5paleta, i devet dasaka
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="container mb-5">
        <div class="row">
            <div class="bd-example-snippet bd-code-snippet">
                <div class="bd-example m-0 border-0">
                    <div class="card-body">
                        <h5 class="card-title text-center">tsa:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">popunjava se iz pdfa na kompu</li>
                        <li class="list-group-item">popuniti awb, destinacije i datum</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="container mb-5">
        <div class="row">
            <div class="bd-example-snippet bd-code-snippet">
                <div class="bd-example m-0 border-0">
                    <div class="card-body">
                        <h5 class="card-title text-center">kada je parcijala a salje se ceo broj:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">remarks SD/11410/2025/14796/01, 14731/03 G</li>
                        <li class="list-group-item">parcijala se nikad ne salje ako je sva roba nije u magacinu i ako je
                            mali broj koleta, odnosno sitna roba ne trreba da se salje kao parcijal. ako je sva roba u
                            magacinu, moze se slati </li>
                        <li class="list-group-item">kao parcijala:</li>
                        <li class="list-group-item">-ako nema mesta na letu</li>
                        <li class="list-group-item">-ako booking tako odredi</li>
                        <li class="list-group-item">-ako je roba stigla kao parcijala a salje se komplet moze se staviti
                            na jedan accept</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="container mb-5">
        <div class="row">
            <div class="bd-example-snippet bd-code-snippet">
                <div class="bd-example m-0 border-0">
                    <div class="card-body">
                        <h5 class="card-title text-center">Štampanje fbl poruke</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-cargo spot</li>
                        <li class="list-group-item">-flight export</li>
                        <li class="list-group-item">-flight date</li>
                        <li class="list-group-item">-carier ju</li>
                        <li class="list-group-item">-flight number 506</li>
                        <li class="list-group-item">-show message</li>
                        <li class="list-group-item">-print</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="container mb-5">
        <div class="row">
            <div class="bd-example-snippet bd-code-snippet">
                <div class="bd-example m-0 border-0">
                    <div class="card-body">
                        <h5 class="card-title text-center">Kada nesto nije uredu sa fwb</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-ispraviti to sto nedostaje</li>
                        <li class="list-group-item">-flight export</li>
                        <li class="list-group-item">-send message</li>
                        <li class="list-group-item">-fbl/fhl send all</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="container mb-5">
        <div class="row">
            <div class="bd-example-snippet bd-code-snippet">
                <div class="bd-example m-0 border-0">
                    <div class="card-body">
                        <h5 class="card-title text-center">Air Serbia procedura:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-sa mejlla se istampaju najave ili iz Sabre</li>
                        <li class="list-group-item">-u cargo spotu se uradi manifest</li>
                        <li class="list-group-item">-u sabri se popune podaci za load control</li>
                        <li class="list-group-item">-u kaletu se radi gatepass</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="container mb-5">
        <div class="row">
            <div class="bd-example-snippet bd-code-snippet">
                <div class="bd-example m-0 border-0">
                    <div class="card-body">
                        <h5 class="card-title text-center">Air Serbia Amerika napomene:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-pogledati da li su svi tovarnjaci tu</li>
                        <li class="list-group-item">-moraju da imaju carinski dokumeni i tsa ako se salje roba za
                            ameriku</li>
                        <li class="list-group-item">-pronaci robu i utovariti u uld</li>
                        <li class="list-group-item">-popisati pmceove i robu koja se nalazi na njima</li>
                        <li class="list-group-item">-svaki bulk mora da ima poseban let
                            dg ide poseban red</li>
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
                        <h5 class="card-title">provera da li je roba prosla skener</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">export</li>
                        <li class="list-group-item">security accetance</li>
                        <li class="list-group-item">detail</li>
                        <li class="list-group-item">ukucati broj</li>
                        <li class="list-group-item">search</li>
                        <li class="list-group-item">screening
                            details treba da je 100% (ako nije onda mora da se provuce kroz rengen)</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">procedura prijavljivanja robe</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">odstampati iz mejla fbl najave</li>
                        <li class="list-group-item">naci tovarnjake koji se nalaze u svojim soskama(preledati cantra na
                            vrhu. tu su tovarnjaci koji nisu prosi rengen)</li>
                        <li class="list-group-item">ako roba nije prosla kroz rengen, provuci je</li>
                        <li class="list-group-item">spakovati na bulk robu</li>
                        <li class="list-group-item">uraditi gatepass kroz kale. razduziti uld opremu</li>
                        <li class="list-group-item">uraditi manifest kroz cargo spot</li>
                        <li class="list-group-item">export cargo exp.</li>
                        <li class="list-group-item">query</li>
                        <li class="list-group-item">awb - tovarni</li>
                        <li class="list-group-item">add - ako nece kliknuti na awb</li>
                        <li class="list-group-item">upisati broj koleta i tezinu</li>
                        <li class="list-group-item">upisati u datum "0" za danasnji datum</li>
                        <li class="list-group-item">upisati u vreme "0" za trenutno vreme</li>
                        <li class="list-group-item">xray</li>
                        <li class="list-group-item">manifest rem/carinska</li>
                        <li class="list-group-item">sd/carina/sazeta/naimenovanje</li>
                        <li class="list-group-item">ok</li>
                        <li class="list-group-item">klikni na awb</li>
                        <li class="list-group-item">exit screen</li>
                        <li class="list-group-item">export manifest</li>
                        <li class="list-group-item">query</li>
                        <li class="list-group-item">"0" za danasnji datum</li>
                        <li class="list-group-item">broj leta</li>
                        <li class="list-group-item">pre manifest</li>
                        <li class="list-group-item">acc (spreno za manifestiranje)</li>
                        <li class="list-group-item">kliknuti nekoliko puta pre manifest</li>
                        <li class="list-group-item">commit print</li>
                        <li class="list-group-item">load uld</li>
                        <li class="list-group-item">kliknuti 2x manifest</li>
                        <li class="list-group-item">commit print</li>
                        <li class="list-group-item">ok</li>
                        <li class="list-group-item">print</li>
                        <li class="list-group-item">manifest by destination</li>
                        <li class="list-group-item">ok</li>
                        <li class="list-group-item">stampati 11x</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">a.t.a. karnet 3x</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-carina original</li>
                        <li class="list-group-item">-registrator kopija</li>
                        <li class="list-group-item">-koverta kopija</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">aceace (umesto carinskog razduzenja/sažete deklaracije)</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">kopirati dolazni manifest</li>
                        <li class="list-group-item">nas manifest</li>
                        <li class="list-group-item">tovarni listove</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Cargo spot - naplata</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">kada nema koda za naplatu, moze biti da nema za agenta ili za
                            carrier.</li>
                        <li class="list-group-item">-ako fali za agenta stavlja se "MOA".</li>
                        <li class="list-group-item">-ako nema za carrier stavlja se "MOC".</li>
                        <li class="list-group-item">*zadnje slovo odredjuje da li je carrier ili agent</li>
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
                        <li class="list-group-item">*kad je tranzit ne mora da bude permited. dovoljno je da prodje samo
                            screening</li>
                        <li class="list-group-item">
                            kada se ubabace tovarnjaci, i status leta dobije acc, vise se ne moze vracati status na fbl.
                        </li>
                        <li class="list-group-item">do 10:15 ujutru (London), dnevna smena pakuje jutarnje letove. nocna
                            smena
                            radi velike letove :kina i amerika</li>
                        <li class="list-group-item">Sabra - stampati fbl poruke kao najavu</li>
                        <li class="list-group-item">cargo spot - show message - kada zelimo da prikazemo fbl poruku koju
                            smo poslali</li>
                        <li class="list-group-item">Proveriti da li su tu tovarni listovi u sosci i da li imaju carinsko
                            razduzenje. ako nema tovarnih proveriti u tranzitima. ako nema carinskog razduzenja, skida
                            se roba sa leta. staviti + pored awb na najavi ako su tovarnjaci tu.</li>
                        <li class="list-group-item">Samo stavke koje nisu boldirane gledamo u DOP-u za Air Serbiu.</li>
                        <li class="list-group-item">Rade se samo JU letovi.</li>
                        <li class="list-group-item">Svaka kompanija ima svoju sosku za awb dokumentaciju.</li>
                        <li class="list-group-item">Tranzit je acace.</li>
                        <li class="list-group-item">Transfer je roba koja se skladisti u BGD i salje se dalje.</li>
                        <li class="list-group-item">fwb - kada nema robu</li>
                        <li class="list-group-item">ffm - salje se kada se pusta dep</li>
                        <li class="list-group-item">ako je zavrsen let, finalize u sabri, pusta se dopuna ???</li>
                        <li class="list-group-item">-eic - oznaka za opremu u sabri</li>
                        <li class="list-group-item">ako nece da se ubace svi podaci, prvo napraviti awb sa ord
                            destinacijom i popuniti kolicine, pa onda na edit</li>
                        <li class="list-group-item">kada je carainski dokument mrm: upisuje se mrn: + mrn broj</li>
                        <li class="list-group-item"></li>
                        <li class="list-group-item">AirSerbia se deli na sirokotrupne i uskotrupne avione. sirokotrupni
                            su letovi za USA i za Kinu</li>
                        <li class="list-group-item">Kada je roba sa PIR-a TSA dolazi odatle i nalazi u fioci AirSerbia
                        </li>
                        <li class="list-group-item">kina nema maas, nema tsa i jemen</li>
                        <li class="list-group-item">kad je roba stigla iz pira nema maas</li>
                        <li class="list-group-item">skidanje robe sa leta: radi se tako sto se status leta vraca - na
                            acc</li>
                        <li class="list-group-item">services roba air serbia: ako je services roba nece dati da se
                            menjaju troskovi. potrebno je da se obrise da je roba services na oba mesta</li>
                        <li class="list-group-item">5 polja se popunjavaju na tagu za ameriku</li>
                        <li class="list-group-item">10 polja se popunjava za ws za ameriku</li>
                        <li class="list-group-item">hea se ne pise u notocu za uld</li>
                        <li class="list-group-item"> dopunit: da se popuni koverta, da se popuni tag, i da se zaheta
                            dokumentacija</li>
                        <li class="list-group-item">sabre - ubacivanje poste za locid</li>
                        <li class="list-group-item">blk 0 remark 6pcs</li>
                        <li class="list-group-item">kada je parcijala prebaciti datum na najnoviji kada se salje roba
                        </li>
                        <li class="list-group-item">dokumentacija za nas se slaze u registratore</li>
                        <li class="list-group-item">faze robe(status): fbl/acc/pre/man/dep</li>
                        <li class="list-group-item">regulated agent statement -papir da je ovlaseni agent se takodje
                            kopira ako ima i dolazi kada je roba dosla sa pira od regulisanog agenta. nema ga kada je
                            roba tranzit, odnosno kada je dosla sa uvoza. kopira
                            se za nas</li>
                        <li class="list-group-item">notoc upisati ako treba u dokumentaciji, ata carnet ako ima,
                            regulated agent statement ako ima</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection