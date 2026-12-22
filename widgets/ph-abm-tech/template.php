<?php
/**
 * ABM Tech Stack markup with editable holes. Defaults reproduce dist/ABM Services/goldens/abm-tech.html.
 *
 * @var array<string, mixed> $settings Widget settings.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
require_once __DIR__ . '/defaults.php';

$d      = nexora_ph_abm_tech_defaults();
$t      = static function ( $id ) use ( $settings, $d ) {
	return nexora_ph_ce_text( $settings, $id, $d[ $id ] );
};
$tag    = nexora_ph_ce_heading_tag( $settings, 'heading_tag', $d['heading_tag'] );
$stages = nexora_ph_ce_rows( $settings, 'stages', $d['stages'] );
$more   = nexora_ph_ce_rows( $settings, 'more', $d['more'] );

$flow = '';
foreach ( $stages as $i => $row ) {
	$tools = '';
	for ( $n = 1; $n <= 3; $n++ ) {
		$src = nexora_ph_ob_src( nexora_ph_ce_setting( $row, 'tool' . $n . '_image', '' ) );
		if ( '' === $src ) {
			continue;
		}
		$tools .= '<span><img src="' . $src . '" alt="' . nexora_ph_ce_attr( $row, 'tool' . $n . '_alt', '' ) . '"></span>';
	}
	$flow .= '<div class="ma-c c' . ( $i + 1 ) . '"><span class="ma-k">' . nexora_ph_ce_text( $row, 'kicker', '' ) . '</span><div class="tl3">' . $tools . '</div><span class="tl3-n">' . nexora_ph_ce_text( $row, 'names', '' ) . '</span><p>' . nexora_ph_ce_text( $row, 'text', '' ) . '</p><span class="ma-ic">' . nexora_ph_ob_svg( nexora_ph_ce_setting( $row, 'icon', 'compass' ), 15, 'currentColor', '2.2' ) . '</span></div>';
}
$icons = '';
foreach ( $more as $row ) {
	$src = nexora_ph_ob_src( nexora_ph_ce_setting( $row, 'image', '' ) );
	if ( '' !== $src ) {
		$icons .= '<span><img src="' . $src . '" alt=""></span>';
	}
}
?>
<!-- ABM8 TECH -->
<section class="sec ma-sec"><div class="gridlines" style="opacity: .7"></div><div class="wrap" style="position: relative; display: flex; flex-direction: column; gap: 44px">
<div class="ma-head reveal"><div class="head"><span class="tag blue" style="align-self: flex-start"><?php echo $t( 'eyebrow' ); ?></span><<?php echo $tag; ?> class="h2"><?php echo $t( 'heading' ); ?> <br class="h2br"><span class="grad-text"><?php echo $t( 'highlight' ); ?></span></<?php echo $tag; ?>></div><p class="lead"><?php echo $t( 'description' ); ?></p></div>
<div class="ma-flow"><span class="ma-line" aria-hidden="true"><i></i></span><?php echo $flow; ?><div class="ma-end"><span class="ma-end-ic"><?php echo nexora_ph_ob_svg( 'target', 22, '#FFFFFF', '2.2' ); ?></span><b><?php echo $t( 'end_title' ); ?></b><small><?php echo $t( 'end_text' ); ?></small></div></div>
<div class="ma-more"><span><?php echo $t( 'more_label' ); ?></span><div class="ma-icons"><?php echo $icons; ?></div></div>
</div></section>
