<?php
$dataFile = __DIR__ . '/../../../data/stats.json';
$data = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : [];

$spediters = ["Milšped", "MM", "Transfera", "Magacin"];
$maxTransactions = 100;
$today = date("d.m.Y");
?>
<style>
    td.negative {
        color: red;
        font-weight: bold;
        transition: color 0.3s, font-weight 0.3s;
    }

    td.saldo {
        transition: color 0.3s, font-weight 0.3s;
    }

    .btn:focus-visible {
        box-shadow: none;
    }

    th,
    td {
        border: 1px solid #ccc;
        padding: 8px;
        text-align: center;
    }

    .zaduzen {
        color: green;
        font-weight: bold;
    }

    .razduzen {
        color: red;
        font-weight: bold;
    }

    .edit-row select,
    .edit-row input {
        width: 90%;
        padding: 2px;
    }

    body {
        padding-bottom: 45px;
    }

    @media only screen and (max-width: 991px) {
        .dashboard-page .navbar .container-fluid.justify-content-end {
            flex-wrap: wrap;
        }
    }

    .pozicija {
        cursor: pointer;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        margin: 5px 0;
        display: flex;
        align-items: center;
        transition: all 0.3s ease;
    }

    .pozicija.zauzeta {
        text-decoration: line-through;
        background-color: #f8d7da;
        border-color: #dc3545;
    }

    .accordion-collapse {
        height: 0;
        overflow: hidden;
        transition: height 0.3s ease;
    }

    .accordion-collapse.show {
        height: auto;
        /* ovo ćemo u JS-u zameniti stvarnom visinom */
    }
</style>

@extends('layouts.main')

@section('title', 'Evidencija ULD-a')



<nav class="navbar navbar-expand-xs navbar-dark bg-dark fixed-bottom">
    <div class="container-fluid justify-content-end">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample08"
            aria-controls="navbarsExample08" aria-expanded="false" aria-label="Toggle navigation"> <span
                class="navbar-toggler-icon"></span> </button>
        <div class="collapse navbar-collapse justify-content-md-center text-center" id="navbarsExample08">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="#notes-section">Napomene</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#declaration-section">Deklaracije</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#export-section">Izvoz</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#exportas-section">Izvoz AS</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#import-section">Uvoz</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#downloads-section">Preuzimanja</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#locations-section">Pozicije</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#uld-section">ULD</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#paletes-section">Palete</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#earnings-section">Isplate</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#working-hours-section">Radni dani</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#important-phones-section">Važni telefoni</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#important-emails-section">Važni mejlovi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#shc-section">SHC kodovi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#flights-section">Red letenja</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#stats-section">Statistika</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
@section('content')
<main id="notes-section" class="home-page">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="mb-5" id="importantNotes"></div>
            </div>
            <div class="col-12">
                <div class="text-center">
                    <h2 class="mb-3 text-background text-shadow">IZVOZ NAJAVE - <?= $today ?></h2>
                </div>
                <div class="mb-5 announcements" id="exportFlights"></div>
            </div>
            <div class="col-12">
                <div class="text-center">
                    <h2 class="mb-3 text-background text-shadow">UVOZ NAJAVE - <?= $today ?></h2>
                </div>
                <div class="mb-5 announcements" id="importFlights"></div>
            </div>
        </div>
    </div>
</main>
<div class="text-muted"><em>Ova stranica je do sada učitana <span id="pageViewStat"></span></em></div>
<div id="declaration-section" class="container mb-5 pt-5">
    <div class="row">
        <h2 class="text-center mb-4">DEKLARACIJE</h2>
        <div class="text-muted"><em>Ovaj alat je do sada korišćen <span id="deklaracijeStat"></span></em></div>
        <div class="flex">
            <span>Unesi sufix poslednje deklaracije (4 cifre) za koju je odštampana nalepnica:</span>
            <input type="number" id="declaration" maxlength="4" placeholder="0000" min="0" max="9999"
                style="width:100px; text-align:center;">
        </div>
        <p id="status"></p>
        <p><strong>Poslednje sačuvano:</strong> <span id="last"></span></p>
    </div>
</div>
<div id="export-section" class="container-fluid shadow mb-5 pt-5">
    <div class="row">
        <h2 class="mb-4 text-center">IZVOZ - dokumentacija</h2>
        <div class="responsive-table-wrap">
            <div class="responsive-table vh-50">
                <table id="aviocomp-table" class="table text-center table-bordered table-striped vh-50"></table>
            </div>
        </div>
    </div>
</div>
<div id="exportas-section" class="container-fluid shadow mb-5 pt-5">
    <div class="row">
        <h2 class="mb-4 text-center">IZVOZ AirSerbia - dokumentacija</h2>
        <div class="responsive-table-wrap">
            <div class="responsive-table vh-50">
                <table id="export-as-doc-procedures-table" class="table text-center table-bordered table-striped vh-50">
                </table>
            </div>
        </div>
    </div>
</div>
<div id="import-section" class="container mb-5">
    <div class="row">
        <article id="accordionCargoDeclarationContainer">
            <h2 class="text-center mb-4">UVOZ - Prijavljivanje robe</h2>
            <div class="bd-example-snippet bd-code-snippet">
                <div class="bd-example m-0 border-0">
                    <div class="accordion" id="accordionCargoDeclaration">
                        <div class="accordion-item">
                            <h4 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseNotoc" aria-expanded="false" aria-controls="collapseNotoc">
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
                                        <input type="checkbox" class="form-check-input" id="checkCustomsClearance001">
                                        <label class="form-check-label" for="checkCustomsClearance001">-tovarni list
                                            3x (master i house po 3x)</label>
                                    </div>
                                    <div class="mb-3 form-check">
                                        <input type="checkbox" class="form-check-input" id="checkCustomsClearance002">
                                        <label class="form-check-label" for="checkCustomsClearance002">-manifest 3x
                                            (za svaki ino po jos 3x)</label>
                                    </div>
                                    <div class="mb-3 form-check">
                                        <input type="checkbox" class="form-check-input" id="checkCustomsClearance003">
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
                                        <input type="checkbox" class="form-check-input" id="checkPrintManifestCargo001">
                                        <label class="form-check-label"
                                            for="checkPrintManifestCargo001">-imports</label>
                                    </div>
                                    <div class="mb-3 form-check">
                                        <input type="checkbox" class="form-check-input" id="checkPrintManifestCargo002">
                                        <label class="form-check-label" for="checkPrintManifestCargo002">-awb
                                            details</label>
                                    </div>
                                    <div class="mb-3 form-check">
                                        <input type="checkbox" class="form-check-input" id="checkPrintManifestCargo002">
                                        <label class="form-check-label" for="checkPrintManifestCargo002">-ukucati
                                            awb /enter</label>
                                    </div>
                                    <div class="mb-3 form-check">
                                        <input type="checkbox" class="form-check-input" id="checkPrintManifestCargo002">
                                        <label class="form-check-label" for="checkPrintManifestCargo002">-ikonica
                                            stampaca</label>
                                    </div>
                                    <div class="mb-3 form-check">
                                        <input type="checkbox" class="form-check-input" id="checkPrintManifestCargo002">
                                        <label class="form-check-label" for="checkPrintManifestCargo002">-awb
                                            report</label>
                                    </div>
                                    <div class="mb-3 form-check">
                                        <input type="checkbox" class="form-check-input" id="checkPrintManifestCargo002">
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
                                        <label class="form-check-label" for="checkPrintWSCargo003">-destinacija</label>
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
                                        <label class="form-check-label" for="checkPrintTagCargo001">-pecatirati</label>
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
                                        <label class="form-check-label" for="checkPrintTagCargo001">-parcijala</label>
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
                                        <input type="checkbox" class="form-check-input" id="checkReportLHOSCargo001">
                                        <label class="form-check-label" for="checkReportLHOSCargo001">-import
                                            manifest</label>
                                    </div>
                                    <div class="mb-3 form-check">
                                        <input type="checkbox" class="form-check-input" id="checkReportLHOSCargo001">
                                        <label class="form-check-label" for="checkReportLHOSCargo001">-finalize
                                            (treba da bude sve zeleno, ako nije, onda fali ili pozicija ili
                                            prevod)</label>
                                    </div>
                                    <div class="mb-3 form-check">
                                        <input type="checkbox" class="form-check-input" id="checkReportLHOSCargo001">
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
<div id="downloads-section" class="container my-5">
    <h2 class="text-center mb-4">PREUZIMANJA</h2>
    <div class="text-muted"><em>Ova opcija je do sada korišćena <span id="downloadsStat"></span></em></div>
    <div id="downloads-content" class="row row-cols-1 row-cols-lg-4 g-4"></div>
