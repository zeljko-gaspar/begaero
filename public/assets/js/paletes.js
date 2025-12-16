document.addEventListener("DOMContentLoaded", () => {
    console.log("PALETES.JS UČITAN!");

    // lokalni spediters - više nije globalni const
    const spediters = ["Milšped", "MM", "Transfera", "Magacin"];
    let transactions = [],
        archive = [];

    const saldoTable = document.getElementById("saldoTable");
    const transactionsTable = document.getElementById("transactionsTable");
    const archiveSection = document.getElementById("archiveSection");
    const archiveTable = document.getElementById("archiveTable");
    const form = document.getElementById("transactionForm");
    const resetBtn = document.getElementById("resetBtn");
    const showArchiveBtn = document.getElementById("showArchiveBtn");

    console.log("FORM ELEMENT:", form);

    // Ako neki element nedostaje, prijavi i ne pokušavaj dalje
    if (!transactionsTable || !saldoTable || !form) {
        console.warn(
            "paletes.js: neophodni DOM elementi nisu pronađeni; prekidam izvršavanje."
        );
        return;
    }

    async function loadData() {
        try {
            const res = await fetch("/api/paletes");
            if (!res.ok) throw new Error(`Fetch error: ${res.status}`);
            const data = await res.json();
            transactions = data.transactions || [];
            archive = data.archive || [];
            renderTransactions();
            renderSaldo(true);
            console.log(
                "loadData: uspelo, transactions count =",
                transactions.length
            );
        } catch (err) {
            console.error("loadData error:", err);
        }
    }
    loadData();

    function renderTransactions() {
        transactionsTable.innerHTML = `<tr><th>Datum</th><th>Vreme</th><th>Tip</th><th>Špediter</th><th>Količina</th><th>Napomena</th></tr>`;
        [...transactions].reverse().forEach((t) => {
            const tr = document.createElement("tr");
            tr.innerHTML = `<td>${t.date}</td><td>${t.time}</td><td>${
                (t.type || "").charAt(0).toUpperCase() + (t.type || "").slice(1)
            }</td><td>${t.spediter}</td><td>${t.quantity}</td><td>${
                t.note ?? ""
            }</td>`;
            transactionsTable.appendChild(tr);
        });
    }

    function renderSaldo(skipAnimation = false) {
        if (!saldoTable) return;
        [...saldoTable.rows].slice(1).forEach((row) => {
            const spediter = row.cells[0].innerText;
            const sum = transactions.reduce(
                (sum, t) =>
                    t.spediter === spediter
                        ? sum +
                          (t.type === "unos"
                              ? Number(t.quantity)
                              : -Number(t.quantity))
                        : sum,
                0
            );
            const cell = row.cells[1];
            if (!cell) return;

            // čuvamo staru vrednost u data atributu
            const oldVal = Number(cell.dataset.value ?? cell.innerText ?? 0);
            const newVal = Number(sum);
            cell.dataset.value = newVal;

            if (skipAnimation || oldVal === newVal) {
                cell.innerText = newVal;
            } else {
                // animacija u 20 koraka
                const diff = newVal - oldVal;
                const step = diff / 20;
                let current = oldVal;
                if (cell.animInterval) clearInterval(cell.animInterval);
                cell.animInterval = setInterval(() => {
                    current += step;
                    if (
                        (step > 0 && current >= newVal) ||
                        (step < 0 && current <= newVal)
                    ) {
                        current = newVal;
                        clearInterval(cell.animInterval);
                    }
                    cell.innerText = Math.round(current);
                }, 20);
            }
            cell.className = "saldo";
            if (newVal < 0) cell.classList.add("negative");
            else cell.classList.remove("negative");
        });
    }

    // submit handler
    form.addEventListener("submit", async (e) => {
        e.preventDefault();
        console.log("SUBMIT EVENT TRIGGERED");

        const fd = new FormData(form);

        try {
            const res = await fetch("/api/paletes", {
                method: "POST",
                body: fd,
            });
            if (!res.ok) {
                const text = await res.text().catch(() => null);
                throw new Error(
                    `POST /api/paletes failed: ${res.status} ${text ?? ""}`
                );
            }
            const result = await res.json();
            if (result.success) {
                transactions = result.transactions || [];
                archive = result.archive || [];
                renderTransactions();
                renderSaldo();
                form.reset();
                console.log("Unos uspešan");
            } else {
                console.warn("Unos nije uspeo, server je vratio:", result);
            }
        } catch (err) {
            console.error("Error prilikom slanja forme:", err);
        }
    });

    // archive toggle
    showArchiveBtn?.addEventListener("click", () => {
        archiveSection.style.display =
            archiveSection.style.display === "none" ? "block" : "none";
        if (archiveSection.style.display === "block") renderArchive();
    });

    function renderArchive() {
        archiveTable.innerHTML = `<tr><th>Datum</th><th>Vreme</th><th>Tip</th><th>Špediter</th><th>Količina</th><th>Napomena</th></tr>`;
        if (!archive || archive.length === 0) {
            const tr = document.createElement("tr");
            tr.innerHTML = `<td colspan="6" style="text-align:center;font-style:italic;">Arhiva je prazna</td>`;
            archiveTable.appendChild(tr);
            return;
        }
        [...archive].reverse().forEach((t) => {
            const tr = document.createElement("tr");
            tr.innerHTML = `<td>${t.date}</td><td>${t.time}</td><td>${
                (t.type || "").charAt(0).toUpperCase() + (t.type || "").slice(1)
            }</td><td>${t.spediter}</td><td>${t.quantity}</td><td>${
                t.note ?? ""
            }</td>`;
            archiveTable.appendChild(tr);
        });
    }

    // reset handler -> koristi poseban endpoint
    resetBtn?.addEventListener("click", async () => {
        if (!confirm("Da li ste sigurni da želite da obrišete sve podatke?"))
            return;
        const fd = new FormData();
        fd.append("reset", "1");
        try {
            const res = await fetch("/api/paletes/reset", {
                method: "POST",
                body: fd,
            });
            if (!res.ok) throw new Error(`Reset failed: ${res.status}`);
            const result = await res.json();
            if (result.success) {
                transactions = [];
                archive = [];
                renderTransactions();
                renderSaldo(true);
                renderArchive();
                console.log("Reset uspešan");
            } else {
                console.warn("Reset server nije potvrdio uspeh:", result);
            }
        } catch (err) {
            console.error("Greška prilikom resetovanja:", err);
        }
    });
});
