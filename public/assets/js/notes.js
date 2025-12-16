document.addEventListener("DOMContentLoaded", () => {
    // ako postoji div notes ili home-notes — učitaj beleške
    const notesDiv = document.getElementById("notes");
    const homeNotesDiv = document.getElementById("home-notes");

    if (notesDiv) {
        // notes stranica (CRUD)
        loadNotes();
    }

    if (homeNotesDiv) {
        // home stranica (samo važne, read-only)
        loadNotes({
            onlyImportant: true,
            readonly: true,
            target: "home-notes",
        });
    }

    // FORM handler samo ako forma postoji (dakle na notes stranici)
    const form = document.getElementById("noteForm");
    if (form) {
        form.addEventListener("submit", async (e) => {
            e.preventDefault();

            const payload = {
                id: document.getElementById("noteId").value || null,
                category: document.querySelector(
                    "input[name='category']:checked"
                ).value,
                subject: document.getElementById("subject").value.trim(),
                note: document.getElementById("note").value.trim(),
                important: document.getElementById("important").checked,
            };

            const res = await fetch("/api/notes", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(payload),
            });

            if (res.ok) {
                form.reset();
                document.getElementById("noteId").value = "";
                loadNotes();
            }
        });
    }
});

async function loadNotes(settings = {}) {
    const {
        onlyImportant = false,
        readonly = false,
        target = "notes",
    } = settings;

    const container = document.getElementById(target);
    if (!container) {
        console.error("Notes target element not found:", target);
        return;
    }

    const res = await fetch("/api/notes");
    const notes = await res.json();

    container.innerHTML = "";

    notes.forEach((n) => {
        if (onlyImportant && !n.important) return;

        const div = document.createElement("div");
        div.className = "card p-3 mb-3 " + (n.important ? "border-danger" : "");

        div.innerHTML = `
            <small>${n.category}</small>
            <h4>${n.subject || ""}</h4>
            <p>${n.note}</p>
        `;

        // CRUD dugmići — samo ako nije readonly mod
        if (!readonly) {
            div.innerHTML += `
                <button class="btn btn-sm btn-warning edit">Izmeni</button>
                <button class="btn btn-sm btn-danger delete">Obriši</button>
            `;

            div.querySelector(".edit").onclick = () => editNote(n);
            div.querySelector(".delete").onclick = () => deleteNote(n.id);
        }

        container.appendChild(div);
    });
}

function editNote(n) {
    document.getElementById("noteId").value = n.id;
    document.getElementById("subject").value = n.subject || "";
    document.getElementById("note").value = n.note;
    document.getElementById("important").checked = n.important;

    document.querySelector(
        `input[name='category'][value='${n.category}']`
    ).checked = true;
}

async function deleteNote(id) {
    await fetch(`/api/notes/${id}`, { method: "DELETE" });
    loadNotes();
}
