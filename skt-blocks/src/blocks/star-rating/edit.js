import { Fragment, useEffect } from "@wordpress/element";
import { useBlockProps } from "@wordpress/block-editor";
import Inspector from "./inspector";
import Stars from "./markup";
import { getSRClassNames, getSREditorCSS } from "./utils";
import { useEditorDevice } from "../../utils/skt-device";

export default function Edit(props) {
	const { attributes: a, setAttributes, clientId } = props;
	const { device } = useEditorDevice();

	useEffect(() => {
		if (!a.uniqueId) setAttributes({ uniqueId: clientId.slice(0, 8) });
		// eslint-disable-next-line react-hooks/exhaustive-deps
	}, []);

	const blockProps = useBlockProps({ className: getSRClassNames(a) });
	const css = getSREditorCSS(a, device);

	return (
		<Fragment>
			<Inspector {...props} />
			<div {...blockProps}>
				<Stars attributes={a} />
				{css && <style>{css}</style>}
			</div>
		</Fragment>
	);
}