</div>
<div id="locations-section" class="container mt-5">
    <h1 class="text-center mb-5">POZICIJE U MAGACINU</h1>
    <div class="row mb-4">
        <div class="col-md-3"> <label class="fw-bold">Filter po statusu:</label> <select id="filterStatus"
                class="form-select">
                <option value="sve">Sve</option>
                <option value="slobodne">Samo slobodne</option>
                <option value="zauzete">Samo zauzete</option>
            </select> </div>
        <div class="col-md-3"> <label class="fw-bold">Filter po visini:</label> <select id="filterVisina"
                class="form-select">
                <option value="sve">Sve</option>
                <option value="niske">Niske</option>
                <option value="visoke">Visoke</option>
            </select> </div>
        <div class="col-md-3"> <label class="fw-bold">Filter po tipu:</label> <select id="filterTip"
                class="form-select">
                <option value="sve">Sve</option>
                <option value="uvozna">Uvozne</option>
                <option value="izvozna">Izvozne</option>
            </select> </div>
        <div class="col-md-3 align-self-end"> <button id="btnReset" class="btn btn-secondary">Resetuj filtere</button>
        </div>
    </div>
    <div class="mb-3 text-center d-none"> <button id="btnAdd" class="btn btn-primary btn-sm">Dodaj poziciju</button>
    </div>
    <div id="statistika" class="mb-4 fw-bold text-center"></div>
    <div class="mb-4 fw-bold text-center">
        <p id="lastModified" class="text-muted"></p>
    </div>
    <h4>Uvozne pozicije</h4>
    <div id="uvozne" class="mb-5"></div>
    <h4>Izvozne pozicije</h4>
    <div id="izvozne"></div>
</div>
<!-- Modal -->
<div class="modal fade" id="pozModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pozicija</h5> <button type="button" class="btn-close"
                    data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body"> <input type="hidden" id="pozicijaId">
                <div class="mb-3"> <label class="form-label">Naziv pozicije:</label> <input type="text"
                        id="pozicijaNaziv" class="form-control" /> </div>
                <div class="mb-3"> <label class="form-label">Regal:</label> <select id="pozicijaRegal"
                        class="form-select">
                        <option value="">--Izaberi regal--</option>
                        <option>S</option>
                        <option>A</option>
                        <option>B</option>
                        <option>C</option>
                        <option>D</option>
                        <option>DG</option>
                        <option>DGR</option>
                        <option>FRZ</option>
                        <option>P</option>
                        <option>PR</option>
                        <option>PRIJEM</option>
                        <option>PLATFORMA</option>
                        <option>STREHA</option>
                        <option>1525</option>
                        <option>IZDAVANJE</option>
                    </select> </div>
                <div class="mb-3"> <label class="form-label">Tip pozicije:</label><br /> <input type="radio"
                        name="pozicijaTip" value="uvozna" checked /> Uvozna <input type="radio" name="pozicijaTip"
                        value="izvozna" class="ms-3" /> Izvozna </div>
            </div>
            <div class="modal-footer"> <button type="button" id="btnSave" class="btn btn-success">Sačuvaj</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Otkaži</button>
            </div>
        </div>
    </div>
</div>
<div id="uld-section" class="container mb-5">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4 text-center">ULD oprema</h2>
            <form id="uldForm"></form>
            <label class="mb-2">Filter po kompaniji:
                <select class="btn btn-primary" id="filterCompany">
                    <option value="">Sve</option>
                    <option value="Air Serbia">Air Serbia</option>
                    <option value="Lufthansa">Lufthansa</option>
                    <option value="Turkish Airlines">Turkish Airlines</option>
                    <option value="Hainan Airlines">Hainan Airlines</option>
                    <option value="DHL">DHL</option>
                </select>
            </label>
            <div class="responsive-table-wrap mb-4">
                <div class="responsive-table">
                    <table id="uldTable">
                        <thead>
                            <tr>
                                <th>Kompanija</th>
                                <th>Tip</th>
                                <th>Oznaka</th>
                                <th>Status</th>
                                <th>Akcije</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="paletes-section" class="container mb-5">
    <div class="row">
        <div class="col-md-6 offset-md-3 mb-3">
            <h2 class="text-center mb-4">PALETE</h2>
            <h4>Saldo po špedicijama</h4>
            <table id="saldoTable">
                <tr>
                    <th>Špediter</th>
                    <th>Trenutno paleta</th>
                </tr>
                <?php foreach ($spediters as $s): ?>
                    <tr>
                        <td><?= $s ?></td>
                        <td class="saldo">0</td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
        <div class="col-md-6 offset-md-3">
            <h4>Lista transakcija</h4>
            <div class="responsive-table-wrap mb-5">
                <div class="responsive-table">
                    <table id="transactionsTable">
                        <tr>
                            <th>Datum</th>
                            <th>Vreme</th>
                            <th>Tip</th>
                            <th>Špediter</th>
                            <th>Količina</th>
                            <th>Napomena</th>
                        </tr>
                    </table>
                </div>
            </div>
            <div id="archiveSection" class="mb-5" style="display:none;">
                <h2>Arhiva</h2>
                <div class="responsive-table-wrap mb-5">
                    <div class="responsive-table"></div>
                    <table id="archiveTable">
                        <tr>
                            <th>Datum</th>
                            <th>Vreme</th>
                            <th>Tip</th>
                            <th>Špediter</th>
                            <th>Količina</th>
                            <th>Napomena</th>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="earnings-section" class="container mb-5 earnings-container">
    <div class="row">
        <div class="col-12">
            <h2 class="text-center mb-5">ISPLATE</h2>
        </div>
        <div class="col-md-6 offset-md-3">
            <div class="text-muted"><em>Ovaj alat je do sada korišćen <span id="isplateStat"></span></em></div>
        </div>
        <div class="col-md-6 offset-md-3">
            <h2>Obračun plate</h2>
            <p id="salaryStats"></p>
            <form id="salaryForm" data-stat="Isplate">
                <section class="group">
                    <h3>Redovan rad</h3>
                    <label>Osnovna bruto zarada (RSD)</label>
                    <input class="btn btn-primary" id="osnovna_bruto" type="number" value="98405" required>

                    <label>Broj radnih sati u mesecu</label>
                    <input class="btn btn-primary" id="radni_sati" type="number" value="" required>

                    <label>Ostvareni radni sati</label>
                    <input class="btn btn-primary" id="ostvareni_sati" type="number" value="" step="0.5">
                </section>

                <section class="group">
                    <h3>Naknade zarade</h3>

                    <label><input id="stimulacija_cb" type="checkbox"> Uključi stimulaciju (10% od osnovne)</label>
                    <input class="btn btn-primary" id="stimulacija" type="number" value="0" readonly>

                    <label>Broj noćnih sati</label>
                    <input class="btn btn-primary" id="nocni_sati" type="number" step="0.5" value="0">

                    <label>Prekovremeni sati (opciono, ako želiš ručno)</label>
                    <input class="btn btn-primary" id="prekovremeni_sati" type="number" step="0.5" value="0"
                        placeholder="ako polje ostane 0, računa se automatski">

                    <label>Rad na praznike (sati)</label>
                    <input class="btn btn-primary" id="praznici_sati" type="number" step="0.5" value="0">

                    <label>Plaćeno odsustvo (sati)</label>
                    <input class="btn btn-primary" id="odsustvo_sati" type="number" step="0.5" value="0">

                    <label>Sezonski bonus</label>
                    <input class="btn btn-primary" id="sezonski_bonus" type="number" value="0">

                    <label>Minuli rad (%)</label>
                    <input class="btn btn-primary" id="minuli_rad" type="number" value="0" step="0.1">
                </section>
                <section class="group">
                    <h3>Naknada troškova i ostalo</h3>
                    <label>Topli obrok (fiksno)</label>
                    <input class="btn btn-primary" id="topli_obrok" type="number" value="9586">

                    <label>Regres (fiksno)</label>
                    <input class="btn btn-primary" id="regres" type="number" value="8987.16">

                    <label>Bonus bruto</label>
                    <input class="btn btn-primary" id="bonus_bruto" type="number" value="6888" step="0.01">

                    <label>Bonus ispravka (fiksno)</label>
                    <input class="btn btn-primary" id="bonus_ispravka" type="number" value="1906">
                </section>
                <section class="group">
                    <h3>Porezi i obustave</h3>
                    <label>Neoporezivi deo</label>
                    <input class="btn btn-primary" id="neoporezivi_deo" type="number" value="28423">

                    <label>Obustave</label>
                    <input class="btn btn-primary" id="obustave" type="number" value="0">
                </section>
                <div class="actions">
                    <button class="btn btn-success" type="submit">Izračunaj</button>
                    <button class="btn btn-danger" type="button" id="resetBtn">Resetuj</button>
                </div>
            </form>
            <div id="rezultat" class="rezultat"></div>
        </div>
    </div>
