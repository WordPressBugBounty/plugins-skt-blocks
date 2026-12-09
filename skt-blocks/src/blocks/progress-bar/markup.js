/**
 * Shared Progress Bar markup, used by both edit.js and save.js so the editor
 * preview and the saved / front-end output are identical. Rendered at the final
 * value (works with no JS); the front-end script animates the count-up.
 */
import { Fragment } from "@wordpress/element";
import { circleGeo, semiGeo, numberText, pctOf } from "./utils";

export default function Bar({ attributes: a }) {
	const type = a.barType || "line";
	const pct = pctOf(a);
	const label =
		a.showLabel && a.label ? <span className="skt-pb__label">{a.label}</span> : null;
	const number = a.showNumber ? (
		<span className="skt-pb__num" data-to={a.value || 0}>
			{numberText(a)}
		</span>
	) : null;

	// Gradient def shared by circle/semicircle SVG fills.
	const gradId = `skt-pb-grad-${a.uniqueId || "x"}`;
	const gradDef =
		a.useGradient && (type === "circle" || type === "semicircle") ? (
			<defs>
				<linearGradient id={gradId} x1="0" y1="0" x2="1" y2="0">
					<stop offset="0%" stopColor={a.barColor || "#2563eb"} />
					<stop offset="100%" stopColor={a.barColor2 || a.barColor || "#2563eb"} />
				</linearGradient>
			</defs>
		) : null;

	if (type === "circle") {
		const g = circleGeo(a);
		return (
			<Fragment>
				<div className="skt-pb__circle-wrap">
					<svg
						className="skt-pb__svg"
						viewBox={`0 0 ${g.size} ${g.size}`}
					>
						{gradDef}
						<circle className="skt-pb__svg-track" cx={g.cx} cy={g.cy} r={g.r} fill="none" />
						<circle
							className="skt-pb__svg-fill"
							cx={g.cx}
							cy={g.cy}
							r={g.r}
							fill="none"
							strokeLinecap="round"
							strokeDasharray={g.circ}
							strokeDashoffset={g.offset}
							transform={`rotate(-90 ${g.cx} ${g.cy})`}
						/>
					</svg>
					{number}
				</div>
				{label}
			</Fragment>
		);
	}

	if (type === "semicircle") {
		const g = semiGeo(a);
		return (
			<Fragment>
				<div className="skt-pb__circle-wrap skt-pb__circle-wrap--semi">
					<svg
						className="skt-pb__svg"
						viewBox={`0 0 ${g.viewW} ${g.viewH}`}
					>
						{gradDef}
						<path className="skt-pb__svg-track" d={g.path} fill="none" />
						<path
							className="skt-pb__svg-fill"
							d={g.path}
							fill="none"
							strokeLinecap="round"
							strokeDasharray={g.arc}
							strokeDashoffset={g.offset}
						/>
					</svg>
					{number}
				</div>
				{label}
			</Fragment>
		);
	}

	// Line (default)
	const numPos = a.numberPosition || "above";
	const numAbove = number && numPos === "above" ? number : null;
	const numInside = number && numPos === "inside" ? number : null;
	const numBelow = number && numPos === "below" ? number : null;
	return (
		<Fragment>
			{(label || numAbove) && (
				<div className="skt-pb__head">
					{label}
					{numAbove}
				</div>
			)}
			<div className="skt-pb__track">
				<div className="skt-pb__fill" style={{ width: `${pct}%` }}>
					{numInside}
				</div>
			</div>
			{numBelow && <div className="skt-pb__below">{numBelow}</div>}
		</Fragment>
	);
}
