/**
 * SKT Blocks — Woo Product Carousel slider.
 * Self-contained vanilla JS, no dependencies, no external calls.
 * Reads its config from data-* attributes on the .skt-pc wrapper.
 */
(function () {
	"use strict";

	function num(v, d) {
		v = parseInt(v, 10);
		return isNaN(v) ? d : v;
	}
	function isBool(v) {
		return v === "1" || v === "true";
	}

	function Slider(root) {
		var viewport = root.querySelector(".skt-pc__viewport");
		var track = root.querySelector(".skt-pc__track");
		if (!viewport || !track) {
			return;
		}
		var slides = Array.prototype.slice.call(track.querySelectorAll(".skt-pc__slide"));
		if (!slides.length) {
			return;
		}

		var cfg = {
			show: num(root.getAttribute("data-slides"), 4),
			showT: num(root.getAttribute("data-slides-tablet"), 2),
			showM: num(root.getAttribute("data-slides-mobile"), 1),
			scroll: Math.max(1, num(root.getAttribute("data-scroll"), 1)),
			gap: num(root.getAttribute("data-gap"), 20),
			gapT: root.getAttribute("data-gap-tablet"),
			gapM: root.getAttribute("data-gap-mobile"),
			autoplay: isBool(root.getAttribute("data-autoplay")),
			speed: num(root.getAttribute("data-speed"), 3000),
			loop: isBool(root.getAttribute("data-loop")),
			pause: isBool(root.getAttribute("data-pause")),
			drag: isBool(root.getAttribute("data-drag")),
		};

		var index = 0;
		var slideW = 0;
		var perView = cfg.show;
		var gap = cfg.gap;
		var timer = null;

		var prevBtn = root.querySelector(".skt-pc__arrow--prev");
		var nextBtn = root.querySelector(".skt-pc__arrow--next");
		var dotsWrap = root.querySelector(".skt-pc__dots");

		function resolveDevice() {
			var w = window.innerWidth;
			if (w <= 767) {
				perView = cfg.showM;
				gap = cfg.gapM !== null && cfg.gapM !== "" ? num(cfg.gapM, cfg.gap) : cfg.gap;
			} else if (w <= 1024) {
				perView = cfg.showT;
				gap = cfg.gapT !== null && cfg.gapT !== "" ? num(cfg.gapT, cfg.gap) : cfg.gap;
			} else {
				perView = cfg.show;
				gap = cfg.gap;
			}
			perView = Math.max(1, Math.min(perView, slides.length));
		}
		function maxIndex() {
			return Math.max(0, slides.length - perView);
		}

		function layout() {
			resolveDevice();
			var vw = viewport.clientWidth;
			slideW = (vw - gap * (perView - 1)) / perView;
			if (slideW < 1) {
				slideW = vw;
			}
			track.style.gap = gap + "px";
			slides.forEach(function (s) {
				s.style.flex = "0 0 " + slideW + "px";
				s.style.maxWidth = slideW + "px";
			});
			if (index > maxIndex()) {
				index = maxIndex();
			}
			position(false);
			buildDots();
		}

		function position(animate) {
			track.style.transition = animate === false ? "none" : "transform .4s ease";
			track.style.transform = "translateX(" + -(index * (slideW + gap)) + "px)";
			updateDots();
			if (prevBtn) {
				prevBtn.disabled = !cfg.loop && index <= 0;
			}
			if (nextBtn) {
				nextBtn.disabled = !cfg.loop && index >= maxIndex();
			}
		}

		function go(i) {
			var mx = maxIndex();
			if (cfg.loop) {
				if (i > mx) {
					i = 0;
				} else if (i < 0) {
					i = mx;
				}
			} else {
				i = Math.max(0, Math.min(i, mx));
			}
			index = i;
			position(true);
		}
		function next() {
			go(index + cfg.scroll);
		}
		function prev() {
			go(index - cfg.scroll);
		}

		function buildDots() {
			if (!dotsWrap) {
				return;
			}
			dotsWrap.innerHTML = "";
			var pages = Math.floor(maxIndex() / cfg.scroll) + 1;
			for (var p = 0; p < pages; p++) {
				(function (p) {
					var b = document.createElement("button");
					b.type = "button";
					b.className = "skt-pc__dot";
					b.setAttribute("aria-label", "Go to slide " + (p + 1));
					b.addEventListener("click", function () {
						go(p * cfg.scroll);
					});
					dotsWrap.appendChild(b);
				})(p);
			}
			updateDots();
		}
		function updateDots() {
			if (!dotsWrap) {
				return;
			}
			var dots = dotsWrap.querySelectorAll(".skt-pc__dot");
			var active = Math.round(index / cfg.scroll);
			for (var i = 0; i < dots.length; i++) {
				dots[i].classList.toggle("is-active", i === active);
			}
		}

		function startAuto() {
			if (cfg.autoplay && !timer) {
				timer = setInterval(next, Math.max(1000, cfg.speed));
			}
		}
		function stopAuto() {
			if (timer) {
				clearInterval(timer);
				timer = null;
			}
		}

		if (prevBtn) {
			prevBtn.addEventListener("click", prev);
		}
		if (nextBtn) {
			nextBtn.addEventListener("click", next);
		}
		if (cfg.pause) {
			root.addEventListener("mouseenter", stopAuto);
			root.addEventListener("mouseleave", startAuto);
		}

		if (cfg.drag) {
			var startX = 0;
			var startT = 0;
			var dragging = false;
			var moved = false;
			function down(e) {
				dragging = true;
				moved = false;
				startX = e.touches ? e.touches[0].clientX : e.clientX;
				startT = -(index * (slideW + gap));
				track.style.transition = "none";
				stopAuto();
			}
			function move(e) {
				if (!dragging) {
					return;
				}
				var x = e.touches ? e.touches[0].clientX : e.clientX;
				if (Math.abs(x - startX) > 4) {
					moved = true;
				}
				track.style.transform = "translateX(" + (startT + (x - startX)) + "px)";
			}
			function up(e) {
				if (!dragging) {
					return;
				}
				dragging = false;
				var x = e.changedTouches ? e.changedTouches[0].clientX : e.clientX;
				var dx = x - startX;
				go(index + Math.round(-dx / (slideW + gap)));
				startAuto();
			}
			track.addEventListener("mousedown", down);
			window.addEventListener("mousemove", move);
			window.addEventListener("mouseup", up);
			track.addEventListener("touchstart", down, { passive: true });
			track.addEventListener("touchmove", move, { passive: true });
			track.addEventListener("touchend", up);
			// Prevent an accidental drag from following the product link.
			track.addEventListener("click", function (e) {
				if (moved) {
					e.preventDefault();
				}
			}, true);
		}

		root.classList.add("skt-pc--ready");
		layout();
		startAuto();

		var rt;
		window.addEventListener("resize", function () {
			clearTimeout(rt);
			rt = setTimeout(layout, 150);
		});
	}

	function run() {
		var roots = document.querySelectorAll(".skt-pc");
		for (var i = 0; i < roots.length; i++) {
			if (roots[i].getAttribute("data-skt-pc") !== "1") {
				roots[i].setAttribute("data-skt-pc", "1");
				Slider(roots[i]);
			}
		}
	}

	if (document.readyState !== "loading") {
		run();
	} else {
		document.addEventListener("DOMContentLoaded", run);
	}
})();
