<?php
/**
 * Render Prospects Hive impact markup.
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

if ( ! function_exists( 'nexora_ph_impact_payload' ) ) {
	require_once NEXORA_ELE_PATH . 'widgets/ph-impact/data.php';
}

if ( ! isset( $this ) || ! is_object( $this ) || ! method_exists( $this, 'get_settings_for_display' ) ) {
	return;
}
$settings = $this->get_settings_for_display();
if ( ! is_array( $settings ) ) {
	$settings = [];
}

// Template presets: design copy of a service page, compiled from its design (see includes/ph-tpl.php).
if ( isset( $settings['impact_template'] ) && in_array( $settings['impact_template'], [ 'em', 'gt', 'fn' ], true ) ) {
	require_once NEXORA_ELE_PATH . 'includes/ph-tpl.php';
	nexora_ph_tpl_render( 'impact', 'ph-impact', (string) $settings['impact_template'], $uid, $settings );
	return;
}

// Template 2 (Brand protection tabs): server-rendered tabs, own stylesheet scope .ob-tpl.
$impact_tpl = isset( $settings['impact_template'] ) ? (string) $settings['impact_template'] : '';
if ( 'ob-brand' === $impact_tpl || 'abm-expertise' === $impact_tpl ) {
	if ( 'abm-expertise' === $impact_tpl ) {
		// Template 3: same renderer, ABM control prefix and defaults, 11px check icons like the ABM design.
		require_once NEXORA_ELE_PATH . 'widgets/ph-impact/defaults-abm.php';
		$ob_prefix     = 'abm_';
		$ob_defaults   = nexora_ph_impact_abm_defaults();
		$ob_check_size = 11;
	}
	ob_start();
	echo '<div class="ob-tpl">';
	include NEXORA_ELE_PATH . 'widgets/ph-impact/template-ob.php';
	echo '</div>';
	$ob_html = (string) ob_get_clean();
	nexora_ph_render_section( 'impact', $uid, false, [], $ob_html );
	return;
}

$file = NEXORA_ELE_PATH . 'widgets/ph-impact/markup.html';
if ( ! is_readable( $file ) ) {
	return;
}
$html = file_get_contents( $file );
if ( ! is_string( $html ) || '' === $html ) {
	return;
}

if ( ! function_exists( 'nexora_ph_apply_content' ) ) {
	require_once NEXORA_ELE_PATH . 'includes/ph-content.php';
}

// Apply mapped header / aria while the JSON placeholder is still in the file
// so content-map byte offsets stay aligned with markup.html.
$html = nexora_ph_apply_content( $html, 'impact', $settings );
$html = str_replace( '__PH_IMPACT_JSON__', nexora_ph_impact_json( nexora_ph_impact_payload( $settings ) ), $html );

nexora_ph_render_section( 'impact', $uid, true, [], $html );
