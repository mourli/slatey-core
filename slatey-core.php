<?php
/**
 * Plugin Name:       Slatey Core
 * Description:       One place for a business's name, address, phone, email and hours, for use in pages and in structured data.
 * Version:           0.1.0
 * Requires at least: 7.2
 * Requires PHP:      7.4
 * Author:            Mourli Systems
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       slatey-core
 *
 * @package SlateyCore
 */

defined( 'ABSPATH' ) || exit;

const SLATEY_CORE_OPTION = 'slatey_core_details';

require __DIR__ . '/inc/details.php';
require __DIR__ . '/inc/settings-page.php';
require __DIR__ . '/inc/bindings.php';
require __DIR__ . '/inc/schema.php';
