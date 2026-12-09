/**
 * Front-end behaviour for the SKT Lottie Animation block.
 *
 * Plain JS (NOT part of the webpack bundle, so it survives rebuilds). Uses the
 * global `lottie` from assets/js/lottie.min.js (lottie-web, MIT). Does nothing
 * unless a .skt-lottie__player[data-src] element is on the page.
 */
(function () {
	"use strict";

	function init() {
		if (typeof window.lottie === "undefined") {
			return;
		}
		var reduce =
			window.matchMedia &&
			window.matchMedia("(prefers-reduced-motion: reduce)").matches;

		var nodes = document.querySelectorAll(".skt-lottie__player[data-src]");

		Array.prototype.forEach.call(nodes, function (el) {
			if (el.getAttribute("data-skt-lottie-init") === "1") {
				return;
			}
			var src = el.getAttribute("data-src");
			if (!src) {
				return;
			}
			el.setAttribute("data-skt-lottie-init", "1");

			var trigger = el.getAttribute("data-trigger") || "autoplay";
			var loopOn = el.getAttribute("data-loop") === "1";
			var loopCount = parseInt(el.getAttribute("data-loop-count"), 10) || 0;
			var speed = parseFloat(el.getAttribute("data-speed")) || 1;
			var direction = parseInt(el.getAttribute("data-direction"), 10) || 1;
			var delay = parseInt(el.getAttribute("data-delay"), 10) || 0;
			var renderer =
				el.getAttribute("data-renderer") === "canvas" ? "canvas" : "svg";

			var loopVal = loopCount > 0 ? loopCount : loopOn;

			var anim;
			try {
				anim = window.lottie.loadAnimation({
					container: el,
					renderer: renderer,
					loop: loopVal,
					autoplay: false,
					path: src,
				});
			} catch (e) {
				return;
			}
			anim.setSpeed(speed);
			anim.setDirection(direction);

			// If the user prefers reduced motion, show the first frame, no motion.
			if (reduce) {
				anim.addEventListener("DOMLoaded", function () {
					anim.goToAndStop(0, true);
				});
				return;
			}

			var played = false;
			function play() {
				if (direction === -1) {
					anim.goToAndStop(anim.totalFrames, true);
				}
				anim.setDirection(direction);
				anim.play();
			}
			function playOnce() {
				if (played) {
					return;
				}
				played = true;
				if (delay > 0) {
					setTimeout(play, delay);
				} else {
					play();
				}
			}

			if (trigger === "hover") {
				el.addEventListener("mouseenter", function () {
					anim.setDirection(1);
					anim.play();
				});
				el.addEventListener("mouseleave", function () {
					anim.pause();
				});
			} else if (trigger === "click") {
				el.style.cursor = "pointer";
				el.addEventListener("click", function () {
					anim.goToAndStop(0, true);
					anim.setDirection(1);
					anim.play();
				});
			} else if (trigger === "scroll") {
				if ("IntersectionObserver" in window) {
					var obs = new IntersectionObserver(
						function (entries) {
							entries.forEach(function (entry) {
								if (entry.isIntersecting) {
									playOnce();
									obs.unobserve(el);
								}
							});
						},
						{ threshold: 0.25 }
					);
					obs.observe(el);
				} else {
					playOnce();
				}
			} else {
				// autoplay / on load
				playOnce();
			}
		});
	}

	if (document.readyState === "loading") {
		document.addEventListener("DOMContentLoaded", init);
	} else {
		init();
	}
})();
