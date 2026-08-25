<?php
/**
 * Tests for the companion-plugin handshake exposed by the bootstrap.
 *
 * Covers the `forma_ai_loaded` action and the `FORMA_AI_VERSION` constant
 * defined in forma-ai.php.
 *
 * @package Forma_Ai
 */

use Forma_Ai\Forma_Ai;

/**
 * Verifies the load handshake companion plugins rely on.
 */
class CompanionHandshakeTest extends WP_UnitTestCase {

	/**
	 * The global version constant must mirror the single source of truth so
	 * companions can version-gate without autoloading the plugin's classes.
	 */
	public function test_version_constant_mirrors_class_constant(): void {
		$this->assertTrue( defined( 'FORMA_AI_VERSION' ), 'FORMA_AI_VERSION should be defined by the bootstrap.' );
		$this->assertSame( Forma_Ai::PLUGIN_VERSION, FORMA_AI_VERSION );
	}

	/**
	 * The handshake must actually fire during a real WordPress load, after
	 * plugins are included (it is hooked to `plugins_loaded`).
	 */
	public function test_loaded_action_fires_on_bootstrap(): void {
		$this->assertGreaterThan( 0, did_action( 'forma_ai_loaded' ) );
	}

	/**
	 * The action must pass the current plugin version to its listeners.
	 *
	 * Re-dispatching `plugins_loaded` runs the bootstrap's priority-0 callback
	 * again so the argument it forwards can be observed.
	 */
	public function test_loaded_action_passes_plugin_version(): void {
		$received = array();
		add_action(
			'forma_ai_loaded',
			static function ( $version ) use ( &$received ): void {
				$received[] = $version;
			}
		);

		do_action( 'plugins_loaded' );

		$this->assertNotEmpty( $received, 'forma_ai_loaded should fire when plugins_loaded runs.' );
		$this->assertSame( Forma_Ai::PLUGIN_VERSION, end( $received ) );
	}
}
