<?php
// Style the login page

namespace TFWebSolutions\WhiteLabelWPLogin\Styles;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

add_action( 'login_head', __NAMESPACE__ . '\\login_styles' );

/**
 * Get a saved color, falling back to the default if it isn't a valid hex color.
 *
 * Values saved before 1.4.0 were not sanitized, so they are checked on output too.
 *
 * @param string $suffix  Setting ID suffix.
 * @param string $default Default hex color.
 * @return string
 */
function get_color( $suffix, $default ) {
	$color = sanitize_hex_color( get_theme_mod( 'tfws-whitelabel-wplogin-' . $suffix, $default ) );
	return $color ? $color : $default;
}

function login_styles() {

	// Get new image
	$image = get_theme_mod( 'tfws-whitelabel-wplogin-loginimage' );

	// Set new image or use WP default
	if ( $image ) {
		$image_url    = $image;
		$image_width  = 'auto';
		$image_height = '100px';
	} else {
		$image_url    = admin_url( 'images/wordpress-logo.svg' );
		$image_width  = '84px';
		$image_height = '84px';
	}

	// Get the page background color
	$background_color = get_color( 'backgroundcolor', '#F5F5F5' );

	// Get login button colors
	$login_button_color              = get_color( 'buttoncolor', '#084AF3' );
	$login_button_color_hover        = get_color( 'buttoncolor-hover', '#4175FC' );
	$login_button_text               = get_color( 'buttontextcolor', '#F5F5F5' );
	$login_button_text_hover         = get_color( 'buttontextcolor-hover', '#F5F5F5' );
	$login_button_border_color       = get_color( 'buttonbordercolor', '#084AF3' );
	$login_button_border_color_hover = get_color( 'buttonbordercolor-hover', '#4175FC' );

	// Get under form links colors
	$link_color       = get_color( 'linkcolor', '#50575e' );
	$link_color_hover = get_color( 'linkcolor-hover', '#135e96' );

	?>
	<style type="text/css">
		body {
			background: <?php echo esc_html( $background_color ); ?>;
		}

		.login form {
			border-radius: 8px;
		}

		#login h1 a {
			width: <?php echo esc_html( $image_width ); ?>;
			height: <?php echo esc_html( $image_height ); ?>;
			background-size: contain;
			<?php // esc_url_raw(), not esc_url(): HTML entities like &#038; are not decoded inside <style>. It still strips " and <. ?>
			background-image: url("<?php echo esc_url_raw( $image_url ); ?>");
		}

		.wp-core-ui .button-primary, .wp-core-ui .button.button-large {
			width: 100%;
			height: auto;
			padding: 0.25rem;
			margin-top: 1rem;
			font-size: 1rem;
			color: <?php echo esc_html( $login_button_text ); ?>;
			background-color: <?php echo esc_html( $login_button_color ); ?>;
			border-color: <?php echo esc_html( $login_button_border_color ); ?>;
		}

		.wp-core-ui .button-primary:hover {
			color: <?php echo esc_html( $login_button_text_hover ); ?>;
			background: <?php echo esc_html( $login_button_color_hover ); ?>;
			border-color: <?php echo esc_html( $login_button_border_color_hover ); ?>;
		}

		.login #backtoblog a, .login #nav a {
			color: <?php echo esc_html( $link_color ); ?>;
		}

		.login #backtoblog a:hover, .login #nav a:hover {
			color: <?php echo esc_html( $link_color_hover ); ?>;
		}
	</style>
	<?php
}
