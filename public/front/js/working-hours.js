let workdaysData = [];

function renderTable() {
	const tbody = document.getElementById("workdays-body");
	tbody.innerHTML = "";

	workdaysData.forEach((item, index) => {
		const row = document.createElement("tr");
		row.classList.add("rwd-td");

		row.innerHTML = `
	  <td class="bg-dark-gray text-center-mobile">${item.mesec}</td>
	  <td contenteditable="true" class="text-center text-center-mobile" data-index="${index}" data-field="radni_dani">${item.radni_dani}</td>
	  <td contenteditable="true" class="text-center text-center-mobile" data-index="${index}" data-field="casovi">${item.casovi}</td>
	`;

		tbody.appendChild(row);
	});
}

// Učitavanje podataka iz JSON fajla
fetch("api/working-hours.php")
	.then((res) => res.json())
	.then((data) => {
		workdaysData = data;
		renderTable();
	});

// Praćenje izmena u tabeli
document.addEventListener("input", (e) => {
	if (e.target.hasAttribute("contenteditable")) {
		const index = e.target.getAttribute("data-index");
		const field = e.target.getAttribute("data-field");
		workdaysData[index][field] = e.target.innerText.trim();
	}
});

// Snimanje nazad u JSON
document.getElementById("saveBtn").addEventListener("click", () => {
	fetch("api/working-hours.php", {
		method: "POST",
		headers: { "Content-Type": "application/json" },
		body: JSON.stringify(workdaysData),
	})
		.then((res) => res.json())
		.then((resp) => {
			alert(resp.message || "Podaci sačuvani.");
		})
		.catch(() => alert("Došlo je do greške pri čuvanju."));
});
