/**
 * SKT Blocks — Woo Product Details: tab switching.
 * Pure vanilla JS, no dependencies, no external calls.
 * Clicking (or Enter/Space on) a tab shows its matching panel.
 */
(function () {
	"use strict";

	function activate(root, key) {
		var tabs = root.querySelectorAll(".skt-pd__tab");
		var panels = root.querySelectorAll(".skt-pd__panel");
		var i;
		for (i = 0; i < tabs.length; i++) {
			tabs[i].classList.toggle("is-active", tabs[i].getAttribute("data-tab") === key);
		}
		for (i = 0; i < panels.length; i++) {
			panels[i].classList.toggle("is-active", panels[i].getAttribute("data-panel") === key);
		}
	}

	function initTabs(root) {
		if (root.getAttribute("data-skt-tabs-ready") === "1") {
			return;
		}
		root.setAttribute("data-skt-tabs-ready", "1");

		var tabs = root.querySelectorAll(".skt-pd__tab");
		for (var i = 0; i < tabs.length; i++) {
			(function (tab) {
				tab.addEventListener("click", function () {
					activate(root, tab.getAttribute("data-tab"));
				});
				tab.addEventListener("keydown", function (e) {
					if (e.key === "Enter" || e.key === " " || e.key === "Spacebar") {
						e.preventDefault();
						activate(root, tab.getAttribute("data-tab"));
					}
				});
			})(tabs[i]);
		}
	}

	function initGallery(gallery) {
		if (gallery.getAttribute("data-skt-gal-ready") === "1") {
			return;
		}
		gallery.setAttribute("data-skt-gal-ready", "1");

		// The main image lives in the sibling .skt-pd__mainimg of the same .skt-pd__image.
		var imageWrap = gallery.closest ? gallery.closest(".skt-pd__image") : gallery.parentNode;
		if (!imageWrap) {
			return;
		}
		var mainImg = imageWrap.querySelector(".skt-pd__mainimg img");
		if (!mainImg) {
			return;
		}

		var thumbs = gallery.querySelectorAll(".skt-pd__thumb");
		for (var i = 0; i < thumbs.length; i++) {
			(function (btn) {
				btn.addEventListener("click", function () {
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
				});
			})(thumbs[i]);
		}
	}

	function run() {
		var roots = document.querySelectorAll(".skt-pd__tabs");
		for (var i = 0; i < roots.length; i++) {
			initTabs(roots[i]);
		}
		var galleries = document.querySelectorAll(".skt-pd__gallery");
		for (var g = 0; g < galleries.length; g++) {
			initGallery(galleries[g]);
		}
	}

	if (document.readyState !== "loading") {
		run();
	} else {
		document.addEventListener("DOMContentLoaded", run);
	}
})();
