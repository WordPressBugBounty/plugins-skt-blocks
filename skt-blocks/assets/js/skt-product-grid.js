/**
 * SKT Blocks — Woo Product Grid: Load More + numbered pagination (AJAX).
 * Config + nonce come from the markup (data-config) and wp_localize_script (sktPG).
 */
(function () {
	"use strict";

	if (typeof window.sktPG === "undefined") return;

	function post(config, page, done) {
		var body = new URLSearchParams();
		body.append("action", "skt_pg_load");
		body.append("nonce", window.sktPG.nonce);
		body.append("config", config);
		body.append("page", page);
		fetch(window.sktPG.ajaxurl, {
			method: "POST",
			credentials: "same-origin",
			headers: { "Content-Type": "application/x-www-form-urlencoded" },
			body: body.toString(),
		})
			.then(function (r) {
				return r.json();
			})
			.then(function (res) {
				done(res && res.success ? res.data.html : "");
			})
			.catch(function () {
				done("");
			});
	}

	function itemsBox(grid) {
		return grid.querySelector(".skt-pg__items");
	}

	// ---- Load More ----
	function initLoadMore(btn) {
		var grid = btn.closest(".skt-pg");
		var config = btn.getAttribute("data-config");
		var max = parseInt(btn.getAttribute("data-max"), 10) || 1;
		btn.addEventListener("click", function () {
			var page = (parseInt(btn.getAttribute("data-page"), 10) || 1) + 1;
			btn.classList.add("is-loading");
			btn.disabled = true;
			post(config, page, function (html) {
				var box = itemsBox(grid);
				if (html && box) box.insertAdjacentHTML("beforeend", html);
				btn.setAttribute("data-page", page);
				btn.classList.remove("is-loading");
				btn.disabled = false;
				if (page >= max) btn.style.display = "none";
				if (window.jQuery) {
					window.jQuery(document.body).trigger("wc_fragment_refresh");
				}
			});
		});
	}

	// ---- Numbered pagination ----
	function initPages(box) {
		var grid = box.closest(".skt-pg");
		var config = box.getAttribute("data-config");
		box.addEventListener("click", function (e) {
			var b = e.target.closest(".skt-pg__page");
			if (!b || b.classList.contains("is-active")) return;
			var page = parseInt(b.getAttribute("data-page"), 10) || 1;
			var items = itemsBox(grid);
			if (items) items.style.opacity = "0.4";
			post(config, page, function (html) {
				if (items) {
					items.innerHTML = html;
					items.style.opacity = "";
				}
				box.querySelectorAll(".skt-pg__page").forEach(function (x) {
					x.classList.remove("is-active");
				});
				b.classList.add("is-active");
				if (grid) grid.scrollIntoView({ behavior: "smooth", block: "start" });
			});
		});
	}

	function init() {
		document.querySelectorAll(".skt-pg__loadmore").forEach(initLoadMore);
		document.querySelectorAll(".skt-pg__pages").forEach(initPages);
	}

	if (document.readyState === "loading") {
		document.addEventListener("DOMContentLoaded", init);
	} else {
		init();
	}
})();
