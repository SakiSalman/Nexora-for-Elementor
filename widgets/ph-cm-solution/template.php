<?php
/**
 * CM Solution markup with editable holes. Defaults reproduce dist/Content Marketing/goldens/cm-solution.html.
 *
 * Left: sticky panel with tab bar + one scene per step (by position). Right: scrolling steps.
 * nexora-ph-ob.js moves .on / data-on as the steps scroll past.
 *
 * @var array<string, mixed> $settings Widget settings.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
require_once __DIR__ . '/defaults.php';

$d      = nexora_ph_cm_solution_defaults();
$fields = include __DIR__ . '/scene-fields.php';
$t      = static function ( $id ) use ( $settings, $d ) {
	return nexora_ph_ce_text( $settings, $id, $d[ $id ] );
};
$s      = static function ( $id ) use ( $settings, $fields ) {
	return nexora_ph_ce_text( $settings, $id, isset( $fields[ $id ] ) ? $fields[ $id ][2] : '' );
};
$n      = static function ( $id ) use ( $settings, $fields ) {
	return nexora_ph_ob_num( nexora_ph_ce_setting( $settings, $id, isset( $fields[ $id ] ) ? $fields[ $id ][2] : '0' ) );
};
$ic     = static function ( $id, $size, $stroke, $width ) use ( $settings, $fields ) {
	return nexora_ph_ob_svg( nexora_ph_ce_setting( $settings, $id, isset( $fields[ $id ] ) ? $fields[ $id ][2] : '' ), $size, $stroke, $width );
};
$scenes = include __DIR__ . '/scenes.php';
$tag    = nexora_ph_ce_heading_tag( $settings, 'heading_tag', $d['heading_tag'] );
$steps  = nexora_ph_ce_rows( $settings, 'steps', $d['steps'] );

$bar  = '';
$list = '';
foreach ( $steps as $i => $row ) {
	$k     = nexora_ph_ce_text( $row, 'kicker', '' );
	$h     = nexora_ph_ce_heading_tag( $row, 'html_tag', 'h3' );
	$res   = (string) nexora_ph_ce_setting( $row, 'result', '' );
	$bar  .= '<span class="' . ( 0 === $i ? 'on' : '' ) . '" data-k="' . $i . '">' . $k . '</span>';
	$list .= '<div class="cs-step' . ( 0 === $i ? ' on' : '' ) . '" data-k="' . $i . '"><span class="cs-n">' . nexora_ph_ce_text( $row, 'number', '' ) . '</span><span class="cs-k">' . nexora_ph_ob_svg( nexora_ph_ce_setting( $row, 'icon', 'target' ), 14, '#C2410C', '2.2' ) . ' ' . $k . '</span><' . $h . '>' . nexora_ph_ce_text( $row, 'title', '' ) . '</' . $h . '><p class="muted">' . nexora_ph_ce_text( $row, 'body', '' ) . '</p>' . ( '' !== trim( $res ) ? '<span class="cs-res">' . nexora_ph_ob_svg( 'check', 13, '#1F7A4D', '3' ) . esc_html( $res ) . '</span>' : '' ) . '</div>';
}
$btn = (string) nexora_ph_ce_setting( $settings, 'btn_text', $d['btn_text'] );
?>
<!-- CM4 SOLUTION -->
<section class="sec ivory cs-sec">
<div class="wrap cs-wrap"><div class="head center" style="max-width: 900px; gap: 16px"><span class="tag"><?php echo $t( 'eyebrow' ); ?></span><<?php echo $tag; ?> class="h2"><?php echo $t( 'heading' ); ?> <br class="h2br"><span class="grad-text"><?php echo $t( 'highlight' ); ?></span></<?php echo $tag; ?>><p class="lead"><?php echo $t( 'description' ); ?></p></div><div class="cs-grid"><div class="cs-side"><div class="cs-panel" data-on="0"><div class="cs-bar"><?php echo $bar; ?></div><div class="cs-stage"><?php
foreach ( $scenes as $i => $scene ) {
	if ( $i < count( $steps ) ) {
		$scene();
	}
}
?></div></div></div><div class="cs-steps"><?php echo $list; ?><?php if ( '' !== trim( $btn ) ) : ?><div class="cs-cta"><a class="btn btn-primary sheen"<?php echo nexora_ph_ob_link( $settings, 'btn_link', $d['btn_link'] ); ?> style="align-self: flex-start"><?php echo esc_html( $btn ); ?> <svg class="btn-arr" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17L17 7"></path><path d="M8 7h9v9"></path></svg></a></div><?php endif; ?></div></div></div>
</section>
