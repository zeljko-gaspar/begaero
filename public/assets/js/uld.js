async function apiGet(url) {
    const res = await fetch(url);
    return res.json();
}

async function apiSend(url, method, data = null) {
    const options = { method, headers: {} };

    if (data) {
        options.headers["Content-Type"] = "application/json";
        options.body = JSON.stringify(data);
    }

    const res = await fetch(url, options);
    return res.json();
}

async function loadTable() {
    const companyFilter = document.getElementById("filterCompany").value;
    const tbody = document.querySelector("#uldTable tbody");

    tbody.innerHTML = `<tr><td colspan="5">Učitavanje...</td></tr>`;

    const data = await apiGet(window.uldApi.list);

    tbody.innerHTML = "";

    data.filter(
        (item) => !companyFilter || item.company === companyFilter
    ).forEach((item) => {
        const tr = document.createElement("tr");
        tr.dataset.id = item.id;

        tr.innerHTML = `
                <td>${item.company}</td>
                <td>${item.uldType}</td>
                <td>${item.uldCode}</td>
                <td class="${
                    item.status === "zadužen" ? "zaduzen" : "razduzen"
                }">
                    ${item.status}
                </td>
                <td>
                    <button class="btn btn-primary" onclick="toggleStatus('${
                        item.id
                    }')">
                        ${item.status === "zadužen" ? "Razduži" : "Zaduži"}
                    </button>

                    <button class="btn btn-primary" onclick="startEdit('${
                        item.id
                    }')">
                        Izmeni
                    </button>

                    <button class="btn btn-primary" onclick="deleteItem('${
                        item.id
                    }')">
                        Obriši
                    </button>
                </td>
            `;

        tbody.appendChild(tr);
    });
}

document.getElementById("uldForm").addEventListener("submit", async (e) => {
    e.preventDefault();

    const formData = new FormData(e.target);

    const data = {
        company: formData.get("company"),
        uldType: formData.get("uldType"),
        uldCode: formData.get("uldCode").toUpperCase(),
    };

    await apiSend(window.uldApi.store, "POST", data);
    e.target.reset();
    loadTable();
});

async function toggleStatus(id) {
    if (!confirm("Da li želite da promenite status?")) return;

    await apiSend(window.uldApi.toggle + id + "/toggle", "PUT");
    loadTable();
}

async function deleteItem(id) {
    if (!confirm("Obrisati ovaj zapis?")) return;

    await apiSend(window.uldApi.delete + id, "DELETE");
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
                <option ${
                    company === "Air Serbia" ? "selected" : ""
                }>Air Serbia</option>
                <option ${
                    company === "Lufthansa" ? "selected" : ""
                }>Lufthansa</option>
                <option ${
                    company === "Turkish Airlines" ? "selected" : ""
                }>Turkish Airlines</option>
                <option ${
                    company === "Hainan Airlines" ? "selected" : ""
                }>Hainan Airlines</option>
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

        <td><input id="editUldCode" value="${uldCode}"></td>
        <td>${tr.children[3].innerText}</td>

        <td>
            <button onclick="saveEdit('${id}')">Sačuvaj</button>
            <button onclick="loadTable()">Otkaži</button>
        </td>
    `;
}

async function saveEdit(id) {
    const data = {
        company: document.getElementById("editCompany").value,
        uldType: document.getElementById("editUldType").value,
        uldCode: document.getElementById("editUldCode").value.toUpperCase(),
    };

    await apiSend(window.uldApi.update + id, "PUT", data);
    loadTable();
}

document
    .getElementById("deleteRazduzeniBtn")
    .addEventListener("click", async () => {
        const company = document.getElementById("filterCompany").value;

        if (!company) {
            alert("Izaberite kompaniju!");
            return;
        }

        if (!confirm("Obrisati sve razdužene ULD-ove za " + company + "?"))
            return;

        await apiSend(
            window.uldApi.deleteRazduzeni + company + "/razduzeni",
            "DELETE"
        );

        loadTable();
    });

document.getElementById("filterCompany").addEventListener("change", loadTable);

loadTable();
