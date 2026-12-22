<?php
/**
 * PH Impact, "Brand protection tabs" template style. Defaults reproduce widgets/ph-ob-brand/markup.html.
 *
 * Server-rendered tabs and panes (all panes in the markup, first one on); nexora-ph-ob.js switches them.
 *
 * @var array<string, mixed> $settings Widget settings.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
require_once __DIR__ . '/defaults-ob.php';

// Template 3 (ABM expertise) reuses this renderer with its own control prefix and defaults.
$px   = isset( $ob_prefix ) ? (string) $ob_prefix : 'ob_';
$d    = isset( $ob_defaults ) && is_array( $ob_defaults ) ? $ob_defaults : nexora_ph_impact_ob_defaults();
$t    = static function ( $id ) use ( $settings, $d, $px ) {
	return nexora_ph_ce_text( $settings, $px . $id, $d[ $id ] );
};
$tag  = nexora_ph_ce_heading_tag( $settings, $px . 'heading_tag', $d['heading_tag'] );
$tabs = nexora_ph_ce_rows( $settings, $px . 'tabs', $d['tabs'] );
$n    = count( $tabs );

// Text node escape that keeps apostrophes as typed (they are safe in text).
$txt   = static function ( $value ): string {
	return str_replace( '&#039;', "'", esc_html( (string) $value ) );
};
$lines = static function ( $row, $id ): array {
	return nexora_ph_ce_lines( nexora_ph_ce_setting( $row, $id, '' ) );
};
// ABM design draws its check icons at 11px; Template 2 keeps the Outbound 12px.
$check_size = isset( $ob_check_size ) ? (int) $ob_check_size : 12;
$check      = nexora_ph_ob_svg( 'check', $check_size, 'currentColor', '3.2' );

$checks = static function ( array $items ) use ( $txt, $check ): string {
	$out = '';
	foreach ( $items as $line ) {
		$out .= '<span>' . $check . $txt( $line ) . '</span>';
	}
	return '<div class="ob-checks">' . $out . '</div>';
};

$visual = static function ( array $row ) use ( $txt, $lines, $check, $checks, $check_size ): string {
	$type = (string) nexora_ph_ce_setting( $row, 'vis_type', 'domain' );
	$out  = '';
	if ( 'list' === $type ) {
		$big = array();
		foreach ( $lines( $row, 'list_big' ) as $i => $line ) {
			$p     = nexora_ph_ob_parts( $line, array( '', '' ) );
			$big[] = '<div><b' . ( $i > 0 ? ' class="o"' : '' ) . '>' . $txt( $p[0] ) . '</b><small>' . $txt( $p[1] ) . '</small></div>';
		}
		$bars = '';
		foreach ( $lines( $row, 'list_bars' ) as $line ) {
			$p     = nexora_ph_ob_parts( $line, array( '', '0', '', 'g' ) );
			$color = in_array( $p[3], array( 'g', 'a', 'r' ), true ) ? $p[3] : 'g';
			$bars .= '<div class="ob-hb"><span class="l">' . $txt( $p[0] ) . '</span><div class="t"><span class="' . $color . '" style="width: ' . nexora_ph_ob_num( $p[1] ) . '%"></span></div><span class="n">' . $txt( $p[2] ) . '</span></div>';
		}
		$out = ( $big ? "\n" . '<div class="ob-big">' . implode( '', $big ) . '</div>' : '' ) . "\n" . '<div class="ob-hbars">' . $bars . '</div>';
		$list_checks = $lines( $row, 'list_checks' );
		if ( $list_checks ) {
			$out .= "\n" . $checks( $list_checks );
		}
	} elseif ( 'committee' === $type ) {
		$rows_html = '';
		foreach ( $lines( $row, 'tbl_rows' ) as $line ) {
			$p          = nexora_ph_ob_parts( $line, array( '', '', '', '', '' ) );
			$rows_html .= '<div class="ob-tr' . ( 'x' === strtolower( $p[4] ) ? ' x' : '' ) . '"><span class="av">' . $txt( $p[0] ) . '</span><div><b>' . $txt( $p[1] ) . '</b><small>' . $txt( $p[2] ) . '</small></div><span class="st">' . $txt( $p[3] ) . '</span></div>';
		}
		$out  = "\n" . '<div class="ob-tbl">' . $rows_html . '</div>';
		$note = (string) nexora_ph_ce_setting( $row, 'tbl_note', '' );
		if ( '' !== trim( $note ) ) {
			$out .= "\n" . '<div class="ob-note">' . nexora_ph_ob_svg( 'alert', 14, '#FFB08C', '2.2' ) . $txt( $note ) . '</div>';
		}
	} elseif ( 'revenue' === $type ) {
		$stats = '';
		foreach ( $lines( $row, 'rev_stats' ) as $line ) {
			$p      = nexora_ph_ob_parts( $line, array( '', '' ) );
			$stats .= '<div><b>' . $txt( $p[0] ) . '</b><small>' . $txt( $p[1] ) . '</small></div>';
		}
		$cols = '';
		foreach ( $lines( $row, 'rev_cols' ) as $line ) {
			$p     = nexora_ph_ob_parts( $line, array( '', '0' ) );
			$cols .= '<div><span style="height: ' . nexora_ph_ob_num( $p[1] ) . '%"></span><small>' . $txt( $p[0] ) . '</small></div>';
		}
		$out = "\n" . '<div class="ob-rstats">' . $stats . '</div>' . "\n" . '<div class="ob-cols">' . $cols . '</div>';
	} elseif ( 'owners' === $type ) {
		$seq = '';
		foreach ( $lines( $row, 'seq_rows' ) as $line ) {
			$p     = nexora_ph_ob_parts( $line, array( '', '', '', '', 'target' ) );
			$state = in_array( strtolower( $p[3] ), array( 'done', 'now' ), true ) ? ' ' . strtolower( $p[3] ) : '';
			$icon  = '' !== $p[4] ? $p[4] : 'target';
			$seq  .= '<div class="ob-sq' . $state . '"><span class="d">' . $txt( $p[0] ) . '</span><span class="c">' . nexora_ph_ob_svg( $icon, 15, 'currentColor', '2.2' ) . '</span><div><b>' . $txt( $p[1] ) . '</b><small>' . $txt( $p[2] ) . '</small></div></div>';
		}
		$out = "\n" . '<div class="ob-seq">' . $seq . '</div>';
	} elseif ( 'send' === $type ) {
		$boxes = '';
		foreach ( $lines( $row, 'send_boxes' ) as $line ) {
			$p      = nexora_ph_ob_parts( $line, array( '', '0', '', '', '' ) );
			$boxes .= '<div class="ob-mb"><span class="m">' . $txt( $p[0] ) . '</span><div class="t"><span style="width: ' . nexora_ph_ob_num( $p[1] ) . '%"></span></div><span class="n">' . $txt( $p[2] ) . '</span><span class="s' . ( 'w' === strtolower( $p[4] ) ? ' w' : '' ) . '">' . $txt( $p[3] ) . '</span></div>';
		}
		$lims = '';
		foreach ( $lines( $row, 'send_limits' ) as $line ) {
			$p     = nexora_ph_ob_parts( $line, array( '', '' ) );
			$lims .= '<div><b>' . $txt( $p[0] ) . '</b><small>' . $txt( $p[1] ) . '</small></div>';
		}
		$out = "\n" . '<div class="ob-mbs">' . $boxes . '</div>' . "\n" . '<div class="ob-lims">' . $lims . '</div>';
	} elseif ( 'message' === $type ) {
		$body = '';
		foreach ( $lines( $row, 'mail_body' ) as $line ) {
			$body .= '<p>' . str_replace( '&#039;', "'", nexora_ph_ce_mark( $line ) ) . '</p>';
		}
		$checks = '';
		foreach ( $lines( $row, 'mail_checks' ) as $line ) {
			$checks .= '<span>' . $check . $txt( $line ) . '</span>';
		}
		$out = "\n" . '<div class="ob-mail"><div class="ob-mail-h"><span>' . $txt( nexora_ph_ce_setting( $row, 'mail_meta', '' ) ) . '</span><span>' . $txt( nexora_ph_ce_setting( $row, 'mail_subject_label', 'Subject:' ) ) . ' <b>' . $txt( nexora_ph_ce_setting( $row, 'mail_subject', '' ) ) . '</b></span></div>' . "\n" . $body . '</div>' . "\n" . '<div class="ob-checks">' . $checks . '</div>';
	} elseif ( 'risk' === $type ) {
		$stats = '';
		foreach ( $lines( $row, 'risk_stats' ) as $line ) {
			$p      = nexora_ph_ob_parts( $line, array( '', '' ) );
			$stats .= '<div><b>' . $txt( $p[0] ) . '</b><small>' . $txt( $p[1] ) . '</small></div>';
		}
		$path = 'M0 84 L32 80 L64 86 L96 74 L128 78 L160 62 L192 70 L224 66 L256 74 L288 70 L320 72';
		$out  = "\n" . '<div class="ob-spark"><svg viewBox="0 0 320 110" preserveAspectRatio="none" aria-hidden="true"><line x1="0" y1="30" x2="320" y2="30" class="th"></line><path d="' . $path . '" class="ln"></path><path d="' . $path . ' L320 110 L0 110 Z" class="ar"></path></svg><span class="ob-th-l">' . $txt( nexora_ph_ce_setting( $row, 'risk_line', '' ) ) . '</span></div>' . "\n" . '<div class="ob-rstats">' . $stats . '</div>';
	} else {
		$recs = '';
		foreach ( $lines( $row, 'dom_records' ) as $line ) {
			$p     = nexora_ph_ob_parts( $line, array( '', '', 'Pass' ) );
			$recs .= '<div class="ob-rec"><span class="k">' . $txt( $p[0] ) . '</span><span class="v">' . $txt( $p[1] ) . '</span><span class="ob-pass">' . $check . $txt( $p[2] ) . '</span></div>';
		}
		$out = "\n" . '<div class="ob-dom"><b>' . $txt( nexora_ph_ce_setting( $row, 'dom_name', '' ) ) . '</b><small>' . $txt( nexora_ph_ce_setting( $row, 'dom_sub', '' ) ) . '</small></div>' . "\n" . '<div class="ob-recs">' . $recs . '</div>';
	}

	$icon = (string) nexora_ph_ce_setting( $row, 'vis_icon', 'check' );

	return '<div class="mid ob-pane-vis"><div class="ob-v"><div class="ob-v-top"><span class="ob-lab">' . $txt( nexora_ph_ce_setting( $row, 'vis_label', '' ) ) . '</span><span class="ob-ok">' . nexora_ph_ob_svg( $icon, 'check' === $icon ? $check_size : 12, 'currentColor', 'check' === $icon ? '3.2' : '2.6' ) . $txt( nexora_ph_ce_setting( $row, 'vis_status', '' ) ) . '</span></div>' . $out . '</div></div>';
};

$tab_html  = '';
$pane_html = '';
foreach ( $tabs as $i => $row ) {
	$icon       = (string) nexora_ph_ce_setting( $row, 'tab_icon', 'shield' );
	$on         = 0 === $i ? ' on' : '';
	$tab_html  .= '<button type="button" class="ob-tab' . $on . '" data-ob-tab="' . $i . '">' . nexora_ph_ob_svg( $icon, 16, 'currentColor', '2.2' ) . '<span>' . $txt( nexora_ph_ce_setting( $row, 'tab_label', '' ) ) . '</span></button>';
	$h          = nexora_ph_ce_heading_tag( $row, 'html_tag', 'h3' );
	$items      = '';
	foreach ( $lines( $row, 'bullets' ) as $line ) {
		$items .= '<li><span class="check">✓</span>' . $txt( $line ) . '</li>';
	}
	$pane_html .= '<div class="ob-pane' . $on . '" data-ob-pane="' . $i . '">' . $visual( $row ) . '<div class="ob-pane-txt"><span class="ob-pane-k">' . nexora_ph_ob_svg( $icon, 14, 'currentColor', '2.4' ) . sprintf( '%02d / %02d', $i + 1, $n ) . '</span><' . $h . '>' . $txt( nexora_ph_ce_setting( $row, 'title', '' ) ) . '</' . $h . '><p class="muted">' . $txt( nexora_ph_ce_setting( $row, 'body', '' ) ) . '</p><ul>' . $items . '</ul></div></div>';
}
?>
<!-- OB6 BRAND PROTECTION -->
<section class="sec ob-bp-sec" style="background: #FFFFFF">
<div class="wrap" style="display: flex; flex-direction: column; gap: 48px">
<div class="head reveal" style="max-width: 1000px"><span class="tag" style="align-self: flex-start"><?php echo $t( 'eyebrow' ); ?></span>
<<?php echo $tag; ?> class="h2"><?php echo $t( 'heading' ); ?> <br class="h2br"><span class="grad-text"><?php echo $t( 'highlight' ); ?></span></<?php echo $tag; ?>>
<p class="lead"><?php echo $t( 'description' ); ?></p>
</div>
<div class="ob-bp reveal" data-ob-tabs="">
<div class="ob-tabs" role="tablist" aria-label="<?php echo nexora_ph_ce_attr( $settings, $px . 'tabs_aria', $d['tabs_aria'] ); ?>"><?php echo $tab_html; ?></div>
<div class="ob-panes"><?php echo $pane_html; ?></div>
</div>
</div>
</section>
