/**
 * Front-end behaviour for the SKT Content Filter block.
 * Plain JS (not bundled). No dependencies.
 *
 * Reads filter buttons ([data-filter]/[data-all]) and items ([data-tags]),
 * then shows/hides items as filters change — no page reload.
 */
(function () {
	"use strict";

	function initOne(root) {
		if (root.getAttribute("data-skt-cf-init") === "1") return;
		root.setAttribute("data-skt-cf-init", "1");

		var match = root.getAttribute("data-match") === "all" ? "all" : "any";
		var initial = root.getAttribute("data-initial") === "none" ? "none" : "all";

		var items = Array.prototype.slice.call(
			root.querySelectorAll(".skt-cf__items > .skt-cf__item")
		);
		var itemTags = items.map(function (el) {
			var t = (el.getAttribute("data-tags") || "").trim();
			return t ? t.split(/\s+/) : [];
		});

		// active selections per group id -> array of option ids
		var selected = {};
		var hasAnim = /skt-cf--anim-/.test(root.className);

		function flatSelected() {
			var all = [];
			Object.keys(selected).forEach(function (gid) {
				all = all.concat(selected[gid]);
			});
			return all;
		}

		function apply(animate) {
			var sel = flatSelected();
			items.forEach(function (el, i) {
				var tags = itemTags[i];
				var show;
				if (sel.length === 0) {
					show = initial === "all";
				} else if (match === "all") {
					show = sel.every(function (s) {
						return tags.indexOf(s) !== -1;
					});
				} else {
					show = sel.some(function (s) {
						return tags.indexOf(s) !== -1;
					});
				}
				el.classList.toggle("is-hidden", !show);
				// (Re)play the entrance animation on items shown after a change.
				if (show && animate && hasAnim) {
					el.classList.remove("skt-cf-animate");
					void el.offsetWidth; // force reflow so the animation restarts
					el.classList.add("skt-cf-animate");
				}
			});
		}

		function setActiveClasses() {
			var groups = root.querySelectorAll(".skt-cf__group");
			Array.prototype.forEach.call(groups, function (group) {
				var gid = group.getAttribute("data-group");
				var sel = selected[gid] || [];
				var btns = group.querySelectorAll(".skt-cf__btn");
				Array.prototype.forEach.call(btns, function (btn) {
					if (btn.getAttribute("data-all") === "1") {
						btn.classList.toggle("is-active", sel.length === 0);
					} else {
						var f = btn.getAttribute("data-filter");
						btn.classList.toggle("is-active", sel.indexOf(f) !== -1);
					}
				});
			});
		}

		root.addEventListener("click", function (e) {
			var btn = e.target.closest(".skt-cf__btn");
			if (!btn || !root.contains(btn)) return;
			e.preventDefault();

			var group = btn.closest(".skt-cf__group");
			if (!group) return;
			var gid = group.getAttribute("data-group");
			var multiple = group.getAttribute("data-multiple") === "1";
			if (!selected[gid]) selected[gid] = [];

			if (btn.getAttribute("data-all") === "1") {
				selected[gid] = []; // clear this group -> show all for it
			} else {
				var f = btn.getAttribute("data-filter");
				var idx = selected[gid].indexOf(f);
				if (multiple) {
					if (idx === -1) selected[gid].push(f);
					else selected[gid].splice(idx, 1);
				} else {
					selected[gid] = idx === -1 ? [f] : [];
				}
			}
			setActiveClasses();
			apply(true);
		});

		setActiveClasses();
		apply(false);
	}

	function init() {
		var roots = document.querySelectorAll(".skt-cf[data-match]");
		Array.prototype.forEach.call(roots, initOne);
	}

	if (document.readyState === "loading") {
		document.addEventListener("DOMContentLoaded", init);
	} else {
		init();
	}
})();
