<?php
/**
 * Plugin Name: My Plugin
 * Description: Developer style plugin
 * Version: 1.0.3
 * Author: Kadir Ergen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MY_PLUGIN_SLUG', 'my-plugin' );
define( 'MY_PLUGIN_REPO_URL', 'https://github.com/iokadirergen/my-plugin/' );

/**
 * Safely load Plugin Update Checker without breaking activation.
 */
function my_plugin_load_update_checker() {
	$base = __DIR__ . '/includes/';

	// Possible folder names (you might have one of these).
	$candidates = array(
		$base . 'plugin-update-checker-master/',
		$base . 'plugin-update-checker/',
	);

	$loaded = false;

	foreach ( $candidates as $dir ) {
		if ( is_dir( $dir ) ) {
			// Prefer main file if exists.
			if ( file_exists( $dir . 'plugin-update-checker.php' ) ) {
				require_once $dir . 'plugin-update-checker.php';
				$loaded = true;
				break;
			}

			// Fallback: some zips include this loader.
			if ( file_exists( $dir . 'load-v5p6.php' ) ) {
				require_once $dir . 'load-v5p6.php';
				$loaded = true;
				break;
			}
		}
	}

	// If not loaded or class missing, show admin notice (NO fatal).
	if ( ! $loaded || ! class_exists( 'Puc_v4_Factory' ) ) {
		add_action( 'admin_notices', function () use ( $loaded ) {
			$msg = $loaded
				? 'Plugin Update Checker yüklendi ama Puc_v4_Factory sınıfı bulunamadı. (Yanlış dosya/versiyon olabilir.)'
				: 'Plugin Update Checker klasörü bulunamadı. (includes/ içine doğru klasör gelmemiş.)';

			echo '<div class="notice notice-warning"><p><strong>My Plugin:</strong> ' . esc_html( $msg ) . '</p></div>';
		} );

		return;
	}

	// Build update checker
	try {
		$updateChecker = Puc_v4_Factory::buildUpdateChecker(
			MY_PLUGIN_REPO_URL,
			__FILE__,
			MY_PLUGIN_SLUG
		);

		// Use main branch
		if ( is_object( $updateChecker ) && method_exists( $updateChecker, 'setBranch' ) ) {
			$updateChecker->setBranch( 'main' );
		}
	} catch ( Throwable $e ) {
		// Never break activation
		add_action( 'admin_notices', function () use ( $e ) {
			echo '<div class="notice notice-error"><p><strong>My Plugin:</strong> Update checker hata: ' . esc_html( $e->getMessage() ) . '</p></div>';
		} );
	}
}
add_action( 'plugins_loaded', 'my_plugin_load_update_checker' );