<style>
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    th,
    td {
        border: 1px solid #ccc;
        padding: 8px;
        text-align: center;
    }

    th {
        background: #f2f2f2;
    }

    button {
        padding: 5px 10px;
        margin: 2px;
        cursor: pointer;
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
        padding-top: 55px;
    }

    @media only screen and (max-width: 991px) {
        body {
            padding-top: 45px;
        }
    }
</style>
</head>

<main>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="my-5 text-center">ULD OPREMA</h1>

                <form id="uldForm">
                    <div class="form-group">
                        <label>Avio kompanija:
                            <select class="btn btn-primary" name="company" required>
                                <option value="">--Izaberi--</option>
                                <option value="Air Serbia">Air Serbia</option>
                                <option value="Lufthansa">Lufthansa</option>
                                <option value="Turkish Airlines">Turkish Airlines</option>
                                <option value="Hainan Airlines">Hainan Airlines</option>
                                <option value="DHL">DHL</option>
                            </select>
                        </label>
                    </div>
                    <div class="form-group">
                        <label>Tip ULD-a:
                            <select class="btn btn-primary" name="uldType" required>
                                <option value="">--Izaberi--</option>
                                <option value="PMC">PMC</option>
                                <option value="PKC">PKC</option>
                                <option value="PAG">PAG</option>
                                <option value="PGE">PGE</option>
                                <option value="AKE">AKE</option>
                                <option value="AKH">AKH</option>
                                <option value="BULK">BULK</option>
                            </select>
                        </label>
                    </div>
                    <div class="form-group">
                        <label>Oznaka ULD-a:
                            <input class="btn btn-primary" type="text" name="uldCode" required>
                        </label>
                    </div>
                    <div class="form-group">
                        <button class="btn btn-primary" type="submit">Dodaj</button>
                    </div>





                </form>

                <label>Filter po kompaniji:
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


                <button class="btn danger mb-5" id="deleteRazduzeniBtn">Obriši sve razdužene za izabranu
                    kompaniju</button>

            </div>
        </div>
    </div>
</main>
<script>
    const api = "../api/uld_ajax.php";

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
                    <button class="btn btn-primary" onclick="startEdit('${item.id}')">Izmeni</button>
                    <button class="btn btn-primary" onclick="deleteItem('${item.id}')">Obriši</button>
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

    async function deleteItem(id) {
        if (!confirm("Obrisati ovaj zapis?")) return;
        await fetchData("delete", { id });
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

    document.getElementById("deleteRazduzeniBtn").addEventListener("click", async () => {
        const company = document.getElementById("filterCompany").value;
        if (!company) return alert("Izaberi kompaniju iz filtera!");
        if (!confirm("Da li ste sigurni da želite obrisati sve razdužene ULD-ove za " + company + "?")) return;
        await fetchData("deleteRazduzeni", { company });
        loadTable();
    });

    document.getElementById("filterCompany").addEventListener("change", loadTable);

    loadTable();
</script>