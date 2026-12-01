<?php
/**
 * Homepage blocks that keep the sample design while allowing page-level editing.
 */

function aradz_home_hero_default_attributes() {
	return array(
		'badgeText'       => 'Direct Origin Agricultural Exporter',
		'badgeIcon'       => 'fa-award',
		'headlineLead'    => 'Indonesian Premium',
		'headlineSpices'  => 'Spices',
		'headlineGreen'   => 'Green',
		'headlineCoffee'  => 'Coffee',
		'headlineCoconut' => 'Coconut',
		'headlineEnding'  => 'Derivatives',
		'introBrand'      => 'PT Garuda Agri Indonesia',
		'introText'       => 'supplies high-grade agricultural commodities directly from Indonesian farmer networks to global industrial buyers, food processors, and commodity traders worldwide.',
		'statistics'      => array(
			array( 'value' => '100%', 'label' => 'Direct Sourcing' ),
			array( 'value' => 'Grade A', 'label' => 'Export Quality' ),
			array( 'value' => 'FCL / LCL', 'label' => 'Global Shipping' ),
		),
		'primaryButtonText' => 'Explore Product Catalog',
		'primaryButtonUrl'  => '#products',
		'whatsappButtonText'=> 'Instant WhatsApp Sales',
		'whatsappNumber'    => '6281400423432',
		'showSocialLinks'   => true,
		'cardBadge'         => 'Export Ready',
		'cardTitle'         => '',
		'cardSubtitle'      => 'Jakarta Head Office & Singapore Trading Hub',
		'details'           => array(
			array( 'icon' => 'fa-box-archive', 'title' => 'Bulk & OEM Packaging:', 'text' => 'Jute bags with GrainPro, Flexitanks, Steel Drums, IBC Totes' ),
			array( 'icon' => 'fa-ship', 'title' => 'Port of Loading:', 'text' => 'Tanjung Priok, Jakarta (FOB, CFR, CIF terms)' ),
			array( 'icon' => 'fa-file-contract', 'title' => 'Export Documentation:', 'text' => 'COA, Phytosanitary Certificate, Bill of Lading, Fumigation' ),
		),
		'cardFooterText' => 'Sample Requests Available',
		'cardFooterLinkText' => 'Get Specs',
		'cardFooterUrl' => '#rfq',
	);
}

function aradz_home_hero_icon_options() {
	return array(
		'fa-award'         => __( 'Award', 'aradz-themes' ),
		'fa-box-archive'   => __( 'Packaging', 'aradz-themes' ),
		'fa-ship'          => __( 'Ship', 'aradz-themes' ),
		'fa-file-contract' => __( 'Document', 'aradz-themes' ),
		'fa-warehouse'     => __( 'Warehouse', 'aradz-themes' ),
		'fa-certificate'   => __( 'Certificate', 'aradz-themes' ),
		'fa-leaf'          => __( 'Leaf', 'aradz-themes' ),
	);
}

function aradz_register_homepage_blocks() {
	$script_path = get_theme_file_path( '/blocks/hero/index.js' );
	wp_register_script(
		'aradz-home-hero-editor',
		get_theme_file_uri( '/blocks/hero/index.js' ),
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ),
		file_exists( $script_path ) ? filemtime( $script_path ) : false,
		true
	);
	wp_localize_script( 'aradz-home-hero-editor', 'aradzSocialLinksEditorData', aradz_social_links_editor_data() );
	register_block_type(
		get_theme_file_path( '/blocks/hero' ),
		array( 'render_callback' => 'aradz_render_home_hero' )
	);
}
add_action( 'init', 'aradz_register_homepage_blocks' );

