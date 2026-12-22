<?php
/**
 * CM Comparison Table markup with editable holes. Defaults reproduce dist/Content Marketing/goldens/cm-compare.html.
 *
 * Rows: "Label | cell | cell | ... | your cell". Cell codes: y = ✓, n = ✕, p = the "Partly" text; any other text prints as a partial note.
 *
 * @var array<string, mixed> $settings Widget settings.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
require_once __DIR__ . '/defaults.php';

$d      = nexora_ph_cm_compare_defaults();
$t      = static function ( $id ) use ( $settings, $d ) {
	return nexora_ph_ce_text( $settings, $id, $d[ $id ] );
};
$tag    = nexora_ph_ce_heading_tag( $settings, 'heading_tag', $d['heading_tag'] );
$cols   = nexora_ph_ce_lines( nexora_ph_ce_setting( $settings, 'columns', $d['columns'] ) );
$partly = (string) nexora_ph_ce_setting( $settings, 'partly', $d['partly'] );
$n      = count( $cols );
// The design grid has three comparison columns; any other count sets the grid inline.
$rs     = 3 === $n ? '' : ' style="grid-template-columns: minmax(0, 1.6fr) repeat(' . ( $n + 1 ) . ', minmax(0, 1fr))"';

$cell = static function ( $code ) use ( $partly ): string {
	$code = trim( (string) $code );
	$low  = strtolower( $code );
	if ( 'y' === $low || '✓' === $code ) {
		return '<span class="cx-y">✓</span>';
	}
	if ( 'n' === $low || '✕' === $code ) {
		return '<span class="cx-n">✕</span>';
	}
	if ( '' === $code ) {
		return '';
	}

	return '<span class="cx-p">' . esc_html( 'p' === $low ? $partly : $code ) . '</span>';
};

$table = '<div class="cx-r cx-hd"' . $rs . '><div></div>';
foreach ( $cols as $col ) {
	$table .= '<div class="">' . esc_html( $col ) . '</div>';
}
$badge  = (string) nexora_ph_ce_setting( $settings, 'us_badge', $d['us_badge'] );
$table .= '<div class="cx-us">' . ( '' !== trim( $badge ) ? '<span class="cx-badge">' . esc_html( $badge ) . '</span>' : '' ) . $t( 'us_name' ) . '</div></div>';
foreach ( nexora_ph_ce_lines( nexora_ph_ce_setting( $settings, 'rows', $d['rows'] ) ) as $line ) {
	$p      = array_map( 'trim', explode( '|', $line ) );
	$label  = array_shift( $p );
	$table .= '<div class="cx-r"' . $rs . '><div class="cx-l">' . esc_html( $label ) . '</div>';
	for ( $i = 0; $i < $n; $i++ ) {
		$table .= '<div class="">' . $cell( isset( $p[ $i ] ) ? $p[ $i ] : '' ) . '</div>';
	}
	$table .= '<div class="cx-us">' . $cell( isset( $p[ $n ] ) ? $p[ $n ] : 'y' ) . '</div></div>';
}
$btn = (string) nexora_ph_ce_setting( $settings, 'btn_text', $d['btn_text'] );
if ( '' !== trim( $btn ) ) {
	$table .= '<div class="cx-r cx-ft"' . $rs . '><div></div>' . str_repeat( '<div></div>', $n ) . '<div class="cx-us"><a class="btn btn-primary sheen"' . nexora_ph_ob_link( $settings, 'btn_link', $d['btn_link'] ) . '>' . esc_html( $btn ) . ' <svg class="btn-arr" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17L17 7"></path><path d="M8 7h9v9"></path></svg></a></div></div>';
}
?>
<!-- CM11 COMPARISON -->
<section class="sec cx-sec" style="background: #FFFFFF">
<div class="wrap" style="display: flex; flex-direction: column; gap: 44px">
<div class="head center reveal" style="max-width: 900px"><span class="tag"><?php echo $t( 'eyebrow' ); ?></span><<?php echo $tag; ?> class="h2"><?php echo $t( 'heading' ); ?> <br class="h2br"><span class="grad-text"><?php echo $t( 'highlight' ); ?></span></<?php echo $tag; ?>><p class="lead"><?php echo $t( 'description' ); ?></p></div>
<div class="cx-t reveal"><?php echo $table; ?></div>
</div>
</section>
