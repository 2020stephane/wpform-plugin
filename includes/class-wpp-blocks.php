<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WPP_Blocks {

	public function init() {
		add_action( 'init', array( $this, 'register_block' ) );
	}

	public function register_block() {
		// Script JS du bloc pour l'éditeur Gutenberg
		wp_register_script(
			'wpp-form-block',
			WPP_PLUGIN_URL . 'assets/js/block.js',
			array( 'wp-blocks', 'wp-element', 'wp-server-side-render' ),
			WPP_VERSION,
			true
		);

		// Enregistrement du bloc dynamique
		register_block_type( 'wpp/formulaire', array(
			'editor_script'   => 'wpp-form-block',
			'render_callback' => array( $this, 'render_form_block' ),
		) );
	}

	public function render_form_block( $attributes = array(), $content = '' ) {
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