</div>
<div id="working-hours-section" class="container mb-5">
    <div class="row">
        <div class="col-12">
            <h2 class="text-center mb-4">RADNI DANI I SATI U 2025.</h2>
            <h4 class="mb-2">Broj radnih dana i časova po mesecima u 2025.</h4>
            <div class="responsive-table-wrap">
                <div class="responsive-table"></div>
                <table class="col table text-center table-bordered table-striped">
                    <thead>
                        <tr>
                            <th class="text-center w-20"><strong>Meseci 2025.</strong></th>
                            <th class="text-center"><strong>Broj radnih dana</strong></th>
                            <th class="text-center"><strong>Časovi rada</strong></th>
                        </tr>
                    </thead>
                    <tbody id="workdays-body"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div id="important-phones-section" class="container mb-5">
    <div class="row">
        <div class="bd-example-snippet bd-code-snippet">
            <div class="bd-example m-0 border-0">
                <div class="card-body" id="generalNotes">
                    <h2 class="card-title text-center">VAŽNI TELEFONI</h2>
                </div>
                <ul id="phones-list" class="list-group list-group-flush text-center"></ul>
            </div>
        </div>
    </div>
</div>
<div id="important-emails-section" class="container mb-5">
    <div class="row">
        <div class="bd-example-snippet bd-code-snippet">
            <div class="bd-example m-0 border-0">
                <div class="card-body" id="generalNotes">
                    <h2 class="card-title text-center">VAŽNI EMAILOVI</h2>
                </div>
                <ul id="emails-list" class="list-group list-group-flush text-center"></ul>
            </div>
        </div>
    </div>
</div>
<div id="shc-section" class="container mb-5">
    <div class="row">
        <div class="bd-example-snippet bd-code-snippet">
            <div class="bd-example m-0 border-0">
                <div class="card-body" id="generalNotes">
                    <h2 class="card-title text-center">SHC KODOVI</h2>
                </div>
                <ul id="shc-list" class="list-group list-group-flush"></ul>
            </div>
        </div>
    </div>
</div>
<div id="flights-section" class="container">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-3 text-center">RED LETENJA</h2>
            <div class="text-muted"><em>Ovaj alat je do sada korišćen <span id="redLetenjaStat"></span></em></div>
            <div class="controls">
                <label><input class="btn btn-primary" type="checkbox" id="chkDolazak" checked> Dolasci</label>
                <label><input class="btn btn-primary" type="checkbox" id="chkOdlazak" checked> Odlasci</label>
                <input class="btn btn-primary" type="date" id="datumFilter">
                <input class="btn btn-primary" type="text" id="letFilter" placeholder="Broj leta">
                <input class="btn btn-primary" class="btn btn-primary" type="text" id="statusFilter"
                    placeholder="Status">
                <button class="btn btn-primary" id="resetBtn">Resetuj</button>
                <button class="btn btn-primary" id="refreshBtn">Učitaj letove</button>
            </div>
            <div class="status" id="lastUpdate">Učitavam podatke...</div>
            <div class="responsive-table-wrap mb-5">
                <div class="responsive-table vh-50">
                    <table class="flight-table" id="tabela">
                        <thead>
                            <tr>
                                <th data-sort="tip">Tip</th>
                                <th data-sort="broj_leta">Broj leta</th>
                                <th data-sort="destinacija">Destinacija</th>
                                <th data-sort="st">Planirano</th>
                                <th>Očekivano</th>
                                <th data-sort="remark">Status</th>
                                <th>Datum</th>
                                <th>Gate/Bay</th>
                                <th>Terminal</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="stats-section" class="container mb-5 mt-5">
    <div class="row">
        <h2 class="text-center mb-5">📈 STATISTIKA <small class="text-muted">od 20.10.2025. do DANAS</small></h2>

        <?php if (empty($data)): ?>
            <p style="text-align:center;color:#666;">Još uvek nema podataka.</p>
        <?php else: ?>
            <table id="statsTable">
                <thead>
                    <tr>
                        <th>Kategorija</th>
                        <th>Dogadjaj</th>
                        <th>Broj korišćenja</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data as $category => $events): ?>
                        <?php foreach ($events as $event => $count): ?>
                            <tr>
                                <td class="category"><?= htmlspecialchars($category) ?></td>
                                <td><?= htmlspecialchars($event) ?></td>
                                <td><?= htmlspecialchars($count) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
@endsection

@push('scripts')
<!-- sazete deklaracije -->
<script>
    const input = document.getElementById('declaration');
    const status = document.getElementById('status');
    const last = document.getElementById('last');
    // Funkcija za prikaz poslednje vrednosti
    function loadLastValue() {
        fetch('../../api/declarations.php')
            .then(res => res.json())
            .then(data => {
                if (data && data.declaration) {
                    last.textContent = `${data.declaration} (${data.timestamp})`;
                } else {
                    last.textContent = "Nema podataka.";
                }
            })
            .catch(() => last.textContent = "Greška pri učitavanju.");
    }

    // Učitaj odmah pri pokretanju
    loadLastValue();

    // Ograniči unos na 4 cifre
    input.addEventListener('input', function () {
        if (this.value.length > 4) {
            this.value = this.value.slice(0, 4);
        }
    });

    // Snimi na blur
    input.addEventListener('blur', function () {
        const val = this.value.trim();

        if (!/^\d{4}$/.test(val)) {
            status.textContent = "Unesi tačno 4 cifre!";
            status.style.color = "red";
            return;
        }

        fetch('../../api/declarations.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'declaration=' + encodeURIComponent(val)
        })
            .then(response => response.text())
            .then(data => {
                status.textContent = data;
                status.style.color = "green";
                loadLastValue();
            })
            .catch(() => {
                status.textContent = "Greška pri snimanju!";
                status.style.color = "red";
            });
    });
</script>
<!-- najve -->
<script>
    const EXPORT_API = "../../api/flight-announcements-export.php";
    const IMPORT_API = "../../api/flight-announcements-import.php";

    async function loadFlights(api, containerId) {
        const res = await fetch(api + "?action=read");
        const flights = await res.json();
        const container = document.getElementById(containerId);
        container.innerHTML = "";

        // Sort descending po id
        flights.sort((a, b) => b.id - a.id).forEach(f => {
            const div = document.createElement("div");
            div.className = "announcement";
            if (f.completed) div.style.background = "#d4edda"; // zelena za završene

            // Prikaz polja po tipu leta
            let content = `<strong>Letovi: ${f.flight_number} | ${f.time || f.arrival_time || ''} | ${f.destination || f.origin || ''}</strong><br>`;

            if (f.total_awb !== undefined) {
                // Import let
                content += `
                Total AWB: ${f.total_awb} | Total PCs: ${f.total_pcs} | Total Wght: ${f.total_weight}kg<br>
                ULDs: ${(f.uld || []).map(u => u.qty ? `${u.type} (${u.qty})` : u.type).join(", ")}<br>
            `;
            } else {
                // Export let
                content += `
                Tip opreme: ${f.shipment_type?.toUpperCase() || ''}<br>
                Vrsta pošiljke: ${Array.isArray(f.shipment_category) ? f.shipment_category.join(', ') : f.shipment_category || ''}<br>
                AWBs:<br>
                ${(f.awbs || []).map(a => `${a.awb_prefix}-${a.awb_suffix} | Qty: ${a.quantity} | Weight: ${a.weight}kg`).join("<br>")}<br>
            `;
            }

            content += `Napomene: ${f.notes || ''}<br>`;
            if (!f.completed) content += `<button class="btn btn-primary mt-2" onclick="markCompleted('${api}', ${f.id}, this)">✔ Završeno</button>`;

            div.innerHTML = content;
            container.appendChild(div);
        });
    }

    async function markCompleted(api, id, btn) {
        await fetch(`${api}?action=complete&id=${id}`);
        btn.parentElement.style.background = "#d4edda"; // oboji div
        btn.remove(); // ukloni dugme
    }

    // --- Učitaj odvojeno ---
    loadFlights(EXPORT_API, "exportFlights");
    loadFlights(IMPORT_API, "importFlights");
