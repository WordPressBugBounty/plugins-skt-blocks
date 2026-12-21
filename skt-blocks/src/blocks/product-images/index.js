/**
 * Woo Product Images — dynamic product-gallery block.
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
					d="M3 3h18v14H3V3zm2 2v8l4-4 3 3 4-4 2 2V5H5zm1.5 2.5a1.5 1.5 0 1 1 3 0 1.5 1.5 0 0 1-3 0zM3 19h5v2H3v-2zm7 0h5v2h-5v-2zm7 0h4v2h-4v-2z"
				/>
			</svg>
		),
	},
	edit,
	save: () => null,
});
