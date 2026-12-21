/**
 * Product Grid — dynamic WooCommerce block.
 * Editor registration only (save returns null); the real output is rendered
 * server-side by the PHP render_callback (see includes/skt-new-blocks.php).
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
					d="M3 3h8v8H3V3zm10 0h8v8h-8V3zM3 13h8v8H3v-8zm10 0h8v8h-8v-8z"
				/>
			</svg>
		),
	},
	edit,
	save: () => null,
});
