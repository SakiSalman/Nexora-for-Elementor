<?php
/**
 * OB Hero logo strip (OB2 LOGOS / ABM2 LOGOS). Shared by every OB Hero template style.
 *
 * Expects $settings, $d (defaults), $t (text helper) and $logos / $bdg rows from the including template.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$star = '<svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l3 6.9 7.5.7-5.7 5 1.7 7.4L12 18.3 5.5 22l1.7-7.4-5.7-5 7.5-.7z" fill="#F15E22"></path></svg>';
?>
<!-- OB2 LOGOS -->
<section aria-label="Clients" class="logo-sec" style="position: relative; margin-top: -118px; z-index: 3">
<div class="wrap">
<div class="logo-pill stack-sm reveal">
<div style="display: flex; flex-direction: column; gap: 6px; padding-right: 26px; border-right: 1px solid rgba(11,22,32,.08)">
<div style="display: flex; align-items: center; gap: 12px">
<div style="display: flex"><span style="width: 30px; height: 30px; border-radius: 50%; border: 2px solid #FFFFFF; background: linear-gradient(135deg, #FF9D72, #F15E22)"></span><span style="width: 30px; height: 30px; border-radius: 50%; border: 2px solid #FFFFFF; margin-left: -9px; background: linear-gradient(135deg, #7CC2F0, #2374AC)"></span><span style="width: 30px; height: 30px; border-radius: 50%; border: 2px solid #FFFFFF; margin-left: -9px; background: linear-gradient(135deg, #DCE4EA, #8FA0AF)"></span><span style="width: 30px; height: 30px; border-radius: 50%; border: 2px solid #FFFFFF; margin-left: -9px; background: linear-gradient(135deg, #FFD7C4, #F5A77E)"></span></div>
<span style="display: flex; gap: 2px" aria-label="<?php echo nexora_ph_ce_attr( $settings, 'rating_aria', $d['rating_aria'] ); ?>"><?php echo str_repeat( $star, 5 ); ?></span>
</div>
<div style="display: flex; align-items: baseline; gap: 10px"><span class="grad-text" style="font-size: 46px; font-weight: 700; letter-spacing: -0.04em; line-height: 1.05"><?php echo $t( 'count' ); ?></span><span style="font-size: 14px; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; color: #3A4753"><?php echo $t( 'count_label' ); ?></span></div>
<span class="muted" style="font-size: 14.5px; line-height: 1.5"><?php echo $t( 'trust_text' ); ?></span>
</div>
<div class="mask-x"><div class="marquee pause" style="gap: 16px; align-items: center"><?php
foreach ( array( false, true ) as $copy ) {
	foreach ( $logos as $row ) {
		$src = nexora_ph_ob_src( nexora_ph_ce_setting( $row, 'image', '' ) );
		$alt = $copy ? '' : nexora_ph_ce_attr( $row, 'alt', '' );
		echo '<span class="logo-chip"' . ( $copy ? ' aria-hidden="true"' : '' ) . '><img class="logo-img" src="' . $src . '" alt="' . $alt . '"></span>';
	}
}
?></div></div>
<div style="grid-column: 1 / -1; display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 14px 22px; padding-top: 18px; border-top: 1px solid rgba(11,22,32,.07); font-size: 14px; color: #56626D"><span><?php echo $t( 'partner_text' ); ?> <strong style="color: #0B1620"><?php echo $t( 'partner_bold' ); ?></strong></span><span style="display: flex; align-items: center; gap: 14px"><?php
foreach ( $bdg as $row ) {
	echo '<img src="' . nexora_ph_ob_src( nexora_ph_ce_setting( $row, 'image', '' ) ) . '" alt="' . nexora_ph_ce_attr( $row, 'alt', '' ) . '" style="height: 28px; width: auto">';
}
?></span></div>
</div>
</div>
</section>
