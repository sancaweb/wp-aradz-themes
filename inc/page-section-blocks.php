<?php
/**
 * Reusable page sections for About, Contact, and other content pages.
 */

function aradz_page_section_text( $value ) {
	return is_scalar( $value ) ? (string) $value : '';
}

function aradz_page_section_image_markup( $image_id, $image_url, $image_alt, $class_name ) {
	$image_id  = absint( $image_id );
	$image_url = esc_url_raw( aradz_page_section_text( $image_url ), array( 'http', 'https' ) );
	$image_alt = sanitize_text_field( aradz_page_section_text( $image_alt ) );

	if ( $image_id && wp_attachment_is_image( $image_id ) ) {
		if ( '' === $image_alt ) {
			$image_alt = (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true );
		}

		return wp_get_attachment_image(
			$image_id,
			'large',
			false,
			array(
				'class'   => $class_name,
				'alt'     => $image_alt,
				'loading' => 'lazy',
			)
		);
	}

	if ( '' === $image_url ) {
		return '';
	}

	return sprintf(
		'<img class="%1$s" src="%2$s" alt="%3$s" loading="lazy">',
		esc_attr( $class_name ),
		esc_url( $image_url ),
		esc_attr( $image_alt )
	);
}

function aradz_page_section_attachment_id_from_path( $relative_path ) {
	global $wpdb;

	$relative_path = ltrim( sanitize_text_field( aradz_page_section_text( $relative_path ) ), '/' );
	if ( '' === $relative_path || ! isset( $wpdb->postmeta ) ) {
		return 0;
	}

	$attachment_id = $wpdb->get_var(
		$wpdb->prepare(
			"SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = %s AND meta_value = %s LIMIT 1",
			'_wp_attached_file',
			$relative_path
		)
	);

	return absint( $attachment_id );
}

function aradz_page_section_pattern_image_attributes( $relative_path, $image_alt ) {
	$image_id = aradz_page_section_attachment_id_from_path( $relative_path );
	$image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'full' ) : '';

	return array(
		'imageId'  => $image_id,
		'imageUrl' => $image_url ? $image_url : '',
		'imageAlt' => sanitize_text_field( $image_alt ),
	);
}

function aradz_page_hero_default_attributes() {
	return array(
		'sectionId'            => 'about-hero',
		'eyebrow'              => 'About Garuda Agri',
		'title'                => 'From the Heart of Indonesia to the World',
		'description'          => 'Delivering premium spices directly from Indonesian farmers to global markets.',
		'layout'               => 'split',
		'imageId'              => 0,
		'imageUrl'             => '',
		'imageAlt'             => '',
		'imagePosition'        => 'right',
		'background'           => 'cream',
		'primaryButtonText'    => 'Explore Our Products',
		'primaryButtonUrl'     => '#about-products',
		'secondaryButtonText'  => 'Contact Our Team',
		'secondaryButtonUrl'   => '/contact/',
	);
}

function aradz_sanitize_page_hero_description( $description ) {
	$description = aradz_page_section_text( $description );
	if ( preg_match( '/<\/?(?:p|br|strong|b|em|i|a|span|u|s|del|code|sub|sup|ul|ol|li|blockquote)\b/i', $description ) ) {
		return wp_kses_post( $description );
	}

	return wpautop( esc_html( sanitize_textarea_field( $description ) ) );
}

