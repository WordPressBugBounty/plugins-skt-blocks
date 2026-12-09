/**
 * Shared helpers for the Progress Bar block.
 * Line / circle / semicircle geometry, colors, count-up data, responsive size.
 *
 * Geometry (viewBox / r / dash) is baked at the DESKTOP size+thickness. Tablet /
 * mobile sizing is done in CSS: the circle SVG scales with its width and the
 * stroke-width (user units) scales too, so the ring stays correct. The dash
 * length is a ratio, so changing stroke-width never breaks the fill percentage.
 */

const num = (v) =>
	v !== undefined && v !== null && v !== "" && !isNaN(v) ? parseFloat(v) : null;

export const clampPct = (v) => Math.max(0, Math.min(100, num(v) ?? 0));

/** Fill percentage = current value / max (clamped 0-100). */
export const pctOf = (a) => {
	const v = num(a.value) ?? 0;
	const max = num(a.maxValue) ?? 100;
	return Math.max(0, Math.min(100, max > 0 ? (v / max) * 100 : 0));
};

/** The number shown (prefix + current value + suffix). */
export const numberText = (a) =>
	`${a.numberPrefix || ""}${num(a.value) ?? 0}${a.numberSuffix != null ? a.numberSuffix : "%"}`;

export function getPBClassNames(a) {
	const classes = ["skt-pb", `skt-pb--${a.barType || "line"}`];
	if (a.uniqueId) classes.push(`skt-pb-${a.uniqueId}`);
	if (a.hideOnDesktop) classes.push("skt-pb-hide-desktop");
	if (a.hideOnTablet) classes.push("skt-pb-hide-tablet");
	if (a.hideOnMobile) classes.push("skt-pb-hide-mobile");
	return classes.join(" ");
}

/** Device visibility CSS — front end only (editor keeps the block visible). */
function visibilityCSS(a, sel) {
	let css = "";
	if (a.hideOnDesktop)
		css += `@media (min-width:1025px){${sel}.skt-pb-hide-desktop{display:none!important;}}`;
	if (a.hideOnTablet)
		css += `@media (min-width:768px) and (max-width:1024px){${sel}.skt-pb-hide-tablet{display:none!important;}}`;
	if (a.hideOnMobile)
		css += `@media (max-width:767px){${sel}.skt-pb-hide-mobile{display:none!important;}}`;
	return css;
}

export function getPBDataAttrs(a) {
	return {
		"data-type": a.barType || "line",
		"data-value": String(pctOf(a)),
		"data-num": String(num(a.value) ?? 0),
		"data-prefix": a.numberPrefix || "",
		"data-suffix": a.numberSuffix != null ? a.numberSuffix : "%",
		"data-countup": a.countUp === false ? "0" : "1",
		"data-duration": String(num(a.duration) ?? 1500),
		"data-trigger": a.animTrigger || "scroll",
		"data-easing": a.easing || "ease-out",
	};
}

/** Map an easing keyword to a CSS timing function. */
export const easingCSS = (e) => {
	switch (e) {
		case "linear": return "linear";
		case "ease-in": return "ease-in";
		case "ease-out": return "ease-out";
		case "ease-in-out": return "ease-in-out";
		case "ease": return "ease";
		default: return "ease-out";
	}
};

/** Circle geometry (desktop units). */
export function circleGeo(a) {
	const size = num(a.size) ?? 160;
	const th = num(a.thickness) ?? 16;
	const r = (size - th) / 2;
	const c = 2 * Math.PI * r;
	const pct = pctOf(a);
	return { size, th, r, cx: size / 2, cy: size / 2, circ: c, offset: c * (1 - pct / 100) };
}

/** Semicircle (gauge) geometry — 180° arc over the top (desktop units). */
export function semiGeo(a) {
	const size = num(a.size) ?? 160;
	const th = num(a.thickness) ?? 16;
	const r = (size - th) / 2;
	const cx = size / 2;
	const cy = size / 2;
	const arc = Math.PI * r;
	const pct = pctOf(a);
	return {
		size, th, r, cx, cy, arc,
		offset: arc * (1 - pct / 100),
		viewW: size,
		viewH: size / 2 + th,
		path: `M ${th / 2} ${cy} A ${r} ${r} 0 0 1 ${size - th / 2} ${cy}`,
	};
}

