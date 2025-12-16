<?php
$spediters = ["Milšped", "MM", "Transfera", "Magacin"];
$maxTransactions = 100;
?>

<style>
    table {
        border-collapse: collapse;
        width: 100%;
        margin-top: 20px;
    }

    th,
    td {
        border: 1px solid #ccc;
        padding: 8px;
        text-align: center;
    }

    th {
        background: #f4f4f4;
    }

    td.negative {
        color: red;
        font-weight: bold;
        transition: color 0.3s, font-weight 0.3s;
    }

    td.saldo {
        transition: color 0.3s, font-weight 0.3s;
    }

    .btn:focus-visible {
        box-shadow: none;
    }

    .fs-70 {
        font-size: 70px;
    }

    body {
        padding-top: 55px;
    }

    @media only screen and (max-width: 991px) {
        body {
            padding-top: 45px;
        }
    }
</style>

<main>
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-3 mb-4">
                <h1 class="text-center my-5">EVIDENCIJA PALETA</h1>

                <h2>Saldo po špedicijama</h2>

                <table id="saldoTable">
                    <tr>
                        <th>Špediter</th>
                        <th>Trenutno paleta</th>
                    </tr>
                    <?php foreach ($spediters as $s): ?>
                        <tr>
                            <td><?= $s ?></td>
                            <td class="saldo">0</td>
                        </tr>
                    <?php endforeach; ?>
                </table>

            </div>
            <div class="col-md-6 offset-md-3">
                <h2>Dodaj transakciju</h2>
                <form id="transactionForm">
                    <div class="form-group">
                        <label>Datum: <input class="btn btn-primary" type="date" name="date"
                                value="<?= date('Y-m-d') ?>">
                        </label>
                        <label>Vreme: <input class="btn btn-primary" type="time" name="time"
                                value="<?= date('H:i') ?>"></label>
                    </div>

                    <label>Tip:</label>
                    <div class="form-check radio-group">
                        <label><input type="radio" name="type" value="unos"> Unos</label>
                        <label><input type="radio" name="type" value="razduzenje" checked>
                            Razduženje</label>
                    </div>
                    <div class="form-group">
                        <label>Špediter:
                            <select class="btn btn-primary" name="spediter">
                                <?php foreach ($spediters as $s): ?>
                                    <option value="<?= $s ?>"><?= $s ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                    </div>
                    <div class="form-group">
                        <label>Količina: <input class="btn btn-primary" type="number" name="quantity" min="1"
                                required></label>
                    </div>
                    <div class="form-group">
                        <label class="w-100">Napomena: <textarea class="btn btn-primary text-left "
                                name="note"></textarea></label>
                    </div>
                    <div class="form-group">
                        <button class="btn btn-primary" type="submit">Sačuvaj</button>
                    </div>

                </form>

                <h2>Lista transakcija</h2>
                <div class="responsive-table-wrap mb-5">
                    <div class="responsive-table">
                        <table id="transactionsTable">
                            <tr>
                                <th>Datum</th>
                                <th>Vreme</th>
                                <th>Tip</th>
                                <th>Špediter</th>
                                <th>Količina</th>
                                <th>Napomena</th>
                            </tr>
                        </table>
                    </div>
                </div>

                <button class="btn btn-primary mb-3" id="showArchiveBtn">Prikaži arhivu</button>
                <div id="archiveSection" class="mb-5" style="display:none;">
                    <h2>Arhiva</h2>
                    <div class="responsive-table-wrap mb-5">
                        <div class="responsive-table"></div>
                        <table id="archiveTable">
                            <tr>
                                <th>Datum</th>
                                <th>Vreme</th>
                                <th>Tip</th>
                                <th>Špediter</th>
                                <th>Količina</th>
                                <th>Napomena</th>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 offset-md-3 mb-5">
            <button id="resetBtn" class="danger">Resetuj sve</button>
        </div>
    </div>
    </div>

</main>

<script>
    const spediters = <?= json_encode($spediters) ?>;
    let transactions = [], archive = [];
    const saldoTable = document.getElementById("saldoTable");
    const transactionsTable = document.getElementById("transactionsTable");
    const archiveSection = document.getElementById("archiveSection");
    const archiveTable = document.getElementById("archiveTable");
    const form = document.getElementById("transactionForm");
    const resetBtn = document.getElementById("resetBtn");
    const showArchiveBtn = document.getElementById("showArchiveBtn");

    async function loadData() {
        const res = await fetch("../api/paletes.php?fetch=all");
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

            // računamo samo kao brojeve
            const sum = transactions.reduce((acc, t) => {
                if (t.spediter !== spediter) return acc;
                return acc + (t.type === 'unos' ? Number(t.quantity) : -Number(t.quantity));
            }, 0);

            const cell = row.cells[1];

            // uvek broj
            const oldVal = Number(cell.dataset.value || 0);
            const newVal = Number(sum);

            // čuvamo novi broj za sledeće animacije
            cell.dataset.value = newVal;

            // ako ne treba animacija
            if (skipAnimation || oldVal === newVal) {
                cell.innerText = newVal;
                cell.className = "saldo";
                if (newVal < 0) cell.classList.add("negative");
                return;
            }

            // ANIMACIJA — potpuno bez bugova
            const diff = newVal - oldVal;
            const step = diff / 20; // 20 koraka animacije
            let current = oldVal;

            if (cell.animInterval) clearInterval(cell.animInterval);

            cell.animInterval = setInterval(() => {
                current += step;

                // ako prelazi, zaustavi
                if ((step > 0 && current >= newVal) || (step < 0 && current <= newVal)) {
                    current = newVal;
                    clearInterval(cell.animInterval);
                }

                cell.innerText = Math.round(current);
            }, 20);

            cell.className = "saldo";
            if (newVal < 0) cell.classList.add("negative");
        });
    }

    form.addEventListener("submit", async e => {
        e.preventDefault();
        const fd = new FormData(form);
        try {
            const res = await fetch("/api/paletes.php", { method: "POST", body: fd });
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
            const res = await fetch("../api/paletes.php", { method: "POST", body: fd });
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
</script>