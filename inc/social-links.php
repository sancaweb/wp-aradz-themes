<?php
/**
 * Shared social links settings, block, shortcode, and renderer.
 */

function aradz_social_link_networks() {
	return array(
		'facebook' => array(
			'label' => __( 'Facebook', 'aradz-themes' ),
			'icon'  => 'fa-facebook-f',
		),
		'linkedin' => array(
			'label' => __( 'LinkedIn', 'aradz-themes' ),
			'icon'  => 'fa-linkedin-in',
		),
		'instagram' => array(
			'label' => __( 'Instagram', 'aradz-themes' ),
			'icon'  => 'fa-instagram',
		),
		'youtube' => array(
			'label' => __( 'YouTube', 'aradz-themes' ),
			'icon'  => 'fa-youtube',
		),
	);
}

function aradz_social_links_default_settings() {
	return array(
		'facebook'      => 'https://www.facebook.com/PTGarudaAgriIndonesia/',
		'linkedin'      => 'https://linkedin.com/company/pt-garuda-agri-indonesia',
		'instagram'     => 'https://www.instagram.com/pt_garuda_agri_indonesia',
		'youtube'       => 'https://www.youtube.com/@GarudaAgriIndonesia',
		'show_in_footer'=> 0,
	);
}

function aradz_sanitize_social_link_url( $value ) {
	if ( ! is_scalar( $value ) ) {
		return '';
	}

	$url = esc_url_raw( trim( (string) $value ), array( 'http', 'https' ) );
	if ( '' === $url ) {
		return '';
	}

	$parts = wp_parse_url( $url );
	$scheme = isset( $parts['scheme'] ) ? strtolower( $parts['scheme'] ) : '';
	if ( empty( $parts['host'] ) || ! in_array( $scheme, array( 'http', 'https' ), true ) ) {
		return '';
	}

	return $url;
}

function aradz_sanitize_social_links_settings( $input ) {
	$input    = is_array( $input ) ? $input : array();
	$settings = array();

	foreach ( aradz_social_link_networks() as $network => $details ) {
		$settings[ $network ] = isset( $input[ $network ] )
			? aradz_sanitize_social_link_url( $input[ $network ] )
			: '';
	}

	$settings['show_in_footer'] = empty( $input['show_in_footer'] ) ? 0 : 1;
	return $settings;
}

function aradz_get_social_links_settings() {
	$saved_settings = get_option( 'aradz_social_links', array() );
	if ( ! is_array( $saved_settings ) ) {
		$saved_settings = array();
	}

	$settings = wp_parse_args( $saved_settings, aradz_social_links_default_settings() );
	foreach ( aradz_social_link_networks() as $network => $details ) {
		$settings[ $network ] = aradz_sanitize_social_link_url( $settings[ $network ] );
	}
	$settings['show_in_footer'] = empty( $settings['show_in_footer'] ) ? 0 : 1;

	return $settings;
}

function aradz_social_links_editor_data() {
	$settings = aradz_get_social_links_settings();
	$items    = array();

	foreach ( aradz_social_link_networks() as $network => $details ) {
		if ( '' === $settings[ $network ] ) {
			continue;
		}

		$items[] = array(
			'id'    => $network,
			'label' => $details['label'],
			'icon'  => $details['icon'],
			'url'   => $settings[ $network ],
		);
	}

	return array( 'items' => $items );
}

function aradz_render_social_links( $attributes = array() ) {
	$attributes = is_array( $attributes ) ? $attributes : array();
	$alignment  = isset( $attributes['alignment'] ) && in_array( $attributes['alignment'], array( 'left', 'center', 'right' ), true )
		? $attributes['alignment']
		: 'left';
	$size       = isset( $attributes['size'] ) && in_array( $attributes['size'], array( 'small', 'medium', 'large' ), true )
		? $attributes['size']
		: 'medium';
	$show_labels = ! empty( $attributes['showLabels'] );
	$settings    = aradz_get_social_links_settings();
	$networks    = aradz_social_link_networks();
	$extra_class = isset( $attributes['className'] ) && is_scalar( $attributes['className'] )
		? preg_split( '/\s+/', trim( (string) $attributes['className'] ) )
		: array();
	$class_names = array_merge(
		array( 'aradz-social-links', 'aradz-social-links--align-' . $alignment, 'aradz-social-links--size-' . $size ),
		$show_labels ? array( 'aradz-social-links--with-labels' ) : array(),
		array_filter( array_map( 'sanitize_html_class', $extra_class ) )
	);

	$active_networks = array();
	foreach ( $networks as $network => $details ) {
		if ( '' !== $settings[ $network ] ) {
			$active_networks[ $network ] = $details;
		}
	}
	if ( empty( $active_networks ) ) {
		return '';
	}

	ob_start();
	?>
	<nav class="<?php echo esc_attr( implode( ' ', $class_names ) ); ?>" aria-label="<?php esc_attr_e( 'Social media links', 'aradz-themes' ); ?>">
		<?php foreach ( $active_networks as $network => $details ) : ?>
			<a class="aradz-social-links__link" href="<?php echo esc_url( $settings[ $network ] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $details['label'] ); ?>">
				<i class="fa-brands <?php echo esc_attr( $details['icon'] ); ?>" aria-hidden="true"></i>
				<?php if ( $show_labels ) : ?><span class="aradz-social-links__label"><?php echo esc_html( $details['label'] ); ?></span><?php endif; ?>
			</a>
		<?php endforeach; ?>
	</nav>
	<?php
	return ob_get_clean();
}

