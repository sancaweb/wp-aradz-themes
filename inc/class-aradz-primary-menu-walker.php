<?php
/**
 * Renders the assigned WordPress menu with the theme's dropdown design.
 */

class Aradz_Primary_Menu_Walker extends Walker_Nav_Menu {
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$indent = str_repeat( "\t", $depth );
		$classes = 0 === $depth
			? 'absolute left-0 top-full z-50 hidden w-72 rounded-xl border border-slate-100 bg-white p-2 shadow-xl group-hover:block group-focus-within:block'
			: 'ml-4 border-l border-slate-100 pl-2';

		$output .= "\n{$indent}<ul class=\"sub-menu {$classes}\">\n";
	}

	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$indent  = str_repeat( "\t", $depth );
		$output .= "{$indent}</ul>\n";
	}

	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$item        = $data_object;
		$item_classes = empty( $item->classes ) ? array() : (array) $item->classes;
		$has_children = in_array( 'menu-item-has-children', $item_classes, true );
		$current      = in_array( 'current-menu-item', $item_classes, true )
			|| in_array( 'current-menu-ancestor', $item_classes, true )
			|| in_array( 'current-menu-parent', $item_classes, true );
		$indent       = $depth ? str_repeat( "\t", $depth ) : '';

		if ( 0 === $depth && $has_children ) {
			$item_classes[] = 'relative';
			$item_classes[] = 'group';
		}

		$item_classes = array_map( 'sanitize_html_class', array_filter( $item_classes ) );
		$item_classes = apply_filters( 'nav_menu_css_class', $item_classes, $item, $args, $depth );
		$menu_item_id  = apply_filters( 'nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args, $depth );

		$output .= $indent . '<li';
		if ( $menu_item_id ) {
			$output .= ' id="' . esc_attr( $menu_item_id ) . '"';
		}
		if ( ! empty( $item_classes ) ) {
			$output .= ' class="' . esc_attr( implode( ' ', $item_classes ) ) . '"';
		}
		$output .= '>';

		$anchor_classes = 0 === $depth
			? 'flex items-center gap-1.5 py-2 border-b-2 transition hover:text-brand-red hover:border-brand-red'
			: ( 1 === $depth
				? 'flex items-center gap-3 p-2.5 rounded-lg transition hover:bg-brand-cream hover:text-brand-red'
				: 'block rounded-lg px-3 py-2 transition hover:bg-brand-cream hover:text-brand-red' );

		if ( 0 === $depth ) {
			$anchor_classes .= $current ? ' border-brand-red text-brand-red' : ' border-transparent';
		} else {
			$anchor_classes .= ' text-slate-700';
		}

		$attributes = array(
			'href'   => ! empty( $item->url ) ? $item->url : '',
			'target' => ! empty( $item->target ) ? $item->target : '',
			'rel'    => ! empty( $item->xfn ) ? $item->xfn : '',
			'class'  => $anchor_classes,
		);
		if ( $current ) {
			$attributes['aria-current'] = 'page';
		}
		if ( $has_children ) {
			$attributes['aria-haspopup'] = 'true';
		}

		foreach ( $item_classes as $class_name ) {
			if ( 1 === $depth && preg_match( '/^filter-([a-z0-9_-]+)$/', $class_name, $matches ) ) {
				$attributes['data-filter-category'] = $matches[1];
				break;
			}
		}

		$attributes = apply_filters( 'nav_menu_link_attributes', $attributes, $item, $args, $depth );
		$attribute_string = '';
		foreach ( $attributes as $attribute => $attribute_value ) {
			if ( '' === $attribute_value || null === $attribute_value || false === $attribute_value ) {
				continue;
			}

			$attribute = preg_replace( '/[^a-zA-Z0-9_:-]/', '', $attribute );
			if ( '' === $attribute ) {
				continue;
			}

			$escaped_value = 'href' === $attribute ? esc_url( $attribute_value ) : esc_attr( $attribute_value );
			$attribute_string .= ' ' . $attribute . '="' . $escaped_value . '"';
		}

		$title = apply_filters( 'the_title', $item->title, $item->ID );
		$title = apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth );
		$title = esc_html( $title );

		$output .= '<a' . $attribute_string . '>';
		if ( 1 === $depth ) {
			$this->render_submenu_item_content( $output, $item, $item_classes, $title );
		} else {
			$this->render_menu_icon( $output, $item, $item_classes, $depth );
			$output .= $title;
			if ( 0 === $depth && $has_children ) {
				$output .= '<i class="fa-solid fa-chevron-down text-xs text-slate-400 transition-transform group-hover:rotate-180" aria-hidden="true"></i>';
			}
		}
		$output .= '</a>';
	}

	private function render_submenu_item_content( &$output, $item, $item_classes, $title ) {
		$this->render_menu_icon( $output, $item, $item_classes, 1 );

		$description = trim( wp_strip_all_tags( $item->description ) );
		$output .= '<span class="flex flex-col">';
		$output .= '<span class="font-bold text-sm">' . $title . '</span>';
		if ( '' !== $description ) {
			$output .= '<span class="text-xs text-slate-400 font-normal">' . esc_html( $description ) . '</span>';
		}
		$output .= '</span>';
	}

	private function render_menu_icon( &$output, $item, $item_classes, $depth ) {
		$selected_icon = sanitize_key( get_post_meta( $item->ID, '_aradz_menu_icon', true ) );
		$icon_options  = aradz_menu_icon_options();

		if ( metadata_exists( 'post', $item->ID, '_aradz_menu_icon' ) ) {
			if ( ! isset( $icon_options[ $selected_icon ] ) ) {
				return;
			}
			$icon_classes = array( 'fa-solid', $selected_icon );
		} else {
			$icon_classes = array_values(
				array_filter(
					$item_classes,
					static function ( $class_name ) {
						return (bool) preg_match( '/^fa-[a-z0-9-]+$/', $class_name );
					}
				)
			);
			if ( $icon_classes ) {
				$has_icon_style = (bool) array_intersect( array( 'fa-solid', 'fa-regular', 'fa-brands' ), $icon_classes );
				if ( ! $has_icon_style ) {
					array_unshift( $icon_classes, 'fa-solid' );
				}
			}
		}

		if ( ! $icon_classes ) {
			return;
		}

		$icon_color = 'text-brand-red';
		if ( in_array( 'filter-coffee', $item_classes, true ) ) {
			$icon_color = 'text-amber-800';
		} elseif ( in_array( 'filter-coconut', $item_classes, true ) ) {
			$icon_color = 'text-emerald-700';
		}

		$size_class = 0 === $depth ? 'text-xs' : 'w-5';
		$output    .= '<i class="' . esc_attr( implode( ' ', $icon_classes ) ) . ' ' . esc_attr( $icon_color . ' ' . $size_class ) . '" aria-hidden="true"></i>';
	}
}
