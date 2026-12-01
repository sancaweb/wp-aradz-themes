<?php
/**
 * Header settings stored in the WordPress options table.
 */

function aradz_header_default_settings() {
	return array(
		'announcement_enabled'  => 1,
		'announcement_primary'  => 'Direct Export Sourcing & Global Delivery',
		'announcement_secondary'=> 'Phytosanitary & Halal Certified',
		'contact_email'         => 'sales@garudaagriindonesia.id',
		'whatsapp_label'        => '+62 814-0042-3432',
		'whatsapp_number'       => '6281400423432',
		'brand_logo_id'         => 0,
		'brand_name'            => 'PT GARUDA AGRI INDONESIA',
		'brand_tagline'         => 'International Agricultural Exporter',
		'primary_menu_id'       => 0,
		'cta_enabled'           => 1,
		'cta_label'             => 'Request Quote',
		'cta_url'               => '#rfq',
		'cta_icon'              => 'fa-paper-plane',
	);
}

function aradz_get_header_settings() {
	$saved_settings = get_option( 'aradz_header_settings', array() );
	if ( ! is_array( $saved_settings ) ) {
		$saved_settings = array();
	}

	return wp_parse_args( $saved_settings, aradz_header_default_settings() );
}

function aradz_initialize_header_settings() {
	if ( ! current_user_can( 'manage_options' ) || false !== get_option( 'aradz_header_settings', false ) ) {
		return;
	}

	$settings = aradz_header_default_settings();
	$menu_id  = aradz_create_default_primary_menu();
	if ( $menu_id ) {
		$settings['primary_menu_id'] = $menu_id;
	}

	add_option( 'aradz_header_settings', $settings );
}
add_action( 'after_switch_theme', 'aradz_initialize_header_settings' );
add_action( 'admin_init', 'aradz_initialize_header_settings', 1 );

function aradz_create_default_primary_menu() {
	if ( ! function_exists( 'wp_create_nav_menu' ) || ! function_exists( 'wp_update_nav_menu_item' ) ) {
		return 0;
	}

	$locations = get_nav_menu_locations();
	if ( ! empty( $locations['primary'] ) && wp_get_nav_menu_object( (int) $locations['primary'] ) ) {
		return (int) $locations['primary'];
	}

	$menu = wp_get_nav_menu_object( 'aradz-primary-navigation' );
	if ( ! $menu ) {
		$menu = wp_create_nav_menu( __( 'Aradz Primary Navigation', 'aradz-themes' ) );
		if ( is_wp_error( $menu ) ) {
			return 0;
		}
	}

	$menu_id = (int) $menu->term_id;
	$items   = wp_get_nav_menu_items( $menu_id );
	if ( empty( $items ) ) {
		$default_items = array(
			array( 'title' => 'Home', 'url' => '#home' ),
			array( 'title' => 'About Us', 'url' => '#about' ),
			array( 'title' => 'Products', 'url' => '#products', 'key' => 'products' ),
			array( 'title' => 'Premium Spices', 'url' => '#products', 'parent' => 'products', 'description' => 'Cloves, Peppers, Nutmeg & more', 'classes' => 'fa-solid fa-pepper-hot filter-spices' ),
			array( 'title' => 'Green Coffee Beans', 'url' => '#products', 'parent' => 'products', 'description' => 'Sumatra Gayo, Toraja, Robusta', 'classes' => 'fa-solid fa-mug-hot filter-coffee' ),
			array( 'title' => 'Coconut Derivatives', 'url' => '#products', 'parent' => 'products', 'description' => 'VCO, RBD Oil, CNO, Charcoal', 'classes' => 'fa-solid fa-oil-can filter-coconut' ),
			array( 'title' => 'Specifications', 'url' => '#specs' ),
			array( 'title' => 'Global Offices', 'url' => '#contact' ),
		);
		$parent_ids = array();

		foreach ( $default_items as $position => $item ) {
			$parent_id = ! empty( $item['parent'] ) && isset( $parent_ids[ $item['parent'] ] ) ? $parent_ids[ $item['parent'] ] : 0;
			$item_id   = wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'       => $item['title'],
					'menu-item-url'         => $item['url'],
					'menu-item-type'        => 'custom',
					'menu-item-object'      => 'custom',
					'menu-item-parent-id'   => $parent_id,
					'menu-item-position'    => $position + 1,
					'menu-item-description' => isset( $item['description'] ) ? $item['description'] : '',
					'menu-item-classes'     => isset( $item['classes'] ) ? $item['classes'] : '',
					'menu-item-status'      => 'publish',
				)
			);

			if ( is_wp_error( $item_id ) || ! $item_id ) {
				return 0;
			}
			if ( ! empty( $item['key'] ) ) {
				$parent_ids[ $item['key'] ] = (int) $item_id;
			}
		}
	}

	$locations['primary'] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );

	return $menu_id;
}

