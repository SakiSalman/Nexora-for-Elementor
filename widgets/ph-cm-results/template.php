<?php
/**
 * CM Results markup with editable holes. Defaults reproduce dist/Content Marketing/goldens/cm-results.html.
 *
 * @var array<string, mixed> $settings Widget settings.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
require_once __DIR__ . '/defaults.php';

$d     = nexora_ph_cm_results_defaults();
$t     = static function ( $id ) use ( $settings, $d ) {
	return nexora_ph_ce_text( $settings, $id, $d[ $id ] );
};
$tag   = nexora_ph_ce_heading_tag( $settings, 'heading_tag', $d['heading_tag'] );
$cases = nexora_ph_ce_rows( $settings, 'cases', $d['cases'] );

$cards = '';
foreach ( $cases as $row ) {
	$growth = (string) nexora_ph_ce_setting( $row, 'growth', '' );
	$stats  = '';
	foreach ( nexora_ph_ce_lines( nexora_ph_ce_setting( $row, 'stats', '' ) ) as $line ) {
		$p      = nexora_ph_ob_parts( $line, array( '', '' ) );
		$stats .= '<div><b>' . esc_html( $p[0] ) . '</b><span>' . esc_html( $p[1] ) . '</span></div>';
	}
	$points = '';
	foreach ( nexora_ph_ce_lines( nexora_ph_ce_setting( $row, 'points', '' ) ) as $line ) {
		$points .= '<li>' . nexora_ph_ob_svg( 'check', 11, '#7FE0B0', '3' ) . esc_html( $line ) . '</li>';
	}
	$cards .= '<div class="cm-c reveal"><div class="cm-ch"><span class="cm-cav">' . nexora_ph_ce_text( $row, 'avatar', '' ) . '</span><div><b>' . nexora_ph_ce_text( $row, 'name', '' ) . '</b><small>' . nexora_ph_ce_text( $row, 'meta', '' ) . '</small></div>' . ( '' !== trim( $growth ) ? '<em>' . esc_html( $growth ) . '<small>' . nexora_ph_ce_text( $row, 'growth_note', '' ) . '</small></em>' : '' ) . '</div><div class="cm-cn">' . $stats . '</div><ul>' . $points . '</ul></div>';
}
$impacts = '';
foreach ( nexora_ph_ce_lines( nexora_ph_ce_setting( $settings, 'impacts', $d['impacts'] ) ) as $line ) {
	$p        = nexora_ph_ob_parts( $line, array( 'check', '' ) );
	$impacts .= '<div class="reveal"><span>' . nexora_ph_ob_svg( $p[0], 16, '#FFB08C', '2.2' ) . '</span>' . esc_html( $p[1] ) . '</div>';
}
$img = nexora_ph_ob_src( nexora_ph_ce_setting( $settings, 'quote_image', $d['quote_image'] ) );
?>
<!-- CM8 RESULTS -->
<section id="cases" class="sec ivory cm-res cm-lt">
<div class="wrap" style="display: flex; flex-direction: column; gap: 48px">
<div class="head center reveal" style="max-width: 900px"><span class="tag"><?php echo $t( 'eyebrow' ); ?></span><<?php echo $tag; ?> class="h2"><?php echo $t( 'heading' ); ?> <br class="h2br"><span class="grad-text"><?php echo $t( 'highlight' ); ?></span></<?php echo $tag; ?>><p class="lead"><?php echo $t( 'description' ); ?></p></div>
<div class="cm-cs"><?php echo $cards; ?></div>
<div class="cx-q reveal"><span class="cx-qm">“</span><div><p><?php echo $t( 'quote' ); ?></p><div class="cx-qa"><?php echo '' !== $img ? '<img class="cx-qp" src="' . $img . '" alt="' . nexora_ph_ce_attr( $settings, 'quote_alt', $d['quote_alt'] ) . '">' : ''; ?><div><b><?php echo $t( 'quote_name' ); ?></b><small><?php echo $t( 'quote_role' ); ?></small></div><em><?php echo $t( 'quote_stat' ); ?></em></div></div></div>
<div class="cm-im"><?php echo $impacts; ?></div>
</div>
</section>
