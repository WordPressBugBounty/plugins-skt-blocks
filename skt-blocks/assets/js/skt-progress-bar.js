/**
 * Front-end count-up for the SKT Progress Bar block. Plain JS, no deps.
 * Animates the bar fill / ring + the number when the block scrolls into view.
 * Markup is rendered at the final value, so with JS off the bar still shows.
 */
(function () {
	"use strict";

	var reduce =
		window.matchMedia &&
		window.matchMedia("(prefers-reduced-motion: reduce)").matches;

	// Easing functions — matched (approximately) to the CSS timing functions
	// used for the bar fill / ring, so the number keeps pace with the bar.
	function easeFn(name, p) {
		switch (name) {
			case "linear":
				return p;
			case "ease-in":
				return p * p * p;
			case "ease-out":
				return 1 - Math.pow(1 - p, 3);
			case "ease":
			case "ease-in-out":
				return p < 0.5 ? 4 * p * p * p : 1 - Math.pow(-2 * p + 2, 3) / 2;
			default:
				return 1 - Math.pow(1 - p, 3);
		}
	}

	function countNumber(el, to, duration, prefix, suffix, easing) {
		var start = null;
		function step(ts) {
			if (start === null) start = ts;
			var p = Math.min(1, (ts - start) / duration);
			var val = Math.round(to * easeFn(easing, p));
			el.textContent = prefix + val + suffix;
			if (p < 1) requestAnimationFrame(step);
			else el.textContent = prefix + to + suffix;
		}
		requestAnimationFrame(step);
	}

	function prime(root) {
		// Set the "empty" starting state without animating.
		var fill = root.querySelector(".skt-pb__fill");
		var svg = root.querySelector(".skt-pb__svg-fill");
		if (fill) {
			fill.style.transition = "none";
			fill.style.width = "0%";
			void fill.getBoundingClientRect();
			fill.style.transition = "";
		}
		if (svg) {
			var dash = parseFloat(svg.getAttribute("stroke-dasharray")) || 0;
			svg.style.transition = "none";
			svg.style.strokeDashoffset = dash; // fully hidden
			void svg.getBoundingClientRect();
			svg.style.transition = "";
		}
		var num = root.querySelector(".skt-pb__num");
		if (num) {
			var pfx = root.getAttribute("data-prefix") || "";
			var sfx = root.getAttribute("data-suffix") || "";
			num.textContent = pfx + "0" + sfx;
		}
	}

	function run(root) {
		var pct = parseFloat(root.getAttribute("data-value")) || 0; // fill %
		var target = parseFloat(root.getAttribute("data-num")) || 0; // number to count to
		var duration = parseInt(root.getAttribute("data-duration"), 10) || 1500;
		var prefix = root.getAttribute("data-prefix") || "";
		var suffix = root.getAttribute("data-suffix") || "";
		var easing = root.getAttribute("data-easing") || "ease-out";
		var fill = root.querySelector(".skt-pb__fill");
		var svg = root.querySelector(".skt-pb__svg-fill");
		var num = root.querySelector(".skt-pb__num");

		if (fill) fill.style.width = pct + "%";
		if (svg) {
			var finalOffset = parseFloat(svg.getAttribute("stroke-dashoffset")) || 0;
			svg.style.strokeDashoffset = finalOffset;
		}
		if (num) countNumber(num, target, duration, prefix, suffix, easing);
	}

	function initOne(root) {
		if (root.getAttribute("data-skt-pb-init") === "1") return;
		root.setAttribute("data-skt-pb-init", "1");

		if (root.getAttribute("data-countup") !== "1" || reduce) {
			return; // leave markup at final value
		}

		prime(root);

		// Trigger: "load" animates straight away; "scroll" (default) waits until
		// the bar scrolls into view.
		var trigger = root.getAttribute("data-trigger") || "scroll";
		if (trigger === "load" || !("IntersectionObserver" in window)) {
			run(root);
			return;
		}

		var obs = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						run(root);
						obs.unobserve(root);
					}
				});
			},
			{ threshold: 0.3 }
		);
		obs.observe(root);
	}

	function init() {
		var nodes = document.querySelectorAll(".skt-pb[data-type]");
		Array.prototype.forEach.call(nodes, initOne);
	}

	if (document.readyState === "loading") {
		document.addEventListener("DOMContentLoaded", init);
	} else {
		init();
	}
})();
