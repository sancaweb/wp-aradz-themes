( function ( blocks, element, blockEditor, components, i18n ) {
	'use strict';

	var createElement = element.createElement;
	var Fragment = element.Fragment;
	var InspectorControls = blockEditor.InspectorControls;
	var MediaUpload = blockEditor.MediaUpload;
	var MediaUploadCheck = blockEditor.MediaUploadCheck;
	var RichText = blockEditor.RichText;
	var useBlockProps = blockEditor.useBlockProps;
	var Button = components.Button;
	var PanelBody = components.PanelBody;
	var SelectControl = components.SelectControl;
	var TextControl = components.TextControl;
	var __ = i18n.__;

	var attributes = {
		sectionId: { type: 'string', default: 'about-hero' },
		eyebrow: { type: 'string', default: 'About Garuda Agri' },
		title: { type: 'string', default: 'From the Heart of Indonesia to the World' },
		description: { type: 'string', default: 'Delivering premium spices directly from Indonesian farmers to global markets.' },
		layout: { type: 'string', default: 'split' },
		imageId: { type: 'number', default: 0 },
		imageUrl: { type: 'string', default: '' },
		imageAlt: { type: 'string', default: '' },
		imagePosition: { type: 'string', default: 'right' },
		background: { type: 'string', default: 'cream' },
		primaryButtonText: { type: 'string', default: 'Explore Our Products' },
		primaryButtonUrl: { type: 'string', default: '#about-products' },
		secondaryButtonText: { type: 'string', default: 'Contact Our Team' },
		secondaryButtonUrl: { type: 'string', default: '/contact/' }
	};

	var introTextFormats = [
		'core/bold',
		'core/italic',
		'core/underline',
		'core/strikethrough',
		'core/link',
		'core/text-color',
		'core/background-color',
		'core/inline-code',
		'core/subscript',
		'core/superscript'
	];

	function introTextForEditor( value ) {
		var text = String( value || '' );
		if ( /<\/?(?:p|br|strong|b|em|i|a|span|u|s|del|code|sub|sup|ul|ol|li|blockquote)\b/i.test( text ) ) {
			return text;
		}

		return text.split( /\n\s*\n/ ).map( function ( paragraph ) {
			var content = paragraph.trim();
			if ( ! content ) {
				return '';
			}
			content = content
				.replace( /&/g, '&amp;' )
				.replace( /</g, '&lt;' )
				.replace( />/g, '&gt;' )
				.replace( /\n/g, '<br />' );
			return '<p>' + content + '</p>';
		} ).join( '' );
	}

	function field( label, values, key, setAttributes ) {
		return createElement( TextControl, {
			label: label,
			value: values[ key ] || '',
			onChange: function ( value ) {
				var update = {};
				update[ key ] = value;
				setAttributes( update );
			}
		} );
	}

	function edit( props ) {
		var values = props.attributes;
		var setAttributes = props.setAttributes;
		var imageMarkup = values.imageUrl
			? createElement( 'img', { src: values.imageUrl, alt: values.imageAlt || '', className: 'aradz-page-hero__image' } )
			: createElement( 'div', { className: 'aradz-page-hero__placeholder' }, __( 'Select a hero image in block settings', 'aradz-themes' ) );
		var classes = [
			'aradz-page-hero',
			'is-layout-' + ( values.layout || 'split' ),
			'is-image-' + ( values.imagePosition || 'right' ),
			'is-background-' + ( values.background || 'cream' )
		];
		var blockProps = useBlockProps( { id: values.sectionId || undefined, className: classes.join( ' ' ) } );
		var inspector = [
			createElement( PanelBody, { title: __( 'Hero content', 'aradz-themes' ), initialOpen: true, key: 'content' },
				field( __( 'Section HTML ID', 'aradz-themes' ), values, 'sectionId', setAttributes ),
				field( __( 'Eyebrow text', 'aradz-themes' ), values, 'eyebrow', setAttributes ),
				field( __( 'Main heading', 'aradz-themes' ), values, 'title', setAttributes ),
				createElement( 'p', { className: 'description' }, __( 'Edit the introductory text in the block preview. Select text to use bold, italic, color, links, and other formatting.', 'aradz-themes' ) )
			),
			createElement( PanelBody, { title: __( 'Image and layout', 'aradz-themes' ), initialOpen: false, key: 'image' },
				createElement( MediaUploadCheck, {}, createElement( MediaUpload, {
					allowedTypes: [ 'image' ],
					value: values.imageId || 0,
					onSelect: function ( media ) {
						setAttributes( {
							imageId: media.id || 0,
							imageUrl: media.url || '',
							imageAlt: media.alt || media.alt_text || ''
						} );
					},
					render: function ( mediaProps ) {
						return createElement( Button, { variant: 'secondary', onClick: mediaProps.open }, values.imageUrl ? __( 'Replace image', 'aradz-themes' ) : __( 'Select image', 'aradz-themes' ) );
					}
				} ) ),
				values.imageUrl ? createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function () { setAttributes( { imageId: 0, imageUrl: '', imageAlt: '' } ); } }, __( 'Remove image', 'aradz-themes' ) ) : null,
				field( __( 'Image alternative text', 'aradz-themes' ), values, 'imageAlt', setAttributes ),
				createElement( SelectControl, {
					label: __( 'Hero layout', 'aradz-themes' ),
					value: values.layout || 'split',
					options: [
						{ label: __( 'Split with image', 'aradz-themes' ), value: 'split' },
						{ label: __( 'Centered', 'aradz-themes' ), value: 'centered' },
						{ label: __( 'Image with caption panel', 'aradz-themes' ), value: 'image-first' }
					],
					onChange: function ( value ) { setAttributes( { layout: value } ); }
				} ),
				createElement( SelectControl, {
					label: __( 'Image position', 'aradz-themes' ),
					value: values.imagePosition || 'right',
					options: [
						{ label: __( 'Right', 'aradz-themes' ), value: 'right' },
						{ label: __( 'Left', 'aradz-themes' ), value: 'left' }
					],
					onChange: function ( value ) { setAttributes( { imagePosition: value } ); }
				} ),
				createElement( SelectControl, {
					label: __( 'Background', 'aradz-themes' ),
					value: values.background || 'cream',
					options: [
						{ label: __( 'Cream gradient', 'aradz-themes' ), value: 'cream' },
						{ label: __( 'Soft sand', 'aradz-themes' ), value: 'sand' },
						{ label: __( 'White', 'aradz-themes' ), value: 'white' }
					],
					onChange: function ( value ) { setAttributes( { background: value } ); }
				} )
			),
			createElement( PanelBody, { title: __( 'Buttons', 'aradz-themes' ), initialOpen: false, key: 'buttons' },
				field( __( 'Primary button text', 'aradz-themes' ), values, 'primaryButtonText', setAttributes ),
				field( __( 'Primary button link', 'aradz-themes' ), values, 'primaryButtonUrl', setAttributes ),
				field( __( 'Secondary button text', 'aradz-themes' ), values, 'secondaryButtonText', setAttributes ),
				field( __( 'Secondary button link', 'aradz-themes' ), values, 'secondaryButtonUrl', setAttributes )
			)
		];

		return createElement( Fragment, {},
			createElement( InspectorControls, {}, inspector ),
			createElement( 'section', blockProps,
				createElement( 'div', { className: 'aradz-page-hero__inner' },
					createElement( 'div', { className: 'aradz-page-hero__copy' },
						createElement( 'span', { className: 'aradz-page-hero__eyebrow' }, values.eyebrow || __( 'Page eyebrow', 'aradz-themes' ) ),
						createElement( 'h2', { className: 'aradz-page-hero__title' }, values.title || __( 'Page title', 'aradz-themes' ) ),
						createElement( RichText, {
							tagName: 'div',
							multiline: 'p',
							className: 'aradz-page-hero__description',
							'aria-label': __( 'Introductory text', 'aradz-themes' ),
							allowedFormats: introTextFormats,
							placeholder: __( 'Add a short introduction.', 'aradz-themes' ),
							value: introTextForEditor( values.description ),
							onChange: function ( value ) { setAttributes( { description: value } ); }
						} ),
						createElement( 'div', { className: 'aradz-page-hero__actions' },
							values.primaryButtonText ? createElement( 'span', { className: 'aradz-page-hero__button is-primary' }, values.primaryButtonText ) : null,
							values.secondaryButtonText ? createElement( 'span', { className: 'aradz-page-hero__button is-secondary' }, values.secondaryButtonText ) : null
						)
					),
					createElement( 'figure', { className: 'aradz-page-hero__media' }, imageMarkup )
				)
			)
		);
	}

	blocks.registerBlockType( 'aradz/page-hero', {
		attributes: attributes,
		edit: edit,
		save: function () { return null; }
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n );
