/**
 * Progress Bar Block — animated line / circle / semicircle progress.
 * Isolated new block. Front-end count-up: assets/js/skt-progress-bar.js.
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
				<path fill="currentColor" d="M3 10h18v4H3v-4zm2 2h9v0H5v0z" />
				<rect x="3" y="10" width="18" height="4" rx="2" fill="none" stroke="currentColor" strokeWidth="1.5" />
				<rect x="4.5" y="11.5" width="9" height="1" rx="0.5" fill="currentColor" />
			</svg>
		),
	},
	edit,
	save,
});
