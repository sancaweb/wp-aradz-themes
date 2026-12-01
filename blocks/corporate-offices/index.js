( function ( blocks, element, blockEditor, components, i18n ) {
	var createElement = element.createElement;
	var Fragment = element.Fragment;
	var InspectorControls = blockEditor.InspectorControls;
	var useBlockProps = blockEditor.useBlockProps;
	var PanelBody = components.PanelBody;
	var TextControl = components.TextControl;
	var TextareaControl = components.TextareaControl;
	var SelectControl = components.SelectControl;
	var Button = components.Button;
	var __ = i18n.__;

	var defaultOffices = [
		{ countryCode: 'id', name: 'PT GARUDA AGRI INDONESIA', subtitle: 'Indonesian Head Office & Procurement', address: 'Jl TB Simatupang No.36, Cilandak Barat, Cilandak, Jakarta Selatan, DKI Jakarta 12430, Indonesia', website: 'https://www.garudaagriindonesia.id', email: 'sales@garudaagriindonesia.id', phone: '+62 814-0042-3432', accent: 'red' },
		{ countryCode: 'sg', name: 'GMK ENTERPRISE PTE LTD', subtitle: 'Singapore International Trade Hub', address: 'Blk 3025 Ubi Road 3, #02-115, Singapore 408653', website: 'https://www.gmkepl.com', email: 'sales@gmkepl.com', phone: '+65 8933-1126', accent: 'amber' }
	];

	var attributes = {
		sectionId: { type: 'string' },
		eyebrow: { type: 'string' },
		title: { type: 'string' },
		description: { type: 'string' },
		offices: { type: 'array' }
	};

	function defaults() {
		return {
			sectionId: 'contact',
			eyebrow: 'Global Trade Infrastructure',
			title: 'Our Corporate Offices',
			description: 'Operating with head offices in Indonesia for direct origin sourcing and a trade hub in Singapore for seamless international transactions.',
			offices: defaultOffices
		};
	}

	function updateOffice( offices, index, property, value, setAttributes ) {
		var updated = offices.slice();
		updated[ index ] = Object.assign( {}, updated[ index ] || {}, ( function () {
			var field = {};
			field[ property ] = value;
			return field;
		} )() );
		setAttributes( { offices: updated } );
	}

	function officeCountryCode( office ) {
		if ( office && ( office.countryCode === 'id' || office.countryCode === 'sg' ) ) {
			return office.countryCode;
		}
		var details = [ office && office.address, office && office.subtitle, office && office.phone ].join( ' ' ).toLowerCase();
		if ( details.indexOf( 'indonesia' ) !== -1 || details.indexOf( 'jakarta' ) !== -1 || details.indexOf( '+62' ) !== -1 ) {
			return 'id';
		}
		if ( details.indexOf( 'singapore' ) !== -1 || details.indexOf( '+65' ) !== -1 ) {
			return 'sg';
		}
		return '';
	}

	function officeFlagPreview( countryCode ) {
		if ( countryCode === 'id' ) {
			return createElement( 'span', { className: 'aradz-office-flag aradz-office-flag--id', role: 'img', 'aria-label': __( 'Flag of Indonesia', 'aradz-themes' ) } );
		}
		if ( countryCode === 'sg' ) {
			return createElement( 'span', { className: 'aradz-office-flag aradz-office-flag--sg', role: 'img', 'aria-label': __( 'Flag of Singapore', 'aradz-themes' ) },
				createElement( 'span', { className: 'aradz-office-flag__crescent', 'aria-hidden': 'true' } ),
				createElement( 'span', { className: 'aradz-office-flag__stars', 'aria-hidden': 'true' }, '★★★★★' )
			);
		}
		return null;
	}

	function officeField( office, index, offices, property, label, setAttributes, type ) {
		return createElement( TextControl, {
			label: label,
			type: type || 'text',
			value: office[ property ] || '',
			onChange: function ( value ) { updateOffice( offices, index, property, value, setAttributes ); }
		} );
	}

	function officePanel( office, index, offices, setAttributes ) {
		var item = office || {};
		return createElement( PanelBody, {
			title: ( index + 1 ) + '. ' + ( item.name || __( 'New office', 'aradz-themes' ) ),
			initialOpen: 0 === index,
			key: 'office-' + index
		},
			createElement( 'div', { className: 'aradz-office-editor-actions' },
				createElement( Button, { variant: 'tertiary', disabled: 0 === index, onClick: function () {
					var updated = offices.slice();
					var moved = updated.splice( index, 1 )[0];
					updated.splice( index - 1, 0, moved );
					setAttributes( { offices: updated } );
				} }, __( 'Move up', 'aradz-themes' ) ),
				createElement( Button, { variant: 'tertiary', disabled: index === offices.length - 1, onClick: function () {
					var updated = offices.slice();
					var moved = updated.splice( index, 1 )[0];
					updated.splice( index + 1, 0, moved );
					setAttributes( { offices: updated } );
				} }, __( 'Move down', 'aradz-themes' ) ),
				createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function () {
					setAttributes( { offices: offices.filter( function ( unused, officeIndex ) { return officeIndex !== index; } ) } );
				} }, __( 'Remove office', 'aradz-themes' ) )
			),
		createElement( SelectControl, {
			label: __( 'Country flag', 'aradz-themes' ),
			value: officeCountryCode( item ),
			options: [
				{ label: __( 'No flag', 'aradz-themes' ), value: '' },
				{ label: __( 'Indonesia', 'aradz-themes' ), value: 'id' },
				{ label: __( 'Singapore', 'aradz-themes' ), value: 'sg' }
			],
			onChange: function ( value ) { updateOffice( offices, index, 'countryCode', value, setAttributes ); }
		} ),
			officeField( item, index, offices, 'name', __( 'Company name', 'aradz-themes' ), setAttributes ),
			officeField( item, index, offices, 'subtitle', __( 'Office role / subtitle', 'aradz-themes' ), setAttributes ),
			createElement( TextareaControl, { label: __( 'Address', 'aradz-themes' ), value: item.address || '', onChange: function ( value ) { updateOffice( offices, index, 'address', value, setAttributes ); } } ),
			officeField( item, index, offices, 'website', __( 'Website URL', 'aradz-themes' ), setAttributes, 'url' ),
			officeField( item, index, offices, 'email', __( 'Email address', 'aradz-themes' ), setAttributes, 'email' ),
			officeField( item, index, offices, 'phone', __( 'WhatsApp phone number', 'aradz-themes' ), setAttributes, 'tel' ),
			createElement( SelectControl, {
				label: __( 'Accent color', 'aradz-themes' ),
				value: item.accent || 'red',
				options: [
					{ label: __( 'Brand red', 'aradz-themes' ), value: 'red' },
					{ label: __( 'Amber', 'aradz-themes' ), value: 'amber' },
					{ label: __( 'Green', 'aradz-themes' ), value: 'green' }
				],
				onChange: function ( value ) { updateOffice( offices, index, 'accent', value, setAttributes ); }
			} )
		);
	}

	blocks.registerBlockType( 'aradz/corporate-offices', {
		title: __( 'Aradz Corporate Offices', 'aradz-themes' ),
		icon: 'building',
		category: 'design',
		attributes: attributes,
		edit: function ( props ) {
			var values = Object.assign( {}, defaults(), props.attributes );
			var offices = Array.isArray( values.offices ) ? values.offices : defaultOffices;
			var blockProps = useBlockProps( { className: 'aradz-corporate-offices-editor' } );
			var inspector = [
				createElement( PanelBody, { title: __( 'Section heading', 'aradz-themes' ), initialOpen: true, key: 'heading' },
					createElement( TextControl, { label: __( 'Section HTML ID', 'aradz-themes' ), value: values.sectionId || '', onChange: function ( value ) { props.setAttributes( { sectionId: value } ); } } ),
					createElement( TextControl, { label: __( 'Eyebrow text', 'aradz-themes' ), value: values.eyebrow || '', onChange: function ( value ) { props.setAttributes( { eyebrow: value } ); } } ),
					createElement( TextControl, { label: __( 'Section title', 'aradz-themes' ), value: values.title || '', onChange: function ( value ) { props.setAttributes( { title: value } ); } } ),
					createElement( TextareaControl, { label: __( 'Introductory description', 'aradz-themes' ), value: values.description || '', onChange: function ( value ) { props.setAttributes( { description: value } ); } } )
				),
				createElement( PanelBody, { title: __( 'Office cards', 'aradz-themes' ), initialOpen: false, key: 'offices' },
					createElement( 'p', { className: 'description' }, __( 'Edit each office contact, change the accent color, or reorder the cards.', 'aradz-themes' ) ),
					offices.map( function ( office, index ) { return officePanel( office, index, offices, props.setAttributes ); } ),
					createElement( Button, { variant: 'primary', disabled: offices.length >= 12, onClick: function () {
						props.setAttributes( { offices: offices.concat( [ { countryCode: '', name: '', subtitle: '', address: '', website: '', email: '', phone: '', accent: 'red' } ] ) } );
					} }, __( 'Add office', 'aradz-themes' ) )
				)
			];

			return createElement( Fragment, {},
				createElement( InspectorControls, {}, inspector ),
				createElement( 'section', blockProps,
					createElement( 'div', { className: 'aradz-office-editor-heading' },
						createElement( 'span', {}, values.eyebrow ),
						createElement( 'h2', {}, values.title ),
						createElement( 'p', {}, values.description )
					),
					createElement( 'div', { className: 'aradz-office-editor-grid' }, offices.map( function ( office, index ) {
						return createElement( 'article', { className: 'aradz-office-editor-card', key: 'preview-' + index },
							createElement( 'span', { className: 'aradz-office-editor-flag' }, officeFlagPreview( officeCountryCode( office ) ) || __( 'No flag', 'aradz-themes' ) ),
							createElement( 'div', {},
								createElement( 'strong', {}, office.name || __( 'Company name', 'aradz-themes' ) ),
								createElement( 'span', {}, office.subtitle || __( 'Office role / subtitle', 'aradz-themes' ) ),
								createElement( 'p', {}, office.address || __( 'Office address', 'aradz-themes' ) ),
								createElement( 'small', {}, [ office.website, office.email, office.phone ].filter( Boolean ).join( ' · ' ) )
							)
						);
					} ) )
				)
			);
		},
		save: function () { return null; }
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n );
