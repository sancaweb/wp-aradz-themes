<?php
$header_settings = aradz_get_header_settings();
$brand_name      = trim( $header_settings['brand_name'] );
$brand_tagline   = trim( $header_settings['brand_tagline'] );
$logo_id         = absint( $header_settings['brand_logo_id'] );
$cta_url         = trim( $header_settings['cta_url'] );
if ( '#rfq' === $cta_url && function_exists( 'aradz_get_rfq_target_url' ) ) {
	$cta_url = aradz_get_rfq_target_url();
}
?>
<!-- Main Navigation Header -->
<header class="sticky top-0 z-40 bg-brand-cream/95 backdrop-blur-md border-b border-brand-sand shadow-sm">
    <div class="max-w-[1500px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Logo & Brand Title -->
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-4 group" aria-label="<?php echo esc_attr( $brand_name ? $brand_name : get_bloginfo( 'name' ) ); ?>">
                <?php if ( $logo_id && wp_attachment_is_image( $logo_id ) ) : ?>
                    <div class="w-12 h-12 flex-shrink-0">
                        <?php echo wp_get_attachment_image( $logo_id, 'full', false, array( 'class' => 'w-full h-full object-contain', 'alt' => $brand_name ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress escapes attachment markup. ?>
                    </div>
                <?php else : ?>
                    <div class="w-12 h-12 flex-shrink-0">
                        <svg viewBox="0 0 500 500" class="w-full h-full drop-shadow-sm" aria-hidden="true">
                            <path d="M135 70 C165 140 215 190 295 195 C255 170 235 135 230 110 C270 125 305 130 325 155 C310 140 300 120 295 95 C335 120 370 145 375 190 C360 175 345 165 330 160 C370 185 395 225 385 275 C365 240 335 220 295 210 C345 245 355 300 325 345 C295 390 235 410 175 380 C235 375 275 345 285 300 C255 330 205 335 160 300 C210 295 245 275 255 235 C215 255 170 245 140 215 C180 210 210 195 225 165 C175 180 135 155 110 115 Z" fill="#8B3A2B" />
                            <circle cx="340" cy="165" r="7" fill="#FFFFFF" />
                            <path d="M190 350 C240 350 330 380 370 310 C380 350 360 390 310 420 C250 450 170 430 140 370 C170 390 220 400 270 385 C220 385 180 365 190 350 Z" fill="#2D6A4F" />
                            <path d="M330 260 C370 240 400 270 380 310 C360 290 340 280 330 260 Z" fill="#52B788" />
                            <path d="M300 290 C340 280 370 310 350 340 C330 320 315 310 300 290 Z" fill="#52B788" />
                        </svg>
                    </div>
                <?php endif; ?>
                <span class="flex flex-col">
                    <?php if ( '' !== $brand_name ) : ?>
                        <span class="font-extrabold text-xl sm:text-2xl tracking-tight text-slate-900 group-hover:text-brand-red transition"><?php echo esc_html( $brand_name ); ?></span>
                    <?php endif; ?>
                    <?php if ( '' !== $brand_tagline ) : ?>
                        <span class="text-[10px] tracking-widest uppercase font-bold text-brand-red"><?php echo esc_html( $brand_tagline ); ?></span>
                    <?php endif; ?>
                </span>
            </a>

            <!-- WordPress menu selected in Appearance > Header Settings -->
            <nav class="hidden lg:flex" aria-label="<?php esc_attr_e( 'Primary navigation', 'aradz-themes' ); ?>">
                <?php
                $menu_args = array(
                    'container'   => false,
                    'fallback_cb' => false,
                    'depth'       => 3,
                    'menu_class'  => 'flex items-center gap-8 font-semibold text-slate-700 text-sm',
                    'walker'      => new Aradz_Primary_Menu_Walker(),
                );

                if ( ! empty( $header_settings['primary_menu_id'] ) && wp_get_nav_menu_object( (int) $header_settings['primary_menu_id'] ) ) {
                    $menu_args['menu'] = (int) $header_settings['primary_menu_id'];
                } else {
                    $menu_args['theme_location'] = 'primary';
                }

                wp_nav_menu( $menu_args );
                ?>
            </nav>

            <?php if ( ! empty( $header_settings['cta_enabled'] ) && '' !== trim( $header_settings['cta_label'] ) && '' !== $cta_url ) : ?>
                <div class="hidden sm:flex items-center gap-4">
                    <a href="<?php echo esc_url( $cta_url ); ?>" class="bg-brand-red hover:bg-brand-darkred text-white text-sm font-bold px-5 py-2.5 rounded-lg shadow-md hover:shadow-lg transition flex items-center gap-2">
                        <i class="fa-solid <?php echo esc_attr( $header_settings['cta_icon'] ); ?>" aria-hidden="true"></i><?php echo esc_html( $header_settings['cta_label'] ); ?>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</header>
