<?php
/**
 * Routes trait
 *
 * @package WordPressPluginBoilerplate
 */

namespace MartinCV\Traits;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

trait Routes {
	/**
	 * REST API namespace
	 *
	 * @var string
	 */
	protected $namespace;

	/**
	 * Prefix added in front of every endpoint
	 *
	 * @var string
	 */
	protected $endpoint_prefix;

	/**
	 * Init routes
	 *
	 * @return  void
	 */
	private function init_routes() {
		if ( method_exists( $this, 'load_routes' ) ) {
			add_action(
				'rest_api_init',
				function () {
					$routes = $this->load_routes();

					$this->setup_namespace_endpoint_prefix();

					$this->register_endpoints( $routes );
				}
			);
		}
	}

	/**
	 * RegisterEndpoints
	 *
	 * @param array $routes The routs to be registered.
	 *
	 * @return  void
	 */
	private function register_endpoints( $routes ) {
		if ( ! is_array( $routes ) ) {
			return;
		}

		foreach ( $routes as $action => $http_method ) {
			$action_params = explode( '@', $action );
			$endpoint      = $action_params[0];
			$method        = $action_params[1];

			register_rest_route(
				$this->namespace,
				'/' . $this->endpoint_prefix . $endpoint,
				array(
					'methods'             => $http_method,
					'callback'            => array( $this, $method ),
					'permission_callback' => array( $this, 'permission_check' ),
				)
			);
		}
	}

	/**
	 * Default permission check for the registered endpoints
	 *
	 * Override this method in the class using the trait to change the rule.
	 * Return true only for endpoints that are meant to be public.
	 *
	 * @param \WP_REST_Request $request The request received from the API call.
	 *
	 * @return  boolean
	 */
	public function permission_check( \WP_REST_Request $request ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.Found -- Available to overriding classes.
		return current_user_can( 'manage_options' );
	}

	/**
	 * Setup route namespace and if there is endpoint prefix
	 *
	 * @return  void
	 */
	private function setup_namespace_endpoint_prefix() {
		if ( ! isset( $this->namespace ) ) {
			$this->namespace = 'routes/v1';
		}

		if ( ! isset( $this->endpoint_prefix ) ) {
			$this->endpoint_prefix = '';
		} else {
			$this->endpoint_prefix = trailingslashit( $this->endpoint_prefix );
		}
	}
}
