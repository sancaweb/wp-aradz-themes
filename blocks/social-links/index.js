( function ( blocks, element, blockEditor, components, i18n ) {
	var createElement = element.createElement;
	var Fragment = element.Fragment;
	var useBlockProps = blockEditor.useBlockProps;
	var InspectorControls = blockEditor.InspectorControls;
	var PanelBody = components.PanelBody;
	var SelectControl = components.SelectControl;
	var ToggleControl = components.ToggleControl;
	var __ = i18n.__;
	var editorData = window.aradzSocialLinksEditorData || {};
	var socialLinks = Array.isArray( editorData.items ) ? editorData.items : [];
	var alignmentOptions = [
		{ label: __( 'Left', 'aradz-themes' ), value: 'left' },
		{ label: __( 'Center', 'aradz-themes' ), value: 'center' },
		{ label: __( 'Right', 'aradz-themes' ), value: 'right' }
	];
	var sizeOptions = [
		{ label: __( 'Small', 'aradz-themes' ), value: 'small' },
		{ label: __( 'Medium', 'aradz-themes' ), value: 'medium' },
		{ label: __( 'Large', 'aradz-themes' ), value: 'large' }
	];

	blocks.registerBlockType( 'aradz/social-links', {
		attributes: {
			alignment: { type: 'string', default: 'left' },
			size: { type: 'string', default: 'medium' },
			showLabels: { type: 'boolean', default: false }
		},
		edit: function ( props ) {
			var attributes = props.attributes;
			var alignment = attributes.alignment || 'left';
			var size = attributes.size || 'medium';
			var className = 'aradz-social-links-editor aradz-social-links-editor--align-' + alignment + ' aradz-social-links-editor--size-' + size;
			var blockProps = useBlockProps( { className: className } );

			return createElement( Fragment, {},
				createElement( InspectorControls, {},
					createElement( PanelBody, { title: __( 'Social link display', 'aradz-themes' ), initialOpen: true },
						createElement( SelectControl, {
							label: __( 'Alignment', 'aradz-themes' ),
							value: alignment,
							options: alignmentOptions,
							onChange: function ( value ) { props.setAttributes( { alignment: value } ); }
						} ),
						createElement( SelectControl, {
							label: __( 'Icon size', 'aradz-themes' ),
							value: size,
							options: sizeOptions,
							onChange: function ( value ) { props.setAttributes( { size: value } ); }
						} ),
						createElement( ToggleControl, {
							label: __( 'Show platform names', 'aradz-themes' ),
							checked: !! attributes.showLabels,
							onChange: function ( value ) { props.setAttributes( { showLabels: value } ); }
						} )
					)
				),
				createElement( 'div', blockProps,
					socialLinks.length ? socialLinks.map( function ( item ) {
						return createElement( 'span', { className: 'aradz-social-links-editor__link' + ( attributes.showLabels ? ' is-labeled' : '' ), key: item.id, title: item.label },
							createElement( 'i', { className: 'fa-brands ' + item.icon, 'aria-hidden': true } ),
							attributes.showLabels ? createElement( 'span', { className: 'aradz-social-links-editor__label' }, item.label ) : null
						);
					} ) : createElement( 'p', { className: 'aradz-social-links-editor__empty' }, __( 'Add social URLs in Aradz Settings → Social Links to display icons.', 'aradz-themes' ) )
				)
			);
		},
		save: function () {
			return null;
		}
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n );