function aradz_header_icon_options() {
	return array(
		'fa-paper-plane' => __( 'Paper plane', 'aradz-themes' ),
		'fa-envelope'    => __( 'Envelope', 'aradz-themes' ),
		'fa-phone'       => __( 'Phone', 'aradz-themes' ),
		'fa-comment-dots'=> __( 'Message', 'aradz-themes' ),
		'fa-arrow-right' => __( 'Arrow', 'aradz-themes' ),
	);
}

function aradz_sanitize_header_settings( $input ) {
	$input    = is_array( $input ) ? $input : array();
	$defaults = aradz_header_default_settings();
	$value    = static function ( $key ) use ( $input, $defaults ) {
		if ( ! array_key_exists( $key, $input ) ) {
			return $defaults[ $key ];
		}

		return is_scalar( $input[ $key ] ) ? (string) $input[ $key ] : '';
	};

	$logo_id = absint( $value( 'brand_logo_id' ) );
	if ( $logo_id && ! wp_attachment_is_image( $logo_id ) ) {
		$logo_id = 0;
	}

	$menu_id = absint( $value( 'primary_menu_id' ) );
	if ( $menu_id && ! wp_get_nav_menu_object( $menu_id ) ) {
		$menu_id = 0;
	}

	$whatsapp_number = preg_replace( '/\D+/', '', $value( 'whatsapp_number' ) );
	$whatsapp_number = substr( $whatsapp_number, 0, 20 );

	$icon_options = aradz_header_icon_options();
	$cta_icon     = sanitize_key( $value( 'cta_icon' ) );
	if ( ! isset( $icon_options[ $cta_icon ] ) ) {
		$cta_icon = $defaults['cta_icon'];
	}

	return array(
		'announcement_enabled'   => empty( $input['announcement_enabled'] ) ? 0 : 1,
		'announcement_primary'   => sanitize_text_field( $value( 'announcement_primary' ) ),
		'announcement_secondary' => sanitize_text_field( $value( 'announcement_secondary' ) ),
		'contact_email'          => sanitize_email( $value( 'contact_email' ) ),
		'whatsapp_label'         => sanitize_text_field( $value( 'whatsapp_label' ) ),
		'whatsapp_number'        => $whatsapp_number,
		'brand_logo_id'          => $logo_id,
		'brand_name'             => sanitize_text_field( $value( 'brand_name' ) ),
		'brand_tagline'          => sanitize_text_field( $value( 'brand_tagline' ) ),
		'primary_menu_id'        => $menu_id,
		'cta_enabled'            => empty( $input['cta_enabled'] ) ? 0 : 1,
		'cta_label'              => sanitize_text_field( $value( 'cta_label' ) ),
		'cta_url'                => sanitize_text_field( $value( 'cta_url' ) ),
		'cta_icon'               => $cta_icon,
	);
}