function aradz_sanitize_page_hero_attributes( $attributes ) {
	$defaults   = aradz_page_hero_default_attributes();
	$attributes = is_array( $attributes ) ? $attributes : array();
	$values     = wp_parse_args( $attributes, $defaults );

	foreach ( array( 'eyebrow', 'title', 'imageAlt', 'primaryButtonText', 'secondaryButtonText' ) as $key ) {
		$values[ $key ] = sanitize_text_field( aradz_page_section_text( $values[ $key ] ) );
	}
	$values['description'] = aradz_sanitize_page_hero_description( $values['description'] );
	$values['sectionId']   = sanitize_html_class( aradz_page_section_text( $values['sectionId'] ) );
	$values['imageId']     = absint( $values['imageId'] );
	$values['imageUrl']    = esc_url_raw( aradz_page_section_text( $values['imageUrl'] ), array( 'http', 'https' ) );
	$values['primaryButtonUrl']   = esc_url_raw( aradz_page_section_text( $values['primaryButtonUrl'] ), array( 'http', 'https' ) );
	$values['secondaryButtonUrl'] = esc_url_raw( aradz_page_section_text( $values['secondaryButtonUrl'] ), array( 'http', 'https' ) );

	$values['layout'] = in_array( $values['layout'], array( 'split', 'centered', 'image-first' ), true ) ? $values['layout'] : $defaults['layout'];
	$values['imagePosition'] = in_array( $values['imagePosition'], array( 'left', 'right' ), true ) ? $values['imagePosition'] : $defaults['imagePosition'];
	$values['background'] = in_array( $values['background'], array( 'cream', 'sand', 'white' ), true ) ? $values['background'] : $defaults['background'];

	return $values;
}

