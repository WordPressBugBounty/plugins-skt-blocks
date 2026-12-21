import { Fragment } from "@wordpress/element";
import { InspectorControls, ColorPalette } from "@wordpress/block-editor";
import {
	PanelBody,
	RangeControl,
	SelectControl,
	ToggleControl,
	TextControl,
	Spinner,
	BaseControl,
} from "@wordpress/components";
import { useSelect } from "@wordpress/data";
import { store as coreStore } from "@wordpress/core-data";
import { decodeEntities } from "@wordpress/html-entities";
import { __ } from "@wordpress/i18n";
import { useEditorDevice, DeviceTabs } from "../../utils/skt-device";

const t = (s) => __(s, "skt-blocks");

const WEIGHTS = [
	{ label: t("Default"), value: "" },
	{ label: "Light (300)", value: "300" },
	{ label: "Normal (400)", value: "400" },
	{ label: "Medium (500)", value: "500" },
	{ label: "Semibold (600)", value: "600" },
	{ label: "Bold (700)", value: "700" },
	{ label: "Extra Bold (800)", value: "800" },
];

/** Colour picker with a label. */
function Color({ label, value, onChange }) {
	return (
		<BaseControl label={label} __nextHasNoMarginBottom>
			<ColorPalette value={value} onChange={(v) => onChange(v || "")} />
		</BaseControl>
	);
}

/** Number slider that can be reset (back to "unset"). */
function Num({ label, value, onChange, min = 0, max = 100, step = 1 }) {
	return (
		<RangeControl
			label={label}
			value={value}
			onChange={(v) => onChange(v === undefined ? undefined : v)}
			min={min}
			max={max}
			step={step}
			allowReset
			resetFallbackValue={undefined}
		/>
	);
}

/** Product list (same pattern as the Product Details block). */
function ProductPicker({ attributes: a, setAttributes }) {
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
	if (!products) return <Spinner />;
	const options = [{ label: t("— Select a product —"), value: 0 }];
	products.forEach((p) => {
		options.push({
			label: decodeEntities((p.title && p.title.rendered) || "#" + p.id),
			value: p.id,
		});
	});
	return (
		<SelectControl
			label={t("Product")}
			value={a.productId || 0}
			options={options}
			onChange={(v) => setAttributes({ productId: parseInt(v, 10) || 0 })}
		/>
	);
}

