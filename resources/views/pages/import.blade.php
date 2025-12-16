@extends('layouts.main')

@section('title', 'UVOZ')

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
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-bottom">
    <div class="container-fluid"> <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarsExample08" aria-controls="navbarsExample08" aria-expanded="false"
            aria-label="Toggle navigation"> <span class="navbar-toggler-icon"></span> </button>
        <div class="collapse navbar-collapse justify-content-md-center" id="navbarsExample08">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="#accordionGoodsAcceptanceContainer">Prijavljivanje robe</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#accordionDizajnAppContainer">Dizajn app</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#accordionDumAcceptanceContainer">Dum</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#accordionPotvrdeAcceptanceContainer">Potvrde</a>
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
<main class="my-5">
    <div class="container mb-5">
        <div class="row">
            <h1 class="display-6 text-center">UVOZ</h1>
        </div>
    </div>
    <div class="container mb-5">
        <div class="row">
            <article id="accordionGoodsAcceptanceContainer">
                <h3 class="display-6 text-center mb-4">Prijavljivanje robe</h3>
                <div class="bd-example-snippet bd-code-snippet">
                    <div class="bd-example m-0 border-0">
                        <div class="accordion" id="accordionCargoDeclaration">
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseNotoc" aria-expanded="false"
                                        aria-controls="collapseNotoc">
                                        I pustanje poruke
                                    </button>
                                </h4>
                                <div id="collapseNotoc" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc001">
                                            <label class="form-check-label" for="checkNotoc001">1.confirm
                                                manifest</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc002">
                                            <label class="form-check-label" for="checkNotoc002">-imports</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc003">
                                            <label class="form-check-label" for="checkNotoc003">-pre flight</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc004">
                                            <label class="form-check-label" for="checkNotoc004">-ctrl+f ukucati
                                                let</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc005">
                                            <label class="form-check-label" for="checkNotoc005">-pronaci let i kliknuti
                                                na Y. ako nema Y onda nema poruku</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc006">
                                            <label class="form-check-label" for="checkNotoc006">-confirm
                                                manifest</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc007">
                                            <label class="form-check-label" for="checkNotoc007">2.record data</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc008">
                                            <label class="form-check-label" for="checkNotoc008">-imports</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc009">
                                            <label class="form-check-label" for="checkNotoc009">-import manifest</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc010">
                                            <label class="form-check-label" for="checkNotoc010">-unesi let</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc011">
                                            <label class="form-check-label" for="checkNotoc011">-ubaci datum /
                                                enter</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkNotoc012">
                                            <label class="form-check-label" for="checkNotoc012">-record data</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseCustomsClearance" aria-expanded="false"
                                        aria-controls="collapseCustomsClearance">
                                        II provera dokumentacije
                                    </button>
                                </h4>
                                <div id="collapseCustomsClearance" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkCustomsClearance001">
                                            <label class="form-check-label" for="checkCustomsClearance001">-tovarni list
                                                3x (master i house po 3x)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkCustomsClearance002">
                                            <label class="form-check-label" for="checkCustomsClearance002">-manifest 3x
                                                (za svaki ino po jos 3x)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkCustomsClearance003">
                                            <label class="form-check-label" for="checkCustomsClearance003">-zapisnik
                                                4x</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseCreateULD" aria-expanded="false"
                                        aria-controls="collapseCreateULD">
                                        III redjanje dokumentacije
                                    </button>
                                </h4>
                                <div id="collapseCreateULD" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCreateULD001">
                                            <label class="form-check-label" for="checkCreateULD001">-zapisnik ako ga
                                                ima</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCreateULD002">
                                            <label class="form-check-label" for="checkCreateULD002">-3x tovarna
                                                lista</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCreateULD003">
                                            <label class="form-check-label" for="checkCreateULD003">a)haus ako
                                                ima</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCreateULD004">
                                            <label class="form-check-label" for="checkCreateULD004">b)master</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCreateULD005">
                                            <label class="form-check-label" for="checkCreateULD005">*redjati po awbu
                                                koji je na imports/import manifest</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseAddShip" aria-expanded="false"
                                        aria-controls="collapseAddShip">
                                        IV stampanje cargo manifesta
                                    </button>
                                </h4>
                                <div id="collapseAddShip" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip001">
                                            <label class="form-check-label" for="checkAddShip001">-imports</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip002">
                                            <label class="form-check-label" for="checkAddShip002">-import
                                                manifest</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip003">
                                            <label class="form-check-label" for="checkAddShip003">-ukucaj let i
                                                datum</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip004">
                                            <label class="form-check-label" for="checkAddShip004">-ikonica
                                                stampaca</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip005">
                                            <label class="form-check-label" for="checkAddShip005">-import cargo
                                                manifest</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip006">
                                            <label class="form-check-label" for="checkAddShip006">-proceed</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddShip006">
                                            <label class="form-check-label" for="checkAddShip006">-stampaj 4x</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseCloseULDCargo" aria-expanded="false"
                                        aria-controls="collapseCloseULDCargo">
                                        V pravljenje housa
                                    </button>
                                </h4>
                                <div id="collapseCloseULDCargo" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCloseULDCargo001">
                                            <label class="form-check-label" for="checkCloseULDCargo001">-exports</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCloseULDCargo002">
                                            <label class="form-check-label" for="checkCloseULDCargo002">-awb
                                                detail</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCloseULDCargo002">
                                            <label class="form-check-label" for="checkCloseULDCargo002">-upisati awb
                                                /tab</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCloseULDCargo002">
                                            <label class="form-check-label" for="checkCloseULDCargo002">-air waybill
                                                /klikni</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCloseULDCargo002">
                                            <label class="form-check-label" for="checkCloseULDCargo002">-ikonica
                                                stampaca /klikni</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCloseULDCargo002">
                                            <label class="form-check-label" for="checkCloseULDCargo002">-3x odstampati
                                                samo prvu stranicu</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapsePrintManifestCargo" aria-expanded="false"
                                        aria-controls="collapsePrintManifestCargo">
                                        VI pravljenje tovarnog lista
                                    </button>
                                </h4>
                                <div id="collapsePrintManifestCargo" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkPrintManifestCargo001">
                                            <label class="form-check-label"
                                                for="checkPrintManifestCargo001">-imports</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkPrintManifestCargo002">
                                            <label class="form-check-label" for="checkPrintManifestCargo002">-awb
                                                details</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkPrintManifestCargo002">
                                            <label class="form-check-label" for="checkPrintManifestCargo002">-ukucati
                                                awb /enter</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkPrintManifestCargo002">
                                            <label class="form-check-label" for="checkPrintManifestCargo002">-ikonica
                                                stampaca</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkPrintManifestCargo002">
                                            <label class="form-check-label" for="checkPrintManifestCargo002">-awb
                                                report</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkPrintManifestCargo002">
                                            <label class="form-check-label" for="checkPrintManifestCargo002">-print awb
                                                pdf dugme u 3x</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapsePrintWSCargo" aria-expanded="false"
                                        aria-controls="collapsePrintWSCargo">
                                        VII prijavljivanje robe kolicina, tezina, spx kod, destinacija, uvoznik
                                    </button>
                                </h4>
                                <div id="collapsePrintWSCargo" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo001">
                                            <label class="form-check-label" for="checkPrintWSCargo001">-imports</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo002">
                                            <label class="form-check-label" for="checkPrintWSCargo002">-import
                                                manifest</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-ubaci
                                                let</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-ubaci
                                                datum</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-udji u uld koji
                                                je poslat (sa leve strane, otvara se novi prozor)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-popuni/proveri:
                                                sa tovarnim listom:</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-kolicina</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-tezina</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label"
                                                for="checkPrintWSCargo003">-destinacija</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-uvoznik
                                                (consignee)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-spx
                                                oznake</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">-close</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSCargo003">
                                            <label class="form-check-label" for="checkPrintWSCargo003">*proveriti i na
                                                hausu podatke</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapsePrintNotoc" aria-expanded="false"
                                        aria-controls="collapsePrintNotoc">
                                        VIII prevod
                                    </button>
                                </h4>
                                <div id="collapsePrintNotoc" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintNotoc001">
                                            <label class="form-check-label" for="checkPrintNotoc001">-imports</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintNotoc002">
                                            <label class="form-check-label" for="checkPrintNotoc002">-import
                                                manifest</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintNotoc003">
                                            <label class="form-check-label" for="checkPrintNotoc003">-more</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintNotoc003">
                                            <label class="form-check-label" for="checkPrintNotoc003">-draft
                                                manifest</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintNotoc003">
                                            <label class="form-check-label" for="checkPrintNotoc003">-upisi broj
                                                leta</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintNotoc003">
                                            <label class="form-check-label" for="checkPrintNotoc003">-opt info (prosiri
                                                se polje)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintNotoc003">
                                            <label class="form-check-label" for="checkPrintNotoc003">-upisi
                                                prevod</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintNotoc003">
                                            <label class="form-check-label" for="checkPrintNotoc003">-save
                                                comodity</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseSendMailCargo" aria-expanded="false"
                                        aria-controls="collapseSendMailCargo">
                                        IX ubacivanje pozicija
                                    </button>
                                </h4>
                                <div id="collapseSendMailCargo" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkSendMailCargo001">
                                            <label class="form-check-label" for="checkSendMailCargo001">-imports</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkSendMailCargo001">
                                            <label class="form-check-label" for="checkSendMailCargo001">-import
                                                manifest</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkSendMailCargo001">
                                            <label class="form-check-label" for="checkSendMailCargo001">-warehouse
                                                location</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkSendMailCargo001">
                                            <label class="form-check-label" for="checkSendMailCargo001">-ubaci
                                                lokaciju</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkSendMailCargo001">
                                            <label class="form-check-label" for="checkSendMailCargo001">-ubaci
                                                kolicinu</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkSendMailCargo001">
                                            <label class="form-check-label" for="checkSendMailCargo001">-save</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapsePrintTagCargo" aria-expanded="false"
                                        aria-controls="collapsePrintTagCargo">
                                        X zapisnik
                                    </button>
                                </h4>
                                <div id="collapsePrintTagCargo" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintTagCargo001">
                                            <label class="form-check-label" for="checkPrintTagCargo001">-imports</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintTagCargo001">
                                            <label class="form-check-label" for="checkPrintTagCargo001">-import
                                                manifest</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintTagCargo001">
                                            <label class="form-check-label" for="checkPrintTagCargo001">-ubaciti
                                                let</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintTagCargo001">
                                            <label class="form-check-label" for="checkPrintTagCargo001">-ubaciti
                                                datum</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintTagCargo001">
                                            <label class="form-check-label" for="checkPrintTagCargo001">-enter</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintTagCargo001">
                                            <label class="form-check-label" for="checkPrintTagCargo001">-selektovati awb
                                                za koji radimo zapisnik</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintTagCargo001">
                                            <label class="form-check-label" for="checkPrintTagCargo001">-damage
                                                button</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintTagCargo001">
                                            <label class="form-check-label" for="checkPrintTagCargo001">-odabrati awb za
                                                koji se radi zapisnik</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintTagCargo001">
                                            <label class="form-check-label" for="checkPrintTagCargo001">-ako ima haus
                                                izabrati haus</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintTagCargo001">
                                            <label class="form-check-label" for="checkPrintTagCargo001">-odabrati
                                                damage/partial u zavisnosti od potrebe</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintTagCargo001">
                                            <label class="form-check-label" for="checkPrintTagCargo001">-obrisati "total
                                                wa as per actual check"</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintTagCargo001">
                                            <label class="form-check-label" for="checkPrintTagCargo001">-checkin</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintTagCargo001">
                                            <label class="form-check-label" for="checkPrintTagCargo001">-21 napisati na
                                                srpskom napomenu-23 ime i prezime ko vodi zapisik popniti
                                            </label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintTagCargo001">
                                            <label class="form-check-label" for="checkPrintTagCargo001">-popuniti ostala
                                                dva polja sa crticama</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintTagCargo001">
                                            <label class="form-check-label" for="checkPrintTagCargo001">-stampati u 3
                                                primerka</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintTagCargo001">
                                            <label class="form-check-label" for="checkPrintTagCargo001">-izabrati
                                                stampac xerox follow me</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintTagCargo001">
                                            <label class="form-check-label"
                                                for="checkPrintTagCargo001">-pecatirati</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintTagCargo001">
                                            <label class="form-check-label" for="checkPrintTagCargo001">*zapisnik se
                                                radi posle prevoda da ne bi ostao engleski</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintTagCargo001">
                                            <label class="form-check-label" for="checkPrintTagCargo001">---</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintTagCargo001">
                                            <label class="form-check-label" for="checkPrintTagCargo001">-*zapisnike se
                                                pise ako je:</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintTagCargo001">
                                            <label class="form-check-label" for="checkPrintTagCargo001">-ima neslaganja
                                                sa tezinom vise od 1kg</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintTagCargo001">
                                            <label class="form-check-label"
                                                for="checkPrintTagCargo001">-parcijala</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintTagCargo001">
                                            <label class="form-check-label" for="checkPrintTagCargo001">-fali roba (meri
                                                se sva roba sa istim awb)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintTagCargo001">
                                            <label class="form-check-label" for="checkPrintTagCargo001">-roba
                                                pokvasena/ostecena (zove se carina i meri se koleto)</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseGatePassCargo" aria-expanded="false"
                                        aria-controls="collapseGatePassCargo">
                                        XI break down
                                    </button>
                                </h4>
                                <div id="collapseGatePassCargo" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkGatePassCargo001">
                                            <label class="form-check-label" for="checkGatePassCargo001">-imports</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkGatePassCargo002">
                                            <label class="form-check-label" for="checkGatePassCargo002">-import
                                                manifest</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkGatePassCargo003">
                                            <label class="form-check-label" for="checkGatePassCargo003">-break
                                                down</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkGatePassCargo004">
                                            <label class="form-check-label" for="checkGatePassCargo004">-popuni datum i
                                                vreme</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkGatePassCargo004">
                                            <label class="form-check-label" for="checkGatePassCargo004">-save</label>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseReportLHOSCargo" aria-expanded="false"
                                        aria-controls="collapseReportLHOSCargo">
                                        XII finalize
                                    </button>
                                </h4>
                                <div id="collapseReportLHOSCargo" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionCargoDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkReportLHOSCargo001">
                                            <label class="form-check-label" for="checkReportLHOSCargo001">-import
                                                manifest</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkReportLHOSCargo001">
                                            <label class="form-check-label" for="checkReportLHOSCargo001">-finalize
                                                (treba da bude sve zeleno, ako nije, onda fali ili pozicija ili
                                                prevod)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkReportLHOSCargo001">
                                            <label class="form-check-label" for="checkReportLHOSCargo001">*nakon
                                                ovog koraka moze da se radi sazeta deklaracija za let</label>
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
                                            <label class="form-check-label" for="checkDOPCargo001">*upisi u dop
                                                kolicinu, tezinu, magacinski broj</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkDOPCargo001">
                                            <label class="form-check-label" for="checkDOPCargo001">*roba ttl -
                                                ukupna kolicina i tezina</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkDOPCargo001">
                                            <label class="form-check-label" for="checkDOPCargo001">*uvoz - bg roba
                                                kolicina i tezina/label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkDOPCargo001">
                                            <label class="form-check-label" for="checkDOPCargo001">*transfer -
                                                tranzitna roba kolicina i tezina</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkDOPCargo001">
                                            <label class="form-check-label" for="checkDOPCargo001">*mb - koliko ima
                                                ukupno awba i hausa za magacinski broj</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkDOPCargo001">
                                            <label class="form-check-label" for="checkDOPCargo001">*potpis za cekera
                                                i dokumentaciju</label>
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
            <article id="accordionDizajnAppContainer">
                <h3 class="display-6 text-center mb-4">DIZAJN app - sazete deklaracije</h3>
                <div class="bd-example-snippet bd-code-snippet">
                    <div class="bd-example m-0 border-0">
                        <div class="accordion" id="accordionMailDeclaration">
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseMailDeclaration" aria-expanded="false"
                                        aria-controls="collapseMailDeclaration">
                                        I logovanje
                                    </button>
                                </h4>
                                <div id="collapseMailDeclaration" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionMailDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkMailDeclaration001">
                                            <label class="form-check-label" for="checkMailDeclaration001">izabrati
                                                bazu</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkMailDeclaration002">
                                            <label class="form-check-label" for="checkMailDeclaration002">vule =>
                                                1</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkMailDeclaration003">
                                            <label class="form-check-label" for="checkMailDeclaration003">-SD (sazeta
                                                deklaracija)</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseAddMail" aria-expanded="false"
                                        aria-controls="collapseAddMail">
                                        II kreiranje sazete deklaracije
                                    </button>
                                </h4>
                                <div id="collapseAddMail" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionMailDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddMail001">
                                            <label class="form-check-label" for="checkAddMail001"></label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddMail002">
                                            <label class="form-check-label" for="checkAddMail002"></label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddMail003">
                                            <label class="form-check-label" for="checkAddMail003"></label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddMail004">
                                            <label class="form-check-label" for="checkAddMail004"></label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddMail005">
                                            <label class="form-check-label" for="checkAddMail005"></label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddMail006">
                                            <label class="form-check-label" for="checkAddMail006"></label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAddMail007">
                                            <label class="form-check-label" for="checkAddMail007"></label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseCloseULDMail" aria-expanded="false"
                                        aria-controls="collapseCloseULDMail">
                                        III slanje podataka na carinski server
                                    </button>
                                </h4>
                                <div id="collapseCloseULDMail" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionMailDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCloseULDMail001">
                                            <label class="form-check-label" for="checkCloseULDMail001">xml
                                                (posalji)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCloseULDMail002">
                                            <label class="form-check-label" for="checkCloseULDMail002">slanje na server
                                                RUCa</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCloseULDMail002">
                                            <label class="form-check-label" for="checkCloseULDMail002">prosledjivanje
                                                (pc)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCloseULDMail002">
                                            <label class="form-check-label" for="checkCloseULDMail002">sacekati odgovor
                                                od carinakog servera</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCloseULDMail002">
                                            <label class="form-check-label" for="checkCloseULDMail002">pin 57376/ako
                                                trazi</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCloseULDMail002">
                                            <label class="form-check-label" for="checkCloseULDMail002">ok</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkCloseULDMail002">
                                            <label class="form-check-label" for="checkCloseULDMail002">ok</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapsePrintManifestMail" aria-expanded="false"
                                        aria-controls="collapsePrintManifestMail">
                                        IV stampa sazete deklaracije
                                    </button>
                                </h4>
                                <div id="collapsePrintManifestMail" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionMailDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkPrintManifestMail001">
                                            <label class="form-check-label" for="checkPrintManifestMail001">stampaj
                                                /otvara se novi prozor</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkPrintManifestMail002">
                                            <label class="form-check-label" for="checkPrintManifestMail002">proveriti da
                                                li ima neka oznaka na kraju lista</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkPrintManifestMail002">
                                            <label class="form-check-label" for="checkPrintManifestMail002">odabrati
                                                stampac tpsovtx-890II ili tpsovtx-890II-p (stampac za sazete)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkPrintManifestMail002">
                                            <label class="form-check-label" for="checkPrintManifestMail002">staviti
                                                sazetu stampac (papir okrenut na dole i naopako)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkPrintManifestMail002">
                                            <label class="form-check-label"
                                                for="checkPrintManifestMail002">stampaj</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkPrintManifestMail002">
                                            <label class="form-check-label" for="checkPrintManifestMail002">pecatirati
                                                sva 3 primerka sazete</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkPrintManifestMail002">
                                            <label class="form-check-label" for="checkPrintManifestMail002">*ako nema
                                                oznake i ako su sve nule potrebno je promeniti na sazetoj deklaraciju u
                                                verziju 2 i ponovo poslati xml do carinskog servera</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapsePrintWSMail" aria-expanded="false"
                                        aria-controls="collapsePrintWSMail">
                                        V stampanje barcode
                                    </button>
                                </h4>
                                <div id="collapsePrintWSMail" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionMailDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSMail001">
                                            <label class="form-check-label" for="checkPrintWSMail001">barcode</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSMail002">
                                            <label class="form-check-label" for="checkPrintWSMail002">odabrati stampac
                                                xerox follow me</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintWSMail003">
                                            <label class="form-check-label" for="checkPrintWSMail003">stampaj</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseSendMailMail" aria-expanded="false"
                                        aria-controls="collapseSendMailMail">
                                        VI nalepnice
                                    </button>
                                </h4>
                                <div id="collapseSendMailMail" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionMailDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkSendMailMail001">
                                            <label class="form-check-label" for="checkSendMailMail001">dugme za
                                                nazad</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkSendMailMail001">
                                            <label class="form-check-label" for="checkSendMailMail001">nalepnice</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkSendMailMail001">
                                            <label class="form-check-label" for="checkSendMailMail001">izabrati stampac
                                                honey well pm42 levi</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkSendMailMail001">
                                            <label class="form-check-label" for="checkSendMailMail001">stampaj</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkSendMailMail001">
                                            <label class="form-check-label" for="checkSendMailMail001">zalepiti
                                                nalepnice na tovarni list u gornjem desnom uglu </label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkSendMailMail001">
                                            <label class="form-check-label" for="checkSendMailMail001">pecatirati sazetu
                                                3x i zapisnike /ako nisu</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkSendMailMail001">
                                            <label class="form-check-label" for="checkSendMailMail001">staviti na
                                                gomilu</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkSendMailMail001">
                                            <label class="form-check-label" for="checkSendMailMail001">cekirani manifest
                                                ostaviti u dop pregradu</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapsePrintTagMail" aria-expanded="false"
                                        aria-controls="collapsePrintTagMail">
                                        VII dop za let /ako nije uradjeno
                                    </button>
                                </h4>
                                <div id="collapsePrintTagMail" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionMailDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintTagMail001">
                                            <label class="form-check-label" for="checkPrintTagMail001">naci let</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintTagMail001">
                                            <label class="form-check-label" for="checkPrintTagMail001">upisati kolicinu
                                                i tezinu za import</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintTagMail001">
                                            <label class="form-check-label" for="checkPrintTagMail001">upisati kolicinu
                                                i tezinu za export</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintTagMail001">
                                            <label class="form-check-label" for="checkPrintTagMail001">upisati broj awb
                                                i hausa ukupno</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintTagMail001">
                                            <label class="form-check-label" for="checkPrintTagMail001">upisati ko je
                                                cekirao</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input" id="checkPrintTagMail001">
                                            <label class="form-check-label" for="checkPrintTagMail001">upisati ko je
                                                radio dokumentaciju</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseGatePassMail" aria-expanded="false"
                                        aria-controls="collapseGatePassMail">
                                        VIII pakovanje dokumentacije
                                    </button>
                                </h4>
                                <div id="collapseGatePassMail" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionMailDeclaration">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkcollapseGatePassMail001">
                                            <label class="form-check-label"
                                                for="checkcollapseGatePassMail001">sazeta</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkcollapseGatePassMail002">
                                            <label class="form-check-label"
                                                for="checkcollapseGatePassMail002">barcode</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkcollapseGatePassMail003">
                                            <label class="form-check-label" for="checkcollapseGatePassMail003">cargo
                                                manifest 3x</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkcollapseGatePassMail004">
                                            <label class="form-check-label" for="checkcollapseGatePassMail004">zapisnik
                                                3x za svaki awb ili haus</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkcollapseGatePassMail004">
                                            <label class="form-check-label" for="checkcollapseGatePassMail004">tovarni
                                                list 3x (haus, pa master)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkcollapseGatePassMail004">
                                            <label class="form-check-label" for="checkcollapseGatePassMail004">*kada je
                                                parcijala ostavlja se 1primerak tovarnog lista i hausa za nas i stavlja
                                                se u stalazu</label>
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
            <article id="accordionDumAcceptanceContainer">
                <h3 class="display-6 text-center mb-4">DUM</h3>
                <div class="bd-example-snippet bd-code-snippet">
                    <div class="bd-example m-0 border-0">
                        <div class="accordion" id="accordionScannerSettings">
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseScannerLH" aria-expanded="false"
                                        aria-controls="collapseScannerLH">
                                        I pravljenje leta
                                    </button>
                                </h4>
                                <div id="collapseScannerLH" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionScannerSettings">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS001">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLHOS001">masters</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS002">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLHOS002">flight</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS003">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLHOS003">new</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS004">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS004">details
                                                tab</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS005">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS005">ukucaj
                                                dum1200 (svaki sledeci let se povecava za jedan, npr 1201)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS006">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS006">napisati
                                                trc ako je doneta roba sa platforme ili a32 ako je roba sa pira (ima
                                                prethodni dokument)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS007">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS007">routing
                                                details kartica</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS008">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS008">stavljati
                                                uvek bud</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS009">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS009">stavljati
                                                uvek beg</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS010">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS010">datum
                                                prvi</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS011">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS011">vreme prvo
                                                sada</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS012">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS012">datum
                                                drugi</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS013">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS013">vreme
                                                drugo 2h manje</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS014">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS014">snimi
                                                ikonica diskete / zeleno treba da bude</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseScannerSettingsLX" aria-expanded="false"
                                        aria-controls="collapseScannerSettingsLX">
                                        II pravljenje awba /tovarnog lista
                                    </button>
                                </h4>
                                <div id="collapseScannerSettingsLX" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionScannerSettings">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX001">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLX001">imports</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX002">
                                            <label class="form-check-label" for="checkScannerSettingsLX002">import
                                                manifest</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">ukucati broj
                                                leta, npr dum1200</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX004">
                                            <label class="form-check-label" for="checkScannerSettingsLX004">ukucati
                                                datum</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX005">
                                            <label class="form-check-label" for="checkScannerSettingsLX005">uci u
                                                bulk</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX006">
                                            <label class="form-check-label" for="checkScannerSettingsLX006">ukucati
                                                mlm</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX007">
                                            <label class="form-check-label" for="checkScannerSettingsLX007">ukucati
                                                bud</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX008">
                                            <label class="form-check-label" for="checkScannerSettingsLX008">ukucati
                                                aircraft spare parts</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX009">
                                            <label class="form-check-label" for="checkScannerSettingsLX009">ukucati wizz
                                                air hungary 1762</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX010">
                                            <label class="form-check-label" for="checkScannerSettingsLX010">save (u tom
                                                koraku se ne popunjava awb kolicine i tezine)</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseScannerSettingsLX" aria-expanded="false"
                                        aria-controls="collapseScannerSettingsLX">
                                        III pustanje poruke
                                    </button>
                                </h4>
                                <div id="collapseScannerSettingsLX" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionScannerSettings">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX001">
                                            <label class="form-check-label" for="checkScannerSettingsLX001">datum sa
                                                desne strane ata</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX002">
                                            <label class="form-check-label" for="checkScannerSettingsLX002">vreme sa
                                                desne strane ata</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">record
                                                data</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseScannerSettingsLX" aria-expanded="false"
                                        aria-controls="collapseScannerSettingsLX">
                                        IV disperency
                                    </button>
                                </h4>
                                <div id="collapseScannerSettingsLX" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionScannerSettings">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX001">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLX001">imports</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX002">
                                            <label class="form-check-label" for="checkScannerSettingsLX002">import
                                                manifest</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">disperency /
                                                otvara novi tab</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">ukucati
                                                kolicinu</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">ukucati
                                                tezinu</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">save</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">ponovo
                                                disperency</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">button
                                                missing kliknuti</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">ukucati awb
                                                i c.m. nedostaju</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">save
                                                msaw</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseScannerSettingsLX" aria-expanded="false"
                                        aria-controls="collapseScannerSettingsLX">
                                        V ubacivanje kolicine i tezine
                                    </button>
                                </h4>
                                <div id="collapseScannerSettingsLX" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionScannerSettings">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX001">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLX001">imports</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX002">
                                            <label class="form-check-label" for="checkScannerSettingsLX002">awb
                                                details</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">mlm ukucati
                                                i broj awba mlm-dum...</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">uneti
                                                kolicinu</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">uneti
                                                tezinu</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">save
                                                ikonica</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseScannerSettingsLX" aria-expanded="false"
                                        aria-controls="collapseScannerSettingsLX">
                                        VI stampanje tovarnog lista
                                    </button>
                                </h4>
                                <div id="collapseScannerSettingsLX" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionScannerSettings">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX001">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLX001">imports</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX002">
                                            <label class="form-check-label" for="checkScannerSettingsLX002">awb
                                                details</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">mlm ukucati
                                                i broj awba mlm-dum...</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">ikonica
                                                stampaca</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLX003">awb-report</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">odstampati
                                                current u 3x</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseScannerSettingsLX" aria-expanded="false"
                                        aria-controls="collapseScannerSettingsLX">
                                        VII lokacije
                                    </button>
                                </h4>
                                <div id="collapseScannerSettingsLX" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionScannerSettings">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX001">
                                            <label class="form-check-label" for="checkScannerSettingsLX001">warehouse
                                                location</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX002">
                                            <label class="form-check-label" for="checkScannerSettingsLX002">ukucati broj
                                                awba mlm dum00519</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">ubaciti
                                                lokaciju</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseScannerSettingsLX" aria-expanded="false"
                                        aria-controls="collapseScannerSettingsLX">
                                        VIII zapisnik
                                    </button>
                                </h4>
                                <div id="collapseScannerSettingsLX" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionScannerSettings">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX001">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLX001">imports</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX002">
                                            <label class="form-check-label" for="checkScannerSettingsLX002">import
                                                manifest</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">ukucati broj
                                                leta dum1201</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">selektujemo
                                                awb koji lici na parcijalu</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLX003">damage</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">ostaje
                                                damage</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">brise se
                                                kolicina i tezina</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">u polju 21
                                                napisati awb i c.m. nedostaju</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">ostalo
                                                ukucati crtice</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">odstampati u
                                                3x</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseScannerSettingsLX" aria-expanded="false"
                                        aria-controls="collapseScannerSettingsLX">
                                        IX stampanje manifesta /ukoliko nema obrazca za neprispece
                                    </button>
                                </h4>
                                <div id="collapseScannerSettingsLX" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionScannerSettings">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX001">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLX001">imports</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX002">
                                            <label class="form-check-label" for="checkScannerSettingsLX002">import
                                                manifest</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">broj
                                                leta</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">ikonica
                                                stampaca</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">ikonca
                                                stampca</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLX003">manifest</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">odstampati u
                                                3x jedan ostaje kod nas</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseScannerSettingsLX" aria-expanded="false"
                                        aria-controls="collapseScannerSettingsLX">
                                        X prevod
                                    </button>
                                </h4>
                                <div id="collapseScannerSettingsLX" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionScannerSettings">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX001">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLX001">imports</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX002">
                                            <label class="form-check-label" for="checkScannerSettingsLX002">import
                                                manifest</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">more</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">draft
                                                manifest</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">ukucati avio
                                                delovi</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseScannerSettingsLX" aria-expanded="false"
                                        aria-controls="collapseScannerSettingsLX">
                                        XI breakdown
                                    </button>
                                </h4>
                                <div id="collapseScannerSettingsLX" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionScannerSettings">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX001">
                                            <label class="form-check-label" for="checkScannerSettingsLX001">upisati
                                                vreme u sve tri kolone</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX002">
                                            <label class="form-check-label" for="checkScannerSettingsLX002">save</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseScannerSettingsLX" aria-expanded="false"
                                        aria-controls="collapseScannerSettingsLX">
                                        XII finalize
                                    </button>
                                </h4>
                                <div id="collapseScannerSettingsLX" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionScannerSettings">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX001">
                                            <label class="form-check-label" for="checkScannerSettingsLX001">kliknuti na
                                                Finalize dugme. nakon toga se kreira mogucnost za izradu sazete</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseScannerSettingsLX" aria-expanded="false"
                                        aria-controls="collapseScannerSettingsLX">
                                        XIII sloziti papire
                                    </button>
                                </h4>
                                <div id="collapseScannerSettingsLX" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionScannerSettings">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX001">
                                            <label class="form-check-label" for="checkScannerSettingsLX001">sloziti
                                                dokumentaciju sledecim redom:</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseScannerSettingsLX" aria-expanded="false"
                                        aria-controls="collapseScannerSettingsLX">
                                        XIV upisati u DOP
                                    </button>
                                </h4>
                                <div id="collapseScannerSettingsLX" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionScannerSettings">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX001">
                                            <label class="form-check-label" for="checkScannerSettingsLX001">upisati u
                                                DOP tako sto se popune kolone za ukupnu kolicinu i tezinu, kolicinu i
                                                tezinu za beogradsku robu, kolicina i tezina za tranzitnu robu. ao je
                                                bilo ace-aace, popuniti i to polje. potpisati ko je cekirao i ko je
                                                radio dokumentaciju</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseScannerSettingsLX" aria-expanded="false"
                                        aria-controls="collapseScannerSettingsLX">
                                        XV sazeta deklaracija
                                    </button>
                                </h4>
                                <div id="collapseScannerSettingsLX" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionScannerSettings">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX001">
                                            <label class="form-check-label" for="checkScannerSettingsLX001">uraditi
                                                sazetu deklaraciju prema uputstvima</label>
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
            <article id="accordionPotvrdeAcceptanceContainer">
                <h3 class="display-6 text-center mb-4">POTVRDE</h3>
                <div class="bd-example-snippet bd-code-snippet">
                    <div class="bd-example m-0 border-0">
                        <div class="accordion" id="accordionScannerSettings">
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseScannerLH" aria-expanded="false"
                                        aria-controls="collapseScannerLH">
                                        I pravljenje leta
                                    </button>
                                </h4>
                                <div id="collapseScannerLH" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionScannerSettings">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS001">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLHOS001">masters</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS002">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLHOS002">flight</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS003">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLHOS003">new</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS004">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS004">details
                                                tab</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS005">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS005">ukucaj
                                                broj leta sa potvrde i dodaj A na kraju</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS006">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS006">napisati
                                                uvek A32</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS007">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS007">routing
                                                details kartica</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS008">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS008">staviti
                                                prvi city iz potvrde</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS009">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS009">stavljati
                                                uvek beg</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS010">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS010">datum
                                                prvi</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS011">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS011">vreme prvo
                                                sada</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS012">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS012">datum
                                                drugi</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS013">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS013">vreme
                                                drugo 2h manje</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS014">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS014">snimi
                                                ikonica diskete / zeleno treba da bude</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseScannerSettingsLX" aria-expanded="false"
                                        aria-controls="collapseScannerSettingsLX">
                                        II ubacivanje bagaza
                                    </button>
                                </h4>
                                <div id="collapseScannerSettingsLX" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionScannerSettings">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX001">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLX001">imports</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX002">
                                            <label class="form-check-label" for="checkScannerSettingsLX002">more</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">passenger
                                                bagage</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX004">
                                            <label class="form-check-label" for="checkScannerSettingsLX004">ukucaj broj
                                                leta</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX005">
                                            <label class="form-check-label" for="checkScannerSettingsLX005">ukucaj datum
                                                danasnji /enter (treba da se pojavi plavi toolbox)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX006">
                                            <label class="form-check-label" for="checkScannerSettingsLX006">detail
                                                number (pravljenje broja)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX007">
                                            <label class="form-check-label" for="checkScannerSettingsLX007">ukucati sest
                                                nula + broj potvrde (npr 00000082 - za k-82 potvrdu)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX008">
                                            <label class="form-check-label" for="checkScannerSettingsLX008">origin npr
                                                ams</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX009">
                                            <label class="form-check-label" for="checkScannerSettingsLX009">dest beg
                                                (uvek)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX010">
                                            <label class="form-check-label" for="checkScannerSettingsLX010">description
                                                (popuniti na engleskom)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX010">
                                            <label class="form-check-label" for="checkScannerSettingsLX010">upisati
                                                kolicinu</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX010">
                                            <label class="form-check-label" for="checkScannerSettingsLX010">upisati
                                                tezinu</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX010">
                                            <label class="form-check-label" for="checkScannerSettingsLX010">prepisati
                                                consigne sa potvrde u formi (vlasnik robe/ ime + prezime +
                                                adresa)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX010">
                                            <label class="form-check-label" for="checkScannerSettingsLX010">commodity se
                                                ne popunjava</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX010">
                                            <label class="form-check-label" for="checkScannerSettingsLX010">save</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseScannerSettingsLX" aria-expanded="false"
                                        aria-controls="collapseScannerSettingsLX">
                                        III prijaviti let
                                    </button>
                                </h4>
                                <div id="collapseScannerSettingsLX" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionScannerSettings">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX001">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLX001">imports</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX002">
                                            <label class="form-check-label" for="checkScannerSettingsLX002">import
                                                manifest</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">ukucati broj
                                                leta</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX004">
                                            <label class="form-check-label" for="checkScannerSettingsLX004">ukucati
                                                datum leta</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX005">
                                            <label class="form-check-label" for="checkScannerSettingsLX005">ata date i
                                                time popuniti</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX006">
                                            <label class="form-check-label" for="checkScannerSettingsLX006">record
                                                data</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseScannerSettingsLX" aria-expanded="false"
                                        aria-controls="collapseScannerSettingsLX">
                                        IV lokacije
                                    </button>
                                </h4>
                                <div id="collapseScannerSettingsLX" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionScannerSettings">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX001">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLX001">imports</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX002">
                                            <label class="form-check-label" for="checkScannerSettingsLX002">warehouse
                                                location</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">ukucati awb
                                                npr pot 00000082</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">ukucati
                                                lokaciju</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">save</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseScannerSettingsLX" aria-expanded="false"
                                        aria-controls="collapseScannerSettingsLX">
                                        V prevod
                                    </button>
                                </h4>
                                <div id="collapseScannerSettingsLX" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionScannerSettings">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX001">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLX001">imports</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX002">
                                            <label class="form-check-label" for="checkScannerSettingsLX002">more</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">draft
                                                manifest</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">opt
                                                info</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">napisati
                                                prevod</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">save
                                                commodity</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseScannerSettingsLX" aria-expanded="false"
                                        aria-controls="collapseScannerSettingsLX">
                                        VI breakdown
                                    </button>
                                </h4>
                                <div id="collapseScannerSettingsLX" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionScannerSettings">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX001">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLX001">imports</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX002">
                                            <label class="form-check-label" for="checkScannerSettingsLX002">import
                                                manifest</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLX003">breakdown</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">popuni
                                                datume i vreme</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">save</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseScannerSettingsLX" aria-expanded="false"
                                        aria-controls="collapseScannerSettingsLX">
                                        VII finalize
                                    </button>
                                </h4>
                                <div id="collapseScannerSettingsLX" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionScannerSettings">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX001">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLX001">imports</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX002">
                                            <label class="form-check-label" for="checkScannerSettingsLX002">import
                                                manifest</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLX003">finalize</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseScannerSettingsLX" aria-expanded="false"
                                        aria-controls="collapseScannerSettingsLX">
                                        VIII sazeta deklaracija
                                    </button>
                                </h4>
                                <div id="collapseScannerSettingsLX" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionScannerSettings">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX001">
                                            <label class="form-check-label" for="checkScannerSettingsLX001">uraditi
                                                sazetu po proceduri ali izmeniti PZR u AWB</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX002">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLX002">snimi</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">kada se lepe
                                                nalepnice, lepi se na potvrdu tako da ne ide naplnica preko
                                                informacija</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseScannerSettingsLX" aria-expanded="false"
                                        aria-controls="collapseScannerSettingsLX">
                                        IX dokumentacija
                                    </button>
                                </h4>
                                <div id="collapseScannerSettingsLX" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionScannerSettings">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX001">
                                            <label class="form-check-label" for="checkScannerSettingsLX001">upisati
                                                magacinski broj na potvrdi</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX002">
                                            <label class="form-check-label" for="checkScannerSettingsLX002">upisati
                                                magacinski broj na zapisniku</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">zapisnik se
                                                stampa u 3x</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">jedan
                                                primerak kopije staviti u korpicu za dop i na njemu napisati magacinski
                                                broj u gornjem cosku</label>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseScannerSettingsLX" aria-expanded="false"
                                        aria-controls="collapseScannerSettingsLX">
                                        X sazeta deklaracije
                                    </button>
                                </h4>
                                <div id="collapseScannerSettingsLX" class="accordion-collapse collapse"
                                    data-bs-parent="#accordionScannerSettings">
                                    <div class="accordion-body">
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX001">
                                            <label class="form-check-label" for="checkScannerSettingsLX001">na sazetoj
                                                pre stampe izmeniti "pzr" u "awb"</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX002">
                                            <label class="form-check-label" for="checkScannerSettingsLX002">kliknuti na
                                                snimi i posalji</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">*ne pise se
                                                u dop</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX003">
                                            <label class="form-check-label" for="checkScannerSettingsLX003">*shc kod se
                                                pise samo koji se dodatno naplacuje</label>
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
                <h3 class="display-6 text-center mb-4">Podešavanja pištolja za poštu</h3>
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
                                            <label class="form-check-label" for="checkScannerSettingsLHOS005">mail
                                                inbound</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS006">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLHOS006">detailed</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS007">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLHOS007">delivery</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS008">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS008">bulk(za
                                                kolica)/uld(za kante)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS009">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS009">scan
                                                kante</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS010">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS010">kliknuti
                                                na let</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS011">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLHOS011">save</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS012">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS012">deliver
                                                succesfuli izbaci</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS013">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLHOS013">next</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS014">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS014">izadje
                                                stanje vreca i tezina</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS015">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS015">u kompu
                                                add mail</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS015">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS015">cn38 ili
                                                cn40 (svejedno)</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS015">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS015">po</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS015">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLHOS015">fra</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS015">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLHOS015">beg</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS015">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS015">broj
                                                koleta iz pistolja</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS015">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS015">kilaza iz
                                                pistolja</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS015">
                                            <label class="form-check-label"
                                                for="checkScannerSettingsLHOS015">save</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLHOS015">
                                            <label class="form-check-label" for="checkScannerSettingsLHOS015">na
                                                pistolju samo back </label>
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
                                                for="checkScannerSettingsLX005">delivery</label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX006">
                                            <label class="form-check-label" for="checkScannerSettingsLX006"></label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX007">
                                            <label class="form-check-label" for="checkScannerSettingsLX007"></label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX008">
                                            <label class="form-check-label" for="checkScannerSettingsLX008"></label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX009">
                                            <label class="form-check-label" for="checkScannerSettingsLX009"></label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX010">
                                            <label class="form-check-label" for="checkScannerSettingsLX010"></label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX011">
                                            <label class="form-check-label" for="checkScannerSettingsLX011"></label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX012">
                                            <label class="form-check-label" for="checkScannerSettingsLX012"></label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX013">
                                            <label class="form-check-label" for="checkScannerSettingsLX013"></label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX014">
                                            <label class="form-check-label" for="checkScannerSettingsLX014"></label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX015">
                                            <label class="form-check-label" for="checkScannerSettingsLX015"></label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX016">
                                            <label class="form-check-label" for="checkScannerSettingsLX016"></label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX017">
                                            <label class="form-check-label" for="checkScannerSettingsLX017"></label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX018">
                                            <label class="form-check-label" for="checkScannerSettingsLX018"></label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX019">
                                            <label class="form-check-label" for="checkScannerSettingsLX019"></label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX020">
                                            <label class="form-check-label" for="checkScannerSettingsLX020"></label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX021">
                                            <label class="form-check-label" for="checkScannerSettingsLX021"></label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX022">
                                            <label class="form-check-label" for="checkScannerSettingsLX022"></label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX023">
                                            <label class="form-check-label" for="checkScannerSettingsLX023"></label>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" class="form-check-input"
                                                id="checkScannerSettingsLX024">
                                            <label class="form-check-label" for="checkScannerSettingsLX024"></label>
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
                        <h5 class="card-title text-center">PAKOVANJE DOKUMENTACIJE</h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text text-center">CARINA</p>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">Sažeta deklaracija</li>
                        <li class="list-group-item">Barcode</li>
                        <li class="list-group-item">Manifest</li>
                        <li class="list-group-item">Zapisnik</li>
                        <li class="list-group-item">Haus (ako ima)</li>
                        <li class="list-group-item">Master</li>
                    </ul>
                    <div class="card-body">
                        <p class="card-text text-center">ČANTRA</p>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">Čekirani manifest</li>
                        <li class="list-group-item">Zapisnik</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="row mb-5">
            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title text-center">SHC kodovi</h5>
                        <p>*upisuju se oznake zbog posebne naplate i to na vrhu</p>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">ino (upisuje se na prvom mestu i to odredjuje da ce imati posebnu
                            sazetu deklaraciju. upisuju se i ostalae oznake)</li>
                        <li class="list-group-item">val (za novac, zlato i nakit)</li>
                        <li class="list-group-item">vab (za sve ostalo vrednosno)</li>
                        <li class="list-group-item">vun (oruzje, municija, umernicka dela)</li>
                        <li class="list-group-item">col (frizider 2-8C)</li>
                        <li class="list-group-item">crt (1525)</li>
                        <li class="list-group-item">ice (zamrzivac -20)</li>
                        <li class="list-group-item">hea (tesko koleto)</li>
                        <li class="list-group-item">rrr (radio aktiv)</li>
                        <li class="list-group-item">avi</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="row mb-5">
            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title text-center">Otvoreni prozori u brauzeru</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-imports/import manifest</li>
                        <li class="list-group-item">-imports/warehouse location</li>
                        <li class="list-group-item">-imports/imports manifest/more/draft manifest</li>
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
                        <h5 class="card-title">kod dhla kada ide na korisnika</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">lokacija je korisnik</li>
                        <li class="list-group-item">upisuje se njegova dozvola</li>
                        <li class="list-group-item">njegov pib</li>
                        <li class="list-group-item">i jos nesto</li>
                        <li class="list-group-item">ide na posebnu sazetu</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">razdvajanje sazetih deklaracija sa carine</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">pogledati na sazetoj da li ima zapisnik </li>
                        <li class="list-group-item">t1 ako ima odvojiti ga za nas</li>
                        <li class="list-group-item">barkod se baca</li>
                        <li class="list-group-item">plava sazeta je za nas</li>
                        <li class="list-group-item">zelena sazeta je za prevoznika</li>
                        <li class="list-group-item">crvena sazeta je za carinu</li>
                        <li class="list-group-item">za nas ide plava sazeta, manifest i zapisnik koji se savijaju i u
                            njih se stavljaju ostali papiri</li>
                        <li class="list-group-item">kada se razvrsta, papiri se odvajaju u orman u predvidjenje pregrade
                            po klijentima. kasnije se nose kod speditera</li>
                        <li class="list-group-item">ro, lot, pegaz, dum, hu, srpski kinez, mb kinez ide kod blagajne
                        </li>
                        <li class="list-group-item">tranziti ostaju u kancu u desnom gornjem ugli dtola, odnosno nose se
                            na izvoz na potpis kasnije</li>
                        <li class="list-group-item">*trf tranzitna roba mora kroz kale da se provuce nakon carine da bi
                            se poslalo na KD server</li>
                        <li class="list-group-item">-imports</li>
                        <li class="list-group-item">-more</li>
                        <li class="list-group-item">-transhipments</li>
                        <li class="list-group-item">-ukucati let</li>
                        <li class="list-group-item">-ukucati datum</li>
                        <li class="list-group-item">-strelica desno</li>
                        <li class="list-group-item">-dugme transhipment</li>
                        <li class="list-group-item">-posle ovoga moze da se provice kroz rengden jer ga kd vidi u
                            njihovom sistemu</li>
                        <li class="list-group-item">-za trns samo se zove kd da ubace u sistem i odnesu se papiri bez
                            kale i rendgena</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">kada je lose uneta kolicina kroz pistolj, menja se na tri mesta:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-disperancy</li>
                        <li class="list-group-item">-warehouse location</li>
                        <li class="list-group-item">-m (hous)</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">sazete deklaracije:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">tranzit ima posebnu sazetu deklaraciju</li>
                        <li class="list-group-item">hum nema sazetu deklaraciju (ako je tranzit onda ima)</li>
                        <li class="list-group-item">aca nema sazetu deklaraciju</li>
                        <li class="list-group-item">97 tranzitna roba</li>
                        <li class="list-group-item">96 bg roba</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">val</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-ide na hitno prijavljivanje preko direct delivery</li>
                        <li class="list-group-item">-ostatak robe se ne moze finalizovati dok se ne povuce val iz
                            pozicije:</li>
                        <li class="list-group-item">-imports</li>
                        <li class="list-group-item">-warehouse delivery order</li>
                        <li class="list-group-item">-ukucati awb vala</li>
                        <li class="list-group-item">-selektovati</li>
                        <li class="list-group-item">-kliknuti na revoke/relese</li>
                        <li class="list-group-item">-ugasiti prozor koji izadje</li>
                        <li class="list-group-item">-finalizovati let</li>
                        <li class="list-group-item">-vratiti se na awb i kliknuti na released</li>
                        <li class="list-group-item">*ukoliko iz bekog razloga nece na taj nacin:</li>
                        <li class="list-group-item">-ici cancel wdo</li>
                        <li class="list-group-item">-finalizovati</li>
                        <li class="list-group-item">popuniti custom ref./igm no u formi sd6745/01 (broj je broj sazete
                            pod kojim je otisao val)</li>
                        <li class="list-group-item">-kliknuti na generate wdo</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">kada je tranzit:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-amerika se pise u g a ostavlja roba ispred trf</li>
                        <li class="list-group-item">-u consignee pise se tranzit za npr jfk</li>
                        <li class="list-group-item">-kada je consol u nature of goods se pise iz hausa, a haus nas ne
                            interesuje</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">val kod aviona:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">sa sazete se popunjava</li>
                        <li class="list-group-item">odakle dolazi</li>
                        <li class="list-group-item">oznaka leta</li>
                        <li class="list-group-item">destinacija</li>
                        <li class="list-group-item">datum</li>
                        <li class="list-group-item">awb</li>
                        <li class="list-group-item">kolicina/tezina</li>
                        <li class="list-group-item">ima i prezime</li>
                        <li class="list-group-item">cargo rcm</li>
                        <li class="list-group-item">potpis</li>
                        <li class="list-group-item">spv</li>
                        <li class="list-group-item">fto</li>
                        <li class="list-group-item">ide se na poziciju gde treba da bude supervizor i obezbedjenje</li>
                        <li class="list-group-item">pokupi se val</li>
                        <li class="list-group-item">zajedno sa obezbedjenjem se stavi u v300</li>
                        <li class="list-group-item">skida se plomba ako nema awba na kutiji, ako ima onda ostaje tako
                        </li>
                        <li class="list-group-item">upisuje se pozicija u manifest i pistolj</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">provera BRK pozicija:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-imports</li>
                        <li class="list-group-item">-import manifest</li>
                        <li class="list-group-item">-broj leta</li>
                        <li class="list-group-item">-datum</li>
                        <li class="list-group-item">-ikonica stampaca</li>
                        <li class="list-group-item">-warehouse manifest??? (poslednja opcija)</li>
                        <li class="list-group-item">-proceed</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">trns:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-kada je posiljalac iz evropske unije u bilo koju zemlju osim u
                            ameriku ili u rusiju
                            trf</li>
                        <li class="list-group-item">-kada nije posiljalac iz evropske unije</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">u spediciji oznaka za magacin kolonu:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">1196 - local bg magacinski broj</li>
                        <li class="list-group-item">1197 - tranzit magacinski broj </li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">tranziti:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">ne razdvajati haus i ne gledati haus</li>
                        <li class="list-group-item">consaign - upisuje se sa kog je tranzita na masteru "TRANZIT ZA SVO"
                        </li>
                        <li class="list-group-item">tranzit ino - posebna sazeta za svaku destinaciju</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">val:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-proizvod preko 1000usd po bruto tezini za 1kg</li>
                        <li class="list-group-item">-zlato, platina, novac, cekovi, platne kartice, hartije od
                            vrednosti, drago kamenje, nakit, satovi od zlata, srebra ili platine. moraju imati plombu
                            ili biti zapecacene. mogu se konsolidovati samo sa vrednosnom robim</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">stampanje nalepnica:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">I kale app</li>
                        <li class="list-group-item">-search (gornji desni ugao)</li>
                        <li class="list-group-item">-ukucati awb</li>
                        <li class="list-group-item">-ubaci hawb</li>
                        <li class="list-group-item">-search</li>
                        <li class="list-group-item">-pronadji broj sazete i kopiraj taj broj</li>
                        <li class="list-group-item">II dizajn app</li>
                        <li class="list-group-item">-carinska dok. (spedicija)</li>
                        <li class="list-group-item">-brzo nadji (donji levi ugao)</li>
                        <li class="list-group-item">-nalepi broj sazete</li>
                        <li class="list-group-item">-proveri da li je to ta deklararacija po awbu</li>
                        <li class="list-group-item">nalepnice</li>
                        <li class="list-group-item">-desni klik na awb i stampaj current</li>
                        <li class="list-group-item">-preskabaj na papiru listu</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">apicapi:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-carina api</li>
                        <li class="list-group-item">-datum dva dana unazad</li>
                        <li class="list-group-item">-datum danasnji</li>
                        <li class="list-group-item">-dugme lista deklaracija</li>
                        <li class="list-group-item">-dobija se spisak</li>
                        <li class="list-group-item">-carina api dugme</li>
                        <li class="list-group-item">-treba da nadruka 100%</li>
                        <li class="list-group-item">-nazad</li>
                        <li class="list-group-item">-sd</li>
                        <li class="list-group-item">-galaxy export dugme</li>
                        <li class="list-group-item">-ftp upload</li>
                        <li class="list-group-item">-back</li>
                        <li class="list-group-item">*sve sto ima zvezdicu moze da se radi nalepnica jer je proslo carinu
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">kamion lh:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-kada se radi kamion papiri se pakuju po t1 dokumentu</li>
                        <li class="list-group-item">-u sazetoj se unosi u prethodnom dokumentu mrn boj</li>
                        <li class="list-group-item">-redni brojevi treba da se slazu sa t1 dokumentom. redni broj se
                            upisuje u drugi red drugo polje</li>
                        <li class="list-group-item">-mrn broj se unosi u veliko polje za svaki awb</li>
                        <li class="list-group-item">-snimi</li>
                        <li class="list-group-item">*na t1 dokumentu upisati magacinski broj kada se radi kamion</li>
                        <li class="list-group-item">*napraviti za nas kopiju t1 i staviti u dip fijokicu</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">ju letovi posta:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">receive</li>
                        <li class="list-group-item">new nest</li>
                        <li class="list-group-item">upisati broj leta odvojiti tackom i datum</li>
                        <li class="list-group-item">ok</li>
                        <li class="list-group-item">scan</li>
                        <li class="list-group-item">ikonica kucice za novi let</li>
                        <li class="list-group-item">*parni brojevi su</li>
                        <li class="list-group-item">*neparni brojevi su</li>
                        <li class="list-group-item">*kod poste ju gledaju se etikete sa malim brojevima</li>
                        <li class="list-group-item">*samo kod amsterdama se gleda ispod barkoda ams sto ima</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Procedura uzimanja potvrada sa carine:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">jedan radnik ide sa spoljne strane do carine i nosi sa sobom pecat.
                            drugi radnik trepelom ide do sortirnice</li>
                        <li class="list-group-item">uzima dve potvrde i jedan zapisnik od carine</li>
                        <li class="list-group-item">uverava se da li je to ta roba i da li se saze oznaka koleta, broj i
                            kilaza sa papirima</li>
                        <li class="list-group-item">odnosi robu do vrata sortirnice i predaje drugom radniku koji ceka
                            ispred sortirnice</li>
                        <li class="list-group-item">drugi radnik provlaci kroz rengen robu i odnosi u magacin</li>
                        <li class="list-group-item">drugi radnik skladisti u magaciu robu i upisuje poziciju</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Procedura kada putnik nosi robu sa sobom u avion:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">jedan radnik ide sa spoljne strane, nosi sa sobom svesku i pecat i
                            nalazi se sa putnikom</li>
                        <li class="list-group-item">putnik se cekira na gejtu</li>
                        <li class="list-group-item">radik odlazi do carine i preuzima robu</li>
                        <li class="list-group-item">zatim se radnik sa robom nalazi sa putnikom i zajedno idu na odlazni
                            gejt</li>
                        <li class="list-group-item">sa carinom potpisuju sta treba od papira i upisuju u svesku i
                            predaju robu carini</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">stampanje nalepnica iz kaleta za huma:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-imports</li>
                        <li class="list-group-item">-import manifest</li>
                        <li class="list-group-item">-print ikonica</li>
                        <li class="list-group-item">-warhause id</li>
                        <li class="list-group-item">-Print using the system dialog</li>
                        <li class="list-group-item">-promeniti na stampac na koji zelimo da stampamo nalepnicu, recimo
                            Haneywall pm42 LEVI</li>
                        <li class="list-group-item">-Reverse Portret</li>
                        <li class="list-group-item">-more settings</li>
                        <li class="list-group-item">-user 97.5x75cm</li>
                        <li class="list-group-item">-Portrait 180</li>
                        <li class="list-group-item">-ok</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">nalog:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-dobija se dokument/nalog preko mejla</li>
                        <li class="list-group-item">-radi se sve isto kao kod duma</li>
                        <li class="list-group-item">-nalog se stampa u 3x primerka i on sluzi kao manifest</li>
                        <li class="list-group-item">-podaci se vade i naloga</li>
                        <li class="list-group-item">-pozicija je uvek platforma</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">statusi posiljke u kaletu:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">declared - podaci sa tovarnog</li>
                        <li class="list-group-item">manifested - podaci sa cargo manifesta</li>
                        <li class="list-group-item">received - podaci o primljenoj robi iz pistolja/discrepancy</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">pakovanje dokumentacije</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-sazeta pecatirana 3x</li>
                        <li class="list-group-item">-barcode 1x</li>
                        <li class="list-group-item">-cargo manifest 3x</li>
                        <li class="list-group-item">-zapisnik pecatiran 4x</li>
                        <li class="list-group-item">-haus manifest 3x</li>
                        <li class="list-group-item">-haus + nalepnica 3x</li>
                        <li class="list-group-item">-master + nalepnica 3x</li>
                        <li class="list-group-item">-ostala dokumentacija (invoice, propratni dokument...)</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">stampanje tovarnih listova - podesavanja</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-margins - minimum</li>
                        <li class="list-group-item">-two-sided printing - flip on long edfe</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">podesavanja za stampanje consol nalepnica</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-print one sided</li>
                        <li class="list-group-item">-colated</li>
                        <li class="list-group-item">-landscape orientation</li>
                        <li class="list-group-item">-sscc palet label 4,2"x1,13"</li>
                        <li class="list-group-item">-normal margins</li>
                        <li class="list-group-item">-1 page per shit</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">pozicije</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">s - za sicu</li>
                        <li class="list-group-item">a - za korpe</li>
                        <li class="list-group-item">b - nemaju 2. poziciju zato su vise</li>
                        <li class="list-group-item">c - imaju sve pozicije zato su nize</li>
                        <li class="list-group-item">d -</li>
                        <li class="list-group-item">*000 - pozicije ispred ili iza polica</li>
                        <li class="list-group-item">g - amerika</li>
                        <li class="list-group-item">dgr - opasne materije</li>
                        <li class="list-group-item">dg -</li>
                        <li class="list-group-item">p0-p7 - izvozne pozicije</li>
                        <li class="list-group-item">pr - ispred kanca </li>
                        <li class="list-group-item">prijem - temu uglavnom i velika koleta</li>
                        <li class="list-group-item">izdavanje - temu uglavnom i velika koleta</li>
                        <li class="list-group-item">streha1 - drvena koleta</li>
                        <li class="list-group-item">streha2 - opasne materije zapaljive kategorije 2 i 3 / crvena
                            etiketica</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">frizideri</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">r1525 - uvozni 15-25C</li>
                        <li class="list-group-item">p1525 - izvozni 15-25C</li>
                        <li class="list-group-item">t1525 - uvozni 15-25C</li>
                        <li class="list-group-item">frz05 - uvozni 2-8C</li>
                        <li class="list-group-item">frz06 - uvozni/izvozni -20C</li>
                        <li class="list-group-item">frz08 - izvozni 2-8C</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">problemi sa pistoljem</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"> bilo bi prakticno da se napravi prcica iz prijave leta da moze da
                            se ode brzo do promene pozicije i obrnuto
                        </li>
                        <li class="list-group-item"> kada se ne obelezi brk u promeni pozicija dodaje jos jedan brk sa
                            kolicinom</li>
                        <li class="list-group-item">ako bi moglo da se brise prijavljena kolicina, mozda bi bilo korisno
                        </li>
                        <li class="list-group-item">kada je parcijala ne moze da se unese pozicija</li>
                        <li class="list-group-item">ne vidi se ko je ulogovan na pistolju</li>
                        <li class="list-group-item">datum da moze da se izabere samo danasnji ili da prvi u nizu bude
                            danasnjidatum da moze da se izabere samo danasnji ili da prvi u nizu bude danasnji</li>
                        <li class="list-group-item">kada se menja pozicija narednog awba a prethodni je imao haus, nece
                            da se dodeli pozicija</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">odvozenje praznih uld-ova</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">menzis</li>
                        <li class="list-group-item">-kinezi</li>
                        <li class="list-group-item">-airsebia</li>
                        <li class="list-group-item">-turci</li>
                        <li class="list-group-item">-kolica</li>
                        <li class="list-group-item">sky partner</li>
                        <li class="list-group-item">-lh</li>
                        <li class="list-group-item">-lx</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">oznake u kaletu</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-wt exp - kilaza</li>
                        <li class="list-group-item">-description da se promeni kolicina ako treba</li>
                        <li class="list-group-item">-match kada treba da se potvrde kilaze i broj kalete kad nema poruku
                            odnosno nije kucano pistoljem. kada imamo poruku pa zelimo da potvrdimo sve kilaze</li>
                        <li class="list-group-item">-ako nije tacna kilaza, ide se na discript. to se najcesce desava
                            kod parcijala.</li>
                        <li class="list-group-item">-discrepancy - koristi se za izmenu kolicina ili tezina kada postoje
                            neslaganja sa tovarnim listom. radi se pre zapisnika</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">shc oznake koje se posebno tarifiraju</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">r* - dgr roba</li>
                        <li class="list-group-item">avi - zivotinje</li>
                        <li class="list-group-item">hum - posmrtni ostaci</li>
                        <li class="list-group-item">hea - teska koleta</li>
                        <li class="list-group-item">vun - specijalne posiljke (oruzje i municija)</li>
                        <li class="list-group-item">vab - novacci zlato</li>
                        <li class="list-group-item">val - ostale vrednosne posiljke</li>
                        <li class="list-group-item">per - kvarljiva roba</li>
                        <li class="list-group-item">ice - suvi led</li>
                        <li class="list-group-item">fri - zamrznuta ili hladna roba</li>
                        <li class="list-group-item">fro - zamrznuta ili hladna roba</li>
                        <li class="list-group-item">pil - pharmaceuticals 1525</li>
                        <li class="list-group-item">heg - jaja za nasad</li>
                        <li class="list-group-item">pef - cvece</li>
                        <li class="list-group-item">pem - meso</li>
                        <li class="list-group-item">pep - voce i povrce</li>
                        <li class="list-group-item">pes - riba i plodovi mora</li>
                        <li class="list-group-item">col - rashladjena roba</li>
                        <li class="list-group-item">lho - ljudski organi i krv</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">specificnosti</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-ako je ino/tranzit</li>
                        <li class="list-group-item">-ako je hum</li>
                        <li class="list-group-item">-ako j parcijala</li>
                        <li class="list-group-item">-ako je val</li>
                        <li class="list-group-item">-ako je temperatura</li>
                        <li class="list-group-item">-ako je danger goods</li>
                        <li class="list-group-item">-ako je radio aktiv</li>
                        <li class="list-group-item">-ako je hea - preko 150kg</li>
                        <li class="list-group-item">-ako su avio delovi</li>
                        <li class="list-group-item">-ako ima postu</li>
                        <li class="list-group-item">-ako ima ostecenja</li>
                        <li class="list-group-item">-ako se ne slaze kolicina ili tezina</li>
                        <li class="list-group-item">-ako nema tovarni list</li>
                        <li class="list-group-item">-ako nema manifest</li>
                        <li class="list-group-item">-ako se pise zapisnik</li>
                        <li class="list-group-item">-ako nema poruku</li>
                        <li class="list-group-item">-ako je poruka nepotpuna</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">finalize revoke</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-imports</li>
                        <li class="list-group-item">-more</li>
                        <li class="list-group-item">-import revoke finalize</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">svi letovi za odredjeni datum</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-imports</li>
                        <li class="list-group-item">-more</li>
                        <li class="list-group-item">-import revoke finalize</li>
                        <li class="list-group-item">-tu ce se naci spisak svih letova za odredjeni datum u jednojlisti
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">vracanje leta na datum kad nema poruke</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">master</li>
                        <li class="list-group-item">flight</li>
                        <li class="list-group-item">u kolonibflight ukucat broj leta</li>
                        <li class="list-group-item">kliknuti na let</li>
                        <li class="list-group-item">new dugme</li>
                        <li class="list-group-item">routing detail</li>
                        <li class="list-group-item">promeniti datum na departure</li>
                        <li class="list-group-item">save</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">kada je ace ace</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">shc ide aca</li>
                        <li class="list-group-item">radi se direct ako ima i bg robe</li>
                        <li class="list-group-item">svi ace mogu da idu na jedan direct</li>
                        <li class="list-group-item">radi se odmah tranashipment</li>
                        <li class="list-group-item">nema sazetu</li>
                        <li class="list-group-item">u commodity polje u balku ide courier</li>
                        <li class="list-group-item">tovarnjaci se bacaju</li>
                        <li class="list-group-item">lokacija ide k001</li>
                        <li class="list-group-item">prevod ide kurirska posiljka</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">cargo koji ne radi aerodom nikola tesla</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">turkish tk 235</li>
                        <li class="list-group-item">dubai 147</li>
                        <li class="list-group-item">catar 157</li>
                        <li class="list-group-item">israel 114</li>
                        <li class="list-group-item">montenegro 015 / 409</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Vrednosne posiljke</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">vab - zlato i novcanice</li>
                        <li class="list-group-item">val - sve ostalo</li>
                        <li class="list-group-item">vun</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">COLISPED procedura</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">cekirati i zapisati koliko je paleta slozeno</li>
                        <li class="list-group-item">tovarnjake i manifest prijaviti u kale na ACE i poslati na direct delivery</li>
                        <li class="list-group-item">u polje sd uneti COLISPED TEMU da bi mogao da se uradi wso</li>
                        <li class="list-group-item">na jedan primerak manifesta zaokruziti cinjenicno stanje, napisati da je roba prispela i odneti u nadzor da se overi okruglim pecatom</li>
                        <li class="list-group-item">towarnjake i manifest predatu tracing da bi ga predali COLISPEDU</li>
                        <li class="list-group-item">kada spediter donese papire, daje mu se manifest od carine i overava svojim CLISPED pecatom i potpisom</li>
                        <li class="list-group-item">u razduzenju uneti "manifest overen od strane carine"</li>
                        <li class="list-group-item">uraditi obracun i predati posiljku</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">SHC kodovi koji se posebno naplacuju</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">aca - posiljka ide iz aviona u avion</li>
                        <li class="list-group-item">ino - posiljka ide u transferu i radi se SD</li>
                        <li class="list-group-item">avh - aquarium fishes - tropske ribice, pozicija avi1</li>
                        <li class="list-group-item">avs - amall feathred animals - male pernate zivotinje, pozicija avi2</li>
                        <li class="list-group-item">avo - other animals - ostale zive zivotinje, pozcija avi3</li>
                        <li class="list-group-item">vab - valuable goods - bank notes -and gold bars - samo zlato i novac</li>
                        <li class="list-group-item">vac - valuable consignment - directly from aircraft - sve vrednosne posiljke koje se preuzimaju direktno kod aviona</li>
                        <li class="list-group-item">val - valuable cargo - ostale vrednosne posiljke</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Precedure za charter:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">-napraviti let</li>
                        <li class="list-group-item">-prijaviti let (record ata)</li>
                        <li class="list-group-item">-upisati awb kroz bulk (ako nece, upisati 000 kao prefix)</li>
                        <li class="list-group-item">-draft manifest za prevod</li>
                        <li class="list-group-item">-warehouse location za lokacije</li>
                        <li class="list-group-item">-breakdown</li>
                        <li class="list-group-item">-direct delivery</li>
                        <li class="list-group-item">-sazeta deklaracija</li>
                        <li class="list-group-item">-papiri se nose na carinu na platformi pore a6</li>
                        <li class="list-group-item">-vracaju se papiri sa carine</li>
                        <li class="list-group-item">-radi se api-capi</li>
                        <li class="list-group-item">-radi se obracun</li>
                        <li class="list-group-item">-izdaje se roba</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Potvrde:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">kada se uzimaju potvrde sa carine. treba da se uzmu dve potvrde i jedan zapisnik od dokumentacije</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">pistolj za lx:</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">lx pistolj ide na deliver</li>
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
                        <li class="list-group-item">pogledati kako se pravi zapisnik u pistolju</li>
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
                        <li class="list-group-item">vracanje leta - masters/flight/upisati broj leta u koloni
                            flight/ikonica edit data/zameniti datum/ikonica save</li>
                        <li class="list-group-item">svaki dip prijaviti po hitnom postupku</li>
                        <li class="list-group-item">val ide uvek hitno prijavljivanje i stavlja se val oznaka</li>
                        <li class="list-group-item">avo ide kao kod za avi zivotinje</li>
                        <li class="list-group-item">kada je tranzit(ino), u consaignee ide sam tranzit za tu
                            destinaciju: tranzit za skp
                            kada ima tranzit, stampa se manifest u 6 prmeraka</li>
                        <li class="list-group-item">zuto je manifestirano</li>
                        <li class="list-group-item">frz008 je izvozni frizider, ali ako se u njega stavi nesto sto nije
                            izvozna roba, pise se frz005</li>
                        <li class="list-group-item">lh i os cargo manifestinse salju na mejlovi</li>
                        <li class="list-group-item">kada nedostaje dokumentacija sa air servia letova, pise se zapisnik
                            za svaki awb broj</li>
                        <li class="list-group-item">kada ima vise primedbi za jedan awb pise se samo jedan zapisnik</li>
                        <li class="list-group-item">kamion ne sme da ima odstapanja, sve mora da je po mrnu. nikad ne
                            ide direct delivery</li>
                        <li class="list-group-item">ako na air serbia letu nedostaje dokumentacija, obavezno se pravi
                            zapisnik</li>
                        <li class="list-group-item">kada se radi dhl, potrebno je uporediti manifest i tovarne listove
                            da bi se utvrdilo da li je u pitanju parcijala.</li>
                        <li class="list-group-item">na masteru se ne pise prevod osim ako nema haus</li>
                        <li class="list-group-item">aca ne ide sazeta i bacaju se tovarnjaci</li>
                        <li class="list-group-item">Tranzit je acace.</li>
                        <li class="list-group-item">Transfer je roba koja se skladisti u BGD i salje se dalje.</li>
                        <li class="list-group-item">Zapisnik se stampa u 4x primerka. 1x ide za sefa smene, 3x sa
                            dokumentacijom iznad tovarnog lista za koji je oravljen zapisnik ili njegovog housa</li>
                        <li class="list-group-item">lh/os salju se mailovi sa manifestom kada se zavrsi manifest</li>
                        <li class="list-group-item">nalepnice se stampaju kada se uradi api/capi za sve uradjene sazete
                        </li>
                        <li class="list-group-item">na consol nalepnici upisati da ima zapisnik ukoliko ga ima haus
                        </li>
                        <li class="list-group-item">spx code - i na hausu i na masteru se pise spx code</li>
                        <li class="list-group-item">parcijala i val moraju da se premere</li>
                        <li class="list-group-item">direct delivery/ino - kada je direct dilevery ili ino, odnosno kada
                            ide posebna sazeta manifesta treba da bude 7</li>
                        <li class="list-group-item">dhl -kada se radi dhl radi se sve kao kad nema poruku </li>
                        <li class="list-group-item">5.1 se razdvaja od ostatka robe</li>
                        <li class="list-group-item">3 ide u strehu 2 a pise se kao neki dgr npr dg102
                        </li>
                        <li class="list-group-item">3 cifre avion, 4 cifre kamion</li>
                        <li class="list-group-item">ACEACE - sa aviona na avion - shc kod aca - skida se sa sazete </li>
                        <li class="list-group-item">wtrec - mora da se slaze sa tovarnim listom. menja se na disprepancy
                            dugme. ta tezina ce se naci na nalepnici</li>
                        <li class="list-group-item">u consignee ide - tranzit za tiranu - na masteru kada je ino</li>
                        <li class="list-group-item">kada je hitno prijavljivanje selectuj direct delivery save</li>
                        <li class="list-group-item">kada je hum - stavi se samo hum i automatski se izbacuje iz sazete
                        </li>
                        <li class="list-group-item">kada je ino - idu za svaku destinaciju sazeta posebno plus beg roba
                        </li>
                        <li class="list-group-item">roznjace uvek idu direct delivery tu je posebna sazeta i uvek idu u
                            frizider</li>
                        <li class="list-group-item">u importu ako fali dokumentacija od ju letova air serbia, pisati zapisnik</li>
                        <li class="list-group-item"></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection