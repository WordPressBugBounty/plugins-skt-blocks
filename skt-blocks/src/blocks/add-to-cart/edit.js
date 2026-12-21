import { Fragment, useEffect } from "@wordpress/element";
import { useBlockProps } from "@wordpress/block-editor";
import { Notice } from "@wordpress/components";
import { useSelect } from "@wordpress/data";
import ServerSideRender from "@wordpress/server-side-render";
import { __ } from "@wordpress/i18n";
import Inspector from "./inspector";

export default function Edit(props) {
	const { attributes: a, setAttributes, clientId, context } = props;

	useEffect(() => {
		if (!a.uniqueId) setAttributes({ uniqueId: clientId.slice(0, 8) });
		// eslint-disable-next-line react-hooks/exhaustive-deps
	}, []);

	// Post being edited (so the editor preview can resolve a product).
	const editorPostId = useSelect((select) => {
		const ed = select("core/editor");
		return ed && ed.getCurrentPostId ? ed.getCurrentPostId() : 0;
	}, []);
	const postId = context && context.postId ? context.postId : editorPostId;

	const blockProps = useBlockProps();

	return (
		<Fragment>
			<Inspector {...props} />
			<div {...blockProps}>
				{a.source === "select" && !a.productId ? (
					<Notice status="info" isDismissible={false}>
						{__("Select a product in the block settings.", "skt-blocks")}
					</Notice>
				) : (
					<ServerSideRender
						block="skt-blocks/add-to-cart"
						attributes={a}
						urlQueryArgs={Number.isInteger(postId) && postId > 0 ? { post_id: postId } : undefined}
					/>
				)}
			</div>
		</Fragment>
	);
}
