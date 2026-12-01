( function ( blocks, element, blockEditor, components, i18n ) {
	var createElement = element.createElement;
	var Fragment = element.Fragment;
	var useState = element.useState;
	var InspectorControls = blockEditor.InspectorControls;
	var useBlockProps = blockEditor.useBlockProps;
	var PanelBody = components.PanelBody;
	var TextControl = components.TextControl;
	var TextareaControl = components.TextareaControl;
	var ToggleControl = components.ToggleControl;
	var SelectControl = components.SelectControl;
	var CheckboxControl = components.CheckboxControl;
	var Button = components.Button;
	var __ = i18n.__;

	var attributes = {
		sectionId: { type: 'string' },
		eyebrow: { type: 'string' },
		title: { type: 'string' },
		description: { type: 'string' },
		categoryIds: { type: 'array' },
		manualProducts: { type: 'object' },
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
			sectionId: 'products-manual',
			eyebrow: 'Agricultural Export Catalog',
			title: 'Our Product Portfolio',
			description: 'Browse our export-ready products from Indonesian agricultural producers.',
			categoryIds: [],
			manualProducts: { all: [] },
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

	function ManualProductOrderControl( props ) {
		var searchState = useState( '' );
		var selectedState = useState( '' );
		var search = searchState[ 0 ];
		var setSearch = searchState[ 1 ];
		var selectedId = selectedState[ 0 ];
		var setSelectedId = selectedState[ 1 ];
		var selectedIds = Array.isArray( props.productIds ) ? props.productIds : [];
		var products = Array.isArray( props.products ) ? props.products : [];
		var query = search.trim().toLowerCase();
		var matches = query.length >= 2 ? products.filter( function ( product ) {
			var text = ( product.name + ' ' + ( product.sku || '' ) ).toLowerCase();
			return text.indexOf( query ) !== -1;
		} ).slice( 0, 50 ) : [];
		var options = [ { label: __( 'Select a product', 'aradz-themes' ), value: '' } ].concat( matches.map( function ( product ) {
			return {
				label: product.name + ( product.sku ? ' — ' + product.sku : '' ),
				value: String( product.id )
			};
		} ) );
		var selectedProduct = products.filter( function ( product ) {
			return String( product.id ) === selectedId;
		} )[ 0 ];
		var alreadyAdded = selectedIds.indexOf( parseInt( selectedId, 10 ) ) !== -1;

		function addSelectedProduct() {
			if ( ! selectedProduct || alreadyAdded || selectedIds.length >= 50 ) {
				return;
			}
			props.onChange( selectedIds.concat( [ parseInt( selectedId, 10 ) ] ) );
			setSelectedId( '' );
		}

		function moveProduct( index, offset ) {
			var next = selectedIds.slice();
			var target = index + offset;
			if ( target < 0 || target >= next.length ) {
				return;
			}
			var moved = next.splice( index, 1 )[ 0 ];
			next.splice( target, 0, moved );
			props.onChange( next );
		}

		function productLabel( productId ) {
			var product = products.filter( function ( item ) {
				return parseInt( item.id, 10 ) === parseInt( productId, 10 );
			} )[ 0 ];
			return product ? product.name : __( 'Product', 'aradz-themes' ) + ' #' + productId;
		}

		return createElement( 'div', { className: 'aradz-manual-product-order' },
			createElement( 'h4', {}, props.title ),
			createElement( TextControl, {
				label: __( 'Search product by name or SKU', 'aradz-themes' ),
				value: search,
				onChange: function ( value ) {
					setSearch( value );
					setSelectedId( '' );
				}
			} ),
			query.length < 2
				? createElement( 'p', { className: 'description' }, __( 'Type at least two characters to find a product.', 'aradz-themes' ) )
				: null,
			query.length >= 2 && ! matches.length
				? createElement( 'p', { className: 'description' }, __( 'No matching published catalog products.', 'aradz-themes' ) )
				: null,
			matches.length
				? createElement( SelectControl, {
					label: __( 'Product', 'aradz-themes' ),
					value: selectedId,
					options: options,
					onChange: setSelectedId
				} )
				: null,
			createElement( Button, {
				isSecondary: true,
				disabled: ! selectedProduct || alreadyAdded || selectedIds.length >= 50,
				onClick: addSelectedProduct
			}, __( 'Add to order', 'aradz-themes' ) ),
			selectedIds.length >= 50
				? createElement( 'p', { className: 'description' }, __( 'A maximum of 50 products can be assigned to each tab.', 'aradz-themes' ) )
				: null,
			selectedIds.length
				? createElement( 'ol', { className: 'aradz-manual-product-order-list' }, selectedIds.map( function ( productId, index ) {
					return createElement( 'li', { key: String( productId ) },
						createElement( 'span', {}, ( index + 1 ) + '. ' + productLabel( productId ) ),
						createElement( 'div', { className: 'aradz-manual-product-order-actions' },
							createElement( Button, {
								isSecondary: true,
								label: __( 'Move up', 'aradz-themes' ),
								disabled: 0 === index,
								onClick: function () { moveProduct( index, -1 ); }
							}, '↑' ),
							createElement( Button, {
								isSecondary: true,
								label: __( 'Move down', 'aradz-themes' ),
								disabled: index === selectedIds.length - 1,
								onClick: function () { moveProduct( index, 1 ); }
							}, '↓' ),
							createElement( Button, {
								isTertiary: true,
								label: __( 'Remove product', 'aradz-themes' ),
								onClick: function () {
									props.onChange( selectedIds.filter( function (id) { return id !== productId; } ) );
								}
							}, __( 'Remove', 'aradz-themes' ) )
						)
					);
				} ) )
				: createElement( 'p', { className: 'description' }, __( 'No products assigned to this tab yet.', 'aradz-themes' ) )
		);
	}

	blocks.registerBlockType( 'aradz/product-portfolio-manual', {
		title: __( 'Aradz Product Portfolio Manual', 'aradz-themes' ),
		icon: 'products',
		category: 'design',
		attributes: attributes,
		edit: function ( props ) {
			var values = Object.assign( {}, defaults(), props.attributes );
			var blockProps = useBlockProps( { className: 'aradz-product-portfolio-editor' } );
			var editorData = window.aradzProductPortfolioManualEditorData || {};
			var categoryTerms = Array.isArray( editorData.categories ) ? editorData.categories : [];
			var products = Array.isArray( editorData.products ) ? editorData.products : [];
			var manualProducts = values.manualProducts && 'object' === typeof values.manualProducts ? values.manualProducts : { all: [] };
			var selectedCategoryIds = Array.isArray( values.categoryIds )
				? values.categoryIds.map( function ( id ) { return parseInt( id, 10 ); } )
				: [];
			var selectedTerms = categoryTerms.filter( function ( term ) {
				return selectedCategoryIds.indexOf( parseInt( term.id, 10 ) ) !== -1;
			} );
			var categoryControls = categoryTerms.length
				? categoryTerms.map( function ( term ) {
					var termId = parseInt( term.id, 10 );
					return createElement( CheckboxControl, {
						key: 'category-' + termId,
						label: term.name,
						checked: selectedCategoryIds.indexOf( termId ) !== -1,
						onChange: function ( checked ) {
							var nextIds = selectedCategoryIds.filter( function ( id ) { return id !== termId; } );
						var nextProducts = Object.assign( {}, manualProducts );
						if ( checked ) {
							nextIds.push( termId );
							if ( ! Array.isArray( nextProducts[ String( termId ) ] ) ) {
								nextProducts[ String( termId ) ] = [];
							}
						} else {
							delete nextProducts[ String( termId ) ];
						}
						props.setAttributes( { categoryIds: nextIds, manualProducts: nextProducts } );
						}
					} );
				} )
				: createElement( 'p', { className: 'description' }, __( 'No WooCommerce product categories found.', 'aradz-themes' ) );

			function updateManualProducts( key, productIds ) {
				var next = Object.assign( {}, manualProducts );
				next[ key ] = productIds;
				props.setAttributes( { manualProducts: next } );
			}

			var productOrderControls = [
				createElement( ManualProductOrderControl, {
					key: 'manual-order-all',
					title: values.allLabel || __( 'All products tab', 'aradz-themes' ),
					productIds: Array.isArray( manualProducts.all ) ? manualProducts.all : [],
					products: products,
					onChange: function ( ids ) { updateManualProducts( 'all', ids ); }
				} )
			];
			selectedTerms.forEach( function ( term ) {
				var key = String( parseInt( term.id, 10 ) );
				productOrderControls.push( createElement( ManualProductOrderControl, {
					key: 'manual-order-' + key,
					title: term.name,
					productIds: Array.isArray( manualProducts[ key ] ) ? manualProducts[ key ] : [],
					products: products,
					onChange: function ( ids ) { updateManualProducts( key, ids ); }
				} ) );
			} );

			var inspector = [
				createElement( PanelBody, { title: __( 'Section heading', 'aradz-themes' ), initialOpen: true, key: 'heading' },
					inputField( __( 'Section HTML ID', 'aradz-themes' ), values, 'sectionId', props.setAttributes ),
					inputField( __( 'Eyebrow text', 'aradz-themes' ), values, 'eyebrow', props.setAttributes ),
					inputField( __( 'Section title', 'aradz-themes' ), values, 'title', props.setAttributes ),
					textAreaField( __( 'Introductory description', 'aradz-themes' ), values, 'description', props.setAttributes )
				),
				createElement( PanelBody, { title: __( 'Category tabs', 'aradz-themes' ), initialOpen: false, key: 'tabs' },
					createElement( 'p', { className: 'description' }, __( 'Choose the tabs to show. Each tab has its own ordered product list.', 'aradz-themes' ) ),
					createElement( 'fieldset', { className: 'aradz-portfolio-category-list' },
						createElement( 'legend', {}, __( 'Category tabs', 'aradz-themes' ) ),
						categoryControls
					),
					toggleField( __( 'Show category tabs', 'aradz-themes' ), values, 'showFilters', props.setAttributes ),
					inputField( __( 'All products tab label', 'aradz-themes' ), values, 'allLabel', props.setAttributes )
				),
				createElement( PanelBody, { title: __( 'Manual product order', 'aradz-themes' ), initialOpen: true, key: 'manual-order' },
					createElement( 'p', { className: 'description' }, __( 'Add products to each tab, then move them up or down to set their display order. A product can be assigned to more than one tab.', 'aradz-themes' ) ),
					products.length
						? productOrderControls
						: createElement( 'p', { className: 'description' }, __( 'No published catalog products are available.', 'aradz-themes' ) )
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
				),
				createElement( PanelBody, { title: __( 'Search', 'aradz-themes' ), initialOpen: false, key: 'search' },
					toggleField( __( 'Show search field', 'aradz-themes' ), values, 'showSearch', props.setAttributes ),
					inputField( __( 'Search placeholder', 'aradz-themes' ), values, 'searchPlaceholder', props.setAttributes )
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
						createElement( 'strong', {}, __( 'Manual WooCommerce product portfolio', 'aradz-themes' ) ),
						createElement( 'span', {}, __( 'All tab: ', 'aradz-themes' ) + ( Array.isArray( manualProducts.all ) ? manualProducts.all.length : 0 ) + __( ' products', 'aradz-themes' ) ),
						createElement( 'p', {}, selectedTerms.length
							? selectedTerms.map( function ( term ) {
								var items = manualProducts[ String( term.id ) ];
								return term.name + ': ' + ( Array.isArray( items ) ? items.length : 0 );
							} ).join( ' · ' )
							: __( 'Select category tabs, then assign products to each one.', 'aradz-themes' ) ),
						createElement( 'small', {}, __( 'Product cards use the same design as Aradz Product Portfolio.', 'aradz-themes' ) )
					)
				)
			);
		},
		save: function () { return null; }
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n );
