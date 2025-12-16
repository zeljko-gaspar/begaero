// flight-announcements-export.js (modern, robust)
(function () {
    // PROVERI: window.apiRoutes mora biti definisan u Blade-u pre učitavanja ovog fajla
    const API_URL =
        window.apiRoutes?.flightAnnouncements || "/api/flight-export";
    const CLEAR_URL = window.apiRoutes?.clearAll || "/api/flight-export/clear";

    let awbs = [];
    let editingFlightId = ""; // koristi se samo za UI (popunjavanje forme)

    /* -------------------- API HELPERS -------------------- */
    async function apiGet(url) {
        const res = await fetch(url, { credentials: "same-origin" });
        if (!res.ok) throw new Error(`GET ${url} -> ${res.status}`);
        return res.json();
    }

    async function apiPost(url, data) {
        const res = await fetch(url, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            credentials: "same-origin",
            body: JSON.stringify(data),
        });
        if (!res.ok) throw new Error(`POST ${url} -> ${res.status}`);
        return res.json();
    }

    async function apiDelete(url) {
        const res = await fetch(url, {
            method: "DELETE",
            credentials: "same-origin",
        });
        if (!res.ok) throw new Error(`DELETE ${url} -> ${res.status}`);
        return res.json();
    }

    async function apiPatch(url, data = {}) {
        const res = await fetch(url, {
            method: "PATCH",
            headers: { "Content-Type": "application/json" },
            credentials: "same-origin",
            body: Object.keys(data).length ? JSON.stringify(data) : null,
        });
        if (!res.ok) throw new Error(`PATCH ${url} -> ${res.status}`);
        return res.json();
    }

    /* -------------------- DOM HELPERS -------------------- */
    function qs(id) {
        return document.getElementById(id);
    }
    function qsel(selector, ctx = document) {
        return ctx.querySelector(selector);
    }

    /* -------------------- AUTO POPULATE -------------------- */
    function initAutoPopulate() {
        const sel = qs("flight_number");
        if (!sel) return;
        sel.addEventListener("change", function () {
            const selected = this.selectedOptions[0];
            if (!selected) return;
            qs("time").value = selected.dataset.time || "";
            qs("destination").value = selected.dataset.destination || "";
            qs("awb_prefix").value = selected.dataset.prefix || "";
        });
    }

    /* -------------------- AWB CRUD (render + delegation) -------------------- */
    function renderAWBs() {
        const container = qs("awbList");
        if (!container) return;
        container.innerHTML = "";
        awbs.forEach((a, index) => {
            const row = document.createElement("div");
            row.className = "awb-item mb-2 d-flex align-items-center gap-2";
            row.innerHTML = `
        <div class="grow">${a.awb_prefix}-${a.awb_suffix} | Količina: ${a.quantity} | Težina: ${a.weight}kg</div>
        <button type="button" class="btn btn-sm btn-primary awb-edit" data-index="${index}">✏️</button>
        <button type="button" class="btn btn-sm btn-danger awb-delete" data-index="${index}">🗑️</button>
      `;
            container.appendChild(row);
        });
    }

    function initAwbDelegation() {
        const container = qs("awbList");
        if (!container) return;
        container.addEventListener("click", (e) => {
            const btn = e.target.closest("button");
            if (!btn) return;
            if (btn.classList.contains("awb-edit")) {
                const idx = parseInt(btn.dataset.index, 10);
                if (Number.isFinite(idx)) startEditAwb(idx);
            }
            if (btn.classList.contains("awb-delete")) {
                const idx = parseInt(btn.dataset.index, 10);
                if (Number.isFinite(idx) && confirm("Obrisati ovaj AWB?")) {
                    awbs.splice(idx, 1);
                    renderAWBs();
                }
            }
        });
    }

    function startEditAwb(index) {
        const a = awbs[index];
        if (!a) return;
        qs("awb_suffix").value = a.awb_suffix;
        qs("awb_quantity").value = a.quantity;
        qs("awb_weight").value = a.weight;
        qs("awbId").value = index;
    }

    function initAwbAddButton() {
        const btn = qs("addAwbBtn");
        if (!btn) return;
        btn.addEventListener("click", () => {
            const suffix = qs("awb_suffix").value.trim();
            const quantity = parseInt(qs("awb_quantity").value, 10) || 0;
            const weight = parseFloat(qs("awb_weight").value) || 0;
            const prefix = qs("awb_prefix").value || "";

            if (!suffix || !prefix) {
                alert("Prefix i suffix su obavezni");
                return;
            }
            if (!/^\d{4}$/.test(suffix)) {
                alert("Suffix mora imati tačno 4 cifre");
                return;
            }

            const awbData = {
                awb_prefix: prefix,
                awb_suffix: suffix,
                quantity,
                weight,
            };
            const idField = qs("awbId").value;
            if (idField !== "") {
                const idx = parseInt(idField, 10);
                awbs[idx] = awbData;
            } else {
                awbs.push(awbData);
            }

            qs("awb_suffix").value = "";
            qs("awb_quantity").value = "";
            qs("awb_weight").value = "";
            qs("awbId").value = "";
            renderAWBs();
        });
    }

    /* -------------------- FLIGHT FORM SUBMIT -------------------- */
    function initFormSubmit() {
        const form = qs("flightForm");
        if (!form) return;
        form.addEventListener("submit", async (e) => {
            e.preventDefault();

            const id = qs("flightId").value || "";
            const flight_number = qs("flight_number").value;
            const destination = qs("destination").value;
            const shipment_type = document.querySelector(
                'input[name="shipment_type"]:checked'
            )?.value;
            const notes = qs("notes").value || "";
            const time = qs("time").value || "";

            const shipment_category = [];
            if (qs("category_goods")?.checked) shipment_category.push("Roba");
            if (qs("category_mail")?.checked) shipment_category.push("Pošta");

            if (!flight_number || !shipment_type) {
                alert("Broj leta i vrsta pošiljke su obavezni");
                return;
            }

            try {
                // Napomena: backend trenutno očekuje POST za kreiranje.
                // Ako želiš update (izmena zapisa), dodaj PATCH rutu u backend i ovde pozovi PATCH.
                const payload = {
                    id,
                    flight_number,
                    destination,
                    time,
                    shipment_type,
                    shipment_category,
                    notes,
                    awbs,
                };
                await apiPost(API_URL, payload);

                form.reset();
                awbs = [];
                qs("awbId").value = "";
                renderAWBs();
                await loadFlights();
            } catch (err) {
                console.error(err);
                alert("Greška pri slanju podataka. Pogledaj konzolu.");
            }
        });
    }

    /* -------------------- LOAD FLIGHTS + RENDER -------------------- */
    async function loadFlights() {
        try {
            const flights = await apiGet(API_URL);
            const container = qs("announcements");
            if (!container) return;
            container.innerHTML = "";

            flights
                .sort((a, b) => b.id - a.id)
                .forEach((f) => {
                    const div = document.createElement("div");
                    div.className = "announcement p-2 mb-2 border";
                    if (f.completed) div.style.background = "#d4edda";

                    const cats = Array.isArray(f.shipment_category)
                        ? f.shipment_category.join(", ")
                        : f.shipment_category || "";
                    const awbHtml =
                        (f.awbs || [])
                            .map(
                                (a) =>
                                    `${a.awb_prefix}-${a.awb_suffix} | Količina: ${a.quantity} | Težina: ${a.weight}kg`
                            )
                            .join("<br>") || "<em>Nema AWB unosa.</em>";

                    div.innerHTML = `
          <strong>Let: ${f.flight_number} | ${f.time} | ${
                        f.destination
                    } | ${String(f.shipment_type).toUpperCase()}</strong><br>
          Kategorija: ${cats}<br>
          Napomena: ${f.notes || ""}<br>
          AWBs:<br>${awbHtml}<br><br>

          <div class="d-flex gap-2">
            <button class="btn btn-sm btn-primary action-edit" data-id="${
                f.id
            }">✏️</button>
            <button class="btn btn-sm btn-danger action-delete" data-id="${
                f.id
            }">🗑️</button>
            ${
                !f.completed
                    ? `<button class="btn btn-sm btn-success action-complete" data-id="${f.id}">✔️ Završeno</button>`
                    : ""
            }
          </div>
        `;
                    container.appendChild(div);
                });
        } catch (err) {
            console.error("loadFlights error:", err);
        }
    }

    /* -------------------- ACTION DELEGATION (edit/delete/complete) -------------------- */
    function initActionDelegation() {
        const container = qs("announcements");
        if (!container) return;
        container.addEventListener("click", async (e) => {
            const btn = e.target.closest("button");
            if (!btn) return;
            const id = btn.dataset.id;
            if (!id) return;

            // EDIT
            if (btn.classList.contains("action-edit")) {
                await handleEdit(parseInt(id, 10));
                return;
            }

            // DELETE
            if (btn.classList.contains("action-delete")) {
                if (!confirm("Obrisati ovaj let?")) return;
                try {
                    await apiDelete(`${API_URL}/${id}`);
                    await loadFlights();
                } catch (err) {
                    console.error(err);
                    alert("Greška pri brisanju.");
                }
                return;
            }

            // COMPLETE
            if (btn.classList.contains("action-complete")) {
                try {
                    // backend: PATCH /api/flight-announcements-export/{id}/complete
                    await apiPatch(`${API_URL}/${id}/complete`);
                    await loadFlights();
                } catch (err) {
                    console.error(err);
                    alert("Greška pri označavanju kao završeno.");
                }
                return;
            }
        });
    }

    /* -------------------- handleEdit (popuni formu iz API) -------------------- */
    async function handleEdit(id) {
        try {
            const flights = await apiGet(API_URL);
            const f = flights.find((x) => x.id === id);
            if (!f) {
                alert("Let nije pronađen.");
                return;
            }

            qs("flightId").value = f.id;
            qs("flight_number").value = f.flight_number;
            qs("time").value = f.time;
            qs("destination").value = f.destination;
            qs("awb_prefix").value = f.awbs?.[0]?.awb_prefix || "";
            const radio = document.querySelector(
                `input[name="shipment_type"][value="${f.shipment_type}"]`
            );
            if (radio) radio.checked = true;
            qs("notes").value = f.notes || "";
            qs("category_goods").checked = Array.isArray(f.shipment_category)
                ? f.shipment_category.includes("Roba")
                : String(f.shipment_category).includes("Roba");
            qs("category_mail").checked = Array.isArray(f.shipment_category)
                ? f.shipment_category.includes("Pošta")
                : String(f.shipment_category).includes("Pošta");

            awbs = f.awbs || [];
            renderAWBs();
            // scroll to form for visibility
            qs("flight_number").scrollIntoView({
                behavior: "smooth",
                block: "center",
            });
        } catch (err) {
            console.error(err);
            alert("Greška pri učitavanju podataka za uređivanje.");
        }
    }

    /* -------------------- CLEAR ALL -------------------- */
    function initClearAll() {
        const btn = qs("clearAllBtn");
        if (!btn) return;
        btn.addEventListener("click", async () => {
            if (!confirm("Da li ste sigurni da želite obrisati SVE letove?"))
                return;
            try {
                await apiDelete(CLEAR_URL);
                await loadFlights();
            } catch (err) {
                console.error(err);
                alert("Greška pri brisanju svih.");
            }
        });
    }

    /* -------------------- INIT -------------------- */
    function init() {
        initAutoPopulate();
        initAwbDelegation();
        initAwbAddButton();
        initFormSubmit();
        initActionDelegation();
        initClearAll();
        // inicijalno
        loadFlights();
        // debug
        console.log("FlightAnnouncementsExport JS loaded. API_URL:", API_URL);
    }

    // ako je DOM već spreman, inicijalizuj odmah; inače čekaj
    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", init);
    } else {
        init();
    }

    // expose funkcije ako želiš (NEOBAVEZNO)
    window.loadFlights = loadFlights;
    window.startEditAwb = startEditAwb;
})();