/** Per-device sizing rules (line height + radius, circle width + stroke width). */
function sizingRules(sel, size, th, radius) {
	const rad = radius != null ? radius : th; // null => pill
	let c = "";
	c += `${sel} .skt-pb__track{height:${th}px;border-radius:${rad}px;}`;
	c += `${sel} .skt-pb__fill{border-radius:${rad}px;}`;
	c += `${sel} .skt-pb__circle-wrap{width:${size}px;}`;
	c += `${sel} .skt-pb__svg-track,${sel} .skt-pb__svg-fill{stroke-width:${th}px;}`;
	return c;
}

/** Per-device layout rules (max-width + horizontal alignment of the block). */
/** One device's label / number font sizes. */
function typoRules(sel, lSize, nSize) {
	let c = "";
	if (lSize != null) c += `${sel} .skt-pb__label{font-size:${lSize}px;}`;
	if (nSize != null) c += `${sel} .skt-pb__num{font-size:${nSize}px;}`;
	return c;
}

function layoutRules(sel, mw, al, type) {
	let c = "";
	c += mw != null ? `${sel}{max-width:${mw}px;}` : `${sel}{max-width:none;}`;
	if (al === "center") c += `${sel}{margin-left:auto;margin-right:auto;}`;
	else if (al === "right") c += `${sel}{margin-left:auto;margin-right:0;}`;
	else c += `${sel}{margin-left:0;margin-right:0;}`;
	if (type !== "line") {
		const just = al === "center" ? "center" : al === "right" ? "flex-end" : "flex-start";
		c += `${sel}{display:flex;flex-direction:column;align-items:${just};}`;
	}
	return c;
}

