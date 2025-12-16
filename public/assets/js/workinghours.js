let workdaysData = [];

function renderTable() {
    const tbody = document.getElementById("workdays-body");
    tbody.innerHTML = "";

    workdaysData.forEach((item, index) => {
        const row = document.createElement("tr");
        row.innerHTML = `
            <td class="bg-dark-gray">${item.mesec}</td>
            <td contenteditable="true" data-index="${index}" data-field="radni_dani">${item.radni_dani}</td>
            <td contenteditable="true" data-index="${index}" data-field="casovi">${item.casovi}</td>
        `;

        tbody.appendChild(row);
    });
}

// Load
fetch(workdaysUrl)
    .then((res) => res.json())
    .then((data) => {
        workdaysData = data;
        renderTable();
    });

// Update data in array
document.addEventListener("input", (e) => {
    if (e.target.hasAttribute("contenteditable")) {
        const index = e.target.dataset.index;
        const field = e.target.dataset.field;
        workdaysData[index][field] = e.target.innerText.trim();
    }
});

// Save
document.getElementById("saveBtn").addEventListener("click", () => {
    fetch(workdaysUpdateUrl, {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')
                .content,
        },
        body: JSON.stringify(workdaysData),
    })
        .then((res) => res.json())
        .then((resp) => {
            alert(resp.message || "Sačuvano.");
        });
});
