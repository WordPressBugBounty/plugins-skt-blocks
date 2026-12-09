/**
 * Shared helpers for the Content Filter block (parent).
 * Step 1: structure + filtering.  Step 2: button styling + grid columns.
 */

const num = (v) =>
	v !== undefined && v !== null && v !== "" && !isNaN(v) ? parseFloat(v) : null;

export function getCFClassNames(attributes) {
	const classes = ["skt-cf"];
	if (attributes.uniqueId) classes.push(`skt-cf-${attributes.uniqueId}`);
	const anim = attributes.animation || "fade";
	if (anim && anim !== "none") classes.push(`skt-cf--anim-${anim}`);
	if (attributes.hideOnDesktop) classes.push("skt-cf-hide-desktop");
	if (attributes.hideOnTablet) classes.push("skt-cf-hide-tablet");
	if (attributes.hideOnMobile) classes.push("skt-cf-hide-mobile");
	return classes.join(" ");
}

/** Device visibility CSS — front end only (editor keeps the block visible). */
function visibilityCSS(attributes, sel) {
	let css = "";
	if (attributes.hideOnDesktop)
		css += `@media (min-width:1025px){${sel}.skt-cf-hide-desktop{display:none!important;}}`;
	if (attributes.hideOnTablet)
		css += `@media (min-width:768px) and (max-width:1024px){${sel}.skt-cf-hide-tablet{display:none!important;}}`;
	if (attributes.hideOnMobile)
		css += `@media (max-width:767px){${sel}.skt-cf-hide-mobile{display:none!important;}}`;
	return css;
}

/** Data attributes the front-end script reads. */
export function getCFDataAttrs(attributes) {
	return {
		"data-match": attributes.matchType === "all" ? "all" : "any",
		"data-initial": attributes.initialState === "none" ? "none" : "all",
	};
}

/** A short random id for new groups / options. */
export function cfId(prefix) {
	return (
		prefix + Math.random().toString(36).slice(2, 7) + Date.now().toString(36).slice(-3)
	);
}

const alignMap = { left: "flex-start", center: "center", right: "flex-end" };

/** One device's button box rules (border width/radius, padding, font size) +
 *  the gap between buttons. `device` is undefined for frontend media queries. */
function btnDeviceCSS(sel, bw, br, px, py, fs, gap) {
	const btn = `${sel} .skt-cf__btn`;
	const btns = `${sel} .skt-cf__btns`;
	let b = "";
	if (bw != null) b += `border-width:${bw}px;border-style:solid;`;
	if (br != null) b += `border-radius:${br}px;`;
	if (px != null || py != null) b += `padding:${py != null ? py : 6}px ${px != null ? px : 14}px;`;
	if (fs != null) b += `font-size:${fs}px;`;
	let css = b ? `${btn}{${b}}` : "";
	if (gap != null) css += `${btns}{gap:${gap}px;}`;
	return css;
}

/**
 * Button + bar styling (same on editor and front end).
 * Colors/alignment are common; border width, radius, padding, gap and font
 * size are per-device. `device` set = editor flat; undefined = media queries.
 */
