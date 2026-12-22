<?php
/**
 * OB Hero, "Centered with tier cards" template style (ABM1 HERO + the shared logo strip).
 * Defaults reproduce dist/ABM Services/goldens/abm-hero.html.
 *
 * @var array<string, mixed> $settings Widget settings.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
require_once __DIR__ . '/defaults.php';
require_once __DIR__ . '/defaults-abm.php';

$d     = nexora_ph_ob_hero_defaults();
$a     = nexora_ph_ob_hero_abm_defaults();
$t     = static function ( $id ) use ( $settings, $d ) {
	return nexora_ph_ce_text( $settings, $id, $d[ $id ] );
};
$at    = static function ( $id ) use ( $settings, $a ) {
	return nexora_ph_ce_text( $settings, 'abm_' . $id, $a[ $id ] );
};
$tag   = nexora_ph_ce_heading_tag( $settings, 'heading_tag', $d['heading_tag'] );
$tiers = nexora_ph_ce_rows( $settings, 'abm_tiers', $a['tiers'] );
$logos = nexora_ph_ce_rows( $settings, 'logos', $d['logos'] );
$bdg   = nexora_ph_ce_rows( $settings, 'badges', $d['badges'] );

$strip = '';
foreach ( $tiers as $i => $row ) {
	$strip .= '<div class="hd2-t t' . ( $i + 1 ) . '"><span class="hd2-ic">' . nexora_ph_ob_svg( nexora_ph_ce_setting( $row, 'icon', 'target' ), 20, 'currentColor', '2.2' ) . '</span><div><span class="hd2-k">' . nexora_ph_ce_text( $row, 'kicker', '' ) . '</span><b>' . nexora_ph_ce_text( $row, 'value', '' ) . '</b><p>' . nexora_ph_ce_text( $row, 'text', '' ) . '</p></div></div>';
}
?>
<!-- ABM1 HERO -->
<section class="hero-sec hd2" style="position: relative; overflow: hidden; padding: 150px 0 190px; min-height: clamp(780px, 100vh, 960px); display: flex; align-items: center; background: radial-gradient(760px 520px at 88% 8%, rgba(241,94,34,.26), transparent 60%), radial-gradient(820px 560px at 72% 70%, rgba(35,116,172,.26), transparent 62%), radial-gradient(700px 500px at 0% 0%, rgba(35,116,172,.18), transparent 60%), radial-gradient(640px 460px at 8% 95%, rgba(241,94,34,.16), transparent 60%), linear-gradient(135deg, #FFF3EC 0%, #FFFFFF 42%, #EAF3FB 100%)"><div class="gridlines"></div>
<div class="wrap" style="position: relative; display: flex; flex-direction: column; align-items: center; gap: 26px; text-align: center">
<span class="tag"><?php echo $at( 'eyebrow' ); ?></span>
<<?php echo $tag; ?> class="hx-h1 hd2-h1"><span class="h1l"><?php echo $at( 'line_1' ); ?></span> <span class="h1l"><?php echo $at( 'line_2' ); ?> <span class="grad-text"><?php echo $at( 'highlight' ); ?></span></span></<?php echo $tag; ?>>
<p class="lead" style="max-width: 740px; font-size: 19px"><?php echo $at( 'description' ); ?></p><div class="hx-btns"><a class="btn btn-primary sheen"<?php echo nexora_ph_ob_link( $settings, 'btn1_link', $d['btn1_link'] ); ?>><?php echo $t( 'btn1_text' ); ?> <svg class="btn-arr" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17L17 7"></path><path d="M8 7h9v9"></path></svg></a><a class="btn btn-white"<?php echo nexora_ph_ob_link( $settings, 'btn2_link', $d['btn2_link'] ); ?>><?php echo $t( 'btn2_text' ); ?></a></div>
<div class="hd2-strip"><?php echo $strip; ?></div>
</div></section>
<?php include __DIR__ . '/logos.php'; ?>
