<?php
/**
 * Render Prospects Hive cta markup.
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
if ( isset( $settings['cta_template'] ) && in_array( $settings['cta_template'], [ 'em', 'at', 'hs', 'gt', 'fn', 'aw' ], true ) ) {
	require_once NEXORA_ELE_PATH . 'includes/ph-tpl.php';
	nexora_ph_tpl_render( 'cta', 'ph-cta', (string) $settings['cta_template'], $uid, $settings );
	return;
}

// Template style: same editable copy, layout adjusted to the Outbound / ABM design (scoped by .abm-tpl).
if ( isset( $settings['cta_template'] ) && 'abm' === $settings['cta_template'] ) {
	require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
	$html = nexora_ph_ob_mapped_html( 'cta', $settings );
	$html = str_replace( '<div class="cta-grid"></div>', '<div class="gridlines" style="background-image: linear-gradient(rgba(255,255,255,.05) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.05) 1px, transparent 1px)"></div>', $html );
	$html = str_replace( '<h2 class="h2" style="max-width: 860px">', '<h2 class="h2" style="max-width: 960px">', $html );
	$html = str_replace( '<p class="lead" style="max-width: 680px">', '<p class="lead" style="max-width: 640px">', $html );
	$html = nexora_ph_ob_break_heading( $html );
	nexora_ph_ob_render_variant( 'cta', $uid, $html );
	return;
}

nexora_ph_render_section( 'cta', $uid, false, $settings );
