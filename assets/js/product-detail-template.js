( function ( blocks, element, blockEditor, components, i18n ) {
	var createElement = element.createElement;
	var Fragment = element.Fragment;
	var InspectorControls = blockEditor.InspectorControls;
	var InnerBlocks = blockEditor.InnerBlocks;
	var useBlockProps = blockEditor.useBlockProps;
	var PanelBody = components.PanelBody;
	var SelectControl = components.SelectControl;
	var ToggleControl = components.ToggleControl;
	var TextControl = components.TextControl;
	var TextareaControl = components.TextareaControl;
	var RangeControl = components.RangeControl;
	var __ = i18n.__;
	var visualSupports = {
		html: false,
		color: { text: true, background: true },
		spacing: { margin: true, padding: true },
		border: { color: true, radius: true, width: true },
		typography: { fontSize: true, lineHeight: true, textAlign: true }
	};

	var defaultTemplate = [
		[ 'core/columns', { className: 'aradz-product-template__columns' }, [
			[ 'core/column', { className: 'aradz-product-template__gallery-column' }, [
				[ 'aradz/product-gallery', {} ]
			] ],
			[ 'core/column', { className: 'aradz-product-template__details-column' }, [
				[ 'aradz/product-summary', {} ],
				[ 'aradz/product-description', { eyebrow: 'Product information', title: 'Product Description' } ]
			] ]
		] ],
		[ 'aradz/product-related', { heading: 'Related Products', limit: 4, columns: 4 } ],
		[ 'aradz/product-contact', {
			eyebrow: 'Trade desk',
			heading: 'Need specifications or a quotation?',
			description: 'Share your target grade, volume, and destination port with our export team.',
			buttonText: 'Request a Quote',
			buttonUrl: ''
		} ]
	];

	function placeholder( props, title, description, summary ) {
		var blockProps = useBlockProps( { className: 'aradz-product-editor-block' } );
		return createElement( 'div', blockProps,
			createElement( 'strong', { className: 'aradz-product-editor-block__title' }, title ),
			createElement( 'p', {}, description ),
			summary ? createElement( 'small', {}, summary ) : null
		);
	}

	function toggleControl( props, key, label ) {
		return createElement( ToggleControl, {
			key: key,
			label: label,
			checked: props.attributes[ key ] !== false,
			onChange: function ( value ) {
				var update = {};
				update[ key ] = value;
				props.setAttributes( update );
			}
		} );
	}

	function textControl( props, key, label, help ) {
		return createElement( TextControl, {
			label: label,
			help: help || '',
			value: props.attributes[ key ] || '',
			onChange: function ( value ) {
				var update = {};
				update[ key ] = value;
				props.setAttributes( update );
			}
		} );
	}

	blocks.registerBlockType( 'aradz/product-layout', {
		title: __( 'Aradz Product Layout', 'aradz-themes' ),
		icon: 'layout',
		category: 'aradz-product-detail',
		attributes: { layout: { type: 'string', default: 'gallery-left' } },
		supports: Object.assign( {}, visualSupports, { multiple: false } ),
		edit: function ( props ) {
			var layout = props.attributes.layout || 'gallery-left';
			return createElement( Fragment, {},
				createElement( InspectorControls, {},
					createElement( PanelBody, { title: __( 'Product page layout', 'aradz-themes' ), initialOpen: true },
						createElement( SelectControl, {
							label: __( 'Desktop layout', 'aradz-themes' ),
							value: layout,
							options: [
								{ label: __( 'Gallery left, details right', 'aradz-themes' ), value: 'gallery-left' },
								{ label: __( 'Gallery right, details left', 'aradz-themes' ), value: 'gallery-right' },
								{ label: __( 'Stack all sections', 'aradz-themes' ), value: 'stacked' }
							],
							onChange: function ( value ) { props.setAttributes( { layout: value } ); }
						} ),
						createElement( 'p', { className: 'description' }, __( 'The mobile layout stacks the gallery and details vertically.', 'aradz-themes' ) )
					)
				),
				createElement( 'div', useBlockProps( { className: 'aradz-product-layout-editor is-layout-' + layout } ),
					createElement( 'div', { className: 'aradz-product-layout-editor__notice' },
						createElement( 'strong', {}, __( 'Shared WooCommerce product template', 'aradz-themes' ) ),
						createElement( 'p', {}, __( 'Arrange the dynamic Aradz Product blocks with Columns and Group blocks. Their product data is filled in automatically on each product page.', 'aradz-themes' ) )
					),
					createElement( InnerBlocks, {
						template: defaultTemplate,
						allowedBlocks: [
							'core/columns', 'core/column', 'core/group', 'core/spacer', 'core/separator',
							'core/heading', 'core/paragraph', 'aradz/product-gallery', 'aradz/product-summary',
							'aradz/product-description', 'aradz/product-related', 'aradz/product-contact'
						],
						templateLock: false
					} )
				)
			);
		},
		save: function () {
			return createElement( InnerBlocks.Content );
		}
	} );

	blocks.registerBlockType( 'aradz/product-gallery', {
		title: __( 'Aradz Product Gallery', 'aradz-themes' ),
		icon: 'format-gallery',
		category: 'aradz-product-detail',
		attributes: {},
		supports: visualSupports,
		edit: function ( props ) {
			return placeholder( props, __( 'Product Gallery', 'aradz-themes' ), __( 'Displays the current product image and gallery.', 'aradz-themes' ) );
		},
		save: function () { return null; }
	} );

	blocks.registerBlockType( 'aradz/product-summary', {
		title: __( 'Aradz Product Summary', 'aradz-themes' ),
		icon: 'products',
		category: 'aradz-product-detail',
		attributes: {
			showCategory: { type: 'boolean', default: true },
			showTitle: { type: 'boolean', default: true },
			showRating: { type: 'boolean', default: true },
			showPrice: { type: 'boolean', default: true },
			showShortDescription: { type: 'boolean', default: true },
			showAddToCart: { type: 'boolean', default: true },
			showMeta: { type: 'boolean', default: true }
		},
		supports: visualSupports,
		edit: function ( props ) {
			var inspector = createElement( InspectorControls, {},
				createElement( PanelBody, { title: __( 'Show product details', 'aradz-themes' ), initialOpen: true },
					toggleControl( props, 'showCategory', __( 'Product category', 'aradz-themes' ) ),
					toggleControl( props, 'showTitle', __( 'Product title', 'aradz-themes' ) ),
					toggleControl( props, 'showRating', __( 'Review rating', 'aradz-themes' ) ),
					toggleControl( props, 'showPrice', __( 'Price', 'aradz-themes' ) ),
					toggleControl( props, 'showShortDescription', __( 'Short description', 'aradz-themes' ) ),
					toggleControl( props, 'showAddToCart', __( 'Add to cart and product options', 'aradz-themes' ) ),
					toggleControl( props, 'showMeta', __( 'SKU, category, and tags', 'aradz-themes' ) )
				)
			);
			var enabled = [
				[ 'showCategory', __( 'Category', 'aradz-themes' ) ],
				[ 'showTitle', __( 'Title', 'aradz-themes' ) ],
				[ 'showRating', __( 'Rating', 'aradz-themes' ) ],
				[ 'showPrice', __( 'Price', 'aradz-themes' ) ],
				[ 'showShortDescription', __( 'Short description', 'aradz-themes' ) ],
				[ 'showAddToCart', __( 'Purchase options', 'aradz-themes' ) ],
				[ 'showMeta', __( 'Product metadata', 'aradz-themes' ) ]
			].filter( function ( item ) { return props.attributes[ item[ 0 ] ] !== false; } ).map( function ( item ) { return item[ 1 ]; } );
			return createElement( Fragment, {}, inspector,
				placeholder( props, __( 'Product Summary', 'aradz-themes' ), __( 'Displays selected product fields from WooCommerce.', 'aradz-themes' ), enabled.join( ' · ' ) )
			);
		},
		save: function () { return null; }
	} );

	blocks.registerBlockType( 'aradz/product-description', {
		title: __( 'Aradz Product Description', 'aradz-themes' ),
		icon: 'text',
		category: 'aradz-product-detail',
		attributes: {
			eyebrow: { type: 'string', default: 'Product information' },
			title: { type: 'string', default: 'Product Description' }
		},
		supports: visualSupports,
		edit: function ( props ) {
			return createElement( Fragment, {},
				createElement( InspectorControls, {},
					createElement( PanelBody, { title: __( 'Description heading', 'aradz-themes' ), initialOpen: true },
						textControl( props, 'eyebrow', __( 'Eyebrow text', 'aradz-themes' ) ),
						textControl( props, 'title', __( 'Section title', 'aradz-themes' ) )
					)
				),
				placeholder( props, props.attributes.title || __( 'Product Description', 'aradz-themes' ), __( 'Displays the current product’s full WooCommerce description.', 'aradz-themes' ), props.attributes.eyebrow || '' )
			);
		},
		save: function () { return null; }
	} );

	blocks.registerBlockType( 'aradz/product-related', {
		title: __( 'Aradz Related Products', 'aradz-themes' ),
		icon: 'products',
		category: 'aradz-product-detail',
		attributes: {
			heading: { type: 'string', default: 'Related Products' },
			limit: { type: 'number', default: 4 },
			columns: { type: 'number', default: 4 }
		},
		supports: visualSupports,
		edit: function ( props ) {
			return createElement( Fragment, {},
				createElement( InspectorControls, {},
					createElement( PanelBody, { title: __( 'Related products', 'aradz-themes' ), initialOpen: true },
						textControl( props, 'heading', __( 'Section heading', 'aradz-themes' ) ),
						createElement( RangeControl, {
							label: __( 'Maximum products', 'aradz-themes' ), value: props.attributes.limit || 4, min: 1, max: 12,
							onChange: function ( value ) { props.setAttributes( { limit: value || 1 } ); }
						} ),
						createElement( SelectControl, {
							label: __( 'Large-screen columns', 'aradz-themes' ), value: String( props.attributes.columns || 4 ),
							options: [ { label: '1', value: '1' }, { label: '2', value: '2' }, { label: '3', value: '3' }, { label: '4', value: '4' } ],
							onChange: function ( value ) { props.setAttributes( { columns: parseInt( value, 10 ) || 4 } ); }
						} )
					)
				),
				placeholder( props, props.attributes.heading || __( 'Related Products', 'aradz-themes' ), __( 'Loads related published WooCommerce products automatically.', 'aradz-themes' ), ( props.attributes.limit || 4 ) + __( ' products · ', 'aradz-themes' ) + ( props.attributes.columns || 4 ) + __( ' columns', 'aradz-themes' ) )
			);
		},
		save: function () { return null; }
	} );

	blocks.registerBlockType( 'aradz/product-contact', {
		title: __( 'Aradz Product Contact CTA', 'aradz-themes' ),
		icon: 'megaphone',
		category: 'aradz-product-detail',
		attributes: {
			eyebrow: { type: 'string', default: 'Trade desk' },
			heading: { type: 'string', default: 'Need specifications or a quotation?' },
			description: { type: 'string', default: 'Share your target grade, volume, and destination port with our export team.' },
			buttonText: { type: 'string', default: 'Request a Quote' },
			buttonUrl: { type: 'string', default: '' }
		},
		supports: visualSupports,
		edit: function ( props ) {
			return createElement( Fragment, {},
				createElement( InspectorControls, {},
					createElement( PanelBody, { title: __( 'Contact section', 'aradz-themes' ), initialOpen: true },
						textControl( props, 'eyebrow', __( 'Eyebrow text', 'aradz-themes' ) ),
						textControl( props, 'heading', __( 'Heading', 'aradz-themes' ) ),
						createElement( TextareaControl, {
							label: __( 'Description', 'aradz-themes' ), value: props.attributes.description || '',
							onChange: function ( value ) { props.setAttributes( { description: value } ); }
						} ),
						textControl( props, 'buttonText', __( 'Button text', 'aradz-themes' ) ),
						textControl( props, 'buttonUrl', __( 'Button link', 'aradz-themes' ), __( 'Leave blank to use the WhatsApp number from Aradz Header Settings.', 'aradz-themes' ) )
					)
				),
				placeholder( props, props.attributes.heading || __( 'Product Contact CTA', 'aradz-themes' ), props.attributes.description || '', props.attributes.buttonText || '' )
			);
		},
		save: function () { return null; }
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n );
