<?php
/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://github.com/sanchenkowork/forma-ai
 * @since             1.0.0
 * @package           Forma_Ai
 *
 * @wordpress-plugin
 * Plugin Name:       Forma AI
 * Description:       Generates validated JSON WordPress site blueprints (pages, CPTs, taxonomies, custom fields, menus) from plain-language ideas via the DeepSeek API.
 * Version:           1.0.0
 * Requires PHP:      8.0
 * Requires at least: 6.9
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       forma-ai
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
use Forma_Ai\Activator;
use Forma_Ai\Deactivator;
use Forma_Ai\Forma_Ai;
use Forma_Ai\Uninstallor;

if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Plugin absolute path
 */
define( 'FORMA_AI_PATH', plugin_dir_path( __FILE__ ) );
define( 'FORMA_AI_URL', plugin_dir_url( __FILE__ ) );

/**
 * Use Composer PSR-4 Autoloading
 */
require plugin_dir_path( __FILE__ ) . 'vendor/autoload.php';

/**
 * Public version constant for companion plugins to detect this plugin and
 * version-gate against it. Mirrors Forma_Ai::PLUGIN_VERSION, the single
 * source of truth.
 */
if ( ! defined( 'FORMA_AI_VERSION' ) ) {
	define( 'FORMA_AI_VERSION', Forma_Ai::PLUGIN_VERSION );
}

/**
 * Fires after this plugin has loaded and registered its hooks, so companion
 * plugins can attach to its extension points. Hooked to `plugins_loaded` to
 * stay independent of plugin load order.
 *
 * @param string $version The current plugin version.
 */
add_action(
	'plugins_loaded',
	static function (): void {
		do_action( 'forma_ai_loaded', Forma_Ai::PLUGIN_VERSION );
	},
	0
);

/**
 * The code that runs during plugin activation.
 */
function forma_ai_activate(): void {
	Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 */
function forma_ai_deactivate(): void {
	Deactivator::deactivate();
}

/**
 * The code that runs during plugin uninstallation.
 */
function forma_ai_uninstall(): void {
	Uninstallor::uninstall();
}

register_activation_hook( __FILE__, 'forma_ai_activate' );
register_deactivation_hook( __FILE__, 'forma_ai_deactivate' );
register_uninstall_hook( __FILE__, 'forma_ai_uninstall' );
add_action( 'activated_plugin', array( Activator::class, 'network_activation' ), 10, 2 );

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function forma_ai_run(): void {
	$plugin = new Forma_Ai();
	$plugin->run();
}
forma_ai_run();
