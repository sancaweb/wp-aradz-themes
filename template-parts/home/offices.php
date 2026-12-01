<?php
if ( function_exists( 'aradz_render_corporate_offices' ) ) {
	echo aradz_render_corporate_offices(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- The renderer escapes office content.
}
