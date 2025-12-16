const spediters = ["Milšped", "MM", "Transfera", "Magacin"];
    let transactions = [], archive = [];
    const saldoTable = document.getElementById("saldoTable");
    const transactionsTable = document.getElementById("transactionsTable");
    const archiveSection = document.getElementById("archiveSection");
    const archiveTable = document.getElementById("archiveTable");
    const form = document.getElementById("transactionForm");
    const resetBtn = document.getElementById("resetBtn");
    const showArchiveBtn = document.getElementById("showArchiveBtn");

    async function loadData() {
        const res = await fetch("/api/paletes_ajax.php?fetch=all");
        const data = await res.json();
        transactions = data.transactions;
        archive = data.archive;
        renderTransactions();
        renderSaldo(true);
    }
    loadData();

    function renderTransactions() {
        transactionsTable.innerHTML = `<tr><th>Datum</th><th>Vreme</th><th>Tip</th><th>Špediter</th><th>Količina</th><th>Napomena</th></tr>`;
        [...transactions].reverse().forEach(t => {
            const tr = document.createElement("tr");
            tr.innerHTML = `<td>${t.date}</td><td>${t.time}</td><td>${t.type.charAt(0).toUpperCase() + t.type.slice(1)}</td><td>${t.spediter}</td><td>${t.quantity}</td><td>${t.note}</td>`;
            transactionsTable.appendChild(tr);
        });
    }

    function renderSaldo(skipAnimation = false) {
        [...saldoTable.rows].slice(1).forEach(row => {
            const spediter = row.cells[0].innerText;
            const sum = transactions.reduce((sum, t) => t.spediter === spediter ? sum + (t.type === 'unos' ? t.quantity : -t.quantity) : sum, 0);
            const cell = row.cells[1];
            if (!skipAnimation) {
                let old = parseInt(cell.innerText) || 0;
                cell.innerText = old;
                let diff = sum - old;
                if (diff !== 0) {
                    let step = Math.sign(diff);
                    let val = old;
                    const anim = setInterval(() => {
                        val += step;
                        cell.innerText = val;
                        if (val === sum) clearInterval(anim);
                    }, 30);
                }
            } else {
                cell.innerText = sum;
            }
            cell.className = "saldo";
            if (sum < 0) cell.classList.add("negative");
        });
    }

    form.addEventListener("submit", async e => {
        e.preventDefault();
        const fd = new FormData(form);
        try {
            const res = await fetch("/api/paletes_ajax.php", { method: "POST", body: fd });
            const result = await res.json();
            if (result.success) {
                transactions = result.transactions;
                archive = result.archive;
                renderTransactions();
                renderSaldo();
                form.reset();
            }
        } catch (err) { console.error(err); }
    });

    showArchiveBtn.addEventListener("click", () => {
        archiveSection.style.display = archiveSection.style.display === "none" ? "block" : "none";
        if (archiveSection.style.display === "block") renderArchive();
    });

    function renderArchive() {
        archiveTable.innerHTML = `<tr><th>Datum</th><th>Vreme</th><th>Tip</th><th>Špediter</th><th>Količina</th><th>Napomena</th></tr>`;
        if (archive.length === 0) {
            const tr = document.createElement("tr");
            tr.innerHTML = `<td colspan="6" style="text-align:center;font-style:italic;">Arhiva je prazna</td>`;
            archiveTable.appendChild(tr);
        } else {
            [...archive].reverse().forEach(t => {
                const tr = document.createElement("tr");
                tr.innerHTML = `<td>${t.date}</td><td>${t.time}</td><td>${t.type.charAt(0).toUpperCase() + t.type.slice(1)}</td><td>${t.spediter}</td><td>${t.quantity}</td><td>${t.note}</td>`;
                archiveTable.appendChild(tr);
            });
        }
    }

    resetBtn.addEventListener("click", async () => {
        if (!confirm("Da li ste sigurni da želite da obrišete sve podatke?")) return;
        const fd = new FormData();
        fd.append("reset", "1");
        try {
            const res = await fetch("/api/paletes_ajax.php", { method: "POST", body: fd });
            const result = await res.json();
            if (result.success) {
                transactions = [];
                archive = [];
                renderTransactions();
                renderSaldo(true);
                renderArchive();
            }
        } catch (err) { console.error(err); }
    });