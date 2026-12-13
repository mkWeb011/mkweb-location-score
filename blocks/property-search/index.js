/**
 * Editor side of the "Property search" block.
 *
 * Written without JSX on purpose: WordPress exposes React as wp.element,
 * so el( 'div', props, children ) is exactly what JSX <div {...props}>children</div>
 * compiles to. No npm, no build step.
 */
( function ( blocks, element, blockEditor, components, i18n, ServerSideRender ) {
	'use strict';

	const el = element.createElement;
	const __ = i18n.__;
	const { InspectorControls, useBlockProps } = blockEditor;
	const { PanelBody, RangeControl, SelectControl, ToggleControl, Disabled } = components;

	blocks.registerBlockType( 'nestscore/property-search', {
		edit: function Edit( { attributes, setAttributes } ) {
			const blockProps = useBlockProps();

			return el(
				'div',
				blockProps,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Search settings', 'mkweb-location-score' ) },
						el( RangeControl, {
							label: __( 'Listings per page', 'mkweb-location-score' ),
							value: attributes.perPage,
							min: 3,
							max: 24,
							onChange: ( value ) => setAttributes( { perPage: value } ),
						} ),
						el( SelectControl, {
							label: __( 'Default purpose', 'mkweb-location-score' ),
							value: attributes.defaultPurpose,
							options: [
								{ value: '', label: __( 'Sale and rent', 'mkweb-location-score' ) },
								{ value: 'sale', label: __( 'For sale', 'mkweb-location-score' ) },
								{ value: 'rent', label: __( 'For rent', 'mkweb-location-score' ) },
							],
							onChange: ( value ) => setAttributes( { defaultPurpose: value } ),
						} ),
						el( ToggleControl, {
							label: __( 'Show filters', 'mkweb-location-score' ),
							checked: attributes.showFilters,
							onChange: ( value ) => setAttributes( { showFilters: value } ),
						} )
					)
				),
				// The real PHP output, fetched from /wp/v2/block-renderer. Disabled = not clickable in the editor.
				el( Disabled, null, el( ServerSideRender, { block: 'nestscore/property-search', attributes } ) )
			);
		},

		// Dynamic block: nothing is saved to post_content except the block comment.
		save: () => null,
	} );
} )(
	window.wp.blocks,
	window.wp.element,
	window.wp.blockEditor,
	window.wp.components,
	window.wp.i18n,
	window.wp.serverSideRender
);
