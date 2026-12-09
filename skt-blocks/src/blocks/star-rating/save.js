import { useBlockProps } from "@wordpress/block-editor";
import Stars from "./markup";
import { getSRClassNames, getSRCSS } from "./utils";

export default function save({ attributes: a }) {
	const blockProps = useBlockProps.save({ className: getSRClassNames(a) });
	const css = getSRCSS(a);
	return (
		<div {...blockProps}>
			<Stars attributes={a} />
			{css && <style>{css}</style>}
		</div>
	);
}
