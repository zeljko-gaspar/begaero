const uvozneDiv = document.getElementById("uvozne");
const izvozneDiv = document.getElementById("izvozne");
const statEl = document.getElementById("statistika");
const modal = new bootstrap.Modal(document.getElementById("pozModal"));

const API = "/api/locations";

let pozicije = [];
let filterStatus = "sve";
let filterVisina = "sve";
let filterTip = "sve";

// ------------------ Funkcije ------------------

async function ucitajPozicije() {
    const res = await fetch(API);
    pozicije = await res.json();
    prikaziPozicije();
    prikaziDatumIzmene();
}

function daLiJeVisoka(poz) {
    return poz.naziv.trim().slice(-1) === "5";
}

function daLiJeNiska(poz) {
    return poz.naziv.trim().slice(-1) === "1";
}

function filtriraj(poz) {
    if (filterStatus === "slobodne" && poz.zauzeta) return false;
    if (filterStatus === "zauzete" && !poz.zauzeta) return false;
    if (filterVisina === "visoke" && !daLiJeVisoka(poz)) return false;
    if (filterVisina === "niske" && !daLiJeNiska(poz)) return false;
    if (filterTip !== "sve" && poz.tip !== filterTip) return false;
    return true;
}

// ------------------ Prikaz ------------------

function prikaziPozicije() {
    uvozneDiv.innerHTML = "";
    izvozneDiv.innerHTML = "";

    let zauzete = 0,
        slobodneVisoke = 0,
        slobodneNiske = 0;

    ["uvozna", "izvozna"].forEach((tip) => {
        const container = tip === "uvozna" ? uvozneDiv : izvozneDiv;
        const filtered = pozicije.filter((p) => p.tip === tip && filtriraj(p));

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

                    div.onclick = () => toggleZauzeta(p.id);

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

// ------------------ Toggle ------------------
// helper: sačuvaj trenutno otvorene accordion-e (vraća niz id-eva)
function sacuvajOtvoreneAccordion() {
    return Array.from(
        document.querySelectorAll(".accordion-collapse.show")
    ).map((el) => el.id);
}

// helper: ponovo otvori accordion-e po id-evima
function ponovoOtvoriAccordion(openIds = []) {
    openIds.forEach((id) => {
        const collapse = document.getElementById(id);
        if (!collapse) return;
        // prikaži collapse
        collapse.classList.add("show");
        // ukloni 'collapsed' klasu sa dugmeta u header-u
        const button = collapse
            .closest(".accordion-item")
            ?.querySelector(".accordion-button");
        if (button) button.classList.remove("collapsed");
    });
}
async function toggleZauzeta(id) {
    // sačuvaj koji su trenutno otvoreni
    const openAcc = sacuvajOtvoreneAccordion();

    // uradi toggle na serveru
    await fetch(`${API}/${id}/toggle`, { method: "PUT" });

    // ponovo isiči podatke i rerenderuj accordion
    await ucitajPozicije();

    // i vratimo stare otvorene accordion-e (ako još postoje u novom DOM-u)
    ponovoOtvoriAccordion(openAcc);
}

// ------------------ Modal ------------------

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

document.getElementById("btnAdd").onclick = () => otvoriModal();

document.getElementById("btnSave").onclick = async () => {
    const id = document.getElementById("pozicijaId").value;
    const naziv = document.getElementById("pozicijaNaziv").value.trim();
    const tip = document.querySelector(
        'input[name="pozicijaTip"]:checked'
    ).value;
    const regal = document.getElementById("pozicijaRegal").value.trim();

    if (!naziv) return alert("Unesi naziv pozicije.");
    if (!regal) return alert("Izaberi regal.");

    const body = { naziv, tip, regal };

    const url = id ? `${API}/${id}` : API;
    const method = id ? "PUT" : "POST";

    await fetch(url, {
        method,
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(body),
    });

    modal.hide();
    ucitajPozicije();
};

// ------------------ Delete ------------------

async function obrisiPoziciju(id) {
    if (!confirm("Obrisati ovu poziciju?")) return;
    await fetch(`${API}/${id}`, { method: "DELETE" });
    ucitajPozicije();
}

// ------------------ Filteri ------------------

document.getElementById("filterStatus").onchange = (e) => {
    filterStatus = e.target.value;
    ucitajPozicije();
};
document.getElementById("filterVisina").onchange = (e) => {
    filterVisina = e.target.value;
    ucitajPozicije();
};
document.getElementById("filterTip").onchange = (e) => {
    filterTip = e.target.value;
    ucitajPozicije();
};
document.getElementById("btnReset").onclick = () => {
    filterStatus = filterVisina = filterTip = "sve";
    document.getElementById("filterStatus").value = "sve";
    document.getElementById("filterVisina").value = "sve";
    document.getElementById("filterTip").value = "sve";
    ucitajPozicije();
};

// ------------------ Datum poslednje izmene ------------------

function prikaziDatumIzmene() {
    const dates = pozicije.map((p) => new Date(p.updated_at));
    if (!dates.length) return;
    const last = new Date(Math.max.apply(null, dates));
    document.getElementById("lastModified").textContent =
        "Datum i vreme poslednje izmene: " + last.toLocaleString();
}

// ------------------ Automatski velika slova ------------------

document.getElementById("pozicijaNaziv").addEventListener("input", (e) => {
    e.target.value = e.target.value.toUpperCase();
});
document.getElementById("pozicijaRegal").addEventListener("input", (e) => {
    e.target.value = e.target.value.toUpperCase();
});

// ------------------ Init ------------------

ucitajPozicije();
