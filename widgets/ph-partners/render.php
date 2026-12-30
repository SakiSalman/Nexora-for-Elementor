<?php
/**
 * Render Prospects Hive partners markup.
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
// Template presets: design copy of a service page, compiled from its design (see includes/ph-tpl.php).
if ( isset( $settings['partners_template'] ) && in_array( $settings['partners_template'], [ 'fn', 'aw' ], true ) ) {
	require_once NEXORA_ELE_PATH . 'includes/ph-tpl.php';
	nexora_ph_tpl_render( 'partners', 'ph-partners', (string) $settings['partners_template'], $uid, $settings );
	return;
}

if ( isset( $settings['partners_template'] ) && 'b2b-cards' === $settings['partners_template'] ) {
	// B2B badge cards style: own markup template, same wrapper and stylesheet.
	if ( ! function_exists( 'nexora_ph_ce_setting' ) ) {
		require_once NEXORA_ELE_PATH . 'widgets/ph-ce-lib/fields.php';
	}
	ob_start();
	include NEXORA_ELE_PATH . 'widgets/ph-partners/template-b2b.php';
	$b2b_html = (string) ob_get_clean();
	nexora_ph_render_section( 'partners', $uid, false, [], $b2b_html );
	return;
}

// ABM style: the default layout with floating badges (alternating float / float2) and a lighter heading.
if ( isset( $settings['partners_template'] ) && 'abm-float' === $settings['partners_template'] ) {
	require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
	$html = nexora_ph_ob_mapped_html( 'partners', $settings );
	$html = str_replace( 'font-weight: 700; letter-spacing: -0.03em">', 'font-weight: 600; letter-spacing: -0.03em">', $html );
	$html = str_replace( '<ul class="g5 partner-grid"', '<ul class="g4 partner-grid"', $html );
	$n    = 0;
	$html = preg_replace_callback(
		'/(<span style="height: 100px; display: flex; align-items: center; justify-content: center">)<img /',
		static function ( $m ) use ( &$n ) {
			return $m[1] . '<img class="' . ( 0 === $n++ % 2 ? 'float' : 'float2' ) . '" ';
		},
		$html
	);
	nexora_ph_ob_render_variant( 'partners', $uid, (string) $html );
	return;
}

nexora_ph_render_section( 'partners', $uid, false, $settings );
