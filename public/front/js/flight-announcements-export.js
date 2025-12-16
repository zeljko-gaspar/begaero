const API = "/api/flight-announcements-export.php";
let awbs = [];

// --- Auto populate ---
document
	.getElementById("flight_number")
	.addEventListener("change", function () {
		const selected = this.options[this.selectedIndex];
		document.getElementById("time").value =
			selected.getAttribute("data-time") || "";
		document.getElementById("awb_prefix").value =
			selected.getAttribute("data-prefix") || "";
		document.getElementById("destination").value =
			selected.getAttribute("data-destination") || "";
	});

// --- AWB CRUD ---
function renderAWBs() {
	const container = document.getElementById("awbList");
	container.innerHTML = "";
	awbs.forEach((a, index) => {
		const div = document.createElement("div");
		div.className = "awb-item";
		div.innerHTML = `${a.awb_prefix}-${a.awb_suffix} | Količina: ${a.quantity} | Težina: ${a.weight}kg
            <button class="btn btn-primary" type="button" onclick="editAWB(${index})">✏️</button>
            <button class="btn btn-primary" type="button" onclick="deleteAWB(${index})">🗑️</button>`;
		container.appendChild(div);
	});
}

document.getElementById("addAwbBtn").addEventListener("click", () => {
	const suffix = document.getElementById("awb_suffix").value.trim();
	const quantity = parseInt(document.getElementById("awb_quantity").value) || 0;
	const weight = parseFloat(document.getElementById("awb_weight").value) || 0;
	const prefix = document.getElementById("awb_prefix").value;
	if (!suffix || !prefix) {
		alert("Prefix i suffix su obavezni");
		return;
	}
	if (!/^\d{4}$/.test(suffix)) {
		alert("Suffix mora imati tačno 4 cifre");
		return;
	}
	const awbData = { awb_prefix: prefix, awb_suffix: suffix, quantity, weight };
	const id = document.getElementById("awbId").value;
	if (id !== "") {
		awbs[id] = awbData;
	} else {
		awbs.push(awbData);
	}
	document.getElementById("awb_suffix").value = "";
	document.getElementById("awb_quantity").value = "";
	document.getElementById("awb_weight").value = "";
	document.getElementById("awbId").value = "";
	renderAWBs();
});

function editAWB(index) {
	const a = awbs[index];
	document.getElementById("awb_suffix").value = a.awb_suffix;
	document.getElementById("awb_quantity").value = a.quantity;
	document.getElementById("awb_weight").value = a.weight;
	document.getElementById("awbId").value = index;
}

function deleteAWB(index) {
	if (!confirm("Obrisati ovaj AWB?")) return;
	awbs.splice(index, 1);
	renderAWBs();
}

// --- Flight CRUD ---
document.getElementById("flightForm").addEventListener("submit", async (e) => {
	e.preventDefault();
	const id = document.getElementById("flightId").value;
	const flight_number = document.getElementById("flight_number").value;
	const destination = document.getElementById("destination").value;
	const shipment_type = document.querySelector(
		'input[name="shipment_type"]:checked'
	)?.value;
	const notes = document.getElementById("notes").value;
	const shipment_category = [];
	if (document.getElementById("category_goods").checked)
		shipment_category.push("Roba");
	if (document.getElementById("category_mail").checked)
		shipment_category.push("Pošta");
	const time = document.getElementById("time").value;

	if (!flight_number || !shipment_type) {
		alert("Broj leta i vrsta pošiljke su obavezni");
		return;
	}

	await fetch(API, {
		method: "POST",
		headers: { "Content-Type": "application/json" },
		body: JSON.stringify({
			id,
			flight_number,
			destination,
			time,
			shipment_type,
			shipment_category,
			notes,
			awbs,
		}),
	});

	document.getElementById("flightForm").reset();
	awbs = [];
	renderAWBs();
	loadFlights();
});

async function loadFlights() {
	const res = await fetch(API + "?action=read");
	const flights = await res.json();
	const container = document.getElementById("announcements");
	container.innerHTML = "";
	flights
		.sort((a, b) => b.id - a.id)
		.forEach((f) => {
			const div = document.createElement("div");
			div.className = "announcement";
			if (f.completed) div.style.background = "#d4edda";
			div.innerHTML = `
            <strong>Let: ${f.flight_number} | ${f.time} | ${
				f.destination
			} | ${f.shipment_type.toUpperCase()}</strong> | ${
				Array.isArray(f.shipment_category)
					? f.shipment_category.join(", ")
					: f.shipment_category
			}<br>
            Napomena: ${f.notes}<br>
            AWBs:<br>${f.awbs
							.map(
								(a) =>
									`${a.awb_prefix}-${a.awb_suffix} | Količina: ${a.quantity} | Težina: ${a.weight}kg`
							)
							.join("<br>")}<br>
            <button class="btn btn-primary mt-2" type="button" onclick="editFlight(${
							f.id
						})">✏️</button>
            <button class="btn btn-primary mt-2" type="button" onclick="deleteFlight(${
							f.id
						},this)">🗑️</button>
            ${
							!f.completed
								? `<button class="btn btn-primary mt-2" type="button" onclick="completeFlight(${f.id})">✔️ Završeno</button>`
								: ""
						}
        `;
			container.appendChild(div);
		});
}

function editFlight(id) {
	fetch(API + "?action=read")
		.then((res) => res.json())
		.then((flights) => {
			const f = flights.find((x) => x.id === id);
			if (!f) return;
			document.getElementById("flightId").value = f.id;
			document.getElementById("flight_number").value = f.flight_number;
			document.getElementById("time").value = f.time;
			document.getElementById("destination").value = f.destination;
			document.querySelector(
				`input[name="shipment_type"][value="${f.shipment_type}"]`
			).checked = true;
			document.getElementById("notes").value = f.notes;
			document.getElementById("category_goods").checked =
				f.shipment_category.includes("Goods");
			document.getElementById("category_mail").checked =
				f.shipment_category.includes("Mail");
			awbs = f.awbs || [];
			renderAWBs();
		});
}

async function deleteFlight(id, btn) {
	if (!confirm("Obrisati ovaj let?")) return;
	await fetch(API + "?action=delete&id=" + id);
	loadFlights();
}

async function completeFlight(id) {
	await fetch(API + "?action=complete&id=" + id);
	loadFlights();
}

document.getElementById("clearAllBtn").addEventListener("click", async () => {
	if (!confirm("Da li ste sigurni da želite obrisati SVE letove?")) return;
	await fetch(API + "?action=clear");
	loadFlights();
});

loadFlights();
