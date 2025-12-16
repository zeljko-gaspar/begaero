<?php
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

@section('title', 'AVIO KOMPANIJE')

@section('content')
<main class="home-page position-relative">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 absolute-top100-center">
                <h1 class="text-center text-white fs-70">AVIO KOMPANIJE</h1>
            </div>
        </div>
    </div>
</main>
<div class="text-muted"><em>Ova stranica je do sada učitana <span id="pageViewStat"></span></em></div>

<div class="container mb-5 mt-5">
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
@endsection

@push('scripts')

{{-- <script>
    const api = "/api/uld";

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
                <option ${uldType === "PGE" ? "selected" : ""}>PGE</option>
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
</script> --}}
<script>
window.uldApi = {
    list: "{{ url('api/uld') }}",
    store: "{{ url('api/uld') }}",
    toggle: "{{ url('api/uld') }}/",
    update: "{{ url('api/uld') }}/",
    delete: "{{ url('api/uld') }}/",
    deleteRazduzeni: "{{ url('api/uld/company') }}/",
};
</script>
<script src="{{ asset('assets/js/uld.js') }}"></script>
<!-- stats -->
<script src="/js/stats.js"></script>
<script>
    // brojimo otvaranje stranice
    recordStat('Učitavanje stranice', 'Dashboard | Avio kompanije');
    // prikaz brojaca za ucitavanja stranice
    showStat("Učitavanje stranice", "Dashboard | Avio kompanije", "pageViewStat");
</script>
@endpush