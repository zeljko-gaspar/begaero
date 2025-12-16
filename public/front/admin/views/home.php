<?php
$today = date("d.m.Y");
?>
<style>
    .fs-70 {
        font-size: 70px;
    }

    body {
        padding-top: 55px;
    }

    @media only screen and (max-width: 991px) {
        body {
            padding-top: 45px;
        }
    }
    }
</style>
<main class="home-page position-relative">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="mb-5" id="importantNotes"></div>
            </div>

            <div class="col-12">
                <h1 class="text-center text-white fs-70">ADMIN</h1>
            </div>
        </div>
    </div>
</main>

<script>
    async function loadImportantNotes() {
        const res = await fetch("/api/notes.php?action=read");
        const notes = await res.json();

        const container = document.getElementById("importantNotes");
        container.innerHTML = "";

        // filtriramo samo important beleške
        notes
            .filter(n => n.important)
            .sort((a, b) => b.id - a.id)
            .forEach(n => {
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
</script>