<?php
/**
 * Render Prospects Hive approach markup.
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
// Template style: same editable copy, layout adjusted to the Outbound / ABM design (scoped by .abm-tpl).
if ( isset( $settings['approach_template'] ) && 'abm' === $settings['approach_template'] ) {
	require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
	$html = nexora_ph_ob_mapped_html( 'approach', $settings );
	$html = str_replace( '<section class="sec ivory">', '<section class="sec" style="background: radial-gradient(760px 420px at 100% 0%, rgba(241,94,34,.14), transparent 62%), radial-gradient(760px 420px at 0% 100%, rgba(241,94,34,.10), transparent 62%), #FFFFFF">', $html );
	$html = str_replace( '<div class="head center" style="max-width: 760px">', '<div class="head center" style="max-width: 900px">', $html );
	$html = nexora_ph_ob_break_heading( $html );
	$desc = isset( $settings['approach_abm_description'] ) ? (string) $settings['approach_abm_description'] : '';
	if ( '' !== trim( $desc ) ) {
		$lead = '<p class="lead">' . esc_html( $desc ) . '</p>';
		$html = (string) preg_replace_callback(
			'/<div class="head center"[^>]*>.*?<\/h2>/s',
			static function ( $m ) use ( $lead ) {
				return $m[0] . $lead;
			},
			$html,
			1
		);
	}
	nexora_ph_ob_render_variant( 'approach', $uid, $html );
	return;
}

nexora_ph_render_section( 'approach', $uid, false, $settings );
