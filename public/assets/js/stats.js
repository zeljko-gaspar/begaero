async function recordStat(category, event) {
    try {
        const res = await fetch("/api/stats", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ category, event }),
        });

        const data = await res.json();
        console.log(`Zabeleženo: ${category}/${event} → ${data.count}`);
    } catch (err) {
        console.error("Greška pri slanju statistike:", err);
    }
}

async function showStat(category, event, elementId) {
    try {
        const res = await fetch("/api/stats");
        const allData = await res.json();
        const count = allData?.[category]?.[event] ?? 0;
        document.getElementById(elementId).textContent = ` ${count} puta.`;
    } catch (err) {
        console.error("Greška:", err);
    }
}

// automatski beleži SUBMIT svih formi
document.addEventListener("submit", (e) => {
    if (e.target && e.target.tagName === "FORM") {
        const formName = e.target.dataset.stat || e.target.id || "unnamedForm";
        recordStat("Popunjavanje", formName);
    }
});

// sortiranje kolona
document.addEventListener("click", (e) => {
    if (e.target.tagName !== "TH") return;

    const th = e.target;
    const table = th.closest("table");
    const tbody = table.querySelector("tbody");
    const index = Array.from(th.parentNode.children).indexOf(th);
    const rows = Array.from(tbody.querySelectorAll("tr"));

    const asc = !th.classList.contains("asc");
    table
        .querySelectorAll("th")
        .forEach((h) => h.classList.remove("asc", "desc"));
    th.classList.add(asc ? "asc" : "desc");

    rows.sort((a, b) => {
        const A = a.children[index].innerText.toLowerCase();
        const B = b.children[index].innerText.toLowerCase();

        if (!isNaN(A) && !isNaN(B)) return asc ? A - B : B - A;
        return asc ? A.localeCompare(B) : B.localeCompare(A);
    });

    rows.forEach((r) => tbody.appendChild(r));
});
