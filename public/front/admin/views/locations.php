<style>
    body {
        padding-top: 55px;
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

    @media only screen and (max-width: 991px) {
        body {
            padding-top: 45px;
        }
    }
</style>

<main class="container mt-5">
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
    <div class="mb-3 text-center"> <button id="btnAdd" class="btn btn-primary btn-sm">Dodaj poziciju</button> </div>
    <div id="statistika" class="mb-4 fw-bold text-center"></div>
    <div class="mb-4 fw-bold text-center">
        <p id="lastModified" class="text-muted"></p>
    </div>
    <h4>Uvozne pozicije</h4>
    <div id="uvozne" class="mb-5"></div>
    <h4>Izvozne pozicije</h4>
    <div id="izvozne"></div>
</main> <!-- Modal -->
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
        fetch("../api/locations.php?action=lastModified")
            .then((res) => res.json())
            .then((data) => {
                if (data.lastModified) {
                    document.getElementById("lastModified").textContent =
                        "Datum i vreme poslednje izmene (server cash time): " + data.lastModified + "h";
                }
            });
    }

    document.addEventListener("DOMContentLoaded", prikaziDatumIzmene);

    fetch("../api/locations.php?action=lastModified")
        .then((res) => res.json())
        .then((data) => {
            if (data.lastModified) {
                document.getElementById("lastModified").textContent =
                    "Datum i vreme poslednje izmene (server cash time): " + data.lastModified + "h";
            }
        });

    // Učitavanje pozicija
    function ucitajPozicije() {
        fetch("../api/locations.php?action=get")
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

        fetch("../api/locations.php?action=save", {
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
            fetch("../api/locations.php?action=delete&id=" + id).then(() =>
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