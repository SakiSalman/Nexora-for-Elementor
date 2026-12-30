<?php
/**
 * Render Prospects Hive stories markup.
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

if ( ! function_exists( 'nexora_ph_stories_apply_media' ) ) {
	require_once NEXORA_ELE_PATH . 'widgets/ph-stories/media.php';
}

if ( ! isset( $this ) || ! is_object( $this ) || ! method_exists( $this, 'get_settings_for_display' ) ) {
	return;
}
$settings = $this->get_settings_for_display();
if ( ! is_array( $settings ) ) {
	$settings = [];
}

$file = NEXORA_ELE_PATH . 'widgets/ph-stories/markup.html';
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

// Template style "crm": the review header used on the Email Marketing, Attio and HubSpot pages.
$crm = isset( $settings['stories_template'] ) && 'crm' === $settings['stories_template'];
if ( $crm ) {
	foreach ( [ 'f1', 'f2', 'f3', 'f4' ] as $part ) {
		if ( isset( $settings[ 'stories_crm_' . $part ] ) ) {
			$settings[ 'stories_' . $part ] = $settings[ 'stories_crm_' . $part ];
		}
	}
}

$html = nexora_ph_apply_content( $html, 'stories', $settings );
if ( $crm ) {
	$html = str_replace( '<div class="head center reveal" style="max-width: 800px">', '<div class="head center reveal" style="max-width: 820px">', $html );
}
$html = nexora_ph_stories_apply_media( $html, $settings );

if ( $crm ) {
	// Design stylesheet scope (assets/css/nexora-ph-svc.css) so the section matches the service-page designs.
	$design = isset( $settings['stories_crm_design'] ) && in_array( $settings['stories_crm_design'], [ 'at', 'hs', 'gt', 'fn', 'aw' ], true ) ? $settings['stories_crm_design'] : 'em';
	if ( 'hs' === $design ) {
		$html = '<div class="hsp">' . $html . '</div>';
	}
	if ( 'gt' === $design || 'fn' === $design ) {
		// Go-To-Market and Fintech share one design scope (assets/css/nexora-ph-svc-gt.css).
		$html   = '<div class="gtp">' . $html . '</div>';
		$design = 'gt';
	}
	$html = '<div class="nx-svc nx-' . $design . '">' . $html . '</div>';
}

nexora_ph_render_section( 'stories', $uid, false, [], $html );
