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

			<PanelBody title={__("Prefix / Suffix", "skt-blocks")} initialOpen={false}>
				<ToggleControl
					label={__("Enable Prefix", "skt-blocks")}
					help={__("Text shown before the price.", "skt-blocks")}
					checked={!!a.enablePrefix}
					onChange={(v) => setAttributes({ enablePrefix: v })}
				/>
				{a.enablePrefix && (
					<TextControl
						label={__("Prefix Text", "skt-blocks")}
						value={a.prefixText || ""}
						onChange={(v) => setAttributes({ prefixText: v })}
						placeholder={__("e.g. From", "skt-blocks")}
					/>
				)}
				<ToggleControl
					label={__("Enable Suffix", "skt-blocks")}
					help={__("Text shown after the price.", "skt-blocks")}
					checked={!!a.enableSuffix}
					onChange={(v) => setAttributes({ enableSuffix: v })}
				/>
				{a.enableSuffix && (
					<TextControl
						label={__("Suffix Text", "skt-blocks")}
						value={a.suffixText || ""}
						onChange={(v) => setAttributes({ suffixText: v })}
						placeholder={__("e.g. /month", "skt-blocks")}
					/>
				)}
				<SelectControl
					label={__("Sale Price Position", "skt-blocks")}
					help={__("When a product is on sale, where the sale (new) price appears.", "skt-blocks")}
					value={a.salePosition || "default"}
					options={[
						{ label: __("Default (old price, then sale)", "skt-blocks"), value: "default" },
						{ label: __("Sale price before old price", "skt-blocks"), value: "before" },
					]}
					onChange={(v) => setAttributes({ salePosition: v })}
				/>
			</PanelBody>

			<PanelBody title={__("Alignment & Colors", "skt-blocks")} initialOpen={false}>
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
				{color(__("Price Color", "skt-blocks"), a.priceColor, (v) => setAttributes({ priceColor: v || "" }))}
				{color(__("Old Price Color (crossed)", "skt-blocks"), a.oldPriceColor, (v) => setAttributes({ oldPriceColor: v || "" }))}
				{color(__("Sale Price Color", "skt-blocks"), a.salePriceColor, (v) => setAttributes({ salePriceColor: v || "" }))}
				{color(__("Prefix Color", "skt-blocks"), a.prefixColor, (v) => setAttributes({ prefixColor: v || "" }))}
				{color(__("Suffix Color", "skt-blocks"), a.suffixColor, (v) => setAttributes({ suffixColor: v || "" }))}
				{color(__("Price Background", "skt-blocks"), a.priceBg, (v) => setAttributes({ priceBg: v || "" }))}
			</PanelBody>

			<PanelBody title={__("Typography", "skt-blocks")} initialOpen={false}>
				<DeviceSwitch label={__("Price Size (px)", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl
					label={__("Price Size (px)", "skt-blocks")}
					value={a["priceSize" + sfx]}
					onChange={(v) => setAttributes({ ["priceSize" + sfx]: v })}
					min={10}
					max={72}
					allowReset
				/>
				<DeviceSwitch label={__("Sale Price Size (px)", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl
					label={__("Sale Price Size (px)", "skt-blocks")}
					help={__("Size of the sale (new) price. Leave empty to match the price size.", "skt-blocks")}
					value={a["salePriceSize" + sfx]}
					onChange={(v) => setAttributes({ ["salePriceSize" + sfx]: v })}
					min={10}
					max={72}
					allowReset
				/>
				<SelectControl
					label={__("Font Weight", "skt-blocks")}
					value={a.fontWeight || ""}
					options={[
						{ label: __("Default", "skt-blocks"), value: "" },
						{ label: __("Normal (400)", "skt-blocks"), value: "400" },
						{ label: __("Medium (500)", "skt-blocks"), value: "500" },
						{ label: __("Semi-bold (600)", "skt-blocks"), value: "600" },
						{ label: __("Bold (700)", "skt-blocks"), value: "700" },
						{ label: __("Extra-bold (800)", "skt-blocks"), value: "800" },
					]}
					onChange={(v) => setAttributes({ fontWeight: v })}
				/>
			</PanelBody>

			<PanelBody title={__("Border & Shadow", "skt-blocks")} initialOpen={false}>
				<DeviceSwitch label={__("Border Width (px)", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl
					label={__("Border Width (px)", "skt-blocks")}
					value={a["priceBorderWidth" + sfx]}
					onChange={(v) => setAttributes({ ["priceBorderWidth" + sfx]: v })}
					min={0}
					max={20}
					allowReset={device !== "desktop"}
					initialPosition={device === "desktop" ? a.priceBorderWidth : undefined}
				/>
				{color(__("Border Color", "skt-blocks"), a.priceBorderColor, (v) => setAttributes({ priceBorderColor: v || "" }))}
				<DeviceSwitch label={__("Border Radius (px)", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl
					label={__("Border Radius (px)", "skt-blocks")}
					value={a["priceBorderRadius" + sfx]}
					onChange={(v) => setAttributes({ ["priceBorderRadius" + sfx]: v })}
					min={0}
					max={60}
					allowReset={device !== "desktop"}
					initialPosition={device === "desktop" ? a.priceBorderRadius : undefined}
				/>
				<ToggleControl
					label={__("Box Shadow", "skt-blocks")}
					checked={!!a.priceShadow}
					onChange={(v) => setAttributes({ priceShadow: v })}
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
