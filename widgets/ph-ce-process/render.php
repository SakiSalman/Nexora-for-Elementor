<?php
/**
 * Render Cold Email process markup through the phase 2 template.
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
if ( ! function_exists( 'nexora_ph_ce_setting' ) ) {
	require_once NEXORA_ELE_PATH . 'widgets/ph-ce-lib/fields.php';
}

$settings = [];
if ( isset( $this ) && is_object( $this ) && method_exists( $this, 'get_settings_for_display' ) ) {
	$settings = $this->get_settings_for_display();
}
if ( ! is_array( $settings ) ) {
	$settings = [];
}

// Template style "B2B Content Marketing": its own cm_ control set (pre-filled with the CM design copy), wrapped
// in .cm-tpl, the scope of nexora-ph-cm-process.css.
$ce_process_tpl      = isset( $settings['process_template'] ) && 'cm' === $settings['process_template'] ? 'cm' : '';
$ce_process_defaults = null;
if ( 'cm' === $ce_process_tpl ) {
	require_once NEXORA_ELE_PATH . 'widgets/ph-ce-process/defaults-cm.php';
	$ce_process_defaults = nexora_ph_ce_process_defaults_cm();
	$ce_cm_settings      = array();
	foreach ( $settings as $ce_key => $ce_val ) {
		if ( is_string( $ce_key ) && 0 === strpos( $ce_key, 'cm_process_' ) ) {
			$ce_cm_settings[ substr( $ce_key, 3 ) ] = $ce_val;
		}
	}
	$settings = $ce_cm_settings;
}

// Template presets: design copy of a service page, compiled from its design (see includes/ph-tpl.php).
if ( isset( $settings['process_template'] ) && in_array( $settings['process_template'], [ 'em', 'at', 'hs', 'gt', 'fn', 'aw' ], true ) ) {
	require_once NEXORA_ELE_PATH . 'includes/ph-tpl.php';
	nexora_ph_tpl_render( 'ce-process', 'ph-ce-process', (string) $settings['process_template'], $uid, $settings );
	return;
}

ob_start();
if ( 'cm' === $ce_process_tpl ) {
	echo '<div class="cm-tpl">';
}
include NEXORA_ELE_PATH . 'widgets/ph-ce-process/template.php';
if ( 'cm' === $ce_process_tpl ) {
	echo '</div>';
}
$html = (string) ob_get_clean();

nexora_ph_render_section( 'ce-process', $uid, false, [], $html );
