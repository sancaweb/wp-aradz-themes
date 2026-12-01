<?php
$header_settings = aradz_get_header_settings();

if ( empty( $header_settings['announcement_enabled'] ) ) {
	return;
}

$announcement_primary   = trim( $header_settings['announcement_primary'] );
$announcement_secondary = trim( $header_settings['announcement_secondary'] );
$contact_email          = trim( $header_settings['contact_email'] );
$whatsapp_number        = trim( $header_settings['whatsapp_number'] );
$whatsapp_display       = trim( $header_settings['whatsapp_label'] );
if ( '' === $whatsapp_display ) {
	$whatsapp_display = $whatsapp_number;
}

if ( '' === $announcement_primary && '' === $announcement_secondary && '' === $contact_email && '' === $whatsapp_number ) {
	return;
}
?>
<div class="bg-brand-mahogany text-amber-100/90 text-xs py-2 px-4 border-b border-amber-900/40">
    <div class="max-w-[1500px] mx-auto flex flex-col md:flex-row justify-between items-center gap-2">
        <div class="flex items-center gap-4">
            <?php if ( '' !== $announcement_primary ) : ?>
                <span><i class="fa-solid fa-earth-americas text-brand-lightgreen mr-1.5" aria-hidden="true"></i><?php echo esc_html( $announcement_primary ); ?></span>
            <?php endif; ?>
            <?php if ( '' !== $announcement_primary && '' !== $announcement_secondary ) : ?>
                <span class="hidden lg:inline text-amber-900" aria-hidden="true">&bull;</span>
            <?php endif; ?>
            <?php if ( '' !== $announcement_secondary ) : ?>
                <span class="hidden lg:inline"><i class="fa-solid fa-certificate text-amber-400 mr-1.5" aria-hidden="true"></i><?php echo esc_html( $announcement_secondary ); ?></span>
            <?php endif; ?>
        </div>
        <div class="flex items-center gap-6">
            <?php if ( '' !== $contact_email ) : ?>
                <a href="<?php echo esc_url( 'mailto:' . $contact_email ); ?>" class="hover:text-white transition"><i class="fa-solid fa-envelope mr-1 text-brand-red" aria-hidden="true"></i><?php echo esc_html( $contact_email ); ?></a>
            <?php endif; ?>
            <?php if ( '' !== $whatsapp_number && '' !== $whatsapp_display ) : ?>
                <a href="<?php echo esc_url( 'https://wa.me/' . rawurlencode( $whatsapp_number ) ); ?>" target="_blank" rel="noopener noreferrer" class="hover:text-white transition"><i class="fa-brands fa-whatsapp mr-1 text-emerald-400" aria-hidden="true"></i><?php echo esc_html( $whatsapp_display ); ?></a>
            <?php endif; ?>
        </div>
    </div>
</div>
