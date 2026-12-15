<?php
/**
 * Plugin Name:       YEJ Core — Site Younes El Jaouhari
 * Description:       Cœur fonctionnel du site : offres, ressources & lead magnets, parcours, réalisations, CRM intégré, formulaires, emails automatiques, statistiques, SEO, cookies, sécurité, duplication de contenus et blocs éditables.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Requires Plugins:  polylang
 * Author:            PERSONA
 * Author URI:        https://scorepersona.com/about
 * License:           GPL-2.0-or-later
 * Text Domain:       yej-core
 */

defined( 'ABSPATH' ) || exit;

define( 'YEJ_VERSION', '1.0.0' );
define( 'YEJ_DB_VERSION', '1.0.0' );
define( 'YEJ_FILE', __FILE__ );
define( 'YEJ_DIR', plugin_dir_path( __FILE__ ) );
define( 'YEJ_URL', plugin_dir_url( __FILE__ ) );

$yej_includes = array(
	'helpers',
	'defaults',
	'install',
	'i18n',
	'cpt',
	'crm',
	'mailer',
	'forms',
	'blocks',
	'seo',
	'security',
	'cookies',
	'stats',
	'duplicate',
	'admin-settings',
	'admin-crm',
	'admin-emails',
	'admin-stats',
	'builder',
	'setup',
);
foreach ( $yej_includes as $yej_file ) {
	require_once YEJ_DIR . 'includes/' . $yej_file . '.php';
}

register_activation_hook( __FILE__, array( 'YEJ_Install', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'YEJ_Install', 'deactivate' ) );
add_action( 'plugins_loaded', array( 'YEJ_Install', 'maybe_upgrade' ) );
