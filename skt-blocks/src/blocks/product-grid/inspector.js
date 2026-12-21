import { InspectorControls, ColorPalette } from "@wordpress/block-editor";
import {
	PanelBody,
	RangeControl,
	SelectControl,
	ToggleControl,
	TextControl,
	FormTokenField,
	BaseControl,
} from "@wordpress/components";
import { __ } from "@wordpress/i18n";
import { Fragment } from "@wordpress/element";
import { useSelect } from "@wordpress/data";
import { store as coreStore } from "@wordpress/core-data";
import { useEditorDevice } from "../../utils/skt-device";

/** FormTokenField bound to term IDs for a given product taxonomy. */
function TermTokens({ label, taxonomy, value, onChange }) {
	const terms = useSelect(
		(select) =>
			select(coreStore).getEntityRecords("taxonomy", taxonomy, {
				per_page: -1,
				_fields: "id,name",
			}),
		[taxonomy]
	);
	const list = terms || [];
	const nameById = {};
	const idByName = {};
	list.forEach((t) => {
		nameById[t.id] = t.name;
		idByName[t.name] = t.id;
	});
	const selectedNames = (value || []).map((id) => nameById[id]).filter(Boolean);
	return (
		<FormTokenField
			label={label}
			value={selectedNames}
			suggestions={list.map((t) => t.name)}
			onChange={(tokens) =>
				onChange(tokens.map((t) => idByName[t]).filter((v) => v !== undefined))
			}
			__experimentalExpandOnFocus
		/>
	);
}

const color = (label, value, onChange) => (
	<BaseControl label={label} __nextHasNoMarginBottom>
		<ColorPalette value={value} onChange={onChange} />
	</BaseControl>
);

