<?php
// Create Customizer controls

namespace TFWebSolutions\WhiteLabelWPLogin\Customizer;

use WP_Customize_Manager;
use WP_Customize_Color_Control;
use WP_Customize_Image_Control;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

add_action( 'customize_register', __NAMESPACE__ . '\\create_customizer_tab' );

/**
 * Create tab for plugin in Customizer
 *
 * @param WP_Customize_Manager $wp_customize
 */
function create_customizer_tab( $wp_customize ) {
	$section = 'tfws-whitelabel-wplogin';

	$wp_customize->add_section( $section,
		array(
			'priority'    => 80,
			'capability'  => 'manage_options',
			'title'       => __( 'White Label WP Login', 'white-label-wp-login' ),
			'description' => __( 'Customize your WP Login Page to match the site.', 'white-label-wp-login' ),
		)
	);

	/**
	 * Color settings: setting ID suffix => [ default, label, description ]
	 *
	 * Setting IDs are unchanged from earlier versions so saved values carry over.
	 */
	$colors = array(
		'backgroundcolor' => array(
			'#F5F5F5', // Off-White
			__( 'Page Background Color', 'white-label-wp-login' ),
			__( 'This changes the background color of the page.', 'white-label-wp-login' ),
		),
		'buttoncolor' => array(
			'#084AF3', // Dark Blue
			__( 'Login Button Color', 'white-label-wp-login' ),
			__( 'This changes the color of the login button.', 'white-label-wp-login' ),
		),
		'buttoncolor-hover' => array(
			'#4175FC', // Light Blue
			__( 'Login Button Hover Color', 'white-label-wp-login' ),
			__( 'This changes the color of the login button when hovering.', 'white-label-wp-login' ),
		),
		'buttontextcolor' => array(
			'#F5F5F5', // Off-White
			__( 'Login Button Text Color', 'white-label-wp-login' ),
			__( 'This changes the color of the login button text color.', 'white-label-wp-login' ),
		),
		'buttontextcolor-hover' => array(
			'#F5F5F5', // Off-White
			__( 'Login Button Text Hover Color', 'white-label-wp-login' ),
			__( 'This changes the color of the login button text color when hovering.', 'white-label-wp-login' ),
		),
		'buttonbordercolor' => array(
			'#084AF3', // Dark Blue
			__( 'Login Button Border Color', 'white-label-wp-login' ),
			__( 'This changes the color of the login button border color.', 'white-label-wp-login' ),
		),
		'buttonbordercolor-hover' => array(
			'#4175FC', // Light Blue
			__( 'Login Button Border Hover Color', 'white-label-wp-login' ),
			__( 'This changes the color of the login button border color when hovering.', 'white-label-wp-login' ),
		),
		'linkcolor' => array(
			'#50575e', // Gray
			__( 'Link Text Color', 'white-label-wp-login' ),
			__( 'This changes the color of the text on the links under the form.', 'white-label-wp-login' ),
		),
		'linkcolor-hover' => array(
			'#135e96', // WordPress Blue
			__( 'Link Text Hover Color', 'white-label-wp-login' ),
			__( 'This changes the color of the text on the links under the form when hovering.', 'white-label-wp-login' ),
		),
	);

	foreach ( $colors as $suffix => $color ) {
		list( $default, $label, $description ) = $color;
		$id = 'tfws-whitelabel-wplogin-' . $suffix;

		$wp_customize->add_setting( $id,
			array(
				'default'           => $default,
				'capability'        => 'manage_options',
				'sanitize_callback' => 'sanitize_hex_color',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				$id,
				array(
					'settings'    => $id,
					'section'     => $section,
					'label'       => $label,
					'description' => $description,
				)
			)
		);
	}

	/**
	 * Upload image to replace default WP Logo
	 */
	$wp_customize->add_setting( 'tfws-whitelabel-wplogin-loginimage',
		array(
			'capability'        => 'manage_options',
			'sanitize_callback' => 'esc_url_raw',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'tfws-whitelabel-wplogin-loginimage',
			array(
				'label'       => __( 'Upload an image', 'white-label-wp-login' ),
				'section'     => $section,
				'settings'    => 'tfws-whitelabel-wplogin-loginimage',
				'flex_width'  => false,
				'flex_height' => true,
				'width'       => 200,
				'height'      => 200,
			)
		)
	);
}
