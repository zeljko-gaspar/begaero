const EXPORT_API = "/api/flight-announcements-export.php";
const IMPORT_API = "/api/flight-announcements-import.php";

async function loadFlights(api, containerId) {
	const res = await fetch(api + "?action=read");
	const flights = await res.json();
	const container = document.getElementById(containerId);
	container.innerHTML = "";

	// Sort descending po id
	flights
		.sort((a, b) => b.id - a.id)
		.forEach((f) => {
			const div = document.createElement("div");
			div.className = "announcement";
			if (f.completed) div.style.background = "#d4edda"; // zelena za završene

			// Prikaz polja po tipu leta
			let content = `<strong>Let: ${f.flight_number} | ${
				f.time || f.arrival_time || ""
			} | ${f.destination || f.origin || ""}</strong><br>`;

			if (f.total_awb !== undefined) {
				// Import let
				content += `
                Total AWB: ${f.total_awb} | Total PCs: ${
					f.total_pcs
				} | Total Wght: ${f.total_weight}kg<br>
                ULDs: ${(f.uld || [])
									.map((u) => (u.qty ? `${u.type} (${u.qty})` : u.type))
									.join(", ")}<br>
            `;
			} else {
				// Export let
				content += `
                Tip opreme: ${f.shipment_type?.toUpperCase() || ""}<br>
                Vrsta pošiljke: ${
									Array.isArray(f.shipment_category)
										? f.shipment_category.join(", ")
										: f.shipment_category || ""
								}<br>
                AWBs:<br>
                ${(f.awbs || [])
									.map(
										(a) =>
											`${a.awb_prefix}-${a.awb_suffix} | Qty: ${a.quantity} | Weight: ${a.weight}kg`
									)
									.join("<br>")}<br>
            `;
			}

			content += `Napomene: ${f.notes || ""}<br>`;
			if (!f.completed)
				content += `<button class="btn btn-primary mt-2" onclick="markCompleted('${api}', ${f.id}, this)">✔ Završeno</button>`;

			div.innerHTML = content;
			container.appendChild(div);
		});
}

async function markCompleted(api, id, btn) {
	await fetch(`${api}?action=complete&id=${id}`);
	btn.parentElement.style.background = "#d4edda"; // oboji div
	btn.remove(); // ukloni dugme
}

// --- Učitaj odvojeno ---
loadFlights(EXPORT_API, "exportFlights");
loadFlights(IMPORT_API, "importFlights");
