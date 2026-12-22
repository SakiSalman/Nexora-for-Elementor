<?php
/**
 * ABM Tech Stack, "Layered stack" template style (CM10 TECH).
 * Defaults reproduce dist/Content Marketing/goldens/cm-tech.html.
 *
 * @var array<string, mixed> $settings Widget settings.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
require_once __DIR__ . '/defaults-cm.php';

$d      = nexora_ph_abm_tech_cm_defaults();
$t      = static function ( $id ) use ( $settings, $d ) {
	return nexora_ph_ce_text( $settings, 'cmt_' . $id, $d[ $id ] );
};
$tag    = nexora_ph_ce_heading_tag( $settings, 'cmt_heading_tag', $d['heading_tag'] );
$layers = nexora_ph_ce_rows( $settings, 'cmt_layers', $d['layers'] );

$stack = '';
foreach ( $layers as $row ) {
	$chips = '';
	foreach ( nexora_ph_ce_lines( nexora_ph_ce_setting( $row, 'tools', '' ) ) as $line ) {
		$p      = nexora_ph_ob_parts( $line, array( '', '' ) );
		$src    = nexora_ph_ob_line_src( $p[1] );
		$chips .= '<span class="aw-chip">' . ( '' !== $src ? '<img src="' . $src . '" alt="' . esc_attr( $p[0] ) . '">' : '' ) . '<b>' . esc_html( $p[0] ) . '</b></span>';
	}
	$stack .= '<div class="aw-ly reveal"><div class="aw-lyh"><span class="aw-lyi">' . nexora_ph_ob_svg( nexora_ph_ce_setting( $row, 'icon', 'eye' ), 20, 'currentColor', '2.2' ) . '</span><div><span class="aw-k">' . nexora_ph_ce_text( $row, 'kicker', '' ) . '</span><b>' . nexora_ph_ce_text( $row, 'title', '' ) . '</b><small>' . nexora_ph_ce_text( $row, 'text', '' ) . '</small></div></div><div class="aw-lyt">' . $chips . '</div></div>';
}
?>
<!-- CM10 TECH -->
<section id="tech-stack" class="sec ivory cm-tech cm-lt">
<div class="wrap" style="position: relative; display: flex; flex-direction: column; gap: 52px">
<div class="aw-lhead reveal"><div class="head"><span class="tag" style="align-self: flex-start"><?php echo $t( 'eyebrow' ); ?></span><<?php echo $tag; ?> class="h2"><?php echo $t( 'heading' ); ?> <br class="h2br"><span class="grad-text"><?php echo $t( 'highlight' ); ?></span></<?php echo $tag; ?>></div><p class="lead"><?php echo $t( 'description' ); ?></p></div>
<div class="aw-stack"><span class="aw-sline" aria-hidden="true"><i></i></span><?php echo $stack; ?></div>
</div>
</section>
