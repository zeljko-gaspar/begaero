document.addEventListener("DOMContentLoaded", () => {
    const yearSelect = document.getElementById("yearSelect");
    const monthSelect = document.getElementById("monthSelect");
    const container = document.getElementById("salaryContainer");

    async function loadSalary() {
        const year = yearSelect.value;
        const month = monthSelect.value;

        try {
            const res = await fetch(
                `${window.salaryRoutes.fetch}?year=${year}&month=${month}`
            );
            const data = await res.json();

            container.innerHTML = generatePaymentsHTML(
                data.payments,
                year,
                month
            );
            const monthSummaryHtml = renderMonthSummary(
                data.monthSummary,
                year
            );
            container.insertAdjacentHTML("beforeend", monthSummaryHtml);

            document.getElementById("yearTotal").textContent =
                parseFloat(data.yearTotal).toFixed(2) + " RSD";
            document.getElementById("allTotal").textContent =
                parseFloat(data.allTotal).toFixed(2) + " RSD";

            attachEvents();
        } catch (err) {
            console.error("Greška pri učitavanju plata:", err);
        }
    }

    function generatePaymentsHTML(payments, year, month) {
        let items = "";
        payments.forEach((p) => {
            items += `
                <li class="list-group-item d-flex gap-2 align-items-center flex-wrap" data-id="${
                    p.id
                }">
                    <input type="text" class="btn btn-primary form-control form-control-sm amount-input" value="${
                        p.amount
                    }" placeholder="Iznos" style="max-width:100px;">
                    <input type="date" class="btn btn-primary form-control form-control-sm date-input" value="${
                        p.date
                    }" style="max-width:150px;">
                    <input type="text" class="btn btn-primary form-control form-control-sm note-input" value="${
                        p.note ?? ""
                    }" placeholder="Napomena" style="max-width:200px;">
                    <button class="btn btn-sm btn-success save-btn">Snimi</button>
                    <button class="btn btn-sm btn-danger delete-btn">Obriši</button>
                </li>
            `;
        });

        return `
            <div class="card mb-5">
                <div class="card-body">
                    <h5 class="card-title text-center">
                        ${month}/${year}
                        <span class="badge bg-primary ms-2">Ukupno: ${payments
                            .reduce((a, b) => a + parseFloat(b.amount), 0)
                            .toFixed(2)} RSD</span>
                    </h5>
                </div>
                <ul class="list-group list-group-flush">
                    ${items}
                </ul>
                <div class="card-footer">
                    <button class="btn btn-sm btn-primary" id="addPaymentBtn">Dodaj isplatu</button>
                </div>
            </div>
        `;
    }

    function renderMonthSummary(summary, year) {
        let html = `
            <div class="card mt-4">
                <div class="card-body">
                    <h6 class="card-title">Pregled po mesecima (${year})</h6>
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Mesec</th>
                                <th>Broj isplata</th>
                                <th>Ukupan iznos (RSD)</th>
                            </tr>
                        </thead>
                        <tbody>
        `;

        for (let m = 1; m <= 12; m++) {
            const monthData = summary[m] || { count: 0, sum: 0 };
            const monthName = new Date(0, m - 1).toLocaleString("sr-Latn-RS", {
                month: "long",
            });
            const monthNameCapitalized =
                monthName.charAt(0).toUpperCase() + monthName.slice(1);

            html += `
        <tr>
            <td>${monthNameCapitalized}</td>
            <td>${monthData.count}</td>
            <td>${monthData.sum.toFixed(2)}</td>
        </tr>
    `;
        }

        html += `
                        </tbody>
                    </table>
                </div>
            </div>
        `;
        return html;
    }

    function attachEvents() {
        container.querySelectorAll("li").forEach((li) => {
            if (li.dataset.listenerAttached) return;
            li.dataset.listenerAttached = true;

            li.querySelector(".save-btn").addEventListener("click", () =>
                savePayment(li.dataset.id)
            );
            li.querySelector(".delete-btn").addEventListener("click", () =>
                deletePayment(li.dataset.id)
            );
        });

        const addBtn = document.getElementById("addPaymentBtn");
        if (addBtn && !addBtn.dataset.listenerAttached) {
            addBtn.dataset.listenerAttached = true;
            addBtn.addEventListener("click", () => {
                const ul = container.querySelector("ul");
                const li = document.createElement("li");
                li.className =
                    "list-group-item d-flex gap-2 align-items-center flex-wrap";
                li.dataset.id = "new";
                const today = new Date().toISOString().split("T")[0];
                li.innerHTML = `
                    <input type="text" class="btn btn-primary form-control form-control-sm amount-input" placeholder="Iznos" style="max-width:100px;">
                    <input type="date" class="btn btn-primary form-control form-control-sm date-input" value="${today}" style="max-width:150px;">
                    <input type="text" class="btn btn-primary form-control form-control-sm note-input" placeholder="Napomena" style="max-width:200px;">
                    <button class="btn btn-sm btn-success save-btn">Snimi</button>
                    <button class="btn btn-sm btn-danger delete-btn">Obriši</button>
                `;
                ul.appendChild(li);
                attachEvents();
            });
        }
    }

    async function savePayment(id) {
        const li = container.querySelector(`li[data-id="${id}"]`);
        const amount = li.querySelector(".amount-input").value;
        const date = li.querySelector(".date-input").value;
        const note = li.querySelector(".note-input").value;
        const year = yearSelect.value;
        const month = monthSelect.value;

        const payload = {
            id: id === "new" ? null : id,
            year: parseInt(year),
            month: parseInt(month),
            amount: parseFloat(amount),
            date,
            note,
        };

        try {
            await fetch(window.salaryRoutes.store, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector(
                        'meta[name="csrf-token"]'
                    ).content,
                },
                body: JSON.stringify(payload),
            });
            loadSalary();
        } catch (err) {
            console.error("Greška pri snimanju:", err);
        }
    }

    async function deletePayment(id) {
        if (!confirm("Obriši ovu isplatu?")) return;
        try {
            await fetch(window.salaryRoutes.delete + id, {
                method: "DELETE",
                headers: {
                    "X-CSRF-TOKEN": document.querySelector(
                        'meta[name="csrf-token"]'
                    ).content,
                },
            });
            loadSalary();
        } catch (err) {
            console.error("Greška pri brisanju:", err);
        }
    }

    yearSelect.addEventListener("change", loadSalary);
    monthSelect.addEventListener("change", loadSalary);

    loadSalary();
});
