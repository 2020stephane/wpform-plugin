<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WPP_Admin {

	public function init() {
		add_action( 'admin_menu', array( $this, 'add_admin_pages' ) );
		add_action( 'admin_init', array( $this, 'settings_init' ) );
		
	}

	public function add_admin_pages() {
		add_menu_page(
			__( 'Paramètres du formulaire', 'wpform-plugin' ),
			__( 'WPForm Plugin', 'wpform-plugin' ),
			'manage_options',
			'wpp-settings',
			array( $this, 'render_settings_page' ),
			'dashicons-admin-settings',
			60
		);
	}

	public function render_settings_page() {
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

			<form action="options.php" method="post">
				<?php
				settings_fields( 'wpp_settings_fields' );
				do_settings_sections( 'wpp-settings' );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}

	public function settings_init() {
		register_setting(
			'wpp_settings_fields',
			'wpp_settings',
			array( $this, 'sanitize_settings' )
		);

		add_settings_section(
			'wpp_main_section',
			__( 'Réglages principaux', 'wpform-plugin' ),
			array( $this, 'main_section_callback' ),
			'wpp-settings'
		);

		add_settings_field(
			'wpp_form_title',
			__( 'Titre du formulaire', 'wpform-plugin' ),
			array( $this, 'render_form_title_field' ),
			'wpp-settings',
			'wpp_main_section'
		);

		add_settings_field(
			'wpp_enable_form',
			__( 'Activer le formulaire', 'wpform-plugin' ),
			array( $this, 'render_enable_form_field' ),
			'wpp-settings',
			'wpp_main_section'
		);
	}

	public function main_section_callback() {
		echo '<p>' . esc_html__( 'Configure les options principales du plugin.', 'wpform-plugin' ) . '</p>';
	}

	public function render_form_title_field() {
		$options = get_option( 'wpp_settings' );
		$value   = isset( $options['wpp_form_title'] ) ? $options['wpp_form_title'] : '';
		?>
		<input 
			type="text" 
			name="wpp_settings[wpp_form_title]" 
			value="<?php echo esc_attr( $value ); ?>" 
			class="regular-text"
		/>
		<?php
	}

	public function render_enable_form_field() {
		$options = get_option( 'wpp_settings' );
		$checked = isset( $options['wpp_enable_form'] ) ? $options['wpp_enable_form'] : 0;
		?>
		<label>
			<input 
				type="checkbox" 
				name="wpp_settings[wpp_enable_form]" 
				value="1"
				<?php checked( 1, $checked, true ); ?>
			/>
			<?php esc_html_e( 'Activer le formulaire sur le site', 'wpform-plugin' ); ?>
		</label>
		<?php
	}

	public function sanitize_settings( $input ) {
		$sanitized = array();

		$sanitized['wpp_form_title'] = isset( $input['wpp_form_title'] )
			? sanitize_text_field( $input['wpp_form_title'] )
			: '';

		$sanitized['wpp_enable_form'] = isset( $input['wpp_enable_form'] ) ? 1 : 0;

		return $sanitized;
	}
	

}