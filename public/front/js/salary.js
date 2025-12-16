const yearSelect = document.getElementById("yearSelect");
const monthSelect = document.getElementById("monthSelect");
const container = document.getElementById("salaryContainer");

function loadSalary() {
	const fd = new FormData();
	fd.append("year", yearSelect.value);
	fd.append("month", monthSelect.value);

	fetch("api/salary.php", { method: "POST", body: fd })
		.then((r) => r.json())
		.then((data) => {
			if (data.success) {
				container.innerHTML = data.html;
				attachEvents();
				document.getElementById("yearTotal").textContent =
					data.yearTotal + " RSD";
				document.getElementById("allTotal").textContent =
					data.allTotal + " RSD";
			}
		});
}

function attachEvents() {
	container.querySelectorAll("li").forEach((li) => {
		if (li.dataset.listenerAttached) return;
		li.dataset.listenerAttached = true;

		li.querySelector(".save-btn").addEventListener("click", () => {
			savePayment(li.dataset.id);
		});

		li.querySelector(".delete-btn").addEventListener("click", () => {
			deletePayment(li.dataset.id);
		});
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

function savePayment(id) {
	const li = container.querySelector('li[data-id="' + id + '"]');
	const amount = li.querySelector(".amount-input").value;
	const date = li.querySelector(".date-input").value;
	const note = li.querySelector(".note-input").value;

	const fd = new FormData();
	fd.append("year", yearSelect.value);
	fd.append("month", monthSelect.value);
	fd.append("id", id);
	fd.append("amount", amount);
	fd.append("date", date);
	fd.append("note", note);

	fetch("api/salary.php", { method: "POST", body: fd }).then(() =>
		loadSalary()
	);
}

function deletePayment(id) {
	const fd = new FormData();
	fd.append("year", yearSelect.value);
	fd.append("month", monthSelect.value);
	fd.append("delete_id", id);

	fetch("api/salary.php", { method: "POST", body: fd }).then(() =>
		loadSalary()
	);
}

loadSalary();
yearSelect.addEventListener("change", loadSalary);
monthSelect.addEventListener("change", loadSalary);
