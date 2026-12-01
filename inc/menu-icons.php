<?php
/**
 * Per-item Font Awesome icons for classic WordPress navigation menus.
 */

function aradz_menu_icon_options() {
	return array(
		'fa-house'             => __( 'Home', 'aradz-themes' ),
		'fa-circle-info'       => __( 'Information', 'aradz-themes' ),
		'fa-boxes-stacked'     => __( 'Products', 'aradz-themes' ),
		'fa-pepper-hot'        => __( 'Spices', 'aradz-themes' ),
		'fa-mug-hot'           => __( 'Coffee', 'aradz-themes' ),
		'fa-oil-can'           => __( 'Coconut oil', 'aradz-themes' ),
		'fa-seedling'          => __( 'Agriculture', 'aradz-themes' ),
		'fa-list-check'        => __( 'Specifications', 'aradz-themes' ),
		'fa-building'          => __( 'Office', 'aradz-themes' ),
		'fa-globe'             => __( 'Global', 'aradz-themes' ),
		'fa-envelope'          => __( 'Email', 'aradz-themes' ),
		'fa-phone'             => __( 'Phone', 'aradz-themes' ),
		'fa-paper-plane'       => __( 'Request quote', 'aradz-themes' ),
		'fa-arrow-right'       => __( 'Arrow', 'aradz-themes' ),
	);
}

function aradz_render_menu_item_icon_field( $item_id, $menu_item, $depth, $args, $current_object_id ) {
	$icon_options  = aradz_menu_icon_options();
	$selected_icon = '';
	if ( metadata_exists( 'post', $item_id, '_aradz_menu_icon' ) ) {
		$selected_icon = sanitize_key( get_post_meta( $item_id, '_aradz_menu_icon', true ) );
	} else {
		$menu_item_classes = isset( $menu_item->classes ) ? (array) $menu_item->classes : array();
		foreach ( $menu_item_classes as $class_name ) {
			if ( isset( $icon_options[ $class_name ] ) ) {
				$selected_icon = $class_name;
				break;
			}
		}
	}
	if ( ! isset( $icon_options[ $selected_icon ] ) ) {
		$selected_icon = '';
	}
	$field_id = 'edit-menu-item-aradz-icon-' . absint( $item_id );
	?>
	<p class="description description-wide aradz-menu-icon-field">
		<label for="<?php echo esc_attr( $field_id ); ?>">
			<span class="title"><?php esc_html_e( 'Icon', 'aradz-themes' ); ?></span>
			<select id="<?php echo esc_attr( $field_id ); ?>" class="aradz-menu-icon-select" name="aradz_menu_icons[<?php echo absint( $item_id ); ?>]">
				<option value="" <?php selected( '', $selected_icon ); ?>><?php esc_html_e( 'No icon', 'aradz-themes' ); ?></option>
				<?php foreach ( $icon_options as $icon_class => $label ) : ?>
					<option value="<?php echo esc_attr( $icon_class ); ?>" <?php selected( $icon_class, $selected_icon ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
			<span class="aradz-menu-icon-preview" aria-hidden="true">
				<?php if ( '' !== $selected_icon ) : ?>
					<i class="fa-solid <?php echo esc_attr( $selected_icon ); ?>"></i>
				<?php else : ?>
					<i class="fa-solid fa-icons"></i>
				<?php endif; ?>
			</span>
		</label>
	</p>
	<?php
}
add_action( 'wp_nav_menu_item_custom_fields', 'aradz_render_menu_item_icon_field', 10, 5 );

function aradz_save_menu_item_icon( $menu_id, $menu_item_id, $menu_item_data ) {
	if ( ! current_user_can( 'edit_theme_options' ) || ! isset( $_POST['update-nav-menu-nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['update-nav-menu-nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'update-nav_menu' ) ) {
		return;
	}

	if ( ! isset( $_POST['aradz_menu_icons'] ) || ! is_array( $_POST['aradz_menu_icons'] ) ) {
		return;
	}

	$submitted_icons = wp_unslash( $_POST['aradz_menu_icons'] );
	$item_key        = (string) absint( $menu_item_id );
	if ( ! array_key_exists( $item_key, $submitted_icons ) || ! is_scalar( $submitted_icons[ $item_key ] ) ) {
		return;
	}

	$icon = sanitize_key( $submitted_icons[ $item_key ] );
	if ( '' === $icon ) {
		update_post_meta( $menu_item_id, '_aradz_menu_icon', '' );
		return;
	}

	$icon_options = aradz_menu_icon_options();
	if ( isset( $icon_options[ $icon ] ) ) {
		update_post_meta( $menu_item_id, '_aradz_menu_icon', $icon );
	}
}
add_action( 'wp_update_nav_menu_item', 'aradz_save_menu_item_icon', 10, 3 );

function aradz_enqueue_menu_icon_assets( $hook_suffix ) {
	if ( 'nav-menus.php' !== $hook_suffix ) {
		return;
	}

	wp_enqueue_style(
		'aradz-menu-icons-font-awesome',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
		array(),
		'6.4.0'
	);
	wp_enqueue_style(
		'aradz-menu-icons-admin',
		get_theme_file_uri( '/assets/css/admin-menu-icons.css' ),
		array( 'aradz-menu-icons-font-awesome' ),
		wp_get_theme()->get( 'Version' )
	);
	wp_enqueue_script(
		'aradz-menu-icons-admin',
		get_theme_file_uri( '/assets/js/admin-menu-icons.js' ),
		array(),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'admin_enqueue_scripts', 'aradz_enqueue_menu_icon_assets' );
