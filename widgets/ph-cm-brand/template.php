<?php
/**
 * CM Personal Brand markup with editable holes. Defaults reproduce dist/Content Marketing/goldens/cm-brand.html.
 *
 * @var array<string, mixed> $settings Widget settings.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
require_once __DIR__ . '/defaults.php';

$d     = nexora_ph_cm_brand_defaults();
$t     = static function ( $id ) use ( $settings, $d ) {
	return nexora_ph_ce_text( $settings, $id, $d[ $id ] );
};
$lines = static function ( $id ) use ( $settings, $d ): array {
	return nexora_ph_ce_lines( nexora_ph_ce_setting( $settings, $id, $d[ $id ] ) );
};
$tag   = nexora_ph_ce_heading_tag( $settings, 'heading_tag', $d['heading_tag'] );
$items = nexora_ph_ce_rows( $settings, 'items', $d['items'] );

$stats = '';
foreach ( $lines( 'stats' ) as $line ) {
	$p      = nexora_ph_ob_parts( $line, array( '', '', '' ) );
	$stats .= '<div><small>' . esc_html( $p[0] ) . '</small><b>' . esc_html( $p[1] ) . '</b>' . ( '' !== $p[2] ? '<em>' . esc_html( $p[2] ) . '</em>' : '' ) . '</div>';
}
$top = '';
foreach ( $lines( 'top_stats' ) as $line ) {
	$top .= '<span>' . esc_html( $line ) . '</span>';
}
$list = '';
foreach ( $items as $row ) {
	$h     = nexora_ph_ce_heading_tag( $row, 'html_tag', 'h3' );
	$list .= '<div class="cm-pbi"><span class="aw-pn">' . nexora_ph_ce_text( $row, 'number', '' ) . '</span><div><' . $h . '>' . nexora_ph_ce_text( $row, 'title', '' ) . '</' . $h . '><p class="muted">' . nexora_ph_ce_text( $row, 'body', '' ) . '</p></div></div>';
}
$btn = (string) nexora_ph_ce_setting( $settings, 'btn_text', $d['btn_text'] );
?>
<!-- CM9 PERSONAL BRAND -->
<section class="sec cm-pb">
<div class="wrap cm-pbg">
<div class="cm-prof reveal">
<div class="cm-cover"></div>
<div class="cm-pi"><span class="cm-pav"><?php echo $t( 'avatar' ); ?></span><div><b><?php echo $t( 'name' ); ?></b><small><?php echo $t( 'role' ); ?></small></div><span class="cm-ex"><?php echo $t( 'badge' ); ?></span></div>
<div class="cm-ps"><?php echo $stats; ?></div>
<div class="cm-spk"><span><?php echo $t( 'chart_label' ); ?></span><svg viewBox="0 0 300 60" preserveAspectRatio="none" aria-hidden="true"><path d="M0 54 C30 52 50 48 80 44 C110 40 130 42 160 32 C190 22 220 24 250 14 C270 8 290 6 300 4 L300 60 L0 60 Z" fill="rgba(241,94,34,.12)"></path><path d="M0 54 C30 52 50 48 80 44 C110 40 130 42 160 32 C190 22 220 24 250 14 C270 8 290 6 300 4" fill="none" stroke="#F15E22" stroke-width="2.5" stroke-linecap="round" class="cm-spl"></path></svg></div>
<div class="cm-top"><span class="cm-tk"><?php echo $t( 'top_label' ); ?></span><p><?php echo $t( 'top_text' ); ?></p><div><?php echo $top; ?></div></div>
</div>
<div class="head reveal" style="gap: 18px">
<span class="tag" style="align-self: flex-start"><?php echo $t( 'eyebrow' ); ?></span>
<<?php echo $tag; ?> class="h2"><?php echo $t( 'heading' ); ?> <br class="h2br"><span class="grad-text"><?php echo $t( 'highlight' ); ?></span></<?php echo $tag; ?>>
<p class="lead"><?php echo $t( 'description' ); ?></p>
<div class="cm-pbl"><?php echo $list; ?></div>
<?php if ( '' !== trim( $btn ) ) : ?><a class="btn btn-primary sheen"<?php echo nexora_ph_ob_link( $settings, 'btn_link', $d['btn_link'] ); ?> style="align-self: flex-start"><?php echo esc_html( $btn ); ?> <svg class="btn-arr" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17L17 7"></path><path d="M8 7h9v9"></path></svg></a><?php endif; ?>

</div>
</div>
</section>
