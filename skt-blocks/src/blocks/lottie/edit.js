import { Fragment, useEffect, useRef } from "@wordpress/element";
import {
	useBlockProps,
	MediaUpload,
	MediaUploadCheck,
} from "@wordpress/block-editor";
import { Placeholder, Button, TextControl } from "@wordpress/components";
import { __ } from "@wordpress/i18n";
import lottie from "lottie-web";

import Inspector from "./inspector";
import { getLottieClassNames, getLottieEditorCSS, num } from "./utils";
import { useEditorDevice } from "../../utils/skt-device";

export default function Edit(props) {
	const { attributes: a, setAttributes, clientId } = props;
	const { device } = useEditorDevice();
	const containerRef = useRef(null);
	const animRef = useRef(null);

	useEffect(() => {
		if (!a.uniqueId) setAttributes({ uniqueId: clientId.slice(0, 8) });
		// eslint-disable-next-line react-hooks/exhaustive-deps
	}, []);

	// (Re)load the animation whenever the source or key options change.
	useEffect(() => {
		if (!containerRef.current || !a.lottieUrl) return;
		// Tear down any previous instance first.
		if (animRef.current) {
			animRef.current.destroy();
			animRef.current = null;
		}
		let anim;
		try {
			const count = num(a.loopCount) || 0;
			anim = lottie.loadAnimation({
				container: containerRef.current,
				renderer: a.renderer === "canvas" ? "canvas" : "svg",
				loop: count > 0 ? count : !!a.loop,
				autoplay: true, // editor always previews playing
				path: a.lottieUrl,
			});
			anim.setSpeed(num(a.speed) || 1);
			anim.setDirection(num(a.direction) || 1);
			animRef.current = anim;
		} catch (e) {
			// ignore bad JSON in the editor; placeholder/notice covers it
		}
		return () => {
			if (anim) anim.destroy();
			animRef.current = null;
		};
	}, [
		a.lottieUrl,
		a.renderer,
		a.loop,
		a.loopCount,
		a.speed,
		a.direction,
	]);

	const blockProps = useBlockProps({ className: getLottieClassNames(a) });
	const css = getLottieEditorCSS(a, device);

	const onSelect = (media) =>
		setAttributes({
			lottieUrl: media.url,
			lottieId: media.id,
			fileName: media.filename || media.title || "",
		});

	// Empty state: let the user pick a file or paste a URL.
	if (!a.lottieUrl) {
		return (
			<Fragment>
				<Inspector {...props} />
				<div {...blockProps}>
					<Placeholder
						icon="format-video"
						label={__("Lottie Animation", "skt-blocks")}
						instructions={__(
							"Upload a Lottie .json file or paste its URL.",
							"skt-blocks"
						)}
					>
						<div style={{ width: "100%" }}>
							<MediaUploadCheck>
								<MediaUpload
									onSelect={onSelect}
									allowedTypes={["application/json"]}
									value={a.lottieId}
									render={({ open }) => (
										<Button variant="primary" onClick={open}>
											{__("Select JSON File", "skt-blocks")}
										</Button>
									)}
								/>
							</MediaUploadCheck>
							<TextControl
								label={__("or paste a Lottie URL", "skt-blocks")}
								placeholder="https://…/animation.json"
								value={a.lottieUrl}
								onChange={(v) => setAttributes({ lottieUrl: v })}
								style={{ marginTop: 8 }}
							/>
						</div>
					</Placeholder>
				</div>
			</Fragment>
		);
	}

	return (
		<Fragment>
			<Inspector {...props} />
			<div {...blockProps}>
				<div
					className="skt-lottie__player"
					ref={containerRef}
					role="img"
					aria-label={a.ariaLabel || undefined}
				/>
				{css && <style>{css}</style>}
			</div>
		</Fragment>
	);
}
