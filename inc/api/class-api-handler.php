<?php
/**
 * API Handler example class
 *
 * @package WordPressPluginBoilerplate
 */

namespace MartinCV\API;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Api handler
 */
class API_Handler {
	use \MartinCV\Traits\Singleton;
	use \MartinCV\Traits\Routes;

	/**
	 * Initialize class
	 *
	 * @return  void
	 */
	private function initialize() {
		$this->init_routes();
	}

	/**
	 * Load routes
	 *
	 * Format: endpoint@callback => http_method
	 */
	private function load_routes() {
		$this->namespace       = 'wpb/v1';
		$this->endpoint_prefix = 'prefix_or_leave_empty';

		return array(
			'endpoint@execute_endpoint' => 'post',
		);
	}

	/**
	 * Some endpoint data
	 *
	 * Access is restricted by Routes::permission_check(). Override that method
	 * in this class if the endpoint needs a different rule.
	 *
	 * @param   \WP_REST_Request $request The request received from the API call.
	 *
	 * @return  \WP_REST_Response
	 */
	public function execute_endpoint( \WP_REST_Request $request ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.Found -- Example endpoint.
		return rest_ensure_response(
			array(
				'success' => true,
				'data'    => 'Success',
			)
		);
	}
}
