import { Fragment, useEffect } from "@wordpress/element";
import { useBlockProps } from "@wordpress/block-editor";
import Inspector from "./inspector";
import Bar from "./markup";
import { getPBClassNames, getPBEditorCSS } from "./utils";
import { useEditorDevice } from "../../utils/skt-device";

export default function Edit(props) {
	const { attributes: a, setAttributes, clientId } = props;
	const { device } = useEditorDevice();

	useEffect(() => {
		if (!a.uniqueId) setAttributes({ uniqueId: clientId.slice(0, 8) });
		// eslint-disable-next-line react-hooks/exhaustive-deps
	}, []);

	const blockProps = useBlockProps({ className: getPBClassNames(a) });
	const css = getPBEditorCSS(a, device);

	return (
		<Fragment>
			<Inspector {...props} />
			<div {...blockProps}>
				<Bar attributes={a} />
				{css && <style>{css}</style>}
			</div>
		</Fragment>
	);
}
