<?php
/**
 * Reusable Corporate Offices Gutenberg block.
 */

function aradz_corporate_offices_default_attributes() {
	return array(
		'sectionId'   => 'contact',
		'eyebrow'     => 'Global Trade Infrastructure',
		'title'       => 'Our Corporate Offices',
		'description' => 'Operating with head offices in Indonesia for direct origin sourcing and a trade hub in Singapore for seamless international transactions.',
		'offices'     => array(
			array(
				'countryCode'  => 'id',
				'flagImageId'  => 0,
				'flagImageUrl' => '',
				'flagImageAlt' => '',
				'name'    => 'PT GARUDA AGRI INDONESIA',
				'subtitle'=> 'Indonesian Head Office & Procurement',
				'address' => 'Jl TB Simatupang No.36, Cilandak Barat, Cilandak, Jakarta Selatan, DKI Jakarta 12430, Indonesia',
				'website' => 'https://www.garudaagriindonesia.id',
				'email'   => 'sales@garudaagriindonesia.id',
				'phone'   => '+62 814-0042-3432',
				'accent'  => 'red',
			),
			array(
				'countryCode'  => 'sg',
				'flagImageId'  => 0,
				'flagImageUrl' => '',
				'flagImageAlt' => '',
				'name'    => 'GMK ENTERPRISE PTE LTD',
				'subtitle'=> 'Singapore International Trade Hub',
				'address' => 'Blk 3025 Ubi Road 3, #02-115, Singapore 408653',
				'website' => 'https://www.gmkepl.com',
				'email'   => 'sales@gmkepl.com',
				'phone'   => '+65 8933-1126',
				'accent'  => 'amber',
			),
		),
	);
}

function aradz_sanitize_corporate_offices_attributes( $attributes ) {
	$defaults   = aradz_corporate_offices_default_attributes();
	$attributes = is_array( $attributes ) ? $attributes : array();
	$values     = wp_parse_args( $attributes, $defaults );

	foreach ( array( 'eyebrow', 'title' ) as $key ) {
		$values[ $key ] = isset( $attributes[ $key ] ) && is_scalar( $attributes[ $key ] )
			? sanitize_text_field( (string) $attributes[ $key ] )
			: $defaults[ $key ];
	}
	$values['description'] = isset( $attributes['description'] ) && is_scalar( $attributes['description'] )
		? sanitize_textarea_field( (string) $attributes['description'] )
		: $defaults['description'];
	$values['sectionId'] = isset( $attributes['sectionId'] ) && is_scalar( $attributes['sectionId'] )
		? sanitize_html_class( (string) $attributes['sectionId'] )
		: $defaults['sectionId'];
	$values['sectionId'] = '' !== $values['sectionId'] ? $values['sectionId'] : 'contact';

	$source_offices = isset( $attributes['offices'] ) && is_array( $attributes['offices'] )
		? array_slice( array_values( $attributes['offices'] ), 0, 12 )
		: $defaults['offices'];
	$values['offices'] = array();
	foreach ( $source_offices as $office ) {
		if ( ! is_array( $office ) ) {
			continue;
		}

		$accent = isset( $office['accent'] ) && is_scalar( $office['accent'] ) ? sanitize_key( (string) $office['accent'] ) : 'red';
		if ( ! in_array( $accent, array( 'red', 'amber', 'green' ), true ) ) {
			$accent = 'red';
		}
		$email = isset( $office['email'] ) && is_scalar( $office['email'] ) ? sanitize_email( (string) $office['email'] ) : '';
		if ( ! is_email( $email ) ) {
			$email = '';
		}
		$country_code = isset( $office['countryCode'] ) && is_scalar( $office['countryCode'] ) ? sanitize_key( (string) $office['countryCode'] ) : '';
		$flag_image_id = isset( $office['flagImageId'] ) ? absint( $office['flagImageId'] ) : 0;
		$flag_image_url = '';
		if ( $flag_image_id && wp_attachment_is_image( $flag_image_id ) ) {
			$flag_image_url = esc_url_raw( (string) wp_get_attachment_url( $flag_image_id ), array( 'http', 'https' ) );
		} else {
			$flag_image_id = 0;
		}
		$flag_image_alt = isset( $office['flagImageAlt'] ) && is_scalar( $office['flagImageAlt'] )
			? sanitize_text_field( (string) $office['flagImageAlt'] )
			: '';
		if ( ! in_array( $country_code, array( 'id', 'sg' ), true ) ) {
			$office_details = strtolower( implode( ' ', array_filter( array(
				isset( $office['address'] ) && is_scalar( $office['address'] ) ? (string) $office['address'] : '',
				isset( $office['subtitle'] ) && is_scalar( $office['subtitle'] ) ? (string) $office['subtitle'] : '',
				isset( $office['phone'] ) && is_scalar( $office['phone'] ) ? (string) $office['phone'] : '',
			) ) ) );
			$country_code = false !== strpos( $office_details, 'indonesia' ) || false !== strpos( $office_details, 'jakarta' ) || false !== strpos( $office_details, '+62' )
				? 'id'
				: ( false !== strpos( $office_details, 'singapore' ) || false !== strpos( $office_details, '+65' ) ? 'sg' : '' );
		}
		$values['offices'][] = array(
			'countryCode'  => $country_code,
			'flagImageId'  => $flag_image_id,
			'flagImageUrl' => $flag_image_url,
			'flagImageAlt' => $flag_image_alt,
			'name'     => isset( $office['name'] ) && is_scalar( $office['name'] ) ? sanitize_text_field( (string) $office['name'] ) : '',
			'subtitle' => isset( $office['subtitle'] ) && is_scalar( $office['subtitle'] ) ? sanitize_text_field( (string) $office['subtitle'] ) : '',
			'address'  => isset( $office['address'] ) && is_scalar( $office['address'] ) ? sanitize_textarea_field( (string) $office['address'] ) : '',
			'website'  => isset( $office['website'] ) && is_scalar( $office['website'] ) ? esc_url_raw( (string) $office['website'], array( 'http', 'https' ) ) : '',
			'email'    => $email,
			'phone'    => isset( $office['phone'] ) && is_scalar( $office['phone'] ) ? sanitize_text_field( (string) $office['phone'] ) : '',
			'accent'   => $accent,
		);
	}

	return $values;
}

