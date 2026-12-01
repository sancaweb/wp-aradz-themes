( function ( blocks, element, blockEditor, components, i18n ) {
	var createElement = element.createElement;
	var Fragment = element.Fragment;
	var useBlockProps = blockEditor.useBlockProps;
	var InspectorControls = blockEditor.InspectorControls;
	var PanelBody = components.PanelBody;
	var TextControl = components.TextControl;
	var TextareaControl = components.TextareaControl;
	var RangeControl = components.RangeControl;
	var ToggleControl = components.ToggleControl;
	var Button = components.Button;
	var __ = i18n.__;
	var sprintf = i18n.sprintf;
	var editorData = window.aradzNewsArchiveEditorData || {};
	var categories = Array.isArray( editorData.categories ) ? editorData.categories : [];

	function getOrderedCategories( categoryOrder ) {
		var categoriesById = {};
		var orderedCategories = [];
		var seenIds = {};

		categories.forEach( function ( category ) {
			categoriesById[ category.id ] = category;
		} );

		( Array.isArray( categoryOrder ) ? categoryOrder : [] ).forEach( function ( categoryId ) {
			var id = parseInt( categoryId, 10 );
			if ( categoriesById[ id ] && ! seenIds[ id ] ) {
				orderedCategories.push( categoriesById[ id ] );
				seenIds[ id ] = true;
			}
		} );

		categories.forEach( function ( category ) {
			if ( ! seenIds[ category.id ] ) {
				orderedCategories.push( category );
			}
		} );

		return orderedCategories;
	}

	blocks.registerBlockType( 'aradz/news-archive', {
		title: __( 'Aradz News Archive', 'aradz-themes' ),
		icon: 'media-document',
		category: 'design',
		attributes: {
			eyebrow: { type: 'string' },
			title: { type: 'string' },
			description: { type: 'string' },
			postsPerPage: { type: 'number' },
			showFeatured: { type: 'boolean' },
			categoryOrder: { type: 'array', default: [] }
		},
		edit: function ( props ) {
			var values = Object.assign( {
				eyebrow: 'Garuda Agri Journal',
				title: 'News & Updates',
				description: 'Stay informed with industry trends, market insights, and company activities.',
				postsPerPage: 6,
				showFeatured: true,
				categoryOrder: []
			}, props.attributes );
			var orderedCategories = getOrderedCategories( values.categoryOrder );
			var blockProps = useBlockProps( { className: 'aradz-news-archive-editor' } );

			function moveCategory( index, direction ) {
				var nextCategories = orderedCategories.slice();
				var targetIndex = index + direction;
				var movedCategory;

				if ( targetIndex < 0 || targetIndex >= nextCategories.length ) {
					return;
				}

				movedCategory = nextCategories[ index ];
				nextCategories[ index ] = nextCategories[ targetIndex ];
				nextCategories[ targetIndex ] = movedCategory;
				props.setAttributes( {
					categoryOrder: nextCategories.map( function ( category ) {
						return category.id;
					} )
				} );
			}

			return createElement( Fragment, {},
				createElement( InspectorControls, {},
					createElement( PanelBody, { title: __( 'News archive settings', 'aradz-themes' ), initialOpen: true },
						createElement( TextControl, { label: __( 'Eyebrow', 'aradz-themes' ), value: values.eyebrow || '', onChange: function ( value ) { props.setAttributes( { eyebrow: value } ); } } ),
						createElement( TextControl, { label: __( 'Page title', 'aradz-themes' ), value: values.title || '', onChange: function ( value ) { props.setAttributes( { title: value } ); } } ),
						createElement( TextareaControl, { label: __( 'Introduction', 'aradz-themes' ), value: values.description || '', onChange: function ( value ) { props.setAttributes( { description: value } ); } } ),
						createElement( RangeControl, { label: __( 'Posts per page', 'aradz-themes' ), value: values.postsPerPage || 6, min: 1, max: 24, onChange: function ( value ) { props.setAttributes( { postsPerPage: value || 6 } ); } } ),
						createElement( ToggleControl, { label: __( 'Feature the latest post', 'aradz-themes' ), checked: !! values.showFeatured, onChange: function ( value ) { props.setAttributes( { showFeatured: value } ); } } )
					),
					createElement( PanelBody, { title: __( 'Category order', 'aradz-themes' ), initialOpen: true },
						createElement( 'p', { className: 'aradz-news-archive-editor__order-help' }, __( 'Use the arrows to set the category order shown on the news page. New categories are added at the end.', 'aradz-themes' ) ),
						orderedCategories.length ? createElement( 'ol', { className: 'aradz-news-archive-editor__category-order' },
							orderedCategories.map( function ( category, index ) {
								return createElement( 'li', { className: 'aradz-news-archive-editor__category-order-item', key: category.id },
									createElement( 'span', { className: 'aradz-news-archive-editor__category-name' }, category.name ),
									createElement( 'div', { className: 'aradz-news-archive-editor__category-actions' },
										createElement( Button, { variant: 'tertiary', disabled: 0 === index, 'aria-label': sprintf( __( 'Move %s up', 'aradz-themes' ), category.name ), onClick: function () { moveCategory( index, -1 ); } }, '↑' ),
										createElement( Button, { variant: 'tertiary', disabled: index === orderedCategories.length - 1, 'aria-label': sprintf( __( 'Move %s down', 'aradz-themes' ), category.name ), onClick: function () { moveCategory( index, 1 ); } }, '↓' )
									)
								);
							} )
						) : createElement( 'p', {}, __( 'No news categories are available yet.', 'aradz-themes' ) )
					)
				),
				createElement( 'section', blockProps,
					createElement( 'header', { className: 'aradz-news-archive-editor__heading' },
						createElement( 'span', {}, values.eyebrow || __( 'News eyebrow', 'aradz-themes' ) ),
						createElement( 'h2', {}, values.title || __( 'News heading', 'aradz-themes' ) ),
						createElement( 'p', {}, values.description || __( 'Add a short introduction for this news page.', 'aradz-themes' ) )
					),
					createElement( 'nav', { className: 'aradz-news-archive-editor__categories' },
						[ __( 'All News', 'aradz-themes' ) ].concat( orderedCategories.map( function ( category ) { return category.name; } ) ).map( function ( label, index ) {
							return createElement( 'span', { className: 'aradz-news-archive-editor__chip' + ( 0 === index ? ' is-active' : '' ), key: 'category-' + index }, label );
						} )
					),
					createElement( 'div', { className: 'aradz-news-archive-editor__preview' },
						createElement( 'div', { className: 'aradz-news-archive-editor__feature' },
							createElement( 'div', { className: 'aradz-news-archive-editor__image' }, __( 'Featured image from the latest news post', 'aradz-themes' ) ),
							createElement( 'div', { className: 'aradz-news-archive-editor__copy' },
								createElement( 'span', {}, __( 'News category · Publication date', 'aradz-themes' ) ),
								createElement( 'strong', {}, __( 'Latest article title', 'aradz-themes' ) ),
								createElement( 'p', {}, __( 'Article excerpt and a link to the full story are generated from your published posts.', 'aradz-themes' ) )
							)
						),
						createElement( 'p', { className: 'aradz-news-archive-editor__note' }, __( 'Published posts in categories starting with “News:” appear automatically. Select a category on the page to browse its archive.', 'aradz-themes' ) )
					)
				)
			);
		},
		save: function () { return null; }
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n );
