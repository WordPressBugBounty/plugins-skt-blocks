import { Fragment, useEffect } from "@wordpress/element";
import { useBlockProps } from "@wordpress/block-editor";
import ServerSideRender from "@wordpress/server-side-render";
import Inspector from "./inspector";

export default function Edit(props) {
	const { attributes: a, setAttributes, clientId } = props;

	useEffect(() => {
		if (!a.uniqueId) setAttributes({ uniqueId: clientId.slice(0, 8) });
		// eslint-disable-next-line react-hooks/exhaustive-deps
	}, []);

	const blockProps = useBlockProps();

	return (
		<Fragment>
			<Inspector {...props} />
			<div {...blockProps}>
				<ServerSideRender block="skt-blocks/product-carousel" attributes={a} />
			</div>
		</Fragment>
	);
}
