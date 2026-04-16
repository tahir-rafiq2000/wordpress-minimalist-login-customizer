<?php
/**
 * Plugin Name: Minimalist Login Customizer
 * Plugin URI: https://github.com/example/wordpress-minimalist-login-customizer
 * Description: A professional, minimalist tool to customize your WordPress login page with ease. Change colors, logos, and styles without heavy page builders.
 * Version: 1.0.0
 * Author: Antigravity AI
 * Author URI: https://github.com/google-deepmind
 * License: GPL2
 * Text Domain: minimalist-login-customizer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Main Plugin Class
 */
class Minimalist_Login_Customizer {

	/**
	 * Constructor
	 */
	public function __construct() {
		// Admin hooks
		add_action( 'admin_menu', array( $this, 'add_settings_page' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );

		// Login hooks
		add_action( 'login_enqueue_scripts', array( $this, 'enqueue_login_assets' ) );
		add_filter( 'login_headerurl', array( $this, 'custom_login_logo_url' ) );
		add_filter( 'login_headertext', array( $this, 'custom_login_logo_title' ) );
		add_action( 'login_head', array( $this, 'inject_custom_login_styles' ) );
	}

	/**
	 * Add settings page to the dashboard
	 */
	public function add_settings_page() {
		add_options_page(
			__( 'Login Customizer', 'minimalist-login-customizer' ),
			__( 'Login Customizer', 'minimalist-login-customizer' ),
			'manage_options',
			'minimalist-login-customizer',
			array( $this, 'render_settings_page' )
		);
	}

	/**
	 * Register plugin settings
	 */
	public function register_settings() {
		register_setting( 'mlc_settings_group', 'mlc_options' );

		add_settings_section(
			'mlc_main_section',
			__( 'General Settings', 'minimalist-login-customizer' ),
			null,
			'minimalist-login-customizer'
		);

		add_settings_field(
			'mlc_logo',
			__( 'Custom Logo', 'minimalist-login-customizer' ),
			array( $this, 'logo_callback' ),
			'minimalist-login-customizer',
			'mlc_main_section'
		);

		add_settings_field(
			'mlc_bg_color',
			__( 'Background Color', 'minimalist-login-customizer' ),
			array( $this, 'color_picker_callback' ),
			'minimalist-login-customizer',
			'mlc_main_section',
			array( 'id' => 'bg_color', 'label' => __( 'Choose background color', 'minimalist-login-customizer' ) )
		);

		add_settings_field(
			'mlc_btn_color',
			__( 'Button Primary Color', 'minimalist-login-customizer' ),
			array( $this, 'color_picker_callback' ),
			'minimalist-login-customizer',
			'mlc_main_section',
			array( 'id' => 'btn_color', 'label' => __( 'Choose button color', 'minimalist-login-customizer' ) )
		);

		add_settings_field(
			'mlc_btn_text_color',
			__( 'Button Text Color', 'minimalist-login-customizer' ),
			array( $this, 'color_picker_callback' ),
			'minimalist-login-customizer',
			'mlc_main_section',
			array( 'id' => 'btn_text_color', 'label' => __( 'Choose button text color', 'minimalist-login-customizer' ) )
		);

		add_settings_field(
			'mlc_logo_width',
			__( 'Logo Width (px)', 'minimalist-login-customizer' ),
			array( $this, 'number_callback' ),
			'minimalist-login-customizer',
			'mlc_main_section',
			array( 'id' => 'logo_width', 'label' => __( 'Default: 80px', 'minimalist-login-customizer' ) )
		);

		add_settings_field(
			'mlc_logo_height',
			__( 'Logo Height (px)', 'minimalist-login-customizer' ),
			array( $this, 'number_callback' ),
			'minimalist-login-customizer',
			'mlc_main_section',
			array( 'id' => 'logo_height', 'label' => __( 'Default: 80px', 'minimalist-login-customizer' ) )
		);
	}

	/**
	 * Logo field callback
	 */
	public function logo_callback() {
		$options = get_option( 'mlc_options' );
		$logo_id = isset( $options['logo_id'] ) ? $options['logo_id'] : '';
		$logo_url = isset( $options['logo_url'] ) ? $options['logo_url'] : '';
		?>
		<div class="mlc-logo-uploader">
			<input type="hidden" name="mlc_options[logo_id]" id="mlc_logo_id" value="<?php echo esc_attr( $logo_id ); ?>">
			<input type="hidden" name="mlc_options[logo_url]" id="mlc_logo_url" value="<?php echo esc_url( $logo_url ); ?>">
			<div id="mlc-logo-preview" style="margin-bottom: 10px;">
				<?php if ( $logo_url ) : ?>
					<img src="<?php echo esc_url( $logo_url ); ?>" style="max-width: 200px; height: auto;">
				<?php endif; ?>
			</div>
			<button type="button" class="button mlc-upload-button"><?php esc_html_e( 'Upload Logo', 'minimalist-login-customizer' ); ?></button>
			<button type="button" class="button mlc-remove-button" <?php echo ! $logo_url ? 'style="display:none;"' : ''; ?>><?php esc_html_e( 'Remove', 'minimalist-login-customizer' ); ?></button>
		</div>
		<?php
	}

	/**
	 * Color picker callback
	 */
	public function color_picker_callback( $args ) {
		$options = get_option( 'mlc_options' );
		$value = isset( $options[ $args['id'] ] ) ? $options[ $args['id'] ] : '';
		?>
		<input type="text" name="mlc_options[<?php echo esc_attr( $args['id'] ); ?>]" value="<?php echo esc_attr( $value ); ?>" class="mlc-color-picker" data-default-color="#f0f0f1">
		<p class="description"><?php echo esc_html( $args['label'] ); ?></p>
		<?php
	}

	/**
	 * Number field callback
	 */
	public function number_callback( $args ) {
		$options = get_option( 'mlc_options' );
		$value = isset( $options[ $args['id'] ] ) ? $options[ $args['id'] ] : '';
		?>
		<input type="number" name="mlc_options[<?php echo esc_attr( $args['id'] ); ?>]" value="<?php echo esc_attr( $value ); ?>" class="small-text mlc-number-input">
		<span class="description"><?php echo esc_html( $args['label'] ); ?></span>
		<?php
	}

	/**
	 * Render settings page
	 */
	public function render_settings_page() {
		?>
		<div class="wrap mlc-settings-wrap">
			<div class="mlc-header">
				<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
				<p class="description"><?php esc_html_e( 'Customize your login page in real-time.', 'minimalist-login-customizer' ); ?></p>
			</div>

			<div class="mlc-settings-grid">
				<div class="mlc-settings-form">
					<form action="options.php" method="post">
						<?php
						settings_fields( 'mlc_settings_group' );
						do_settings_sections( 'minimalist-login-customizer' );
						submit_button();
						?>
					</form>
				</div>
				
				<div class="mlc-preview-container">
					<h2><?php esc_html_e( 'Live Preview', 'minimalist-login-customizer' ); ?></h2>
					<div id="mlc-login-preview-box">
						<div class="preview-header">
							<div class="preview-logo"></div>
						</div>
						<div class="preview-form">
							<div class="preview-input"></div>
							<div class="preview-input"></div>
							<div class="preview-button">Login</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Enqueue admin assets
	 */
	public function enqueue_admin_assets( $hook ) {
		if ( 'settings_page_minimalist-login-customizer' !== $hook ) {
			return;
		}

		wp_enqueue_media();
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_script( 'wp-color-picker' );

		wp_enqueue_style( 'mlc-admin-css', plugin_dir_url( __FILE__ ) . 'assets/css/admin-styles.css', array(), '1.0.0' );
		wp_enqueue_script( 'mlc-admin-js', plugin_dir_url( __FILE__ ) . 'assets/js/admin-scripts.js', array( 'jquery', 'wp-color-picker' ), '1.0.0', true );
	}

	/**
	 * Enqueue login assets
	 */
	public function enqueue_login_assets() {
		wp_enqueue_style( 'mlc-login-css', plugin_dir_url( __FILE__ ) . 'assets/css/login-styles.css', array(), '1.0.0' );
	}

	/**
	 * Custom logo URL
	 */
	public function custom_login_logo_url() {
		return home_url();
	}

	/**
	 * Custom logo title
	 */
	public function custom_login_logo_title() {
		return get_bloginfo( 'name' );
	}

	/**
	 * Inject dynamic CSS into login head
	 */
	public function inject_custom_login_styles() {
		$options = get_option( 'mlc_options' );
		$logo_url = isset( $options['logo_url'] ) ? $options['logo_url'] : '';
		$bg_color = isset( $options['bg_color'] ) ? $options['bg_color'] : '#f0f0f1';
		$btn_color = isset( $options['btn_color'] ) ? $options['btn_color'] : '#2271b1';
		$btn_text_color = isset( $options['btn_text_color'] ) ? $options['btn_text_color'] : '#ffffff';
		$logo_width = isset( $options['logo_width'] ) && !empty($options['logo_width']) ? $options['logo_width'] : '80';
		$logo_height = isset( $options['logo_height'] ) && !empty($options['logo_height']) ? $options['logo_height'] : '80';

		?>
		<style type="text/css">
			body.login {
				background-color: <?php echo esc_attr( $bg_color ); ?> !important;
			}
			<?php if ( $logo_url ) : ?>
			.login h1 a {
				background-image: url(<?php echo esc_url( $logo_url ); ?>) !important;
				background-size: contain !important;
				width: <?php echo esc_attr( $logo_width ); ?>px !important;
				height: <?php echo esc_attr( $logo_height ); ?>px !important;
				margin-bottom: 20px !important;
			}
			<?php endif; ?>
			.login #wp-submit {
				background-color: <?php echo esc_attr( $btn_color ); ?> !important;
				border-color: <?php echo esc_attr( $btn_color ); ?> !important;
				color: <?php echo esc_attr( $btn_text_color ); ?> !important;
				box-shadow: none !important;
				text-shadow: none !important;
				transition: all 0.3s ease;
			}
			.login #wp-submit:hover {
				filter: brightness(1.1);
			}
		</style>
		<?php
	}
}

// Initialize the plugin
new Minimalist_Login_Customizer();
