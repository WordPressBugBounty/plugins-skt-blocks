/**
 * Woo Product Details — dynamic single-product block.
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
					d="M3 3h8v8H3V3zm10 1h8v2h-8V4zm0 4h8v2h-8V8zm0 4h8v2h-8v-2zM3 13h8v8H3v-8zm10 1h8v2h-8v-2zm0 4h6v2h-6v-2z"
				/>
			</svg>
		),
	},
	edit,
	save: () => null,
});
