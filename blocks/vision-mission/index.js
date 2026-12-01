( function ( blocks, element, blockEditor, components, i18n ) {
	'use strict';

	var createElement = element.createElement;
	var Fragment = element.Fragment;
	var InspectorControls = blockEditor.InspectorControls;
	var MediaUpload = blockEditor.MediaUpload;
	var MediaUploadCheck = blockEditor.MediaUploadCheck;
	var useBlockProps = blockEditor.useBlockProps;
	var Button = components.Button;
	var PanelBody = components.PanelBody;
	var SelectControl = components.SelectControl;
	var TextControl = components.TextControl;
	var TextareaControl = components.TextareaControl;
	var __ = i18n.__;
	var iconOptions = [
		{ label: __( 'Seedling', 'aradz-themes' ), value: 'fa-seedling' },
		{ label: __( 'Package', 'aradz-themes' ), value: 'fa-box' },
		{ label: __( 'Global trade', 'aradz-themes' ), value: 'fa-globe' },
		{ label: __( 'Sustainability', 'aradz-themes' ), value: 'fa-recycle' },
		{ label: __( 'Leaf', 'aradz-themes' ), value: 'fa-leaf' },
		{ label: __( 'Partnership', 'aradz-themes' ), value: 'fa-handshake' },
		{ label: __( 'Quality', 'aradz-themes' ), value: 'fa-award' },
		{ label: __( 'Shipping', 'aradz-themes' ), value: 'fa-ship' }
	];
	var defaultMissions = [
		{ icon: 'fa-seedling', text: 'Support local farmers and cooperatives by providing fair market access.' },
		{ icon: 'fa-box', text: 'Deliver consistent, high-quality agricultural products worldwide.' },
		{ icon: 'fa-globe', text: 'Build long-term partnerships with global buyers based on trust and reliability.' },
		{ icon: 'fa-recycle', text: 'Promote sustainable and ethical agricultural practices.' }
	];

	function edit( props ) {
		var values = props.attributes;
		var missions = Array.isArray( values.missions ) ? values.missions : defaultMissions;
		var classes = [ 'aradz-vision-mission', 'is-image-' + ( values.imagePosition || 'left' ), 'is-background-' + ( values.background || 'white' ) ];
		var blockProps = useBlockProps( { className: classes.join( ' ' ) } );
		var imageMarkup = values.imageUrl
			? createElement( 'img', { src: values.imageUrl, alt: values.imageAlt || '', className: 'aradz-vision-mission__image' } )
			: createElement( 'div', { className: 'aradz-vision-mission__placeholder' }, __( 'Select an image in block settings', 'aradz-themes' ) );

		function updateMission( index, key, value ) {
			var nextMissions = missions.slice();
			nextMissions[ index ] = Object.assign( {}, nextMissions[ index ] );
			nextMissions[ index ][ key ] = value;
			props.setAttributes( { missions: nextMissions } );
		}

		var missionControls = missions.map( function ( mission, index ) {
			return createElement( PanelBody, {
				title: __( 'Mission item', 'aradz-themes' ) + ' ' + ( index + 1 ),
				initialOpen: false,
				key: 'mission-' + index
			},
				createElement( SelectControl, {
					label: __( 'Icon', 'aradz-themes' ),
					value: mission.icon || 'fa-leaf',
					options: iconOptions,
					onChange: function ( value ) { updateMission( index, 'icon', value ); }
				} ),
				createElement( TextareaControl, {
					label: __( 'Mission text', 'aradz-themes' ),
					value: mission.text || '',
					onChange: function ( value ) { updateMission( index, 'text', value ); }
				} ),
				createElement( 'div', { className: 'aradz-vision-mission__editor-actions' },
					createElement( Button, {
						variant: 'tertiary',
						disabled: index === 0,
						onClick: function () {
							var nextMissions = missions.slice();
							var previous = nextMissions[ index - 1 ];
							nextMissions[ index - 1 ] = nextMissions[ index ];
							nextMissions[ index ] = previous;
							props.setAttributes( { missions: nextMissions } );
						}
					}, __( 'Move up', 'aradz-themes' ) ),
					createElement( Button, {
						variant: 'tertiary',
						disabled: index === missions.length - 1,
						onClick: function () {
							var nextMissions = missions.slice();
							var following = nextMissions[ index + 1 ];
							nextMissions[ index + 1 ] = nextMissions[ index ];
							nextMissions[ index ] = following;
							props.setAttributes( { missions: nextMissions } );
						}
					}, __( 'Move down', 'aradz-themes' ) ),
					createElement( Button, {
						variant: 'tertiary',
						isDestructive: true,
						onClick: function () {
							props.setAttributes( { missions: missions.filter( function ( item, itemIndex ) { return itemIndex !== index; } ) } );
						}
					}, __( 'Remove', 'aradz-themes' ) )
				)
			);
		} );

		var inspector = [
			createElement( PanelBody, { title: __( 'Vision content', 'aradz-themes' ), initialOpen: true, key: 'vision' },
				createElement( TextControl, {
					label: __( 'Section HTML ID', 'aradz-themes' ),
					value: values.sectionId || '',
					onChange: function ( value ) { props.setAttributes( { sectionId: value } ); }
				} ),
				createElement( TextControl, {
					label: __( 'Vision heading', 'aradz-themes' ),
					value: values.visionTitle || '',
					onChange: function ( value ) { props.setAttributes( { visionTitle: value } ); }
				} ),
				createElement( TextareaControl, {
					label: __( 'Vision text', 'aradz-themes' ),
					value: values.visionText || '',
					onChange: function ( value ) { props.setAttributes( { visionText: value } ); }
				} ),
				createElement( TextControl, {
					label: __( 'Mission heading', 'aradz-themes' ),
					value: values.missionTitle || '',
					onChange: function ( value ) { props.setAttributes( { missionTitle: value } ); }
				} )
			),
			createElement( PanelBody, { title: __( 'Image and layout', 'aradz-themes' ), initialOpen: false, key: 'image' },
				createElement( MediaUploadCheck, {}, createElement( MediaUpload, {
					allowedTypes: [ 'image' ],
					value: values.imageId || 0,
					onSelect: function ( media ) {
						props.setAttributes( { imageId: media.id || 0, imageUrl: media.url || '', imageAlt: media.alt || media.alt_text || '' } );
					},
					render: function ( mediaProps ) {
						return createElement( Button, { variant: 'secondary', onClick: mediaProps.open }, values.imageUrl ? __( 'Replace image', 'aradz-themes' ) : __( 'Select image', 'aradz-themes' ) );
					}
				} ) ),
				values.imageUrl ? createElement( Button, { variant: 'tertiary', isDestructive: true, onClick: function () { props.setAttributes( { imageId: 0, imageUrl: '', imageAlt: '' } ); } }, __( 'Remove image', 'aradz-themes' ) ) : null,
				createElement( TextControl, {
					label: __( 'Image alternative text', 'aradz-themes' ),
					value: values.imageAlt || '',
					onChange: function ( value ) { props.setAttributes( { imageAlt: value } ); }
				} ),
				createElement( SelectControl, {
					label: __( 'Image position', 'aradz-themes' ),
					value: values.imagePosition || 'left',
					options: [ { label: __( 'Left', 'aradz-themes' ), value: 'left' }, { label: __( 'Right', 'aradz-themes' ), value: 'right' } ],
					onChange: function ( value ) { props.setAttributes( { imagePosition: value } ); }
				} ),
				createElement( SelectControl, {
					label: __( 'Background', 'aradz-themes' ),
					value: values.background || 'white',
					options: [
						{ label: __( 'White', 'aradz-themes' ), value: 'white' },
						{ label: __( 'Cream', 'aradz-themes' ), value: 'cream' },
						{ label: __( 'Sand', 'aradz-themes' ), value: 'sand' }
					],
					onChange: function ( value ) { props.setAttributes( { background: value } ); }
				} )
			),
			createElement( PanelBody, { title: __( 'Mission items', 'aradz-themes' ), initialOpen: false, key: 'missions' },
				missionControls,
				missions.length < 6 ? createElement( Button, {
					variant: 'secondary',
					onClick: function () { props.setAttributes( { missions: missions.concat( [ { icon: 'fa-leaf', text: '' } ] ) } ); }
				}, __( 'Add mission item', 'aradz-themes' ) ) : null
			)
		];

		return createElement( Fragment, {},
			createElement( InspectorControls, {}, inspector ),
			createElement( 'section', blockProps,
				createElement( 'div', { className: 'aradz-vision-mission__inner' },
					createElement( 'figure', { className: 'aradz-vision-mission__media' }, imageMarkup ),
					createElement( 'div', { className: 'aradz-vision-mission__content' },
						createElement( 'div', { className: 'aradz-vision-mission__vision' },
							createElement( 'h2', { className: 'aradz-vision-mission__title' }, values.visionTitle || __( 'Our Vision', 'aradz-themes' ) ),
							createElement( 'p', { className: 'aradz-vision-mission__text' }, values.visionText || __( 'Add your company vision in the block settings.', 'aradz-themes' ) )
						),
						createElement( 'div', { className: 'aradz-vision-mission__mission' },
							createElement( 'h2', { className: 'aradz-vision-mission__title' }, values.missionTitle || __( 'Our Mission', 'aradz-themes' ) ),
							createElement( 'ul', { className: 'aradz-vision-mission__list' }, missions.map( function ( mission, index ) {
								return createElement( 'li', { className: 'aradz-vision-mission__item', key: 'preview-' + index },
									createElement( 'span', { className: 'aradz-vision-mission__icon' }, createElement( 'i', { className: 'fa-solid ' + ( mission.icon || 'fa-leaf' ), 'aria-hidden': 'true' } ) ),
									createElement( 'span', {}, mission.text || __( 'Add a mission statement in the block settings.', 'aradz-themes' ) )
								);
							} ) )
						)
					)
				)
			)
		);
	}

	blocks.registerBlockType( 'aradz/vision-mission', {
		attributes: {
			sectionId: { type: 'string', default: 'vision-mission' },
			imageId: { type: 'number', default: 0 },
			imageUrl: { type: 'string', default: '' },
			imageAlt: { type: 'string', default: '' },
			imagePosition: { type: 'string', default: 'left' },
			background: { type: 'string', default: 'white' },
			visionTitle: { type: 'string', default: 'Our Vision' },
			visionText: { type: 'string', default: 'To become a leading Indonesian exporter of agricultural products, starting with spices, while promoting sustainability, farmer empowerment, and global trade partnerships.' },
			missionTitle: { type: 'string', default: 'Our Mission' },
			missions: { type: 'array', default: defaultMissions }
		},
		edit: edit,
		save: function () { return null; }
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n );
