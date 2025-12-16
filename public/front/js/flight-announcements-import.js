const API = "api/flight-announcements-import.php";

document.getElementById("flight_number").addEventListener("change", (e) => {
	const opt = e.target.options[e.target.selectedIndex];
	document.getElementById("arrival_time").value = opt.dataset.arrival || "";
	document.getElementById("origin").value = opt.dataset.origin || "";
});

document.getElementById("importForm").addEventListener("submit", async (e) => {
	e.preventDefault();
	const data = {
		id: document.getElementById("flightId").value,
		flight_number: document.getElementById("flight_number").value,
		arrival_time: document.getElementById("arrival_time").value,
		origin: document.getElementById("origin").value,
		uld_types: getULDs(),
		total_awb: document.getElementById("total_awb").value,
		total_pcs: document.getElementById("total_pcs").value,
		total_weight: document.getElementById("total_weight").value,
		notes: document.getElementById("notes").value,
	};
	await fetch(API, {
		method: "POST",
		headers: { "Content-Type": "application/json" },
		body: JSON.stringify(data),
	});
	e.target.reset();
	document.getElementById("flightId").value = "";
	loadFlights();
});

function getULDs() {
	const arr = [];
	if (document.getElementById("uld_bulk").checked) arr.push("Bulk");
	if (document.getElementById("uld_pmc").checked)
		arr.push("PMC x" + (document.getElementById("pmc_qty").value || 1));
	if (document.getElementById("uld_aka").checked)
		arr.push("AKA x" + (document.getElementById("aka_qty").value || 1));
	return arr;
}

async function loadFlights() {
	const res = await fetch(API + "?action=read");
	const flights = await res.json();
	const c = document.getElementById("imports");
	c.innerHTML = "";
	flights
		.sort((a, b) => b.id - a.id)
		.forEach((f) => {
			const d = document.createElement("div");
			d.className = "announcement" + (f.completed ? " completed" : "");
			d.innerHTML = `
                <strong>${f.flight_number} | ${f.arrival_time} | ${
				f.origin
			}</strong><br>
                ULD: ${f.uld_types?.join(", ") || ""}<br>
                AWB: ${f.total_awb} | PCs: ${f.total_pcs} | Wght: ${
				f.total_weight
			}kg<br>
                Notes: ${f.notes}<br>
                ${
									!f.completed
										? `<button class="btn btn-primary" onclick='editFlight(${JSON.stringify(
												f
										  ).replace(/'/g, "&apos;")})'>✏️ Edit</button>`
										: ""
								}
                ${
									!f.completed
										? `<button class="btn btn-primary" onclick="complete(${f.id})">✔ Završeno</button>`
										: ""
								}
                <button class="btn btn-primary" onclick="del(${
									f.id
								})">🗑️</button>
            `;
			c.appendChild(d);
		});
}

function editFlight(f) {
	document.getElementById("flightId").value = f.id;
	document.getElementById("flight_number").value = f.flight_number;
	document.getElementById("arrival_time").value = f.arrival_time;
	document.getElementById("origin").value = f.origin;
	document.getElementById("total_awb").value = f.total_awb;
	document.getElementById("total_pcs").value = f.total_pcs;
	document.getElementById("total_weight").value = f.total_weight;
	document.getElementById("notes").value = f.notes || "";

	document.getElementById("uld_bulk").checked =
		f.uld_types?.some((u) => u.includes("Bulk")) || false;
	const pmc = f.uld_types?.find((u) => u.includes("PMC"));
	document.getElementById("uld_pmc").checked = !!pmc;
	document.getElementById("pmc_qty").value = pmc
		? pmc.replace(/\D/g, "") || 1
		: 1;
	const aka = f.uld_types?.find((u) => u.includes("AKA"));
	document.getElementById("uld_aka").checked = !!aka;
	document.getElementById("aka_qty").value = aka
		? aka.replace(/\D/g, "") || 1
		: 1;

	window.scrollTo({ top: 0, behavior: "smooth" });
}

async function del(id) {
	if (!confirm("Obrisati ovaj let?")) return;
	await fetch(API + "?action=delete&id=" + id);
	loadFlights();
}

async function complete(id) {
	await fetch(API + "?action=complete&id=" + id);
	loadFlights();
}

document.getElementById("clearAll").addEventListener("click", async () => {
	if (!confirm("Da li ste sigurni da želite obrisati SVE?")) return;
	await fetch(API + "?action=clear");
	loadFlights();
});

loadFlights();
