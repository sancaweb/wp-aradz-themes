<?php
if ( function_exists( 'aradz_render_home_hero' ) ) {
	echo aradz_render_home_hero(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- The renderer escapes all dynamic fields.
}
