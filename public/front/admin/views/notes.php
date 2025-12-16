<style>
    body {
        padding-top: 55px;
    }

    @media only screen and (max-width: 991px) {
        body {
            padding-top: 45px;
        }
    }
</style>

<main class="my-5">
    <div class="container">
        <div class="row">
            <div class="col">
                <h1 class="mb-5 text-center">BELEŠKE</h1>

                <form id="noteForm" class="mb-5">
                    <input type="hidden" id="noteId">
                    <div class="form-group">
                        <label>Naslov:</label>
                        <input class="btn btn-primary text-left" type="text" id="subject" placeholder="Naslov"
                            required><br><br>
                    </div>
                    <div class="form-check radio-group">
                        <label><input type="radio" name="category" value="Ostalo" checked required> Ostalo</label>
                        <label><input type="radio" name="category" value="Export stranci"> Export stranci</label>
                        <label><input type="radio" name="category" value="Export AirSerbia"> Export AirSerbia</label>
                        <label><input type="radio" name="category" value="Uvoz"> Uvoz</label>
                        <label><input type="radio" name="category" value="Blagajna uvoz"> Blagajna import</label>
                        <label><input type="radio" name="category" value="Blagajna izvoz"> Blagajna export</label>
                        <label><input type="radio" name="category" value="Gatepass"> Gatepass</label>
                        <label><input type="radio" name="category" value="Izdavanje"> Izdavanje</label>
                        <label><input type="radio" name="category" value="Pošta"> Pošta</label>
                        <label><input type="radio" name="category" value="Tracing"> Tracing</label>
                    </div>
                    <div class="mb-3 form-check">
                        <label><input type="checkbox" id="important" checked disabled> Important</label><br><br>
                    </div>

                    <div class="form-group">
                        <label>Beleška:</label><br>
                        <textarea class="btn btn-primary text-left" id="note" placeholder="Beleška"
                            required></textarea><br><br>
                    </div>

                    <div class="form-group">
                        <button class="btn btn-primary" type="submit">Sačuvaj</button>
                    </div>
                </form>

                <div id="notes"></div>
            </div>
        </div>
    </div>

</main>

<script>
    const API = "../api/notes.php"; // apsolutna putanja

    async function loadNotes() {
        const res = await fetch(API + "?action=read");
        const notes = await res.json();
        notes.sort((a, b) => b.id - a.id); // sortira opadajuće po id
        const container = document.getElementById("notes");
        container.innerHTML = "";

        notes
            .filter(n => n.important) // prikazuje samo važne beleške
            .forEach(n => {
                const div = document.createElement("div");
                div.className = "note";
                if (n.important) div.classList.add("important");

                div.innerHTML = `<strong>[${n.category}]</strong> <em>${n.subject}</em>: 
                <p>${n.note.replace(/\n/g, "<br>")}</p>
                <button class="btn btn-primary" onclick="editNote(${n.id}, '${n.category}', '${n.subject}', \`${n.note}\`, ${n.important})">✏️</button>
                <button class="btn btn-primary" onclick="deleteNote(${n.id}, this)">🗑️</button>`;
                container.appendChild(div);
            });
    }


    async function saveNote(e) {
        e.preventDefault();
        const id = document.getElementById("noteId").value;
        const subject = document.getElementById("subject").value;
        const note = document.getElementById("note").value;
        const category = document.querySelector('input[name="category"]:checked').value;

        const important = document.getElementById("important").checked;

        await fetch(API, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id, category, subject, note, important })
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
        document.querySelector(`input[name="category"][value="${category}"]`).checked = true;
        document.getElementById("important").checked = important; // setovanje checkboxa
    }

    document.getElementById("noteForm").addEventListener("submit", saveNote);
    loadNotes();
</script>