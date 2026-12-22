<?php
/**
 * OB Hero markup with editable holes. Defaults reproduce widgets/ph-ob-hero/markup.html.
 *
 * @var array<string, mixed> $settings Widget settings from render.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
require_once __DIR__ . '/defaults.php';

$d     = nexora_ph_ob_hero_defaults();
$t     = static function ( $id ) use ( $settings, $d ) {
	return nexora_ph_ce_text( $settings, $id, $d[ $id ] );
};
$tag   = nexora_ph_ce_heading_tag( $settings, 'heading_tag', $d['heading_tag'] );
$outer = nexora_ph_ce_rows( $settings, 'outer_icons', $d['outer_icons'] );
$inner = nexora_ph_ce_rows( $settings, 'inner_icons', $d['inner_icons'] );
$flow  = nexora_ph_ce_rows( $settings, 'flow', $d['flow'] );
$logos = nexora_ph_ce_rows( $settings, 'logos', $d['logos'] );
$bdg   = nexora_ph_ce_rows( $settings, 'badges', $d['badges'] );

$ring = static function ( array $rows ): string {
	$n   = count( $rows );
	$out = '';
	foreach ( $rows as $i => $row ) {
		$angle = $n ? nexora_ph_ob_num( 360 / $n * $i, 0, 360 ) : '0';
		$src   = nexora_ph_ob_src( nexora_ph_ce_setting( $row, 'image', '' ) );
		$out  .= '<span class="hd-ic" style="--a: ' . $angle . 'deg"><span><img src="' . $src . '" alt=""></span></span>';
	}
	return $out;
};
?>
<!-- OB1 HERO -->
<section class="hero-sec hd" style="position: relative; overflow: hidden; padding: 150px 0 190px; min-height: clamp(780px, 100vh, 960px); display: flex; align-items: center; background: radial-gradient(760px 520px at 88% 8%, rgba(241,94,34,.26), transparent 60%), radial-gradient(820px 560px at 72% 70%, rgba(35,116,172,.26), transparent 62%), radial-gradient(700px 500px at 0% 0%, rgba(35,116,172,.18), transparent 60%), radial-gradient(640px 460px at 8% 95%, rgba(241,94,34,.16), transparent 60%), linear-gradient(135deg, #FFF3EC 0%, #FFFFFF 42%, #EAF3FB 100%)">
<div class="gridlines"></div>
<div class="wrap stack-sm" style="position: relative; display: grid; grid-template-columns: minmax(0, 1.05fr) minmax(0, 1fr); gap: 56px; align-items: center">
<div style="display: flex; flex-direction: column; gap: 26px; position: relative; z-index: 2">
<span class="tag" style="align-self: flex-start"><?php echo $t( 'eyebrow' ); ?></span>
<<?php echo $tag; ?> class="hx-h1"><span class="h1l"><?php echo $t( 'line_1' ); ?></span> <span class="h1l"><?php echo $t( 'line_2' ); ?></span> <span class="h1l"><?php echo $t( 'line_3' ); ?> <span class="grad-text"><?php echo $t( 'highlight' ); ?></span></span></<?php echo $tag; ?>>
<p class="lead" style="max-width: 600px; font-size: 19px"><?php echo $t( 'description' ); ?></p>
<div class="hx-btns"><a class="btn btn-primary sheen"<?php echo nexora_ph_ob_link( $settings, 'btn1_link', $d['btn1_link'] ); ?>><?php echo $t( 'btn1_text' ); ?> <svg class="btn-arr" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17L17 7"></path><path d="M8 7h9v9"></path></svg></a><a class="btn btn-white"<?php echo nexora_ph_ob_link( $settings, 'btn2_link', $d['btn2_link'] ); ?>><?php echo $t( 'btn2_text' ); ?></a></div>

</div>
<div class="hd-vis" aria-label="<?php echo nexora_ph_ce_attr( $settings, 'vis_aria', $d['vis_aria'] ); ?>" role="img">
<div class="hd-orbit">
<div class="hd-glow"></div>
<svg class="hd-svg" viewBox="0 0 400 400" aria-hidden="true"><circle cx="200" cy="200" r="182" class="r3"></circle><circle cx="200" cy="200" r="128" class="r2"></circle><circle cx="200" cy="200" r="74" class="r1"></circle></svg>
<div class="hd-ring outer"><?php echo $ring( $outer ); ?></div><div class="hd-ring inner"><?php echo $ring( $inner ); ?></div>
<div class="hd-core"><img src="<?php echo nexora_ph_ob_src( nexora_ph_ce_setting( $settings, 'core_image', $d['core_image'] ) ); ?>" alt=""><b><?php echo $t( 'core_label' ); ?></b></div>
</div>
<div class="glass float hd-float" style="left: -6%; top: 2%"><span class="icon" style="width: 32px; height: 32px; border-radius: 10px"><?php echo nexora_ph_ob_svg( 'database', 16, '#0B1620', '2.4' ); ?></span><span><strong><?php echo $t( 'float1_title' ); ?></strong><br><span class="muted" style="font-size: 12px"><?php echo $t( 'float1_sub' ); ?></span></span></div>
<div class="glass float2 hd-float" style="right: -6%; bottom: 14%"><span class="icon-b" style="width: 32px; height: 32px; border-radius: 10px"><?php echo nexora_ph_ob_svg( 'calendar', 16, '#1A5A87', '2.4' ); ?></span><span><strong><?php echo $t( 'float2_title' ); ?></strong><br><span class="muted" style="font-size: 12px"><?php echo $t( 'float2_sub' ); ?></span></span></div>
<div class="glass hd-flow"><?php
$steps = array();
foreach ( $flow as $row ) {
	$steps[] = '<span>' . nexora_ph_ob_svg( nexora_ph_ce_setting( $row, 'icon', 'compass' ), 14, '#C2410C', '2.4' ) . nexora_ph_ce_text( $row, 'label', '' ) . '</span>';
}
echo implode( '<i></i>', $steps );
?></div>
</div>
</div>
</section>
<?php include __DIR__ . '/logos.php'; ?>
