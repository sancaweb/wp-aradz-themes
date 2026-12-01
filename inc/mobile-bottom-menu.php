<?php
/**
 * Theme-owned floating navigation for mobile screens.
 */

defined( 'ABSPATH' ) || exit;

function aradz_mobile_bottom_menu_defaults() {
	return array(
		'enabled'                    => 1,
		'menu_id'                    => 0,
		'background_color'           => '#fffdf9',
		'background_opacity'         => 78,
		'menu_radius'                => 16,
		'icon_color'                 => '#526174',
		'text_color'                 => '#526174',
		'text_size'                  => 10,
		'active_color'               => '#8b3a2b',
		'submenu_background_color'    => '#fffdf9',
		'submenu_background_opacity' => 92,
		'submenu_text_color'         => '#263449',
		'submenu_text_size'          => 13,
	);
}

function aradz_get_mobile_bottom_menu_settings() {
	$saved_settings = get_option( 'aradz_mobile_bottom_menu_settings', array() );
	if ( ! is_array( $saved_settings ) ) {
		$saved_settings = array();
	}

	return wp_parse_args( $saved_settings, aradz_mobile_bottom_menu_defaults() );
}

function aradz_sanitize_mobile_bottom_menu_settings( $input ) {
	$input    = is_array( $input ) ? $input : array();
	$defaults = aradz_mobile_bottom_menu_defaults();
	$menu_id  = isset( $input['menu_id'] ) ? absint( $input['menu_id'] ) : 0;

	if ( $menu_id && ! wp_get_nav_menu_object( $menu_id ) ) {
		$menu_id = 0;
	}

	$sanitize_color = static function ( $key ) use ( $input, $defaults ) {
		$value = isset( $input[ $key ] ) && is_scalar( $input[ $key ] ) ? sanitize_hex_color( $input[ $key ] ) : false;
		return $value ? $value : $defaults[ $key ];
	};
	$sanitize_number = static function ( $key, $min, $max ) use ( $input, $defaults ) {
		$value = isset( $input[ $key ] ) && is_scalar( $input[ $key ] ) ? absint( $input[ $key ] ) : $defaults[ $key ];
		return min( $max, max( $min, $value ) );
	};

	return array(
		'enabled'                    => empty( $input['enabled'] ) ? 0 : 1,
		'menu_id'                    => $menu_id,
		'background_color'           => $sanitize_color( 'background_color' ),
		'background_opacity'         => $sanitize_number( 'background_opacity', 45, 100 ),
		'menu_radius'                => $sanitize_number( 'menu_radius', 0, 32 ),
		'icon_color'                 => $sanitize_color( 'icon_color' ),
		'text_color'                 => $sanitize_color( 'text_color' ),
		'text_size'                  => $sanitize_number( 'text_size', 8, 16 ),
		'active_color'               => $sanitize_color( 'active_color' ),
		'submenu_background_color'    => $sanitize_color( 'submenu_background_color' ),
		'submenu_background_opacity' => $sanitize_number( 'submenu_background_opacity', 55, 100 ),
		'submenu_text_color'         => $sanitize_color( 'submenu_text_color' ),
		'submenu_text_size'          => $sanitize_number( 'submenu_text_size', 11, 18 ),
	);
}

function aradz_register_mobile_bottom_menu_settings() {
	register_setting(
		'aradz_mobile_bottom_menu_settings_group',
		'aradz_mobile_bottom_menu_settings',
		array(
			'type'              => 'array',
			'default'           => aradz_mobile_bottom_menu_defaults(),
			'sanitize_callback' => 'aradz_sanitize_mobile_bottom_menu_settings',
		)
	);
}
add_action( 'admin_init', 'aradz_register_mobile_bottom_menu_settings' );

function aradz_add_mobile_bottom_menu_settings_tab( $tabs ) {
	$tabs['mobile-button'] = array(
		'label'           => __( 'Mobile Button', 'aradz-themes' ),
		'render_callback' => 'aradz_render_mobile_bottom_menu_settings_tab',
	);

	return $tabs;
}
add_filter( 'aradz_settings_tabs', 'aradz_add_mobile_bottom_menu_settings_tab' );