</script>
<!-- export procedure -->
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const url = "../../data/export-doc-procedures.json";
        const table = document.querySelector("#aviocomp-table");

        fetch(url)
            .then(response => {
                if (!response.ok) {
                    throw new Error("Greška pri čitanju JSON fajla");
                }
                return response.json();
            })
            .then(data => {
                // Definišemo redosled i naslove kolona
                const columns = {
                    manifest: "MANIFEST",
                    gatepass: "GATEPASS",
                    weight_statement: "WEIGHT<br>STATEMENT",
                    notoc: "NOTOC",
                    dokumentacija: "DOCS",
                    tegovi: "TAG",
                    letovi: "FLIGHTS",
                    mejlovi: "EMAILS",
                    napomene: "Notes"
                };

                // --- THEAD ---
                const thead = document.createElement("thead");
                const headerRow = document.createElement("tr");

                // Prva kolona fiksna
                const thCompany = document.createElement("th");
                thCompany.classList.add("text-start");
                thCompany.innerHTML = "AVIO<br>COMPANIES";
                headerRow.appendChild(thCompany);

                // Dodaj ostale kolone po definisanom redosledu
                Object.values(columns).forEach(title => {
                    const th = document.createElement("th");
                    th.innerHTML = title;
                    headerRow.appendChild(th);
                });

                thead.appendChild(headerRow);
                table.appendChild(thead);

                // --- TBODY ---
                const tbody = document.createElement("tbody");

                Object.entries(data).forEach(([company, info]) => {
                    const row = document.createElement("tr");

                    // Prva ćelija = labela (ako postoji), inače samo šifra
                    const th = document.createElement("th");
                    th.scope = "row";
                    th.classList.add("text-start");
                    th.innerHTML = info.label ?? company;
                    row.appendChild(th);

                    // Ostale ćelije prema redosledu u "columns"
                    Object.keys(columns).forEach(key => {
                        if (key === "label") return; // preskoči labelu
                        const td = document.createElement("td");
                        td.innerHTML = info[key] ?? "";
                        row.appendChild(td);
                    });

                    tbody.appendChild(row);
                });

                table.appendChild(tbody);
            })
            .catch(err => {
                console.error("Došlo je do greške:", err);
            });
    });
</script>
<!-- beleske -->
<script>
    async function loadImportantNotes() {
        const res = await fetch("../../api/notes.php?action=read");
        const notes = await res.json();

        const container = document.getElementById("importantNotes");
        container.innerHTML = "";

        // filtriramo samo important beleške
        notes
            .filter(n => n.important)
            .sort((a, b) => b.id - a.id)
            .forEach(n => {
                const div = document.createElement("div");
                div.className = "note";

                // dodaj dodatnu klasu ako je important
                if (n.important) {
                    div.classList.add("important");
                }

                div.innerHTML = `<strong>[${n.category}]</strong> <em><u>${n.subject}</u></em>: ${n.note}`;
                container.appendChild(div);
            });
    }

    loadImportantNotes();
</script>
<!-- red letenja -->
<script>
    let sviLetovi = [];
    let poslednjeAzuriranje = null;
    let trenutniSort = { kolona: null, smer: 1 };

    async function ucitajLetove() {
        try {
            const res = await fetch("../../api/flights.php");
            const data = await res.json();
            sviLetovi = data;
            poslednjeAzuriranje = new Date();
            updateLastUpdate();
            filtriraj();
        } catch (e) {
            console.error("Greška pri učitavanju podataka:", e);
        }
    }

    function prikazi(podaci) {
        const tbody = document.querySelector("#tabela tbody");
        tbody.innerHTML = "";
        podaci.forEach(let => {
            const row = document.createElement("tr");
            row.innerHTML = `
                <td>${let.tip === "ID" ? "Odlazak" : "Dolazak"}</td>
                <td>${let.broj_leta}</td>
                <td>${let.destinacija}</td>
                <td>${let.st}</td>
                <td>${let.et}</td>
                <td>${let.remark}</td>
                <td>${let.datum}</td>
                <td>${let.gate_bay}</td>
                <td>${let.terminal}</td>
            `;
            tbody.appendChild(row);
        });
    }

    function filtriraj() {
        const dolazak = document.getElementById("chkDolazak").checked;
        const odlazak = document.getElementById("chkOdlazak").checked;
        const datum = document.getElementById("datumFilter").value;
        const letFilter = document.getElementById("letFilter").value.toUpperCase();
        const status = document.getElementById("statusFilter").value.toUpperCase();

        let filtrirani = sviLetovi.filter(l => {
            const tipOk = (dolazak && l.tip === "IA") || (odlazak && l.tip === "ID");
            const datMatch = !datum || l.datum.includes(formatirajDatum(datum));
            const letMatch = !letFilter || l.broj_leta.toUpperCase().includes(letFilter);
            const statMatch = !status || l.remark.toUpperCase().includes(status);
            return tipOk && datMatch && letMatch && statMatch;
        });

        if (trenutniSort.kolona) {
            filtrirani.sort((a, b) => {
                const valA = (a[trenutniSort.kolona] || "").toUpperCase();
                const valB = (b[trenutniSort.kolona] || "").toUpperCase();
                if (valA < valB) return -1 * trenutniSort.smer;
                if (valA > valB) return 1 * trenutniSort.smer;
                return 0;
            });
        }

        prikazi(filtrirani);
    }

    function resetuj() {
        document.getElementById("chkDolazak").checked = true;
        document.getElementById("chkOdlazak").checked = true;
        document.getElementById("datumFilter").value = danasnjiDatum();
        document.getElementById("letFilter").value = "";
        document.getElementById("statusFilter").value = "";
        trenutniSort = { kolona: null, smer: 1 };
        document.querySelectorAll("th").forEach(th => th.classList.remove("sort-asc", "sort-desc"));
        filtriraj();
    }

    function danasnjiDatum() {
        const d = new Date();
        const y = d.getFullYear();
        const m = String(d.getMonth() + 1).padStart(2, "0");
        const day = String(d.getDate()).padStart(2, "0");
        return `${y}-${m}-${day}`;
    }

    function formatirajDatum(d) {
        const [y, m, day] = d.split("-");
        const meseci = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
        return `${day}-${meseci[parseInt(m) - 1]}-${String(y).slice(-2)}`;
    }

    function updateLastUpdate() {
        const el = document.getElementById("lastUpdate");
        if (poslednjeAzuriranje) {
            const h = String(poslednjeAzuriranje.getHours()).padStart(2, "0");
            const m = String(poslednjeAzuriranje.getMinutes()).padStart(2, "0");
            const s = String(poslednjeAzuriranje.getSeconds()).padStart(2, "0");
            el.textContent = `Poslednje osvežavanje: ${h}:${m}:${s}`;
        }
    }

    // SORTIRANJE klikom na kolonu
    document.querySelectorAll("th[data-sort]").forEach(th => {
        th.addEventListener("click", () => {
            const kolona = th.dataset.sort;
            if (trenutniSort.kolona === kolona) {
                trenutniSort.smer *= -1;
            } else {
                trenutniSort.kolona = kolona;
                trenutniSort.smer = 1;
            }
            document.querySelectorAll("th").forEach(x => x.classList.remove("sort-asc", "sort-desc"));
            th.classList.add(trenutniSort.smer === 1 ? "sort-asc" : "sort-desc");
            filtriraj();
        });
    });

    // Eventi
    document.getElementById("chkDolazak").addEventListener("change", filtriraj);
    document.getElementById("chkOdlazak").addEventListener("change", filtriraj);
    document.getElementById("datumFilter").addEventListener("change", filtriraj);
    document.getElementById("letFilter").addEventListener("input", filtriraj);
    document.getElementById("statusFilter").addEventListener("input", filtriraj);
    document.getElementById("resetBtn").addEventListener("click", resetuj);
    document.getElementById("refreshBtn").addEventListener("click", ucitajLetove);

    // inicijalno - ne učitavamo letove, samo podešavamo datum
    document.getElementById("datumFilter").value = danasnjiDatum();
    filtriraj(); // prikaz prazne tabele dok ne klikne osveži
