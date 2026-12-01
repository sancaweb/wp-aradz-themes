<?php
/**
 * Settings and placement rules for the shared RFQ section.
 */

function aradz_rfq_default_settings() {
	return array(
		'show_homepage' => 1,
		'page_ids'      => array(),
	);
}

function aradz_get_rfq_settings() {
	$saved_settings = get_option( 'aradz_rfq_settings', array() );
	if ( ! is_array( $saved_settings ) ) {
		$saved_settings = array();
	}

	$settings = wp_parse_args( $saved_settings, aradz_rfq_default_settings() );

	return array(
		'show_homepage' => empty( $settings['show_homepage'] ) ? 0 : 1,
		'page_ids'      => is_array( $settings['page_ids'] ) ? array_values( array_unique( array_filter( array_map( 'absint', $settings['page_ids'] ) ) ) ) : array(),
	);
}

function aradz_sanitize_rfq_settings( $input ) {
	$input       = is_array( $input ) ? $input : array();
	$show_home   = empty( $input['show_homepage'] ) ? 0 : 1;
	$selected    = isset( $input['page_ids'] ) && is_array( $input['page_ids'] ) ? array_map( 'absint', $input['page_ids'] ) : array();
	$front_page  = 'page' === get_option( 'show_on_front' ) ? absint( get_option( 'page_on_front' ) ) : 0;
	$valid_pages = get_pages(
		array(
			'post_status' => 'publish',
			'sort_column' => 'post_title',
			'sort_order'  => 'asc',
		)
	);
	$valid_ids   = array();

	foreach ( $valid_pages as $page ) {
		$page_id = (int) $page->ID;
		if ( $page_id !== $front_page && in_array( $page_id, $selected, true ) ) {
			$valid_ids[] = $page_id;
		}
	}

	return array(
		'show_homepage' => $show_home,
		'page_ids'      => $valid_ids,
	);
}

function aradz_register_rfq_settings() {
	register_setting(
		'aradz_rfq_settings_group',
		'aradz_rfq_settings',
		array(
			'type'              => 'array',
			'default'           => aradz_rfq_default_settings(),
			'sanitize_callback' => 'aradz_sanitize_rfq_settings',
		)
	);
}
add_action( 'admin_init', 'aradz_register_rfq_settings' );

function aradz_should_display_rfq() {
	$settings = aradz_get_rfq_settings();

	if ( is_front_page() ) {
		return ! empty( $settings['show_homepage'] );
	}

	return is_page() && in_array( get_queried_object_id(), $settings['page_ids'], true );
}

function aradz_get_rfq_target_url() {
	if ( aradz_should_display_rfq() ) {
		return '#rfq';
	}

	$settings = aradz_get_rfq_settings();
	if ( ! empty( $settings['show_homepage'] ) ) {
		return home_url( '/#rfq' );
	}

	foreach ( $settings['page_ids'] as $page_id ) {
		$page_url = get_permalink( $page_id );
		if ( $page_url ) {
			return $page_url . '#rfq';
		}
	}

	return '';
}

function aradz_add_rfq_settings_tab( $tabs ) {
	$tabs['rfq'] = array(
		'label'           => __( 'RFQ Settings', 'aradz-themes' ),
		'render_callback' => 'aradz_render_rfq_settings_tab',
	);

	return $tabs;
}
add_filter( 'aradz_settings_tabs', 'aradz_add_rfq_settings_tab' );

function aradz_render_rfq_settings_tab() {
	$settings     = aradz_get_rfq_settings();
	$front_page   = 'page' === get_option( 'show_on_front' ) ? absint( get_option( 'page_on_front' ) ) : 0;
	$pages        = get_pages(
		array(
			'post_status' => 'publish',
			'sort_column' => 'post_title',
			'sort_order'  => 'asc',
		)
	);
	$selectable_pages = array_filter(
		$pages,
		static function ( $page ) use ( $front_page ) {
			return (int) $page->ID !== $front_page;
		}
	);
	?>
	<p><?php esc_html_e( 'Choose where the shared Request for Quotation form appears. It is placed after the page content and before the footer; on the homepage it follows the Corporate Offices section.', 'aradz-themes' ); ?></p>
	<form action="options.php" method="post">
		<?php settings_fields( 'aradz_rfq_settings_group' ); ?>
		<table class="form-table" role="presentation">
			<tbody>
				<tr>
					<th scope="row"><?php esc_html_e( 'Homepage', 'aradz-themes' ); ?></th>
					<td>
						<label for="aradz-rfq-show-homepage">
							<input id="aradz-rfq-show-homepage" type="checkbox" name="aradz_rfq_settings[show_homepage]" value="1" <?php checked( 1, $settings['show_homepage'] ); ?>>
							<?php esc_html_e( 'Show the RFQ section on the homepage', 'aradz-themes' ); ?>
						</label>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Other pages', 'aradz-themes' ); ?></th>
					<td>
						<?php if ( empty( $selectable_pages ) ) : ?>
							<p class="description"><?php esc_html_e( 'There are no other published pages to choose.', 'aradz-themes' ); ?></p>
						<?php else : ?>
							<fieldset>
								<legend class="screen-reader-text"><?php esc_html_e( 'Select pages for the RFQ section', 'aradz-themes' ); ?></legend>
								<?php foreach ( $selectable_pages as $page ) : ?>
									<label class="aradz-rfq-page-option">
										<input type="checkbox" name="aradz_rfq_settings[page_ids][]" value="<?php echo esc_attr( $page->ID ); ?>" <?php checked( in_array( (int) $page->ID, $settings['page_ids'], true ) ); ?>>
										<?php echo esc_html( get_the_title( $page ) ); ?>
									</label>
								<?php endforeach; ?>
							</fieldset>
						<?php endif; ?>
					</td>
				</tr>
			</tbody>
		</table>
		<?php submit_button( __( 'Save RFQ Settings', 'aradz-themes' ) ); ?>
	</form>
	<?php
}
