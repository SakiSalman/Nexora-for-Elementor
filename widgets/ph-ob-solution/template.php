<?php
/**
 * OB Solution markup with editable holes. Defaults reproduce widgets/ph-ob-solution/markup.html.
 *
 * @var array<string, mixed> $settings Widget settings.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
require_once __DIR__ . '/defaults.php';

$d     = nexora_ph_ob_solution_defaults();
$t     = static function ( $id ) use ( $settings, $d ) {
	return nexora_ph_ce_text( $settings, $id, $d[ $id ] );
};
$tag   = nexora_ph_ce_heading_tag( $settings, 'heading_tag', $d['heading_tag'] );
$steps = nexora_ph_ce_rows( $settings, 'steps', $d['steps'] );
$nodes = array_slice( nexora_ph_ce_rows( $settings, 'nodes', $d['nodes'] ), 0, 4 );
$tags  = nexora_ph_ce_lines( nexora_ph_ce_setting( $settings, 'tags', $d['tags'] ) );
?>
<!-- OB4 SOLUTION -->
<section class="sec ivory ob-sol-sec">
<div class="wrap" style="display: flex; flex-direction: column; gap: 56px">
<div class="head reveal" style="max-width: 1000px">
<span class="tag" style="align-self: flex-start"><?php echo $t( 'eyebrow' ); ?></span>
<<?php echo $tag; ?> class="h2"><?php echo $t( 'heading' ); ?> <br class="h2br"><span class="grad-text"><?php echo $t( 'highlight' ); ?></span></<?php echo $tag; ?>>
<p class="lead"><?php echo $t( 'description' ); ?></p>
</div>
<div class="ob-sol stack-sm">
<div class="ob-sol-left">
<div class="ob-slist"><?php
foreach ( $steps as $row ) {
	$h = nexora_ph_ce_heading_tag( $row, 'html_tag', 'h3' );
	echo '<div class="ob-si"><span class="ob-si-n">' . nexora_ph_ce_text( $row, 'number', '' ) . '</span><div><span class="ob-si-k">' . nexora_ph_ce_text( $row, 'kicker', '' ) . '</span><' . $h . '>' . nexora_ph_ce_text( $row, 'title', '' ) . '</' . $h . '><p class="muted">' . nexora_ph_ce_text( $row, 'body', '' ) . '</p></div></div>';
}
?></div>
<a class="btn ob-btn-sq sheen"<?php echo nexora_ph_ob_link( $settings, 'btn_link', $d['btn_link'] ); ?>><?php echo $t( 'btn_text' ); ?> <svg class="btn-arr" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17L17 7"></path><path d="M8 7h9v9"></path></svg></a>
</div>
<div class="ob-loop reveal">
<div class="ob-loop-in">
<svg class="ob-loop-svg" viewBox="0 0 400 400" aria-hidden="true"><defs><linearGradient id="obLg" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#F15E22"></stop><stop offset="1" stop-color="#2374AC"></stop></linearGradient></defs><circle cx="200" cy="200" r="138" class="r0"></circle><circle cx="200" cy="200" r="138" class="r1" style="stroke: url(#obLg)"></circle><circle cx="200" cy="200" r="92" class="r2"></circle></svg>
<div class="ob-loop-core"><span class="ob-loop-ic"><?php echo nexora_ph_ob_svg( 'loop', 22, '#FFFFFF', '2.2' ); ?></span><b><?php echo $t( 'core_title' ); ?></b><small><?php echo $t( 'core_text' ); ?></small></div>
<?php
foreach ( $nodes as $i => $row ) {
	echo '<span class="ob-ln ln' . ( $i + 1 ) . '">' . nexora_ph_ob_svg( nexora_ph_ce_setting( $row, 'icon', 'target' ), 20, 'currentColor', '2.1' ) . '<b>' . nexora_ph_ce_text( $row, 'label', '' ) . '</b></span>';
}
echo "\n";
?>
</div>
<div class="ob-loop-tags"><?php
foreach ( $tags as $line ) {
	echo '<span>' . nexora_ph_ob_svg( 'check', 13, '#C2410C', '3' ) . esc_html( $line ) . '</span>';
}
?></div>
</div>
</div>
</div>
</section>
