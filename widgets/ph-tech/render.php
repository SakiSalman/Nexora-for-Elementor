<?php
/**
 * Render Prospects Hive tech markup.
 *
 * @var string $uid Element id suffix.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( empty( $uid ) || ! is_string( $uid ) ) {
	return;
}

if ( ! function_exists( 'nexora_ph_render_section' ) ) {
	require_once NEXORA_ELE_PATH . 'includes/ph-markup.php';
}

if ( ! isset( $this ) || ! is_object( $this ) || ! method_exists( $this, 'get_settings_for_display' ) ) {
	return;
}
$settings = $this->get_settings_for_display();
if ( ! is_array( $settings ) ) {
	$settings = [];
}
// Template presets: the design copy of a service page, compiled from its design (see includes/ph-tpl.php).
if ( isset( $settings['tech_template'] ) && in_array( $settings['tech_template'], [ 'at', 'hs' ], true ) ) {
	require_once NEXORA_ELE_PATH . 'includes/ph-tpl.php';
	nexora_ph_tpl_render( 'tech', 'ph-tech', (string) $settings['tech_template'], $uid, $settings );
	return;
}

nexora_ph_render_section( 'tech', $uid, false, $settings );
