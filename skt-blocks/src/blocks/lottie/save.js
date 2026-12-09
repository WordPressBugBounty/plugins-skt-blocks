import { useBlockProps } from "@wordpress/block-editor";
import { getLottieClassNames, getLottieDataAttrs, getLottieCSS } from "./utils";

export default function save({ attributes }) {
	const blockProps = useBlockProps.save({
		className: getLottieClassNames(attributes),
	});
	const css = getLottieCSS(attributes);

	// No animation markup is shipped — the front-end script reads the data
	// attributes and initialises lottie-web into the empty player container.
	return (
		<div {...blockProps}>
			<div
				className="skt-lottie__player"
				role="img"
				aria-label={attributes.ariaLabel || undefined}
				{...getLottieDataAttrs(attributes)}
			/>
			{css && <style>{css}</style>}
		</div>
	);
}