/** Scoped CSS. `device` set (editor) → flat for that device; else media queries. */
function buildCSS(a, sel, device) {
	let css = "";
	const bar = a.barColor || "#2563eb";
	const bar2 = a.barColor2 || bar;
	const track = a.trackColor || "#e5e7eb";
	const dur = num(a.duration) ?? 1500;
	const ang = num(a.gradientAngle) ?? 90;
	const useGrad = !!a.useGradient;
	const type = a.barType || "line";

	// Fill paint for the LINE track: gradient and/or diagonal stripes overlay.
	const baseLayer = useGrad ? `linear-gradient(${ang}deg,${bar},${bar2})` : bar;
	let lineFill;
	if (a.stripes) {
		const stripeLayer =
			"repeating-linear-gradient(45deg,rgba(255,255,255,.25) 0,rgba(255,255,255,.25) 10px,transparent 10px,transparent 20px)";
		const baseImg = useGrad ? `linear-gradient(${ang}deg,${bar},${bar2})` : `linear-gradient(${bar},${bar})`;
		lineFill = `background-image:${stripeLayer},${baseImg};background-size:28px 28px,auto;`;
	} else {
		lineFill = `background:${baseLayer};`;
	}

	// Non-responsive: colors, transitions, svg sizing.
	css += `${sel}{--skt-pb-dur:${dur}ms;--skt-pb-ease:${easingCSS(a.easing)};}`;
	css += `${sel} .skt-pb__track{background:${track};}`;
	css += `${sel} .skt-pb__fill{${lineFill}height:100%;}`;
	css += `${sel} .skt-pb__svg-track{stroke:${track};}`;
	// SVG fill: solid stroke, or the gradient def rendered in markup.
	const svgPaint = useGrad && (type === "circle" || type === "semicircle")
		? `url(#skt-pb-grad-${a.uniqueId})`
		: bar;
	css += `${sel} .skt-pb__svg-fill{stroke:${svgPaint};}`;
	css += `${sel} .skt-pb__svg{display:block;width:100%;height:auto;}`;
	// Animated stripes (line only).
	if (a.stripes && a.stripesAnimated) {
		css += `${sel} .skt-pb__fill{animation:skt-pb-stripes 1s linear infinite;}`;
		css += `@keyframes skt-pb-stripes{0%{background-position:0 0;}100%{background-position:28px 0;}}`;
	}
	if (a.labelColor) css += `${sel} .skt-pb__label{color:${a.labelColor};}`;
	if (a.numberColor) css += `${sel} .skt-pb__num{color:${a.numberColor};}`;

	// Typography — weights common (non-responsive); font sizes are per-device.
	if (a.labelWeight) css += `${sel} .skt-pb__label{font-weight:${a.labelWeight};}`;
	if (a.numberWeight) css += `${sel} .skt-pb__num{font-weight:${a.numberWeight};}`;

	// Number position (line only). inside = right edge of the fill; below = own row.
	const numPos = a.numberPosition || "above";
	if (type === "line" && numPos === "inside") {
		css += `${sel} .skt-pb__fill{display:flex;align-items:center;justify-content:flex-end;}`;
		css += `${sel} .skt-pb__fill .skt-pb__num{padding:0 8px;white-space:nowrap;color:${a.numberColor || "#fff"};}`;
	}
	if (type === "line" && numPos === "below") {
		css += `${sel} .skt-pb__below{margin-top:4px;text-align:right;}`;
	}

	// Per-device SIZE section: thickness/size, border radius, max-width and
	// alignment. Tablet/mobile fall back to the desktop value when unset.
	const thD = num(a.thickness) ?? 16;
	const sizeD = num(a.size) ?? 160;
	const thT = num(a.thicknessTablet);
	const sizeT = num(a.sizeTablet);
	const thM = num(a.thicknessMobile);
	const sizeM = num(a.sizeMobile);
	const radD = num(a.barRadius);
	const radT = num(a.barRadiusTablet);
	const radM = num(a.barRadiusMobile);
	const mwD = num(a.maxWidth);
	const mwT = num(a.maxWidthTablet);
	const mwM = num(a.maxWidthMobile);
	const alD = a.contentAlign || "left";
	const alT = a.contentAlignTablet || null;
	const alM = a.contentAlignMobile || null;
	// Per-device typography (label / number font size).
	const lsD = num(a.labelSize), lsT = num(a.labelSizeTablet), lsM = num(a.labelSizeMobile);
	const nsD = num(a.numberSize), nsT = num(a.numberSizeTablet), nsM = num(a.numberSizeMobile);

	// One device's full size+layout+typography CSS. radius null => pill.
	const deviceRules = (th, size, rad, mw, al, ls, ns) =>
		sizingRules(sel, size, th, rad) + layoutRules(sel, mw, al, type) + typoRules(sel, ls, ns);

	if (device === "tablet") {
		css += deviceRules(thT ?? thD, sizeT ?? sizeD, radT ?? radD, mwT ?? mwD, alT || alD, lsT ?? lsD, nsT ?? nsD);
	} else if (device === "mobile") {
		css += deviceRules(thM ?? thT ?? thD, sizeM ?? sizeT ?? sizeD, radM ?? radT ?? radD, mwM ?? mwT ?? mwD, alM || alT || alD, lsM ?? lsT ?? lsD, nsM ?? nsT ?? nsD);
	} else if (device === "desktop") {
		css += deviceRules(thD, sizeD, radD, mwD, alD, lsD, nsD);
	} else {
		// Front end: desktop base + tablet / mobile media queries.
		css += deviceRules(thD, sizeD, radD, mwD, alD, lsD, nsD);
		if (thT !== null || sizeT !== null || radT !== null || mwT !== null || alT || lsT !== null || nsT !== null)
			css += `@media (max-width:1024px){${deviceRules(thT ?? thD, sizeT ?? sizeD, radT ?? radD, mwT ?? mwD, alT || alD, lsT ?? lsD, nsT ?? nsD)}}`;
		if (thM !== null || sizeM !== null || radM !== null || mwM !== null || alM || lsM !== null || nsM !== null)
			css += `@media (max-width:767px){${deviceRules(thM ?? thT ?? thD, sizeM ?? sizeT ?? sizeD, radM ?? radT ?? radD, mwM ?? mwT ?? mwD, alM || alT || alD, lsM ?? lsT ?? lsD, nsM ?? nsT ?? nsD)}}`;
	}

	return css;
}

export function getPBCSS(a) {
	if (!a.uniqueId) return "";
	const sel = `.skt-pb-${a.uniqueId}`;
	return buildCSS(a, sel) + visibilityCSS(a, sel);
}
export function getPBEditorCSS(a, device) {
	if (!a.uniqueId) return "";
	return buildCSS(a, `.skt-pb-${a.uniqueId}`, device || "desktop");
}

export { num };
