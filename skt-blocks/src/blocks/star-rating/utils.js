/** Star Rating — shared helpers for edit.js, save.js and markup.js. */

export const num = (v) => {
	const n = typeof v === "string" ? parseFloat(v) : v;
	return Number.isFinite(n) ? n : null;
};

/** Number of stars in the scale (1–10). */
export const starCount = (a) => {
	const n = Math.round(num(a.scale) ?? 5);
	return Math.max(1, Math.min(10, n));
};

/** Fill percentage of the whole row = rating / scale, clamped 0–100. */
export const fillPct = (a) => {
	const scale = starCount(a);
	const r = num(a.rating) ?? 0;
	const clamped = Math.max(0, Math.min(scale, r));
	return (clamped / scale) * 100;
};

export function getSRClassNames(a) {
	const classes = ["skt-sr"];
	if (a.uniqueId) classes.push(`skt-sr-${a.uniqueId}`);
	if (a.hideOnDesktop) classes.push("skt-sr-hide-desktop");
	if (a.hideOnTablet) classes.push("skt-sr-hide-tablet");
	if (a.hideOnMobile) classes.push("skt-sr-hide-mobile");
	return classes.join(" ");
}

/** Device visibility CSS — front end only (editor keeps the block visible). */
function visibilityCSS(a, sel) {
	let css = "";
	if (a.hideOnDesktop)
		css += `@media (min-width:1025px){${sel}.skt-sr-hide-desktop{display:none!important;}}`;
	if (a.hideOnTablet)
		css += `@media (min-width:768px) and (max-width:1024px){${sel}.skt-sr-hide-tablet{display:none!important;}}`;
	if (a.hideOnMobile)
		css += `@media (max-width:767px){${sel}.skt-sr-hide-mobile{display:none!important;}}`;
	return css;
}

const easingCSS = (e) =>
	["linear", "ease", "ease-in", "ease-out", "ease-in-out"].includes(e) ? e : "ease-out";

/** Data attributes for the frontend fill-on-scroll animation (save output). */
export function getSRDataAttrs(a) {
	if (!a.animate) return {};
	return {
		"data-animate": "1",
		"data-value": String(fillPct(a)),
		"data-trigger": a.animTrigger || "scroll",
		"data-duration": String(num(a.animDuration) ?? 1000),
	};
}

/** One device's size + alignment rules. gap is applied as padding on each
 *  star box (content-box) so the overlay fill maps EXACTLY to the rating,
 *  with no gap throwing off the half-star math. */
function deviceRules(sel, size, gap, al, tSize) {
	const pad = (num(gap) ?? 6) / 2;
	let c = "";
	c += `${sel} .skt-sr__icon{width:${size}px;height:${size}px;padding:0 ${pad}px;}`;
	const just = al === "center" ? "center" : al === "right" ? "flex-end" : "flex-start";
	c += `${sel}{display:flex;justify-content:${just};}`;
	if (tSize != null) {
		const tSel = `${sel} .skt-sr__text,${sel} .skt-sr__num,${sel} .skt-sr__count`;
		c += `${tSel}{font-size:${tSize}px;}`;
	}
	return c;
}

/** One device's box dimensions (padding, border-width, radius) on the row. */
function boxRules(sel, pad, bw, brad) {
	let c = "";
	if (pad != null) c += `${sel} .skt-sr__row{padding:${pad}px;}`;
	if (brad != null) c += `${sel} .skt-sr__row{border-radius:${brad}px;}`;
	if (bw != null) c += `${sel} .skt-sr__row{border-width:${bw}px;}`;
	return c;
}

/** One device's block margin (top / bottom) on the root. */
function marginRules(sel, mt, mb) {
	let c = "";
	if (mt != null) c += `${sel}{margin-top:${mt}px;}`;
	if (mb != null) c += `${sel}{margin-bottom:${mb}px;}`;
	return c;
}

