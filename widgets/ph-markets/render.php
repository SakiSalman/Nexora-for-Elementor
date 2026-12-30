<?php
/**
 * Market Cards: frontend render.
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

$nx_key = isset( $settings['markets_template'] ) ? (string) $settings['markets_template'] : 'fn';
if ( ! in_array( $nx_key, [ 'fn' ], true ) ) {
	$nx_key = 'fn';
}
nexora_ph_tpl_render( 'markets', 'ph-markets', $nx_key, $uid, $settings );
