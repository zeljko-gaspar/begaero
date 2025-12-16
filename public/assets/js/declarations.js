const input = document.getElementById("declaration");
const status = document.getElementById("status");
const last = document.getElementById("last");

// Funkcija za prikaz poslednje vrednosti
function loadLastValue() {
    fetch("api/declarations")
        .then((res) => res.json())
        .then((data) => {
            if (data && data.declaration) {
                last.textContent = `${data.declaration} (${data.timestamp})`;
            } else {
                last.textContent = "Nema podataka.";
            }
        })
        .catch(() => (last.textContent = "Greška pri učitavanju."));
}

// Učitaj odmah pri pokretanju
loadLastValue();

// Ograniči unos na 4 cifre
input.addEventListener("input", function () {
    if (this.value.length > 4) {
        this.value = this.value.slice(0, 4);
    }
});

// Snimi na blur
input.addEventListener("blur", function () {
    const val = this.value.trim();

    if (!/^\d{4}$/.test(val)) {
        status.textContent = "Unesi tačno 4 cifre!";
        status.style.color = "red";
        return;
    }

    fetch("api/declarations", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "declaration=" + encodeURIComponent(val),
    })
        .then((response) => response.text())
        .then((data) => {
            status.textContent = data;
            status.style.color = "green";
            loadLastValue();
        })
        .catch(() => {
            status.textContent = "Greška pri snimanju!";
            status.style.color = "red";
        });
});
