<?php
/**
 * Autoloader
 *
 * @package WordPressPluginBoilerplate
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Autoloader
 *
 * @param   string $class_to_load The class to be loaded.
 *
 * @return  boolean
 */
function wpb_plugin_autoloader( $class_to_load ) {
	$type = 'class';

	$config = array(
		'root'          => 'inc',
		'namespace_map' => array(
			'MartinCV\Admin'  => '/admin',
			'MartinCV\API'    => '/api',
			'MartinCV\AJAX'   => '/ajax',
			'MartinCV\Traits' => '/traits',
			'MartinCV\Core'   => '/core',
			'MartinCV'        => '',
		),
	);

	$file_parts       = explode( '\\', $class_to_load );
	$count_file_parts = count( $file_parts );
	$class_name       = $file_parts[ $count_file_parts - 1 ];
	unset( $file_parts[ $count_file_parts - 1 ] );

	$namespace     = implode( '\\', $file_parts );
	$namespace_map = $config['namespace_map'];

	if ( ! isset( $namespace_map[ $namespace ] ) ) {
		return false;
	}

	$root_dir = '/' !== $config['root'] ? $config['root'] : '';
	$dir      = $root_dir . $namespace_map[ $namespace ];

	if ( false !== strpos( $dir, '/trait' ) ) {
		$type = 'trait';
	}

	$file = '/' . $type . '-' . str_replace( '_', '-', strtolower( $class_name ) ) . '.php';

	$filename = WPB_PLUGIN_DIR . $dir . $file;

	if ( file_exists( $filename ) ) {
		require_once $filename;

		return class_exists( $class_to_load, false ) || trait_exists( $class_to_load, false );
	}

	return false;
}

spl_autoload_register( 'wpb_plugin_autoloader' );
