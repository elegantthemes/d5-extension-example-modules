<?php
/**
 * D4Module conversion outline and shortcode registration unit tests.
 *
 * @package D5ExtensionExampleModules\Tests
 */

use ET\Builder\Tests\Config\TestCases\DiviWPUnitTest;
use ET\Builder\Packages\Conversion\Conversion;
use MEE\Modules\D4Module\D4Module;

require_once dirname( __DIR__ ) . '/Support/D4ModuleTestSupport.php';

/**
 * Class D4ModuleConversionOutlineTest.
 */
class D4ModuleConversionOutlineTest extends DiviWPUnitTest {

	/**
	 * Prepares D4Module test state before each test method runs.
	 *
	 * @return void
	 */
	public function set_up(): void {
		parent::set_up();

		d5_extension_example_modules_reset_d4_module_test_state();
		d5_extension_example_modules_register_d4_module_if_needed();
	}

	/**
	 * Verifies the built conversion outline JSON is valid and maps key attrs.
	 *
	 * @return void
	 */
	public function test_conversion_outline_json_is_valid_and_maps_key_attrs(): void {
		$conversion_outline = d5_extension_example_modules_load_d4_module_conversion_outline();

		$this->assertArrayHasKey( 'advanced', $conversion_outline );
		$this->assertArrayHasKey( 'css', $conversion_outline );
		$this->assertArrayHasKey( 'module', $conversion_outline );

		$this->assertSame( 'title.innerContent.*', $conversion_outline['module']['title'] );
		$this->assertSame( 'content.innerContent.*', $conversion_outline['module']['content'] );
		$this->assertSame(
			'title.decoration.font.font.*.headingLevel',
			$conversion_outline['module']['header_level']
		);
		$this->assertSame( 'title.decoration.font', $conversion_outline['advanced']['fonts']['header'] );
	}

	/**
	 * Verifies the D4 shortcode registration path is wired for the module.
	 *
	 * @return void
	 */
	public function test_d4_shortcode_registration_path_is_wired(): void {
		$d4_module_metadata = d5_extension_example_modules_load_d4_module_metadata();

		$this->assertSame( 'd4_module', $d4_module_metadata['d4Shortcode'] );

		$divi4_module_file_path = D5_EXTENSION_EXAMPLE_MODULES_PATH . 'divi-4/modules/Divi4Module/Divi4Module.php';

		$this->assertFileExists( $divi4_module_file_path );

		$divi4_module_file_contents = file_get_contents( $divi4_module_file_path );

		$this->assertNotFalse( $divi4_module_file_contents );
		$this->assertStringContainsString( "public \$slug = 'd4_module';", $divi4_module_file_contents );

		$this->assertNotFalse(
			has_action( 'et_builder_ready', 'd5_extension_example_module_initialize_d4_modules' )
		);
	}

	/**
	 * Both legacy tags must use one D5 registration and conversion outline.
	 *
	 * @return void
	 */
	public function test_regular_and_fullwidth_shortcodes_convert_to_one_d5_module(): void {
		$collections = Conversion::getModuleCollections();
		$registry    = WP_Block_Type_Registry::get_instance();
		$block_names = array_keys( $registry->get_all_registered() );
		$converted   = [];

		foreach ( [ 'd4_module', 'd4_module_fullwidth' ] as $slug ) {
			$content = sprintf( '[%1$s title="Shared title" header_level="h3"]Shared content[/%1$s]', $slug );
			$blocks  = parse_blocks( Conversion::convertShortcodeToGbFormat( Conversion::parseShortcode( $content, $collections ) ) );

			$this->assertSame( 'example/d4-module', $blocks[0]['blockName'] );
			$this->assertSame( 'Shared title', $blocks[0]['attrs']['title']['innerContent']['desktop']['value'] );
			$this->assertSame( 'h3', $blocks[0]['attrs']['title']['decoration']['font']['font']['desktop']['value']['headingLevel'] );
			$this->assertSame( 'Shared content', $blocks[0]['attrs']['content']['innerContent']['desktop']['value'] );
			$converted[] = $blocks[0]['attrs'];
		}

		$this->assertSame( $converted[0], $converted[1] );
		$this->assertSame( $block_names, array_keys( $registry->get_all_registered() ) );
		$this->assertFalse( $registry->is_registered( 'example/d4-module-fullwidth' ) );
		$this->assertSame( 'd4_module', $collections['example/d4-module']['d4Shortcode'] );
		$this->assertSame( 'example/d4-module', $collections['example/d4-module-fullwidth']['name'] );
	}

	/**
	 * An alias cannot make an unavailable target convertible.
	 *
	 * @return void
	 */
	public function test_fullwidth_alias_requires_the_regular_conversion_target(): void {
		$collections = [ 'other/module' => [ 'name' => 'other/module', 'd4Shortcode' => 'other_module' ] ];

		$this->assertSame( $collections, D4Module::add_fullwidth_conversion_alias( $collections ) );
	}
}
