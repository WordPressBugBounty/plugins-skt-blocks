/**
 * Woo Product Carousel — dynamic product slider block.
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
					d="M7 5h10v14H7V5zm-5 3h3v8H2V8zm17 0h3v8h-3V8z"
				/>
			</svg>
		),
	},
	edit,
	save: () => null,
});
