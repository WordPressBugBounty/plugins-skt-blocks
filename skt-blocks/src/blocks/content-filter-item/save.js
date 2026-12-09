import { useBlockProps, useInnerBlocksProps } from "@wordpress/block-editor";

export default function save({ attributes: a }) {
	const tags = (a.tags || []).join(" ");
	const blockProps = useBlockProps.save({ className: "skt-cf__item" });
	const innerProps = useInnerBlocksProps.save({ className: "skt-cf__item-content" });
	return (
		<div {...blockProps} data-tags={tags}>
			<div {...innerProps} />
		</div>
	);
}
