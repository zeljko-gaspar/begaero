<?php
$spediters = ["Milšped", "MM", "Transfera"];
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

    .absolute-center-center {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 11;
    }

    .absolute-top100-center {
        position: absolute;
        top: 100px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 11;
    }

    .fs-70 {
        font-size: 70px;
    }
</style>

@extends('layouts.admin')

@section('title', 'ŠPEDICIJE')

@section('content')
<main class="home-page position-relative">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 absolute-top100-center">
                <h1 class="text-center text-white fs-70">ŠPEDICIJE</h1>
            </div>
        </div>
    </div>
</main>
<div class="text-muted"><em>Ova stranica je do sada učitana <span id="pageViewStat"></span></em></div>

<div class="container mb-5 mt-5">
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
@endsection

@push('scripts')
<script>
    let transactions = [], archive = [];
    const saldoTable = document.getElementById("saldoTable");
    const transactionsTable = document.getElementById("transactionsTable");
    const archiveSection = document.getElementById("archiveSection");
    const archiveTable = document.getElementById("archiveTable");
    const form = document.getElementById("transactionForm");
    const resetBtn = document.getElementById("resetBtn");
    const showArchiveBtn = document.getElementById("showArchiveBtn");

    async function loadData() {
        const res = await fetch("/api/paletes");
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
            const res = await fetch("../../api/paletes.php", { method: "POST", body: fd });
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
{{-- <script src="{{ asset('assets/js/paletes.js') }}"></script> --}}

<script src="/js/stats.js"></script>
<script>
    // brojimo otvaranje stranice
    recordStat('Učitavanje stranice', 'Dashboard | Špedicije');
    // prikaz brojaca za ucitavanja stranice
    showStat("Učitavanje stranice", "Dashboard | Špedicije", "pageViewStat");
</script>
@endpush