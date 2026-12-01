<?php
if ( function_exists( 'aradz_render_product_portfolio' ) ) {
	echo aradz_render_product_portfolio(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- The renderer escapes product content.
}
