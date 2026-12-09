import { InspectorControls, ColorPalette } from "@wordpress/block-editor";
import {
	PanelBody,
	RangeControl,
	SelectControl,
	BaseControl,
	ToggleControl,
	TextControl,
	TextareaControl,
} from "@wordpress/components";
import { __ } from "@wordpress/i18n";
import { Fragment } from "@wordpress/element";
import { useEditorDevice } from "../../utils/skt-device";
import { starCount } from "./utils";
import { SHAPE_OPTIONS } from "./shapes";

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
	const sfx = device === "tablet" ? "Tablet" : device === "mobile" ? "Mobile" : "";
	const sizeKey = "starSize" + sfx;
	const alignKey = "contentAlign" + sfx;
	const tsizeKey = "textSize" + sfx;
	const padKey = "boxPadding" + sfx;
	const bwKey = "borderWidth" + sfx;
	const bradKey = "boxRadius" + sfx;
	const mtKey = "marginTop" + sfx;
	const mbKey = "marginBottom" + sfx;
	const anyBorder =
		(a.borderWidth || 0) > 0 || (a.borderWidthTablet || 0) > 0 || (a.borderWidthMobile || 0) > 0;
	const scale = starCount(a);

	return (
		<InspectorControls>
			<PanelBody title={__("Rating", "skt-blocks")} initialOpen={true}>
				<SelectControl
					label={__("Icon Shape", "skt-blocks")}
					value={a.iconShape || "star"}
					options={SHAPE_OPTIONS}
					onChange={(v) => setAttributes({ iconShape: v })}
				/>
				{a.iconShape === "custom" && (
					<Fragment>
						<TextareaControl
							label={__("Custom SVG Path (d)", "skt-blocks")}
							help={__("Paste the path's d value. Use the viewBox below to match it.", "skt-blocks")}
							value={a.customPath}
							onChange={(v) => setAttributes({ customPath: v })}
						/>
						<TextControl
							label={__("Custom viewBox", "skt-blocks")}
							value={a.customViewBox}
							onChange={(v) => setAttributes({ customViewBox: v })}
						/>
					</Fragment>
				)}
				<RangeControl
					label={__("Number of Stars (Scale)", "skt-blocks")}
					value={scale}
					onChange={(v) => setAttributes({ scale: v || 5 })}
					min={1}
					max={10}
					step={1}
				/>
				<RangeControl
					label={__("Rating", "skt-blocks")}
					help={__("Half stars allowed, e.g. 4.5.", "skt-blocks")}
					value={a.rating}
					onChange={(v) => setAttributes({ rating: v })}
					min={0}
					max={scale}
					step={0.1}
				/>
			</PanelBody>

			<PanelBody title={__("Link & Tooltip", "skt-blocks")} initialOpen={false}>
				<TextControl
					label={__("Link URL", "skt-blocks")}
					type="url"
					placeholder="https://"
					value={a.linkUrl}
					onChange={(v) => setAttributes({ linkUrl: v })}
				/>
				{a.linkUrl && (
					<ToggleControl
						label={__("Open in New Tab", "skt-blocks")}
						checked={!!a.linkNewTab}
						onChange={(v) => setAttributes({ linkNewTab: v })}
					/>
				)}
				<ToggleControl
					label={__("Show Tooltip on Hover", "skt-blocks")}
					help={__('Shows "rating / scale" on hover.', "skt-blocks")}
					checked={!!a.showTooltip}
					onChange={(v) => setAttributes({ showTooltip: v })}
				/>
			</PanelBody>

			<PanelBody title={__("Text & Number", "skt-blocks")} initialOpen={false}>
				<TextControl
					label={__("Text Before Stars", "skt-blocks")}
					value={a.textBefore}
					onChange={(v) => setAttributes({ textBefore: v })}
				/>
				<TextControl
					label={__("Text After Stars", "skt-blocks")}
					value={a.textAfter}
					onChange={(v) => setAttributes({ textAfter: v })}
				/>
				<ToggleControl
					label={__("Show Rating Number", "skt-blocks")}
					checked={!!a.showNumber}
					onChange={(v) => setAttributes({ showNumber: v })}
				/>
				{a.showNumber && (
					<Fragment>
						<TextControl
							label={__("Number Prefix", "skt-blocks")}
							value={a.numberPrefix}
							onChange={(v) => setAttributes({ numberPrefix: v })}
						/>
						<TextControl
							label={__("Number Suffix", "skt-blocks")}
							help={__('e.g. "/5" or " out of 5".', "skt-blocks")}
							value={a.numberSuffix}
							onChange={(v) => setAttributes({ numberSuffix: v })}
						/>
					</Fragment>
				)}
				<ToggleControl
					label={__("Show Review Count", "skt-blocks")}
					checked={!!a.showReviewCount}
					onChange={(v) => setAttributes({ showReviewCount: v })}
				/>
				{a.showReviewCount && (
					<Fragment>
						<RangeControl
							label={__("Review Count", "skt-blocks")}
							value={a.reviewCount}
							onChange={(v) => setAttributes({ reviewCount: v || 0 })}
							min={0}
							max={100000}
							step={1}
							allowReset
						/>
						<TextControl
							label={__("Review Word", "skt-blocks")}
							help={__('Shows as "(128 reviews)".', "skt-blocks")}
							value={a.reviewText}
							onChange={(v) => setAttributes({ reviewText: v })}
						/>
					</Fragment>
				)}
			</PanelBody>

			<PanelBody title={__("Typography", "skt-blocks")} initialOpen={false}>
				<DeviceSwitch label={__("Text Size Device", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl
					label={__("Text Size (px)", "skt-blocks")}
					value={a[tsizeKey]}
					onChange={(v) => setAttributes({ [tsizeKey]: v })}
					min={8}
					max={60}
					allowReset={sfx !== ""}
					initialPosition={sfx === "" ? a.textSize : undefined}
				/>
				<SelectControl
					label={__("Text Weight", "skt-blocks")}
					value={a.textWeight || "400"}
					options={WEIGHTS}
					onChange={(v) => setAttributes({ textWeight: v })}
				/>
				{color(__("Text Color", "skt-blocks"), a.textColor, (v) => setAttributes({ textColor: v }))}
				<RangeControl
					label={__("Gap (stars ↔ text)", "skt-blocks")}
					value={a.textGap}
					onChange={(v) => setAttributes({ textGap: v })}
					min={0}
					max={40}
					allowReset
				/>
			</PanelBody>

			<PanelBody title={__("Size & Alignment", "skt-blocks")} initialOpen={false}>
				<DeviceSwitch label={__("Device", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl
					label={__("Star Size (px)", "skt-blocks")}
					value={a[sizeKey]}
					onChange={(v) => setAttributes({ [sizeKey]: v })}
					min={10}
					max={120}
					allowReset={sfx !== ""}
					initialPosition={sfx === "" ? a.starSize : undefined}
				/>
				<SelectControl
					label={__("Alignment", "skt-blocks")}
					value={a[alignKey] || (sfx ? a.contentAlign : "") || "left"}
					options={[
						{ label: __("Left", "skt-blocks"), value: "left" },
						{ label: __("Center", "skt-blocks"), value: "center" },
						{ label: __("Right", "skt-blocks"), value: "right" },
					]}
					onChange={(v) => setAttributes({ [alignKey]: v })}
				/>
				<RangeControl
					label={__("Space Between Stars (px)", "skt-blocks")}
					value={a.starGap}
					onChange={(v) => setAttributes({ starGap: v })}
					min={0}
					max={40}
					allowReset
				/>
			</PanelBody>

			<PanelBody title={__("Colors", "skt-blocks")} initialOpen={false}>
				{color(__("Star Color", "skt-blocks"), a.starColor, (v) => setAttributes({ starColor: v }))}
				<ToggleControl
					label={__("Gradient Fill", "skt-blocks")}
					checked={!!a.useGradient}
					onChange={(v) => setAttributes({ useGradient: v })}
				/>
				{a.useGradient && (
					<Fragment>
						{color(__("Gradient Color 2", "skt-blocks"), a.starColor2, (v) => setAttributes({ starColor2: v }))}
						<RangeControl
							label={__("Gradient Angle", "skt-blocks")}
							value={a.gradientAngle}
							onChange={(v) => setAttributes({ gradientAngle: v })}
							min={0}
							max={360}
							step={5}
							allowReset
						/>
					</Fragment>
				)}
				{color(__("Empty Star Color", "skt-blocks"), a.emptyColor, (v) => setAttributes({ emptyColor: v }))}
				<ToggleControl
					label={__("Empty Star Outline Style", "skt-blocks")}
					help={__("Show empty stars as outline instead of solid.", "skt-blocks")}
					checked={!!a.emptyOutline}
					onChange={(v) => setAttributes({ emptyOutline: v })}
				/>
				<ToggleControl
					label={__("Drop Shadow", "skt-blocks")}
					checked={!!a.shadowEnable}
					onChange={(v) => setAttributes({ shadowEnable: v })}
				/>
				{a.shadowEnable && (
					<Fragment>
						{color(__("Shadow Color", "skt-blocks"), a.shadowColor, (v) => setAttributes({ shadowColor: v }))}
						<RangeControl
							label={__("Shadow Blur", "skt-blocks")}
							value={a.shadowBlur}
							onChange={(v) => setAttributes({ shadowBlur: v })}
							min={0}
							max={40}
							allowReset
						/>
						<RangeControl
							label={__("Shadow X", "skt-blocks")}
							value={a.shadowX}
							onChange={(v) => setAttributes({ shadowX: v })}
							min={-30}
							max={30}
							allowReset
						/>
						<RangeControl
							label={__("Shadow Y", "skt-blocks")}
							value={a.shadowY}
							onChange={(v) => setAttributes({ shadowY: v })}
							min={-30}
							max={30}
							allowReset
						/>
					</Fragment>
				)}
			</PanelBody>

			<PanelBody title={__("Box / Card", "skt-blocks")} initialOpen={false}>
				{color(__("Background", "skt-blocks"), a.boxBg, (v) => setAttributes({ boxBg: v }))}
				<DeviceSwitch label={__("Device", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl
					label={__("Padding (px)", "skt-blocks")}
					value={a[padKey]}
					onChange={(v) => setAttributes({ [padKey]: v })}
					min={0}
					max={80}
					allowReset={sfx !== ""}
					initialPosition={sfx === "" ? a.boxPadding : undefined}
				/>
				<RangeControl
					label={__("Border Width (px)", "skt-blocks")}
					value={a[bwKey]}
					onChange={(v) => setAttributes({ [bwKey]: v })}
					min={0}
					max={20}
					allowReset={sfx !== ""}
					initialPosition={sfx === "" ? a.borderWidth : undefined}
				/>
				{anyBorder && (
					<Fragment>
						<SelectControl
							label={__("Border Style", "skt-blocks")}
							value={a.borderStyle || "solid"}
							options={[
								{ label: __("Solid", "skt-blocks"), value: "solid" },
								{ label: __("Dashed", "skt-blocks"), value: "dashed" },
								{ label: __("Dotted", "skt-blocks"), value: "dotted" },
								{ label: __("Double", "skt-blocks"), value: "double" },
							]}
							onChange={(v) => setAttributes({ borderStyle: v })}
						/>
						{color(__("Border Color", "skt-blocks"), a.borderColor, (v) => setAttributes({ borderColor: v }))}
					</Fragment>
				)}
				<RangeControl
					label={__("Border Radius (px)", "skt-blocks")}
					value={a[bradKey]}
					onChange={(v) => setAttributes({ [bradKey]: v })}
					min={0}
					max={60}
					allowReset={sfx !== ""}
					initialPosition={sfx === "" ? a.boxRadius : undefined}
				/>
				<RangeControl
					label={__("Margin Top (px)", "skt-blocks")}
					value={a[mtKey]}
					onChange={(v) => setAttributes({ [mtKey]: v })}
					min={0}
					max={120}
					allowReset={sfx !== ""}
					initialPosition={sfx === "" ? a.marginTop : undefined}
				/>
				<RangeControl
					label={__("Margin Bottom (px)", "skt-blocks")}
					value={a[mbKey]}
					onChange={(v) => setAttributes({ [mbKey]: v })}
					min={0}
					max={120}
					allowReset={sfx !== ""}
					initialPosition={sfx === "" ? a.marginBottom : undefined}
				/>
			</PanelBody>

			<PanelBody title={__("Animation", "skt-blocks")} initialOpen={false}>
				<ToggleControl
					label={__("Fill on view (animate)", "skt-blocks")}
					help={__("Stars fill up on the front end.", "skt-blocks")}
					checked={!!a.animate}
					onChange={(v) => setAttributes({ animate: v })}
				/>
				{a.animate && (
					<Fragment>
						<SelectControl
							label={__("Trigger", "skt-blocks")}
							value={a.animTrigger || "scroll"}
							options={[
								{ label: __("On scroll into view", "skt-blocks"), value: "scroll" },
								{ label: __("On page load", "skt-blocks"), value: "load" },
							]}
							onChange={(v) => setAttributes({ animTrigger: v })}
						/>
						<RangeControl
							label={__("Duration (ms)", "skt-blocks")}
							value={a.animDuration}
							onChange={(v) => setAttributes({ animDuration: v })}
							min={200}
							max={4000}
							step={100}
							allowReset
						/>
						<SelectControl
							label={__("Easing", "skt-blocks")}
							value={a.animEasing || "ease-out"}
							options={[
								{ label: __("Ease Out", "skt-blocks"), value: "ease-out" },
								{ label: __("Ease In", "skt-blocks"), value: "ease-in" },
								{ label: __("Ease In-Out", "skt-blocks"), value: "ease-in-out" },
								{ label: __("Ease", "skt-blocks"), value: "ease" },
								{ label: __("Linear", "skt-blocks"), value: "linear" },
							]}
							onChange={(v) => setAttributes({ animEasing: v })}
						/>
					</Fragment>
				)}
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
