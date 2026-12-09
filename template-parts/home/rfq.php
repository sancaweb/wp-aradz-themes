<?php
$settings      = aradz_get_shared_form_settings();
$captcha_ready = aradz_shared_form_captcha_is_ready();
$block_id      = wp_unique_id( 'aradz-rfq-' );
$page_id       = get_queried_object_id();
$redirect_to   = $page_id ? get_permalink( $page_id ) : home_url( '/' );

if ( ! $redirect_to ) {
	$redirect_to = home_url( '/' );
}

aradz_enqueue_shared_recaptcha_script();
?>
<section id="rfq" class="py-20 bg-brand-mahogany text-white">
	<div class="max-w-4xl mx-auto px-4 sm:px-6">
		<div class="text-center mb-10">
			<span class="text-amber-400 text-xs font-bold uppercase tracking-widest">B2B Trade Inquiries</span>
			<h2 class="text-3xl sm:text-4xl font-extrabold mt-1">Request Product Specs &amp; Quotation</h2>
			<p class="text-amber-100/70 text-sm mt-2">Fill in your requirements below and our international trade desk will reply within 24 hours.</p>
		</div>

		<?php echo aradz_rfq_form_notice_markup(); // Output is generated from a fixed, escaped status map. ?>

		<form id="<?php echo esc_attr( $block_id ); ?>" class="aradz-rfq-form bg-white/5 backdrop-blur-md p-8 rounded-3xl border border-white/10 space-y-6" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
			<input type="hidden" name="action" value="aradz_rfq_submit">
			<input type="hidden" name="redirect_to" value="<?php echo esc_url( $redirect_to ); ?>">
			<?php wp_nonce_field( 'aradz_rfq_submit', 'aradz_rfq_nonce' ); ?>
			<div class="absolute -left-[10000px] top-auto h-px w-px overflow-hidden" aria-hidden="true">
				<label for="<?php echo esc_attr( $block_id ); ?>-website">Leave this field blank</label>
				<input id="<?php echo esc_attr( $block_id ); ?>-website" type="text" name="company_website" value="" tabindex="-1" autocomplete="off">
			</div>

			<div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
				<div>
					<label class="block text-xs font-bold uppercase tracking-wider text-amber-200/80 mb-2" for="<?php echo esc_attr( $block_id ); ?>-name">Your Name *</label>
					<input id="<?php echo esc_attr( $block_id ); ?>-name" type="text" name="full_name" autocomplete="name" maxlength="150" required placeholder="John Doe" class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-sm text-white placeholder-white/40 focus:outline-none focus:border-brand-red">
				</div>
				<div>
					<label class="block text-xs font-bold uppercase tracking-wider text-amber-200/80 mb-2" for="<?php echo esc_attr( $block_id ); ?>-company">Company Name *</label>
					<input id="<?php echo esc_attr( $block_id ); ?>-company" type="text" name="company_name" autocomplete="organization" maxlength="180" required placeholder="Global Foods Ltd." class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-sm text-white placeholder-white/40 focus:outline-none focus:border-brand-red">
				</div>
			</div>

			<div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
				<div>
					<label class="block text-xs font-bold uppercase tracking-wider text-amber-200/80 mb-2" for="<?php echo esc_attr( $block_id ); ?>-email">Work Email *</label>
					<input id="<?php echo esc_attr( $block_id ); ?>-email" type="email" name="email" autocomplete="email" maxlength="254" required placeholder="john@company.com" class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-sm text-white placeholder-white/40 focus:outline-none focus:border-brand-red">
				</div>
				<div>
					<label class="block text-xs font-bold uppercase tracking-wider text-amber-200/80 mb-2" for="<?php echo esc_attr( $block_id ); ?>-phone">Phone / WhatsApp *</label>
					<input id="<?php echo esc_attr( $block_id ); ?>-phone" type="tel" name="phone" autocomplete="tel" maxlength="40" required placeholder="+1 (555) 000-0000" class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-sm text-white placeholder-white/40 focus:outline-none focus:border-brand-red">
				</div>
			</div>

			<div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
				<div>
					<label class="block text-xs font-bold uppercase tracking-wider text-amber-200/80 mb-2" for="<?php echo esc_attr( $block_id ); ?>-product">Product Interest *</label>
					<select id="<?php echo esc_attr( $block_id ); ?>-product" name="product_interest" required class="w-full bg-slate-800 border border-white/20 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-brand-red">
						<option value="">Select Category</option>
						<option value="spices">Premium Spices</option>
						<option value="coffee">Green Coffee Beans</option>
						<option value="coconut">Coconut Derivatives &amp; Oil</option>
					</select>
				</div>
				<div>
					<label class="block text-xs font-bold uppercase tracking-wider text-amber-200/80 mb-2" for="<?php echo esc_attr( $block_id ); ?>-volume">Estimated Volume / Incoterm</label>
					<input id="<?php echo esc_attr( $block_id ); ?>-volume" type="text" name="estimated_volume" maxlength="200" placeholder="e.g., 1x20' FCL FOB Tanjung Priok" class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-sm text-white placeholder-white/40 focus:outline-none focus:border-brand-red">
				</div>
			</div>

			<div>
				<label class="block text-xs font-bold uppercase tracking-wider text-amber-200/80 mb-2" for="<?php echo esc_attr( $block_id ); ?>-details">Specification &amp; Order Details</label>
				<textarea id="<?php echo esc_attr( $block_id ); ?>-details" name="specification_details" rows="4" maxlength="10000" placeholder="Detail your target moisture, grade, destination port, or sample request..." class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-sm text-white placeholder-white/40 focus:outline-none focus:border-brand-red"></textarea>
			</div>

			<?php if ( $captcha_ready ) : ?>
				<div class="flex justify-center sm:justify-start" data-aradz-shared-recaptcha><div class="g-recaptcha" data-sitekey="<?php echo esc_attr( $settings['recaptcha_site'] ); ?>"></div></div>
			<?php else : ?>
				<p class="text-sm text-amber-100" role="status"><?php esc_html_e( 'Shared reCAPTCHA keys must be configured in Aradz Settings → Contact & RFQ Forms before this form can accept submissions.', 'aradz-themes' ); ?></p>
			<?php endif; ?>

			<button type="submit" <?php disabled( ! $captcha_ready ); ?> class="w-full bg-brand-red hover:bg-brand-darkred text-white font-bold py-4 rounded-xl shadow-lg transition text-base uppercase tracking-wider disabled:cursor-not-allowed disabled:opacity-60">
				Submit Inquiry To Trade Desk
			</button>
			<p class="text-center text-xs text-amber-100/70">Your information is used only to respond to this inquiry.</p>
		</form>
	</div>
</section>
