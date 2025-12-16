const uvozneDiv = document.getElementById("uvozne");
const izvozneDiv = document.getElementById("izvozne");
const statEl = document.getElementById("statistika");
const modal = new bootstrap.Modal(document.getElementById("pozModal"));

let pozicije = [];
let filterStatus = "sve";
let filterVisina = "sve";
let filterTip = "sve";

function prikaziDatumIzmene() {
	fetch("api/locations.php?action=lastModified")
		.then((res) => res.json())
		.then((data) => {
			if (data.lastModified) {
				document.getElementById("lastModified").textContent =
					"Datum i vreme poslednje izmene (server cash time): " +
					data.lastModified +
					"h";
			}
		});
}

document.addEventListener("DOMContentLoaded", prikaziDatumIzmene);

fetch("api/locations.php?action=lastModified")
	.then((res) => res.json())
	.then((data) => {
		if (data.lastModified) {
			document.getElementById("lastModified").textContent =
				"Datum i vreme poslednje izmene (server cash time): " +
				data.lastModified +
				"h";
		}
	});

// Učitavanje pozicija
function ucitajPozicije() {
	fetch("api/locations.php?action=get")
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

	statEl.textContent = `Ukupno: ${pozicije.length} | Slobodne: ${
		pozicije.length - zauzete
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

	statEl.textContent = `Ukupno: ${ukupno} | Slobodne: ${
		ukupno - zauzete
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

	fetch("api/locations.php?action=save", {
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
		fetch("api/locations.php?action=delete&id=" + id).then(() =>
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
