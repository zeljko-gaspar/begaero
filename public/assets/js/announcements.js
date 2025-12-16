// assets/js/announcements.js
document.addEventListener("DOMContentLoaded", () => {
    /* -------------------- CONFIG / ROUTES -------------------- */
    const mode = window.pageSettings?.mode || "home"; // "home", "import", "export"

    const API = {
        import: {
            fetch: window.apiRoutes?.flightImports || "/api/flight-imports",
            delete: window.apiRoutes?.deleteImport || "/api/flight-imports",
            complete: window.apiRoutes?.completeImport || "/api/flight-imports",
            clear:
                window.apiRoutes?.clearImports || "/api/flight-imports/clear",
        },
        export: {
            fetch:
                window.apiRoutes?.flightAnnouncements ||
                window.apiRoutes?.flightExports ||
                "/api/flight-export",
            delete:
                window.apiRoutes?.deleteExport ||
                window.apiRoutes?.flightAnnouncements ||
                "/api/flight-export",
            complete:
                window.apiRoutes?.completeExport ||
                window.apiRoutes?.flightAnnouncements ||
                "/api/flight-export",
            clear:
                window.apiRoutes?.clearAll ||
                window.apiRoutes?.clearExports ||
                "/api/flight-export/clear",
        },
        home: {
            imports:
                window.apiRoutes?.homeImports ||
                window.apiRoutes?.flightImports ||
                "/api/flight-imports",
            exports:
                window.apiRoutes?.homeExports ||
                window.apiRoutes?.flightAnnouncements ||
                "/api/flight-export",
        },
    };

    /* -------------------- DOM HELPERS -------------------- */
    const qs = (id) => document.getElementById(id);
    const qsel = (sel, ctx = document) => ctx.querySelector(sel);

    /* -------------------- COMMON HELPERS -------------------- */
    async function fetchJson(url, opts = {}) {
        const res = await fetch(url, opts);
        if (!res.ok)
            throw new Error(`Fetch error: ${res.status} ${res.statusText}`);
        return res.json();
    }

    // convert possible "HH:MM AM/PM" to "HH:MM" 24h or clean already 24h strings
    function formatTime24(timeStr) {
        if (!timeStr) return "";
        // if it's already "HH:MM" just return normalized
        if (/^\d{1,2}:\d{2}$/.test(timeStr)) {
            const [h, m] = timeStr.split(":");
            return `${String(h).padStart(2, "0")}:${String(m).padStart(
                2,
                "0"
            )}`;
        }
        // try to parse AM/PM
        const match = timeStr.match(/(\d{1,2}):(\d{2})\s*(AM|PM)/i);
        if (!match) return timeStr;
        let hours = parseInt(match[1], 10);
        const minutes = match[2];
        const mod = match[3].toUpperCase();
        if (mod === "PM" && hours < 12) hours += 12;
        if (mod === "AM" && hours === 12) hours = 0;
        return `${String(hours).padStart(2, "0")}:${String(minutes).padStart(
            2,
            "0"
        )}`;
    }

    // simpler formatter for home small display
    function formatTimeHome(timeStr) {
        return formatTime24(timeStr);
    }

    /* -------------------- IMPORT (full page) -------------------- */
    async function initImport() {
        const importsDiv = qs("import-announcements");
        const form = qs("importForm");
        const clearAllBtn = qs("clearAll");

        if (!importsDiv) return; // not an import page

        async function loadImports() {
            importsDiv.innerHTML = "Učitavanje...";
            try {
                const data = await fetchJson(API.import.fetch);
                renderImports(data);
            } catch (err) {
                console.error(err);
                importsDiv.innerHTML = "<p>Greška pri učitavanju najava.</p>";
            }
        }

        function renderImports(list) {
            if (!list || list.length === 0) {
                importsDiv.innerHTML = "<p>Nema unetih najava.</p>";
                return;
            }
            importsDiv.innerHTML = "";
            list.forEach((flight) => {
                const div = document.createElement("div");
                div.className = "p-3 mb-3 border rounded announcements-wrapper";
                if (flight.completed)
                    div.classList.add("bg-light", "text-muted");

                // build ULD badges from model: ulds have 'type' and 'quantity'
                let ulds = "";
                (flight.ulds || []).forEach((u) => {
                    // protect against different shapes
                    const type = u.type ?? u.uld_number ?? "ULD";
                    const qty = u.quantity ?? u.qty ?? 1;
                    ulds += `<span class="badge bg-info me-1">${type} x${qty}</span>`;
                });

                div.innerHTML = `
                    <div class="d-flex justify-content-between">
                        <strong>${flight.flight_number}</strong>
                        <span>${formatTime24(flight.arrival_time)}</span>
                    </div>
                    <div>Origin: <strong>${flight.origin}</strong></div>
                    <div>AWB: ${flight.total_awb ?? "-"}</div>
                    <div>PCS: ${flight.total_pcs ?? "-"}</div>
                    <div>Weight: ${flight.total_weight ?? "-"}</div>
                    <div>ULDs: ${ulds}</div>
                    <div>Napomena: ${flight.notes ?? ""}</div>
                    <div class="mt-2 d-flex gap-2">
                        <button class="btn btn-warning btn-sm" data-edit="${
                            flight.id
                        }">Izmeni</button>
                        <button class="btn btn-danger btn-sm" data-delete="${
                            flight.id
                        }">Obriši</button>
                        <button class="btn btn-success btn-sm" data-complete="${
                            flight.id
                        }" ${
                    flight.completed ? "disabled" : ""
                }>Završeno</button>
                    </div>
                `;
                importsDiv.appendChild(div);
            });
        }

        // submit (add / edit)
        form?.addEventListener("submit", async (e) => {
            e.preventDefault();
            const formData = {
                id: qs("flightId")?.value || null,
                flight_number: qs("flight_number")?.value,
                arrival_time: qs("arrival_time")?.value,
                origin: qs("origin")?.value,
                total_awb: qs("total_awb")?.value,
                total_pcs: qs("total_pcs")?.value,
                total_weight: qs("total_weight")?.value,
                notes: qs("notes")?.value,
                uld_types: [
                    qs("uld_bulk")?.checked && "Bulk x1",
                    qs("uld_pmc")?.checked && `PMC x${qs("pmc_qty")?.value}`,
                    qs("uld_aka")?.checked && `AKA x${qs("aka_qty")?.value}`,
                ].filter(Boolean),
            };

            try {
                await fetch(API.import.fetch, {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify(formData),
                });
                form.reset();
                await loadImports();
            } catch (err) {
                console.error(err);
            }
        });

        // delegate buttons (edit/delete/complete)
        document.addEventListener("click", async (e) => {
            const editBtn = e.target.closest("[data-edit]");
            if (editBtn && importsDiv.contains(editBtn)) {
                const id = editBtn.dataset.edit;
                try {
                    const flights = await fetchJson(API.import.fetch);
                    const f = flights.find((x) => x.id == id);
                    if (!f) return;
                    qs("flightId").value = f.id;
                    qs("flight_number").value = f.flight_number;
                    qs("arrival_time").value = formatTime24(f.arrival_time);
                    qs("origin").value = f.origin;
                    qs("total_awb").value = f.total_awb ?? "";
                    qs("total_pcs").value = f.total_pcs ?? "";
                    qs("total_weight").value = f.total_weight ?? "";
                    qs("notes").value = f.notes ?? "";
                } catch (err) {
                    console.error(err);
                }
            }

            const deleteBtn = e.target.closest("[data-delete]");
            if (deleteBtn && importsDiv.contains(deleteBtn)) {
                const id = deleteBtn.dataset.delete;
                if (
                    !confirm(
                        "Da li ste sigurni da želite da obrišete ovaj let?"
                    )
                )
                    return;
                try {
                    await fetch(`${API.import.delete}/${id}`, {
                        method: "DELETE",
                    });
                    await loadImports();
                } catch (err) {
                    console.error(err);
                }
            }

            const completeBtn = e.target.closest("[data-complete]");
            if (completeBtn && importsDiv.contains(completeBtn)) {
                const id = completeBtn.dataset.complete;
                try {
                    const res = await fetch(
                        `${API.import.complete}/${id}/complete`,
                        { method: "PATCH" }
                    );
                    if (res.ok) {
                        completeBtn.disabled = true;
                        completeBtn
                            .closest(".p-3")
                            ?.classList.add("bg-light", "text-muted");
                    }
                } catch (err) {
                    console.error(err);
                }
            }
        });

        clearAllBtn?.addEventListener("click", async () => {
            if (!confirm("Obrisati sve najave?")) return;
            try {
                await fetch(API.import.clear, { method: "DELETE" });
                await loadImports();
            } catch (err) {
                console.error(err);
            }
        });

        // select change pre-fill (if you use flightsData selects)
        qs("flight_number")?.addEventListener("change", (e) => {
            const opt = e.target.selectedOptions[0];
            if (!opt) return;
            qs("arrival_time").value = formatTime24(opt.dataset.arrival || "");
            qs("origin").value = opt.dataset.origin || "";
        });

        // initial load
        await loadImports();
    }

    /* -------------------- EXPORT (full page) -------------------- */
    async function initExport() {
        const form = qs("flightForm");
        const container = qs("awbList");
        const announcementsDiv = qs("export-announcements");
        const clearAllBtn = qs("clearAllBtn");

        let awbs = [];

        // render AWB list inside export form
        function renderAWBs() {
            if (!container) return;
            container.innerHTML = "";
            awbs.forEach((a, idx) => {
                const div = document.createElement("div");
                div.className = "awb-item mb-2 d-flex align-items-center gap-2";
                div.innerHTML = `
                    <div class="grow">${a.awb_prefix}-${a.awb_suffix} | Količina: ${a.quantity} | Težina: ${a.weight}kg</div>
                    <button type="button" class="btn btn-sm btn-primary awb-edit" data-index="${idx}">✏️</button>
                    <button type="button" class="btn btn-sm btn-danger awb-delete" data-index="${idx}">🗑️</button>
                `;
                container.appendChild(div);
            });
        }

        qs("addAwbBtn")?.addEventListener("click", () => {
            const suffix = qs("awb_suffix")?.value.trim();
            const quantity = parseInt(qs("awb_quantity")?.value, 10) || 0;
            const weight = parseFloat(qs("awb_weight")?.value) || 0;
            const prefix = qs("awb_prefix")?.value || "";

            if (!suffix || !prefix) return alert("Prefix i suffix su obavezni");
            if (!/^\d{4}$/.test(suffix))
                return alert("Suffix mora imati tačno 4 cifre");

            const idx = qs("awbId")?.value;
            const awbData = {
                awb_prefix: prefix,
                awb_suffix: suffix,
                quantity,
                weight,
            };

            if (idx !== "") awbs[idx] = awbData;
            else awbs.push(awbData);

            qs("awb_suffix").value = "";
            qs("awb_quantity").value = "";
            qs("awb_weight").value = "";
            qs("awbId").value = "";
            renderAWBs();
        });

        container?.addEventListener("click", (e) => {
            const btn = e.target.closest("button");
            if (!btn) return;
            const idx = parseInt(btn.dataset.index, 10);
            if (btn.classList.contains("awb-edit")) {
                const a = awbs[idx];
                if (!a) return;
                qs("awb_prefix").value = a.awb_prefix || "";
                qs("awb_suffix").value = a.awb_suffix;
                qs("awb_quantity").value = a.quantity;
                qs("awb_weight").value = a.weight;
                qs("awbId").value = idx;
            }
            if (
                btn.classList.contains("awb-delete") &&
                confirm("Obrisati ovaj AWB?")
            ) {
                awbs.splice(idx, 1);
                renderAWBs();
            }
        });

        // submit (create / update)
        form?.addEventListener("submit", async (e) => {
            e.preventDefault();
            const flightId = qs("flightId")?.value || "";
            const payload = {
                flight_number: qs("flight_number")?.value,
                destination: qs("destination")?.value,
                shipment_type: document.querySelector(
                    'input[name="shipment_type"]:checked'
                )?.value,
                shipment_category: [
                    qs("category_goods")?.checked && "Roba",
                    qs("category_mail")?.checked && "Pošta",
                ].filter(Boolean),
                notes: qs("notes")?.value || "",
                time: qs("time")?.value || "",
                awbs,
            };

            const url = flightId
                ? `${API.export.fetch}/${flightId}`
                : API.export.fetch;
            const method = flightId ? "PUT" : "POST";

            try {
                const res = await fetch(url, {
                    method,
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify(payload),
                });
                if (!res.ok) throw new Error("Greška prilikom čuvanja leta");

                form.reset();
                awbs = [];
                qs("flightId").value = "";
                renderAWBs();
                await loadExports();
            } catch (err) {
                console.error(err);
            }
        });

        qs("flight_number")?.addEventListener("change", (e) => {
            const selected = e.target.selectedOptions[0];
            if (!selected) return;
            qs("time").value = selected.dataset.time || "";
            qs("destination").value = selected.dataset.destination || "";
            qs("awb_prefix").value = selected.dataset.prefix || "";
        });

        // load and render exports
        async function loadExports() {
            if (!announcementsDiv) return;
            announcementsDiv.innerHTML = "Učitavanje...";
            try {
                const data = await fetchJson(API.export.fetch);
                renderExports(data);
            } catch (err) {
                console.error(err);
                announcementsDiv.innerHTML =
                    "<p>Greška pri učitavanju export najava.</p>";
            }
        }

        function renderExports(list) {
            if (!list || list.length === 0) {
                announcementsDiv.innerHTML = "<p>Nema unetih najava.</p>";
                return;
            }
            announcementsDiv.innerHTML = "";
            list.forEach((f) => {
                const div = document.createElement("div");
                div.className = "p-3 mb-3 border rounded announcements-wrapper";
                if (f.completed) div.classList.add("bg-light", "text-muted");

                let awbsHtml = "";
                (f.awbs || []).forEach((a) => {
                    awbsHtml += `<span class="badge bg-info me-1">${a.awb_prefix}-${a.awb_suffix} | ${a.quantity}pcs | ${a.weight}kg</span>`;
                });

                div.innerHTML = `
                    <div class="d-flex justify-content-between">
                        <strong>${f.flight_number}</strong>
                        <span>${formatTime24(f.time)}</span>
                    </div>
                    <div>Destinacija: <strong>${f.destination}</strong></div>
                    <div>AWBs: ${awbsHtml}</div>
                    <div>Napomena: ${f.notes || ""}</div>
                    <div class="mt-2 d-flex gap-2">
                        <button class="btn btn-warning btn-sm" data-edit="${
                            f.id
                        }">✏️ Edit</button>
                        <button class="btn btn-danger btn-sm" data-delete="${
                            f.id
                        }">🗑️ Obriši</button>
                        <button class="btn btn-success btn-sm" data-complete="${
                            f.id
                        }" ${f.completed ? "disabled" : ""}>✔ Završeno</button>
                    </div>
                `;
                announcementsDiv.appendChild(div);
            });
        }

        // delegate events for export page
        announcementsDiv?.addEventListener("click", async (e) => {
            const editBtn = e.target.closest("[data-edit]");
            const deleteBtn = e.target.closest("[data-delete]");
            const completeBtn = e.target.closest("[data-complete]");

            if (editBtn) {
                const id = editBtn.dataset.edit;
                try {
                    const flights = await fetchJson(API.export.fetch);
                    const f = flights.find((x) => x.id == id);
                    if (!f) return;
                    qs("flightId").value = f.id;
                    qs("flight_number").value = f.flight_number;
                    qs("time").value = f.time || "";
                    qs("destination").value = f.destination || "";
                    document
                        .querySelector(
                            `input[name="shipment_type"][value="${f.shipment_type}"]`
                        )
                        ?.click();
                    qs("category_goods").checked = (
                        f.shipment_category || []
                    ).includes("Roba");
                    qs("category_mail").checked = (
                        f.shipment_category || []
                    ).includes("Pošta");
                    qs("notes").value = f.notes || "";

                    awbs = (f.awbs || []).map((a) => ({
                        awb_prefix: a.awb_prefix,
                        awb_suffix: a.awb_suffix,
                        quantity: a.quantity,
                        weight: a.weight,
                    }));
                    renderAWBs();
                } catch (err) {
                    console.error(err);
                }
            }

            if (deleteBtn && confirm("Da li želite da obrišete ovaj let?")) {
                try {
                    await fetch(
                        `${API.export.delete}/${deleteBtn.dataset.delete}`,
                        { method: "DELETE" }
                    );
                    await loadExports();
                } catch (err) {
                    console.error(err);
                }
            }

            if (completeBtn) {
                try {
                    const res = await fetch(
                        `${API.export.complete}/${completeBtn.dataset.complete}/complete`,
                        { method: "PATCH" }
                    );
                    if (res.ok) {
                        completeBtn.disabled = true;
                        completeBtn
                            .closest(".p-3")
                            ?.classList.add("bg-light", "text-muted");
                    }
                } catch (err) {
                    console.error(err);
                }
            }
        });

        clearAllBtn?.addEventListener("click", async () => {
            if (!confirm("Obrisati sve export najave?")) return;
            try {
                await fetch(API.export.clear, { method: "DELETE" });
                await loadExports();
            } catch (err) {
                console.error(err);
            }
        });

        await loadExports();
    }

    /* -------------------- HOME (cards only) -------------------- */
    async function initHome() {
        const importsDiv = qs("home-imports");
        const exportsDiv = qs("home-exports");

        if (!importsDiv || !exportsDiv) return;

        importsDiv.innerHTML = "Učitavanje...";
        exportsDiv.innerHTML = "Učitavanje...";

        try {
            const [imports, exports] = await Promise.all([
                fetchJson(API.home.imports),
                fetchJson(API.home.exports),
            ]);

            renderHomeImports(imports);
            renderHomeExports(exports);
        } catch (err) {
            console.error(err);
            importsDiv.innerHTML =
                "<p>Greška pri učitavanju import najava.</p>";
            exportsDiv.innerHTML =
                "<p>Greška pri učitavanju export najava.</p>";
        }

        function renderHomeImports(list) {
            if (!list || list.length === 0) {
                importsDiv.innerHTML = "<p>Nema import najava.</p>";
                return;
            }

            importsDiv.innerHTML = "";
            list.forEach((f) => {
                const div = document.createElement("div");
                div.className = "p-3 mb-3 border rounded announcements-wrapper";
                if (f.completed) div.classList.add("bg-light", "text-muted");
                let ulds = "";
                (f.ulds || []).forEach((u) => {
                    const type = u.type ?? u.uld_number ?? "ULD";
                    const qty = u.quantity ?? u.qty ?? 1;
                    ulds += `<span class="badge bg-info me-1">${type} x${qty}</span>`;
                });

                div.innerHTML = `
            <div class="d-flex justify-content-between">
                <strong>${f.flight_number}</strong>
                <span>${formatTimeHome(f.arrival_time)}</span>
            </div>
            <div>Origin: <strong>${f.origin}</strong></div>
            <div>AWB: ${f.total_awb ?? "-"}</div>
            <div>PCS: ${f.total_pcs ?? "-"}</div>
            <div>Weight: ${f.total_weight ?? "-"}</div>
            <div>ULDs: ${ulds}</div>
            <div>Napomena: ${f.notes ?? ""}</div>
            <div class="mt-2 d-flex gap-2">
                <button class="btn btn-success btn-sm" data-home-import-complete="${
                    f.id
                }" ${f.completed ? "disabled" : ""}>Završeno</button>
            </div>
        `;

                importsDiv.appendChild(div);
            });
        }

        function renderHomeExports(list) {
            if (!list || list.length === 0) {
                exportsDiv.innerHTML = "<p>Nema export najava.</p>";
                return;
            }

            exportsDiv.innerHTML = "";
            list.forEach((f) => {
                const div = document.createElement("div");
                div.className = "p-3 mb-3 border rounded announcements-wrapper";
                if (f.completed) div.classList.add("bg-light", "text-muted");
                let awbsHtml = "";
                (f.awbs || []).forEach((a) => {
                    awbsHtml += `<span class="badge bg-info me-1">${a.awb_prefix}-${a.awb_suffix} | ${a.quantity}pcs | ${a.weight}kg</span>`;
                });

                div.innerHTML = `
            <div class="d-flex justify-content-between">
                <strong>${f.flight_number}</strong>
                <span>${formatTimeHome(f.time)}</span>
            </div>
            <div>Destinacija: <strong>${f.destination}</strong></div>
            <div>AWBs: ${awbsHtml}</div>
            <div>Napomena: ${f.notes || ""}</div>
            <div class="mt-2 d-flex gap-2">
                <button class="btn btn-success btn-sm" data-home-export-complete="${
                    f.id
                }" ${f.completed ? "disabled" : ""}>Završeno</button>
            </div>
        `;

                exportsDiv.appendChild(div);
            });
        }

        document.addEventListener("click", async (e) => {
            const imp = e.target.closest("[data-home-import-complete]");
            if (imp) {
                const id = imp.dataset.homeImportComplete;
                try {
                    const res = await fetch(
                        `${API.import.complete}/${id}/complete`,
                        { method: "PATCH" }
                    );
                    if (res.ok) {
                        imp.disabled = true;
                        imp.closest(".p-2")?.classList.add(
                            "bg-light",
                            "text-muted"
                        );
                    }
                } catch (err) {
                    console.error(err);
                }
            }

            const exp = e.target.closest("[data-home-export-complete]");
            if (exp) {
                const id = exp.dataset.homeExportComplete;
                try {
                    const res = await fetch(
                        `${API.export.complete}/${id}/complete`,
                        { method: "PATCH" }
                    );
                    if (res.ok) {
                        exp.disabled = true;
                        exp.closest(".p-2")?.classList.add(
                            "bg-light",
                            "text-muted"
                        );
                    }
                } catch (err) {
                    console.error(err);
                }
            }
        });
    }

    /* -------------------- INIT BASED ON MODE -------------------- */
    // Run only what's relevant for the page; but also init home if requested
    if (mode === "home") {
        initHome().catch((e) => console.error(e));
    } else if (mode === "import") {
        initImport().catch((e) => console.error(e));
    } else if (mode === "export") {
        initExport().catch((e) => console.error(e));
    } else {
        // If mode undefined but home elements exist, try to init home
        initHome().catch((e) => console.error(e));
    }
});
