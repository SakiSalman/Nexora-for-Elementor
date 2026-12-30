<?php
/**
 * Render Prospects Hive faq markup.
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
if ( isset( $settings['faq_template'] ) && in_array( $settings['faq_template'], [ 'em', 'at', 'hs', 'gt', 'fn', 'aw' ], true ) ) {
	require_once NEXORA_ELE_PATH . 'includes/ph-tpl.php';
	nexora_ph_tpl_render( 'faq', 'ph-faq', (string) $settings['faq_template'], $uid, $settings );
	return;
}

// Template style: same editable copy, layout adjusted to the Outbound / ABM design (scoped by .abm-tpl).
if ( isset( $settings['faq_template'] ) && 'abm' === $settings['faq_template'] ) {
	require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
	$html = nexora_ph_ob_mapped_html( 'faq', $settings );
	$html = str_replace( '<div class="wrap stack-sm" style="display: grid; grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.1fr); gap: 64px; align-items: start">', '<div class="wrap stack-sm ob-faq" style="display: grid; grid-template-columns: minmax(0, 1.12fr) minmax(0, 1fr); gap: 56px; align-items: start">', $html );
	$html = str_replace( '<div class="head reveal" style="position: sticky; top: 110px">', '<div class="head reveal">', $html );
	$html = nexora_ph_ob_break_heading( $html );
	nexora_ph_ob_render_variant( 'faq', $uid, $html );
	return;
}

nexora_ph_render_section( 'faq', $uid, false, $settings );