function styleCSS(a, sel, device) {
	let css = "";
	const btn = `${sel} .skt-cf__btn`;
	const group = `${sel} .skt-cf__group`;

	// Common (non-responsive): alignment, colors, border color, active, anim.
	const align = alignMap[a.filterAlign] || "flex-start";
	css += `${group}{justify-content:${align};}`;
	const sp = num(a.animationSpeed);
	if (sp !== null) css += `${sel}{--skt-cf-anim-speed:${sp}ms;}`;

	let b = "";
	if (a.btnColor) b += `color:${a.btnColor};`;
	if (a.btnBg) b += `background-color:${a.btnBg};`;
	if (a.btnBorderColor) b += `border-color:${a.btnBorderColor};`;
	if (b) css += `${btn}{${b}}`;

	let ab = "";
	if (a.btnActiveColor) ab += `color:${a.btnActiveColor};`;
	if (a.btnActiveBg) ab += `background-color:${a.btnActiveBg};border-color:${a.btnActiveBg};`;
	if (ab) css += `${btn}.is-active{${ab}}`;

	// Per-device values (tablet/mobile inherit desktop when unset).
	const bwD = num(a.btnBorderWidth), bwT = num(a.btnBorderWidthTablet), bwM = num(a.btnBorderWidthMobile);
	const brD = num(a.btnRadius), brT = num(a.btnRadiusTablet), brM = num(a.btnRadiusMobile);
	const pxD = num(a.btnPaddingX), pxT = num(a.btnPaddingXTablet), pxM = num(a.btnPaddingXMobile);
	const pyD = num(a.btnPaddingY), pyT = num(a.btnPaddingYTablet), pyM = num(a.btnPaddingYMobile);
	const fsD = num(a.btnFontSize), fsT = num(a.btnFontSizeTablet), fsM = num(a.btnFontSizeMobile);
	const gpD = num(a.btnGap) ?? 8, gpT = num(a.btnGapTablet), gpM = num(a.btnGapMobile);

	if (device === "tablet") {
		css += btnDeviceCSS(sel, bwT ?? bwD, brT ?? brD, pxT ?? pxD, pyT ?? pyD, fsT ?? fsD, gpT ?? gpD);
	} else if (device === "mobile") {
		css += btnDeviceCSS(sel, bwM ?? bwT ?? bwD, brM ?? brT ?? brD, pxM ?? pxT ?? pxD, pyM ?? pyT ?? pyD, fsM ?? fsT ?? fsD, gpM ?? gpT ?? gpD);
	} else if (device === "desktop") {
		css += btnDeviceCSS(sel, bwD, brD, pxD, pyD, fsD, gpD);
	} else {
		css += btnDeviceCSS(sel, bwD, brD, pxD, pyD, fsD, gpD);
		if (bwT !== null || brT !== null || pxT !== null || pyT !== null || fsT !== null || gpT !== null)
			css += `@media (max-width:1024px){${btnDeviceCSS(sel, bwT ?? bwD, brT ?? brD, pxT ?? pxD, pyT ?? pyD, fsT ?? fsD, gpT ?? gpD)}}`;
		if (bwM !== null || brM !== null || pxM !== null || pyM !== null || fsM !== null || gpM !== null)
			css += `@media (max-width:767px){${btnDeviceCSS(sel, bwM ?? bwT ?? bwD, brM ?? brT ?? brD, pxM ?? pxT ?? pxD, pyM ?? pyT ?? pyD, fsM ?? fsT ?? fsD, gpM ?? gpT ?? gpD)}}`;
	}

	return css;
}

/** Grid columns. forDevice (editor) renders flat; otherwise media queries. */
function gridCSS(a, sel, device) {
	const items = `${sel} .skt-cf__items`;
	const gap = num(a.itemGap) ?? 16;
	const dCols = num(a.columns) ?? 3;
	const tCols = num(a.columnsTablet);
	const mCols = num(a.columnsMobile);

	if (device) {
		let cols = dCols;
		if (device === "tablet") cols = tCols ?? dCols;
		if (device === "mobile") cols = mCols ?? tCols ?? dCols;
		return `${items}{display:grid;grid-template-columns:repeat(${cols},1fr);gap:${gap}px;}`;
	}

	let css = `${items}{display:grid;grid-template-columns:repeat(${dCols},1fr);gap:${gap}px;}`;
	if (tCols !== null)
		css += `@media (max-width:1024px){${items}{grid-template-columns:repeat(${tCols},1fr);}}`;
	if (mCols !== null)
		css += `@media (max-width:767px){${items}{grid-template-columns:repeat(${mCols},1fr);}}`;
	return css;
}

/** Front-end / saved CSS. */
export function getCFCSS(attributes) {
	if (!attributes.uniqueId) return "";
	const sel = `.skt-cf-${attributes.uniqueId}`;
	return styleCSS(attributes, sel) + gridCSS(attributes, sel) + visibilityCSS(attributes, sel);
}
// (styleCSS without device = front-end media queries.)

/** Editor CSS — columns rendered flat for the current preview device. */
export function getCFEditorCSS(attributes, device) {
	if (!attributes.uniqueId) return "";
	const sel = `.skt-cf-${attributes.uniqueId}`;
	let css = styleCSS(attributes, sel, device || "desktop") + gridCSS(attributes, sel, device || "desktop");
	// In the editor the items container is the inner-blocks layout; its direct
	// children are block wrappers + the appender. Reset their default margins so
	// they sit as clean grid cells (matching the front end).
	css += `${sel} .skt-cf__items > .block-editor-block-list__block{margin:0;max-width:none;}`;
	css += `${sel} .skt-cf__items > .block-list-appender{margin:0;}`;
	return css;
}
