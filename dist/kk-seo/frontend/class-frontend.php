<?php
/**
 * Frontend controller.
 *
 * @package KK_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers frontend SEO output hooks.
 */
class KSEO_Frontend {

	/**
	 * Meta output service.
	 *
	 * @var KSEO_Meta_Output
	 */
	private $meta_output;

	/**
	 * Schema output service.
	 *
	 * @var KSEO_Schema_Output
	 */
	private $schema_output;

	/**
	 * Initializes services.
	 */
	public function __construct() {
		$this->meta_output   = new KSEO_Meta_Output();
		$this->schema_output = new KSEO_Schema_Output();
	}

	/**
	 * Registers frontend hooks.
	 *
	 * @return void
	 */
	public function run() {
		if ( is_admin() ) {
			return;
		}

		$this->meta_output->run();
		$this->schema_output->run();
	}
}
