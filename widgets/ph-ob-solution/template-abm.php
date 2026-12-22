<?php
/**
 * OB Solution, "Account plan card" template style (ABM4 SOLUTION).
 * Defaults reproduce dist/ABM Services/goldens/abm-solution.html.
 *
 * @var array<string, mixed> $settings Widget settings.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
require_once __DIR__ . '/defaults.php';
require_once __DIR__ . '/defaults-abm.php';

$d     = nexora_ph_ob_solution_defaults();
$a     = nexora_ph_ob_solution_abm_defaults();
$at    = static function ( $id ) use ( $settings, $a ) {
	return nexora_ph_ce_text( $settings, 'abm_' . $id, $a[ $id ] );
};
$tag   = nexora_ph_ce_heading_tag( $settings, 'abm_heading_tag', $a['heading_tag'] );
$steps = nexora_ph_ce_rows( $settings, 'abm_steps', $a['steps'] );
$lines = static function ( $id ) use ( $settings, $a ): array {
	return nexora_ph_ce_lines( nexora_ph_ce_setting( $settings, 'abm_' . $id, $a[ $id ] ) );
};
$fit   = nexora_ph_ob_num( nexora_ph_ce_setting( $settings, 'abm_l1_fit', $a['l1_fit'] ) );
$fit_i = $fit === $a['l1_fit'] ? '<i></i>' : '<i style="width: ' . $fit . '%"></i>';

$roles = '';
foreach ( $lines( 'l2_roles' ) as $line ) {
	$p      = nexora_ph_ob_parts( $line, array( '', '', '' ) );
	$roles .= '<span class="' . ( 'on' === strtolower( $p[2] ) ? 'on' : '' ) . '"><i>' . esc_html( $p[0] ) . '</i><b>' . esc_html( $p[1] ) . '</b></span>';
}
$msgs = '';
foreach ( $lines( 'l3_msgs' ) as $line ) {
	$p     = nexora_ph_ob_parts( $line, array( '', '' ) );
	$msgs .= '<span><b>' . esc_html( $p[0] ) . '</b>' . str_replace( '&#039;', "'", esc_html( $p[1] ) ) . '</span>';
}
$dot = static function ( $icon ) {
	return '<span class="la-dot">' . nexora_ph_ob_svg( $icon, 15, 'currentColor', '2.3' ) . '</span>';
};
?>
<!-- ABM4 SOLUTION -->
<section class="sec ivory ob-sol-sec">
<div class="wrap" style="display: flex; flex-direction: column; gap: 56px">
<div class="head reveal" style="max-width: 1000px">
<span class="tag" style="align-self: flex-start"><?php echo $at( 'eyebrow' ); ?></span>
<<?php echo $tag; ?> class="h2"><?php echo $at( 'heading' ); ?> <br class="h2br"><span class="grad-text"><?php echo $at( 'highlight' ); ?></span></<?php echo $tag; ?>>
<p class="lead"><?php echo $at( 'description' ); ?></p>
</div>
<div class="ob-sol stack-sm">
<div class="ob-sol-left">
<div class="ob-slist"><?php
foreach ( $steps as $row ) {
	$h = nexora_ph_ce_heading_tag( $row, 'html_tag', 'h3' );
	echo '<div class="ob-si"><span class="ob-si-n">' . nexora_ph_ce_text( $row, 'number', '' ) . '</span><div><span class="ob-si-k">' . nexora_ph_ce_text( $row, 'kicker', '' ) . '</span><' . $h . '>' . nexora_ph_ce_text( $row, 'title', '' ) . '</' . $h . '><p class="muted">' . str_replace( '&#039;', "'", nexora_ph_ce_text( $row, 'body', '' ) ) . '</p></div></div>';
}
?></div>
<a class="btn ob-btn-sq sheen"<?php echo nexora_ph_ob_link( $settings, 'btn_link', $d['btn_link'] ); ?>><?php echo nexora_ph_ce_text( $settings, 'btn_text', $d['btn_text'] ); ?> <svg class="btn-arr" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17L17 7"></path><path d="M8 7h9v9"></path></svg></a>
</div>
<div class="ob-loop la reveal"><div class="mid la-card"><div class="gridlines" style="background-image: linear-gradient(rgba(255,255,255,.045) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.045) 1px, transparent 1px)"></div>
<div class="ob-diag-top"><span class="ob-lab"><?php echo $at( 'plan_label' ); ?></span><span class="la-live"><i></i><?php echo $at( 'plan_live' ); ?></span></div>
<div class="la-stack"><span class="la-rail" aria-hidden="true"><i></i></span><div class="la-l l1"><?php echo $dot( 'target' ); ?><div class="la-body"><span class="la-k"><?php echo $at( 'l1_k' ); ?></span><div class="la-row"><span class="la-lg"><?php echo $at( 'l1_logo' ); ?></span><div class="la-t"><b><?php echo $at( 'l1_name' ); ?></b><small><?php echo $at( 'l1_meta' ); ?></small></div><span class="la-tier"><?php echo $at( 'l1_tier' ); ?></span></div><div class="la-fit"><span><?php echo $at( 'l1_fit_label' ); ?></span><div><?php echo $fit_i; ?></div><b><?php echo esc_html( $fit ); ?></b></div></div></div><div class="la-l l2"><?php echo $dot( 'users' ); ?><div class="la-body"><span class="la-k"><?php echo $at( 'l2_k' ); ?></span><div class="la-av"><?php echo $roles; ?></div><small class="la-sub"><?php echo $at( 'l2_sub' ); ?></small></div></div><div class="la-l l3"><?php echo $dot( 'chat' ); ?><div class="la-body"><span class="la-k"><?php echo $at( 'l3_k' ); ?></span><div class="la-msgs"><?php echo $msgs; ?></div></div></div><div class="la-l l4"><?php echo $dot( 'pulse' ); ?><div class="la-body"><span class="la-k"><?php echo $at( 'l4_k' ); ?></span><div class="la-meet"><span class="la-ok"><?php echo nexora_ph_ob_svg( 'calendar', 15, '#FFFFFF', '2.4' ); ?></span><div><b><?php echo $at( 'l4_title' ); ?></b><small><?php echo $at( 'l4_sub' ); ?></small></div></div></div></div></div>
</div></div>
</div>
</div>
</section>
