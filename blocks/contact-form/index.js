( function ( blocks, element, blockEditor, components, i18n ) {
	var createElement = element.createElement;
	var Fragment = element.Fragment;
	var useBlockProps = blockEditor.useBlockProps;
	var InspectorControls = blockEditor.InspectorControls;
	var MediaUpload = blockEditor.MediaUpload;
	var MediaUploadCheck = blockEditor.MediaUploadCheck;
	var PanelBody = components.PanelBody;
	var TextControl = components.TextControl;
	var TextareaControl = components.TextareaControl;
	var Button = components.Button;
	var __ = i18n.__;

	blocks.registerBlockType( 'aradz/contact-form', {
		title: __( 'Aradz Contact Form', 'aradz-themes' ),
		icon: 'email-alt',
		category: 'widgets',
		attributes: {
			sectionId: { type: 'string' }, eyebrow: { type: 'string' }, title: { type: 'string' },
			description: { type: 'string' }, buttonText: { type: 'string' }, imageId: { type: 'number' },
			imageUrl: { type: 'string' }, imageAlt: { type: 'string' }
		},
		edit: function ( props ) {
			var values = Object.assign( {
				sectionId: 'contact-form', eyebrow: 'Get in touch', title: 'Send Us A Message',
				description: 'Tell us what you need and our international trade team will get back to you within 1–2 business days.',
				buttonText: 'Send Message', imageId: 0, imageUrl: '', imageAlt: ''
			}, props.attributes );
			var blockProps = useBlockProps( { className: 'aradz-contact-form-editor' } );
			var image = values.imageUrl ? createElement( 'img', { src: values.imageUrl, alt: values.imageAlt || '', className: 'aradz-contact-form-editor__image' } ) : createElement( 'div', { className: 'aradz-contact-form-editor__image is-empty' }, __( 'Choose the office photo in block settings', 'aradz-themes' ) );
			return createElement( Fragment, {},
				createElement( InspectorControls, {},
					createElement( PanelBody, { title: __( 'Section heading', 'aradz-themes' ), initialOpen: true },
						createElement( TextControl, { label: __( 'Section HTML ID', 'aradz-themes' ), value: values.sectionId || '', onChange: function ( value ) { props.setAttributes( { sectionId: value } ); } } ),
						createElement( TextControl, { label: __( 'Eyebrow text', 'aradz-themes' ), value: values.eyebrow || '', onChange: function ( value ) { props.setAttributes( { eyebrow: value } ); } } ),
						createElement( TextControl, { label: __( 'Section title', 'aradz-themes' ), value: values.title || '', onChange: function ( value ) { props.setAttributes( { title: value } ); } } ),
						createElement( TextareaControl, { label: __( 'Description', 'aradz-themes' ), value: values.description || '', onChange: function ( value ) { props.setAttributes( { description: value } ); } } ),
						createElement( TextControl, { label: __( 'Button label', 'aradz-themes' ), value: values.buttonText || '', onChange: function ( value ) { props.setAttributes( { buttonText: value } ); } } )
					),
					createElement( PanelBody, { title: __( 'Side image', 'aradz-themes' ), initialOpen: false },
						createElement( MediaUploadCheck, {}, createElement( MediaUpload, {
							allowedTypes: [ 'image' ], value: values.imageId || 0,
							onSelect: function ( media ) { props.setAttributes( { imageId: media.id, imageUrl: media.url, imageAlt: media.alt || media.title || '' } ); },
							render: function ( mediaProps ) { return createElement( Button, { variant: 'secondary', onClick: mediaProps.open }, values.imageId ? __( 'Replace image', 'aradz-themes' ) : __( 'Select image', 'aradz-themes' ) ); }
						} ) ),
						values.imageId ? createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function () { props.setAttributes( { imageId: 0, imageUrl: '', imageAlt: '' } ); } }, __( 'Remove image', 'aradz-themes' ) ) : null,
						createElement( TextControl, { label: __( 'Image alternative text', 'aradz-themes' ), value: values.imageAlt || '', onChange: function ( value ) { props.setAttributes( { imageAlt: value } ); } } )
					)
				),
				createElement( 'section', blockProps,
					createElement( 'header', { className: 'aradz-contact-form-editor__heading' },
						createElement( 'span', {}, values.eyebrow || __( 'Section eyebrow', 'aradz-themes' ) ),
						createElement( 'h2', {}, values.title || __( 'Contact heading', 'aradz-themes' ) ),
						createElement( 'p', {}, values.description || __( 'Add a short description.', 'aradz-themes' ) )
					),
					createElement( 'div', { className: 'aradz-contact-form-editor__card' },
						createElement( 'div', { className: 'aradz-contact-form-editor__fields' },
							[ __( 'Full Name *', 'aradz-themes' ), __( 'Company Name *', 'aradz-themes' ), __( 'Email Address *', 'aradz-themes' ), __( 'Phone Number *', 'aradz-themes' ), __( 'Subject', 'aradz-themes' ), __( 'Message', 'aradz-themes' ) ].map( function ( label, index ) {
								return createElement( 'div', { className: 'aradz-contact-form-editor__field' + ( index > 3 ? ' is-full' : '' ), key: 'field-' + index }, label );
							} ),
							createElement( 'div', { className: 'aradz-contact-form-editor__captcha is-full' }, __( 'Google reCAPTCHA v2 checkbox', 'aradz-themes' ) ),
							createElement( 'strong', { className: 'aradz-contact-form-editor__button' }, values.buttonText || __( 'Send Message', 'aradz-themes' ) )
						),
						createElement( 'figure', { className: 'aradz-contact-form-editor__media' }, image )
					)
				)
			);
		},
		save: function () { return null; }
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n );
