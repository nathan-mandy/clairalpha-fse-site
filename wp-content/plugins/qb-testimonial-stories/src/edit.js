import { __ } from '@wordpress/i18n';
import {
	InspectorControls,
	useBlockProps
} from '@wordpress/block-editor';
import {
	Notice,
	Disabled,
	PanelBody,
	ToggleControl,
	TextareaControl,
	__experimentalNumberControl as NumberControl
} from '@wordpress/components';
import { useEffect } from '@wordpress/element';
import ServerSideRender from '@wordpress/server-side-render';

export default function Edit(props) {
	const { attributes, setAttributes } = props;

	const {
		qbt_autoplay,
		qbt_autoplayDelay,
		qbt_verticalAlign,
		qbt_loop,
		qbt_pauseOnMouseEnter,
		qbt_hasNavigation,
		qbt_hasPagination,
		qbt_slidesPerView,
		qbt_centeredSlides,
		qbt_hasOverflowVisible,
		qbt_advancedSettings
	} = attributes;

	const advancedSettingsObject = {};
	let invalidJSONWarning = null;

	try {
		const parsedAdvancedSettings = JSON.parse(qbt_advancedSettings);
		Object.assign(advancedSettingsObject, parsedAdvancedSettings);
	} catch (e) {
		invalidJSONWarning = (
			<>
				<Notice status="warning" isDismissible={false}>
					WARNING! This is not valid JSON and will be ignored.
				</Notice>
				<hr />
			</>
		);
	}

	return (
		<>
			<InspectorControls>
				<PanelBody title={__('Testimonial Settings', 'qb-testimonial-stories')}>

					<NumberControl
						label="Slides per View"
						value={qbt_slidesPerView}
						onChange={(qbt_slidesPerView) => setAttributes({ qbt_slidesPerView })}
						help={
							parseInt(qbt_slidesPerView) === 0
								? 'Slides will have "auto" width, allowing variable width and a flexible number of visible slides. You can also set a width below, and probably should (swiper is a bit buggy in this feature)'
								: false
						}
						min={0}
						max={12}
						step={1}
					/>

					<ToggleControl
						label="Autoplay"
						checked={qbt_autoplay}
						onChange={(value) => setAttributes({ qbt_autoplay: value })}
					/>

					{qbt_autoplay && (
						<>
							<NumberControl
								label="Autoplay Delay"
								help="Time (in milliseconds) to wait before advancing to the next slide"
								value={qbt_autoplayDelay}
								onChange={(qbt_autoplayDelay) => setAttributes({ qbt_autoplayDelay })}
							/>

							<ToggleControl
								label="Pause on Mouse Enter"
								help="If enabled, the slider will pause when the mouse is over it"
								checked={qbt_pauseOnMouseEnter}
								onChange={(qbt_pauseOnMouseEnter) => setAttributes({ qbt_pauseOnMouseEnter })}
							/>
						</>
					)}

					<ToggleControl
						label="Enable Loop"
						checked={qbt_loop}
						help="Slides will be looping infinitely"
						onChange={(qbt_loop) => setAttributes({ qbt_loop })}
					/>

					<ToggleControl
						label="Force Equal Height"
						checked={qbt_verticalAlign}
						help="Slides will be forced to match the height of the tallest slide"
						onChange={(qbt_verticalAlign) => setAttributes({ qbt_verticalAlign })}
					/>

					<ToggleControl
						label="Centered Slides"
						checked={qbt_centeredSlides}
						help="When turned on, the active slide will be centered in this block instead of left aligned."
						onChange={(qbt_centeredSlides) => setAttributes({ qbt_centeredSlides })}
					/>

					<ToggleControl
						label="Display Overflow?"
						checked={qbt_hasOverflowVisible}
						help="When turned on, the inactive slides will remain visible on the left and right	of the Slider."
						onChange={(qbt_hasOverflowVisible) => setAttributes({ qbt_hasOverflowVisible })}
					/>

					<ToggleControl
						label="Navigation"
						checked={qbt_hasNavigation}
						onChange={(qbt_hasNavigation) => setAttributes({ qbt_hasNavigation })}
					/>

					<ToggleControl
						label="Pagination"
						checked={qbt_hasPagination}
						onChange={(value) => setAttributes({ qbt_hasPagination: value })}
					/>

					<TextareaControl
						label="Manual JSON"
						help="Add JSON here to force settings into the Swiper configuration object. Mostly intended for responsive stuff, but anything is allowed. Keep in mind that Swiper Breakpoints are mobile-first and move up, so your block settings should define the mobile version, and this field should have the tablet/desktop overrides."
						value={qbt_advancedSettings}
						onChange={(qbt_advancedSettings) => setAttributes({ qbt_advancedSettings })}
					/>
					{invalidJSONWarning}

				</PanelBody>
			</InspectorControls>

			<div {...useBlockProps()}>
				<Disabled>
					<ServerSideRender
						skipBlockSupportAttributes
						block="vital/qb-testimonial-stories"
						attributes={attributes}
					/>
				</Disabled>
			</div>
		</>
	);
}
