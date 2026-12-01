( function ( blocks, element, blockEditor, components, i18n ) {
	var createElement = element.createElement;
	var Fragment = element.Fragment;
	var InspectorControls = blockEditor.InspectorControls;
	var useBlockProps = blockEditor.useBlockProps;
	var PanelBody = components.PanelBody;
	var TextControl = components.TextControl;
	var TextareaControl = components.TextareaControl;
	var ToggleControl = components.ToggleControl;
	var SelectControl = components.SelectControl;
	var RangeControl = components.RangeControl;
	var CheckboxControl = components.CheckboxControl;
	var __ = i18n.__;

	var attributes = {
		sectionId: { type: 'string' },
		eyebrow: { type: 'string' },
		title: { type: 'string' },
		description: { type: 'string' },
		categoryIds: { type: 'array' },
		displayCount: { type: 'number' },
		orderBy: { type: 'string' },
		order: { type: 'string' },
		columns: { type: 'number' },
		showSearch: { type: 'boolean' },
		searchPlaceholder: { type: 'string' },
		showFilters: { type: 'boolean' },
		allLabel: { type: 'string' },
		showBadges: { type: 'boolean' },
		showDescription: { type: 'boolean' },
		showProductLink: { type: 'boolean' },
		productLinkText: { type: 'string' },
		emptyMessage: { type: 'string' }
	};

	function defaults() {
		return {
			sectionId: 'products',
			eyebrow: 'Agricultural Export Catalog',
			title: 'Our Product Portfolio',
			description: 'Browse our export-ready products from Indonesian agricultural producers.',
			categoryIds: [],
			displayCount: 13,
			orderBy: 'menu_order',
			order: 'ASC',
			columns: 4,
			showSearch: true,
			searchPlaceholder: 'Search products...',
			showFilters: true,
			allLabel: 'All',
			showBadges: true,
			showDescription: true,
			showProductLink: true,
			productLinkText: 'View Product',
			emptyMessage: 'No published WooCommerce products found.'
		};
	}

	function inputField( label, values, key, setAttributes ) {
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

	function textAreaField( label, values, key, setAttributes ) {
		return createElement( TextareaControl, {
			label: label,
			value: values[ key ] || '',
			onChange: function ( value ) {
				var update = {};
				update[ key ] = value;
				setAttributes( update );
			}
		} );
	}

	function toggleField( label, values, key, setAttributes ) {
		return createElement( ToggleControl, {
			label: label,
			checked: Boolean( values[ key ] ),
			onChange: function ( value ) {
				var update = {};
				update[ key ] = value;
				setAttributes( update );
			}
		} );
	}

	blocks.registerBlockType( 'aradz/product-portfolio', {
		title: __( 'Aradz Product Portfolio', 'aradz-themes' ),
		icon: 'products',
		category: 'design',
		attributes: attributes,
		edit: function ( props ) {
			var values = Object.assign( {}, defaults(), props.attributes );
			var blockProps = useBlockProps( { className: 'aradz-product-portfolio-editor' } );
			var categoryTerms = window.aradzProductPortfolioEditorData && Array.isArray( window.aradzProductPortfolioEditorData.categories )
				? window.aradzProductPortfolioEditorData.categories
				: [];
			var selectedCategoryIds = Array.isArray( values.categoryIds )
				? values.categoryIds.map( function ( id ) { return parseInt( id, 10 ); } )
				: [];
			var selectedTerms = ( categoryTerms || [] ).filter( function ( term ) {
				return selectedCategoryIds.indexOf( parseInt( term.id, 10 ) ) !== -1;
			} );
			var categoryControls = categoryTerms && categoryTerms.length
				? categoryTerms.map( function ( term ) {
					var termId = parseInt( term.id, 10 );
					return createElement( CheckboxControl, {
						key: 'category-' + termId,
						label: term.name,
						checked: selectedCategoryIds.indexOf( termId ) !== -1,
						onChange: function ( checked ) {
							var nextIds = selectedCategoryIds.filter( function ( id ) { return id !== termId; } );
							if ( checked ) {
								nextIds.push( termId );
							}
							props.setAttributes( { categoryIds: nextIds } );
						}
					} );
				} )
			: createElement( 'p', { className: 'description' }, __( 'No WooCommerce product categories found. Products will be queried from all categories.', 'aradz-themes' ) );

			var inspector = [
				createElement( PanelBody, { title: __( 'Section heading', 'aradz-themes' ), initialOpen: true, key: 'heading' },
					inputField( __( 'Section HTML ID', 'aradz-themes' ), values, 'sectionId', props.setAttributes ),
					inputField( __( 'Eyebrow text', 'aradz-themes' ), values, 'eyebrow', props.setAttributes ),
					inputField( __( 'Section title', 'aradz-themes' ), values, 'title', props.setAttributes ),
					textAreaField( __( 'Introductory description', 'aradz-themes' ), values, 'description', props.setAttributes )
				),
				createElement( PanelBody, { title: __( 'WooCommerce products', 'aradz-themes' ), initialOpen: false, key: 'source' },
					createElement( 'p', { className: 'description' }, __( 'Cards are loaded from published WooCommerce products visible in the catalog. The WooCommerce out-of-stock display setting is respected. Leave categories unchecked to include all categories.', 'aradz-themes' ) ),
					createElement( 'fieldset', { className: 'aradz-portfolio-category-list' },
						createElement( 'legend', {}, __( 'Include product categories', 'aradz-themes' ) ),
						categoryControls
					),
					createElement( RangeControl, {
						label: __( 'Maximum products', 'aradz-themes' ),
						value: values.displayCount,
						min: 1,
						max: 50,
						onChange: function ( value ) { props.setAttributes( { displayCount: value || 1 } ); }
					} ),
					createElement( SelectControl, {
						label: __( 'Sort products by', 'aradz-themes' ),
						value: values.orderBy,
						options: [
							{ label: __( 'Menu order', 'aradz-themes' ), value: 'menu_order' },
							{ label: __( 'Date added', 'aradz-themes' ), value: 'date' },
							{ label: __( 'Product name', 'aradz-themes' ), value: 'title' },
							{ label: __( 'Popularity', 'aradz-themes' ), value: 'popularity' },
							{ label: __( 'Rating', 'aradz-themes' ), value: 'rating' }
						],
						onChange: function ( value ) { props.setAttributes( { orderBy: value } ); }
					} ),
					createElement( SelectControl, {
						label: __( 'Sort direction', 'aradz-themes' ),
						value: values.order,
						options: [
							{ label: __( 'Ascending', 'aradz-themes' ), value: 'ASC' },
							{ label: __( 'Descending', 'aradz-themes' ), value: 'DESC' }
						],
						onChange: function ( value ) { props.setAttributes( { order: value } ); }
					} )
				),
				createElement( PanelBody, { title: __( 'Search and category filters', 'aradz-themes' ), initialOpen: false, key: 'filters' },
					toggleField( __( 'Show search field', 'aradz-themes' ), values, 'showSearch', props.setAttributes ),
					inputField( __( 'Search placeholder', 'aradz-themes' ), values, 'searchPlaceholder', props.setAttributes ),
					toggleField( __( 'Show category filters', 'aradz-themes' ), values, 'showFilters', props.setAttributes ),
					inputField( __( 'All products label', 'aradz-themes' ), values, 'allLabel', props.setAttributes )
				),
				createElement( PanelBody, { title: __( 'Product card display', 'aradz-themes' ), initialOpen: false, key: 'display' },
					createElement( SelectControl, {
						label: __( 'Large-screen columns', 'aradz-themes' ),
						value: String( values.columns ),
						options: [ { label: '2', value: '2' }, { label: '3', value: '3' }, { label: '4', value: '4' } ],
						onChange: function ( value ) { props.setAttributes( { columns: parseInt( value, 10 ) } ); }
					} ),
					toggleField( __( 'Show product category badge', 'aradz-themes' ), values, 'showBadges', props.setAttributes ),
					toggleField( __( 'Show product short description', 'aradz-themes' ), values, 'showDescription', props.setAttributes ),
					toggleField( __( 'Show product page link', 'aradz-themes' ), values, 'showProductLink', props.setAttributes ),
					inputField( __( 'Product link text', 'aradz-themes' ), values, 'productLinkText', props.setAttributes ),
					inputField( __( 'No-products message', 'aradz-themes' ), values, 'emptyMessage', props.setAttributes )
				)
			];

			return createElement( Fragment, {},
				createElement( InspectorControls, {}, inspector ),
				createElement( 'section', blockProps,
					createElement( 'div', { className: 'aradz-portfolio-editor-heading' },
						createElement( 'span', {}, values.eyebrow ),
						createElement( 'h2', {}, values.title ),
						createElement( 'p', {}, values.description )
					),
					createElement( 'div', { className: 'aradz-portfolio-editor-source' },
						createElement( 'strong', {}, __( 'WooCommerce product catalog', 'aradz-themes' ) ),
						createElement( 'span', {}, __( 'Up to ', 'aradz-themes' ) + values.displayCount + __( ' products', 'aradz-themes' ) ),
						createElement( 'p', {}, selectedTerms.length
							? selectedTerms.map( function ( term ) { return term.name; } ).join( ', ' )
							: __( 'All product categories', 'aradz-themes' ) ),
						createElement( 'small', {}, __( 'Product cards are rendered from WooCommerce on the page.', 'aradz-themes' ) )
					),
					values.showFilters && categoryTerms && categoryTerms.length
						? createElement( 'div', { className: 'aradz-portfolio-editor-filter' },
							[ values.allLabel ].concat( selectedTerms.length ? selectedTerms.map( function ( term ) { return term.name; } ) : categoryTerms.slice( 0, 4 ).map( function ( term ) { return term.name; } ) ).join( ' · ' )
						)
						: null
				)
			);
		},
		save: function () { return null; }
	} );
	} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n );
