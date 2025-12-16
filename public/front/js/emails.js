fetch("data/emails.json")
	.then((response) => response.json())
	.then((data) => {
		const list = document.getElementById("emails-list");

		// Iteriramo kroz ključeve objekta
		for (const label in data) {
			if (data.hasOwnProperty(label)) {
				const li = document.createElement("li");
				li.className = "list-group-item";
				li.innerHTML = `<strong>${label}</strong> - ${data[label]}`;
				list.appendChild(li);
			}
		}
	})
	.catch((error) => {
		console.error("Greška pri učitavanju JSON-a:", error);
	});
