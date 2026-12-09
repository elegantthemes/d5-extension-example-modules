<?php
/**
 * Legacy fullwidth variant sharing the regular D4 module's fields and renderer.
 *
 * @package D5ExtensionExampleModules
 */

/**
 * Keeps existing fullwidth shortcodes available during the D4 to D5 transition.
 */
class D4_Fullwidth_Module extends D4_Module {
	/** @var string Legacy shortcode tag. */
	public $slug = 'd4_module_fullwidth';

	/** @var bool Restricts D4 insertion to fullwidth sections. */
	public $fullwidth = true;

	/**
	 * Reuses the regular module configuration with a distinct D4 label.
	 *
	 * @return void
	 */
	function init() {
		parent::init();

		$this->name = esc_html__( 'Divi 4 Fullwidth Module', 'd5-extension-example-modules' );
	}
}

new D4_Fullwidth_Module();