</script>
<!-- uld -->
<script>
    const api = "../../api/uld_ajax.php";

    async function fetchData(action, data = {}) {
        const formData = new FormData();
        formData.append("action", action);
        for (const key in data) formData.append(key, data[key]);
        const res = await fetch(api, { method: "POST", body: formData });
        return res.json();
    }

    async function loadTable() {
        const companyFilter = document.getElementById("filterCompany").value;
        const data = await fetchData("list");
        const tbody = document.querySelector("#uldTable tbody");
        tbody.innerHTML = "";

        data.filter(item => !companyFilter || item.company === companyFilter)
            .forEach(item => {
                const tr = document.createElement("tr");
                tr.dataset.id = item.id;
                tr.innerHTML = `
                <td>${item.company}</td>
                <td>${item.uldType}</td>
                <td>${item.uldCode}</td>
                <td class="${item.status === 'zadužen' ? 'zaduzen' : 'razduzen'}">${item.status}</td>
                <td>
                    <button class="btn btn-primary" onclick="toggleStatus('${item.id}')">${item.status === 'zadužen' ? 'Razduži' : 'Zaduži'}</button>
                </td>
            `;
                tbody.appendChild(tr);
            });
    }

    document.getElementById("uldForm").addEventListener("submit", async e => {
        e.preventDefault();
        const formData = new FormData(e.target);
        formData.set("uldCode", formData.get("uldCode").toUpperCase());
        await fetchData("add", Object.fromEntries(formData));
        e.target.reset();
        loadTable();
    });

    async function toggleStatus(id) {
        if (!confirm("Da li ste sigurni da želite da promenite status?")) return;
        await fetchData("toggle", { id });
        loadTable();
    }

    function startEdit(id) {
        const tr = document.querySelector(`tr[data-id="${id}"]`);
        const company = tr.children[0].innerText;
        const uldType = tr.children[1].innerText;
        const uldCode = tr.children[2].innerText;

        tr.classList.add("edit-row");
        tr.innerHTML = `
        <td>
            <select id="editCompany">
                <option ${company === "Air Serbia" ? "selected" : ""}>Air Serbia</option>
                <option ${company === "Lufthansa" ? "selected" : ""}>Lufthansa</option>
                <option ${company === "Turkish Airlines" ? "selected" : ""}>Turkish Airlines</option>
                <option ${company === "Hainan Airlines" ? "selected" : ""}>Hainan Airlines</option>
                <option ${company === "DHL" ? "selected" : ""}>DHL</option>
            </select>
        </td>
        <td>
            <select id="editUldType">
                <option ${uldType === "PMC" ? "selected" : ""}>PMC</option>
                <option ${uldType === "PKC" ? "selected" : ""}>PKC</option>
                <option ${uldType === "PAG" ? "selected" : ""}>PAG</option>
                <option ${uldType === "AKE" ? "selected" : ""}>AKE</option>
                <option ${uldType === "AKH" ? "selected" : ""}>AKH</option>
                <option ${uldType === "BULK" ? "selected" : ""}>BULK</option>
            </select>
        </td>
        <td><input type="text" id="editUldCode" value="${uldCode}"></td>
        <td>${tr.children[3].innerText}</td>
        <td>
            <button onclick="saveEdit('${id}')">Sačuvaj</button>
            <button onclick="loadTable()">Otkaži</button>
        </td>
    `;
    }
    async function saveEdit(id) {
        const company = document.getElementById("editCompany").value;
        const uldType = document.getElementById("editUldType").value;
        const uldCode = document.getElementById("editUldCode").value.toUpperCase();
        await fetchData("edit", { id, company, uldType, uldCode });
        loadTable();
    }
    document.getElementById("filterCompany").addEventListener("change", loadTable);
    loadTable();
</script>
<!-- palete -->
<script>
    const spediters = <?= json_encode($spediters) ?>;
    let transactions = [], archive = [];
    const saldoTable = document.getElementById("saldoTable");
    const transactionsTable = document.getElementById("transactionsTable");
    const archiveSection = document.getElementById("archiveSection");
    const archiveTable = document.getElementById("archiveTable");
    const form = document.getElementById("transactionForm");
    const resetBtn = document.getElementById("resetBtn");
    const showArchiveBtn = document.getElementById("showArchiveBtn");

    async function loadData() {
        const res = await fetch("../../api/paletes.php?fetch=all");
        const data = await res.json();
        transactions = data.transactions;
        archive = data.archive;
        renderTransactions();
        renderSaldo(true);
    }
    loadData();

    function renderTransactions() {
        transactionsTable.innerHTML = `<tr><th>Datum</th><th>Vreme</th><th>Tip</th><th>Špediter</th><th>Količina</th><th>Napomena</th></tr>`;
        [...transactions].reverse().forEach(t => {
            const tr = document.createElement("tr");
            tr.innerHTML = `<td>${t.date}</td><td>${t.time}</td><td>${t.type.charAt(0).toUpperCase() + t.type.slice(1)}</td><td>${t.spediter}</td><td>${t.quantity}</td><td>${t.note}</td>`;
            transactionsTable.appendChild(tr);
        });
    }

    function renderSaldo(skipAnimation = false) {
        [...saldoTable.rows].slice(1).forEach(row => {
            const spediter = row.cells[0].innerText;

            // računamo samo kao brojeve
            const sum = transactions.reduce((acc, t) => {
                if (t.spediter !== spediter) return acc;
                return acc + (t.type === 'unos' ? Number(t.quantity) : -Number(t.quantity));
            }, 0);

            const cell = row.cells[1];

            // uvek broj
            const oldVal = Number(cell.dataset.value || 0);
            const newVal = Number(sum);

            // čuvamo novi broj za sledeće animacije
            cell.dataset.value = newVal;

            // ako ne treba animacija
            if (skipAnimation || oldVal === newVal) {
                cell.innerText = newVal;
                cell.className = "saldo";
                if (newVal < 0) cell.classList.add("negative");
                return;
            }

            // ANIMACIJA — potpuno bez bugova
            const diff = newVal - oldVal;
            const step = diff / 20; // 20 koraka animacije
            let current = oldVal;

            if (cell.animInterval) clearInterval(cell.animInterval);

            cell.animInterval = setInterval(() => {
                current += step;

                // ako prelazi, zaustavi
                if ((step > 0 && current >= newVal) || (step < 0 && current <= newVal)) {
                    current = newVal;
                    clearInterval(cell.animInterval);
                }

                cell.innerText = Math.round(current);
            }, 20);

            cell.className = "saldo";
            if (newVal < 0) cell.classList.add("negative");
        });
    }

    form.addEventListener("submit", async e => {
        e.preventDefault();
        const fd = new FormData(form);
        try {
            const res = await fetch("../api/paletes.php", { method: "POST", body: fd });
            const result = await res.json();
            if (result.success) {
                transactions = result.transactions;
                archive = result.archive;
                renderTransactions();
                renderSaldo();
                form.reset();
            }
        } catch (err) { console.error(err); }
    });
