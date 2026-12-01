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
		sectionId: { type: 'string', default: 'our-story' },
		eyebrow: { type: 'string', default: 'Our Story' },
		title: { type: 'string', default: 'Rooted in Indonesia. Connected to global buyers.' },
		body: { type: 'string', default: 'PT Garuda Agri Indonesia is an Indonesian export company specializing in high-quality agricultural products, with a primary focus on spices. We work closely with local farmers and cooperatives to bring authentic Indonesian flavors to the global stage.\n\nIndonesia has been known for centuries as the Spice Islands, and we proudly continue this tradition by connecting Indonesian producers with global buyers.' },
		imageId: { type: 'number', default: 0 },
		imageUrl: { type: 'string', default: '' },
		imageAlt: { type: 'string', default: '' },
		imagePosition: { type: 'string', default: 'left' },
		background: { type: 'string', default: 'white' },
		buttonText: { type: 'string', default: '' },
		buttonUrl: { type: 'string', default: '' }
	};

	var storyTextFormats = [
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

	function storyTextForEditor( value ) {
		var body = String( value || '' );
		if ( /<\/?(?:p|br|strong|b|em|i|a|span|u|s|del|code|sub|sup|ul|ol|li|blockquote)\b/i.test( body ) ) {
			return body;
		}

		return body.split( /\n\s*\n/ ).map( function ( paragraph ) {
			var text = paragraph.trim();
			if ( ! text ) {
				return '';
			}
			text = text
				.replace( /&/g, '&amp;' )
				.replace( /</g, '&lt;' )
				.replace( />/g, '&gt;' )
				.replace( /\n/g, '<br />' );
			return '<p>' + text + '</p>';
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
		var imageMarkup = values.imageUrl
			? createElement( 'img', { src: values.imageUrl, alt: values.imageAlt || '', className: 'aradz-story-section__image' } )
			: createElement( 'div', { className: 'aradz-story-section__placeholder' }, __( 'Select a story image in block settings', 'aradz-themes' ) );
		var classes = [
			'aradz-story-section',
			'is-image-' + ( values.imagePosition || 'left' ),
			'is-background-' + ( values.background || 'white' )
		];
		var blockProps = useBlockProps( { id: values.sectionId || undefined, className: classes.join( ' ' ) } );
		var inspector = [
			createElement( PanelBody, { title: __( 'Story content', 'aradz-themes' ), initialOpen: true, key: 'content' },
				field( __( 'Section HTML ID', 'aradz-themes' ), values, 'sectionId', props.setAttributes ),
				field( __( 'Eyebrow text', 'aradz-themes' ), values, 'eyebrow', props.setAttributes ),
				field( __( 'Section heading', 'aradz-themes' ), values, 'title', props.setAttributes ),
				createElement( 'p', { className: 'description' }, __( 'Edit the story text in the block preview. Select text to use bold, italic, color, links, and other formatting.', 'aradz-themes' ) )
			),
			createElement( PanelBody, { title: __( 'Image and appearance', 'aradz-themes' ), initialOpen: false, key: 'image' },
				createElement( MediaUploadCheck, {}, createElement( MediaUpload, {
					allowedTypes: [ 'image' ],
					value: values.imageId || 0,
					onSelect: function ( media ) {
						props.setAttributes( {
							imageId: media.id || 0,
							imageUrl: media.url || '',
							imageAlt: media.alt || media.alt_text || ''
						} );
					},
					render: function ( mediaProps ) {
						return createElement( Button, { variant: 'secondary', onClick: mediaProps.open }, values.imageUrl ? __( 'Replace image', 'aradz-themes' ) : __( 'Select image', 'aradz-themes' ) );
					}
				} ) ),
				values.imageUrl ? createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function () { props.setAttributes( { imageId: 0, imageUrl: '', imageAlt: '' } ); } }, __( 'Remove image', 'aradz-themes' ) ) : null,
				field( __( 'Image alternative text', 'aradz-themes' ), values, 'imageAlt', props.setAttributes ),
				createElement( SelectControl, {
					label: __( 'Image position', 'aradz-themes' ),
					value: values.imagePosition || 'left',
					options: [
						{ label: __( 'Left', 'aradz-themes' ), value: 'left' },
						{ label: __( 'Right', 'aradz-themes' ), value: 'right' }
					],
					onChange: function ( value ) { props.setAttributes( { imagePosition: value } ); }
				} ),
				createElement( SelectControl, {
					label: __( 'Background', 'aradz-themes' ),
					value: values.background || 'white',
					options: [
						{ label: __( 'White', 'aradz-themes' ), value: 'white' },
						{ label: __( 'Cream gradient', 'aradz-themes' ), value: 'cream' },
						{ label: __( 'Soft sand', 'aradz-themes' ), value: 'sand' }
					],
					onChange: function ( value ) { props.setAttributes( { background: value } ); }
				} )
			),
			createElement( PanelBody, { title: __( 'Optional link', 'aradz-themes' ), initialOpen: false, key: 'link' },
				field( __( 'Link text', 'aradz-themes' ), values, 'buttonText', props.setAttributes ),
				field( __( 'Link URL', 'aradz-themes' ), values, 'buttonUrl', props.setAttributes )
			)
		];

		return createElement( Fragment, {},
			createElement( InspectorControls, {}, inspector ),
			createElement( 'section', blockProps,
				createElement( 'div', { className: 'aradz-story-section__inner' },
					createElement( 'figure', { className: 'aradz-story-section__media' }, imageMarkup ),
					createElement( 'div', { className: 'aradz-story-section__copy' },
						createElement( 'span', { className: 'aradz-story-section__eyebrow' }, values.eyebrow || __( 'Our Story', 'aradz-themes' ) ),
						createElement( 'h2', { className: 'aradz-story-section__title' }, values.title || __( 'Company story', 'aradz-themes' ) ),
						createElement( RichText, {
							tagName: 'div',
							multiline: 'p',
							className: 'aradz-story-section__body',
							'aria-label': __( 'Story text', 'aradz-themes' ),
							allowedFormats: storyTextFormats,
							placeholder: __( 'Add company background and sourcing details.', 'aradz-themes' ),
							value: storyTextForEditor( values.body ),
							onChange: function ( value ) { props.setAttributes( { body: value } ); }
						} ),
						values.buttonText ? createElement( 'span', { className: 'aradz-story-section__link' }, values.buttonText, ' →' ) : null
					)
				)
			)
		);
	}

	blocks.registerBlockType( 'aradz/story-section', {
		attributes: attributes,
		edit: edit,
		save: function () { return null; }
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n );
