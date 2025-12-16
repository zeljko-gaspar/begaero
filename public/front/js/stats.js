async function recordStat(category, event) {
	try {
		const res = await fetch("/api/stats.php", {
			method: "POST",
			headers: { "Content-Type": "application/json" },
			body: JSON.stringify({ category, event }),
		});

		const data = await res.json();
		console.log(`Zabeleženo: ${category}/${event} → ${data.count}`);
		return data.count;
	} catch (err) {
		console.error("Greška pri slanju statistike:", err);
	}
}

// Pomoćna funkcija za prikaz statistike inline
async function showStat(category, event, elementId) {
	try {
		const res = await fetch("/api/stats.php");
		const allData = await res.json();
		const count = allData?.[category]?.[event] ?? 0;
		const el = document.getElementById(elementId);
		if (el) el.textContent = ` ${count} puta.`;
	} catch (err) {
		console.error("Greška pri čitanju statistike:", err);
	}
}

document.addEventListener("submit", (e) => {
	if (e.target && e.target.tagName === "FORM") {
		// uzmi custom ime iz data-stat, ili fallback na id, ili "unnamedForm"
		const formName = e.target.dataset.stat || e.target.id || "unnamedForm";
		recordStat("Popunjavanje", formName);
	}
});

// omogućava sortiranje tabele po kliknutom zaglavlju
document.querySelectorAll("#statsTable th").forEach((th) => {
	th.addEventListener("click", () => {
		const table = th.closest("table");
		const tbody = table.querySelector("tbody");
		const index = Array.from(th.parentNode.children).indexOf(th);
		const rows = Array.from(tbody.querySelectorAll("tr"));

		const asc = !th.classList.contains("asc");
		table
			.querySelectorAll("th")
			.forEach((h) => h.classList.remove("asc", "desc"));
		th.classList.add(asc ? "asc" : "desc");

		rows.sort((a, b) => {
			const A = a.children[index].innerText.toLowerCase();
			const B = b.children[index].innerText.toLowerCase();
			if (!isNaN(A) && !isNaN(B)) return asc ? A - B : B - A;
			return asc ? A.localeCompare(B) : B.localeCompare(A);
		});

		rows.forEach((r) => tbody.appendChild(r));
	});
});

// Primeri upotrebe (možeš obrisati ili ostaviti kao šablon)
// brojimo otvaranje stranice
// recordStat('pages', 'dashboard/magacin');
// brojimo klik na dugme
// document.getElementById('refreshBtn').addEventListener('click', () => {
//     recordStat('buttons', 'refreshBtn');
// });
// brojimo blur inputa
// document.getElementById('declaration').addEventListener('blur', () => {
//     recordStat('inputs', 'declaration');
// });