function aradz_render_mobile_bottom_menu_settings_tab() {
	$settings = aradz_get_mobile_bottom_menu_settings();
	$menus    = wp_get_nav_menus( array( 'hide_empty' => false ) );
	if ( is_wp_error( $menus ) ) {
		$menus = array();
	}
	?>
	<p><?php esc_html_e( 'Show a floating glass navigation bar on phones and tablets. It uses a WordPress menu; child items open in an expandable submenu.', 'aradz-themes' ); ?></p>
	<form action="options.php" method="post">
		<?php settings_fields( 'aradz_mobile_bottom_menu_settings_group' ); ?>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><?php esc_html_e( 'Mobile navigation', 'aradz-themes' ); ?></th>
				<td>
					<label for="aradz-mobile-bottom-menu-enabled">
						<input type="checkbox" id="aradz-mobile-bottom-menu-enabled" name="aradz_mobile_bottom_menu_settings[enabled]" value="1" <?php checked( 1, (int) $settings['enabled'] ); ?>>
						<?php esc_html_e( 'Enable the floating Mobile Button menu', 'aradz-themes' ); ?>
					</label>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="aradz-mobile-bottom-menu-id"><?php esc_html_e( 'Navigation menu', 'aradz-themes' ); ?></label></th>
				<td>
					<select id="aradz-mobile-bottom-menu-id" name="aradz_mobile_bottom_menu_settings[menu_id]">
						<option value="0" <?php selected( 0, (int) $settings['menu_id'] ); ?>><?php esc_html_e( 'Use existing mobile menu, or Header Settings menu', 'aradz-themes' ); ?></option>
						<?php foreach ( $menus as $menu ) : ?>
							<option value="<?php echo esc_attr( $menu->term_id ); ?>" <?php selected( (int) $menu->term_id, (int) $settings['menu_id'] ); ?>><?php echo esc_html( $menu->name ); ?></option>
						<?php endforeach; ?>
					</select>
					<p class="description">
					<?php
						echo wp_kses(
							sprintf(
								/* translators: %s is the WordPress menu editor URL. */
								__( 'Manage menu order and submenu items under <a href="%1$s">Appearance > Menus</a>. Set each item\'s icon in its Aradz Icon field. The existing WP Mobile Bottom Menu assignment is reused automatically when available.', 'aradz-themes' ),
								esc_url( admin_url( 'nav-menus.php' ) )
							),
							array( 'a' => array( 'href' => true ) )
						);
						?>
					</p>
				</td>
			</tr>
			<tr><th colspan="2"><h3><?php esc_html_e( 'Menu appearance', 'aradz-themes' ); ?></h3></th></tr>
			<tr>
				<th scope="row"><label for="aradz-mobile-background-color"><?php esc_html_e( 'Menu background', 'aradz-themes' ); ?></label></th>
				<td>
					<input type="color" id="aradz-mobile-background-color" name="aradz_mobile_bottom_menu_settings[background_color]" value="<?php echo esc_attr( $settings['background_color'] ); ?>">
					<label for="aradz-mobile-background-opacity"><?php esc_html_e( 'Opacity', 'aradz-themes' ); ?></label>
					<input type="number" id="aradz-mobile-background-opacity" name="aradz_mobile_bottom_menu_settings[background_opacity]" value="<?php echo esc_attr( $settings['background_opacity'] ); ?>" min="45" max="100" step="1" class="small-text">%
					<p class="description"><?php esc_html_e( 'Lower opacity keeps the glass effect visible.', 'aradz-themes' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="aradz-mobile-menu-radius"><?php esc_html_e( 'Menu corner radius', 'aradz-themes' ); ?></label></th>
				<td>
					<input type="number" id="aradz-mobile-menu-radius" name="aradz_mobile_bottom_menu_settings[menu_radius]" value="<?php echo esc_attr( $settings['menu_radius'] ); ?>" min="0" max="32" step="1" class="small-text"> px
					<p class="description"><?php esc_html_e( 'Controls the rounding of the floating bar, active items, and submenu. Use 0 for square corners; the default is 16 px.', 'aradz-themes' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="aradz-mobile-icon-color"><?php esc_html_e( 'Icon color', 'aradz-themes' ); ?></label></th>
				<td><input type="color" id="aradz-mobile-icon-color" name="aradz_mobile_bottom_menu_settings[icon_color]" value="<?php echo esc_attr( $settings['icon_color'] ); ?>"></td>
			</tr>
			<tr>
				<th scope="row"><label for="aradz-mobile-text-color"><?php esc_html_e( 'Text color', 'aradz-themes' ); ?></label></th>
				<td><input type="color" id="aradz-mobile-text-color" name="aradz_mobile_bottom_menu_settings[text_color]" value="<?php echo esc_attr( $settings['text_color'] ); ?>"></td>
			</tr>
			<tr>
				<th scope="row"><label for="aradz-mobile-text-size"><?php esc_html_e( 'Menu text size', 'aradz-themes' ); ?></label></th>
				<td>
					<input type="number" id="aradz-mobile-text-size" name="aradz_mobile_bottom_menu_settings[text_size]" value="<?php echo esc_attr( $settings['text_size'] ); ?>" min="8" max="16" step="1" class="small-text"> px
					<p class="description"><?php esc_html_e( 'Allowed range: 8-16 px.', 'aradz-themes' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="aradz-mobile-active-color"><?php esc_html_e( 'Active item color', 'aradz-themes' ); ?></label></th>
				<td><input type="color" id="aradz-mobile-active-color" name="aradz_mobile_bottom_menu_settings[active_color]" value="<?php echo esc_attr( $settings['active_color'] ); ?>"></td>
			</tr>
			<tr><th colspan="2"><h3><?php esc_html_e( 'Submenu appearance', 'aradz-themes' ); ?></h3></th></tr>
			<tr>
				<th scope="row"><label for="aradz-mobile-submenu-background-color"><?php esc_html_e( 'Submenu background', 'aradz-themes' ); ?></label></th>
				<td>
					<input type="color" id="aradz-mobile-submenu-background-color" name="aradz_mobile_bottom_menu_settings[submenu_background_color]" value="<?php echo esc_attr( $settings['submenu_background_color'] ); ?>">
					<label for="aradz-mobile-submenu-background-opacity"><?php esc_html_e( 'Opacity', 'aradz-themes' ); ?></label>
					<input type="number" id="aradz-mobile-submenu-background-opacity" name="aradz_mobile_bottom_menu_settings[submenu_background_opacity]" value="<?php echo esc_attr( $settings['submenu_background_opacity'] ); ?>" min="55" max="100" step="1" class="small-text">%
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="aradz-mobile-submenu-text-color"><?php esc_html_e( 'Submenu text color', 'aradz-themes' ); ?></label></th>
				<td><input type="color" id="aradz-mobile-submenu-text-color" name="aradz_mobile_bottom_menu_settings[submenu_text_color]" value="<?php echo esc_attr( $settings['submenu_text_color'] ); ?>"></td>
			</tr>
			<tr>
				<th scope="row"><label for="aradz-mobile-submenu-text-size"><?php esc_html_e( 'Submenu text size', 'aradz-themes' ); ?></label></th>
				<td>
					<input type="number" id="aradz-mobile-submenu-text-size" name="aradz_mobile_bottom_menu_settings[submenu_text_size]" value="<?php echo esc_attr( $settings['submenu_text_size'] ); ?>" min="11" max="18" step="1" class="small-text"> px
					<p class="description"><?php esc_html_e( 'Allowed range: 11-18 px.', 'aradz-themes' ); ?></p>
				</td>
			</tr>
		</table>
		<?php submit_button( __( 'Save Mobile Button Settings', 'aradz-themes' ) ); ?>
	</form>
	<?php
}

function aradz_mobile_bottom_menu_resolve_menu_id() {
	$settings = aradz_get_mobile_bottom_menu_settings();
	if ( empty( $settings['enabled'] ) ) {
		return 0;
	}

	$menu_id = absint( $settings['menu_id'] );
	$locations = get_nav_menu_locations();
	if ( ! $menu_id && ! empty( $locations['bnav_bottom_nav'] ) ) {
		$menu_id = absint( $locations['bnav_bottom_nav'] );
	}

	if ( ! $menu_id && function_exists( 'aradz_get_header_settings' ) ) {
		$header_settings = aradz_get_header_settings();
		$menu_id         = isset( $header_settings['primary_menu_id'] ) ? absint( $header_settings['primary_menu_id'] ) : 0;
	}

	if ( ! $menu_id ) {
		$menu_id   = isset( $locations['primary'] ) ? absint( $locations['primary'] ) : 0;
	}

	return $menu_id && wp_get_nav_menu_object( $menu_id ) ? $menu_id : 0;
}

function aradz_mobile_bottom_menu_hex_to_rgba( $hex_color, $opacity ) {
	$hex_color = sanitize_hex_color( $hex_color );
	if ( ! $hex_color ) {
		$hex_color = '#fffdf9';
	}

	$hex = ltrim( $hex_color, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}

	$alpha = number_format( min( 100, max( 0, absint( $opacity ) ) ) / 100, 2, '.', '' );
	return sprintf( 'rgba(%1$d, %2$d, %3$d, %4$s)', hexdec( substr( $hex, 0, 2 ) ), hexdec( substr( $hex, 2, 2 ) ), hexdec( substr( $hex, 4, 2 ) ), $alpha );
}

function aradz_mobile_bottom_menu_inline_styles() {
	$settings          = aradz_get_mobile_bottom_menu_settings();
	$active_background = aradz_mobile_bottom_menu_hex_to_rgba( $settings['active_color'], 12 );
	$menu_radius       = min( 32, max( 0, absint( $settings['menu_radius'] ) ) );
	$item_radius       = min( 15, max( 0, $menu_radius - 6 ) );

	return sprintf(
		'.aradz-mobile-bottom-menu{--aradz-mobile-menu-bg:%1$s;--aradz-mobile-icon-color:%2$s;--aradz-mobile-text-color:%3$s;--aradz-mobile-text-size:%4$dpx;--aradz-mobile-active-color:%5$s;--aradz-mobile-active-bg:%6$s;--aradz-mobile-submenu-bg:%7$s;--aradz-mobile-submenu-text-color:%8$s;--aradz-mobile-submenu-text-size:%9$dpx;--aradz-mobile-menu-radius:%10$dpx;--aradz-mobile-menu-item-radius:%11$dpx;}',
		esc_attr( aradz_mobile_bottom_menu_hex_to_rgba( $settings['background_color'], $settings['background_opacity'] ) ),
		esc_attr( sanitize_hex_color( $settings['icon_color'] ) ? $settings['icon_color'] : '#526174' ),
		esc_attr( sanitize_hex_color( $settings['text_color'] ) ? $settings['text_color'] : '#526174' ),
		min( 16, max( 8, absint( $settings['text_size'] ) ) ),
		esc_attr( sanitize_hex_color( $settings['active_color'] ) ? $settings['active_color'] : '#8b3a2b' ),
		esc_attr( $active_background ),
		esc_attr( aradz_mobile_bottom_menu_hex_to_rgba( $settings['submenu_background_color'], $settings['submenu_background_opacity'] ) ),
		esc_attr( sanitize_hex_color( $settings['submenu_text_color'] ) ? $settings['submenu_text_color'] : '#263449' ),
		min( 18, max( 11, absint( $settings['submenu_text_size'] ) ) ),
		$menu_radius,
		$item_radius
	);
}

function aradz_mobile_bottom_menu_icon_classes( $item ) {
	$icon_options = function_exists( 'aradz_menu_icon_options' ) ? aradz_menu_icon_options() : array();
	$stored_icon  = sanitize_key( get_post_meta( $item->ID, '_aradz_menu_icon', true ) );

	if ( isset( $icon_options[ $stored_icon ] ) ) {
		return array( 'fa-solid', $stored_icon );
	}

	$item_classes = isset( $item->classes ) ? (array) $item->classes : array();
	foreach ( $item_classes as $class_name ) {
		$class_name = sanitize_key( $class_name );
		if ( isset( $icon_options[ $class_name ] ) ) {
			return array( 'fa-solid', $class_name );
		}
	}

	$title = strtolower( wp_strip_all_tags( $item->title ) );
	$map   = array(
		'home'     => 'fa-house',
		'about'    => 'fa-circle-info',
		'product'  => 'fa-boxes-stacked',
		'spice'    => 'fa-pepper-hot',
		'coffee'   => 'fa-mug-hot',
		'coconut'  => 'fa-oil-can',
		'office'   => 'fa-building',
		'facility' => 'fa-list-check',
		'news'     => 'fa-newspaper',
		'contact'  => 'fa-envelope',
	);

	foreach ( $map as $needle => $icon ) {
		if ( false !== strpos( $title, $needle ) ) {
			return array( 'fa-solid', $icon );
		}
	}

	$legacy_meta = get_post_meta( $item->ID, 'wp-bnav-menu', true );
	$legacy_icon = is_array( $legacy_meta ) && ! empty( $legacy_meta['icon'] ) ? sanitize_text_field( $legacy_meta['icon'] ) : '';
	$legacy_classes = preg_split( '/\s+/', trim( $legacy_icon ) );
	$legacy_classes = array_values(
		array_filter(
			$legacy_classes,
			static function ( $class_name ) {
				return (bool) preg_match( '/^(?:fa|fas|far|fab|fa-solid|fa-regular|fa-brands|fa-[a-z0-9-]+)$/', $class_name );
			}
		)
	);

	if ( $legacy_classes ) {
		if ( ! array_intersect( array( 'fa', 'fas', 'far', 'fab', 'fa-solid', 'fa-regular', 'fa-brands' ), $legacy_classes ) ) {
			array_unshift( $legacy_classes, 'fa-solid' );
		}
		return $legacy_classes;
	}

	return array( 'fa-solid', 'fa-link' );
}

class Aradz_Mobile_Bottom_Menu_Walker extends Walker_Nav_Menu {
	private $submenu_items = array();
	private $submenu_ids   = array();

	public function start_lvl( &$output, $depth = 0, $args = null ) {
		if ( ! isset( $this->submenu_items[ $depth ], $this->submenu_ids[ $depth ] ) ) {
			return;
		}

		$parent      = $this->submenu_items[ $depth ];
		$submenu_id  = $this->submenu_ids[ $depth ];
		$panel_class = 0 === $depth ? 'aradz-mobile-bottom-menu__submenu' : 'aradz-mobile-bottom-menu__submenu is-nested';
		$title       = apply_filters( 'nav_menu_item_title', $parent->title, $parent, $args, $depth );
		$parent_url  = ! empty( $parent->url ) ? $parent->url : '#';

		$output .= '<ul id="' . esc_attr( $submenu_id ) . '" class="' . esc_attr( $panel_class ) . '" hidden>';
		$output .= '<li class="aradz-mobile-bottom-menu__submenu-parent"><a href="' . esc_url( $parent_url ) . '"><span>' . esc_html( sprintf( __( 'View %s', 'aradz-themes' ), wp_strip_all_tags( $title ) ) ) . '</span><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a></li>';
	}

	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '</ul>';
	}

	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$item         = $data_object;
		$item_classes = empty( $item->classes ) ? array() : (array) $item->classes;
		$has_children = ( is_object( $args ) && ! empty( $args->has_children ) ) || ! empty( $this->has_children ) || in_array( 'menu-item-has-children', $item_classes, true );
		$current      = in_array( 'current-menu-item', $item_classes, true ) || in_array( 'current-menu-ancestor', $item_classes, true ) || in_array( 'current-menu-parent', $item_classes, true );
		$classes      = array( 'aradz-mobile-bottom-menu__item' );
		$classes      = array_merge( $classes, array_map( 'sanitize_html_class', array_filter( $item_classes ) ) );
		$classes      = apply_filters( 'nav_menu_css_class', $classes, $item, $args, $depth );
		$item_id      = apply_filters( 'nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args, $depth );
		$title        = apply_filters( 'the_title', $item->title, $item->ID );
		$title        = apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth );
		$title        = wp_strip_all_tags( $title );

		$output .= '<li id="' . esc_attr( $item_id ) . '" class="' . esc_attr( implode( ' ', array_unique( $classes ) ) ) . '">';

		if ( $has_children ) {
			$submenu_id                  = 'aradz-mobile-submenu-' . absint( $item->ID );
			$this->submenu_items[ $depth ] = $item;
			$this->submenu_ids[ $depth ]   = $submenu_id;
			$button_class = 0 === $depth ? 'aradz-mobile-bottom-menu__button' : 'aradz-mobile-bottom-menu__submenu-toggle';
			$label_class  = 0 === $depth ? 'aradz-mobile-bottom-menu__label' : 'aradz-mobile-bottom-menu__submenu-label';
			$output .= '<button type="button" class="' . esc_attr( $button_class . ( $current ? ' is-current' : '' ) ) . '" data-aradz-submenu-toggle aria-expanded="false" aria-controls="' . esc_attr( $submenu_id ) . '">';
			$output .= '<i class="' . esc_attr( implode( ' ', aradz_mobile_bottom_menu_icon_classes( $item ) ) ) . '" aria-hidden="true"></i>';
			$output .= '<span class="' . esc_attr( $label_class ) . '">' . esc_html( $title ) . '</span>';
			$output .= '<i class="fa-solid fa-chevron-down aradz-mobile-bottom-menu__chevron" aria-hidden="true"></i>';
			$output .= '</button>';
			return;
		}

		$attributes = array(
			'href'   => ! empty( $item->url ) ? $item->url : '',
			'target' => ! empty( $item->target ) ? $item->target : '',
			'rel'    => ! empty( $item->xfn ) ? $item->xfn : '',
	);
		$attributes = apply_filters( 'nav_menu_link_attributes', $attributes, $item, $args, $depth );
		$attribute_string = '';
		foreach ( $attributes as $attribute => $value ) {
			if ( '' === $value || null === $value || false === $value ) {
				continue;
			}

			$attribute = preg_replace( '/[^a-zA-Z0-9_:-]/', '', $attribute );
			if ( 'href' === $attribute ) {
				$value = esc_url( $value );
			} else {
				$value = esc_attr( $value );
			}
			$attribute_string .= ' ' . $attribute . '="' . $value . '"';
		}

		if ( $current ) {
			$attribute_string .= ' aria-current="page"';
		}
		$link_class  = 0 === $depth ? 'aradz-mobile-bottom-menu__button' : 'aradz-mobile-bottom-menu__submenu-link';
		$label_class = 0 === $depth ? 'aradz-mobile-bottom-menu__label' : 'aradz-mobile-bottom-menu__submenu-label';
		$output .= '<a class="' . esc_attr( $link_class ) . '"' . $attribute_string . '>';
		$output .= '<i class="' . esc_attr( implode( ' ', aradz_mobile_bottom_menu_icon_classes( $item ) ) ) . '" aria-hidden="true"></i>';
		$output .= '<span class="' . esc_attr( $label_class ) . '">' . esc_html( $title ) . '</span>';
		$output .= '</a>';
	}

	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
		$output .= '</li>';
	}
}

