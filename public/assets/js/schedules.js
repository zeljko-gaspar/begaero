const yearSelect = document.getElementById("yearSelect");
const monthSelect = document.getElementById("monthSelect");
const loadBtn = document.getElementById("loadBtn");
const container = document.getElementById("scheduleContainer");

loadBtn.addEventListener("click", () => {
    loadSchedule();
    updateTotalHours(); // ✔️ refresh ukupne satnice kad klikneš Učitaj
});

// ✔️ Automatsko učitavanje kada se promeni godina ili mesec
yearSelect.addEventListener("change", loadSchedule);
monthSelect.addEventListener("change", loadSchedule);

// ✔️ Učitaj odmah kada se stranica otvori
window.addEventListener("DOMContentLoaded", loadSchedule);

function loadSchedule() {
    const fd = new FormData();
    fd.append("year", yearSelect.value);
    fd.append("month", monthSelect.value);

    fetch(loadUrl, {
        method: "POST",
        headers: { "X-CSRF-TOKEN": getToken() },
        body: fd,
    })
        .then((res) => res.json())
        .then((data) => {
            if (data.success) {
                container.innerHTML = data.html;
                attachEvents();
                updateTotalHours(); // ✔️ automatsko ažuriranje ukupno sati
            }
        });
}

function attachEvents() {
    document.querySelectorAll(".day-input").forEach((inp) => {
        inp.addEventListener("blur", () => {
            const day = inp.dataset.day;
            const value = inp.value;
            const note = getNote(day);
            saveDay(day, value, note);
            updateTotalHours();
        });
    });

    document.querySelectorAll(".note-input").forEach((inp) => {
        inp.addEventListener("blur", () => {
            const day = inp.dataset.day;
            const note = inp.value;
            const value = getValue(day);
            saveDay(day, value, note);
        });
    });

    document.querySelectorAll(".shift-btn").forEach((btn) => {
        btn.addEventListener("click", () => {
            const day = btn.closest("li").querySelector(".day-input")
                .dataset.day;
            const value = btn.dataset.value;
            const note = getNote(day);

            const input = document.querySelector(
                `.day-input[data-day="${day}"]`
            );
            input.value = value;

            updateBtnStyles(day, value);
            saveDay(day, value, note);
            updateTotalHours();
        });
    });
}

function saveDay(day, value, note) {
    const fd = new FormData();
    fd.append("year", yearSelect.value);
    fd.append("month", monthSelect.value);
    fd.append("day", day);
    fd.append("value", value);
    fd.append("note", note);

    fetch(updateUrl, {
        method: "POST",
        headers: { "X-CSRF-TOKEN": getToken() },
        body: fd,
    });
}

function getValue(day) {
    const el = document.querySelector(`.day-input[data-day="${day}"]`);
    return el ? el.value : "";
}
function getNote(day) {
    const el = document.querySelector(`.note-input[data-day="${day}"]`);
    return el ? el.value : "";
}
function updateBtnStyles(day, selected) {
    document
        .querySelectorAll(`li input[data-day="${day}"] ~ .shift-btn`)
        .forEach((btn) => {
            btn.classList.remove("btn-success");
            btn.classList.add("btn-outline-secondary");
            if (btn.dataset.value === selected) {
                btn.classList.remove("btn-outline-secondary");
                btn.classList.add("btn-success");
            }
        });
}

function getToken() {
    return document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");
}

// ✔️ Funkcija za ažuriranje ukupnih sati
function updateTotalHours() {
    const values = document.querySelectorAll(".day-input");
    let total = 0;

    values.forEach((inp) => {
        const val = parseFloat(inp.value);
        if (!isNaN(val)) total += val;
    });

    const totalEl = document.querySelector("#totalHours");
    if (totalEl) totalEl.textContent = total.toFixed(2);
}
