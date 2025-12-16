async function loadImportantNotes() {
	const res = await fetch("/api/notes.php?action=read");
	const notes = await res.json();

	const container = document.getElementById("importantNotes");
	container.innerHTML = "";

	// filtriramo samo important beleške
	notes
		.filter((n) => n.important)
		.sort((a, b) => b.id - a.id)
		.forEach((n) => {
			const div = document.createElement("div");
			div.className = "note";

			// dodaj dodatnu klasu ako je important
			if (n.important) {
				div.classList.add("important");
			}

			div.innerHTML = `<strong>[${n.category}]</strong> <em><u>${n.subject}</u></em>: ${n.note}`;
			container.appendChild(div);
		});
}

loadImportantNotes();
