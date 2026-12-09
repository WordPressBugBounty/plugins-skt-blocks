import { Fragment, useEffect } from "@wordpress/element";
import {
	useBlockProps,
	useInnerBlocksProps,
	InspectorControls,
	InnerBlocks,
} from "@wordpress/block-editor";
import { PanelBody, CheckboxControl, BaseControl } from "@wordpress/components";
import { __ } from "@wordpress/i18n";

export default function Edit({ attributes: a, setAttributes, clientId, context }) {
	useEffect(() => {
		if (!a.uniqueId) setAttributes({ uniqueId: clientId.slice(0, 8) });
		// eslint-disable-next-line react-hooks/exhaustive-deps
	}, []);

	const groups = context["skt-blocks/cfGroups"] || [];
	const tags = a.tags || [];

	const toggleTag = (optId, on) => {
		const next = on
			? [...new Set([...tags, optId])]
			: tags.filter((t) => t !== optId);
		setAttributes({ tags: next });
	};

	const blockProps = useBlockProps({ className: "skt-cf__item" });
	const innerProps = useInnerBlocksProps(
		{ className: "skt-cf__item-content" },
		{ template: [["core/paragraph", { placeholder: __("Add content…", "skt-blocks") }]] }
	);

	// Labels of the tags assigned, for a small hint chip row in the canvas.
	const labelFor = (id) => {
		for (const g of groups) {
			const o = (g.options || []).find((x) => x.id === id);
			if (o) return o.label;
		}
		return null;
	};
	const assigned = tags.map(labelFor).filter(Boolean);

	return (
		<Fragment>
			<InspectorControls>
				<PanelBody title={__("Filter Tags", "skt-blocks")} initialOpen={true}>
					{groups.length === 0 && (
						<p>{__("Add filter categories on the parent Content Filter block first.", "skt-blocks")}</p>
					)}
					{groups.map((g) => (
						<BaseControl key={g.id} label={g.name} __nextHasNoMarginBottom>
							{(g.options || []).map((o) => (
								<CheckboxControl
									key={o.id}
									label={o.label}
									checked={tags.includes(o.id)}
									onChange={(on) => toggleTag(o.id, on)}
								/>
							))}
						</BaseControl>
					))}
				</PanelBody>
			</InspectorControls>

			<div {...blockProps}>
				{assigned.length > 0 && (
					<div className="skt-cf__item-tags" contentEditable={false}>
						{assigned.map((l, i) => (
							<span className="skt-cf__tag-chip" key={i}>
								{l}
							</span>
						))}
					</div>
				)}
				<div {...innerProps} />
			</div>
		</Fragment>
	);
}
