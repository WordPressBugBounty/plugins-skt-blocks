/**
 * Lottie Animation Block — plays a Lottie (JSON) animation.
 *
 * Isolated new block: imported only from src/new-blocks.js, so it compiles into
 * dist/skt-new-blocks.js and never touches the legacy skt-blocks.js bundle.
 *
 * Front end: assets/js/skt-lottie.js initialises the player from the bundled
 * assets/js/lottie.min.js (lottie-web, MIT). The editor imports lottie-web
 * directly for a live preview. No animation file is bundled — the user uploads
 * their own or enters a URL (wordpress.org friendly).
 */
import { registerBlockType } from "@wordpress/blocks";

import metadata from "./block.json";
import edit from "./edit";
import save from "./save";

import "./styles/style.scss";
import "./styles/styles.editor.scss";

const icon = {
	src: (
		<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
			<path
				fill="currentColor"
				d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm0 18a8 8 0 1 1 8-8 8 8 0 0 1-8 8zm-2-11.5 6 3.5-6 3.5z"
			/>
		</svg>
	),
};

registerBlockType(metadata.name, {
	...metadata,
	icon,
	edit,
	save,
});
