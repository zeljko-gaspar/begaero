const API = "/api/notes.php"; // apsolutna putanja

async function loadNotes() {
	const res = await fetch(API + "?action=read");
	const notes = await res.json();
	notes.sort((a, b) => b.id - a.id); // sortira opadajuće po id
	const container = document.getElementById("notes");
	container.innerHTML = "";
	notes.forEach((n) => {
		const div = document.createElement("div");
		div.className = "note"; // osnovna klasa

		// dodaj dodatnu klasu ako je important
		if (n.important) {
			div.classList.add("important");
		}

		div.innerHTML = `<strong>[${n.category}]</strong> <em>${n.subject}</em>: 
    <p>${n.note.replace(/\n/g, "<br>")}</p>
    <button class="btn btn-primary" onclick="editNote(${n.id}, '${
			n.category
		}', '${n.subject}', \`${n.note}\`, ${n.important})">✏️</button>
    <button class="btn btn-primary" onclick="deleteNote(${
			n.id
		}, this)">🗑️</button>`;
		container.appendChild(div);
	});
}

async function saveNote(e) {
	e.preventDefault();
	const id = document.getElementById("noteId").value;
	const subject = document.getElementById("subject").value;
	const note = document.getElementById("note").value;
	const category = document.querySelector(
		'input[name="category"]:checked'
	).value;

	const important = document.getElementById("important").checked;

	await fetch(API, {
		method: "POST",
		headers: { "Content-Type": "application/json" },
		body: JSON.stringify({ id, category, subject, note, important }),
	});

	document.getElementById("noteForm").reset();
	loadNotes();
}

async function deleteNote(id, btn) {
	if (!confirm("Obrisati belešku?")) return;
	await fetch(API + "?action=delete&id=" + id);
	btn.parentElement.remove();
}

function editNote(id, category, subject, note, important) {
	document.getElementById("noteId").value = id;
	document.getElementById("subject").value = subject;
	document.getElementById("note").value = note;
	document.querySelector(
		`input[name="category"][value="${category}"]`
	).checked = true;
	document.getElementById("important").checked = important; // setovanje checkboxa
}

document.getElementById("noteForm").addEventListener("submit", saveNote);
loadNotes();
