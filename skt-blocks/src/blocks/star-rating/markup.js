import { starCount, fillPct, num, getSRDataAttrs } from "./utils";
import { SHAPES } from "./shapes";

const RatingIcon = ({ d, viewBox }) => (
	<svg
		className="skt-sr__icon"
		viewBox={viewBox || "0 0 24 24"}
		xmlns="http://www.w3.org/2000/svg"
		aria-hidden="true"
		focusable="false"
	>
		<path d={d} />
	</svg>
);

export default function Stars({ attributes: a }) {
	const count = starCount(a);
	const pct = fillPct(a);
	const rating = num(a.rating) ?? 0;
	const shape = a.iconShape || "star";
	const stars = Array.from({ length: count });

	// Resolve the icon path: a built-in shape, or a custom SVG path.
	const isCustom = shape === "custom" && a.customPath;
	const pathD = isCustom ? a.customPath : SHAPES[shape] || SHAPES.star;
	const viewBox = isCustom ? a.customViewBox || "0 0 24 24" : "0 0 24 24";

	const numberText = `${a.numberPrefix || ""}${rating}${a.numberSuffix || ""}`;
	const reviewN = num(a.reviewCount) ?? 0;
	const reviewStr = `(${reviewN} ${a.reviewText || "reviews"})`;

	// Shared gradient def for the filled icons (one per block, keyed by uniqueId).
	const gradId = `skt-sr-grad-${a.uniqueId || "x"}`;
	const gradDef = a.useGradient ? (
		<svg className="skt-sr__defs" width="0" height="0" aria-hidden="true" focusable="false">
			<defs>
				<linearGradient
					id={gradId}
					gradientUnits="objectBoundingBox"
					gradientTransform={`rotate(${num(a.gradientAngle) ?? 90} 0.5 0.5)`}
					x1="0"
					y1="0.5"
					x2="1"
					y2="0.5"
				>
					<stop offset="0%" stopColor={a.starColor || "#f59e0b"} />
					<stop offset="100%" stopColor={a.starColor2 || a.starColor || "#f59e0b"} />
				</linearGradient>
			</defs>
		</svg>
	) : null;

	const tooltip = a.showTooltip ? `${rating} / ${count}` : undefined;

	const starsEl = (
		<div
			className="skt-sr__stars"
			role="img"
			aria-label={`Rating: ${rating} out of ${count}`}
			title={tooltip}
			{...getSRDataAttrs(a)}
		>
			{gradDef}
			<div className="skt-sr__layer skt-sr__layer--empty">
				{stars.map((_, i) => (
					<RatingIcon key={i} d={pathD} viewBox={viewBox} />
				))}
			</div>
			<div className="skt-sr__fill" style={{ width: `${pct}%` }}>
				<div className="skt-sr__layer skt-sr__layer--fill">
					{stars.map((_, i) => (
						<RatingIcon key={i} d={pathD} viewBox={viewBox} />
					))}
				</div>
			</div>
		</div>
	);

	// Optional link wrapping the stars.
	const starsWrapped = a.linkUrl ? (
		<a
			className="skt-sr__link"
			href={a.linkUrl}
			title={tooltip}
			target={a.linkNewTab ? "_blank" : undefined}
			rel={a.linkNewTab ? "noopener noreferrer" : undefined}
		>
			{starsEl}
		</a>
	) : (
		starsEl
	);

	return (
		<div className="skt-sr__row">
			{a.textBefore ? (
				<span className="skt-sr__text skt-sr__text--before">{a.textBefore}</span>
			) : null}
			{starsWrapped}
			{a.showNumber ? <span className="skt-sr__num">{numberText}</span> : null}
			{a.textAfter ? (
				<span className="skt-sr__text skt-sr__text--after">{a.textAfter}</span>
			) : null}
			{a.showReviewCount ? <span className="skt-sr__count">{reviewStr}</span> : null}
		</div>
	);
}
