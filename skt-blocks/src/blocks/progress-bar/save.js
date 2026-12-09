import { useBlockProps } from "@wordpress/block-editor";
import Bar from "./markup";
import { getPBClassNames, getPBDataAttrs, getPBCSS } from "./utils";

export default function save({ attributes: a }) {
	const blockProps = useBlockProps.save({ className: getPBClassNames(a) });
	const css = getPBCSS(a);
	return (
		<div {...blockProps} {...getPBDataAttrs(a)}>
			<Bar attributes={a} />
			{css && <style>{css}</style>}
		</div>
	);
}
