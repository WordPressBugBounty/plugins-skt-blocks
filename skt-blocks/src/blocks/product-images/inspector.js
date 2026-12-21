import { InspectorControls } from "@wordpress/block-editor";
import { PanelBody, SelectControl, ToggleControl, RangeControl, Spinner } from "@wordpress/components";
import { __ } from "@wordpress/i18n";
import { Fragment } from "@wordpress/element";
import { useSelect } from "@wordpress/data";
import { store as coreStore } from "@wordpress/core-data";
import { useEditorDevice } from "../../utils/skt-device";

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

			<PanelBody title={__("Gallery", "skt-blocks")} initialOpen={false}>
				<SelectControl
					label={__("Main Image Size", "skt-blocks")}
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
					label={__("Show Thumbnails", "skt-blocks")}
					help={__("Show the product's gallery thumbnails; click one to swap the main image.", "skt-blocks")}
					checked={a.showThumbnails !== false}
					onChange={(v) => setAttributes({ showThumbnails: v })}
				/>
			</PanelBody>

			{a.showThumbnails !== false && (
				<PanelBody title={__("Gallery Layout", "skt-blocks")} initialOpen={false}>
					<SelectControl
						label={__("Thumbnail Position", "skt-blocks")}
						value={a.thumbPosition || "bottom"}
						options={[
							{ label: __("Bottom (below image)", "skt-blocks"), value: "bottom" },
							{ label: __("Top (above image)", "skt-blocks"), value: "top" },
							{ label: __("Left", "skt-blocks"), value: "left" },
							{ label: __("Right", "skt-blocks"), value: "right" },
						]}
						onChange={(v) => setAttributes({ thumbPosition: v })}
					/>
					<DeviceSwitch label={__("Thumbnail Columns", "skt-blocks")} device={device} setDevice={setDevice} />
					<RangeControl
						label={__("Thumbnail Columns", "skt-blocks")}
						value={a["thumbColumns" + sfx]}
						onChange={(v) => setAttributes({ ["thumbColumns" + sfx]: v })}
						min={1}
						max={8}
						allowReset={device !== "desktop"}
						initialPosition={device === "desktop" ? a.thumbColumns : undefined}
					/>
					<RangeControl
						label={__("Gap: image ↔ thumbnails (px)", "skt-blocks")}
						value={a.mainGap}
						onChange={(v) => setAttributes({ mainGap: v })}
						min={0}
						max={60}
						allowReset
					/>
					<RangeControl
						label={__("Gap between thumbnails (px)", "skt-blocks")}
						value={a.thumbGap}
						onChange={(v) => setAttributes({ thumbGap: v })}
						min={0}
						max={40}
						allowReset
					/>
				</PanelBody>
			)}
		</InspectorControls>
	);
}
