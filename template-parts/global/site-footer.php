<!-- Footer -->
    <?php
    $footer_home_url = trailingslashit( home_url( '/' ) );
    $rfq_target_url  = function_exists( 'aradz_get_rfq_target_url' ) ? aradz_get_rfq_target_url() : home_url( '/#rfq' );
    ?>
    <footer class="bg-slate-950 text-slate-400 py-12 border-t border-slate-800 text-sm">
        <div class="max-w-[1500px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div>
                    <div class="font-bold text-white text-lg">PT GARUDA AGRI INDONESIA</div>
                    <p class="text-xs text-slate-500 mt-1">© Copyright 2026 • All Rights Reserved</p>
                </div>
                <div class="flex gap-6 text-xs font-medium">
                    <a href="<?php echo esc_url( $footer_home_url . '#home' ); ?>" class="hover:text-white transition">Home</a>
                    <a href="<?php echo esc_url( $footer_home_url . '#products' ); ?>" class="hover:text-white transition">Products</a>
                    <a href="<?php echo esc_url( $footer_home_url . '#contact' ); ?>" class="hover:text-white transition">Offices</a>
                    <?php if ( '' !== $rfq_target_url ) : ?>
                        <a href="<?php echo esc_url( $rfq_target_url ); ?>" class="hover:text-white transition">RFQ Form</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php if ( function_exists( 'aradz_get_social_links_settings' ) && ! empty( aradz_get_social_links_settings()['show_in_footer'] ) ) : ?>
                <?php echo aradz_render_social_links( array( 'alignment' => 'right', 'size' => 'small', 'className' => 'aradz-social-links--footer' ) ); ?>
            <?php endif; ?>
        </div>
    </footer>
