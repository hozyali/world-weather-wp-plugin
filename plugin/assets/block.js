/**
 * WorldWeatherWeb Climate Widget — Gutenberg block (editor side).
 * Dynamic block: front-end output is rendered by PHP
 * (www_climate_widget_render), identical to the [worldweatherweb] shortcode.
 */
(function (blocks, element, components, blockEditor, i18n) {
	"use strict";
	var el = element.createElement;
	var __ = i18n.__;
	var destinations =
		(window.wwwClimateWidgetData && window.wwwClimateWidgetData.destinations) || [];

	blocks.registerBlockType("worldweatherweb/climate-widget", {
		edit: function (props) {
			var atts = props.attributes;
			var label = atts.destination;
			destinations.forEach(function (d) {
				if (d.value === atts.destination) {
					label = d.label;
				}
			});

			return el(
				"div",
				blockEditor.useBlockProps(),
				el(
					blockEditor.InspectorControls,
					null,
					el(
						components.PanelBody,
						{ title: __("Climate Widget", "worldweatherweb-climate-widget") },
						el(components.SelectControl, {
							label: __("Destination", "worldweatherweb-climate-widget"),
							value: atts.destination,
							options: destinations,
							onChange: function (value) {
								props.setAttributes({ destination: value });
							}
						}),
						el(components.SelectControl, {
							label: __("Size", "worldweatherweb-climate-widget"),
							value: atts.size,
							options: [
								{ value: "article", label: __("In-article (600px, interactive)", "worldweatherweb-climate-widget") },
								{ value: "sidebar", label: __("Sidebar (300px)", "worldweatherweb-climate-widget") },
								{ value: "strip", label: __("Compact strip", "worldweatherweb-climate-widget") }
							],
							onChange: function (value) {
								props.setAttributes({ size: value });
							}
						}),
						el(components.ToggleControl, {
							label: __("Show “Data: WorldWeatherWeb” credit link", "worldweatherweb-climate-widget"),
							checked: !!atts.credit,
							onChange: function (value) {
								props.setAttributes({ credit: !!value });
							}
						})
					)
				),
				el(
					components.Placeholder,
					{
						icon: "cloud",
						label: __("Climate Widget", "worldweatherweb-climate-widget"),
						instructions: __(
							"Month-by-month climate card. Pick the destination and size in the block settings; the live card appears on the published page.",
							"worldweatherweb-climate-widget"
						)
					},
					el("strong", null, label)
				)
			);
		},
		save: function () {
			return null; // Dynamic block — rendered by PHP.
		}
	});
})(
	window.wp.blocks,
	window.wp.element,
	window.wp.components,
	window.wp.blockEditor,
	window.wp.i18n
);