</script>
<!-- radni sati -->
<script>
    fetch('../../api/working-hours.php')
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('workdays-body');
            tbody.innerHTML = ''; // očisti pre dodavanja

            data.forEach(item => {
                const row = document.createElement('tr');
                row.classList.add('rwd-td');

                row.innerHTML = `
        <td data-th="Mesec" class="bg-dark-gray text-center-mobile">${item.mesec}</td>
        <td class="text-center text-center-mobile" data-th="Broj mogućih radnih dana u mesecu">${item.radni_dani}</td>
        <td class="text-center text-center-mobile" data-th="Broj mogućih časova rada u mesecu">${item.casovi}</td>
      `;

                tbody.appendChild(row);
            });
        })
        .catch(err => console.error('Greška pri učitavanju podataka:', err));
</script>
<!-- isplate -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('salaryForm');
        const rezultat = document.getElementById('rezultat');
        const stimulacija_cb = document.getElementById('stimulacija_cb');
        const stimulacija_input = document.getElementById('stimulacija');
        const osnovna_input = document.getElementById('osnovna_bruto');
        const resetBtn = document.getElementById('resetBtn');
        const bonus_bruto_input = document.getElementById('bonus_bruto');

        const fixedMenuOffset = 60; // prilagodi visini svog fiksnog menija

        // Automatski obračun stimulacije
        stimulacija_cb.addEventListener('change', () => {
            const osnovna = parseFloat(osnovna_input.value) || 0;
            stimulacija_input.value = stimulacija_cb.checked ? (osnovna * 0.10).toFixed(2) : 0;
        });

        osnovna_input.addEventListener('input', () => {
            const osnovna = parseFloat(osnovna_input.value) || 0;
            if (stimulacija_cb.checked) stimulacija_input.value = (osnovna * 0.10).toFixed(2);
            if (!bonus_bruto_input.dataset.manual) bonus_bruto_input.value = (osnovna * 0.07).toFixed(2);
        });

        bonus_bruto_input.addEventListener('input', () => {
            bonus_bruto_input.dataset.manual = true;
        });

        // Submit forme sa enter ili klikom
        form.addEventListener('submit', async (e) => {
            e.preventDefault(); // sprečava refresh

            rezultat.innerHTML = '<p>Računam…</p>';

            // Prikupljanje podataka iz inputa
            const data = {};
            form.querySelectorAll('input, select, textarea').forEach(input => {
                data[input.id] = input.type === 'checkbox' ? input.checked : parseFloat(input.value) || 0;
            });

            try {
                const res = await fetch('../../api/earnings.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const json = await res.json();

                if (json.error) {
                    rezultat.innerHTML = `<div class="err">${json.error}</div>`;
                    return;
                }

                // Prikaz rezultata (tvoj postojeći HTML)
                rezultat.innerHTML = `
                <h3>Rezultat obračuna: neto isplata <strong>${Number(json.neto_isplata).toLocaleString('sr-RS')} RSD</strong></h3>
                <div class="box">
                    <h4>Redovan rad</h4>
                    <p><strong>Bruto (osnovna):</strong> ${Number(json.bruto).toLocaleString('sr-RS')} RSD</p>
                    <p><strong>Neto (osnovna):</strong> ${Number(json.neto_osnovna).toLocaleString('sr-RS')} RSD</p>
                    <p><strong>Satnica:</strong> ${Number(json.satnica).toLocaleString('sr-RS')} RSD</p>
                </div>
                <div class="box">
                    <h4>Naknade zarade</h4>
                    <p><strong>Stimulacija:</strong> ${Number(json.stimulacija).toLocaleString('sr-RS')} RSD</p>
                    <p><strong>Sezonski bonus:</strong> ${Number(json.sezonski_bonus).toLocaleString('sr-RS')} RSD</p>
                    <p><strong>Prekovremeni (${json.prekovremeni_sati}h):</strong> ${Number(json.bruto_prekovremeni).toLocaleString('sr-RS')} RSD</p>
                    <p><strong>Noćni rad:</strong> ${Number(json.bruto_nocni).toLocaleString('sr-RS')} RSD</p>
                    <p><strong>Rad na praznike:</strong> ${Number(json.bruto_praznici).toLocaleString('sr-RS')} RSD</p>
                    <p><strong>Plaćeno odsustvo:</strong> ${Number(json.bruto_odsustvo).toLocaleString('sr-RS')} RSD</p>
                    <p><strong>Minuli rad (${json.minuli_rad_proc}%):</strong> ${Number(json.bruto_minuli_rad).toLocaleString('sr-RS')} RSD</p>
                </div>
                <div class="box">
                    <h4>Naknada troškova & ostalo</h4>
                    <p><strong>Topli obrok:</strong> ${Number(json.topli_obrok).toLocaleString('sr-RS')} RSD</p>
                    <p><strong>Regres:</strong> ${Number(json.regres).toLocaleString('sr-RS')} RSD</p>
                    <p><strong>Bonus bruto:</strong> ${Number(json.bonus_bruto).toLocaleString('sr-RS')} RSD</p>
                    <p><strong>Bonus ispravka:</strong> ${Number(json.bonus_ispravka).toLocaleString('sr-RS')} RSD</p>
                </div>
                <div class="box">
                    <h4>Porezi i doprinosi</h4>
                    <p><strong>Bruto ukupno:</strong> ${Number(json.bruto_ukupno).toLocaleString('sr-RS')} RSD</p>
                    <p><strong>Osnovica za porez:</strong> ${Number(json.osnovica_za_porez).toLocaleString('sr-RS')} RSD</p>
                    <p><strong>Porez (10%):</strong> ${Number(json.porez).toLocaleString('sr-RS')} RSD</p>
                    <p><strong>PIO (14%):</strong> ${Number(json.pio).toLocaleString('sr-RS')} RSD</p>
                    <p><strong>Zdravstveno (5.15%):</strong> ${Number(json.zdravstveno).toLocaleString('sr-RS')} RSD</p>
                    <p><strong>Nezaposlenost (0.75%):</strong> ${Number(json.nezaposlenost).toLocaleString('sr-RS')} RSD</p>
                </div>
                <h3>Ukupna neto isplata: <strong>${Number(json.neto_isplata).toLocaleString('sr-RS')} RSD</strong></h3>
            `;

                // scroll do rezultata sa offset-om za fixed menu
                const topPos = rezultat.getBoundingClientRect().top + window.scrollY - fixedMenuOffset;
                window.scrollTo({ top: topPos, behavior: 'smooth' });

            } catch (err) {
                console.error(err);
                rezultat.innerHTML = `<div class="err">Greška u komunikaciji sa serverom.</div>`;
            }
        });

        resetBtn.addEventListener('click', () => {
            form.reset();
            stimulacija_input.value = 0;
            stimulacija_cb.checked = false;
            rezultat.innerHTML = '';
            bonus_bruto_input.dataset.manual = false;
        });
    });

</script>
<!-- export airserbia procedure -->
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const url = "../../data/export-as-doc-procedures.json";
        const table = document.querySelector("#export-as-doc-procedures-table");

        fetch(url)
            .then(response => {
                if (!response.ok) {
                    throw new Error("Greška pri čitanju JSON fajla");
                }
                return response.json();
            })
            .then(data => {
                // Definišemo redosled i naslove kolona
                const columns = {
                    doc_prepare: "PRIPRIPREMA<br>DOKUMENTACIJE",
                    binder: "REGISTRATOR",
                    kos: "KOS",
                    customs: "CARINA",
                    envelope: "KOVERTA",
                    above_envelope: "NA KOVERTI",
                    coordinator: "ŠEF SMENE",
                    pir: "PIR",
                    uld: "ULD",
                    flights: "LETOVI",
                    notes: "Napomene",
                };

                // --- THEAD ---
                const thead = document.createElement("thead");
                const headerRow = document.createElement("tr");

                // Prva kolona fiksna
                const thCompany = document.createElement("th");
                thCompany.classList.add("text-start");
                thCompany.innerHTML = "DESTINACIJE";
                headerRow.appendChild(thCompany);

                // Dodaj ostale kolone po definisanom redosledu
                Object.values(columns).forEach(title => {
                    const th = document.createElement("th");
                    th.innerHTML = title;
                    headerRow.appendChild(th);
                });

                thead.appendChild(headerRow);
                table.appendChild(thead);

                // --- TBODY ---
                const tbody = document.createElement("tbody");

                Object.entries(data).forEach(([company, info]) => {
                    const row = document.createElement("tr");

                    // Prva ćelija = labela (ako postoji), inače samo šifra
                    const th = document.createElement("th");
                    th.scope = "row";
                    th.classList.add("text-start");
                    th.innerHTML = info.label ?? company;
                    row.appendChild(th);

                    // Ostale ćelije prema redosledu u "columns"
                    Object.keys(columns).forEach(key => {
                        if (key === "label") return; // preskoči labelu
                        const td = document.createElement("td");
                        td.innerHTML = info[key] ?? "";
                        row.appendChild(td);
                    });

                    tbody.appendChild(row);
                });

                table.appendChild(tbody);
            })
            .catch(err => {
                console.error("Došlo je do greške:", err);
            });
    });