function aradz_header_setting_fields() {
	return array(
		'announcement_enabled' => array(
			'title'       => __( 'Show announcement bar', 'aradz-themes' ),
			'type'        => 'checkbox',
			'section'     => 'announcement',
			'description' => __( 'Show or hide the top announcement and contact bar.', 'aradz-themes' ),
		),
		'announcement_primary' => array(
			'title'       => __( 'Primary announcement', 'aradz-themes' ),
			'type'        => 'text',
			'section'     => 'announcement',
			'description' => '',
		),
		'announcement_secondary' => array(
			'title'       => __( 'Secondary announcement', 'aradz-themes' ),
			'type'        => 'text',
			'section'     => 'announcement',
			'description' => __( 'Leave blank to hide this message.', 'aradz-themes' ),
		),
		'contact_email' => array(
			'title'       => __( 'Contact email', 'aradz-themes' ),
			'type'        => 'email',
			'section'     => 'announcement',
			'description' => __( 'Leave blank to hide the email link.', 'aradz-themes' ),
		),
		'whatsapp_label' => array(
			'title'       => __( 'WhatsApp display text', 'aradz-themes' ),
			'type'        => 'text',
			'section'     => 'announcement',
			'description' => __( 'Text shown in the bar, for example +62 812-3456-7890.', 'aradz-themes' ),
		),
		'whatsapp_number' => array(
			'title'       => __( 'WhatsApp number', 'aradz-themes' ),
			'type'        => 'tel',
			'section'     => 'announcement',
			'description' => __( 'Use the international country code. Non-digit characters are removed when saved.', 'aradz-themes' ),
		),
		'brand_logo_id' => array(
			'title'       => __( 'Brand logo', 'aradz-themes' ),
			'type'        => 'image',
			'section'     => 'brand',
			'description' => __( 'If no image is selected, the theme displays its default mark.', 'aradz-themes' ),
		),
		'brand_name' => array(
			'title'       => __( 'Brand name', 'aradz-themes' ),
			'type'        => 'text',
			'section'     => 'brand',
			'description' => '',
		),
		'brand_tagline' => array(
			'title'       => __( 'Brand tagline', 'aradz-themes' ),
			'type'        => 'text',
			'section'     => 'brand',
			'description' => __( 'Leave blank to show only the brand name.', 'aradz-themes' ),
		),
		'primary_menu_id' => array(
			'title'       => __( 'Primary navigation menu', 'aradz-themes' ),
			'type'        => 'menu',
			'section'     => 'navigation',
			'description' => sprintf(
				/* translators: %s is the WordPress menu management URL. */
				__( 'Choose a menu here, or <a href="%s">create and edit menus</a>. Add child items for dropdowns. Set each item’s icon in its Icon field; use a child item CSS class such as filter-spices to filter matching WooCommerce product categories.', 'aradz-themes' ),
				esc_url( admin_url( 'nav-menus.php' ) )
			),
		),
		'cta_enabled' => array(
			'title'       => __( 'Show action button', 'aradz-themes' ),
			'type'        => 'checkbox',
			'section'     => 'action',
			'description' => __( 'Show or hide the button at the right side of the header.', 'aradz-themes' ),
		),
		'cta_label' => array(
			'title'       => __( 'Button text', 'aradz-themes' ),
			'type'        => 'text',
			'section'     => 'action',
			'description' => '',
		),
		'cta_url' => array(
			'title'       => __( 'Button link', 'aradz-themes' ),
			'type'        => 'text',
			'section'     => 'action',
			'description' => __( 'Enter an in-page anchor such as #rfq, a relative path, or a full URL.', 'aradz-themes' ),
		),
		'cta_icon' => array(
			'title'       => __( 'Button icon', 'aradz-themes' ),
			'type'        => 'select',
			'section'     => 'action',
			'description' => '',
		),
	);
}

function aradz_register_header_settings() {
	$page = 'aradz-settings';
	register_setting(
		'aradz_header_settings_group',
		'aradz_header_settings',
		array(
			'type'              => 'array',
			'default'           => aradz_header_default_settings(),
			'sanitize_callback' => 'aradz_sanitize_header_settings',
		)
	);

	add_settings_section(
		'brand',
		__( 'Brand identity', 'aradz-themes' ),
		'__return_false',
		$page
	);
	add_settings_section(
		'announcement',
		__( 'Announcement bar and contact details', 'aradz-themes' ),
		'__return_false',
		$page
	);
	add_settings_section(
		'navigation',
		__( 'Navigation', 'aradz-themes' ),
		'__return_false',
		$page
	);
	add_settings_section(
		'action',
		__( 'Header action button', 'aradz-themes' ),
		'__return_false',
		$page
	);

	foreach ( aradz_header_setting_fields() as $field_id => $field ) {
		add_settings_field(
			'aradz_header_' . $field_id,
			$field['title'],
			'aradz_render_header_setting_field',
			$page,
			$field['section'],
			array(
				'label_for' => 'aradz-header-' . str_replace( '_', '-', $field_id ),
				'field_id'  => $field_id,
			)
		);
	}
}
add_action( 'admin_init', 'aradz_register_header_settings' );

function aradz_sanitize_site_icon_id( $value ) {
	$image_id = absint( $value );

	return $image_id && wp_attachment_is_image( $image_id ) ? $image_id : 0;
}

function aradz_register_site_icon_setting() {
	register_setting(
		'aradz_site_icon_settings_group',
		'site_icon',
		array(
			'type'              => 'integer',
			'default'           => 0,
			'sanitize_callback' => 'aradz_sanitize_site_icon_id',
		)
	);
}
add_action( 'admin_init', 'aradz_register_site_icon_setting' );

