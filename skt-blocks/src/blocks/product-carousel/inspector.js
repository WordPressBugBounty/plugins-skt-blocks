import { InspectorControls, ColorPalette } from "@wordpress/block-editor";
import { PanelBody, SelectControl, RangeControl, ToggleControl, TextControl, BaseControl, FormTokenField, Spinner } from "@wordpress/components";
import { Fragment } from "@wordpress/element";
import { __ } from "@wordpress/i18n";
import { useSelect } from "@wordpress/data";
import { store as coreStore } from "@wordpress/core-data";
import { useEditorDevice } from "../../utils/skt-device";

const color = (label, value, onChange) => (
	<BaseControl label={label} __nextHasNoMarginBottom>
		<ColorPalette value={value} onChange={onChange} />
	</BaseControl>
);

function DeviceSwitch({ label, device, setDevice }) {
	return (
		<Fragment>
			{label && <p className="skt-sh-ctrl-label">{label}</p>}
			<div className="skt-device-tabs">
				{[
					["desktop", __("Desktop", "skt-blocks")],
					["tablet", __("Tablet", "skt-blocks")],
					["mobile", __("Mobile", "skt-blocks")],
				].map(([key, title]) => (
					<button
						key={key}
						type="button"
						className={"skt-device-tab" + (device === key ? " is-active" : "")}
						onClick={() => setDevice(key)}
					>
						{title}
					</button>
				))}
			</div>
		</Fragment>
	);
}

