/**
 * Star Rating Block — scale, rating value (half stars), size, colors, align.
 * Isolated new block (bundled in dist/skt-new-blocks.js).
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
				<path
					fill="currentColor"
					d="M12 .587l3.668 7.431 8.332 1.209-6.064 5.828 1.48 8.279L12 18.896l-7.416 3.898 1.48-8.279L.012 9.227l8.332-1.209z"
				/>
			</svg>
		),
	},
	edit,
	save,
});
