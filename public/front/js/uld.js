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

	data
		.filter((item) => !companyFilter || item.company === companyFilter)
		.forEach((item) => {
			const tr = document.createElement("tr");
			tr.dataset.id = item.id;
			tr.innerHTML = `
                <td>${item.company}</td>
                <td>${item.uldType}</td>
                <td>${item.uldCode}</td>
                <td class="${
									item.status === "zadužen" ? "zaduzen" : "razduzen"
								}">${item.status}</td>
                <td>
                    <button class="btn btn-primary" onclick="toggleStatus('${
											item.id
										}')">${
				item.status === "zadužen" ? "Razduži" : "Zaduži"
			}</button>
                    <button class="btn btn-primary" onclick="startEdit('${
											item.id
										}')">Izmeni</button>
                    <button class="btn btn-primary" onclick="deleteItem('${
											item.id
										}')">Obriši</button>
                </td>
            `;
			tbody.appendChild(tr);
		});
}

document.getElementById("uldForm").addEventListener("submit", async (e) => {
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

document
	.getElementById("deleteRazduzeniBtn")
	.addEventListener("click", async () => {
		const company = document.getElementById("filterCompany").value;
		if (!company) return alert("Izaberi kompaniju iz filtera!");
		if (
			!confirm(
				"Da li ste sigurni da želite obrisati sve razdužene ULD-ove za " +
					company +
					"?"
			)
		)
			return;
		await fetchData("deleteRazduzeni", { company });
		loadTable();
	});

document.getElementById("filterCompany").addEventListener("change", loadTable);

loadTable();