const WEIGHTS = [
	{ label: "Normal (400)", value: "400" },
	{ label: "Medium (500)", value: "500" },
	{ label: "Semibold (600)", value: "600" },
	{ label: "Bold (700)", value: "700" },
	{ label: "Extra Bold (800)", value: "800" },
];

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
	const colKey = device === "tablet" ? "columnsTablet" : device === "mobile" ? "columnsMobile" : "columns";
	const sfx = device === "tablet" ? "Tablet" : device === "mobile" ? "Mobile" : "";

	return (
		<InspectorControls>
			<PanelBody title={__("Layout", "skt-blocks")} initialOpen={true}>
				<SelectControl
					label={__("Layout", "skt-blocks")}
					value={a.layout || "grid"}
					options={[
						{ label: __("Grid", "skt-blocks"), value: "grid" },
						{ label: __("List", "skt-blocks"), value: "list" },
					]}
					onChange={(v) => setAttributes({ layout: v })}
				/>
				{a.layout !== "list" && (
					<Fragment>
						<DeviceSwitch label={__("Columns", "skt-blocks")} device={device} setDevice={setDevice} />
						<RangeControl
							label={__("Columns", "skt-blocks")}
							value={a[colKey]}
							onChange={(v) => setAttributes({ [colKey]: v })}
							min={1}
							max={6}
							allowReset={device !== "desktop"}
							initialPosition={device === "desktop" ? a.columns : undefined}
						/>
					</Fragment>
				)}
				<RangeControl
					label={__("Number of Products", "skt-blocks")}
					value={a.productsCount}
					onChange={(v) => setAttributes({ productsCount: v || 1 })}
					min={1}
					max={48}
					step={1}
				/>
				<DeviceSwitch label={__("Gap Device", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl
					label={__("Gap (px)", "skt-blocks")}
					value={a["itemGap" + sfx]}
					onChange={(v) => setAttributes({ ["itemGap" + sfx]: v })}
					min={0}
					max={80}
					allowReset={sfx !== ""}
					initialPosition={sfx === "" ? a.itemGap : undefined}
				/>
			</PanelBody>

			<PanelBody title={__("Product Query", "skt-blocks")} initialOpen={false}>
				<SelectControl
					label={__("Order By", "skt-blocks")}
					value={a.orderBy || "date"}
					options={[
						{ label: __("Date", "skt-blocks"), value: "date" },
						{ label: __("Title", "skt-blocks"), value: "title" },
						{ label: __("Price", "skt-blocks"), value: "price" },
						{ label: __("Popularity (sales)", "skt-blocks"), value: "popularity" },
						{ label: __("Average Rating", "skt-blocks"), value: "rating" },
						{ label: __("Menu Order", "skt-blocks"), value: "menu_order" },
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
				<TermTokens
					label={__("Categories", "skt-blocks")}
					taxonomy="product_cat"
					value={a.categories}
					onChange={(ids) => setAttributes({ categories: ids })}
				/>
				<TermTokens
					label={__("Tags", "skt-blocks")}
					taxonomy="product_tag"
					value={a.tags}
					onChange={(ids) => setAttributes({ tags: ids })}
				/>
				<RangeControl
					label={__("Offset (skip products)", "skt-blocks")}
					value={a.offset}
					onChange={(v) => setAttributes({ offset: v || 0 })}
					min={0}
					max={50}
					allowReset
				/>
			</PanelBody>

			<PanelBody title={__("Pagination", "skt-blocks")} initialOpen={false}>
				<SelectControl
					label={__("Type", "skt-blocks")}
					value={a.paginationType || "none"}
					options={[
						{ label: __("None", "skt-blocks"), value: "none" },
						{ label: __("Load More button", "skt-blocks"), value: "loadmore" },
						{ label: __("Numbered pages", "skt-blocks"), value: "numbers" },
					]}
					onChange={(v) => setAttributes({ paginationType: v })}
				/>
				{a.paginationType === "loadmore" && (
					<TextControl
						label={__("Load More Text", "skt-blocks")}
						value={a.loadMoreText}
						onChange={(v) => setAttributes({ loadMoreText: v })}
					/>
				)}
			</PanelBody>

			<PanelBody title={__("Product Elements", "skt-blocks")} initialOpen={false}>
				<ToggleControl
					label={__("Show Image", "skt-blocks")}
					checked={!!a.showImage}
					onChange={(v) => setAttributes({ showImage: v })}
				/>
				<ToggleControl
					label={__("Show Category", "skt-blocks")}
					checked={!!a.showCategory}
					onChange={(v) => setAttributes({ showCategory: v })}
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
					label={__("Show Excerpt", "skt-blocks")}
					checked={!!a.showExcerpt}
					onChange={(v) => setAttributes({ showExcerpt: v })}
				/>
				{a.showExcerpt && (
					<RangeControl
						label={__("Excerpt Length (words)", "skt-blocks")}
						value={a.excerptLength}
						onChange={(v) => setAttributes({ excerptLength: v || 1 })}
						min={1}
						max={60}
					/>
				)}
				<ToggleControl
					label={__("Show Add to Cart", "skt-blocks")}
					checked={!!a.showAddToCart}
					onChange={(v) => setAttributes({ showAddToCart: v })}
				/>
			</PanelBody>

			<PanelBody title={__("Sale Badge", "skt-blocks")} initialOpen={false}>
				<ToggleControl
					label={__("Show Sale Badge", "skt-blocks")}
					checked={!!a.showSaleBadge}
					onChange={(v) => setAttributes({ showSaleBadge: v })}
				/>
				{a.showSaleBadge && (
					<Fragment>
						<TextControl
							label={__("Sale Text", "skt-blocks")}
							value={a.saleText}
							onChange={(v) => setAttributes({ saleText: v })}
						/>
						<SelectControl
							label={__("Badge Position", "skt-blocks")}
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

			{a.showAddToCart && (
				<PanelBody title={__("Cart Text", "skt-blocks")} initialOpen={false}>
					<ToggleControl
						label={__("Use Custom Cart Button Text", "skt-blocks")}
						checked={!!a.useCustomCartText}
						onChange={(v) => setAttributes({ useCustomCartText: v })}
					/>
					{a.useCustomCartText && (
						<Fragment>
							<TextControl
								label={__("Simple Product", "skt-blocks")}
								placeholder={__("Add to cart", "skt-blocks")}
								value={a.cartTextSimple}
								onChange={(v) => setAttributes({ cartTextSimple: v })}
							/>
							<TextControl
								label={__("Variable Product", "skt-blocks")}
								placeholder={__("Select options", "skt-blocks")}
								value={a.cartTextVariable}
								onChange={(v) => setAttributes({ cartTextVariable: v })}
							/>
							<TextControl
								label={__("Grouped Product", "skt-blocks")}
								placeholder={__("View products", "skt-blocks")}
								value={a.cartTextGrouped}
								onChange={(v) => setAttributes({ cartTextGrouped: v })}
							/>
							<TextControl
								label={__("External Product", "skt-blocks")}
								placeholder={__("Buy product", "skt-blocks")}
								value={a.cartTextExternal}
								onChange={(v) => setAttributes({ cartTextExternal: v })}
							/>
							<TextControl
								label={__("Default", "skt-blocks")}
								value={a.cartTextDefault}
								onChange={(v) => setAttributes({ cartTextDefault: v })}
							/>
						</Fragment>
					)}
				</PanelBody>
			)}

			<PanelBody title={__("Typography & Colors", "skt-blocks")} initialOpen={false}>
				<SelectControl
					label={__("Content Alignment", "skt-blocks")}
					value={a.contentAlign || "left"}
					options={[
						{ label: __("Left", "skt-blocks"), value: "left" },
						{ label: __("Center", "skt-blocks"), value: "center" },
						{ label: __("Right", "skt-blocks"), value: "right" },
					]}
					onChange={(v) => setAttributes({ contentAlign: v })}
				/>
				<DeviceSwitch label={__("Title Size Device", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl
					label={__("Title Font Size (px)", "skt-blocks")}
					value={a["titleSize" + sfx]}
					onChange={(v) => setAttributes({ ["titleSize" + sfx]: v })}
					min={10}
					max={48}
					allowReset={sfx !== ""}
					initialPosition={sfx === "" ? a.titleSize : undefined}
				/>
				<SelectControl
					label={__("Title Weight", "skt-blocks")}
					value={a.titleWeight || "600"}
					options={WEIGHTS}
					onChange={(v) => setAttributes({ titleWeight: v })}
				/>
				{color(__("Title Color", "skt-blocks"), a.titleColor, (v) => setAttributes({ titleColor: v }))}
				<DeviceSwitch label={__("Price Size Device", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl
					label={__("Price Font Size (px)", "skt-blocks")}
					value={a["priceSize" + sfx]}
					onChange={(v) => setAttributes({ ["priceSize" + sfx]: v })}
					min={10}
					max={48}
					allowReset={sfx !== ""}
					initialPosition={sfx === "" ? a.priceSize : undefined}
				/>
				{color(__("Price Color", "skt-blocks"), a.priceColor, (v) => setAttributes({ priceColor: v }))}
			</PanelBody>

			<PanelBody title={__("Image", "skt-blocks")} initialOpen={false}>
				<SelectControl
					label={__("Aspect Ratio", "skt-blocks")}
					value={a.imageRatio || "auto"}
					options={[
						{ label: __("Original", "skt-blocks"), value: "auto" },
						{ label: __("Square (1:1)", "skt-blocks"), value: "square" },
						{ label: __("4:3", "skt-blocks"), value: "43" },
						{ label: __("16:9", "skt-blocks"), value: "169" },
						{ label: __("3:4 (portrait)", "skt-blocks"), value: "34" },
					]}
					onChange={(v) => setAttributes({ imageRatio: v })}
				/>
				<ToggleControl
					label={__("Zoom on Hover", "skt-blocks")}
					checked={!!a.imageHoverZoom}
					onChange={(v) => setAttributes({ imageHoverZoom: v })}
				/>
			</PanelBody>

			<PanelBody title={__("Card", "skt-blocks")} initialOpen={false}>
				{color(__("Background", "skt-blocks"), a.cardBg, (v) => setAttributes({ cardBg: v }))}
				<DeviceSwitch label={__("Padding Device", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl
					label={__("Padding (px)", "skt-blocks")}
					value={a["cardPadding" + sfx]}
					onChange={(v) => setAttributes({ ["cardPadding" + sfx]: v })}
					min={0}
					max={60}
					allowReset={sfx !== ""}
					initialPosition={sfx === "" ? a.cardPadding : undefined}
				/>
				<DeviceSwitch label={__("Border Device", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl
					label={__("Border Width (px)", "skt-blocks")}
					value={a["cardBorderWidth" + sfx]}
					onChange={(v) => setAttributes({ ["cardBorderWidth" + sfx]: v })}
					min={0}
					max={12}
					allowReset={sfx !== ""}
					initialPosition={sfx === "" ? a.cardBorderWidth : undefined}
				/>
				{a.cardBorderWidth > 0 &&
					color(__("Border Color", "skt-blocks"), a.cardBorderColor, (v) => setAttributes({ cardBorderColor: v }))}
				<RangeControl
					label={__("Border Radius (px)", "skt-blocks")}
					value={a["cardRadius" + sfx]}
					onChange={(v) => setAttributes({ ["cardRadius" + sfx]: v })}
					min={0}
					max={40}
					allowReset={sfx !== ""}
					initialPosition={sfx === "" ? a.cardRadius : undefined}
				/>
				<ToggleControl
					label={__("Box Shadow", "skt-blocks")}
					checked={!!a.cardShadow}
					onChange={(v) => setAttributes({ cardShadow: v })}
				/>
				<ToggleControl
					label={__("Lift on Hover", "skt-blocks")}
					checked={!!a.cardHoverLift}
					onChange={(v) => setAttributes({ cardHoverLift: v })}
				/>
			</PanelBody>

			<PanelBody title={__("Background", "skt-blocks")} initialOpen={false}>
				{color(__("Block Background", "skt-blocks"), a.blockBg, (v) => setAttributes({ blockBg: v }))}
				<DeviceSwitch label={__("Spacing Device", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl
					label={__("Block Padding (px)", "skt-blocks")}
					value={a["blockPadding" + sfx]}
					onChange={(v) => setAttributes({ ["blockPadding" + sfx]: v })}
					min={0}
					max={120}
					allowReset={sfx !== ""}
					initialPosition={sfx === "" ? a.blockPadding : undefined}
				/>
				<RangeControl
					label={__("Margin Top (px)", "skt-blocks")}
					value={a["blockMarginTop" + sfx]}
					onChange={(v) => setAttributes({ ["blockMarginTop" + sfx]: v })}
					min={0}
					max={160}
					allowReset={sfx !== ""}
					initialPosition={sfx === "" ? a.blockMarginTop : undefined}
				/>
				<RangeControl
					label={__("Margin Bottom (px)", "skt-blocks")}
					value={a["blockMarginBottom" + sfx]}
					onChange={(v) => setAttributes({ ["blockMarginBottom" + sfx]: v })}
					min={0}
					max={160}
					allowReset={sfx !== ""}
					initialPosition={sfx === "" ? a.blockMarginBottom : undefined}
				/>
			</PanelBody>

			<PanelBody title={__("Visibility", "skt-blocks")} initialOpen={false}>
				<ToggleControl label={__("Hide on Desktop", "skt-blocks")} checked={!!a.hideOnDesktop} onChange={(v) => setAttributes({ hideOnDesktop: v })} />
				<ToggleControl label={__("Hide on Tablet", "skt-blocks")} checked={!!a.hideOnTablet} onChange={(v) => setAttributes({ hideOnTablet: v })} />
				<ToggleControl label={__("Hide on Mobile", "skt-blocks")} checked={!!a.hideOnMobile} onChange={(v) => setAttributes({ hideOnMobile: v })} />
				<ToggleControl label={__("Hide for Logged In Users", "skt-blocks")} checked={!!a.hideLoggedIn} onChange={(v) => setAttributes({ hideLoggedIn: v })} />
				<ToggleControl label={__("Hide for Logged Out Users", "skt-blocks")} checked={!!a.hideLoggedOut} onChange={(v) => setAttributes({ hideLoggedOut: v })} />
			</PanelBody>
		</InspectorControls>
	);
}
