<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WPP_Frontend {

	public function init() {
		add_shortcode( 'wpp_form', array( $this, 'render_form_shortcode' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
	}

	public function enqueue_assets() {
		wp_enqueue_style(
			'wpp-style',
			WPP_PLUGIN_URL . 'assets/css/style.css',
			array(),
			WPP_VERSION
		);

		wp_enqueue_script(
			'wpp-script',
			WPP_PLUGIN_URL . 'assets/js/script.js',
			array(),
			WPP_VERSION,
			true
		);
	}

	public function render_form_shortcode() {
		$options = get_option( 'wpp_settings' );

		$is_enabled = isset( $options['wpp_enable_form'] ) ? $options['wpp_enable_form'] : 0;
		$title      = isset( $options['wpp_form_title'] ) ? $options['wpp_form_title'] : __( 'Formulaire', 'wpform-plugin' );

		if ( ! $is_enabled ) {
			return '<p>' . esc_html__( 'Le formulaire est désactivé.', 'wpform-plugin' ) . '</p>';
		}

		ob_start();
		?>
		<div class="wpp-form-wrapper">
			<h2><?php echo esc_html( $title ); ?></h2>

			<form class="wpp-form" method="post">
				<p>
					<label for="wpp_name"><?php esc_html_e( 'Nom', 'wpform-plugin' ); ?></label><br>
					<input type="text" id="wpp_name" name="wpp_name" required>
				</p>

				<p>
					<label for="wpp_email"><?php esc_html_e( 'Email', 'wpform-plugin' ); ?></label><br>
					<input type="email" id="wpp_email" name="wpp_email" required>
				</p>

				<p>
					<button type="submit"><?php esc_html_e( 'Envoyer', 'wpform-plugin' ); ?></button>
				</p>
			</form>
		</div>
		<?php
		return ob_get_clean();
	}
}