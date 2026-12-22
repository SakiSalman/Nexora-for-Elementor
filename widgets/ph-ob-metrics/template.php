<?php
/**
 * OB Metrics markup with editable holes. Defaults reproduce widgets/ph-ob-metrics/markup.html.
 *
 * @var array<string, mixed> $settings Widget settings.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
require_once __DIR__ . '/defaults.php';

$d     = nexora_ph_ob_metrics_defaults();
$t     = static function ( $id ) use ( $settings, $d ) {
	return nexora_ph_ce_text( $settings, $id, $d[ $id ] );
};
$tag   = nexora_ph_ce_heading_tag( $settings, 'heading_tag', $d['heading_tag'] );
$items = nexora_ph_ce_rows( $settings, 'items', $d['items'] );
$seg   = nexora_ph_ce_lines( nexora_ph_ce_setting( $settings, 't1_segments', $d['t1_segments'] ) );
$pipe  = nexora_ph_ce_lines( nexora_ph_ce_setting( $settings, 't4_rows', $d['t4_rows'] ) );
$abcd  = array( 'a', 'b', 'c', 'd' );

$bars = '';
$leg  = '';
foreach ( $seg as $i => $line ) {
	$p    = nexora_ph_ob_parts( $line, array( '', '0' ) );
	$cls  = $abcd[ $i % 4 ];
	$bars .= '<span style="width: ' . nexora_ph_ob_num( $p[1] ) . '%" class="' . $cls . '"></span>';
	$leg  .= '<span><i class="' . $cls . '"></i>' . esc_html( $p[0] ) . '</span>';
}

$fill    = nexora_ph_ob_num( nexora_ph_ce_setting( $settings, 't3_fill', $d['t3_fill'] ) );
$ring_st = $fill === $d['t3_fill'] ? '' : ' style="stroke-dasharray: ' . nexora_ph_ob_num( (float) $fill * 2.01, 0, 201 ) . ' 201"';

$pipe_html = '';
foreach ( $pipe as $i => $line ) {
	$p          = nexora_ph_ob_parts( $line, array( '', '0', '' ) );
	$pipe_html .= '<div><small>' . esc_html( $p[0] ) . '</small><div class="t"><span' . ( $i > 0 ? ' class="w"' : '' ) . ' style="width: ' . nexora_ph_ob_num( $p[1] ) . '%"></span></div><b>' . esc_html( $p[2] ) . '</b></div>';
}
?>
<!-- OB9 METRICS -->
<section class="sec ob-met-sec" style="background: #FFFFFF">
<div class="wrap" style="display: flex; flex-direction: column; gap: 60px">
<div class="head center reveal"><span class="tag"><?php echo $t( 'eyebrow' ); ?></span>
<<?php echo $tag; ?> class="h2"><?php echo $t( 'heading' ); ?> <br class="h2br"><span class="grad-text"><?php echo $t( 'highlight' ); ?></span></<?php echo $tag; ?>>
<p class="lead"><?php echo $t( 'description' ); ?></p></div>
<div class="ob-met stack-sm">
<div class="mid ob-score reveal">
<div class="gridlines" style="background-image: linear-gradient(rgba(255,255,255,.045) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.045) 1px, transparent 1px)"></div>
<div class="ob-diag-top"><span class="ob-lab"><?php echo $t( 'card_label' ); ?></span><span class="ob-ok"><?php echo $t( 'card_badge' ); ?></span></div>
<div class="ob-mtiles"><div class="ob-mt"><span class="ob-mt-k"><?php echo $t( 't1_label' ); ?></span><b class="ob-mt-v"><?php echo $t( 't1_value' ); ?><small> <?php echo $t( 't1_suffix' ); ?></small></b><div class="ob-stack"><?php echo $bars; ?></div><div class="ob-leg"><?php echo $leg; ?></div></div><div class="ob-mt"><span class="ob-mt-k"><?php echo $t( 't2_label' ); ?></span><b class="ob-mt-v"><?php echo $t( 't2_value' ); ?><small> <?php echo $t( 't2_suffix' ); ?></small></b><div class="ob-prog"><span style="width: <?php echo nexora_ph_ob_num( nexora_ph_ce_setting( $settings, 't2_progress', $d['t2_progress'] ) ); ?>%"></span></div><small class="ob-mt-s"><?php echo $t( 't2_note' ); ?></small></div><div class="ob-mt ob-mt-ring"><div class="ob-ring"><svg viewBox="0 0 80 80" aria-hidden="true"><circle cx="40" cy="40" r="32" class="bg"></circle><circle cx="40" cy="40" r="32" class="fg"<?php echo $ring_st; ?>></circle></svg><b><?php echo $t( 't3_value' ); ?></b></div><div><span class="ob-mt-k"><?php echo $t( 't3_label' ); ?></span><small class="ob-mt-s"><?php echo $t( 't3_note' ); ?></small></div></div><div class="ob-mt"><span class="ob-mt-k"><?php echo $t( 't4_label' ); ?></span><div class="ob-pipe"><?php echo $pipe_html; ?></div></div></div>
</div>
<div class="ob-met-right">
<div class="ob-mlist"><?php
foreach ( $items as $row ) {
	$h = nexora_ph_ce_heading_tag( $row, 'html_tag', 'h3' );
	echo '<div class="ob-mi"><span class="ob-mi-ic">' . nexora_ph_ob_svg( nexora_ph_ce_setting( $row, 'icon', 'chat' ), 18, 'currentColor', '2.2' ) . '</span><div><' . $h . '>' . nexora_ph_ce_text( $row, 'title', '' ) . '</' . $h . '><p class="muted">' . nexora_ph_ce_text( $row, 'body', '' ) . '</p></div></div>';
}
?></div>
</div>
</div>
</div>
</section>