function aradz_render_home_hero( $attributes = array() ) {
	$attributes = is_array( $attributes ) ? $attributes : array();
	$values     = wp_parse_args( $attributes, aradz_home_hero_default_attributes() );
	$icons      = aradz_home_hero_icon_options();
	$header     = function_exists( 'aradz_get_header_settings' ) ? aradz_get_header_settings() : array();
	$brand_name = ! empty( $header['brand_name'] ) ? $header['brand_name'] : 'PT GARUDA AGRI INDONESIA';
	$logo_id    = ! empty( $header['brand_logo_id'] ) ? absint( $header['brand_logo_id'] ) : 0;
	$sanitize_text = static function ( $value ) {
		return is_scalar( $value ) ? sanitize_text_field( (string) $value ) : '';
	};
	$sanitize_url = static function ( $value ) {
		return is_scalar( $value ) ? esc_url( (string) $value ) : '';
	};
	$sanitize_textarea = static function ( $value ) {
		return is_scalar( $value ) ? sanitize_textarea_field( (string) $value ) : '';
	};
	$badge_text = $sanitize_text( $values['badgeText'] );
	$badge_icon = isset( $icons[ $values['badgeIcon'] ] ) ? $values['badgeIcon'] : 'fa-award';
	$stat_defaults = aradz_home_hero_default_attributes()['statistics'];
	$statistics    = is_array( $values['statistics'] ) ? array_slice( $values['statistics'], 0, 3 ) : $stat_defaults;
	$statistics    = array_pad( $statistics, 3, array( 'value' => '', 'label' => '' ) );
	$detail_defaults = aradz_home_hero_default_attributes()['details'];
	$details        = is_array( $values['details'] ) ? array_slice( $values['details'], 0, 3 ) : $detail_defaults;
	$details        = array_pad( $details, 3, array( 'icon' => 'fa-leaf', 'title' => '', 'text' => '' ) );
	$phone_number   = preg_replace( '/\D+/', '', $sanitize_text( $values['whatsappNumber'] ) );
	$primary_url    = $sanitize_url( $values['primaryButtonUrl'] );
	$footer_url     = $sanitize_url( $values['cardFooterUrl'] );
	$show_social_links = ! empty( $values['showSocialLinks'] );
	$card_title     = $sanitize_text( $values['cardTitle'] );
	$card_title     = '' !== $card_title ? $card_title : $brand_name;

	ob_start();
	?>
<section id="home" class="relative bg-gradient-to-b from-brand-sand/50 via-brand-cream to-brand-cream py-16 lg:py-24 border-b border-brand-sand/60">
	<div class="max-w-[1500px] mx-auto px-4 sm:px-6 lg:px-8">
		<div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
			<div class="lg:col-span-7 space-y-6 text-center lg:text-left">
				<div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-brand-red/10 border border-brand-red/20 text-brand-red text-xs font-bold uppercase tracking-wider">
					<i class="fa-solid <?php echo esc_attr( $badge_icon ); ?>" aria-hidden="true"></i> <?php echo esc_html( $badge_text ); ?>
				</div>
				<h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 leading-tight">
					<?php echo esc_html( $sanitize_text( $values['headlineLead'] ) ); ?> <span class="text-brand-red"><?php echo esc_html( $sanitize_text( $values['headlineSpices'] ) ); ?></span>, <?php echo esc_html( $sanitize_text( $values['headlineGreen'] ) ); ?> <span class="text-amber-800"><?php echo esc_html( $sanitize_text( $values['headlineCoffee'] ) ); ?></span> &amp; <span class="text-emerald-800"><?php echo esc_html( $sanitize_text( $values['headlineCoconut'] ) ); ?></span> <?php echo esc_html( $sanitize_text( $values['headlineEnding'] ) ); ?>
				</h1>
				<p class="text-lg text-slate-600 font-normal max-w-2xl mx-auto lg:mx-0 leading-relaxed">
					<strong><?php echo esc_html( $sanitize_text( $values['introBrand'] ) ); ?></strong> <?php echo esc_html( $sanitize_textarea( $values['introText'] ) ); ?>
				</p>
				<div class="grid grid-cols-3 gap-4 pt-4 border-t border-brand-sand max-w-lg mx-auto lg:mx-0">
					<?php foreach ( $statistics as $stat ) : ?>
						<?php $stat = is_array( $stat ) ? $stat : array(); ?>
						<div>
							<div class="text-2xl lg:text-3xl font-black text-brand-red"><?php echo esc_html( $sanitize_text( $stat['value'] ?? '' ) ); ?></div>
							<div class="text-xs text-slate-500 font-medium"><?php echo esc_html( $sanitize_text( $stat['label'] ?? '' ) ); ?></div>
						</div>
					<?php endforeach; ?>
				</div>
				<div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 pt-2">
					<a href="<?php echo esc_url( $primary_url ); ?>" class="w-full sm:w-auto bg-brand-red hover:bg-brand-darkred text-white text-base font-bold px-8 py-3.5 rounded-xl shadow-lg transition text-center">
						<?php echo esc_html( $sanitize_text( $values['primaryButtonText'] ) ); ?>
					</a>
					<a href="<?php echo esc_url( 'https://wa.me/' . $phone_number ); ?>" target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto bg-emerald-600 hover:bg-emerald-700 text-white text-base font-bold px-6 py-3.5 rounded-xl shadow-lg transition flex items-center justify-center gap-2">
						<i class="fa-brands fa-whatsapp text-lg" aria-hidden="true"></i> <?php echo esc_html( $sanitize_text( $values['whatsappButtonText'] ) ); ?>
					</a>
				</div>
				<?php if ( $show_social_links && function_exists( 'aradz_render_social_links' ) ) : ?>
					<?php echo aradz_render_social_links( array( 'alignment' => 'center', 'size' => 'medium', 'className' => 'aradz-social-links--hero' ) ); ?>
				<?php endif; ?>
			</div>
			<div class="lg:col-span-5">
				<div class="bg-white p-6 sm:p-8 rounded-3xl shadow-xl border border-brand-sand/80 relative">
					<div class="absolute -top-4 -right-4 bg-amber-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow">
						<?php echo esc_html( $sanitize_text( $values['cardBadge'] ) ); ?>
					</div>
					<div class="text-center pb-6 border-b border-slate-100">
						<div class="w-20 h-20 mx-auto mb-3">
							<?php if ( $logo_id && wp_attachment_is_image( $logo_id ) ) : ?>
								<?php echo wp_get_attachment_image( $logo_id, 'full', false, array( 'class' => 'w-full h-full object-contain', 'alt' => $card_title ) ); ?>
							<?php else : ?>
								<svg viewBox="0 0 500 500" class="w-full h-full" role="img" aria-label="<?php echo esc_attr( $card_title ); ?>">
									<path d="M135 70 C165 140 215 190 295 195 C255 170 235 135 230 110 C270 125 305 130 325 155 C310 140 300 120 295 95 C335 120 370 145 375 190 C360 175 345 165 330 160 C370 185 395 225 385 275 C365 240 335 220 295 210 C345 245 355 300 325 345 C295 390 235 410 175 380 C235 375 275 345 285 300 C255 330 205 335 160 300 C210 295 245 275 255 235 C215 255 170 245 140 215 C180 210 210 195 225 165 C175 180 135 155 110 115 Z" fill="#8B3A2B" />
									<circle cx="340" cy="165" r="7" fill="#FFFFFF" />
									<path d="M190 350 C240 350 330 380 370 310 C380 350 360 390 310 420 C250 450 170 430 140 370 C170 390 220 400 270 385 C220 385 180 365 190 350 Z" fill="#2D6A4F" />
									<path d="M330 260 C370 240 400 270 380 310 C360 290 340 280 330 260 Z" fill="#52B788" />
									<path d="M300 290 C340 280 370 310 350 340 C330 320 315 310 300 290 Z" fill="#52B788" />
								</svg>
							<?php endif; ?>
						</div>
						<h3 class="font-bold text-xl text-slate-900"><?php echo esc_html( $card_title ); ?></h3>
						<p class="text-xs text-slate-500 mt-1"><?php echo esc_html( $sanitize_text( $values['cardSubtitle'] ) ); ?></p>
					</div>
					<div class="space-y-4 pt-6 text-sm">
						<?php foreach ( $details as $detail ) : ?>
							<?php
							$detail = is_array( $detail ) ? $detail : array();
							$icon   = isset( $icons[ $detail['icon'] ?? '' ] ) ? $detail['icon'] : 'fa-leaf';
							?>
							<div class="flex items-start gap-3">
								<i class="fa-solid <?php echo esc_attr( $icon ); ?> text-brand-red mt-1" aria-hidden="true"></i>
								<div>
									<span class="font-bold text-slate-800"><?php echo esc_html( $sanitize_text( $detail['title'] ?? '' ) ); ?></span>
									<p class="text-slate-500 text-xs"><?php echo esc_html( $sanitize_text( $detail['text'] ?? '' ) ); ?></p>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
					<div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-slate-600">
						<span><i class="fa-solid fa-check text-emerald-600 mr-1" aria-hidden="true"></i> <?php echo esc_html( $sanitize_text( $values['cardFooterText'] ) ); ?></span>
						<a href="<?php echo esc_url( $footer_url ); ?>" class="text-brand-red font-bold hover:underline"><?php echo esc_html( $sanitize_text( $values['cardFooterLinkText'] ) ); ?> &rarr;</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
	<?php
	return ob_get_clean();
}

function aradz_render_homepage_editor_blocks( $blocks ) {
	if ( ! is_array( $blocks ) ) {
		return '';
	}

	$output = '';
	foreach ( $blocks as $block ) {
		if ( ! is_array( $block ) ) {
			continue;
		}

		$block_name = isset( $block['blockName'] ) ? (string) $block['blockName'] : '';
		if ( 0 === strpos( $block_name, 'aradz/' ) ) {
			$output .= render_block( $block );
			continue;
		}

		if ( ! empty( $block['innerBlocks'] ) ) {
			$output .= aradz_render_homepage_editor_blocks( $block['innerBlocks'] );
		}
	}

	return $output;
}

function aradz_set_home_page_block_template( $settings, $editor_context ) {
	if ( ! isset( $editor_context->post ) || 'page' !== $editor_context->post->post_type ) {
		return $settings;
	}

	$front_page_id = (int) get_option( 'page_on_front' );
	if ( $front_page_id !== (int) $editor_context->post->ID || '' !== trim( $editor_context->post->post_content ) ) {
		return $settings;
	}

	$settings['template'] = array( array( 'aradz/hero' ) );
	return $settings;
}
add_filter( 'block_editor_settings_all', 'aradz_set_home_page_block_template', 10, 2 );
