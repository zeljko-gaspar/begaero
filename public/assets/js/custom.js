document.addEventListener("DOMContentLoaded", function () {
	// on load add class
	document.body.classList.add("loaded");

	// Funkcija da proveri da li je element u viewportu
	function isInViewport(el) {
		const rect = el.getBoundingClientRect();
		return rect.top < window.innerHeight && rect.bottom > 0;
	}

	function checkElements() {
		// animacija
		document.querySelectorAll(".z-animate").forEach(function (el) {
			if (isInViewport(el)) {
				el.classList.add("active");
			} else {
				el.classList.remove("active");
			}
		});

		// skrolovana klasa na body
		if (window.scrollY > 30) {
			document.body.classList.add("scrolled");
		} else {
			document.body.classList.remove("scrolled");
		}
	}

	// Binduj resize, scroll i load
	window.addEventListener("resize", checkElements);
	window.addEventListener("scroll", checkElements);
	window.addEventListener("load", checkElements);

	// smooth scroll
	document.querySelectorAll("a[href^='#']").forEach(function (anchor) {
		anchor.addEventListener("click", function (e) {
			e.preventDefault();
			const target = document.querySelector(this.getAttribute("href"));
			if (target) {
				const offset =
					target.getBoundingClientRect().top + window.scrollY - 120;
				window.scrollTo({
					top: offset,
					behavior: "smooth",
				});
			}
		});
	});
});
