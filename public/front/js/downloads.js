document.addEventListener("DOMContentLoaded", () => {
	const container = document.querySelector("#downloads-content");

	fetch("data/downloads.json")
		.then((res) => res.json())
		.then((data) => {
			container.innerHTML = ""; // očisti prethodni sadržaj

			data.forEach((item) => {
				const card = document.createElement("div");
				card.classList.add("col");

				card.innerHTML = `
                    <a target="_blank" href="${item.link}" class="card text-decoration-none">
                        <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="180" role="img"
                            aria-label="Placeholder: ${item.name}">
                            <title>${item.name}</title>
                            <defs>
                                <linearGradient id="bg-gradient" x1="1" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#481780" />
                                    <stop offset="100%" stop-color="#00a0fe" />
                                </linearGradient>
                            </defs>
                            <rect width="100%" height="100%" fill="url(#bg-gradient)" />
                            <text x="50%" y="50%" text-anchor="middle" dominant-baseline="middle" font-size="12"
                                fill="#dee2e6">${item.name}</text>
                        </svg>
                        <div class="card-body text-center">
                            <span class="btn btn-primary">PREUZMI</span>
                        </div>
                    </a>
                `;

				container.appendChild(card);
			});
		})
		.catch((err) => console.error("Greška pri učitavanju JSON-a:", err));
});
