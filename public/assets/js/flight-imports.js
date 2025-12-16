document.addEventListener("DOMContentLoaded", () => {
    const importsDiv = document.getElementById("imports");
    const form = document.getElementById("importForm");
    const clearAllBtn = document.getElementById("clearAll");

    const API = window.importRoutes;

    // --------------------------------------------
    // 1) Učitavanje postojećih najava
    // --------------------------------------------
    async function loadImports() {
        importsDiv.innerHTML = "Učitavanje...";
        try {
            const res = await fetch(API.fetch);
            const data = await res.json();
            renderImports(data);
        } catch (err) {
            importsDiv.innerHTML = "<p>Greška pri učitavanju najava.</p>";
            console.error(err);
        }
    }

    // --------------------------------------------
    // 2) Render postojećih najava
    // --------------------------------------------
    function renderImports(list) {
        if (!list || list.length === 0) {
            importsDiv.innerHTML = "<p>Nema unetih najava.</p>";
            return;
        }

        importsDiv.innerHTML = "";

        list.forEach((flight) => {
            const div = document.createElement("div");
            div.className = "p-3 mb-3 border rounded";

            if (flight.completed) div.classList.add("bg-light", "text-muted");

            let ulds = "";
            flight.ulds.forEach((u) => {
                ulds += `<span class="badge bg-info me-1">${u.type} x${u.quantity}</span>`;
            });

            div.innerHTML = `
                <div class="d-flex justify-content-between">
                    <strong>${flight.flight_number}</strong>
                    <span>${flight.arrival_time}</span>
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
                    }" ${flight.completed ? "disabled" : ""}>Završeno</button>
                </div>
            `;

            importsDiv.appendChild(div);
        });
    }

    // --------------------------------------------
    // 3) Save (create/update)
    // --------------------------------------------
    form.addEventListener("submit", async (e) => {
        e.preventDefault();

        const flightNumber = form.querySelector("#flight_number").value.trim();
        const arrivalTime = form.querySelector("#arrival_time").value.trim();
        const origin = form.querySelector("#origin").value.trim();
        const totalAWB = form.querySelector("#total_awb").value || null;
        const totalPCS = form.querySelector("#total_pcs").value || null;
        const totalWeight = form.querySelector("#total_weight").value || null;
        const notes = form.querySelector("#notes").value || "";

        const uldTypes = [];
        if (form.querySelector("#uld_bulk").checked) uldTypes.push("Bulk x1");
        if (form.querySelector("#uld_pmc").checked)
            uldTypes.push("PMC x" + form.querySelector("#pmc_qty").value);
        if (form.querySelector("#uld_aka").checked)
            uldTypes.push("AKA x" + form.querySelector("#aka_qty").value);

        const formData = {
            id: form.dataset.editId || null,
            flight_number: flightNumber,
            arrival_time: arrivalTime,
            origin: origin,
            total_awb: totalAWB,
            total_pcs: totalPCS,
            total_weight: totalWeight,
            notes: notes,
            uld_types: uldTypes,
        };

        try {
            await fetch(API.fetch, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(formData),
            });

            form.reset();
            form.dataset.editId = "";
            loadImports();
        } catch (err) {
            console.error(err);
        }
    });

    // --------------------------------------------
    // 4) Edit / Delete / Complete
    // --------------------------------------------
    document.addEventListener("click", async (e) => {
        // Edit
        const editBtn = e.target.closest("[data-edit]");
        if (editBtn) {
            const id = editBtn.dataset.edit;
            const res = await fetch(API.fetch);
            const flights = await res.json();
            const f = flights.find((x) => x.id == id);
            if (!f) return;

            form.dataset.editId = id;
            form.querySelector("#flight_number").value = f.flight_number;
            form.querySelector("#arrival_time").value = f.arrival_time;
            form.querySelector("#origin").value = f.origin;
            form.querySelector("#total_awb").value = f.total_awb ?? "";
            form.querySelector("#total_pcs").value = f.total_pcs ?? "";
            form.querySelector("#total_weight").value = f.total_weight ?? "";
            form.querySelector("#notes").value = f.notes ?? "";

            // ULD checkboxes
            form.querySelector("#uld_bulk").checked = f.ulds.some(
                (u) => u.type === "Bulk"
            );
            const pmc = f.ulds.find((u) => u.type === "PMC");
            form.querySelector("#uld_pmc").checked = !!pmc;
            form.querySelector("#pmc_qty").value = pmc ? pmc.quantity : 1;

            const aka = f.ulds.find((u) => u.type === "AKA");
            form.querySelector("#uld_aka").checked = !!aka;
            form.querySelector("#aka_qty").value = aka ? aka.quantity : 1;

            window.scrollTo({ top: 0, behavior: "smooth" });
        }

        // Delete
        const deleteBtn = e.target.closest("[data-delete]");
        if (deleteBtn) {
            const id = deleteBtn.dataset.delete;
            if (!confirm("Da li ste sigurni da želite da obrišete ovaj let?"))
                return;
            await fetch(`${API.delete}/${id}`, { method: "DELETE" });
            loadImports();
        }

        // Complete
        const completeBtn = e.target.closest("[data-complete]");
        if (completeBtn) {
            const id = completeBtn.dataset.complete;
            try {
                const res = await fetch(`${API.complete}/${id}/complete`, {
                    method: "POST",
                });
                if (res.ok) {
                    completeBtn.disabled = true;
                    completeBtn
                        .closest(".p-3")
                        .classList.add("bg-light", "text-muted");
                }
            } catch (err) {
                console.error(err);
            }
        }
    });

    // --------------------------------------------
    // 5) Clear all
    // --------------------------------------------
    clearAllBtn.addEventListener("click", async () => {
        if (!confirm("Obrisati sve najave?")) return;
        try {
            await fetch(API.clear, { method: "DELETE" });
            loadImports();
        } catch (err) {
            console.error(err);
        }
    });

    // --------------------------------------------
    // 6) Auto-fill arrival & origin
    // --------------------------------------------
    form.querySelector("#flight_number").addEventListener("change", (e) => {
        const opt = e.target.selectedOptions[0];
        form.querySelector("#arrival_time").value = opt.dataset.arrival || "";
        form.querySelector("#origin").value = opt.dataset.origin || "";
    });

    // --------------------------------------------
    // Init
    // --------------------------------------------
    loadImports();
});
