<?php
/**
 * OB Hero, "Content engine orbit" template style (CM1 HERO + the shared logo strip).
 * Defaults reproduce dist/Content Marketing/goldens/cm-hero.html.
 *
 * @var array<string, mixed> $settings Widget settings.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
require_once __DIR__ . '/defaults.php';
require_once __DIR__ . '/defaults-cm.php';

$d     = nexora_ph_ob_hero_defaults();
$c     = nexora_ph_ob_hero_cm_defaults();
$t     = static function ( $id ) use ( $settings, $d ) {
	return nexora_ph_ce_text( $settings, $id, $d[ $id ] );
};
$ct    = static function ( $id ) use ( $settings, $c ) {
	return nexora_ph_ce_text( $settings, 'cm_' . $id, $c[ $id ] );
};
$tag   = nexora_ph_ce_heading_tag( $settings, 'heading_tag', $d['heading_tag'] );
$fmts  = nexora_ph_ce_rows( $settings, 'cm_formats', $c['formats'] );
$logos = nexora_ph_ce_rows( $settings, 'logos', $d['logos'] );
$bdg   = nexora_ph_ce_rows( $settings, 'badges', $d['badges'] );

$stats = '';
foreach ( nexora_ph_ce_lines( nexora_ph_ce_setting( $settings, 'cm_stats', $c['stats'] ) ) as $line ) {
	$p      = nexora_ph_ob_parts( $line, array( '', '' ) );
	$stats .= '<div><b>' . esc_html( $p[0] ) . '</b><span>' . esc_html( $p[1] ) . '</span></div>';
}
$orbit = '';
$n     = count( $fmts );
foreach ( $fmts as $i => $row ) {
	$color  = preg_replace( '/[^a-z]/', '', (string) nexora_ph_ce_setting( $row, 'color', 'li' ) );
	$orbit .= '<span class="cm-o" style="--a: ' . nexora_ph_ob_num( $n ? 360 / $n * $i : 0, 0, 360 ) . 'deg"><span class="cm-oi c-' . $color . '"><span class="cm-ob">' . nexora_ph_ob_svg( nexora_ph_ce_setting( $row, 'icon', 'linkedin' ), 14, '#FFFFFF', '2.2' ) . '</span>' . nexora_ph_ce_text( $row, 'label', '' ) . '</span></span>';
}
?>
<!-- CM1 HERO -->
<section class="hero-sec aw-hero cm-hero"><div class="gridlines"></div><div class="aw-dots" aria-hidden="true"></div>
<div class="wrap aw-hgrid">
<div class="aw-hl"><span class="tag" style="align-self: flex-start"><?php echo $ct( 'eyebrow' ); ?></span>
<<?php echo $tag; ?> class="hx-h1"><span class="h1l"><?php echo $ct( 'line_1' ); ?></span> <span class="h1l"><?php echo $ct( 'line_2' ); ?></span> <span class="h1l"><span class="grad-text"><?php echo $ct( 'highlight' ); ?></span></span></<?php echo $tag; ?>>
<p class="lead"><?php echo $ct( 'description' ); ?></p><div class="hx-btns"><a class="btn btn-primary sheen"<?php echo nexora_ph_ob_link( $settings, 'btn1_link', $d['btn1_link'] ); ?>><?php echo $t( 'btn1_text' ); ?> <svg class="btn-arr" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17L17 7"></path><path d="M8 7h9v9"></path></svg></a><a class="btn btn-white"<?php echo nexora_ph_ob_link( $settings, 'btn2_link', $d['btn2_link'] ); ?>><?php echo $t( 'btn2_text' ); ?></a></div>
<div class="cm-hs"><?php echo $stats; ?></div>
</div>
<div class="cm-orb">
<div class="cm-ring r1"></div><div class="cm-ring r2"></div><div class="cm-ring r3"></div>
<svg class="cm-ospin" viewBox="0 0 540 540" aria-hidden="true"><defs><linearGradient id="cmog" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#2374AC"></stop><stop offset="1" stop-color="#F15E22"></stop></linearGradient></defs><circle cx="270" cy="270" r="214" fill="none" stroke="url(#cmog)" stroke-width="2" stroke-dasharray="4 12" stroke-linecap="round"></circle></svg>
<div class="cm-spin"><?php echo $orbit; ?></div>
<div class="cm-core cm-hub"><span class="cm-hlg"><img src="<?php echo nexora_ph_ob_src( nexora_ph_ce_setting( $settings, 'cm_core_image', $c['core_image'] ) ); ?>" alt="<?php echo nexora_ph_ce_attr( $settings, 'cm_core_alt', $c['core_alt'] ); ?>"></span><b><?php echo $ct( 'core_title' ); ?></b><small><?php echo $ct( 'core_text' ); ?></small></div>
</div>
</div>
</section>
<?php include __DIR__ . '/logos.php'; ?>
