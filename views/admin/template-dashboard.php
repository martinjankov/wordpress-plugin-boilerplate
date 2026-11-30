<?php
/**
 * Admin Dashboard template
 *
 * @package WordPressPluginBoilerplate
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

?>
<div class="wrap wpb-wrap">
	<h1><?php esc_html_e( 'Boilerplate Plugin Settings', 'wpb' ); ?></h1>

	<form method="post" action="options.php">
		<?php settings_fields( 'wpb-settings-group' ); ?>
		<?php do_settings_sections( 'wpb-settings-group' ); ?>
		<table class="form-table">
			<tr>
				<th scope="row"><?php esc_html_e( 'Activate Boilerplate Plugin', 'wpb' ); ?></th>
				<td>
					<input type="checkbox" name="_wpb_dashboard[activation]" value="1" <?php checked( $dashboard_settings['activation'] ?? '', 1 ); ?>/>
				</td>
			</tr>
		</table>
		<?php submit_button(); ?>
	</form>
</div>
