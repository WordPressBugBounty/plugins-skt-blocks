/**
 * SKT Blocks — Woo Product Images: thumbnail -> main image swap.
 * Pure vanilla JS, no dependencies, no external calls.
 */
(function () {
	"use strict";

	function initGallery(root) {
		if (root.getAttribute("data-skt-pi-ready") === "1") {
			return;
		}
		root.setAttribute("data-skt-pi-ready", "1");

		var mainImg = root.querySelector(".skt-pi__main img");
		if (!mainImg) {
			return;
		}
		var thumbs = root.querySelectorAll(".skt-pi__thumb");

		function activate(btn) {
			var full = btn.getAttribute("data-full");
			var srcset = btn.getAttribute("data-srcset");
			if (full) {
				mainImg.setAttribute("src", full);
				if (srcset) {
					mainImg.setAttribute("srcset", srcset);
				} else {
					mainImg.removeAttribute("srcset");
				}
				mainImg.removeAttribute("sizes");
			}
			for (var j = 0; j < thumbs.length; j++) {
				thumbs[j].classList.toggle("is-active", thumbs[j] === btn);
			}
		}

		for (var i = 0; i < thumbs.length; i++) {
			(function (btn) {
				btn.addEventListener("click", function () {
					activate(btn);
				});
				btn.addEventListener("keydown", function (e) {
					if (e.key === "Enter" || e.key === " " || e.key === "Spacebar") {
						e.preventDefault();
						activate(btn);
					}
				});
			})(thumbs[i]);
		}

		// Prev/next arrows: cycle through the gallery (wraps around).
		var prev = root.querySelector(".skt-pi__arrow--prev");
		var next = root.querySelector(".skt-pi__arrow--next");
		function currentIndex() {
			for (var k = 0; k < thumbs.length; k++) {
				if (thumbs[k].classList.contains("is-active")) {
					return k;
				}
			}
			return 0;
		}
		function go(delta) {
			if (!thumbs.length) {
				return;
			}
			var n = (currentIndex() + delta + thumbs.length) % thumbs.length;
			activate(thumbs[n]);
		}
		if (prev) {
			prev.addEventListener("click", function () {
				go(-1);
			});
		}
		if (next) {
			next.addEventListener("click", function () {
				go(1);
			});
		}
	}

	function run() {
		var roots = document.querySelectorAll(".skt-pi");
		for (var i = 0; i < roots.length; i++) {
			initGallery(roots[i]);
		}
	}

	if (document.readyState !== "loading") {
		run();
	} else {
		document.addEventListener("DOMContentLoaded", run);
	}
})();
