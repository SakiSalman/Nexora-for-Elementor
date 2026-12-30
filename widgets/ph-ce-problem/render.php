<?php
/**
 * Render Cold Email problem markup through the phase 2 template.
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

// Template style: the Outbound health audit design is wrapped in .ob-tpl, the scope of its own stylesheet.
$ce_ob = isset( $settings['problem_template'] ) && 'ob-audit' === $settings['problem_template'];

// Template presets: design copy of a service page, compiled from its design (see includes/ph-tpl.php).
if ( isset( $settings['problem_template'] ) && in_array( $settings['problem_template'], [ 'em', 'at', 'hs', 'gt', 'fn', 'aw' ], true ) ) {
	require_once NEXORA_ELE_PATH . 'includes/ph-tpl.php';
	nexora_ph_tpl_render( 'ce-problem', 'ph-ce-problem', (string) $settings['problem_template'], $uid, $settings );
	return;
}

ob_start();
if ( isset( $settings['problem_template'] ) && 'cm-collage' === $settings['problem_template'] ) {
	echo '<div class="cm-tpl">';
	include NEXORA_ELE_PATH . 'widgets/ph-ce-problem/template-cm.php';
	echo '</div>';
} elseif ( $ce_ob ) {
	echo '<div class="ob-tpl">';
	include NEXORA_ELE_PATH . 'widgets/ph-ce-problem/template-ob.php';
	echo '</div>';
} else {
	include NEXORA_ELE_PATH . 'widgets/ph-ce-problem/template.php';
}
$html = (string) ob_get_clean();

nexora_ph_render_section( 'ce-problem', $uid, false, [], $html );
