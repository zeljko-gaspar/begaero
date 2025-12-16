document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("salaryForm");
    const rezultat = document.getElementById("rezultat");
    const stimulacija_cb = document.getElementById("stimulacija_cb");
    const stimulacija_input = document.getElementById("stimulacija");
    const osnovna_input = document.getElementById("osnovna_bruto");
    const resetBtn = document.getElementById("resetBtn");
    const bonus_bruto_input = document.getElementById("bonus_bruto");

    const fixedMenuOffset = 80; // prilagodi visini svog fiksnog menija

    // Automatski obračun stimulacije
    stimulacija_cb.addEventListener("change", () => {
        const osnovna = parseFloat(osnovna_input.value) || 0;
        stimulacija_input.value = stimulacija_cb.checked
            ? (osnovna * 0.1).toFixed(2)
            : 0;
    });

    osnovna_input.addEventListener("input", () => {
        const osnovna = parseFloat(osnovna_input.value) || 0;
        if (stimulacija_cb.checked)
            stimulacija_input.value = (osnovna * 0.1).toFixed(2);
        if (!bonus_bruto_input.dataset.manual)
            bonus_bruto_input.value = (osnovna * 0.07).toFixed(2);
    });

    bonus_bruto_input.addEventListener("input", () => {
        bonus_bruto_input.dataset.manual = true;
    });

    // Submit forme sa enter ili klikom
    form.addEventListener("submit", async (e) => {
        e.preventDefault(); // sprečava refresh

        rezultat.innerHTML = "<p>Računam…</p>";

        // Prikupljanje podataka iz inputa
        const data = {};
        form.querySelectorAll("input, select, textarea").forEach((input) => {
            data[input.id] =
                input.type === "checkbox"
                    ? input.checked
                    : parseFloat(input.value) || 0;
        });

        try {
            const res = await fetch("/api/earnings", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(data),
            });
            const json = await res.json();

            if (json.error) {
                rezultat.innerHTML = `<div class="err">${json.error}</div>`;
                return;
            }

            // Prikaz rezultata (tvoj postojeći HTML)
            rezultat.innerHTML = `
				<h3>Rezultat obračuna: neto isplata <strong>${Number(
                    json.neto_isplata
                ).toLocaleString("sr-RS")} RSD</strong></h3>
				<div class="box">
					<h4>Redovan rad</h4>
					<p><strong>Bruto (osnovna):</strong> ${Number(json.bruto).toLocaleString(
                        "sr-RS"
                    )} RSD</p>
					<p><strong>Neto (osnovna):</strong> ${Number(json.neto_osnovna).toLocaleString(
                        "sr-RS"
                    )} RSD</p>
					<p><strong>Satnica:</strong> ${Number(json.satnica).toLocaleString(
                        "sr-RS"
                    )} RSD</p>
				</div>
				<div class="box">
					<h4>Naknade zarade</h4>
					<p><strong>Stimulacija:</strong> ${Number(json.stimulacija).toLocaleString(
                        "sr-RS"
                    )} RSD</p>
					<p><strong>Sezonski bonus:</strong> ${Number(
                        json.sezonski_bonus
                    ).toLocaleString("sr-RS")} RSD</p>
					<p><strong>Prekovremeni (${json.prekovremeni_sati}h):</strong> ${Number(
                json.bruto_prekovremeni
            ).toLocaleString("sr-RS")} RSD</p>
					<p><strong>Noćni rad:</strong> ${Number(json.bruto_nocni).toLocaleString(
                        "sr-RS"
                    )} RSD</p>
					<p><strong>Rad na praznike:</strong> ${Number(
                        json.bruto_praznici
                    ).toLocaleString("sr-RS")} RSD</p>
					<p><strong>Plaćeno odsustvo:</strong> ${Number(
                        json.bruto_odsustvo
                    ).toLocaleString("sr-RS")} RSD</p>
					<p><strong>Minuli rad (${json.minuli_rad_proc}%):</strong> ${Number(
                json.bruto_minuli_rad
            ).toLocaleString("sr-RS")} RSD</p>
				</div>
				<div class="box">
					<h4>Naknada troškova & ostalo</h4>
					<p><strong>Topli obrok:</strong> ${Number(json.topli_obrok).toLocaleString(
                        "sr-RS"
                    )} RSD</p>
					<p><strong>Regres:</strong> ${Number(json.regres).toLocaleString(
                        "sr-RS"
                    )} RSD</p>
					<p><strong>Bonus bruto:</strong> ${Number(json.bonus_bruto).toLocaleString(
                        "sr-RS"
                    )} RSD</p>
					<p><strong>Bonus ispravka:</strong> ${Number(
                        json.bonus_ispravka
                    ).toLocaleString("sr-RS")} RSD</p>
				</div>
				<div class="box">
					<h4>Porezi i doprinosi</h4>
					<p><strong>Bruto ukupno:</strong> ${Number(json.bruto_ukupno).toLocaleString(
                        "sr-RS"
                    )} RSD</p>
					<p><strong>Osnovica za porez:</strong> ${Number(
                        json.osnovica_za_porez
                    ).toLocaleString("sr-RS")} RSD</p>
					<p><strong>Porez (10%):</strong> ${Number(json.porez).toLocaleString(
                        "sr-RS"
                    )} RSD</p>
					<p><strong>PIO (14%):</strong> ${Number(json.pio).toLocaleString(
                        "sr-RS"
                    )} RSD</p>
					<p><strong>Zdravstveno (5.15%):</strong> ${Number(
                        json.zdravstveno
                    ).toLocaleString("sr-RS")} RSD</p>
					<p><strong>Nezaposlenost (0.75%):</strong> ${Number(
                        json.nezaposlenost
                    ).toLocaleString("sr-RS")} RSD</p>
				</div>
				<h3>Ukupna neto isplata: <strong>${Number(json.neto_isplata).toLocaleString(
                    "sr-RS"
                )} RSD</strong></h3>
			`;

            // scroll do rezultata sa offset-om za fixed menu
            const topPos =
                rezultat.getBoundingClientRect().top +
                window.scrollY -
                fixedMenuOffset;
            window.scrollTo({ top: topPos, behavior: "smooth" });
        } catch (err) {
            console.error(err);
            rezultat.innerHTML = `<div class="err">Greška u komunikaciji sa serverom.</div>`;
        }
    });

    resetBtn.addEventListener("click", () => {
        form.reset();
        stimulacija_input.value = 0;
        stimulacija_cb.checked = false;
        rezultat.innerHTML = "";
        bonus_bruto_input.dataset.manual = false;
    });
});