export default function Inspector({ attributes: a, setAttributes }) {
	const { device, setDevice } = useEditorDevice();
	const sfx = device === "tablet" ? "Tablet" : device === "mobile" ? "Mobile" : "";

	const respSize = (label, key, min, max) => (
		<Fragment>
			<DeviceSwitch label={label} device={device} setDevice={setDevice} />
			<RangeControl
				label={label}
				value={a[key + sfx]}
				onChange={(v) => setAttributes({ [key + sfx]: v })}
				min={min}
				max={max}
				allowReset={device !== "desktop"}
				initialPosition={device === "desktop" ? a[key] : undefined}
			/>
		</Fragment>
	);
	const { cats, tags } = useSelect((select) => {
		const q = { per_page: 100, _fields: "id,name,slug", orderby: "name", order: "asc", hide_empty: false };
		return {
			cats: select(coreStore).getEntityRecords("taxonomy", "product_cat", q),
			tags: select(coreStore).getEntityRecords("taxonomy", "product_tag", q),
		};
	}, []);

	// Map term names <-> ids for FormTokenField.
	const termTokens = (terms, ids) => {
		if (!terms) return [];
		return (ids || [])
			.map((id) => {
				const t = terms.find((x) => x.id === id);
				return t ? t.name : null;
			})
			.filter(Boolean);
	};
	const tokensToIds = (terms, tokens) => {
		if (!terms) return [];
		return tokens
			.map((name) => {
				const t = terms.find((x) => x.name === name);
				return t ? t.id : null;
			})
			.filter((x) => x !== null);
	};

	return (
		<InspectorControls>
			<PanelBody title={__("Product Query", "skt-blocks")} initialOpen={true}>
				<RangeControl
					label={__("Number of Products", "skt-blocks")}
					value={a.productsCount}
					onChange={(v) => setAttributes({ productsCount: v || 1 })}
					min={1}
					max={24}
				/>
				<RangeControl
					label={__("Offset (skip products)", "skt-blocks")}
					value={a.offset}
					onChange={(v) => setAttributes({ offset: v || 0 })}
					min={0}
					max={50}
				/>
				<SelectControl
					label={__("Order By", "skt-blocks")}
					value={a.orderBy || "date"}
					options={[
						{ label: __("Date", "skt-blocks"), value: "date" },
						{ label: __("Title", "skt-blocks"), value: "title" },
						{ label: __("Price", "skt-blocks"), value: "price" },
						{ label: __("Popularity (sales)", "skt-blocks"), value: "popularity" },
						{ label: __("Rating", "skt-blocks"), value: "rating" },
						{ label: __("Menu order", "skt-blocks"), value: "menu_order" },
						{ label: __("Random", "skt-blocks"), value: "rand" },
					]}
					onChange={(v) => setAttributes({ orderBy: v })}
				/>
				<SelectControl
					label={__("Order", "skt-blocks")}
					value={a.order || "DESC"}
					options={[
						{ label: __("Descending", "skt-blocks"), value: "DESC" },
						{ label: __("Ascending", "skt-blocks"), value: "ASC" },
					]}
					onChange={(v) => setAttributes({ order: v })}
				/>
				{cats ? (
					<FormTokenField
						label={__("Categories", "skt-blocks")}
						value={termTokens(cats, a.categories)}
						suggestions={cats.map((c) => c.name)}
						onChange={(tokens) => setAttributes({ categories: tokensToIds(cats, tokens) })}
						__experimentalExpandOnFocus
					/>
				) : (
					<Spinner />
				)}
				{tags ? (
					<FormTokenField
						label={__("Tags", "skt-blocks")}
						value={termTokens(tags, a.tags)}
						suggestions={tags.map((t) => t.name)}
						onChange={(tokens) => setAttributes({ tags: tokensToIds(tags, tokens) })}
						__experimentalExpandOnFocus
					/>
				) : (
					<Spinner />
				)}
			</PanelBody>

			<PanelBody title={__("Carousel", "skt-blocks")} initialOpen={false}>
				<DeviceSwitch label={__("Slides to Show", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl
					label={__("Slides to Show", "skt-blocks")}
					value={a["slidesToShow" + sfx]}
					onChange={(v) => setAttributes({ ["slidesToShow" + sfx]: v || 1 })}
					min={1}
					max={8}
				/>
				<RangeControl
					label={__("Slides to Scroll", "skt-blocks")}
					value={a.slidesToScroll}
					onChange={(v) => setAttributes({ slidesToScroll: v || 1 })}
					min={1}
					max={6}
				/>
				<DeviceSwitch label={__("Gap between slides (px)", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl
					label={__("Gap between slides (px)", "skt-blocks")}
					value={a["slidesGap" + sfx]}
					onChange={(v) => setAttributes({ ["slidesGap" + sfx]: v })}
					min={0}
					max={80}
					allowReset={device !== "desktop"}
					initialPosition={device === "desktop" ? a.slidesGap : undefined}
				/>
				<ToggleControl
					label={__("Show Arrows", "skt-blocks")}
					checked={a.showArrows !== false}
					onChange={(v) => setAttributes({ showArrows: v })}
				/>
				<ToggleControl
					label={__("Show Dots", "skt-blocks")}
					checked={a.showDots !== false}
					onChange={(v) => setAttributes({ showDots: v })}
				/>
				<ToggleControl
					label={__("Loop (infinite)", "skt-blocks")}
					checked={a.loop !== false}
					onChange={(v) => setAttributes({ loop: v })}
				/>
				<ToggleControl
					label={__("Autoplay", "skt-blocks")}
					checked={!!a.autoplay}
					onChange={(v) => setAttributes({ autoplay: v })}
				/>
				{a.autoplay && (
					<RangeControl
						label={__("Autoplay Speed (ms)", "skt-blocks")}
						value={a.autoplaySpeed}
						onChange={(v) => setAttributes({ autoplaySpeed: v || 3000 })}
						min={1000}
						max={10000}
						step={500}
					/>
				)}
				<ToggleControl
					label={__("Pause on Hover", "skt-blocks")}
					checked={a.pauseOnHover !== false}
					onChange={(v) => setAttributes({ pauseOnHover: v })}
				/>
				<ToggleControl
					label={__("Equal Height", "skt-blocks")}
					checked={a.equalHeight !== false}
					onChange={(v) => setAttributes({ equalHeight: v })}
				/>
				<ToggleControl
					label={__("Draggable", "skt-blocks")}
					checked={a.draggable !== false}
					onChange={(v) => setAttributes({ draggable: v })}
				/>
			</PanelBody>

			<PanelBody title={__("Card Contents", "skt-blocks")} initialOpen={false}>
				<SelectControl
					label={__("Image Size", "skt-blocks")}
					value={a.imageSize || "woocommerce_thumbnail"}
					options={[
						{ label: __("Thumbnail (WooCommerce)", "skt-blocks"), value: "woocommerce_thumbnail" },
						{ label: __("Single (WooCommerce)", "skt-blocks"), value: "woocommerce_single" },
						{ label: __("Medium", "skt-blocks"), value: "medium" },
						{ label: __("Large", "skt-blocks"), value: "large" },
						{ label: __("Full", "skt-blocks"), value: "full" },
					]}
					onChange={(v) => setAttributes({ imageSize: v })}
				/>
				<ToggleControl
					label={__("Link title to product", "skt-blocks")}
					checked={a.titleLink !== false}
					onChange={(v) => setAttributes({ titleLink: v })}
				/>
				<ToggleControl
					label={__("Show Price", "skt-blocks")}
					checked={a.showPrice !== false}
					onChange={(v) => setAttributes({ showPrice: v })}
				/>
				<ToggleControl
					label={__("Show Rating", "skt-blocks")}
					checked={!!a.showRating}
					onChange={(v) => setAttributes({ showRating: v })}
				/>
				<ToggleControl
					label={__("Show Add to Cart", "skt-blocks")}
					checked={a.showAddToCart !== false}
					onChange={(v) => setAttributes({ showAddToCart: v })}
				/>
				{a.showAddToCart !== false && (
					<TextControl
						label={__("Add to Cart Text", "skt-blocks")}
						help={__("Leave empty for WooCommerce default.", "skt-blocks")}
						value={a.cartText || ""}
						onChange={(v) => setAttributes({ cartText: v })}
						placeholder={__("Add to cart", "skt-blocks")}
					/>
				)}
				<ToggleControl
					label={__("Show Sale Badge", "skt-blocks")}
					checked={!!a.showSaleBadge}
					onChange={(v) => setAttributes({ showSaleBadge: v })}
				/>
				{a.showSaleBadge && (
					<Fragment>
						<TextControl
							label={__("Sale Badge Text", "skt-blocks")}
							value={a.saleText || ""}
							onChange={(v) => setAttributes({ saleText: v })}
							placeholder="Sale"
						/>
						<SelectControl
							label={__("Sale Badge Position", "skt-blocks")}
							value={a.saleAlign || "left"}
							options={[
								{ label: __("Left", "skt-blocks"), value: "left" },
								{ label: __("Right", "skt-blocks"), value: "right" },
							]}
							onChange={(v) => setAttributes({ saleAlign: v })}
						/>
					</Fragment>
				)}
			</PanelBody>

			<PanelBody title={__("Card", "skt-blocks")} initialOpen={false}>
				{color(__("Background", "skt-blocks"), a.cardBg, (v) => setAttributes({ cardBg: v || "" }))}
				{color(__("Background (hover)", "skt-blocks"), a.cardBgHover, (v) => setAttributes({ cardBgHover: v || "" }))}
				<DeviceSwitch label={__("Border Width (px)", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl
					label={__("Border Width (px)", "skt-blocks")}
					value={a["cardBorderWidth" + sfx]}
					onChange={(v) => setAttributes({ ["cardBorderWidth" + sfx]: v })}
					min={0}
					max={20}
					allowReset={device !== "desktop"}
					initialPosition={device === "desktop" ? a.cardBorderWidth : undefined}
				/>
				{color(__("Border Color", "skt-blocks"), a.cardBorderColor, (v) => setAttributes({ cardBorderColor: v || "" }))}
				{color(__("Border Color (hover)", "skt-blocks"), a.cardBorderColorHover, (v) => setAttributes({ cardBorderColorHover: v || "" }))}
				<DeviceSwitch label={__("Border Radius (px)", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl
					label={__("Border Radius (px)", "skt-blocks")}
					value={a["cardBorderRadius" + sfx]}
					onChange={(v) => setAttributes({ ["cardBorderRadius" + sfx]: v })}
					min={0}
					max={40}
					allowReset={device !== "desktop"}
					initialPosition={device === "desktop" ? a.cardBorderRadius : undefined}
				/>
				<ToggleControl
					label={__("Box Shadow", "skt-blocks")}
					checked={!!a.cardShadow}
					onChange={(v) => setAttributes({ cardShadow: v })}
				/>
				<ToggleControl
					label={__("Box Shadow (hover)", "skt-blocks")}
					checked={!!a.cardShadowHover}
					onChange={(v) => setAttributes({ cardShadowHover: v })}
				/>
			</PanelBody>

			<PanelBody title={__("Content", "skt-blocks")} initialOpen={false}>
				<SelectControl
					label={__("Alignment", "skt-blocks")}
					value={a.contentAlign || "left"}
					options={[
						{ label: __("Left", "skt-blocks"), value: "left" },
						{ label: __("Center", "skt-blocks"), value: "center" },
						{ label: __("Right", "skt-blocks"), value: "right" },
					]}
					onChange={(v) => setAttributes({ contentAlign: v })}
				/>
				{color(__("Content Background", "skt-blocks"), a.contentBg, (v) => setAttributes({ contentBg: v || "" }))}
				<DeviceSwitch label={__("Content Padding (px)", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl
					label={__("Content Padding (px)", "skt-blocks")}
					value={a["contentPadding" + sfx]}
					onChange={(v) => setAttributes({ ["contentPadding" + sfx]: v })}
					min={0}
					max={60}
					allowReset={device !== "desktop"}
					initialPosition={device === "desktop" ? a.contentPadding : undefined}
				/>
			</PanelBody>

			<PanelBody title={__("Title & Price", "skt-blocks")} initialOpen={false}>
				{color(__("Title Color", "skt-blocks"), a.titleColor, (v) => setAttributes({ titleColor: v || "" }))}
				{color(__("Title Color (hover)", "skt-blocks"), a.titleColorHover, (v) => setAttributes({ titleColorHover: v || "" }))}
				{respSize(__("Title Size (px)", "skt-blocks"), "titleSize", 10, 40)}
				{color(__("Price Color", "skt-blocks"), a.priceColor, (v) => setAttributes({ priceColor: v || "" }))}
				{respSize(__("Price Size (px)", "skt-blocks"), "priceSize", 10, 40)}
			</PanelBody>

			<PanelBody title={__("Rating", "skt-blocks")} initialOpen={false}>
				{color(__("Star Color", "skt-blocks"), a.ratingStarColor, (v) => setAttributes({ ratingStarColor: v || "" }))}
				{respSize(__("Star Size (px)", "skt-blocks"), "ratingSize", 10, 30)}
			</PanelBody>

			<PanelBody title={__("Add to Cart Button", "skt-blocks")} initialOpen={false}>
				{color(__("Text Color", "skt-blocks"), a.btnTextColor, (v) => setAttributes({ btnTextColor: v || "" }))}
				{color(__("Text Color (hover)", "skt-blocks"), a.btnTextHover, (v) => setAttributes({ btnTextHover: v || "" }))}
				{color(__("Background", "skt-blocks"), a.btnBg, (v) => setAttributes({ btnBg: v || "" }))}
				{color(__("Background (hover)", "skt-blocks"), a.btnBgHover, (v) => setAttributes({ btnBgHover: v || "" }))}
				{respSize(__("Font Size (px)", "skt-blocks"), "btnSize", 10, 30)}
				{respSize(__("Border Radius (px)", "skt-blocks"), "btnRadius", 0, 40)}
				{respSize(__("Padding — Vertical (px)", "skt-blocks"), "btnPadV", 0, 40)}
				{respSize(__("Padding — Horizontal (px)", "skt-blocks"), "btnPadH", 0, 60)}
			</PanelBody>

			<PanelBody title={__("Sale Badge", "skt-blocks")} initialOpen={false}>
				{color(__("Text Color", "skt-blocks"), a.badgeColor, (v) => setAttributes({ badgeColor: v || "" }))}
				{color(__("Background", "skt-blocks"), a.badgeBg, (v) => setAttributes({ badgeBg: v || "" }))}
				{respSize(__("Font Size (px)", "skt-blocks"), "badgeSize", 8, 24)}
				{respSize(__("Border Radius (px)", "skt-blocks"), "badgeRadius", 0, 30)}
			</PanelBody>

			<PanelBody title={__("Arrows & Dots", "skt-blocks")} initialOpen={false}>
				{color(__("Arrow Color", "skt-blocks"), a.arrowColor, (v) => setAttributes({ arrowColor: v || "" }))}
				{color(__("Arrow Background", "skt-blocks"), a.arrowBg, (v) => setAttributes({ arrowBg: v || "" }))}
				{color(__("Arrow Color (hover)", "skt-blocks"), a.arrowColorHover, (v) => setAttributes({ arrowColorHover: v || "" }))}
				{color(__("Arrow Background (hover)", "skt-blocks"), a.arrowBgHover, (v) => setAttributes({ arrowBgHover: v || "" }))}
				{respSize(__("Arrow Size (px)", "skt-blocks"), "arrowSize", 24, 64)}
				{color(__("Dot Color", "skt-blocks"), a.dotColor, (v) => setAttributes({ dotColor: v || "" }))}
				{color(__("Dot Active Color", "skt-blocks"), a.dotActiveColor, (v) => setAttributes({ dotActiveColor: v || "" }))}
				{respSize(__("Dot Size (px)", "skt-blocks"), "dotSize", 5, 20)}
			</PanelBody>

			<PanelBody title={__("Background", "skt-blocks")} initialOpen={false}>
				{color(__("Block Background", "skt-blocks"), a.blockBg, (v) => setAttributes({ blockBg: v || "" }))}
				<DeviceSwitch label={__("Padding (px)", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl
					label={__("Padding (px)", "skt-blocks")}
					value={a["blockPadding" + sfx]}
					onChange={(v) => setAttributes({ ["blockPadding" + sfx]: v })}
					min={0}
					max={120}
					allowReset
				/>
				<DeviceSwitch label={__("Margin Top (px)", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl
					label={__("Margin Top (px)", "skt-blocks")}
					value={a["blockMarginTop" + sfx]}
					onChange={(v) => setAttributes({ ["blockMarginTop" + sfx]: v })}
					min={0}
					max={160}
					allowReset
				/>
				<DeviceSwitch label={__("Margin Bottom (px)", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl
					label={__("Margin Bottom (px)", "skt-blocks")}
					value={a["blockMarginBottom" + sfx]}
					onChange={(v) => setAttributes({ ["blockMarginBottom" + sfx]: v })}
					min={0}
					max={160}
					allowReset
				/>
			</PanelBody>

			<PanelBody title={__("Visibility", "skt-blocks")} initialOpen={false}>
				<ToggleControl
					label={__("Hide on Desktop", "skt-blocks")}
					checked={!!a.hideOnDesktop}
					onChange={(v) => setAttributes({ hideOnDesktop: v })}
				/>
				<ToggleControl
					label={__("Hide on Tablet", "skt-blocks")}
					checked={!!a.hideOnTablet}
					onChange={(v) => setAttributes({ hideOnTablet: v })}
				/>
				<ToggleControl
					label={__("Hide on Mobile", "skt-blocks")}
					checked={!!a.hideOnMobile}
					onChange={(v) => setAttributes({ hideOnMobile: v })}
				/>
				<ToggleControl
					label={__("Hide for logged-in users", "skt-blocks")}
					checked={!!a.hideLoggedIn}
					onChange={(v) => setAttributes({ hideLoggedIn: v })}
				/>
				<ToggleControl
					label={__("Hide for logged-out users", "skt-blocks")}
					checked={!!a.hideLoggedOut}
					onChange={(v) => setAttributes({ hideLoggedOut: v })}
				/>
			</PanelBody>
		</InspectorControls>
	);
}
