import { Fragment, useEffect } from "@wordpress/element";
import { useBlockProps, useInnerBlocksProps, InnerBlocks } from "@wordpress/block-editor";
import { __ } from "@wordpress/i18n";
import Inspector from "./inspector";
import { getCFClassNames, getCFEditorCSS } from "./utils";
import { useEditorDevice } from "../../utils/skt-device";

const ALLOWED = ["skt-blocks/content-filter-item"];
const TEMPLATE = [
	["skt-blocks/content-filter-item", {}, [["core/paragraph", { placeholder: "Add content…" }]]],
];

export default function Edit(props) {
	const { attributes: a, setAttributes, clientId } = props;
	const { device } = useEditorDevice();

	useEffect(() => {
		if (!a.uniqueId) setAttributes({ uniqueId: clientId.slice(0, 8) });
		// eslint-disable-next-line react-hooks/exhaustive-deps
	}, []);

	const blockProps = useBlockProps({ className: getCFClassNames(a) });
	const groups = a.groups || [];
	const css = getCFEditorCSS(a, device);

	// Items container IS the inner-blocks layout, so the grid columns apply
	// directly to the item blocks (same as the front end).
	const innerProps = useInnerBlocksProps(
		{ className: "skt-cf__items" },
		{
			allowedBlocks: ALLOWED,
			template: TEMPLATE,
			templateLock: false,
			renderAppender: InnerBlocks.ButtonBlockAppender,
		}
	);

	return (
		<Fragment>
			<Inspector {...props} />
			<div {...blockProps}>
				<div className="skt-cf__filters">
					{groups.map((g) => (
						<div className="skt-cf__group" key={g.id}>
							{g.name && <span className="skt-cf__group-name">{g.name}</span>}
							<div className="skt-cf__btns">
								{a.showAllButton && (
									<span className="skt-cf__btn is-active">
										{a.allButtonLabel || __("All", "skt-blocks")}
									</span>
								)}
								{g.options.map((o) => (
									<span className="skt-cf__btn" key={o.id}>
										{o.label}
									</span>
								))}
							</div>
						</div>
					))}
					{groups.length === 0 && (
						<p className="skt-cf__empty">
							{__("Add a filter category from the sidebar →", "skt-blocks")}
						</p>
					)}
				</div>

				<div {...innerProps} />
				{css && <style>{css}</style>}
			</div>
		</Fragment>
	);
}
