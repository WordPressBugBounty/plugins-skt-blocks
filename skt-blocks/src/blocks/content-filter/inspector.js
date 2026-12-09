import { InspectorControls, ColorPalette } from "@wordpress/block-editor";
import {
	PanelBody,
	SelectControl,
	ToggleControl,
	TextControl,
	RangeControl,
	Button,
	BaseControl,
} from "@wordpress/components";
import { __ } from "@wordpress/i18n";
import { Fragment } from "@wordpress/element";
import { cfId } from "./utils";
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

const colorRow = (label, value, onChange) => (
	<BaseControl label={label} __nextHasNoMarginBottom>
		<ColorPalette value={value} onChange={onChange} />
	</BaseControl>
);

export default function Inspector({ attributes: a, setAttributes }) {
	const { device, setDevice } = useEditorDevice();
	const bsfx = device === "tablet" ? "Tablet" : device === "mobile" ? "Mobile" : "";
	const groups = a.groups || [];

	const updateGroup = (gi, patch) =>
		setAttributes({ groups: groups.map((g, i) => (i === gi ? { ...g, ...patch } : g)) });
	const removeGroup = (gi) =>
		setAttributes({ groups: groups.filter((_, i) => i !== gi) });
	const addGroup = () =>
		setAttributes({
			groups: [
				...groups,
				{
					id: cfId("g"),
					name: __("Category", "skt-blocks"),
					multiple: false,
					options: [{ id: cfId("o"), label: __("Option 1", "skt-blocks") }],
				},
			],
		});
	const updateOption = (gi, oi, label) =>
		updateGroup(gi, {
			options: groups[gi].options.map((o, i) => (i === oi ? { ...o, label } : o)),
		});
	const removeOption = (gi, oi) =>
		updateGroup(gi, { options: groups[gi].options.filter((_, i) => i !== oi) });
	const addOption = (gi) =>
		updateGroup(gi, {
			options: [...groups[gi].options, { id: cfId("o"), label: __("New option", "skt-blocks") }],
		});

	// Columns for the active device.
	const colKey = device === "tablet" ? "columnsTablet" : device === "mobile" ? "columnsMobile" : "columns";

	return (
		<InspectorControls>
			{/* ---------- FILTER LOGIC ---------- */}
			<PanelBody title={__("Filter Logic", "skt-blocks")} initialOpen={true}>
				<SelectControl
					label={__("Match Type", "skt-blocks")}
					value={a.matchType || "any"}
					options={[
						{ label: __("Match any filter", "skt-blocks"), value: "any" },
						{ label: __("Match all filters", "skt-blocks"), value: "all" },
					]}
					onChange={(v) => setAttributes({ matchType: v })}
				/>
				<SelectControl
					label={__("Initial State", "skt-blocks")}
					value={a.initialState || "all"}
					options={[
						{ label: __("Show all at first", "skt-blocks"), value: "all" },
						{ label: __("Start empty", "skt-blocks"), value: "none" },
					]}
					onChange={(v) => setAttributes({ initialState: v })}
				/>
				<ToggleControl
					label={__('Show an "All" button per category', "skt-blocks")}
					checked={!!a.showAllButton}
					onChange={(v) => setAttributes({ showAllButton: v })}
				/>
				{a.showAllButton && (
					<TextControl
						label={__('"All" button label', "skt-blocks")}
						value={a.allButtonLabel}
						onChange={(v) => setAttributes({ allButtonLabel: v })}
					/>
				)}
			</PanelBody>

			{/* ---------- FILTER CATEGORIES ---------- */}
			<PanelBody title={__("Filter Categories", "skt-blocks")} initialOpen={false}>
				{groups.map((g, gi) => (
					<div
						key={g.id}
						style={{ border: "1px solid #e0e0e0", borderRadius: 4, padding: 10, marginBottom: 12 }}
					>
						<TextControl
							label={__("Category Name", "skt-blocks")}
							value={g.name}
							onChange={(v) => updateGroup(gi, { name: v })}
						/>
						<ToggleControl
							label={__("Allow multiple selections", "skt-blocks")}
							checked={!!g.multiple}
							onChange={(v) => updateGroup(gi, { multiple: v })}
						/>
						<BaseControl label={__("Filter Options", "skt-blocks")} __nextHasNoMarginBottom>
							{g.options.map((o, oi) => (
								<div key={o.id} style={{ display: "flex", gap: 4, alignItems: "flex-end", marginBottom: 4 }}>
									<div style={{ flex: 1 }}>
										<TextControl value={o.label} onChange={(v) => updateOption(gi, oi, v)} __nextHasNoMarginBottom />
									</div>
									<Button isDestructive variant="tertiary" onClick={() => removeOption(gi, oi)} icon="trash" label={__("Remove option", "skt-blocks")} />
								</div>
							))}
							<Button variant="secondary" onClick={() => addOption(gi)} style={{ marginTop: 4 }}>
								{__("+ Add Option", "skt-blocks")}
							</Button>
						</BaseControl>
						<Button isDestructive variant="link" onClick={() => removeGroup(gi)} style={{ marginTop: 8 }}>
							{__("Remove Category", "skt-blocks")}
						</Button>
					</div>
				))}
				<Button variant="primary" onClick={addGroup}>
					{__("+ Add Category", "skt-blocks")}
				</Button>
			</PanelBody>

			{/* ---------- LAYOUT ---------- */}
			<PanelBody title={__("Layout", "skt-blocks")} initialOpen={false}>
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
				<RangeControl
					label={__("Gap Between Items (px)", "skt-blocks")}
					value={a.itemGap}
					onChange={(v) => setAttributes({ itemGap: v })}
					min={0}
					max={80}
					allowReset
				/>
			</PanelBody>

			{/* ---------- FILTER BUTTON STYLE ---------- */}
			<PanelBody title={__("Filter Buttons", "skt-blocks")} initialOpen={false}>
				<SelectControl
					label={__("Alignment", "skt-blocks")}
					value={a.filterAlign || "left"}
					options={[
						{ label: __("Left", "skt-blocks"), value: "left" },
						{ label: __("Center", "skt-blocks"), value: "center" },
						{ label: __("Right", "skt-blocks"), value: "right" },
					]}
					onChange={(v) => setAttributes({ filterAlign: v })}
				/>
				{colorRow(__("Text Color", "skt-blocks"), a.btnColor, (v) => setAttributes({ btnColor: v }))}
				{colorRow(__("Background", "skt-blocks"), a.btnBg, (v) => setAttributes({ btnBg: v }))}
				{colorRow(__("Active Text Color", "skt-blocks"), a.btnActiveColor, (v) => setAttributes({ btnActiveColor: v }))}
				{colorRow(__("Active Background", "skt-blocks"), a.btnActiveBg, (v) => setAttributes({ btnActiveBg: v }))}
				{colorRow(__("Border Color", "skt-blocks"), a.btnBorderColor, (v) => setAttributes({ btnBorderColor: v }))}
				<DeviceSwitch label={__("Device", "skt-blocks")} device={device} setDevice={setDevice} />
				<RangeControl label={__("Border Width (px)", "skt-blocks")} value={a["btnBorderWidth" + bsfx]} onChange={(v) => setAttributes({ ["btnBorderWidth" + bsfx]: v })} min={0} max={8} allowReset={bsfx !== ""} initialPosition={bsfx === "" ? a.btnBorderWidth : undefined} />
				<RangeControl label={__("Border Radius (px)", "skt-blocks")} value={a["btnRadius" + bsfx]} onChange={(v) => setAttributes({ ["btnRadius" + bsfx]: v })} min={0} max={50} allowReset={bsfx !== ""} initialPosition={bsfx === "" ? a.btnRadius : undefined} />
				<RangeControl label={__("Padding Horizontal (px)", "skt-blocks")} value={a["btnPaddingX" + bsfx]} onChange={(v) => setAttributes({ ["btnPaddingX" + bsfx]: v })} min={0} max={60} allowReset={bsfx !== ""} initialPosition={bsfx === "" ? a.btnPaddingX : undefined} />
				<RangeControl label={__("Padding Vertical (px)", "skt-blocks")} value={a["btnPaddingY" + bsfx]} onChange={(v) => setAttributes({ ["btnPaddingY" + bsfx]: v })} min={0} max={40} allowReset={bsfx !== ""} initialPosition={bsfx === "" ? a.btnPaddingY : undefined} />
				<RangeControl label={__("Gap Between Buttons (px)", "skt-blocks")} value={a["btnGap" + bsfx]} onChange={(v) => setAttributes({ ["btnGap" + bsfx]: v })} min={0} max={40} allowReset={bsfx !== ""} initialPosition={bsfx === "" ? a.btnGap : undefined} />
				<RangeControl label={__("Font Size (px)", "skt-blocks")} value={a["btnFontSize" + bsfx]} onChange={(v) => setAttributes({ ["btnFontSize" + bsfx]: v })} min={8} max={40} allowReset={bsfx !== ""} initialPosition={bsfx === "" ? a.btnFontSize : undefined} />
			</PanelBody>

			{/* ---------- ANIMATION ---------- */}
			<PanelBody title={__("Animation", "skt-blocks")} initialOpen={false}>
				<SelectControl
					label={__("Animation", "skt-blocks")}
					value={a.animation || "fade"}
					options={[
						{ label: __("None", "skt-blocks"), value: "none" },
						{ label: __("Fade", "skt-blocks"), value: "fade" },
						{ label: __("Slide Up", "skt-blocks"), value: "slide-up" },
						{ label: __("Slide Down", "skt-blocks"), value: "slide-down" },
						{ label: __("Zoom", "skt-blocks"), value: "zoom" },
					]}
					onChange={(v) => setAttributes({ animation: v })}
					help={__("Plays on items when a filter changes (front end).", "skt-blocks")}
				/>
				{(a.animation || "fade") !== "none" && (
					<RangeControl
						label={__("Animation Speed (ms)", "skt-blocks")}
						value={a.animationSpeed}
						onChange={(v) => setAttributes({ animationSpeed: v })}
						min={100}
						max={2000}
						step={50}
						allowReset
					/>
				)}
			</PanelBody>
		
			{/* ---------- VISIBILITY ---------- */}
			<PanelBody title={__("Visibility", "skt-blocks")} initialOpen={false}>
				<ToggleControl label={__("Hide on Desktop", "skt-blocks")} checked={!!a.hideOnDesktop} onChange={(v) => setAttributes({ hideOnDesktop: v })} />
				<ToggleControl label={__("Hide on Tablet", "skt-blocks")} checked={!!a.hideOnTablet} onChange={(v) => setAttributes({ hideOnTablet: v })} />
				<ToggleControl label={__("Hide on Mobile", "skt-blocks")} checked={!!a.hideOnMobile} onChange={(v) => setAttributes({ hideOnMobile: v })} />
				<ToggleControl label={__("Hide for Logged In Users", "skt-blocks")} checked={!!a.hideLoggedIn} onChange={(v) => setAttributes({ hideLoggedIn: v })} />
				<ToggleControl label={__("Hide for Logged Out Users", "skt-blocks")} checked={!!a.hideLoggedOut} onChange={(v) => setAttributes({ hideLoggedOut: v })} />
				<p className="skt-sh-ctrl-label" style={{ marginTop: 8 }}>
					{__("Hidden only on the front end; editor stays visible.", "skt-blocks")}
				</p>
			</PanelBody>
		</InspectorControls>
	);
}
