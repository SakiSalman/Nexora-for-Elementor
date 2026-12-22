<?php
/**
 * CRM Setup Checks: frontend render.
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

$nx_key = isset( $settings['checks_template'] ) ? (string) $settings['checks_template'] : 'at';
if ( ! in_array( $nx_key, [ 'at', 'hs' ], true ) ) {
	$nx_key = 'at';
}
nexora_ph_tpl_render( 'crm-checks', 'ph-crm-checks', $nx_key, $uid, $settings );
