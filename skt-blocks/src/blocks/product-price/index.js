/**
 * Woo Product Price — dynamic price block.
 * Editor registration only (save null); output comes from the PHP render.
 */
import { registerBlockType } from "@wordpress/blocks";
import metadata from "./block.json";
import edit from "./edit";

import "./styles/style.scss";
import "./styles/styles.editor.scss";

registerBlockType(metadata.name, {
	...metadata,
	icon: {
		src: (
			<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
				<path
					fill="currentColor"
					d="M3 5h18v4H3V5zm0 6h18v8H3v-8zm2 2v4h6v-4H5zm9 0h5v2h-5v-2zm0 3h5v1h-5v-1z"
				/>
			</svg>
		),
	},
	edit,
	save: () => null,
});
