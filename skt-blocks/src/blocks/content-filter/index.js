/**
 * Content Filter Block (parent) — filter content by categories, no reload.
 * Isolated new block (new-blocks bundle). Front-end filtering by
 * assets/js/skt-content-filter.js.
 */
import { registerBlockType } from "@wordpress/blocks";
import metadata from "./block.json";
import edit from "./edit";
import save from "./save";

import "./styles/style.scss";
import "./styles/styles.editor.scss";

registerBlockType(metadata.name, {
	...metadata,
	icon: {
		src: (
			<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
				<path fill="currentColor" d="M3 5h18l-7 8v6l-4 2v-8L3 5z" />
			</svg>
		),
	},
	edit,
	save,
});
