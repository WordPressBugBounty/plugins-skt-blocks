import { InspectorControls, ColorPalette } from "@wordpress/block-editor";
import {
	MediaUpload,
	MediaUploadCheck,
} from "@wordpress/block-editor";
import {
	PanelBody,
	SelectControl,
	RangeControl,
	ToggleControl,
	BaseControl,
	Button,
	TextControl,
} from "@wordpress/components";
import { __ } from "@wordpress/i18n";
import { Fragment } from "@wordpress/element";
import { useEditorDevice } from "../../utils/skt-device";

/* Desktop / Tablet / Mobile switcher that drives the REAL editor preview
   device, so the canvas previews live. Uses the shared .skt-device-tabs /
   .skt-device-tab classes (already styled as blue segmented buttons). */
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
	const wKey = "width" + sfx;
	const pKey = "paddingY" + sfx;

	return (
		<InspectorControls>
			{/* ---------------- SETTINGS ---------------- */}
			<PanelBody title={__("Settings", "skt-blocks")} initialOpen={true}>
				<BaseControl label={__("Animation File", "skt-blocks")} __nextHasNoMarginBottom>
					<div style={{ display: "flex", gap: 8, flexWrap: "wrap" }}>
						<MediaUploadCheck>
							<MediaUpload
								onSelect={(m) =>
									setAttributes({
										lottieUrl: m.url,
										lottieId: m.id,
										fileName: m.filename || m.title || "",
									})
								}
								allowedTypes={["application/json"]}
								value={a.lottieId}
								render={({ open }) => (
									<Button variant="secondary" onClick={open}>
										{a.lottieUrl
											? __("Replace File", "skt-blocks")
											: __("Select JSON File", "skt-blocks")}
									</Button>
								)}
							/>
						</MediaUploadCheck>
						{a.lottieUrl && (
							<Button
								variant="link"
								isDestructive
								onClick={() =>
									setAttributes({ lottieUrl: "", lottieId: undefined, fileName: "" })
								}
							>
								{__("Remove", "skt-blocks")}
							</Button>
						)}
					</div>
				</BaseControl>

				<TextControl
					label={__("Lottie URL", "skt-blocks")}
					help={__(
						"Get a JSON URL from LottieFiles: Asset configuration → Click Add → select JSON file → Lottie JSON.",
						"skt-blocks"
					)}
					value={a.lottieUrl}
					onChange={(v) => setAttributes({ lottieUrl: v })}
				/>

				<SelectControl
					label={__("Trigger", "skt-blocks")}
					value={a.trigger || "autoplay"}
					options={[
						{ label: __("On Load (autoplay)", "skt-blocks"), value: "autoplay" },
						{ label: __("On Scroll (in view)", "skt-blocks"), value: "scroll" },
						{ label: __("On Hover", "skt-blocks"), value: "hover" },
						{ label: __("On Click", "skt-blocks"), value: "click" },
					]}
					onChange={(v) => setAttributes({ trigger: v })}
				/>

				<ToggleControl
					label={__("Loop", "skt-blocks")}
					checked={!!a.loop}
					onChange={(v) => setAttributes({ loop: v })}
				/>
				{a.loop && (
					<RangeControl
						label={__("Loop Count (0 = infinite)", "skt-blocks")}
						value={a.loopCount}
						onChange={(v) => setAttributes({ loopCount: v })}
						min={0}
						max={20}
						allowReset
					/>
				)}

				<RangeControl
					label={__("Speed", "skt-blocks")}
					value={a.speed}
					onChange={(v) => setAttributes({ speed: v })}
					min={0.25}
					max={3}
					step={0.25}
					allowReset
				/>

				<SelectControl
					label={__("Direction", "skt-blocks")}
					value={String(a.direction || 1)}
					options={[
						{ label: __("Forward", "skt-blocks"), value: "1" },
						{ label: __("Reverse", "skt-blocks"), value: "-1" },
					]}
					onChange={(v) => setAttributes({ direction: parseInt(v, 10) })}
				/>

				<RangeControl
					label={__("Delay (ms)", "skt-blocks")}
					help={__("Wait before it starts (On Load / On Scroll).", "skt-blocks")}
					value={a.delay}
					onChange={(v) => setAttributes({ delay: v })}
					min={0}
					max={5000}
					step={1}
					allowReset
				/>

				<SelectControl
					label={__("Renderer", "skt-blocks")}
					value={a.renderer || "svg"}
					options={[
						{ label: __("SVG (sharp)", "skt-blocks"), value: "svg" },
						{ label: __("Canvas (heavy animations)", "skt-blocks"), value: "canvas" },
					]}
					onChange={(v) => setAttributes({ renderer: v })}
				/>

				<TextControl
					label={__("Accessibility label (aria-label)", "skt-blocks")}
					value={a.ariaLabel}
					onChange={(v) => setAttributes({ ariaLabel: v })}
				/>
			</PanelBody>

			{/* ---------------- SIZE ---------------- */}
			<PanelBody title={__("Size", "skt-blocks")} initialOpen={false}>
				<DeviceSwitch
					label={__("Width", "skt-blocks")}
					device={device}
					setDevice={setDevice}
				/>
				<RangeControl
					label={__("Width (px)", "skt-blocks")}
					help={__(
						"Empty = full width. Switch device above to preview live.",
						"skt-blocks"
					)}
					value={a[wKey]}
					onChange={(v) => setAttributes({ [wKey]: v })}
					min={20}
					max={1200}
					allowReset={device !== "desktop"}
					initialPosition={device === "desktop" ? a.width : undefined}
				/>
				<RangeControl
					label={__("Max Width (px)", "skt-blocks")}
					value={a.maxWidth}
					onChange={(v) => setAttributes({ maxWidth: v })}
					min={20}
					max={1600}
					allowReset
				/>
				<BaseControl label={__("Background Color", "skt-blocks")} __nextHasNoMarginBottom>
					<ColorPalette
						value={a.backgroundColor}
						onChange={(v) => setAttributes({ backgroundColor: v })}
					/>
				</BaseControl>
				<DeviceSwitch
					label={__("Vertical Padding", "skt-blocks")}
					device={device}
					setDevice={setDevice}
				/>
				<RangeControl
					label={__("Vertical Padding (px)", "skt-blocks")}
					value={a[pKey]}
					onChange={(v) => setAttributes({ [pKey]: v })}
					min={0}
					max={200}
					allowReset={device !== "desktop"}
					initialPosition={device === "desktop" ? a.paddingY : undefined}
				/>
			</PanelBody>

			{/* ---------------- VISIBILITY ---------------- */}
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
					label={__("Hide for Logged In Users", "skt-blocks")}
					checked={!!a.hideLoggedIn}
					onChange={(v) => setAttributes({ hideLoggedIn: v })}
				/>
				<ToggleControl
					label={__("Hide for Logged Out Users", "skt-blocks")}
					checked={!!a.hideLoggedOut}
					onChange={(v) => setAttributes({ hideLoggedOut: v })}
				/>
				<p className="skt-sh-ctrl-label" style={{ marginTop: 8 }}>
					{__("Hidden only on the front end; editor stays visible.", "skt-blocks")}
				</p>
			</PanelBody>
		</InspectorControls>
	);
}