</script>
<!-- phones -->
<script>
    fetch('../../data/phones.json')
        .then(response => response.json())
        .then(data => {
            const list = document.getElementById('phones-list');

            // Iteriramo kroz ključeve objekta
            for (const label in data) {
                if (data.hasOwnProperty(label)) {
                    const li = document.createElement('li');
                    li.className = 'list-group-item';
                    li.innerHTML = `<strong>${label}</strong> - ${data[label]}`;
                    list.appendChild(li);
                }
            }
        })
        .catch(error => {
            console.error('Greška pri učitavanju JSON-a:', error);
        });
</script>
<!-- emails -->
<script>
    fetch('../../data/emails.json')
        .then(response => response.json())
        .then(data => {
            const list = document.getElementById('emails-list');

            // Iteriramo kroz ključeve objekta
            for (const label in data) {
                if (data.hasOwnProperty(label)) {
                    const li = document.createElement('li');
                    li.className = 'list-group-item';
                    li.innerHTML = `<strong>${label}</strong> - ${data[label]}`;
                    list.appendChild(li);
                }
            }
        })
        .catch(error => {
            console.error('Greška pri učitavanju JSON-a:', error);
        });
</script>
<!-- shc -->
<script>
    fetch('../../data/shc.json')
        .then(response => response.json())
        .then(data => {
            const list = document.getElementById('shc-list');

            // Iteriramo kroz ključeve objekta
            for (const label in data) {
                if (data.hasOwnProperty(label)) {
                    const li = document.createElement('li');
                    li.className = 'list-group-item';
                    li.innerHTML = `<strong>${label}</strong> - ${data[label]}`;
                    list.appendChild(li);
                }
            }
        })
        .catch(error => {
            console.error('Greška pri učitavanju JSON-a:', error);
        });
</script>
<!-- downloads -->
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const container = document.querySelector("#downloads-content");

        fetch("../../data/downloads.json")
            .then((res) => res.json())
            .then((data) => {
                container.innerHTML = ""; // očisti prethodni sadržaj

                data.forEach((item) => {
                    const card = document.createElement("div");
                    card.classList.add("col");

                    card.innerHTML = `
                    <a target="_blank" href="../../${item.link}" class="card text-decoration-none downloadsBtn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="180" role="img"
                            aria-label="Placeholder: ${item.name}">
                            <title>${item.name}</title>
                            <defs>
                                <linearGradient id="bg-gradient" x1="1" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#481780" />
                                    <stop offset="100%" stop-color="#00a0fe" />
                                </linearGradient>
                            </defs>
                            <rect width="100%" height="100%" fill="url(#bg-gradient)" />
                            <text x="50%" y="50%" text-anchor="middle" dominant-baseline="middle" font-size="12"
                                fill="#dee2e6">${item.name}</text>
                        </svg>
                        <div class="card-body text-center">
                            <span class="btn btn-primary">PREUZMI</span>
                        </div>
                    </a>
                `;

                    container.appendChild(card);
                });
            })
            .catch((err) => console.error("Greška pri učitavanju JSON-a:", err));
    });
