/** Rating icon shapes. Each path is a solid, fillable glyph in a 0 0 24 24 box
 *  so the overlay-fill (half-star) technique works for every shape. */
export const SHAPES = {
	star: "M12 .587l3.668 7.431 8.332 1.209-6.064 5.828 1.48 8.279L12 18.896l-7.416 3.898 1.48-8.279L.012 9.227l8.332-1.209z",
	heart:
		"M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z",
	thumb:
		"M1 21h4V9H1v12zM23 10c0-1.1-.9-2-2-2h-6.31l.95-4.57.03-.32c0-.41-.17-.79-.44-1.06L14.17 1 7.59 7.59C7.22 7.95 7 8.45 7 9v10c0 1.1.9 2 2 2h9c.83 0 1.54-.5 1.84-1.22l3.02-7.05c.09-.23.14-.47.14-.73v-1z",
	circle: "M12 2a10 10 0 100 20 10 10 0 000-20z",
	square: "M3 3h18v18H3z",
	diamond: "M12 2l10 10-10 10L2 12z",
};

export const SHAPE_OPTIONS = [
	{ label: "Star", value: "star" },
	{ label: "Heart", value: "heart" },
	{ label: "Thumb", value: "thumb" },
	{ label: "Circle", value: "circle" },
	{ label: "Square", value: "square" },
	{ label: "Diamond", value: "diamond" },
	{ label: "Custom SVG", value: "custom" },
];
