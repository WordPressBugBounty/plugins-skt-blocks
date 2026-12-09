import { useBlockProps, InnerBlocks } from "@wordpress/block-editor";
import { getCFClassNames, getCFDataAttrs, getCFCSS } from "./utils";

export default function save({ attributes: a }) {
	const blockProps = useBlockProps.save({ className: getCFClassNames(a) });
	const groups = a.groups || [];
	const allLabel = a.allButtonLabel || "All";
	const css = getCFCSS(a);

	return (
		<div {...blockProps} {...getCFDataAttrs(a)}>
			<div className="skt-cf__filters">
				{groups.map((g) => (
					<div
						className="skt-cf__group"
						key={g.id}
						data-group={g.id}
						data-multiple={g.multiple ? "1" : "0"}
					>
						{g.name && <span className="skt-cf__group-name">{g.name}</span>}
						<div className="skt-cf__btns">
							{a.showAllButton && (
								<button
									type="button"
									className="skt-cf__btn skt-cf__btn--all is-active"
									data-group={g.id}
									data-all="1"
								>
									{allLabel}
								</button>
							)}
							{g.options.map((o) => (
								<button
									type="button"
									className="skt-cf__btn"
									key={o.id}
									data-group={g.id}
									data-filter={o.id}
								>
									{o.label}
								</button>
							))}
						</div>
					</div>
				))}
			</div>
			<div className="skt-cf__items">
				<InnerBlocks.Content />
			</div>
			{css && <style>{css}</style>}
		</div>
	);
}
