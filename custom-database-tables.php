<?php
/**
 * Plugin Name:       Custom Database Tables
 * Plugin URI:        https://blog.meloniq.net/custom-database-tables/
 *
 * Description:       Custom Database Tables plugin for WordPress.
 * Tags:              custom tables, database, custom fields
 *
 * Requires at least: 4.9
 * Requires PHP:      7.4
 * Version:           1.0
 *
 * Author:            MELONIQ.NET
 * Author URI:        https://meloniq.net/
 *
 * License:           GPLv2
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.html
 *
 * Text Domain:       custom-database-tables
 *
 * @package Meloniq\CustomDatabaseTables
 */

namespace Meloniq\CustomDatabaseTables;

// If this file is accessed directly, then abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

define( 'CDBT_TD', 'custom-database-tables' );


/**
 * Setup Plugin data.
 *
 * @return void
 */
function setup() {
	// TODO.
}
add_action( 'after_setup_theme', __NAMESPACE__ . '\setup' );

/**
 * Error logging.
 *
 * @param mixed $message The message to log.
 *
 * @return void
 */
function cdbt_error_log( $message ) {
	if ( ! defined( 'WP_DEBUG' ) || ! WP_DEBUG ) {
		return;
	}

	if ( is_array( $message ) || is_object( $message ) ) {
		error_log( print_r( $message, true ) ); // phpcs:ignore
	} else {
		error_log( $message ); // phpcs:ignore
	}
}