function aradz_render_page_hero( $attributes = array() ) {
	$values       = aradz_sanitize_page_hero_attributes( $attributes );
	$image_markup = aradz_page_section_image_markup( $values['imageId'], $values['imageUrl'], $values['imageAlt'], 'aradz-page-hero__image' );
	$classes      = array(
		'aradz-page-hero',
		'is-layout-' . $values['layout'],
		'is-image-' . $values['imagePosition'],
		'is-background-' . $values['background'],
	);
	if ( '' === $image_markup ) {
		$classes[] = 'has-no-image';
	}
	ob_start();
	?>
	<section<?php echo '' !== $values['sectionId'] ? ' id="' . esc_attr( $values['sectionId'] ) . '"' : ''; ?> class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
		<div class="aradz-page-hero__inner">
			<div class="aradz-page-hero__copy">
				<?php if ( '' !== $values['eyebrow'] ) : ?><span class="aradz-page-hero__eyebrow"><?php echo esc_html( $values['eyebrow'] ); ?></span><?php endif; ?>
				<?php if ( '' !== $values['title'] ) : ?><h1 class="aradz-page-hero__title"><?php echo esc_html( $values['title'] ); ?></h1><?php endif; ?>
				<?php if ( '' !== $values['description'] ) : ?><div class="aradz-page-hero__description"><?php echo wp_kses_post( $values['description'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rich text is sanitized with the post HTML allowlist. ?></div><?php endif; ?>
				<?php if ( '' !== $values['primaryButtonText'] || '' !== $values['secondaryButtonText'] ) : ?>
					<div class="aradz-page-hero__actions">
						<?php if ( '' !== $values['primaryButtonText'] && '' !== $values['primaryButtonUrl'] ) : ?><a class="aradz-page-hero__button is-primary" href="<?php echo esc_url( $values['primaryButtonUrl'] ); ?>"><?php echo esc_html( $values['primaryButtonText'] ); ?></a><?php endif; ?>
						<?php if ( '' !== $values['secondaryButtonText'] && '' !== $values['secondaryButtonUrl'] ) : ?><a class="aradz-page-hero__button is-secondary" href="<?php echo esc_url( $values['secondaryButtonUrl'] ); ?>"><?php echo esc_html( $values['secondaryButtonText'] ); ?></a><?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
			<?php if ( '' !== $image_markup ) : ?>
				<figure class="aradz-page-hero__media"><?php echo $image_markup; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Generated with escaped WordPress attachment helpers or escaped image attributes. ?></figure>
			<?php endif; ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

function aradz_story_section_default_attributes() {
	return array(
		'sectionId'     => 'our-story',
		'eyebrow'       => 'Our Story',
		'title'         => 'Rooted in Indonesia. Connected to global buyers.',
		'body'          => "PT Garuda Agri Indonesia is an Indonesian export company specializing in high-quality agricultural products, with a primary focus on spices. We work closely with local farmers and cooperatives to bring authentic Indonesian flavors to the global stage.\n\nIndonesia has been known for centuries as the Spice Islands, and we proudly continue this tradition by connecting Indonesian producers with global buyers.",
		'imageId'       => 0,
		'imageUrl'      => '',
		'imageAlt'      => '',
		'imagePosition' => 'left',
		'background'    => 'white',
		'buttonText'    => '',
		'buttonUrl'     => '',
	);
}

function aradz_sanitize_story_section_body( $body ) {
	$body = aradz_page_section_text( $body );
	if ( preg_match( '/<\/?(?:p|br|strong|b|em|i|a|span|u|s|del|code|sub|sup|ul|ol|li|blockquote)\b/i', $body ) ) {
		return wp_kses_post( $body );
	}

	return wpautop( esc_html( sanitize_textarea_field( $body ) ) );
}

function aradz_sanitize_story_section_attributes( $attributes ) {
	$defaults   = aradz_story_section_default_attributes();
	$attributes = is_array( $attributes ) ? $attributes : array();
	$values     = wp_parse_args( $attributes, $defaults );

	foreach ( array( 'eyebrow', 'title', 'imageAlt', 'buttonText' ) as $key ) {
		$values[ $key ] = sanitize_text_field( aradz_page_section_text( $values[ $key ] ) );
	}
	$values['body']          = aradz_sanitize_story_section_body( $values['body'] );
	$values['sectionId']     = sanitize_html_class( aradz_page_section_text( $values['sectionId'] ) );
	$values['imageId']       = absint( $values['imageId'] );
	$values['imageUrl']      = esc_url_raw( aradz_page_section_text( $values['imageUrl'] ), array( 'http', 'https' ) );
	$values['buttonUrl']     = esc_url_raw( aradz_page_section_text( $values['buttonUrl'] ), array( 'http', 'https' ) );
	$values['imagePosition'] = in_array( $values['imagePosition'], array( 'left', 'right' ), true ) ? $values['imagePosition'] : $defaults['imagePosition'];
	$values['background']    = in_array( $values['background'], array( 'cream', 'sand', 'white' ), true ) ? $values['background'] : $defaults['background'];

	return $values;
}

function aradz_render_story_section( $attributes = array() ) {
	$values       = aradz_sanitize_story_section_attributes( $attributes );
	$image_markup = aradz_page_section_image_markup( $values['imageId'], $values['imageUrl'], $values['imageAlt'], 'aradz-story-section__image' );
	$classes      = array( 'aradz-story-section', 'is-image-' . $values['imagePosition'], 'is-background-' . $values['background'] );
	if ( '' === $image_markup ) {
		$classes[] = 'has-no-image';
	}
	ob_start();
	?>
	<section<?php echo '' !== $values['sectionId'] ? ' id="' . esc_attr( $values['sectionId'] ) . '"' : ''; ?> class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
		<div class="aradz-story-section__inner">
			<?php if ( '' !== $image_markup ) : ?><figure class="aradz-story-section__media"><?php echo $image_markup; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Generated with escaped WordPress attachment helpers or escaped attributes. ?></figure><?php endif; ?>
			<div class="aradz-story-section__copy">
				<?php if ( '' !== $values['eyebrow'] ) : ?><span class="aradz-story-section__eyebrow"><?php echo esc_html( $values['eyebrow'] ); ?></span><?php endif; ?>
				<?php if ( '' !== $values['title'] ) : ?><h2 class="aradz-story-section__title"><?php echo esc_html( $values['title'] ); ?></h2><?php endif; ?>
				<?php if ( '' !== $values['body'] ) : ?><div class="aradz-story-section__body"><?php echo wp_kses_post( $values['body'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rich text is sanitized with the post HTML allowlist. ?></div><?php endif; ?>
				<?php if ( '' !== $values['buttonText'] && '' !== $values['buttonUrl'] ) : ?><a class="aradz-story-section__link" href="<?php echo esc_url( $values['buttonUrl'] ); ?>"><?php echo esc_html( $values['buttonText'] ); ?><span aria-hidden="true">&rarr;</span></a><?php endif; ?>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

function aradz_vision_mission_default_attributes() {
	return array(
		'sectionId'     => 'vision-mission',
		'imageId'       => 0,
		'imageUrl'      => '',
		'imageAlt'      => '',
		'imagePosition' => 'left',
		'background'    => 'white',
		'visionTitle'   => 'Our Vision',
		'visionText'    => 'To become a leading Indonesian exporter of agricultural products, starting with spices, while promoting sustainability, farmer empowerment, and global trade partnerships.',
		'missionTitle'  => 'Our Mission',
		'missions'      => array(
			array( 'icon' => 'fa-seedling', 'text' => 'Support local farmers and cooperatives by providing fair market access.' ),
			array( 'icon' => 'fa-box', 'text' => 'Deliver consistent, high-quality agricultural products worldwide.' ),
			array( 'icon' => 'fa-globe', 'text' => 'Build long-term partnerships with global buyers based on trust and reliability.' ),
			array( 'icon' => 'fa-recycle', 'text' => 'Promote sustainable and ethical agricultural practices.' ),
		),
	);
}

function aradz_vision_mission_icon_options() {
	return array( 'fa-seedling', 'fa-box', 'fa-globe', 'fa-recycle', 'fa-leaf', 'fa-handshake', 'fa-award', 'fa-ship' );
}

function aradz_sanitize_vision_mission_attributes( $attributes ) {
	$defaults   = aradz_vision_mission_default_attributes();
	$attributes = is_array( $attributes ) ? $attributes : array();
	$values     = wp_parse_args( $attributes, $defaults );

	$values['sectionId']     = sanitize_html_class( aradz_page_section_text( $values['sectionId'] ) );
	$values['imageId']       = absint( $values['imageId'] );
	$values['imageUrl']      = esc_url_raw( aradz_page_section_text( $values['imageUrl'] ), array( 'http', 'https' ) );
	$values['imageAlt']      = sanitize_text_field( aradz_page_section_text( $values['imageAlt'] ) );
	$values['imagePosition'] = in_array( $values['imagePosition'], array( 'left', 'right' ), true ) ? $values['imagePosition'] : $defaults['imagePosition'];
	$values['background']    = in_array( $values['background'], array( 'cream', 'sand', 'white' ), true ) ? $values['background'] : $defaults['background'];
	$values['visionTitle']   = sanitize_text_field( aradz_page_section_text( $values['visionTitle'] ) );
	$values['visionText']    = sanitize_textarea_field( aradz_page_section_text( $values['visionText'] ) );
	$values['missionTitle']  = sanitize_text_field( aradz_page_section_text( $values['missionTitle'] ) );

	$icons          = aradz_vision_mission_icon_options();
	$source_missions = is_array( $values['missions'] ) ? array_slice( array_values( $values['missions'] ), 0, 6 ) : $defaults['missions'];
	$values['missions'] = array();
	foreach ( $source_missions as $mission ) {
		if ( ! is_array( $mission ) ) {
			continue;
		}

		$icon = isset( $mission['icon'] ) && is_scalar( $mission['icon'] ) ? sanitize_key( (string) $mission['icon'] ) : 'fa-leaf';
		if ( ! in_array( $icon, $icons, true ) ) {
			$icon = 'fa-leaf';
		}

		$text = isset( $mission['text'] ) ? sanitize_textarea_field( aradz_page_section_text( $mission['text'] ) ) : '';
		if ( '' !== $text ) {
			$values['missions'][] = array(
				'icon' => $icon,
				'text' => $text,
			);
		}
	}

	return $values;
}

function aradz_render_vision_mission( $attributes = array() ) {
	$values       = aradz_sanitize_vision_mission_attributes( $attributes );
	$image_markup = aradz_page_section_image_markup( $values['imageId'], $values['imageUrl'], $values['imageAlt'], 'aradz-vision-mission__image' );
	$classes      = array( 'aradz-vision-mission', 'is-image-' . $values['imagePosition'], 'is-background-' . $values['background'] );
	if ( '' === $image_markup ) {
		$classes[] = 'has-no-image';
	}

	ob_start();
	?>
	<section<?php echo '' !== $values['sectionId'] ? ' id="' . esc_attr( $values['sectionId'] ) . '"' : ''; ?> class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
		<div class="aradz-vision-mission__inner">
			<figure class="aradz-vision-mission__media">
				<?php if ( '' !== $image_markup ) : ?><?php echo $image_markup; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Generated with escaped WordPress attachment helpers or escaped attributes. ?><?php else : ?><div class="aradz-vision-mission__placeholder"><?php esc_html_e( 'Select a sourcing or spice image in block settings.', 'aradz-themes' ); ?></div><?php endif; ?>
			</figure>
			<div class="aradz-vision-mission__content">
				<div class="aradz-vision-mission__vision">
					<?php if ( '' !== $values['visionTitle'] ) : ?><h2 class="aradz-vision-mission__title"><?php echo esc_html( $values['visionTitle'] ); ?></h2><?php endif; ?>
					<?php if ( '' !== $values['visionText'] ) : ?><p class="aradz-vision-mission__text"><?php echo nl2br( esc_html( $values['visionText'] ) ); ?></p><?php endif; ?>
				</div>
				<div class="aradz-vision-mission__mission">
					<?php if ( '' !== $values['missionTitle'] ) : ?><h2 class="aradz-vision-mission__title"><?php echo esc_html( $values['missionTitle'] ); ?></h2><?php endif; ?>
					<?php if ( $values['missions'] ) : ?>
						<ul class="aradz-vision-mission__list">
							<?php foreach ( $values['missions'] as $mission ) : ?>
								<li class="aradz-vision-mission__item"><span class="aradz-vision-mission__icon"><i class="fa-solid <?php echo esc_attr( $mission['icon'] ); ?>" aria-hidden="true"></i></span><span><?php echo nl2br( esc_html( $mission['text'] ) ); ?></span></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

function aradz_feature_grid_icon_options() {
	return array( 'fa-check', 'fa-handshake', 'fa-seedling', 'fa-award', 'fa-globe', 'fa-leaf', 'fa-ship', 'fa-certificate', 'fa-people-group', 'fa-box' );
}

function aradz_feature_grid_default_attributes() {
	return array(
		'sectionId'   => 'our-commitment',
		'eyebrow'     => 'Why Garuda Agri',
		'title'       => 'What we bring to every partnership',
		'description' => 'Local sourcing, careful quality control, and reliable global trade support.',
		'columns'     => 4,
		'background'  => 'sand',
		'items'       => array(
			array( 'icon' => 'fa-handshake', 'title' => 'Farmer partnerships', 'description' => 'We work closely with local farmers and cooperatives to support reliable, traceable sourcing.', 'accent' => 'red' ),
			array( 'icon' => 'fa-award', 'title' => 'Quality control', 'description' => 'Every batch is sorted, processed, and packed to meet the agreed product specifications.', 'accent' => 'amber' ),
			array( 'icon' => 'fa-globe', 'title' => 'Global trade support', 'description' => 'Our Indonesia and Singapore offices support international buyers across the trade process.', 'accent' => 'green' ),
			array( 'icon' => 'fa-leaf', 'title' => 'Responsible sourcing', 'description' => 'We support sustainable and ethical agricultural practices with our producer network.', 'accent' => 'red' ),
		),
	);
}

function aradz_sanitize_feature_grid_attributes( $attributes ) {
	$defaults   = aradz_feature_grid_default_attributes();
	$attributes = is_array( $attributes ) ? $attributes : array();
	$values     = wp_parse_args( $attributes, $defaults );

	foreach ( array( 'eyebrow', 'title' ) as $key ) {
		$values[ $key ] = sanitize_text_field( aradz_page_section_text( $values[ $key ] ) );
	}
	$values['description'] = sanitize_textarea_field( aradz_page_section_text( $values['description'] ) );
	$values['sectionId']   = sanitize_html_class( aradz_page_section_text( $values['sectionId'] ) );
	$values['columns']     = absint( $values['columns'] );
	$values['columns']     = in_array( $values['columns'], array( 2, 3, 4 ), true ) ? $values['columns'] : $defaults['columns'];
	$values['background']  = in_array( $values['background'], array( 'cream', 'sand', 'white' ), true ) ? $values['background'] : $defaults['background'];

	$source_items  = is_array( $values['items'] ) ? array_slice( array_values( $values['items'] ), 0, 6 ) : $defaults['items'];
	$valid_icons   = aradz_feature_grid_icon_options();
	$valid_accents = array( 'red', 'amber', 'green' );
	$values['items'] = array();

	foreach ( $source_items as $item ) {
		if ( ! is_array( $item ) ) {
			continue;
		}

		$icon = isset( $item['icon'] ) && is_scalar( $item['icon'] ) ? sanitize_key( (string) $item['icon'] ) : 'fa-leaf';
		if ( ! in_array( $icon, $valid_icons, true ) ) {
			$icon = 'fa-leaf';
		}
		$accent = isset( $item['accent'] ) && is_scalar( $item['accent'] ) ? sanitize_key( (string) $item['accent'] ) : 'red';
		if ( ! in_array( $accent, $valid_accents, true ) ) {
			$accent = 'red';
		}

		$values['items'][] = array(
			'icon'        => $icon,
			'title'       => isset( $item['title'] ) ? sanitize_text_field( aradz_page_section_text( $item['title'] ) ) : '',
			'description' => isset( $item['description'] ) ? sanitize_textarea_field( aradz_page_section_text( $item['description'] ) ) : '',
			'accent'      => $accent,
		);
	}

	return $values;
}

function aradz_render_feature_grid( $attributes = array() ) {
	$values = aradz_sanitize_feature_grid_attributes( $attributes );
	ob_start();
	?>
	<section<?php echo '' !== $values['sectionId'] ? ' id="' . esc_attr( $values['sectionId'] ) . '"' : ''; ?> class="aradz-feature-grid is-background-<?php echo esc_attr( $values['background'] ); ?>">
		<div class="aradz-feature-grid__inner">
			<header class="aradz-feature-grid__heading">
				<?php if ( '' !== $values['eyebrow'] ) : ?><span class="aradz-feature-grid__eyebrow"><?php echo esc_html( $values['eyebrow'] ); ?></span><?php endif; ?>
				<?php if ( '' !== $values['title'] ) : ?><h2 class="aradz-feature-grid__title"><?php echo esc_html( $values['title'] ); ?></h2><?php endif; ?>
				<?php if ( '' !== $values['description'] ) : ?><p class="aradz-feature-grid__description"><?php echo nl2br( esc_html( $values['description'] ) ); ?></p><?php endif; ?>
			</header>
			<?php if ( $values['items'] ) : ?>
				<div class="aradz-feature-grid__items has-<?php echo esc_attr( $values['columns'] ); ?>-columns">
					<?php foreach ( $values['items'] as $item ) : ?>
						<article class="aradz-feature-card is-accent-<?php echo esc_attr( $item['accent'] ); ?>">
							<div class="aradz-feature-card__icon"><i class="fa-solid <?php echo esc_attr( $item['icon'] ); ?>" aria-hidden="true"></i></div>
							<?php if ( '' !== $item['title'] ) : ?><h3 class="aradz-feature-card__title"><?php echo esc_html( $item['title'] ); ?></h3><?php endif; ?>
							<?php if ( '' !== $item['description'] ) : ?><p class="aradz-feature-card__description"><?php echo nl2br( esc_html( $item['description'] ) ); ?></p><?php endif; ?>
						</article>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

function aradz_register_page_section_blocks() {
	$blocks = array(
		'page-hero'     => 'aradz_render_page_hero',
		'story-section' => 'aradz_render_story_section',
		'vision-mission' => 'aradz_render_vision_mission',
		'feature-grid'  => 'aradz_render_feature_grid',
	);

	foreach ( $blocks as $block_name => $render_callback ) {
		register_block_type(
			get_theme_file_path( '/blocks/' . $block_name ),
			array( 'render_callback' => $render_callback )
		);
	}
}
add_action( 'init', 'aradz_register_page_section_blocks' );

function aradz_register_page_patterns() {
	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}

	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category(
			'aradz-pages',
			array( 'label' => __( 'Aradz Pages', 'aradz-themes' ) )
		);
	}

	$hero_attributes = array_merge(
		array(
			'sectionId'           => 'about-hero',
			'eyebrow'             => '',
			'title'               => '“From the Heart of Indonesia to the World”',
			'description'         => 'Delivering premium spices directly from farmers to global markets.',
			'layout'              => 'image-first',
			'imagePosition'       => 'right',
			'background'          => 'white',
			'primaryButtonText'   => '',
			'primaryButtonUrl'    => '',
			'secondaryButtonText' => '',
			'secondaryButtonUrl'  => '',
		),
		aradz_page_section_pattern_image_attributes( '2025/10/ABOUT-US-Banner-SpiceMapIndonesia.jpeg', 'Map of Indonesian spices and agricultural products' )
	);

	$story_attributes = array_merge(
		array(
			'sectionId'     => 'company-profile',
			'eyebrow'       => '',
			'title'         => 'Company Profile',
			'body'          => "PT Garuda Agri Indonesia is an Indonesian export company specializing in high-quality agricultural products, with a primary focus on spices. We work closely with local farmers and cooperatives to bring authentic Indonesian flavors to the global stage.\n\nIndonesia has been known for centuries as the Spice Islands, and we proudly continue this tradition by ensuring our products meet international quality standards, with sustainable sourcing and competitive pricing.",
			'imagePosition' => 'right',
			'background'    => 'white',
			'buttonText'    => '',
			'buttonUrl'     => '',
		),
		aradz_page_section_pattern_image_attributes( '2025/10/new-Sovereign-Plaza-Jakarta.jpg', 'Sovereign Plaza, Jakarta head office' )
	);

	$vision_mission_attributes = array_merge(
		array(
			'sectionId'     => 'vision-mission',
			'imagePosition' => 'left',
			'background'    => 'white',
			'visionTitle'   => 'Our Vision',
			'visionText'    => 'To become a leading Indonesian exporter of agricultural products, starting with spices, while promoting sustainability, farmer empowerment, and global trade partnerships.',
			'missionTitle'  => 'Our Mission',
			'missions'      => array(
				array( 'icon' => 'fa-seedling', 'text' => 'Support local farmers and cooperatives by providing fair market access.' ),
				array( 'icon' => 'fa-box', 'text' => 'Deliver consistent, high-quality agricultural products worldwide.' ),
				array( 'icon' => 'fa-globe', 'text' => 'Build long-term partnerships with global buyers based on trust and reliability.' ),
				array( 'icon' => 'fa-recycle', 'text' => 'Promote sustainable and ethical agricultural practices.' ),
			),
		),
		aradz_page_section_pattern_image_attributes( '2025/09/about.jpg', 'Indonesian spices sourced for export' )
	);

	$feature_grid_attributes = array(
		'sectionId'   => 'why-choose-us',
		'eyebrow'     => '',
		'title'       => 'Why Choose Us?',
		'description' => '',
		'columns'     => 4,
		'background'  => 'white',
		'items'       => array(
			array( 'icon' => 'fa-check', 'title' => 'Direct From Source', 'description' => 'We work hand-in-hand with Indonesian farmers and cooperatives, ensuring freshness, authenticity, and traceability.', 'accent' => 'green' ),
			array( 'icon' => 'fa-check', 'title' => 'Quality Assurance', 'description' => 'Every batch is carefully sorted, processed, and packed under strict quality control to meet international standards.', 'accent' => 'green' ),
			array( 'icon' => 'fa-check', 'title' => 'Global Reach', 'description' => 'With offices in Indonesia and Singapore, we are well positioned to serve buyers worldwide with efficiency and transparency.', 'accent' => 'green' ),
			array( 'icon' => 'fa-check', 'title' => 'Commitment to Sustainability', 'description' => 'We support eco-friendly farming and fair trade practices, ensuring benefits for both our farmers and our buyers.', 'accent' => 'green' ),
		),
	);

	$product_attributes = array(
		'sectionId'       => 'about-products',
		'eyebrow'         => '',
		'title'           => 'Our Products',
		'description'     => '',
		'displayCount'    => 8,
		'columns'         => 4,
		'showSearch'      => false,
		'showFilters'     => false,
		'showBadges'      => false,
		'showDescription' => true,
		'showProductLink' => true,
	);

	$json_flags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE;
	$content = implode(
		"\n\n",
		array(
			'<!-- wp:aradz/page-hero ' . wp_json_encode( $hero_attributes, $json_flags ) . ' /-->',
			'<!-- wp:aradz/story-section ' . wp_json_encode( $story_attributes, $json_flags ) . ' /-->',
			'<!-- wp:aradz/vision-mission ' . wp_json_encode( $vision_mission_attributes, $json_flags ) . ' /-->',
			'<!-- wp:aradz/feature-grid ' . wp_json_encode( $feature_grid_attributes, $json_flags ) . ' /-->',
			'<!-- wp:aradz/product-portfolio ' . wp_json_encode( $product_attributes, $json_flags ) . ' /-->',
			'<!-- wp:paragraph {"align":"center","className":"aradz-about-cta"} -->' . "\n" .
			'<p class="has-text-align-center aradz-about-cta"><strong>At PT Garuda Agri Indonesia, we take pride in delivering authentic Indonesian spices, sustainably sourced and carefully processed for the global market. Contact us today to discuss your specific requirements.</strong></p>' . "\n" .
			'<!-- /wp:paragraph -->'
		)
	);

	register_block_pattern(
		'aradz/about-page-starter',
		array(
			'title'       => __( 'Aradz About Page', 'aradz-themes' ),
			'description' => __( 'An About page with an Indonesian spice map hero, company profile, editable vision and mission, selling points, and WooCommerce products.', 'aradz-themes' ),
			'categories'  => array( 'aradz-pages' ),
			'content'     => $content,
		)
	);

	$product_category_content = <<<'BLOCKS'
<!-- wp:aradz/page-hero {"sectionId":"spices-hero","eyebrow":"Indonesian Origin Products","title":"Premium Indonesian Spices","description":"Discover export-ready spices sourced from Indonesian producer networks. Add a category image and adjust the copy to match your product range.","layout":"split","imageAlt":"Premium Indonesian spices","imagePosition":"right","background":"cream","primaryButtonText":"Explore the products","primaryButtonUrl":"#spices-products","secondaryButtonText":"","secondaryButtonUrl":""} /-->

<!-- wp:aradz/product-portfolio {"sectionId":"spices-products","eyebrow":"Agricultural Export Catalog","title":"Our Product Portfolio","description":"Browse our export-ready products from Indonesian agricultural producers.","categoryIds":[],"displayCount":13,"columns":4,"showSearch":true,"showFilters":true,"showBadges":true,"showDescription":true,"showProductLink":true,"productLinkText":"View Product"} /-->
BLOCKS;

	register_block_pattern(
		'aradz/product-category-page-starter',
		array(
			'title'       => __( 'Aradz Product Category Page Starter', 'aradz-themes' ),
			'description' => __( 'A full-width category landing page with a hero and a WooCommerce product block. Choose the category and product count in the Product Portfolio block settings.', 'aradz-themes' ),
			'categories'  => array( 'aradz-pages' ),
			'content'     => $product_category_content,
		)
	);
}
add_action( 'init', 'aradz_register_page_patterns', 20 );
