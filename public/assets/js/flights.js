let sviLetovi = [];
let poslednjeAzuriranje = null;
let trenutniSort = { kolona: null, smer: 1 };

async function ucitajLetove() {
    const res = await fetch("api/flights");
    const data = await res.json();
    sviLetovi = data;
    poslednjeAzuriranje = new Date();
    updateLastUpdate();
    filtriraj();
}

function prikazi(podaci) {
    const tbody = document.querySelector("#tabela tbody");
    tbody.innerHTML = "";
    podaci.forEach((let) => {
        const row = document.createElement("tr");
        row.innerHTML = `
          <td>${let.tip === "ID" ? "Odlazak" : "Dolazak"}</td>
          <td>${let.broj_leta}</td>
          <td>${let.destinacija}</td>
          <td>${let.st}</td>
          <td>${let.et}</td>
          <td>${let.remark}</td>
          <td>${let.datum}</td>
          <td>${let.gate_bay}</td>
          <td>${let.terminal}</td>
        `;
        tbody.appendChild(row);
    });
}

function filtriraj() {
    const dolazak = document.getElementById("chkDolazak").checked;
    const odlazak = document.getElementById("chkOdlazak").checked;
    const datum = document.getElementById("datumFilter").value;
    const letFilter = document.getElementById("letFilter").value.toUpperCase();
    const status = document.getElementById("statusFilter").value.toUpperCase();

    let filtrirani = sviLetovi.filter((l) => {
        const tipOk =
            (dolazak && l.tip === "IA") || (odlazak && l.tip === "ID");
        const datMatch = !datum || l.datum.includes(formatirajDatum(datum));
        const letMatch =
            !letFilter || l.broj_leta.toUpperCase().includes(letFilter);
        const statMatch = !status || l.remark.toUpperCase().includes(status);
        return tipOk && datMatch && letMatch && statMatch;
    });

    if (trenutniSort.kolona) {
        filtrirani.sort((a, b) => {
            const valA = (a[trenutniSort.kolona] || "").toUpperCase();
            const valB = (b[trenutniSort.kolona] || "").toUpperCase();
            if (valA < valB) return -1 * trenutniSort.smer;
            if (valA > valB) return 1 * trenutniSort.smer;
            return 0;
        });
    }

    prikazi(filtrirani);
}

function resetuj() {
    document.getElementById("chkDolazak").checked = true;
    document.getElementById("chkOdlazak").checked = true;
    document.getElementById("datumFilter").value = danasnjiDatum();
    document.getElementById("letFilter").value = "";
    document.getElementById("statusFilter").value = "";
    trenutniSort = { kolona: null, smer: 1 };
    document
        .querySelectorAll("th")
        .forEach((th) => th.classList.remove("sort-asc", "sort-desc"));
    filtriraj();
}

function danasnjiDatum() {
    const d = new Date();
    const y = d.getFullYear();
    const m = String(d.getMonth() + 1).padStart(2, "0");
    const day = String(d.getDate()).padStart(2, "0");
    return `${y}-${m}-${day}`;
}

function formatirajDatum(d) {
    const [y, m, day] = d.split("-");
    const meseci = [
        "Jan",
        "Feb",
        "Mar",
        "Apr",
        "May",
        "Jun",
        "Jul",
        "Aug",
        "Sep",
        "Oct",
        "Nov",
        "Dec",
    ];
    return `${day}-${meseci[parseInt(m) - 1]}-${String(y).slice(-2)}`;
}

function updateLastUpdate() {
    const el = document.getElementById("lastUpdate");
    if (poslednjeAzuriranje) {
        const h = String(poslednjeAzuriranje.getHours()).padStart(2, "0");
        const m = String(poslednjeAzuriranje.getMinutes()).padStart(2, "0");
        const s = String(poslednjeAzuriranje.getSeconds()).padStart(2, "0");
        el.textContent = `Poslednje osvežavanje: ${h}:${m}:${s}`;
    }
}

// SORTIRANJE klikom na kolonu
document.querySelectorAll("th[data-sort]").forEach((th) => {
    th.addEventListener("click", () => {
        const kolona = th.dataset.sort;
        if (trenutniSort.kolona === kolona) {
            trenutniSort.smer *= -1;
        } else {
            trenutniSort.kolona = kolona;
            trenutniSort.smer = 1;
        }

        document
            .querySelectorAll("th")
            .forEach((x) => x.classList.remove("sort-asc", "sort-desc"));
        th.classList.add(trenutniSort.smer === 1 ? "sort-asc" : "sort-desc");
        filtriraj();
    });
});

// Eventi
document.getElementById("chkDolazak").addEventListener("change", filtriraj);
document.getElementById("chkOdlazak").addEventListener("change", filtriraj);
document.getElementById("datumFilter").addEventListener("change", filtriraj);
document.getElementById("letFilter").addEventListener("input", filtriraj);
document.getElementById("statusFilter").addEventListener("input", filtriraj);
document.getElementById("resetBtn").addEventListener("click", resetuj);
document.getElementById("refreshBtn").addEventListener("click", ucitajLetove);

// inicijalno
document.getElementById("datumFilter").value = danasnjiDatum();
ucitajLetove();
