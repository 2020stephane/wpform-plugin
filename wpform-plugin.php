<?php
/**
* Plugin Name:       wpform-plugin
* Description:       A  WordPress contact form plugin. Use Drag & Drop to create your WordPress forms.
* Requires at least: 5.5
* Requires PHP:      7.2
* Version:           1.0.0
* Author:            Stephane Brisse
* Author URI:        https://2020stephane.github/
* License:           GPL v2 or later
* License URI:       https://www.gnu.org/licenses/gpl-2.0.html
* Text Domain:       wpform-plugin
*
* WPform-plugin is free software: you can redistribute it and/or modify
* it under the terms of the GNU General Public License as published by
* the Free Software Foundation, either version 2 of the License, or
* any later version.
*
* WPform-plugin is distributed in the hope that it will be useful,
* but WITHOUT ANY WARRANTY; without even the implied warranty of
* MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
* GNU General Public License for more details.
*
* You should have received a copy of the GNU General Public License
* along with WPform-plugin. If not, see <https://www.gnu.org/licenses/>.

*/

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
// define utile    
define( 'WPP_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'WPP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'WPP_VERSION', '1.0.0' );

error_log("TEST : Le système de log fonctionne !");

require_once WPP_PLUGIN_PATH . 'includes/class-wpp-plugin.php';
require_once WPP_PLUGIN_PATH . 'includes/class-wpp-admin.php';
require_once WPP_PLUGIN_PATH . 'includes/class-wpp-frontend.php';
require_once WPP_PLUGIN_PATH . 'includes/class-wpp-blocks.php';

// Lancer le plugin
function wpp_run_plugin() {
	$plugin = new WPP_Plugin();
	$plugin->run();
}
wpp_run_plugin();

