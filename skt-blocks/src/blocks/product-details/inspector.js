import { InspectorControls, ColorPalette } from "@wordpress/block-editor";
import { PanelBody, SelectControl, ToggleControl, RangeControl, BaseControl, Spinner } from "@wordpress/components";
import { __ } from "@wordpress/i18n";
import { Fragment } from "@wordpress/element";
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
	const products = useSelect(
		(select) =>
			select(coreStore).getEntityRecords("postType", "product", {
				per_page: 100,
				_fields: "id,title",
				orderby: "title",
				order: "asc",
			}),
		[]
	);

	const options = [{ label: __("— Select a product —", "skt-blocks"), value: 0 }];
	if (products) {
		products.forEach((p) => {
			options.push({
				label: (p.title && p.title.rendered) || "#" + p.id,
				value: p.id,
			});
		});
	}

	return (
		<InspectorControls>
			<PanelBody title={__("Product", "skt-blocks")} initialOpen={true}>
				<SelectControl
					label={__("Source", "skt-blocks")}
					value={a.source || "current"}
					options={[
						{ label: __("Current product (single product page)", "skt-blocks"), value: "current" },
						{ label: __("Select a product", "skt-blocks"), value: "select" },
					]}
					onChange={(v) => setAttributes({ source: v })}
				/>
				{a.source === "select" &&
					(products ? (
						<SelectControl
							label={__("Product", "skt-blocks")}
							value={a.productId || 0}
							options={options}
							onChange={(v) => setAttributes({ productId: parseInt(v, 10) || 0 })}
						/>
					) : (
						<Spinner />
					))}
			</PanelBody>

			<PanelBody title={__("Image / Gallery", "skt-blocks")} initialOpen={false}>
				<SelectControl
					label={__("Image Size", "skt-blocks")}
					value={a.imageSize || "woocommerce_single"}
					options={[
						{ label: __("Single (WooCommerce)", "skt-blocks"), value: "woocommerce_single" },
						{ label: __("Thumbnail (WooCommerce)", "skt-blocks"), value: "woocommerce_thumbnail" },
						{ label: __("Medium", "skt-blocks"), value: "medium" },
						{ label: __("Large", "skt-blocks"), value: "large" },
						{ label: __("Full", "skt-blocks"), value: "full" },
					]}
					onChange={(v) => setAttributes({ imageSize: v })}
				/>
				<ToggleControl
					label={__("Show Gallery Thumbnails", "skt-blocks")}
					help={__("Shows the product's gallery images; click a thumbnail to swap the main image.", "skt-blocks")}
					checked={!!a.showGallery}
					onChange={(v) => setAttributes({ showGallery: v })}
				/>
				{a.showGallery && (
					<RangeControl
						label={__("Gallery Columns", "skt-blocks")}
						value={a.galleryColumns || 4}
						min={2}
						max={6}
						onChange={(v) => setAttributes({ galleryColumns: v || 4 })}
					/>
				)}
			</PanelBody>

			<PanelBody title={__("Elements", "skt-blocks")} initialOpen={false}>
				<ToggleControl
					label={__("Show Image", "skt-blocks")}
					checked={!!a.showImage}
					onChange={(v) => setAttributes({ showImage: v })}
				/>
				<ToggleControl
					label={__("Show Title", "skt-blocks")}
					checked={!!a.showTitle}
					onChange={(v) => setAttributes({ showTitle: v })}
				/>
				<ToggleControl
					label={__("Show Rating", "skt-blocks")}
					checked={!!a.showRating}
					onChange={(v) => setAttributes({ showRating: v })}
				/>
				<ToggleControl
					label={__("Show Price", "skt-blocks")}
					checked={!!a.showPrice}
					onChange={(v) => setAttributes({ showPrice: v })}
				/>
				<ToggleControl
					label={__("Show Short Description", "skt-blocks")}
					checked={!!a.showShortDesc}
					onChange={(v) => setAttributes({ showShortDesc: v })}
				/>
				<ToggleControl
					label={__("Show Stock Status", "skt-blocks")}
					checked={!!a.showStock}
					onChange={(v) => setAttributes({ showStock: v })}
				/>
				<ToggleControl
					label={__("Show Add to Cart", "skt-blocks")}
					help={__("Includes quantity (and variations for variable products).", "skt-blocks")}
					checked={!!a.showAddToCart}
					onChange={(v) => setAttributes({ showAddToCart: v })}
				/>
				<ToggleControl
					label={__("Show SKU", "skt-blocks")}
					checked={!!a.showSku}
					onChange={(v) => setAttributes({ showSku: v })}
				/>
				<ToggleControl
					label={__("Show Categories", "skt-blocks")}
					checked={!!a.showCategories}
					onChange={(v) => setAttributes({ showCategories: v })}
				/>
				<ToggleControl
					label={__("Show Tags", "skt-blocks")}
					checked={!!a.showTags}
					onChange={(v) => setAttributes({ showTags: v })}
				/>
			</PanelBody>

			<PanelBody title={__("Product Tabs", "skt-blocks")} initialOpen={false}>
				<ToggleControl
					label={__("Show Tabs", "skt-blocks")}
					help={__("Description / Additional information / Reviews.", "skt-blocks")}
					checked={!!a.showTabs}
					onChange={(v) => setAttributes({ showTabs: v })}
				/>
				{a.showTabs && (
					<Fragment>
						<ToggleControl
							label={__("Description tab", "skt-blocks")}
							checked={!!a.tabDescription}
							onChange={(v) => setAttributes({ tabDescription: v })}
						/>
						<ToggleControl
							label={__("Additional Information tab", "skt-blocks")}
							checked={!!a.tabAdditional}
							onChange={(v) => setAttributes({ tabAdditional: v })}
						/>
						<ToggleControl
							label={__("Reviews tab", "skt-blocks")}
							checked={!!a.tabReviews}
							onChange={(v) => setAttributes({ tabReviews: v })}
						/>
					</Fragment>
				)}
			</PanelBody>

			<PanelBody title={__("Layout", "skt-blocks")} initialOpen={false}>
				<SelectControl
					label={__("Media Layout", "skt-blocks")}
					value={a.mediaLayout || "left"}
					options={[
						{ label: __("Image left, details right", "skt-blocks"), value: "left" },
						{ label: __("Image right, details left", "skt-blocks"), value: "right" },
						{ label: __("Stacked (image on top)", "skt-blocks"), value: "stacked" },
					]}
					onChange={(v) => setAttributes({ mediaLayout: v })}
				/>
				{a.mediaLayout !== "stacked" && (
					<Fragment>
						<ToggleControl
							label={__("Stack on mobile", "skt-blocks")}
							help={__("Put the image above the details on small screens.", "skt-blocks")}
							checked={a.stackOnMobile !== false}
							onChange={(v) => setAttributes({ stackOnMobile: v })}
						/>
						<DeviceSwitch label={__("Image Width (%)", "skt-blocks")} device={device} setDevice={setDevice} />
						<RangeControl
							label={__("Image Width (%)", "skt-blocks")}
							value={a["imageWidth" + sfx]}
							onChange={(v) => setAttributes({ ["imageWidth" + sfx]: v })}
							min={20}
							max={80}
							allowReset={device !== "desktop"}
							initialPosition={device === "desktop" ? a.imageWidth : undefined}
						/>
					</Fragment>
				)}
				<DeviceSwitch label={__("Gap (px)", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl
					label={__("Gap (px)", "skt-blocks")}
					value={a["columnGap" + sfx]}
					onChange={(v) => setAttributes({ ["columnGap" + sfx]: v })}
					min={0}
					max={100}
					allowReset={device !== "desktop"}
					initialPosition={device === "desktop" ? a.columnGap : undefined}
				/>
				<SelectControl
					label={__("Text Alignment", "skt-blocks")}
					value={a.contentAlign || "left"}
					options={[
						{ label: __("Left", "skt-blocks"), value: "left" },
						{ label: __("Center", "skt-blocks"), value: "center" },
						{ label: __("Right", "skt-blocks"), value: "right" },
					]}
					onChange={(v) => setAttributes({ contentAlign: v })}
				/>
			</PanelBody>

			<PanelBody title={__("Typography", "skt-blocks")} initialOpen={false}>
				<DeviceSwitch label={__("Title Size (px)", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl
					label={__("Title Size (px)", "skt-blocks")}
					value={a["titleSize" + sfx]}
					onChange={(v) => setAttributes({ ["titleSize" + sfx]: v })}
					min={12}
					max={64}
					allowReset
				/>
				<DeviceSwitch label={__("Price Size (px)", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl
					label={__("Price Size (px)", "skt-blocks")}
					value={a["priceSize" + sfx]}
					onChange={(v) => setAttributes({ ["priceSize" + sfx]: v })}
					min={12}
					max={48}
					allowReset
				/>
			</PanelBody>

			<PanelBody title={__("Colors", "skt-blocks")} initialOpen={false}>
				{color(__("Title Color", "skt-blocks"), a.titleColor, (v) => setAttributes({ titleColor: v || "" }))}
				{color(__("Price Color", "skt-blocks"), a.priceColor, (v) => setAttributes({ priceColor: v || "" }))}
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
