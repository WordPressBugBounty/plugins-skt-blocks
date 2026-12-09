/**
 * Shared helpers for the Lottie Animation block (edit.js + save.js) so the
 * editor preview and the saved / front-end markup match.
 */

const num = (v) =>
	v !== undefined && v !== null && v !== "" && !isNaN(v) ? parseFloat(v) : null;

export function getLottieClassNames(attributes) {
	const classes = ["skt-lottie"];
	if (attributes.uniqueId) classes.push(`skt-lottie-${attributes.uniqueId}`);
	if (attributes.hideOnDesktop) classes.push("skt-lottie-hide-desktop");
	if (attributes.hideOnTablet) classes.push("skt-lottie-hide-tablet");
	if (attributes.hideOnMobile) classes.push("skt-lottie-hide-mobile");
	return classes.join(" ");
}

/**
 * Data attributes the front-end script reads to initialise the player.
 * Used by save.js (front end). The editor initialises lottie directly.
 */
export function getLottieDataAttrs(attributes) {
	return {
		"data-src": attributes.lottieUrl || "",
		"data-trigger": attributes.trigger || "autoplay",
		"data-loop": attributes.loop ? "1" : "0",
		"data-loop-count": String(num(attributes.loopCount) ?? 0),
		"data-speed": String(num(attributes.speed) ?? 1),
		"data-direction": String(num(attributes.direction) ?? 1),
		"data-delay": String(num(attributes.delay) ?? 0),
		"data-renderer": attributes.renderer === "canvas" ? "canvas" : "svg",
	};
}

/** Scoped CSS for one Lottie instance (shared editor + front end). */
function buildCSS(attributes, sel) {
	const player = `${sel} .skt-lottie__player`;
	let css = "";

	// Wrapper: alignment + background + padding.
	let w = "box-sizing:border-box;";
	const align = attributes.align || "center";
	if (align === "center") w += "text-align:center;";
	else if (align === "right") w += "text-align:right;";
	else if (align === "left") w += "text-align:left;";
	if (attributes.backgroundColor)
		w += `background-color:${attributes.backgroundColor};`;
	const py = num(attributes.paddingY);
	if (py !== null && py > 0) w += `padding-top:${py}px;padding-bottom:${py}px;`;
	css += `${sel}{${w}}`;

	// Responsive vertical padding (Tablet / Mobile).
	const pyT = num(attributes.paddingYTablet);
	if (pyT !== null)
		css += `@media (max-width:1024px){${sel}{padding-top:${pyT}px;padding-bottom:${pyT}px;}}`;
	const pyM = num(attributes.paddingYMobile);
	if (pyM !== null)
		css += `@media (max-width:767px){${sel}{padding-top:${pyM}px;padding-bottom:${pyM}px;}}`;

	// Player box: width (desktop) + max-width, centred by inline-block.
	let p = "display:inline-block;vertical-align:top;line-height:0;width:100%;";
	const width = num(attributes.width);
	if (width !== null && width > 0) p += `width:${width}px;`;
	const maxW = num(attributes.maxWidth);
	if (maxW !== null && maxW > 0) p += `max-width:${maxW}px;`;
	css += `${player}{${p}}`;
	css += `${player} svg,${player} canvas{display:block;width:100%!important;height:auto!important;}`;

	// Responsive width.
	const wT = num(attributes.widthTablet);
	if (wT !== null && wT > 0)
		css += `@media (max-width:1024px){${player}{width:${wT}px;}}`;
	const wM = num(attributes.widthMobile);
	if (wM !== null && wM > 0)
		css += `@media (max-width:767px){${player}{width:${wM}px;}}`;

	return css;
}

/** Visibility CSS — front end only (editor keeps the block visible/editable). */
function visibilityCSS(attributes, sel) {
	let css = "";
	if (attributes.hideOnDesktop)
		css += `@media (min-width:1025px){${sel}.skt-lottie-hide-desktop{display:none!important;}}`;
	if (attributes.hideOnTablet)
		css += `@media (min-width:768px) and (max-width:1024px){${sel}.skt-lottie-hide-tablet{display:none!important;}}`;
	if (attributes.hideOnMobile)
		css += `@media (max-width:767px){${sel}.skt-lottie-hide-mobile{display:none!important;}}`;
	return css;
}

export function getLottieCSS(attributes) {
	if (!attributes.uniqueId) return "";
	const sel = `.skt-lottie-${attributes.uniqueId}`;
	return buildCSS(attributes, sel) + visibilityCSS(attributes, sel);
}

/**
 * Editor CSS. Rendered FLAT for the editor's current preview device so the
 * canvas shows that device's width/padding live (no media queries) — exactly
 * like the Grid / Tabs blocks. `device` is "desktop" | "tablet" | "mobile".
 */
export function getLottieEditorCSS(attributes, device) {
	if (!attributes.uniqueId) return "";
	const d = device || "desktop";
	const pick = (base) => {
		const dv = num(attributes[base]);
		if (d === "tablet") return num(attributes[base + "Tablet"]) ?? dv;
		if (d === "mobile")
			return (
				num(attributes[base + "Mobile"]) ??
				num(attributes[base + "Tablet"]) ??
				dv
			);
		return dv;
	};
	// Resolve each responsive value to the active device, and drop the
	// Tablet/Mobile keys so buildCSS emits no media queries (flat preview).
	const flat = {
		...attributes,
		width: pick("width"),
		widthTablet: undefined,
		widthMobile: undefined,
		paddingY: pick("paddingY"),
		paddingYTablet: undefined,
		paddingYMobile: undefined,
	};
	return buildCSS(flat, `.skt-lottie-${attributes.uniqueId}`);
}

export { num };
