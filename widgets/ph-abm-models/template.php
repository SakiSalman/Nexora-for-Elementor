<?php
/**
 * ABM Models markup with editable holes. Defaults reproduce dist/ABM Services/goldens/abm-models.html.
 *
 * @var array<string, mixed> $settings Widget settings.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
require_once __DIR__ . '/defaults.php';

$d      = nexora_ph_abm_models_defaults();
$t      = static function ( $id ) use ( $settings, $d ) {
	return nexora_ph_ce_text( $settings, $id, $d[ $id ] );
};
$tag    = nexora_ph_ce_heading_tag( $settings, 'heading_tag', $d['heading_tag'] );
$tiers  = nexora_ph_ce_rows( $settings, 'tiers', $d['tiers'] );
$models = nexora_ph_ce_rows( $settings, 'models', $d['models'] );

$tier_html = '';
foreach ( $tiers as $i => $row ) {
	$tier_html .= '<div class="ab-tier t' . ( $i + 1 ) . '"><span class="ab-tk">' . nexora_ph_ce_text( $row, 'key', '' ) . '</span><div><b>' . nexora_ph_ce_text( $row, 'title', '' ) . '</b><small>' . nexora_ph_ce_text( $row, 'sub', '' ) . '</small></div><span class="ab-tt">' . nexora_ph_ce_text( $row, 'tag', '' ) . '</span></div>';
}
$list = '';
foreach ( $models as $i => $row ) {
	$h     = nexora_ph_ce_heading_tag( $row, 'html_tag', 'h3' );
	$note  = (string) nexora_ph_ce_setting( $row, 'note', '' );
	$list .= '<div class="ab-mi m' . ( $i + 1 ) . '"><span class="ab-mi-ic">' . nexora_ph_ob_svg( nexora_ph_ce_setting( $row, 'icon', 'target' ), 18, 'currentColor', '2.2' ) . '</span><div><div class="ab-mi-h"><' . $h . '>' . nexora_ph_ce_text( $row, 'title', '' ) . '</' . $h . '><span class="ab-mi-t">' . nexora_ph_ce_text( $row, 'tag', '' ) . '</span></div><p class="muted">' . nexora_ph_ce_text( $row, 'body', '' ) . '</p>' . ( '' !== trim( $note ) ? '<span class="ab-mi-n">' . nexora_ph_ob_svg( 'users', 12, 'currentColor', '2.4' ) . esc_html( $note ) . '</span>' : '' ) . '</div></div>';
}
?>
<!-- ABM9 MODELS -->
<section class="sec ivory ab-mod-sec">
<div class="wrap ab-mod stack-sm">
<div class="mid ab-pyr reveal">
<div class="gridlines" style="background-image: linear-gradient(rgba(255,255,255,.045) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.045) 1px, transparent 1px)"></div>
<div class="ob-diag-top"><span class="ob-lab"><?php echo $t( 'card_label' ); ?></span><span class="ob-ok"><?php echo nexora_ph_ob_svg( 'check', 11, 'currentColor', '3.2' ); ?><?php echo $t( 'card_badge' ); ?></span></div>
<div class="ab-axis"><span><?php echo $t( 'axis_left' ); ?></span><span><?php echo $t( 'axis_right' ); ?></span></div>
<div class="ab-tiers"><?php echo $tier_html; ?></div>
<div class="ab-pilot"><?php echo nexora_ph_ob_svg( 'compass', 15, '#FFB08C', '2.2' ); ?><span><b><?php echo $t( 'pilot_bold' ); ?></b> <?php echo $t( 'pilot_text' ); ?></span></div>
</div>
<div class="ab-mod-r">
<div class="head reveal"><span class="tag" style="align-self: flex-start"><?php echo $t( 'eyebrow' ); ?></span>
<<?php echo $tag; ?> class="h2"><?php echo $t( 'heading' ); ?> <br class="h2br"><span class="grad-text"><?php echo $t( 'highlight' ); ?></span></<?php echo $tag; ?>></div>
<div class="ab-mlist"><?php echo $list; ?></div>
</div>
</div>
</section>
