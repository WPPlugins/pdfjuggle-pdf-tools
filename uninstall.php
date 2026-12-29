<?php
/**
 * Uninstall PDFJuggle — remove the plugin's saved settings.
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'pdfjuggle_settings' );
delete_option( 'pdfjuggle_account' );