function buildCSS(a, sel, device) {
	let css = "";
	const star = a.starColor || "#f59e0b";
	const empty = a.emptyColor || "#d1d5db";

	// Empty stars: solid fill, or outline-only style.
	if (a.emptyOutline) {
		css += `${sel} .skt-sr__layer--empty .skt-sr__icon{fill:none;stroke:${empty};stroke-width:1.5;}`;
	} else {
		css += `${sel} .skt-sr__layer--empty .skt-sr__icon{fill:${empty};}`;
	}
	// Filled stars: solid color, or a per-star gradient (def rendered in markup).
	const fillPaint = a.useGradient ? `url(#skt-sr-grad-${a.uniqueId})` : star;
	css += `${sel} .skt-sr__layer--fill .skt-sr__icon{fill:${fillPaint};}`;

	// Drop shadow on the stars group.
	if (a.shadowEnable) {
		const sx = num(a.shadowX) ?? 0;
		const sy = num(a.shadowY) ?? 2;
		const sb = num(a.shadowBlur) ?? 4;
		const sc = a.shadowColor || "rgba(0,0,0,0.3)";
		css += `${sel} .skt-sr__stars{filter:drop-shadow(${sx}px ${sy}px ${sb}px ${sc});}`;
	}

	// Fill-on-scroll animation: transition the fill width.
	if (a.animate) {
		const dur = num(a.animDuration) ?? 1000;
		css += `${sel} .skt-sr__fill{transition:width ${dur}ms ${easingCSS(a.animEasing)};}`;
	}

	// Row gap between text / stars / number / count.
	const tgap = num(a.textGap) ?? 8;
	css += `${sel} .skt-sr__row{gap:${tgap}px;}`;

	// Box / card: background + border style/color are common (non-responsive);
	// padding, border-width and radius are per-device (emitted below).
	if (a.boxBg) css += `${sel} .skt-sr__row{background:${a.boxBg};}`;
	const bwD = num(a.borderWidth);
	const bwT = num(a.borderWidthTablet);
	const bwM = num(a.borderWidthMobile);
	const anyBorder = (bwD ?? 0) > 0 || (bwT ?? 0) > 0 || (bwM ?? 0) > 0;
	if (anyBorder)
		css += `${sel} .skt-sr__row{border-style:${a.borderStyle || "solid"};border-color:${a.borderColor || "#e5e7eb"};}`;

	// Text typography — color & weight non-responsive; size is per-device.
	const tSel = `${sel} .skt-sr__text,${sel} .skt-sr__num,${sel} .skt-sr__count`;
	if (a.textColor) css += `${tSel}{color:${a.textColor};}`;
	if (a.textWeight) css += `${tSel}{font-weight:${a.textWeight};}`;

	// Per-device size + alignment + text size (tablet/mobile inherit desktop).
	const sizeD = num(a.starSize) ?? 28;
	const sizeT = num(a.starSizeTablet);
	const sizeM = num(a.starSizeMobile);
	const gap = num(a.starGap) ?? 6;
	const alD = a.contentAlign || "left";
	const alT = a.contentAlignTablet || null;
	const alM = a.contentAlignMobile || null;
	const tsD = num(a.textSize);
	const tsT = num(a.textSizeTablet);
	const tsM = num(a.textSizeMobile);
	// Per-device box dims (padding, border-width, radius).
	const padD = num(a.boxPadding);
	const padT = num(a.boxPaddingTablet);
	const padM = num(a.boxPaddingMobile);
	const brD = num(a.boxRadius);
	const brT = num(a.boxRadiusTablet);
	const brM = num(a.boxRadiusMobile);
	// Per-device block margin.
	const mtD = num(a.marginTop);
	const mtT = num(a.marginTopTablet);
	const mtM = num(a.marginTopMobile);
	const mbD = num(a.marginBottom);
	const mbT = num(a.marginBottomTablet);
	const mbM = num(a.marginBottomMobile);

	if (device === "tablet") {
		css += deviceRules(sel, sizeT ?? sizeD, gap, alT || alD, tsT ?? tsD);
		css += boxRules(sel, padT ?? padD, bwT ?? bwD, brT ?? brD);
		css += marginRules(sel, mtT ?? mtD, mbT ?? mbD);
	} else if (device === "mobile") {
		css += deviceRules(sel, sizeM ?? sizeT ?? sizeD, gap, alM || alT || alD, tsM ?? tsT ?? tsD);
		css += boxRules(sel, padM ?? padT ?? padD, bwM ?? bwT ?? bwD, brM ?? brT ?? brD);
		css += marginRules(sel, mtM ?? mtT ?? mtD, mbM ?? mbT ?? mbD);
	} else if (device === "desktop") {
		css += deviceRules(sel, sizeD, gap, alD, tsD);
		css += boxRules(sel, padD, bwD, brD);
		css += marginRules(sel, mtD, mbD);
	} else {
		css += deviceRules(sel, sizeD, gap, alD, tsD);
		css += boxRules(sel, padD, bwD, brD);
		css += marginRules(sel, mtD, mbD);
		if (sizeT !== null || alT || tsT !== null || padT !== null || bwT !== null || brT !== null || mtT !== null || mbT !== null)
			css += `@media (max-width:1024px){${deviceRules(sel, sizeT ?? sizeD, gap, alT || alD, tsT ?? tsD)}${boxRules(sel, padT ?? padD, bwT ?? bwD, brT ?? brD)}${marginRules(sel, mtT ?? mtD, mbT ?? mbD)}}`;
		if (sizeM !== null || alM || tsM !== null || padM !== null || bwM !== null || brM !== null || mtM !== null || mbM !== null)
			css += `@media (max-width:767px){${deviceRules(sel, sizeM ?? sizeT ?? sizeD, gap, alM || alT || alD, tsM ?? tsT ?? tsD)}${boxRules(sel, padM ?? padT ?? padD, bwM ?? bwT ?? bwD, brM ?? brT ?? brD)}${marginRules(sel, mtM ?? mtT ?? mtD, mbM ?? mbT ?? mbD)}}`;
	}

	return css;
}

export function getSRCSS(a) {
	if (!a.uniqueId) return "";
	const sel = `.skt-sr-${a.uniqueId}`;
	return buildCSS(a, sel) + visibilityCSS(a, sel);
}
export function getSREditorCSS(a, device) {
	if (!a.uniqueId) return "";
	return buildCSS(a, `.skt-sr-${a.uniqueId}`, device || "desktop");
}