function aradz_corporate_office_accent_classes( $accent ) {
	$classes = array(
		'red'   => array( 'bar' => 'bg-brand-red', 'text' => 'text-brand-red' ),
		'amber' => array( 'bar' => 'bg-amber-800', 'text' => 'text-amber-800' ),
		'green' => array( 'bar' => 'bg-emerald-800', 'text' => 'text-emerald-800' ),
	);

	return isset( $classes[ $accent ] ) ? $classes[ $accent ] : $classes['red'];
}

function aradz_corporate_office_flag_markup( $country_code, $image_id = 0, $image_url = '', $image_alt = '' ) {
	$country_names = array(
		'id' => __( 'Indonesia', 'aradz-themes' ),
		'sg' => __( 'Singapore', 'aradz-themes' ),
	);
	if ( ! isset( $country_names[ $country_code ] ) ) {
		return '';
	}
	$accessible_label = '' !== $image_alt
		? $image_alt
		: sprintf( __( 'Flag of %s', 'aradz-themes' ), $country_names[ $country_code ] );

	if ( $image_id && wp_attachment_is_image( $image_id ) ) {
		$image = wp_get_attachment_image(
			$image_id,
			'thumbnail',
			false,
			array(
				'class'    => 'aradz-office-flag aradz-office-flag--' . $country_code . ' aradz-office-flag--image',
				'alt'      => $accessible_label,
				'loading'  => 'lazy',
				'decoding' => 'async',
			)
		);
		if ( $image ) {
			return $image;
		}
	}

	if ( '' !== $image_url ) {
		return sprintf(
			'<img class="aradz-office-flag aradz-office-flag--%1$s aradz-office-flag--image" src="%2$s" alt="%3$s" width="36" height="24" loading="lazy" decoding="async">',
			esc_attr( $country_code ),
			esc_url( $image_url ),
			esc_attr( $accessible_label )
		);
	}

	$attributes = sprintf(
		'class="aradz-office-flag aradz-office-flag--%1$s" role="img" aria-label="%2$s"',
		esc_attr( $country_code ),
		esc_attr( sprintf( __( 'Flag of %s', 'aradz-themes' ), $country_names[ $country_code ] ) )
	);

	if ( 'sg' === $country_code ) {
		return '<span ' . $attributes . '><span class="aradz-office-flag__crescent" aria-hidden="true"></span><span class="aradz-office-flag__stars" aria-hidden="true">★★★★★</span></span>';
	}

	return '<span ' . $attributes . '></span>';
}

