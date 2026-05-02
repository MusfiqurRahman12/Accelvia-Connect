<?php
/**
 * Plugin Name: Accelvia Connect - Floating CTA
 * Plugin URI:  https://www.accelviateams.com/accelvia-connect-floating-cta
 * Description: Add floating CTAs with Lottie animations, business hour rules, smart scroll triggers, dynamic transparency, and automatic GA4 tracking.
 * Version:     1.0.3
 * Author:      mdmusfiqurrahman
 * Author URI:  https://www.accelviateams.com/musfiqurrahman
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: accelvia-connect-floating-cta
 * Domain Path: /languages
 */

/*
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program; if not, write to the Free Software
 * Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA  02110-1301  USA
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
	die;
}

// Define plugin constants
define('ACCELVIA_CONNECT_VERSION', '1.0.3');
define('ACCELVIA_CONNECT_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('ACCELVIA_CONNECT_PLUGIN_URL', plugin_dir_url(__FILE__));
define('ACCELVIA_CONNECT_PLUGIN_BASENAME', plugin_basename(__FILE__));

/**
 * Plugin activation — create support tables.
 */
require plugin_dir_path(__FILE__) . 'includes/class-accelvia-connect-activator.php';
register_activation_hook(__FILE__, array('Accelvia_Connect_Activator', 'activate'));
register_deactivation_hook(__FILE__, array('Accelvia_Connect_Activator', 'deactivate'));

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path(__FILE__) . 'includes/class-accelvia-connect.php';

/**
 * Begins execution of the plugin.
 */
function accelvia_connect_run()
{
	$plugin = new Accelvia_Connect();
	$plugin->run();
}
accelvia_connect_run();
