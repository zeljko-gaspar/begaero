// prikaz trenutne statistike
async function updateKofiStat() {
	const res = await fetch("/api/kofi-stats.php");
	const data = await res.json();
	const statEl = document.getElementById("kofiStat");
	if (statEl) statEl.innerText = `Ko-fi donacije: ${data.total_clicks}`;
}
// Osveži na load
document.addEventListener("DOMContentLoaded", updateKofiStat);