function aradz_render_corporate_offices( $attributes = array() ) {
	$values = aradz_sanitize_corporate_offices_attributes( $attributes );

	ob_start();
	?>
<section id="<?php echo esc_attr( $values['sectionId'] ); ?>" class="py-20 bg-gradient-to-b from-brand-sand/40 to-brand-cream border-t border-brand-sand">
	<div class="max-w-[1500px] mx-auto px-4 sm:px-6 lg:px-8">
		<div class="text-center max-w-2xl mx-auto mb-16">
			<span class="text-brand-red text-xs font-bold uppercase tracking-widest"><?php echo esc_html( $values['eyebrow'] ); ?></span>
			<h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-1"><?php echo esc_html( $values['title'] ); ?></h2>
			<p class="text-slate-600 text-sm mt-2"><?php echo esc_html( $values['description'] ); ?></p>
		</div>

		<?php if ( $values['offices'] ) : ?>
			<div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl mx-auto">
				<?php foreach ( $values['offices'] as $office ) : ?>
					<?php
					$accent       = aradz_corporate_office_accent_classes( $office['accent'] );
					$website_text = preg_replace( '#^https?://#i', '', $office['website'] );
					$website_text = untrailingslashit( $website_text );
					$phone_digits = preg_replace( '/\D+/', '', $office['phone'] );
					$flag_markup  = aradz_corporate_office_flag_markup( $office['countryCode'], $office['flagImageId'], $office['flagImageUrl'], $office['flagImageAlt'] );
					?>
					<article class="bg-white p-8 rounded-3xl border border-slate-200/80 shadow-md relative overflow-hidden">
						<div class="w-2.5 h-full <?php echo esc_attr( $accent['bar'] ); ?> absolute left-0 top-0" aria-hidden="true"></div>
						<div class="flex items-center gap-3 mb-4">
							<?php if ( '' !== $flag_markup ) : ?><?php echo $flag_markup; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markup uses a fixed country allowlist and escaped accessible labels. ?><?php endif; ?>
							<div>
								<?php if ( '' !== $office['name'] ) : ?><h3 class="font-extrabold text-xl text-slate-900"><?php echo esc_html( $office['name'] ); ?></h3><?php endif; ?>
								<?php if ( '' !== $office['subtitle'] ) : ?><span class="text-xs <?php echo esc_attr( $accent['text'] ); ?> font-bold"><?php echo esc_html( $office['subtitle'] ); ?></span><?php endif; ?>
							</div>
						</div>
						<?php if ( '' !== $office['address'] ) : ?><p class="text-slate-600 text-sm leading-relaxed mb-6"><?php echo nl2br( esc_html( $office['address'] ) ); ?></p><?php endif; ?>
						<div class="space-y-2 text-sm text-slate-700 font-medium">
							<?php if ( '' !== $office['website'] ) : ?>
								<div class="flex items-center gap-2"><i class="fa-solid fa-globe <?php echo esc_attr( $accent['text'] ); ?> w-5" aria-hidden="true"></i><a href="<?php echo esc_url( $office['website'] ); ?>" target="_blank" rel="noopener noreferrer" class="hover:underline"><?php echo esc_html( $website_text ); ?></a></div>
							<?php endif; ?>
							<?php if ( '' !== $office['email'] ) : ?>
								<div class="flex items-center gap-2"><i class="fa-solid fa-envelope <?php echo esc_attr( $accent['text'] ); ?> w-5" aria-hidden="true"></i><a href="mailto:<?php echo esc_attr( $office['email'] ); ?>" class="hover:underline"><?php echo esc_html( $office['email'] ); ?></a></div>
							<?php endif; ?>
							<?php if ( '' !== $office['phone'] ) : ?>
								<div class="flex items-center gap-2"><i class="fa-brands fa-whatsapp text-emerald-600 w-5" aria-hidden="true"></i><?php if ( '' !== $phone_digits ) : ?><a href="https://wa.me/<?php echo esc_attr( $phone_digits ); ?>" class="hover:underline"><?php echo esc_html( $office['phone'] ); ?></a><?php else : ?><span><?php echo esc_html( $office['phone'] ); ?></span><?php endif; ?></div>
							<?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
	<?php
	return ob_get_clean();
}

function aradz_register_corporate_offices_block() {
	register_block_type(
		get_theme_file_path( '/blocks/corporate-offices' ),
		array( 'render_callback' => 'aradz_render_corporate_offices' )
	);
}
add_action( 'init', 'aradz_register_corporate_offices_block' );
