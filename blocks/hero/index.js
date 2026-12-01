( function ( blocks, element, blockEditor, components, i18n ) {
	'use strict';

	var createElement = element.createElement;
	var Fragment = element.Fragment;
	var InspectorControls = blockEditor.InspectorControls;
	var useBlockProps = blockEditor.useBlockProps;
	var PanelBody = components.PanelBody;
	var TextControl = components.TextControl;
	var TextareaControl = components.TextareaControl;
	var SelectControl = components.SelectControl;
	var ToggleControl = components.ToggleControl;
	var __ = i18n.__;
	var editorData = window.aradzSocialLinksEditorData || {};
	var socialLinkItems = Array.isArray( editorData.items ) ? editorData.items : [];
	var iconOptions = [
		{ label: __( 'Award', 'aradz-themes' ), value: 'fa-award' },
		{ label: __( 'Packaging', 'aradz-themes' ), value: 'fa-box-archive' },
		{ label: __( 'Ship', 'aradz-themes' ), value: 'fa-ship' },
		{ label: __( 'Document', 'aradz-themes' ), value: 'fa-file-contract' },
		{ label: __( 'Warehouse', 'aradz-themes' ), value: 'fa-warehouse' },
		{ label: __( 'Certificate', 'aradz-themes' ), value: 'fa-certificate' },
		{ label: __( 'Leaf', 'aradz-themes' ), value: 'fa-leaf' }
	];
	var heroAttributes = {
		badgeText: { type: 'string', default: 'Direct Origin Agricultural Exporter' },
		badgeIcon: { type: 'string', default: 'fa-award' },
		headlineLead: { type: 'string', default: 'Indonesian Premium' },
		headlineSpices: { type: 'string', default: 'Spices' },
		headlineGreen: { type: 'string', default: 'Green' },
		headlineCoffee: { type: 'string', default: 'Coffee' },
		headlineCoconut: { type: 'string', default: 'Coconut' },
		headlineEnding: { type: 'string', default: 'Derivatives' },
		introBrand: { type: 'string', default: 'PT Garuda Agri Indonesia' },
		introText: { type: 'string', default: 'supplies high-grade agricultural commodities directly from Indonesian farmer networks to global industrial buyers, food processors, and commodity traders worldwide.' },
		statistics: { type: 'array', default: [
			{ value: '100%', label: 'Direct Sourcing' },
			{ value: 'Grade A', label: 'Export Quality' },
			{ value: 'FCL / LCL', label: 'Global Shipping' }
		] },
		primaryButtonText: { type: 'string', default: 'Explore Product Catalog' },
		primaryButtonUrl: { type: 'string', default: '#products' },
		whatsappButtonText: { type: 'string', default: 'Instant WhatsApp Sales' },
		whatsappNumber: { type: 'string', default: '6281400423432' },
		showSocialLinks: { type: 'boolean', default: true },
		cardBadge: { type: 'string', default: 'Export Ready' },
		cardTitle: { type: 'string', default: '' },
		cardSubtitle: { type: 'string', default: 'Jakarta Head Office & Singapore Trading Hub' },
		details: { type: 'array', default: [
			{ icon: 'fa-box-archive', title: 'Bulk & OEM Packaging:', text: 'Jute bags with GrainPro, Flexitanks, Steel Drums, IBC Totes' },
			{ icon: 'fa-ship', title: 'Port of Loading:', text: 'Tanjung Priok, Jakarta (FOB, CFR, CIF terms)' },
			{ icon: 'fa-file-contract', title: 'Export Documentation:', text: 'COA, Phytosanitary Certificate, Bill of Lading, Fumigation' }
		] },
		cardFooterText: { type: 'string', default: 'Sample Requests Available' },
		cardFooterLinkText: { type: 'string', default: 'Get Specs' },
		cardFooterUrl: { type: 'string', default: '#rfq' }
	};

	function field( label, value, key, setAttributes, help ) {
		return createElement( TextControl, {
			label: label,
			value: value || '',
			help: help,
			onChange: function ( nextValue ) {
				var update = {};
				update[ key ] = nextValue;
				setAttributes( update );
			}
		} );
	}

	function arrayField( label, value, index, property, key, values, setAttributes ) {
		return createElement( TextControl, {
			label: label,
			value: value || '',
			onChange: function ( nextValue ) {
				var updated = values.slice();
				updated[index] = Object.assign( {}, updated[index], ( function () {
					var item = {};
					item[property] = nextValue;
					return item;
				} )() );
				var attributes = {};
				attributes[key] = updated;
				setAttributes( attributes );
			}
		} );
	}

	function iconField( label, value, index, key, values, setAttributes ) {
		return createElement( SelectControl, {
			label: label,
			value: value || 'fa-leaf',
			options: iconOptions,
			onChange: function ( nextValue ) {
				var updated = values.slice();
				updated[index] = Object.assign( {}, updated[index], { icon: nextValue } );
				var attributes = {};
				attributes[key] = updated;
				setAttributes( attributes );
			}
		} );
	}

	blocks.registerBlockType( 'aradz/hero', {
		attributes: heroAttributes,
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var statistics = attributes.statistics || [];
			var details = attributes.details || [];
			var blockProps = useBlockProps( { className: 'aradz-hero-editor' } );
			var panels = [
				createElement( PanelBody, { title: __( 'Badge', 'aradz-themes' ), initialOpen: true, key: 'badge' },
					field( __( 'Badge text', 'aradz-themes' ), attributes.badgeText, 'badgeText', setAttributes ),
					createElement( SelectControl, {
						label: __( 'Badge icon', 'aradz-themes' ),
						value: attributes.badgeIcon,
						options: iconOptions,
						onChange: function ( value ) { setAttributes( { badgeIcon: value } ); }
					} )
				),
				createElement( PanelBody, { title: __( 'Headline', 'aradz-themes' ), initialOpen: false, key: 'headline' },
					field( __( 'Leading text', 'aradz-themes' ), attributes.headlineLead, 'headlineLead', setAttributes ),
					field( __( 'Spices (red)', 'aradz-themes' ), attributes.headlineSpices, 'headlineSpices', setAttributes ),
					field( __( 'Green', 'aradz-themes' ), attributes.headlineGreen, 'headlineGreen', setAttributes ),
					field( __( 'Coffee (amber)', 'aradz-themes' ), attributes.headlineCoffee, 'headlineCoffee', setAttributes ),
					field( __( 'Coconut (green)', 'aradz-themes' ), attributes.headlineCoconut, 'headlineCoconut', setAttributes ),
					field( __( 'Ending text', 'aradz-themes' ), attributes.headlineEnding, 'headlineEnding', setAttributes )
				),
				createElement( PanelBody, { title: __( 'Description', 'aradz-themes' ), initialOpen: false, key: 'description' },
					field( __( 'Bold brand text', 'aradz-themes' ), attributes.introBrand, 'introBrand', setAttributes ),
					createElement( TextareaControl, {
						label: __( 'Description text', 'aradz-themes' ),
						value: attributes.introText || '',
						onChange: function ( value ) { setAttributes( { introText: value } ); }
					} )
				),
				createElement( PanelBody, { title: __( 'Statistics', 'aradz-themes' ), initialOpen: false, key: 'statistics' },
					statistics.map( function ( item, index ) {
						return createElement( 'div', { className: 'aradz-hero-editor-group', key: 'stat-' + index },
							createElement( 'strong', {}, __( 'Statistic', 'aradz-themes' ) + ' ' + ( index + 1 ) ),
							arrayField( __( 'Value', 'aradz-themes' ), item.value, index, 'value', 'statistics', statistics, setAttributes ),
							arrayField( __( 'Label', 'aradz-themes' ), item.label, index, 'label', 'statistics', statistics, setAttributes )
						);
					} )
				),
				createElement( PanelBody, { title: __( 'Buttons', 'aradz-themes' ), initialOpen: false, key: 'buttons' },
					field( __( 'Catalog button text', 'aradz-themes' ), attributes.primaryButtonText, 'primaryButtonText', setAttributes ),
					field( __( 'Catalog button link', 'aradz-themes' ), attributes.primaryButtonUrl, 'primaryButtonUrl', setAttributes ),
					field( __( 'WhatsApp button text', 'aradz-themes' ), attributes.whatsappButtonText, 'whatsappButtonText', setAttributes ),
					field( __( 'WhatsApp number (international format)', 'aradz-themes' ), attributes.whatsappNumber, 'whatsappNumber', setAttributes ),
					createElement( ToggleControl, {
						label: __( 'Show social links below the buttons', 'aradz-themes' ),
						checked: attributes.showSocialLinks !== false,
						onChange: function ( value ) { setAttributes( { showSocialLinks: value } ); }
					} )
				),
				createElement( PanelBody, { title: __( 'Export information card', 'aradz-themes' ), initialOpen: false, key: 'card' },
					field( __( 'Badge', 'aradz-themes' ), attributes.cardBadge, 'cardBadge', setAttributes ),
					field( __( 'Card heading (blank uses Header Settings brand name)', 'aradz-themes' ), attributes.cardTitle, 'cardTitle', setAttributes ),
					field( __( 'Card subtitle', 'aradz-themes' ), attributes.cardSubtitle, 'cardSubtitle', setAttributes ),
					details.map( function ( item, index ) {
						return createElement( 'div', { className: 'aradz-hero-editor-group', key: 'detail-' + index },
							createElement( 'strong', {}, __( 'Information row', 'aradz-themes' ) + ' ' + ( index + 1 ) ),
							iconField( __( 'Icon', 'aradz-themes' ), item.icon, index, 'details', details, setAttributes ),
							arrayField( __( 'Title', 'aradz-themes' ), item.title, index, 'title', 'details', details, setAttributes ),
							arrayField( __( 'Description', 'aradz-themes' ), item.text, index, 'text', 'details', details, setAttributes )
						);
					} ),
					field( __( 'Footer note', 'aradz-themes' ), attributes.cardFooterText, 'cardFooterText', setAttributes ),
					field( __( 'Footer link text', 'aradz-themes' ), attributes.cardFooterLinkText, 'cardFooterLinkText', setAttributes ),
					field( __( 'Footer link URL', 'aradz-themes' ), attributes.cardFooterUrl, 'cardFooterUrl', setAttributes )
				)
			];

			return createElement( Fragment, {},
				createElement( InspectorControls, {}, panels ),
				createElement( 'div', blockProps,
					createElement( 'div', { className: 'aradz-hero-editor-copy' },
						createElement( 'span', { className: 'aradz-hero-editor-badge' }, attributes.badgeText ),
						createElement( 'h2', {}, attributes.headlineLead + ' ' + attributes.headlineSpices + ', ' + attributes.headlineGreen + ' ' + attributes.headlineCoffee + ' & ' + attributes.headlineCoconut + ' ' + attributes.headlineEnding ),
						createElement( 'p', {}, ( attributes.introBrand || 'PT Garuda Agri Indonesia' ) + ' ' + attributes.introText ),
						createElement( 'div', { className: 'aradz-hero-editor-stats' }, statistics.map( function ( item, index ) {
							return createElement( 'div', { key: 'preview-stat-' + index }, createElement( 'b', {}, item.value ), createElement( 'span', {}, item.label ) );
						} ) ),
						createElement( 'div', { className: 'aradz-hero-editor-buttons' }, attributes.primaryButtonText, ' · ', attributes.whatsappButtonText ),
						attributes.showSocialLinks !== false && socialLinkItems.length ? createElement( 'div', { className: 'aradz-hero-editor-social-links' }, socialLinkItems.map( function ( item ) {
							return createElement( 'span', { className: 'aradz-hero-editor-social-link', key: item.id, title: item.label }, createElement( 'i', { className: 'fa-brands ' + item.icon, 'aria-hidden': true } ) );
						} ) ) : null
					),
					createElement( 'div', { className: 'aradz-hero-editor-card' },
						createElement( 'small', {}, attributes.cardBadge ),
						createElement( 'h3', {}, attributes.cardTitle || 'PT GARUDA AGRI INDONESIA' ),
						createElement( 'p', {}, attributes.cardSubtitle ),
						details.map( function ( item, index ) {
							return createElement( 'div', { className: 'aradz-hero-editor-detail', key: 'preview-detail-' + index }, createElement( 'b', {}, item.title ), createElement( 'span', {}, item.text ) );
						} )
					)
				)
			);
		},
		save: function () {
			return null;
		}
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n );
