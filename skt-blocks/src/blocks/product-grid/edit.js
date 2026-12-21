import { Fragment, useEffect, useState } from "@wordpress/element";
import { useBlockProps } from "@wordpress/block-editor";
import { Placeholder, Button } from "@wordpress/components";
import { __ } from "@wordpress/i18n";
import ServerSideRender from "@wordpress/server-side-render";
import Inspector from "./inspector";
import { PRESETS } from "./presets";

export default function Edit(props) {
	const { attributes: a, setAttributes, clientId } = props;

	// A freshly inserted block has no uniqueId yet — show the template picker once.
	const [picker, setPicker] = useState(!a.uniqueId);

	useEffect(() => {
		if (!a.uniqueId) setAttributes({ uniqueId: clientId.slice(0, 8) });
		// eslint-disable-next-line react-hooks/exhaustive-deps
	}, []);

	const blockProps = useBlockProps();

	const choose = (preset) => {
		setAttributes({ ...preset.attrs });
		setPicker(false);
	};

	if (picker) {
		return (
			<div {...blockProps}>
				<Placeholder
					icon="grid-view"
					label={__("Woo Product Grid", "skt-blocks")}
					instructions={__("Choose a starting layout — you can change everything after.", "skt-blocks")}
				>
					<div className="skt-pg-presets">
						{PRESETS.map((p) => (
							<button
								key={p.key}
								type="button"
								className="skt-pg-preset"
								onClick={() => choose(p)}
							>
								<span className={"skt-pg-preset__thumb skt-pg-preset__thumb--" + p.key} aria-hidden="true" />
								<strong>{p.label}</strong>
								<small>{p.desc}</small>
							</button>
						))}
					</div>
				</Placeholder>
			</div>
		);
	}

	return (
		<Fragment>
			<Inspector {...props} />
			<div {...blockProps}>
				<div className="skt-pg-editor-toolbar">
					<Button variant="link" onClick={() => setPicker(true)}>
						{__("↞ Change layout", "skt-blocks")}
					</Button>
				</div>
				<ServerSideRender block="skt-blocks/product-grid" attributes={a} />
			</div>
		</Fragment>
	);
}