function aradz_render_social_links_block( $attributes = array() ) {
	return aradz_render_social_links( $attributes );
}

function aradz_register_social_links_block() {
	$script_path = get_theme_file_path( '/blocks/social-links/index.js' );
	wp_register_script(
		'aradz-social-links-editor',
		get_theme_file_uri( '/blocks/social-links/index.js' ),
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ),
		file_exists( $script_path ) ? filemtime( $script_path ) : false,
		true
	);
	register_block_type(
		get_theme_file_path( '/blocks/social-links' ),
		array( 'render_callback' => 'aradz_render_social_links_block' )
	);
	wp_localize_script( 'aradz-social-links-editor', 'aradzSocialLinksEditorData', aradz_social_links_editor_data() );
}
add_action( 'init', 'aradz_register_social_links_block' );

function aradz_enqueue_social_links_editor_styles() {
	wp_enqueue_style(
		'aradz-social-links-editor-icons',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
		array(),
		'6.4.0'
	);
}
add_action( 'enqueue_block_editor_assets', 'aradz_enqueue_social_links_editor_styles' );

function aradz_register_social_links_settings() {
	register_setting(
		'aradz_social_links_settings_group',
		'aradz_social_links',
		array(
			'type'              => 'array',
			'default'           => aradz_social_links_default_settings(),
			'sanitize_callback' => 'aradz_sanitize_social_links_settings',
		)
	);
}
add_action( 'admin_init', 'aradz_register_social_links_settings' );

function aradz_add_social_links_settings_tab( $tabs ) {
	$tabs['social-links'] = array(
		'label'           => __( 'Social Links', 'aradz-themes' ),
		'render_callback' => 'aradz_render_social_links_settings_tab',
	);

	return $tabs;
}
add_filter( 'aradz_settings_tabs', 'aradz_add_social_links_settings_tab' );

function aradz_render_social_links_settings_tab() {
	$settings = aradz_get_social_links_settings();
	?>
	<p><?php esc_html_e( 'Manage the social media URLs used by the Social Links block, homepage hero, and optional footer links. Leave a URL blank to hide that icon.', 'aradz-themes' ); ?></p>
	<form action="options.php" method="post">
		<?php settings_fields( 'aradz_social_links_settings_group' ); ?>
		<table class="form-table" role="presentation">
			<?php foreach ( aradz_social_link_networks() as $network => $details ) : ?>
				<tr>
					<th scope="row"><label for="aradz-social-link-<?php echo esc_attr( $network ); ?>"><?php echo esc_html( $details['label'] ); ?></label></th>
					<td><input class="regular-text" type="url" id="aradz-social-link-<?php echo esc_attr( $network ); ?>" name="aradz_social_links[<?php echo esc_attr( $network ); ?>]" value="<?php echo esc_attr( $settings[ $network ] ); ?>" placeholder="https://"></td>
				</tr>
			<?php endforeach; ?>
			<tr>
				<th scope="row"><label for="aradz-social-links-footer"><?php esc_html_e( 'Footer display', 'aradz-themes' ); ?></label></th>
				<td>
					<label for="aradz-social-links-footer">
						<input type="checkbox" id="aradz-social-links-footer" name="aradz_social_links[show_in_footer]" value="1" <?php checked( 1, (int) $settings['show_in_footer'] ); ?>>
						<?php esc_html_e( 'Show these icons in the site footer', 'aradz-themes' ); ?>
					</label>
				</td>
			</tr>
		</table>
		<?php submit_button( __( 'Save Social Links', 'aradz-themes' ) ); ?>
	</form>
	<?php
}