export default function Inspector(props) {
	const { attributes: a, setAttributes } = props;
	const { device, setDevice } = useEditorDevice();
	const sfx = device === "tablet" ? "Tablet" : device === "mobile" ? "Mobile" : "";
	const set = (k) => (v) => setAttributes({ [k]: v });

	return (
		<InspectorControls>
			<PanelBody title={t("Product")} initialOpen={true}>
				<SelectControl
					label={t("Product Source")}
					value={a.source}
					options={[
						{ label: t("Current product"), value: "current" },
						{ label: t("Select product"), value: "select" },
					]}
					onChange={set("source")}
					help={
						a.source === "current"
							? t("Uses the product of the page/template. The form type (simple, variable, grouped, external) follows the product automatically.")
							: undefined
					}
				/>
				{a.source === "select" && <ProductPicker {...props} />}
				{a.source !== "select" && (
					<SelectControl
						label={t("Preview Product Type (editor only)")}
						value={a.previewType || "auto"}
						options={[
							{ label: t("Auto (latest product)"), value: "auto" },
							{ label: t("Simple product"), value: "simple" },
							{ label: t("Variable product"), value: "variable" },
							{ label: t("Grouped product"), value: "grouped" },
							{ label: t("External / Affiliate product"), value: "external" },
						]}
						onChange={set("previewType")}
						help={t("Only changes what you see while editing, so you can style each form type. On the site the real product decides the form.")}
					/>
				)}
			</PanelBody>

			<PanelBody title={t("Quantity")} initialOpen={false}>
				<ToggleControl
					label={t("Show Quantity")}
					checked={!!a.showQuantity}
					onChange={set("showQuantity")}
				/>
				{a.showQuantity && (
					<SelectControl
						label={t("Quantity Style")}
						value={a.quantityStyle}
						options={[
							{ label: t("Default input"), value: "default" },
							{ label: t("Stepper (− / +)"), value: "stepper" },
						]}
						onChange={set("quantityStyle")}
						help={t("The stepper buttons appear on the front end.")}
					/>
				)}
			</PanelBody>

			<PanelBody title={t("Button Text")} initialOpen={false}>
				<ToggleControl
					label={t("Custom button text")}
					checked={!!a.useCustomText}
					onChange={set("useCustomText")}
				/>
				{a.useCustomText && (
					<Fragment>
						<TextControl label={t("Simple product")} value={a.btnTextSimple} onChange={set("btnTextSimple")} placeholder="Add to cart" />
						<TextControl label={t("Variable product")} value={a.btnTextVariable} onChange={set("btnTextVariable")} placeholder="Add to cart" />
						<TextControl label={t("Grouped product")} value={a.btnTextGrouped} onChange={set("btnTextGrouped")} placeholder="Add to cart" />
						<TextControl label={t("External / Affiliate product")} value={a.btnTextExternal} onChange={set("btnTextExternal")} placeholder="Buy product" />
						<p style={{ fontSize: 12, color: "#757575" }}>
							{t("Leave a field empty to keep WooCommerce's default text for that type.")}
						</p>
					</Fragment>
				)}
			</PanelBody>

			<PanelBody title={t("Layout")} initialOpen={false}>
				<SelectControl
					label={t("Alignment")}
					value={a.align}
					options={[
						{ label: t("Left"), value: "left" },
						{ label: t("Center"), value: "center" },
						{ label: t("Right"), value: "right" },
					]}
					onChange={set("align")}
				/>
				<ToggleControl
					label={t("Full width button")}
					checked={!!a.fullWidthButton}
					onChange={set("fullWidthButton")}
				/>
			</PanelBody>

			<PanelBody title={t("Button Style")} initialOpen={false}>
				<Color label={t("Background")} value={a.btnBg} onChange={set("btnBg")} />
				<Color label={t("Text Color")} value={a.btnColor} onChange={set("btnColor")} />
				<Color label={t("Hover Background")} value={a.btnHoverBg} onChange={set("btnHoverBg")} />
				<Color label={t("Hover Text Color")} value={a.btnHoverColor} onChange={set("btnHoverColor")} />
				<DeviceTabs device={device} setDevice={setDevice}>
					{() => (
						<Num
							label={t("Font Size (px)")}
							value={a["btnFontSize" + sfx]}
							onChange={set("btnFontSize" + sfx)}
							min={8}
							max={48}
						/>
					)}
				</DeviceTabs>
				<SelectControl label={t("Font Weight")} value={a.btnFontWeight} options={WEIGHTS} onChange={set("btnFontWeight")} />
				<DeviceTabs device={device} setDevice={setDevice}>
					{() => (
						<Fragment>
							<Num label={t("Border Radius (px)")} value={a["btnRadius" + sfx]} onChange={set("btnRadius" + sfx)} max={60} />
							<Num label={t("Padding Top/Bottom (px)")} value={a["btnPadV" + sfx]} onChange={set("btnPadV" + sfx)} max={60} />
							<Num label={t("Padding Left/Right (px)")} value={a["btnPadH" + sfx]} onChange={set("btnPadH" + sfx)} max={100} />
						</Fragment>
					)}
				</DeviceTabs>
			</PanelBody>

			<PanelBody title={t("Quantity Style")} initialOpen={false}>
				<Color label={t("Background")} value={a.qtyBg} onChange={set("qtyBg")} />
				<Color label={t("Text Color")} value={a.qtyColor} onChange={set("qtyColor")} />
				<Color label={t("Border Color")} value={a.qtyBorderColor} onChange={set("qtyBorderColor")} />
				<DeviceTabs device={device} setDevice={setDevice}>
					{() => (
						<Fragment>
							<Num label={t("Input Width (px)")} value={a["qtyWidth" + sfx]} onChange={set("qtyWidth" + sfx)} min={40} max={200} />
							<Num label={t("Input Height (px)")} value={a["qtyHeight" + sfx]} onChange={set("qtyHeight" + sfx)} min={20} max={100} />
							<Num label={t("Font Size (px)")} value={a["qtyFontSize" + sfx]} onChange={set("qtyFontSize" + sfx)} min={8} max={40} />
							<Num label={t("Border Radius (px)")} value={a["qtyRadius" + sfx]} onChange={set("qtyRadius" + sfx)} max={40} />
						</Fragment>
					)}
				</DeviceTabs>
			</PanelBody>

			<PanelBody title={t("Variations & Grouped")} initialOpen={false}>
				<Color label={t("Label Color")} value={a.labelColor} onChange={set("labelColor")} />
				<Color label={t("Price Color (variation / grouped)")} value={a.priceColor} onChange={set("priceColor")} />
				<Color label={t("Stock Text Color")} value={a.stockColor} onChange={set("stockColor")} />
				<Color label={t("Dropdown Border Color")} value={a.fieldBorderColor} onChange={set("fieldBorderColor")} />
				<DeviceTabs device={device} setDevice={setDevice}>
					{() => (
						<Fragment>
							<Num label={t("Label Font Size (px)")} value={a["labelFontSize" + sfx]} onChange={set("labelFontSize" + sfx)} min={8} max={32} />
							<Num label={t("Price Font Size (px)")} value={a["priceSize" + sfx]} onChange={set("priceSize" + sfx)} min={8} max={48} />
							<Num label={t("Dropdown Radius (px)")} value={a["fieldRadius" + sfx]} onChange={set("fieldRadius" + sfx)} max={40} />
						</Fragment>
					)}
				</DeviceTabs>
			</PanelBody>

			<PanelBody title={t("Container")} initialOpen={false}>
				<Color label={t("Background")} value={a.blockBg} onChange={set("blockBg")} />
				<DeviceTabs device={device} setDevice={setDevice}>
					{() => (
						<Fragment>
							<Num label={t("Padding (px)")} value={a["blockPadding" + sfx]} onChange={set("blockPadding" + sfx)} max={120} />
							<Num label={t("Margin Top (px)")} value={a["blockMarginTop" + sfx]} onChange={set("blockMarginTop" + sfx)} min={-100} max={200} />
							<Num label={t("Margin Bottom (px)")} value={a["blockMarginBottom" + sfx]} onChange={set("blockMarginBottom" + sfx)} min={-100} max={200} />
							<Num label={t("Border Width (px)")} value={a["borderWidth" + sfx]} onChange={set("borderWidth" + sfx)} max={20} />
							<Num label={t("Border Radius (px)")} value={a["borderRadius" + sfx]} onChange={set("borderRadius" + sfx)} max={80} />
						</Fragment>
					)}
				</DeviceTabs>
				<Color label={t("Border Color")} value={a.borderColor} onChange={set("borderColor")} />
				<ToggleControl label={t("Box Shadow")} checked={!!a.boxShadow} onChange={set("boxShadow")} />
			</PanelBody>

			<PanelBody title={t("Visibility")} initialOpen={false}>
				<ToggleControl label={t("Hide on Desktop")} checked={!!a.hideOnDesktop} onChange={set("hideOnDesktop")} />
				<ToggleControl label={t("Hide on Tablet")} checked={!!a.hideOnTablet} onChange={set("hideOnTablet")} />
				<ToggleControl label={t("Hide on Mobile")} checked={!!a.hideOnMobile} onChange={set("hideOnMobile")} />
				<ToggleControl label={t("Hide for logged-in users")} checked={!!a.hideLoggedIn} onChange={set("hideLoggedIn")} />
				<ToggleControl label={t("Hide for logged-out users")} checked={!!a.hideLoggedOut} onChange={set("hideLoggedOut")} />
			</PanelBody>
		</InspectorControls>
	);
}
