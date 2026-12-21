import { InspectorControls, ColorPalette } from "@wordpress/block-editor";
import { PanelBody, SelectControl, ToggleControl, TextControl, RangeControl, BaseControl, Spinner } from "@wordpress/components";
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

			<PanelBody title={__("Display", "skt-blocks")} initialOpen={false}>
				<SelectControl
					label={__("Display Type", "skt-blocks")}
					value={a.displayType || "stars_count"}
					options={[
						{ label: __("Stars only", "skt-blocks"), value: "stars" },
						{ label: __("Stars + number", "skt-blocks"), value: "stars_number" },
						{ label: __("Stars + review count", "skt-blocks"), value: "stars_count" },
						{ label: __("Number only", "skt-blocks"), value: "number" },
					]}
					onChange={(v) => setAttributes({ displayType: v })}
				/>
				{(a.displayType === "stars_number" || a.displayType === "number") && (
					<SelectControl
						label={__("Number Format", "skt-blocks")}
						value={a.numberFormat || "plain"}
						options={[
							{ label: __("4.5", "skt-blocks"), value: "plain" },
							{ label: __("4.5/5", "skt-blocks"), value: "outof" },
							{ label: __("4.5 out of 5", "skt-blocks"), value: "outof_text" },
						]}
						onChange={(v) => setAttributes({ numberFormat: v })}
					/>
				)}

				{a.displayType === "stars_count" && (
					<Fragment>
						<SelectControl
							label={__("Review Count Format", "skt-blocks")}
							value={a.countFormat || "paren"}
							options={[
								{ label: __("(12)", "skt-blocks"), value: "paren" },
								{ label: __("12 reviews", "skt-blocks"), value: "count_label" },
								{ label: __("Based on 12 reviews", "skt-blocks"), value: "based" },
							]}
							onChange={(v) => setAttributes({ countFormat: v })}
						/>
						{a.countFormat !== "paren" && (
							<Fragment>
								<TextControl
									label={__("Label (singular)", "skt-blocks")}
									value={a.reviewLabelSingular || ""}
									onChange={(v) => setAttributes({ reviewLabelSingular: v })}
									placeholder="review"
								/>
								<TextControl
									label={__("Label (plural)", "skt-blocks")}
									value={a.reviewLabelPlural || ""}
									onChange={(v) => setAttributes({ reviewLabelPlural: v })}
									placeholder="reviews"
								/>
							</Fragment>
						)}
					</Fragment>
				)}
				<SelectControl
					label={__("When there are no reviews", "skt-blocks")}
					value={a.noReviews || "show"}
					options={[
						{ label: __("Show empty stars", "skt-blocks"), value: "show" },
						{ label: __("Show custom text", "skt-blocks"), value: "text" },
						{ label: __("Hide the block", "skt-blocks"), value: "hide" },
					]}
					onChange={(v) => setAttributes({ noReviews: v })}
				/>
				{a.noReviews === "text" && (
					<TextControl
						label={__("No-reviews Text", "skt-blocks")}
						value={a.noReviewsText || ""}
						onChange={(v) => setAttributes({ noReviewsText: v })}
					/>
				)}
			</PanelBody>

			<PanelBody title={__("Prefix / Suffix", "skt-blocks")} initialOpen={false}>
				<ToggleControl
					label={__("Enable Prefix", "skt-blocks")}
					checked={!!a.enablePrefix}
					onChange={(v) => setAttributes({ enablePrefix: v })}
				/>
				{a.enablePrefix && (
					<TextControl
						label={__("Prefix Text", "skt-blocks")}
						value={a.prefixText || ""}
						onChange={(v) => setAttributes({ prefixText: v })}
						placeholder={__("e.g. Rated", "skt-blocks")}
					/>
				)}
				<ToggleControl
					label={__("Enable Suffix", "skt-blocks")}
					checked={!!a.enableSuffix}
					onChange={(v) => setAttributes({ enableSuffix: v })}
				/>
				{a.enableSuffix && (
					<TextControl
						label={__("Suffix Text", "skt-blocks")}
						value={a.suffixText || ""}
						onChange={(v) => setAttributes({ suffixText: v })}
						placeholder={__("e.g. by customers", "skt-blocks")}
					/>
				)}
			</PanelBody>

			<PanelBody title={__("Star Style", "skt-blocks")} initialOpen={false}>
				<SelectControl
					label={__("Star Shape", "skt-blocks")}
					value={a.starShape || "star"}
					options={[
						{ label: __("Star", "skt-blocks"), value: "star" },
						{ label: __("Heart", "skt-blocks"), value: "heart" },
						{ label: __("Thumbs up", "skt-blocks"), value: "thumb" },
						{ label: __("Circle", "skt-blocks"), value: "circle" },
					]}
					onChange={(v) => setAttributes({ starShape: v })}
				/>
				<SelectControl
					label={__("Rating Precision", "skt-blocks")}
					value={a.ratingPrecision || "exact"}
					options={[
						{ label: __("Exact (e.g. 4.3 = 86%)", "skt-blocks"), value: "exact" },
						{ label: __("Round to half star", "skt-blocks"), value: "half" },
						{ label: __("Round to full star", "skt-blocks"), value: "full" },
					]}
					onChange={(v) => setAttributes({ ratingPrecision: v })}
				/>
				{color(__("Filled Star Color", "skt-blocks"), a.starFilledColor, (v) => setAttributes({ starFilledColor: v || "" }))}
				{color(__("Empty Star Color", "skt-blocks"), a.starEmptyColor, (v) => setAttributes({ starEmptyColor: v || "" }))}
				<DeviceSwitch label={__("Star Size (px)", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl
					label={__("Star Size (px)", "skt-blocks")}
					value={a["starSize" + sfx]}
					onChange={(v) => setAttributes({ ["starSize" + sfx]: v })}
					min={10}
					max={60}
					allowReset={device !== "desktop"}
					initialPosition={device === "desktop" ? a.starSize : undefined}
				/>
				<DeviceSwitch label={__("Star Spacing (px)", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl
					label={__("Star Spacing (px)", "skt-blocks")}
					value={a["starSpacing" + sfx]}
					onChange={(v) => setAttributes({ ["starSpacing" + sfx]: v })}
					min={0}
					max={20}
					allowReset={device !== "desktop"}
					initialPosition={device === "desktop" ? a.starSpacing : undefined}
				/>
			</PanelBody>

			<PanelBody title={__("Layout & Text", "skt-blocks")} initialOpen={false}>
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
				<SelectControl
					label={__("Orientation", "skt-blocks")}
					value={a.orientation || "horizontal"}
					options={[
						{ label: __("Horizontal (side by side)", "skt-blocks"), value: "horizontal" },
						{ label: __("Vertical (stacked)", "skt-blocks"), value: "vertical" },
					]}
					onChange={(v) => setAttributes({ orientation: v })}
				/>
				<DeviceSwitch label={__("Gap between items (px)", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl
					label={__("Gap between items (px)", "skt-blocks")}
					value={a["itemGap" + sfx]}
					onChange={(v) => setAttributes({ ["itemGap" + sfx]: v })}
					min={0}
					max={40}
					allowReset={device !== "desktop"}
					initialPosition={device === "desktop" ? a.itemGap : undefined}
				/>
				{color(__("Text Color (number / count)", "skt-blocks"), a.textColor, (v) => setAttributes({ textColor: v || "" }))}
				<DeviceSwitch label={__("Text Size (px)", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl
					label={__("Text Size (px)", "skt-blocks")}
					value={a["textSize" + sfx]}
					onChange={(v) => setAttributes({ ["textSize" + sfx]: v })}
					min={8}
					max={40}
					allowReset
				/>
				<ToggleControl
					label={__("Link to Reviews", "skt-blocks")}
					help={__("Make the rating clickable — jumps to the reviews section.", "skt-blocks")}
					checked={!!a.clickable}
					onChange={(v) => setAttributes({ clickable: v })}
				/>
				{a.clickable && (
					<TextControl
						label={__("Link / Anchor", "skt-blocks")}
						value={a.clickUrl || ""}
						onChange={(v) => setAttributes({ clickUrl: v })}
						placeholder="#reviews"
					/>
				)}
			</PanelBody>

			<PanelBody title={__("Border & Shadow", "skt-blocks")} initialOpen={false}>
				<DeviceSwitch label={__("Border Width (px)", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl
					label={__("Border Width (px)", "skt-blocks")}
					value={a["ratingBorderWidth" + sfx]}
					onChange={(v) => setAttributes({ ["ratingBorderWidth" + sfx]: v })}
					min={0}
					max={20}
					allowReset={device !== "desktop"}
					initialPosition={device === "desktop" ? a.ratingBorderWidth : undefined}
				/>
				{color(__("Border Color", "skt-blocks"), a.ratingBorderColor, (v) => setAttributes({ ratingBorderColor: v || "" }))}
				<DeviceSwitch label={__("Border Radius (px)", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl
					label={__("Border Radius (px)", "skt-blocks")}
					value={a["ratingBorderRadius" + sfx]}
					onChange={(v) => setAttributes({ ["ratingBorderRadius" + sfx]: v })}
					min={0}
					max={60}
					allowReset={device !== "desktop"}
					initialPosition={device === "desktop" ? a.ratingBorderRadius : undefined}
				/>
				<ToggleControl
					label={__("Box Shadow", "skt-blocks")}
					checked={!!a.ratingShadow}
					onChange={(v) => setAttributes({ ratingShadow: v })}
				/>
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
