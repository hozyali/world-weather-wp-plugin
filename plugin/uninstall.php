<?php
/**
 * Uninstall: remove plugin settings.
 *
 * @package WorldWeatherWeb_Climate_Widget
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'www_climate_widget_settings' );
