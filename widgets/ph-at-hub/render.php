<?php
/**
 * Attio GTM Hub: frontend render.
 *
 * @var string $uid Element id suffix.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'nexora_ph_render_section' ) ) {
	require_once NEXORA_ELE_PATH . 'includes/ph-markup.php';
}
require_once NEXORA_ELE_PATH . 'includes/ph-tpl.php';

$settings = [];
if ( isset( $this ) && is_object( $this ) && method_exists( $this, 'get_settings_for_display' ) ) {
	$settings = $this->get_settings_for_display();
}
if ( ! is_array( $settings ) ) {
	$settings = [];
}

$nx_key = isset( $settings['hub_template'] ) ? (string) $settings['hub_template'] : 'at';
if ( ! in_array( $nx_key, [ 'at' ], true ) ) {
	$nx_key = 'at';
}
nexora_ph_tpl_render( 'at-hub', 'ph-at-hub', $nx_key, $uid, $settings );
