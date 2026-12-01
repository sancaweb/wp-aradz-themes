( function ( blocks, element, blockEditor, components, i18n ) {
	'use strict';

	var createElement = element.createElement;
	var Fragment = element.Fragment;
	var InspectorControls = blockEditor.InspectorControls;
	var useBlockProps = blockEditor.useBlockProps;
	var Button = components.Button;
	var PanelBody = components.PanelBody;
	var SelectControl = components.SelectControl;
	var TextControl = components.TextControl;
	var TextareaControl = components.TextareaControl;
	var __ = i18n.__;
	var iconOptions = [
		{ label: __( 'Check', 'aradz-themes' ), value: 'fa-check' },
		{ label: __( 'Handshake', 'aradz-themes' ), value: 'fa-handshake' },
		{ label: __( 'Seedling', 'aradz-themes' ), value: 'fa-seedling' },
		{ label: __( 'Award', 'aradz-themes' ), value: 'fa-award' },
		{ label: __( 'Globe', 'aradz-themes' ), value: 'fa-globe' },
		{ label: __( 'Leaf', 'aradz-themes' ), value: 'fa-leaf' },
		{ label: __( 'Ship', 'aradz-themes' ), value: 'fa-ship' },
		{ label: __( 'Certificate', 'aradz-themes' ), value: 'fa-certificate' },
		{ label: __( 'People', 'aradz-themes' ), value: 'fa-people-group' },
		{ label: __( 'Package', 'aradz-themes' ), value: 'fa-box' }
	];
	var accentOptions = [
		{ label: __( 'Garuda red', 'aradz-themes' ), value: 'red' },
		{ label: __( 'Amber', 'aradz-themes' ), value: 'amber' },
		{ label: __( 'Green', 'aradz-themes' ), value: 'green' }
	];
	var attributes = {
		sectionId: { type: 'string', default: 'our-commitment' },
		eyebrow: { type: 'string', default: 'Why Garuda Agri' },
		title: { type: 'string', default: 'What we bring to every partnership' },
		description: { type: 'string', default: 'Local sourcing, careful quality control, and reliable global trade support.' },
		columns: { type: 'number', default: 4 },
		background: { type: 'string', default: 'sand' },
		items: { type: 'array', default: [
			{ icon: 'fa-handshake', title: 'Farmer partnerships', description: 'We work closely with local farmers and cooperatives to support reliable, traceable sourcing.', accent: 'red' },
			{ icon: 'fa-award', title: 'Quality control', description: 'Every batch is sorted, processed, and packed to meet the agreed product specifications.', accent: 'amber' },
			{ icon: 'fa-globe', title: 'Global trade support', description: 'Our Indonesia and Singapore offices support international buyers across the trade process.', accent: 'green' },
			{ icon: 'fa-leaf', title: 'Responsible sourcing', description: 'We support sustainable and ethical agricultural practices with our producer network.', accent: 'red' }
		] }
	};

	function setItemAttribute( props, index, key, value ) {
		var items = ( props.attributes.items || [] ).map( function ( item ) {
			return Object.assign( {}, item );
		} );
		items[ index ][ key ] = value;
		props.setAttributes( { items: items } );
	}

	function getIconLabel( value ) {
		for ( var index = 0; index < iconOptions.length; index++ ) {
			if ( iconOptions[ index ].value === value ) {
				return iconOptions[ index ].label;
			}
		}
		return __( 'Leaf', 'aradz-themes' );
	}

	function edit( props ) {
		var values = props.attributes;
		var items = values.items || [];
		var columns = Number( values.columns ) || 4;
		var itemPanels = items.map( function ( item, index ) {
			return createElement( PanelBody, {
				title: ( index + 1 ) + '. ' + ( item.title || __( 'Feature', 'aradz-themes' ) ),
				initialOpen: false,
				key: 'feature-' + index
			},
				createElement( TextControl, {
					label: __( 'Card heading', 'aradz-themes' ),
					value: item.title || '',
					onChange: function ( value ) { setItemAttribute( props, index, 'title', value ); }
				} ),
				createElement( TextareaControl, {
					label: __( 'Card description', 'aradz-themes' ),
					value: item.description || '',
					onChange: function ( value ) { setItemAttribute( props, index, 'description', value ); }
				} ),
				createElement( SelectControl, {
					label: __( 'Icon', 'aradz-themes' ),
					value: item.icon || 'fa-leaf',
					options: iconOptions,
					onChange: function ( value ) { setItemAttribute( props, index, 'icon', value ); }
				} ),
				createElement( SelectControl, {
					label: __( 'Accent color', 'aradz-themes' ),
					value: item.accent || 'red',
					options: accentOptions,
					onChange: function ( value ) { setItemAttribute( props, index, 'accent', value ); }
				} ),
				createElement( Button, {
					variant: 'tertiary',
					isDestructive: true,
					onClick: function () {
						props.setAttributes( { items: items.filter( function ( current, currentIndex ) { return currentIndex !== index; } ) } );
					}
				}, __( 'Remove card', 'aradz-themes' ) )
			);
		} );
		var blockProps = useBlockProps( {
			className: 'aradz-feature-grid is-background-' + ( values.background || 'sand' )
		} );
		var inspector = [
			createElement( PanelBody, { title: __( 'Section content', 'aradz-themes' ), initialOpen: true, key: 'content' },
				createElement( TextControl, { label: __( 'Section HTML ID', 'aradz-themes' ), value: values.sectionId || '', onChange: function ( value ) { props.setAttributes( { sectionId: value } ); } } ),
				createElement( TextControl, { label: __( 'Eyebrow text', 'aradz-themes' ), value: values.eyebrow || '', onChange: function ( value ) { props.setAttributes( { eyebrow: value } ); } } ),
				createElement( TextControl, { label: __( 'Section heading', 'aradz-themes' ), value: values.title || '', onChange: function ( value ) { props.setAttributes( { title: value } ); } } ),
				createElement( TextareaControl, { label: __( 'Introductory text', 'aradz-themes' ), value: values.description || '', onChange: function ( value ) { props.setAttributes( { description: value } ); } } ),
				createElement( SelectControl, {
					label: __( 'Cards per row', 'aradz-themes' ),
					value: String( columns ),
					options: [ { label: '2', value: '2' }, { label: '3', value: '3' }, { label: '4', value: '4' } ],
					onChange: function ( value ) { props.setAttributes( { columns: Number( value ) } ); }
				} ),
				createElement( SelectControl, {
					label: __( 'Background', 'aradz-themes' ),
					value: values.background || 'sand',
					options: [
						{ label: __( 'Soft sand', 'aradz-themes' ), value: 'sand' },
						{ label: __( 'Cream', 'aradz-themes' ), value: 'cream' },
						{ label: __( 'White', 'aradz-themes' ), value: 'white' }
					],
					onChange: function ( value ) { props.setAttributes( { background: value } ); }
				} )
			),
			createElement( PanelBody, { title: __( 'Feature cards', 'aradz-themes' ), initialOpen: true, key: 'cards' },
				itemPanels,
				items.length < 6 ? createElement( Button, {
					variant: 'secondary',
					onClick: function () {
						props.setAttributes( { items: items.concat( [ { icon: 'fa-leaf', title: __( 'New feature', 'aradz-themes' ), description: '', accent: 'red' } ] ) } );
					}
				}, __( 'Add feature card', 'aradz-themes' ) ) : createElement( 'p', {}, __( 'A maximum of six cards is supported.', 'aradz-themes' ) )
			)
		];
		var cards = items.map( function ( item, index ) {
			return createElement( 'article', { className: 'aradz-feature-card is-accent-' + ( item.accent || 'red' ), key: 'preview-' + index },
				createElement( 'div', { className: 'aradz-feature-card__icon', title: getIconLabel( item.icon ) }, createElement( 'span', { className: 'aradz-feature-card__editor-icon' }, getIconLabel( item.icon ) ) ),
				createElement( 'h3', { className: 'aradz-feature-card__title' }, item.title || __( 'Feature heading', 'aradz-themes' ) ),
				createElement( 'p', { className: 'aradz-feature-card__description' }, item.description || __( 'Add a short description in the block settings.', 'aradz-themes' ) )
			);
		} );

		return createElement( Fragment, {},
			createElement( InspectorControls, {}, inspector ),
			createElement( 'section', blockProps,
				createElement( 'div', { className: 'aradz-feature-grid__inner' },
					createElement( 'header', { className: 'aradz-feature-grid__heading' },
						createElement( 'span', { className: 'aradz-feature-grid__eyebrow' }, values.eyebrow || __( 'Section eyebrow', 'aradz-themes' ) ),
						createElement( 'h2', { className: 'aradz-feature-grid__title' }, values.title || __( 'Section heading', 'aradz-themes' ) ),
						createElement( 'p', { className: 'aradz-feature-grid__description' }, values.description || __( 'Add a brief introduction in the block settings.', 'aradz-themes' ) )
					),
					createElement( 'div', { className: 'aradz-feature-grid__items has-' + columns + '-columns' }, cards )
				)
			)
		);
	}

	blocks.registerBlockType( 'aradz/feature-grid', {
		attributes: attributes,
		edit: edit,
		save: function () { return null; }
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n );
