<?php
/**
 * Removes the saved business details when the plugin is deleted.
 *
 * @package SlateyCore
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'slatey_core_details' );
