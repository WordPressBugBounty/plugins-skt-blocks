/**
 * SKT Blocks — Star Rating fill-on-scroll animation.
 * The markup renders the fill at its final width (no-JS fallback). When a
 * block opts in (data-animate="1"), we reset the fill to 0 and animate it to
 * the rating width, either on scroll into view or on page load.
 */
(function () {
	"use strict";

	function prime(stars) {
		var fill = stars.querySelector(".skt-sr__fill");
		if (fill) fill.style.width = "0%";
	}

	function run(stars) {
		var pct = parseFloat(stars.getAttribute("data-value"));
		if (isNaN(pct)) pct = 0;
		var fill = stars.querySelector(".skt-sr__fill");
		if (fill) fill.style.width = pct + "%";
	}

	function initOne(stars) {
		if (stars.getAttribute("data-animate") !== "1") return;

		prime(stars);

		var trigger = stars.getAttribute("data-trigger") || "scroll";
		if (trigger === "load" || !("IntersectionObserver" in window)) {
			// next frame so the 0% is painted before transitioning
			requestAnimationFrame(function () {
				requestAnimationFrame(function () {
					run(stars);
				});
			});
			return;
		}

		var obs = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						run(stars);
						obs.unobserve(stars);
					}
				});
			},
			{ threshold: 0.3 }
		);
		obs.observe(stars);
	}

	function init() {
		var list = document.querySelectorAll('.skt-sr__stars[data-animate="1"]');
		for (var i = 0; i < list.length; i++) initOne(list[i]);
	}

	if (document.readyState === "loading") {
		document.addEventListener("DOMContentLoaded", init);
	} else {
		init();
	}
})();
