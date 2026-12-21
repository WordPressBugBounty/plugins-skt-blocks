/**
 * Woo Add to Cart — dynamic WooCommerce block. Editor registration only (save
 * returns null); the output (WooCommerce's own add-to-cart form) is rendered
 * server-side by skt_atc_render() in includes/skt-new-blocks.php.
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
					d="M7 18a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm10 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM1 2v2h2l3.6 7.6-1.4 2.4A2 2 0 0 0 7 17h12v-2H7.4l1.1-2h7.5a2 2 0 0 0 1.7-1l3.6-6.5A1 1 0 0 0 20.4 4H5.2l-.9-2H1z"
				/>
			</svg>
		),
	},
	edit,
	save: () => null,
});
