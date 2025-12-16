document.addEventListener("DOMContentLoaded", () => {
	const url = "data/export-as-doc-procedures.json";
	const table = document.querySelector("#export-as-doc-procedures-table");

	fetch(url)
		.then((response) => {
			if (!response.ok) {
				throw new Error("Greška pri čitanju JSON fajla");
			}
			return response.json();
		})
		.then((data) => {
			// Definišemo redosled i naslove kolona
			const columns = {
				doc_prepare: "PRIPRIPREMA<br>DOKUMENTACIJE",
				binder: "REGISTRATOR",
				kos: "KOS",
				customs: "CARINA",
				envelope: "KOVERTA",
				above_envelope: "NA KOVERTI",
				coordinator: "ŠEF SMENE",
				pir: "PIR",
				uld: "ULD",
				flights: "LETOVI",
				notes: "Napomene",
			};

			// --- THEAD ---
			const thead = document.createElement("thead");
			const headerRow = document.createElement("tr");

			// Prva kolona fiksna
			const thCompany = document.createElement("th");
			thCompany.classList.add("text-start");
			thCompany.innerHTML = "DESTINACIJE";
			headerRow.appendChild(thCompany);

			// Dodaj ostale kolone po definisanom redosledu
			Object.values(columns).forEach((title) => {
				const th = document.createElement("th");
				th.innerHTML = title;
				headerRow.appendChild(th);
			});

			thead.appendChild(headerRow);
			table.appendChild(thead);

			// --- TBODY ---
			const tbody = document.createElement("tbody");

			Object.entries(data).forEach(([company, info]) => {
				const row = document.createElement("tr");

				// Prva ćelija = labela (ako postoji), inače samo šifra
				const th = document.createElement("th");
				th.scope = "row";
				th.classList.add("text-start");
				th.innerHTML = info.label ?? company;
				row.appendChild(th);

				// Ostale ćelije prema redosledu u "columns"
				Object.keys(columns).forEach((key) => {
					if (key === "label") return; // preskoči labelu
					const td = document.createElement("td");
					td.innerHTML = info[key] ?? "";
					row.appendChild(td);
				});

				tbody.appendChild(row);
			});

			table.appendChild(tbody);
		})
		.catch((err) => {
			console.error("Došlo je do greške:", err);
		});
});
