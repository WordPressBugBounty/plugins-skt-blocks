import { InspectorControls, ColorPalette } from "@wordpress/block-editor";
import {
	PanelBody,
	SelectControl,
	RangeControl,
	ToggleControl,
	TextControl,
	BaseControl,
} from "@wordpress/components";
import { __ } from "@wordpress/i18n";
import { Fragment } from "@wordpress/element";
import { useEditorDevice } from "../../utils/skt-device";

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
	const isCircle = a.barType === "circle" || a.barType === "semicircle";
	const sfx = device === "tablet" ? "Tablet" : device === "mobile" ? "Mobile" : "";
	const thKey = "thickness" + sfx;
	const sizeKey = "size" + sfx;
	const radKey = "barRadius" + sfx;
	const mwKey = "maxWidth" + sfx;
	const alignKey = "contentAlign" + sfx;

	return (
		<InspectorControls>
			<PanelBody title={__("Content", "skt-blocks")} initialOpen={true}>
				<SelectControl
					label={__("Type", "skt-blocks")}
					value={a.barType || "line"}
					options={[
						{ label: __("Line", "skt-blocks"), value: "line" },
						{ label: __("Circle", "skt-blocks"), value: "circle" },
						{ label: __("Semicircle", "skt-blocks"), value: "semicircle" },
					]}
					onChange={(v) => setAttributes({ barType: v })}
				/>
				<RangeControl
					label={__("Value", "skt-blocks")}
					value={a.value}
					onChange={(v) => setAttributes({ value: v })}
					min={0}
					max={a.maxValue || 100}
					step={1}
					allowReset
				/>
				<RangeControl
					label={__("Max Value", "skt-blocks")}
					help={__("The total the value is out of (e.g. 90 / 100).", "skt-blocks")}
					value={a.maxValue}
					onChange={(v) => setAttributes({ maxValue: v || 100 })}
					min={1}
					max={10000}
					step={1}
					allowReset
				/>
				<ToggleControl
					label={__("Show Label", "skt-blocks")}
					checked={!!a.showLabel}
					onChange={(v) => setAttributes({ showLabel: v })}
				/>
				{a.showLabel && (
					<TextControl
						label={__("Label", "skt-blocks")}
						value={a.label}
						onChange={(v) => setAttributes({ label: v })}
					/>
				)}
				<ToggleControl
					label={__("Show Number", "skt-blocks")}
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
							value={a.numberSuffix}
							onChange={(v) => setAttributes({ numberSuffix: v })}
						/>
						{!isCircle && (
							<SelectControl
								label={__("Number Position", "skt-blocks")}
								value={a.numberPosition || "above"}
								options={[
									{ label: __("Above bar", "skt-blocks"), value: "above" },
									{ label: __("Inside bar", "skt-blocks"), value: "inside" },
									{ label: __("Below bar", "skt-blocks"), value: "below" },
								]}
								onChange={(v) => setAttributes({ numberPosition: v })}
							/>
						)}
					</Fragment>
				)}
			</PanelBody>

			<PanelBody title={__("Size", "skt-blocks")} initialOpen={false}>
				<DeviceSwitch label={__("Responsive size", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl
					label={isCircle ? __("Stroke Width (px)", "skt-blocks") : __("Height (px)", "skt-blocks")}
					value={a[thKey]}
					onChange={(v) => setAttributes({ [thKey]: v })}
					min={2}
					max={80}
					allowReset={device !== "desktop"}
					initialPosition={device === "desktop" ? a.thickness : undefined}
				/>
				{isCircle && (
					<RangeControl
						label={__("Diameter (px)", "skt-blocks")}
						value={a[sizeKey]}
						onChange={(v) => setAttributes({ [sizeKey]: v })}
						min={60}
						max={500}
						allowReset={device !== "desktop"}
						initialPosition={device === "desktop" ? a.size : undefined}
					/>
				)}
				{!isCircle && (
					<RangeControl
						label={__("Border Radius (px)", "skt-blocks")}
						help={__("Empty = fully rounded (pill).", "skt-blocks")}
						value={a[radKey]}
						onChange={(v) => setAttributes({ [radKey]: v })}
						min={0}
						max={50}
						allowReset
					/>
				)}
				<RangeControl
					label={__("Max Width (px)", "skt-blocks")}
					help={__("Empty = full width of the column.", "skt-blocks")}
					value={a[mwKey]}
					onChange={(v) => setAttributes({ [mwKey]: v })}
					min={80}
					max={1200}
					step={10}
					allowReset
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
			</PanelBody>

			<PanelBody title={__("Typography", "skt-blocks")} initialOpen={false}>
				<DeviceSwitch label={__("Font Size Device", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl
					label={__("Label Font Size (px)", "skt-blocks")}
					value={a["labelSize" + sfx]}
					onChange={(v) => setAttributes({ ["labelSize" + sfx]: v })}
					min={8}
					max={48}
					allowReset={sfx !== ""}
					initialPosition={sfx === "" ? a.labelSize : undefined}
				/>
				<SelectControl
					label={__("Label Weight", "skt-blocks")}
					value={a.labelWeight || "600"}
					options={WEIGHTS}
					onChange={(v) => setAttributes({ labelWeight: v })}
				/>
				<RangeControl
					label={__("Number Font Size (px)", "skt-blocks")}
					value={a["numberSize" + sfx]}
					onChange={(v) => setAttributes({ ["numberSize" + sfx]: v })}
					min={8}
					max={72}
					allowReset={sfx !== ""}
					initialPosition={sfx === "" ? a.numberSize : undefined}
				/>
				<SelectControl
					label={__("Number Weight", "skt-blocks")}
					value={a.numberWeight || "600"}
					options={WEIGHTS}
					onChange={(v) => setAttributes({ numberWeight: v })}
				/>
			</PanelBody>

			<PanelBody title={__("Colors", "skt-blocks")} initialOpen={false}>
				{color(__("Bar Color", "skt-blocks"), a.barColor, (v) => setAttributes({ barColor: v }))}
				{color(__("Track Color", "skt-blocks"), a.trackColor, (v) => setAttributes({ trackColor: v }))}
				{color(__("Label Color", "skt-blocks"), a.labelColor, (v) => setAttributes({ labelColor: v }))}
				{color(__("Number Color", "skt-blocks"), a.numberColor, (v) => setAttributes({ numberColor: v }))}
			</PanelBody>

			<PanelBody title={__("Fill Style", "skt-blocks")} initialOpen={false}>
				<ToggleControl
					label={__("Gradient Fill", "skt-blocks")}
					checked={!!a.useGradient}
					onChange={(v) => setAttributes({ useGradient: v })}
				/>
				{a.useGradient && (
					<Fragment>
						{color(__("Gradient Color 2", "skt-blocks"), a.barColor2, (v) => setAttributes({ barColor2: v }))}
						{!isCircle && (
							<RangeControl
								label={__("Gradient Angle", "skt-blocks")}
								value={a.gradientAngle}
								onChange={(v) => setAttributes({ gradientAngle: v })}
								min={0}
								max={360}
								step={5}
								allowReset
							/>
						)}
					</Fragment>
				)}
				{!isCircle && (
					<Fragment>
						<ToggleControl
							label={__("Stripes", "skt-blocks")}
							checked={!!a.stripes}
							onChange={(v) => setAttributes({ stripes: v })}
						/>
						{a.stripes && (
							<ToggleControl
								label={__("Animate Stripes", "skt-blocks")}
								checked={!!a.stripesAnimated}
								onChange={(v) => setAttributes({ stripesAnimated: v })}
							/>
						)}
					</Fragment>
				)}
				{isCircle && (
					<p className="skt-sh-ctrl-label" style={{ opacity: 0.7 }}>
						{__("Stripes & angle apply to the Line type.", "skt-blocks")}
					</p>
				)}
			</PanelBody>

			<PanelBody title={__("Animation", "skt-blocks")} initialOpen={false}>
				<ToggleControl
					label={__("Animate (Count Up)", "skt-blocks")}
					help={__("Animates the bar fill and number on the front end.", "skt-blocks")}
					checked={!!a.countUp}
					onChange={(v) => setAttributes({ countUp: v })}
				/>
				{a.countUp && (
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
							value={a.duration}
							onChange={(v) => setAttributes({ duration: v })}
							min={200}
							max={5000}
							step={100}
							allowReset
						/>
						<SelectControl
							label={__("Easing", "skt-blocks")}
							value={a.easing || "ease-out"}
							options={[
								{ label: __("Ease Out", "skt-blocks"), value: "ease-out" },
								{ label: __("Ease In", "skt-blocks"), value: "ease-in" },
								{ label: __("Ease In-Out", "skt-blocks"), value: "ease-in-out" },
								{ label: __("Ease", "skt-blocks"), value: "ease" },
								{ label: __("Linear", "skt-blocks"), value: "linear" },
							]}
							onChange={(v) => setAttributes({ easing: v })}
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
