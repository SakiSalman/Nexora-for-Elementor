<?php
/**
 * CE Problem, "Outbound health audit" template style. Defaults reproduce widgets/ph-ob-problem/markup.html
 * (except the ring gradient reference, which is inline so the renderer can suffix its id).
 *
 * @var array<string, mixed> $settings Widget settings.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
require_once __DIR__ . '/defaults-ob.php';

$d      = nexora_ph_ce_problem_ob_defaults();
$t      = static function ( $id ) use ( $settings, $d ) {
	return nexora_ph_ce_text( $settings, 'ob_' . $id, $d[ $id ] );
};
$tag    = nexora_ph_ce_heading_tag( $settings, 'ob_heading_tag', $d['heading_tag'] );
$rows   = nexora_ph_ce_rows( $settings, 'ob_rows', $d['rows'] );
$gauges = nexora_ph_ce_lines( nexora_ph_ce_setting( $settings, 'ob_gauges', $d['gauges'] ) );
$fill   = nexora_ph_ob_num( nexora_ph_ce_setting( $settings, 'ob_score_fill', $d['score_fill'] ) );
$ring   = 'stroke: url(#psg)' . ( $fill === $d['score_fill'] ? '' : '; stroke-dasharray: ' . nexora_ph_ob_num( (float) $fill * 3.14, 0, 314 ) . ' 314' );

$g_html = '';
foreach ( $gauges as $i => $line ) {
	$p       = nexora_ph_ob_parts( $line, array( '', '', '', '0' ) );
	$dash    = number_format( max( 0, min( 100, (float) $p[3] ) ) * 1.005, 1, '.', '' );
	$g_html .= '<div class="ps-g"><div class="ps-mini"><svg viewBox="0 0 40 40" aria-hidden="true"><circle cx="20" cy="20" r="16" class="bg"></circle><circle cx="20" cy="20" r="16" class="fg" style="stroke-dasharray: ' . $dash . ' 100.5"></circle></svg><span>' . sprintf( '%02d', $i + 1 ) . '</span></div><div class="ps-gt"><b>' . esc_html( $p[0] ) . '</b><small>' . esc_html( $p[1] ) . '</small></div><span class="ps-tag">' . esc_html( $p[2] ) . '</span></div>';
}
?>
<!-- OB3 PROBLEM -->
<section class="sec pt-sec" style="background: #FFFFFF">
<div class="head center reveal pt-head">
<span class="tag"><?php echo $t( 'eyebrow' ); ?></span>
<<?php echo $tag; ?> class="h2"><?php echo $t( 'heading' ); ?> <br class="h2br"><span class="grad-text"><?php echo $t( 'highlight' ); ?></span></<?php echo $tag; ?>>
<p class="lead"><?php echo $t( 'description' ); ?></p>
</div>
<div class="wrap pt-wrap">
<div class="pt-left">
<div class="mid pt-card reveal">
<div class="gridlines" style="background-image: linear-gradient(rgba(255,255,255,.045) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.045) 1px, transparent 1px)"></div>
<div class="pt-chart ps"><div class="ob-diag-top"><span class="ob-lab"><?php echo $t( 'card_label' ); ?></span><span class="ob-warn"><i></i><?php echo $t( 'card_badge' ); ?></span></div><div class="ps-main"><div class="ps-ring"><svg viewBox="0 0 120 120" aria-hidden="true"><defs><linearGradient id="psg" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#FF8A5B"></stop><stop offset="1" stop-color="#F15E22"></stop></linearGradient></defs><circle cx="60" cy="60" r="50" class="bg"></circle><circle cx="60" cy="60" r="50" class="fg" style="<?php echo $ring; ?>"></circle></svg><div><b><?php echo $t( 'score' ); ?></b><small><?php echo $t( 'score_sub' ); ?></small></div></div><div class="ps-sum"><span class="ps-k"><?php echo $t( 'sum_key' ); ?></span><b><?php echo $t( 'sum_status' ); ?></b><p><?php echo $t( 'sum_text' ); ?></p><div class="ps-spark"><svg viewBox="0 0 200 50" preserveAspectRatio="none" aria-hidden="true"><path d="M0 20 L25 18 L50 24 L75 22 L100 30 L125 28 L150 36 L175 34 L200 40" class="ln"></path></svg><span><?php echo $t( 'spark_label' ); ?></span></div></div></div><div class="ps-gs"><?php echo $g_html; ?></div><p class="pt-fnote"><?php echo $t( 'footnote' ); ?></p></div>

</div>
</div>
<div class="pt-tl">
<div class="pt-line" aria-hidden="true"><span class="pt-fill"></span></div>
<?php foreach ( $rows as $row ) { ?><div class="pt-item"><span class="pt-dot" aria-hidden="true"></span><span class="pt-num"><?php echo nexora_ph_ce_text( $row, 'problem_num', '' ); ?></span><h3><?php echo nexora_ph_ce_text( $row, 'problem_title', '' ); ?></h3><p><?php echo nexora_ph_ce_text( $row, 'problem_body', '' ); ?></p></div><?php } ?><?php echo "\n"; ?>
</div>
</div>
</section>
