const yearSelect = document.getElementById("yearSelect");
const monthSelect = document.getElementById("monthSelect");
const container = document.getElementById("scheduleContainer");

function loadSchedule() {
	const fd = new FormData();
	fd.append("year", yearSelect.value);
	fd.append("month", monthSelect.value);

	fetch("api/schedule.php", { method: "POST", body: fd })
		.then((r) => r.json())
		.then((data) => {
			if (data.success) {
				container.innerHTML = data.html;
				attachEvents();
				calculateTotalHours();
			}
		});
}

// Inline edit i dugmad
function attachEvents() {
	document.querySelectorAll(".day-input").forEach((input) => {
		input.addEventListener("blur", function () {
			const day = this.dataset.day;
			const val = this.value;
			const note = this.closest("div").querySelector(".note-input").value;
			saveDay(day, val, note);
			updateShiftButtons(this, val);
			calculateTotalHours();
		});
	});
	document.querySelectorAll(".note-input").forEach((input) => {
		input.addEventListener("blur", function () {
			const day = this.dataset.day;
			const val = this.closest("div").querySelector(".day-input").value;
			const note = this.value;
			saveDay(day, val, note);
		});
	});
	document.querySelectorAll(".shift-btn").forEach((btn) => {
		btn.addEventListener("click", function () {
			const input = this.closest("div").querySelector(".day-input");
			const val = this.dataset.value;
			if (input.value === val) {
				input.value = "";
				this.classList.remove("btn-success");
				this.classList.add("btn-outline-secondary");
			} else input.value = val;
			input.dispatchEvent(new Event("blur"));
		});
	});
}

// Save day AJAX
function saveDay(day, value, note) {
	const fd = new FormData();
	fd.append("year", yearSelect.value);
	fd.append("month", monthSelect.value);
	fd.append("day", day);
	fd.append("value", value);
	fd.append("note", note);
	fetch("api/schedule.php", { method: "POST", body: fd });
}

// Dugmad update
function updateShiftButtons(input, value) {
	const buttons = input.closest("div").querySelectorAll(".shift-btn");
	buttons.forEach((btn) => {
		if (btn.dataset.value === value) {
			btn.classList.add("btn-success");
			btn.classList.remove("btn-outline-secondary");
		} else {
			btn.classList.remove("btn-success");
			btn.classList.add("btn-outline-secondary");
		}
	});
}

// Računanje sati
function calculateTotalHours() {
	let total = 0;
	document.querySelectorAll(".day-input").forEach((input) => {
		const val = input.value.trim();
		const m = val.match(/(\d{2})-(\d{2})/);
		if (m) {
			let start = parseInt(m[1]),
				end = parseInt(m[2]);
			if (end < start) end += 24;
			total += end - start;
		}
	});
	const badge = document.querySelector(".card-title .badge");
	if (badge) badge.textContent = "Ukupno sati: " + total;
}

// Inicijalno učitavanje
loadSchedule();
yearSelect.addEventListener("change", loadSchedule);
monthSelect.addEventListener("change", loadSchedule);
