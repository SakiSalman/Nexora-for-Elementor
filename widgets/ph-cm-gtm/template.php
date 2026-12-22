<?php
/**
 * CM GTM Alignment markup with editable holes. Defaults reproduce dist/Content Marketing/goldens/cm-gtm.html.
 *
 * @var array<string, mixed> $settings Widget settings.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
require_once __DIR__ . '/defaults.php';

$d     = nexora_ph_cm_gtm_defaults();
$t     = static function ( $id ) use ( $settings, $d ) {
	return nexora_ph_ce_text( $settings, $id, $d[ $id ] );
};
$tag   = nexora_ph_ce_heading_tag( $settings, 'heading_tag', $d['heading_tag'] );
$cards = nexora_ph_ce_rows( $settings, 'cards', $d['cards'] );
$steps = nexora_ph_ce_rows( $settings, 'steps', $d['steps'] );

$grid = '';
foreach ( $cards as $row ) {
	$h     = nexora_ph_ce_heading_tag( $row, 'html_tag', 'h3' );
	$tags  = '';
	foreach ( nexora_ph_ce_lines( nexora_ph_ce_setting( $row, 'tags', '' ) ) as $tg ) {
		$tags .= '<span>' . nexora_ph_ob_svg( 'check', 11, '#1F7A4D', '3' ) . esc_html( $tg ) . '</span>';
	}
	$grid .= '<div class="gx-c reveal"><div class="gx-top"><span class="gx-ic">' . nexora_ph_ob_svg( nexora_ph_ce_setting( $row, 'icon', 'linkedin' ), 18, '#C2410C', '2.2' ) . '</span><span class="gx-n">' . nexora_ph_ce_text( $row, 'number', '' ) . '</span></div><span class="gx-k">' . nexora_ph_ce_text( $row, 'kicker', '' ) . '</span><' . $h . '>' . nexora_ph_ce_text( $row, 'title', '' ) . '</' . $h . '><p>' . nexora_ph_ce_text( $row, 'text', '' ) . '</p>' . ( '' !== $tags ? '<div class="gx-tags">' . $tags . '</div>' : '' ) . '</div>';
}
$flow = '';
foreach ( $steps as $i => $row ) {
	$cv    = (string) nexora_ph_ce_setting( $row, 'conversion', '' );
	$flow .= '<div class="gx-s s' . ( $i + 1 ) . '">' . ( '' !== trim( $cv ) ? '<em class="gx-cv">' . esc_html( $cv ) . '</em>' : '' ) . '<span class="gx-si">' . nexora_ph_ob_svg( nexora_ph_ce_setting( $row, 'icon', 'pulse' ), 18, '#FFFFFF', '2.2' ) . '</span><b>' . nexora_ph_ce_text( $row, 'value', '' ) . '</b><span class="gx-sl">' . nexora_ph_ce_text( $row, 'label', '' ) . '</span><div class="gx-bar"><i style="width: ' . nexora_ph_ob_num( nexora_ph_ce_setting( $row, 'bar', '0' ) ) . '%"></i></div></div>';
}
$big_label = implode( '<br>', array_map( 'esc_html', nexora_ph_ce_lines( nexora_ph_ce_setting( $settings, 'res_big_label', $d['res_big_label'] ) ) ) );
?>
<!-- CM6 GTM ALIGNMENT -->
<section class="sec ivory cm-gtm cm-lt">
<div class="wrap" style="display: flex; flex-direction: column; gap: 52px">
<div class="head center reveal" style="max-width: 900px"><span class="tag"><?php echo $t( 'eyebrow' ); ?></span><<?php echo $tag; ?> class="h2"><?php echo $t( 'heading' ); ?> <br class="h2br"><span class="grad-text"><?php echo $t( 'highlight' ); ?></span></<?php echo $tag; ?>><p class="lead"><?php echo $t( 'description' ); ?></p></div>
<div class="gx-grid"><?php echo $grid; ?></div>
<div class="gx-res reveal">
<div class="gx-rh"><div><span class="gx-rk"><?php echo $t( 'res_kicker' ); ?></span><h3><?php echo $t( 'res_title' ); ?></h3><p><?php echo $t( 'res_text' ); ?></p></div><div class="gx-big"><b><?php echo $t( 'res_big' ); ?></b><span><?php echo $big_label; ?></span></div></div>
<div class="gx-steps"><?php echo $flow; ?></div>
</div>
</div>
</section>