</script>
<!-- locations -->
<script>
    const uvozneDiv = document.getElementById("uvozne");
    const izvozneDiv = document.getElementById("izvozne");
    const statEl = document.getElementById("statistika");
    const modal = new bootstrap.Modal(document.getElementById("pozModal"));

    let pozicije = [];
    let filterStatus = "sve";
    let filterVisina = "sve";
    let filterTip = "sve";

    function prikaziDatumIzmene() {
        fetch("../../api/locations.php?action=lastModified")
            .then((res) => res.json())
            .then((data) => {
                if (data.lastModified) {
                    document.getElementById("lastModified").textContent =
                        "Datum i vreme poslednje izmene (server cash time): " + data.lastModified + "h";
                }
            });
    }

    document.addEventListener("DOMContentLoaded", prikaziDatumIzmene);

    fetch("../../api/locations.php?action=lastModified")
        .then((res) => res.json())
        .then((data) => {
            if (data.lastModified) {
                document.getElementById("lastModified").textContent =
                    "Datum i vreme poslednje izmene (server cash time): " + data.lastModified + "h";
            }
        });

    // Učitavanje pozicija
    function ucitajPozicije() {
        fetch("../../api/locations.php?action=get")
            .then((res) => res.json())
            .then((data) => {
                pozicije = data;
                prikaziPozicije();
            });
    }

    // Funkcije za visinu/nisku poziciju
    function daLiJeVisoka(poz) {
        const zadnji = poz.naziv.trim().slice(-1);
        return zadnji === "5";
    }

    function daLiJeNiska(poz) {
        const zadnji = poz.naziv.trim().slice(-1);
        return zadnji === "1";
    }

    // Filtriranje
    function filtriraj(poz) {
        if (filterStatus === "slobodne" && poz.zauzeta) return false;
        if (filterStatus === "zauzete" && !poz.zauzeta) return false;
        if (filterVisina === "visoke" && !daLiJeVisoka(poz)) return false;
        if (filterVisina === "niske" && !daLiJeNiska(poz)) return false;
        if (filterTip !== "sve" && poz.tip !== filterTip) return false;
        return true;
    }

    // Prikaz pozicija
    function prikaziPozicije() {
        uvozneDiv.innerHTML = "";
        izvozneDiv.innerHTML = "";

        let zauzete = 0,
            slobodneVisoke = 0,
            slobodneNiske = 0;

        ["uvozna", "izvozna"].forEach((tip) => {
            const container = tip === "uvozna" ? uvozneDiv : izvozneDiv;
            const filtered = pozicije.filter((p) => p.tip === tip && filtriraj(p));

            // Grupisanje po regalu
            const poRegalima = {};
            filtered.forEach((p) => {
                if (!poRegalima[p.regal]) poRegalima[p.regal] = [];
                poRegalima[p.regal].push(p);
                if (p.zauzeta) zauzete++;
                else if (daLiJeVisoka(p)) slobodneVisoke++;
                else slobodneNiske++;
            });

            const accId = tip + "Accordion";
            const accDiv = document.createElement("div");
            accDiv.className = "accordion";
            accDiv.id = accId;

            Object.keys(poRegalima)
                .sort()
                .forEach((regal, i) => {
                    const collapseId = accId + "_collapse_" + i;
                    const headerId = accId + "_header_" + i;

                    const accItem = document.createElement("div");
                    accItem.className = "accordion-item";

                    accItem.innerHTML = `
                <h2 class="accordion-header" id="${headerId}">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#${collapseId}" aria-expanded="false">
                        Regal ${regal}
                    </button>
                </h2>
                <div id="${collapseId}" class="accordion-collapse collapse">
                    <div class="accordion-body" id="body_${collapseId}"></div>
                </div>
            `;

                    accDiv.appendChild(accItem);

                    const bodyDiv = accItem.querySelector(`#body_${collapseId}`);
                    poRegalima[regal].forEach((p) => {
                        const div = document.createElement("div");
                        div.className = `pozicija ${p.zauzeta ? "zauzeta" : ""}`;
                        div.dataset.id = p.id;
                        div.innerHTML = `<span class="nazivPozicije">${p.naziv}</span>`;

                        // Klik za toggle zauzeta i vizuelno ažuriranje
                        div.onclick = () => toggleZauzeta(p.id);

                        // Dugmad za edit i delete
                        const btnEdit = document.createElement("button");
                        btnEdit.textContent = "Edit";
                        btnEdit.className = "btn btn-sm btn-warning ms-auto";
                        btnEdit.onclick = (e) => {
                            e.stopPropagation();
                            otvoriModal(p);
                        };

                        const btnDel = document.createElement("button");
                        btnDel.textContent = "Obriši";
                        btnDel.className = "btn btn-sm btn-danger ms-2";
                        btnDel.onclick = (e) => {
                            e.stopPropagation();
                            obrisiPoziciju(p.id);
                        };

                        div.append(btnEdit, btnDel);
                        bodyDiv.appendChild(div);
                    });
                });

            container.appendChild(accDiv);
        });

        statEl.textContent = `Ukupno: ${pozicije.length} | Slobodne: ${pozicije.length - zauzete
            } (Visoke: ${slobodneVisoke}, Niske: ${slobodneNiske}) | Zauzete: ${zauzete}`;
    }

    // Toggle zauzeta pozicija i update statistike
    function toggleZauzeta(id) {
        const poz = pozicije.find((p) => p.id == id);
        if (!poz) return;
        poz.zauzeta = !poz.zauzeta;

        // Sačuvaj otvorene accordion-e
        const openAccordions = Array.from(
            document.querySelectorAll(".accordion-collapse.show")
        ).map((el) => el.id);

        // Prikazi pozicije ponovo
        prikaziPozicije();

        // Ponovo otvori prethodno otvorene
        openAccordions.forEach((id) => {
            const collapse = document.getElementById(id);
            const button = collapse
                ?.closest(".accordion-item")
                ?.querySelector(".accordion-button");
            if (collapse && button) {
                collapse.classList.add("show");
                button.classList.remove("collapsed");
            }
        });

        // Update statistike
        updateStatistika();
    }

    // Update statistike
    function updateStatistika() {
        const ukupno = pozicije.length;
        const zauzete = document.querySelectorAll(".pozicija.zauzeta").length;
        let slobodneVisoke = 0;
        let slobodneNiske = 0;

        pozicije.forEach((p) => {
            const div = document.querySelector(`.pozicija[data-id="${p.id}"]`);
            if (div && !div.classList.contains("zauzeta")) {
                if (daLiJeVisoka(p)) slobodneVisoke++;
                else if (daLiJeNiska(p)) slobodneNiske++;
            }
        });

        statEl.textContent = `Ukupno: ${ukupno} | Slobodne: ${ukupno - zauzete
            } (Visoke: ${slobodneVisoke}, Niske: ${slobodneNiske}) | Zauzete: ${zauzete}`;
    }

    // Modal
    function otvoriModal(p = null) {
        document.getElementById("pozicijaId").value = p ? p.id : "";
        document.getElementById("pozicijaNaziv").value = p ? p.naziv : "";
        document.getElementById("pozicijaRegal").value = p ? p.regal : "";
        const radio = document.querySelectorAll('input[name="pozicijaTip"]');
        radio.forEach(
            (r) => (r.checked = p ? r.value === p.tip : r.value === "uvozna")
        );
        modal.show();
    }

    // Add / Save
    document.getElementById("btnAdd").onclick = () => otvoriModal();
    document.getElementById("btnSave").onclick = () => {
        const id = document.getElementById("pozicijaId").value;
        const naziv = document.getElementById("pozicijaNaziv").value.trim();
        const tip = document.querySelector('input[name="pozicijaTip"]:checked').value;
        const regal = document.getElementById("pozicijaRegal").value.trim();
        if (!naziv) return alert("Unesi naziv pozicije.");
        if (!regal) return alert("Izaberi regal.");

        const formData = new FormData();
        formData.append("id", id);
        formData.append("naziv", naziv);
        formData.append("tip", tip);
        formData.append("regal", regal);

        fetch("../../api/locations.php?action=save", {
            method: "POST",
            body: formData,
        }).then(() => {
            modal.hide();
            ucitajPozicije();
        });
    };

    // Delete
    function obrisiPoziciju(id) {
        if (confirm("Obrisati ovu poziciju?")) {
            fetch("../../api/locations.php?action=delete&id=" + id).then(() =>
                ucitajPozicije()
            );
        }
    }

    // Sačuvaj i ponovo otvori accordion
    function sacuvajOtvoreneAccordion() {
        return Array.from(document.querySelectorAll(".accordion-collapse.show")).map(
            (el) => el.id
        );
    }

    function ponovoOtvoriAccordion(openAccordions) {
        openAccordions.forEach((id) => {
            const collapse = document.getElementById(id);
            const button = collapse
                ?.closest(".accordion-item")
                ?.querySelector(".accordion-button");
            if (collapse && button) {
                collapse.classList.add("show");
                button.classList.remove("collapsed");
            }
        });
    }

    // Filteri
    document.getElementById("filterStatus").onchange = (e) => {
        const open = sacuvajOtvoreneAccordion();
        filterStatus = e.target.value;
        prikaziPozicije();
        ponovoOtvoriAccordion(open);
    };
    document.getElementById("filterVisina").onchange = (e) => {
        const open = sacuvajOtvoreneAccordion();
        filterVisina = e.target.value;
        prikaziPozicije();
        ponovoOtvoriAccordion(open);
    };
    document.getElementById("filterTip").onchange = (e) => {
        const open = sacuvajOtvoreneAccordion();
        filterTip = e.target.value;
        prikaziPozicije();
        ponovoOtvoriAccordion(open);
    };
    document.getElementById("btnReset").onclick = () => {
        const open = sacuvajOtvoreneAccordion();
        document.getElementById("filterStatus").value = "sve";
        document.getElementById("filterVisina").value = "sve";
        document.getElementById("filterTip").value = "sve";
        filterStatus = filterVisina = filterTip = "sve";
        prikaziPozicije();
        ponovoOtvoriAccordion(open);
    };

    // Automatski velika slova
    document
        .getElementById("pozicijaNaziv")
        .addEventListener(
            "input",
            (e) => (e.target.value = e.target.value.toUpperCase())
        );
    document
        .getElementById("pozicijaRegal")
        .addEventListener(
            "input",
            (e) => (e.target.value = e.target.value.toUpperCase())
        );

    ucitajPozicije();

</script>
<!-- stats -->
<script src="../../js/stats.js" defer></script>
<script defer>
    document.addEventListener('DOMContentLoaded', () => {
        // brojimo otvaranje stranice
        recordStat('Učitavanje stranice', 'Dashboard | Magacin');
        // brojimo klik na dugme
        document.getElementById('refreshBtn').addEventListener('click', () => {
            recordStat('Učitavanje', 'Red letenja');
        });
        // brojimo blur inputa
        document.getElementById('declaration').addEventListener('blur', () => {
            recordStat('Upisivanje', 'Deklaracija za nalepnice');
        });
        // brojimo klik na downloads dugme
        document.addEventListener('click', (e) => {
            if (e.target.closest('.downloadsBtn')) {
                recordStat('Preuzimanje', 'Fajlova');
            }
        });
        // funkcija koja proverava da li se widget pojavio
        function attachKofiClickListener() {
            const widget = document.querySelector('[id^="kofi-widget-overlay-"]');
            if (widget) {
                widget.addEventListener('click', () => {
                    console.log('✅ Kliknuto na Ko-fi dugme!');
                    recordStat('Pokušaj', 'Ko-fi donacije');
                });
                console.log('🎯 Event listener dodat na Ko-fi widget.');
                return true;
            }
            return false;
        }
        // pokušaj svakih 500ms dok se ne pojavi
        const checkInterval = setInterval(() => {
            if (attachKofiClickListener()) clearInterval(checkInterval);
        }, 500);


        // prikaz brojaca za ucitavanja stranice
        showStat("Učitavanje stranice", "Dashboard | Magacin", "pageViewStat");
        // prikaz brojaca za ucitavanje reda letenja
        showStat("Učitavanje", "Red letenja", "redLetenjaStat");
        // prikaz brojaca za nalepnica
        showStat("Upisivanje", "Deklaracija za nalepnice", "deklaracijeStat");
        // prikaz brojaca za isplate
        showStat("Popunjavanje", "Isplate", "isplateStat");
        // prikaz brojaca za downloads
        showStat("Preuzimanje", "Fajlova", "downloadsStat");
    });
</script>
@endpush