function aradz_render_mobile_bottom_menu() {
	if ( is_admin() ) {
		return;
	}

	$menu_id = aradz_mobile_bottom_menu_resolve_menu_id();
	if ( ! $menu_id ) {
		return;
	}

	?>
	<nav class="aradz-mobile-bottom-menu" aria-label="<?php esc_attr_e( 'Mobile navigation', 'aradz-themes' ); ?>" data-aradz-mobile-menu>
		<?php
		wp_nav_menu(
			array(
				'menu'        => $menu_id,
				'container'   => false,
				'fallback_cb' => false,
				'depth'       => 3,
				'menu_class'  => 'aradz-mobile-bottom-menu__items',
				'items_wrap'  => '<ul class="%2$s">%3$s</ul>',
				'walker'      => new Aradz_Mobile_Bottom_Menu_Walker(),
			)
		);
		?>
	</nav>
	<?php
}
add_action( 'wp_footer', 'aradz_render_mobile_bottom_menu', 20 );

function aradz_enqueue_mobile_bottom_menu_assets() {
	$theme_version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style(
		'aradz-mobile-bottom-menu',
		get_theme_file_uri( '/assets/css/mobile-bottom-menu.css' ),
		array( 'aradz-sample-styles' ),
		$theme_version
	);
	wp_add_inline_style( 'aradz-mobile-bottom-menu', aradz_mobile_bottom_menu_inline_styles() );

	if ( aradz_mobile_bottom_menu_resolve_menu_id() ) {
		wp_enqueue_script(
			'aradz-mobile-bottom-menu',
			get_theme_file_uri( '/assets/js/mobile-bottom-menu.js' ),
			array(),
			$theme_version,
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'aradz_enqueue_mobile_bottom_menu_assets', 20 );