function aradz_add_header_settings_page() {
	add_menu_page(
		__( 'Aradz Settings', 'aradz-themes' ),
		__( 'Aradz Settings', 'aradz-themes' ),
		'manage_options',
		'aradz-settings',
		'aradz_render_settings_page',
		'dashicons-admin-generic',
		58
	);
}
add_action( 'admin_menu', 'aradz_add_header_settings_page' );

function aradz_enqueue_settings_assets( $hook_suffix ) {
	if ( 'toplevel_page_aradz-settings' !== $hook_suffix ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_style(
		'aradz-admin-settings',
		get_theme_file_uri( '/assets/css/admin-settings.css' ),
		array(),
		wp_get_theme()->get( 'Version' )
	);
	wp_enqueue_script(
		'aradz-header-settings',
		get_theme_file_uri( '/assets/js/admin-header-settings.js' ),
		array( 'media-editor' ),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'admin_enqueue_scripts', 'aradz_enqueue_settings_assets' );

function aradz_render_header_setting_field( $args ) {
	$fields    = aradz_header_setting_fields();
	$field_id  = $args['field_id'];
	$field     = $fields[ $field_id ];
	$settings  = aradz_get_header_settings();
	$value     = isset( $settings[ $field_id ] ) ? $settings[ $field_id ] : '';
	$input_id  = 'aradz-header-' . str_replace( '_', '-', $field_id );
	$input_name = 'aradz_header_settings[' . $field_id . ']';

	switch ( $field['type'] ) {
		case 'checkbox':
			printf(
				'<input id="%1$s" type="checkbox" name="%2$s" value="1" %3$s>',
				esc_attr( $input_id ),
				esc_attr( $input_name ),
				checked( 1, (int) $value, false )
			);
			break;

		case 'image':
			$preview = $value ? wp_get_attachment_image( (int) $value, 'thumbnail', false, array( 'class' => 'aradz-header-logo-preview-image' ) ) : '';
			printf(
				'<input id="%1$s" type="hidden" name="%2$s" value="%3$d"><div id="aradz-header-logo-preview" class="aradz-header-logo-preview">%4$s</div><button type="button" class="button" id="aradz-select-header-logo">%5$s</button> <button type="button" class="button" id="aradz-clear-header-logo" %6$s>%7$s</button>',
				esc_attr( $input_id ),
				esc_attr( $input_name ),
				(int) $value,
				$preview, // WordPress builds and escapes attachment markup.
				esc_html__( 'Select image', 'aradz-themes' ),
				$value ? '' : 'disabled',
				esc_html__( 'Remove image', 'aradz-themes' )
			);
			break;

		case 'menu':
			$menus = wp_get_nav_menus( array( 'hide_empty' => false ) );
			printf( '<select id="%1$s" name="%2$s">', esc_attr( $input_id ), esc_attr( $input_name ) );
			printf( '<option value="0" %1$s>%2$s</option>', selected( 0, (int) $value, false ), esc_html__( 'Use the menu assigned to Primary Menu', 'aradz-themes' ) );
			foreach ( $menus as $menu ) {
				printf(
					'<option value="%1$d" %2$s>%3$s</option>',
					(int) $menu->term_id,
					selected( (int) $menu->term_id, (int) $value, false ),
					esc_html( $menu->name )
				);
			}
			echo '</select>';
			break;

		case 'select':
			$options = 'cta_icon' === $field_id ? aradz_header_icon_options() : array();
			printf( '<select id="%1$s" name="%2$s">', esc_attr( $input_id ), esc_attr( $input_name ) );
			foreach ( $options as $option_value => $option_label ) {
				printf(
					'<option value="%1$s" %2$s>%3$s</option>',
					esc_attr( $option_value ),
					selected( $option_value, $value, false ),
					esc_html( $option_label )
				);
			}
			echo '</select>';
			break;

		default:
			$type = in_array( $field['type'], array( 'text', 'email', 'tel', 'url' ), true ) ? $field['type'] : 'text';
			printf(
				'<input id="%1$s" class="regular-text" type="%2$s" name="%3$s" value="%4$s">',
				esc_attr( $input_id ),
				esc_attr( $type ),
				esc_attr( $input_name ),
				esc_attr( $value )
			);
			break;
	}

	if ( ! empty( $field['description'] ) ) {
		printf( '<p class="description">%s</p>', wp_kses_post( $field['description'] ) );
	}
}

function aradz_settings_tabs() {
	$tabs = array(
		'header' => array(
			'label'           => __( 'Header Settings', 'aradz-themes' ),
			'render_callback' => 'aradz_render_header_settings_tab',
		),
		'site-icon' => array(
			'label'           => __( 'Site Icon (Favicon)', 'aradz-themes' ),
			'render_callback' => 'aradz_render_site_icon_settings_tab',
		),
	);

	return apply_filters( 'aradz_settings_tabs', $tabs );
}

function aradz_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$tabs      = aradz_settings_tabs();
	$active_tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'header';
	if ( ! isset( $tabs[ $active_tab ] ) ) {
		$active_tab = 'header';
	}
	?>
	<div class="wrap aradz-settings-page">
		<h1><?php esc_html_e( 'Aradz Settings', 'aradz-themes' ); ?></h1>
		<p><?php esc_html_e( 'Configure the theme sections from this dashboard.', 'aradz-themes' ); ?></p>
		<?php settings_errors(); ?>
		<div class="aradz-settings-layout">
			<nav class="aradz-settings-tabs" aria-label="<?php esc_attr_e( 'Theme settings sections', 'aradz-themes' ); ?>">
				<?php foreach ( $tabs as $tab_id => $tab ) : ?>
					<a class="aradz-settings-tab<?php echo $active_tab === $tab_id ? ' is-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( array( 'page' => 'aradz-settings', 'tab' => $tab_id ), admin_url( 'admin.php' ) ) ); ?>" <?php echo $active_tab === $tab_id ? 'aria-current="page"' : ''; ?>>
						<?php echo esc_html( $tab['label'] ); ?>
					</a>
				<?php endforeach; ?>
			</nav>
			<section class="aradz-settings-panel" aria-labelledby="aradz-settings-panel-title">
				<h2 id="aradz-settings-panel-title"><?php echo esc_html( $tabs[ $active_tab ]['label'] ); ?></h2>
				<?php call_user_func( $tabs[ $active_tab ]['render_callback'] ); ?>
			</section>
		</div>
	</div>
	<?php
}

function aradz_render_header_settings_tab() {
	?>
	<p><?php esc_html_e( 'Update the brand, announcements, navigation menu, and action button displayed in the site header.', 'aradz-themes' ); ?></p>
	<form action="options.php" method="post">
		<?php
		settings_fields( 'aradz_header_settings_group' );
		do_settings_sections( 'aradz-settings' );
		submit_button( __( 'Save Header Settings', 'aradz-themes' ) );
		?>
	</form>
	<?php
}

function aradz_render_site_icon_settings_tab() {
	$site_icon_id = absint( get_option( 'site_icon', 0 ) );
	$preview      = $site_icon_id
		? wp_get_attachment_image( $site_icon_id, 'thumbnail', false, array( 'class' => 'aradz-site-icon-preview-image' ) )
		: '';
	?>
	<p><?php esc_html_e( 'Choose the image used as the browser favicon and supported device icons. WordPress outputs the icon tags automatically.', 'aradz-themes' ); ?></p>
	<form action="options.php" method="post">
		<?php settings_fields( 'aradz_site_icon_settings_group' ); ?>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><label for="aradz-site-icon"><?php esc_html_e( 'Favicon image', 'aradz-themes' ); ?></label></th>
				<td>
					<input type="hidden" id="aradz-site-icon" name="site_icon" value="<?php echo esc_attr( $site_icon_id ); ?>">
					<div id="aradz-site-icon-preview" class="aradz-site-icon-preview"><?php echo $preview; // WordPress builds and escapes attachment markup. ?></div>
					<button type="button" class="button" id="aradz-select-site-icon"><?php esc_html_e( 'Select favicon', 'aradz-themes' ); ?></button>
					<button type="button" class="button" id="aradz-clear-site-icon" <?php disabled( ! $site_icon_id ); ?>><?php esc_html_e( 'Remove favicon', 'aradz-themes' ); ?></button>
					<p class="description"><?php esc_html_e( 'Choose a square image for the clearest result. This uses WordPress Site Icon, so supported favicon and device icon markup is generated automatically.', 'aradz-themes' ); ?></p>
				</td>
			</tr>
		</table>
		<?php submit_button( __( 'Save Site Icon', 'aradz-themes' ) ); ?>
	</form>
	<?php
}
