<?php
/**
 * CE Problem, "Problem list + collage" template style (CM3 PROBLEM).
 * Defaults reproduce dist/Content Marketing/goldens/cm-problem.html.
 *
 * @var array<string, mixed> $settings Widget settings.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
require_once __DIR__ . '/defaults-cm.php';

$d    = nexora_ph_ce_problem_cm_defaults();
$t    = static function ( $id ) use ( $settings, $d ) {
	return nexora_ph_ce_text( $settings, 'cmp_' . $id, $d[ $id ] );
};
$ln   = static function ( $id ) use ( $settings, $d ): array {
	return nexora_ph_ce_lines( nexora_ph_ce_setting( $settings, 'cmp_' . $id, $d[ $id ] ) );
};
$tag  = nexora_ph_ce_heading_tag( $settings, 'cmp_heading_tag', $d['heading_tag'] );
$rows = nexora_ph_ce_rows( $settings, 'cmp_rows', $d['rows'] );
$svg  = static function ( $inner, $size, $stroke, $width ) {
	return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="' . $stroke . '" stroke-width="' . $width . '" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $inner . '</svg>';
};

$list = '';
foreach ( $rows as $row ) {
	$h     = nexora_ph_ce_heading_tag( $row, 'html_tag', 'h3' );
	$list .= '<div class="aw-pi reveal"><span class="aw-pn">' . nexora_ph_ce_text( $row, 'number', '' ) . '</span><div><' . $h . '>' . nexora_ph_ce_text( $row, 'title', '' ) . '</' . $h . '><p class="muted">' . nexora_ph_ce_text( $row, 'body', '' ) . '</p></div></div>';
}
$doc = '';
foreach ( $ln( 'doc_items' ) as $line ) {
	$p    = nexora_ph_ob_parts( $line, array( '', '' ) );
	$doc .= '<li' . ( 'x' === strtolower( $p[1] ) ? ' class="x"' : '' ) . '>' . esc_html( $p[0] ) . '</li>';
}
$chat = '';
foreach ( $ln( 'chat' ) as $line ) {
	$p     = nexora_ph_ob_parts( $line, array( '', '', '', '' ) );
	$chat .= '<div class="qb-m"><span class="cz-av ' . esc_attr( preg_replace( '/[^a-z]/', '', strtolower( $p[1] ) ) ) . '">' . esc_html( $p[0] ) . '</span><div><b>' . esc_html( $p[2] ) . '</b><p>' . esc_html( $p[3] ) . '</p></div></div>';
}
$eng   = $ln( 'post_stats' );
$last  = array_pop( $eng );
$stats = '';
foreach ( $eng as $s ) {
	$stats .= '<span>' . esc_html( $s ) . '</span>';
}
if ( null !== $last ) {
	$stats .= '<em>' . esc_html( $last ) . '</em>';
}
$answer = preg_replace( '/\[\[(.+?)\]\]/s', '<b>$1</b>', esc_html( (string) nexora_ph_ce_setting( $settings, 'cmp_ai_answer', $d['ai_answer'] ) ) );
?>
<!-- CM3 PROBLEM -->
<section class="sec aw-prob">
<div class="wrap" style="display: flex; flex-direction: column; gap: 56px">
<div class="head center reveal" style="max-width: 900px"><span class="tag"><?php echo $t( 'eyebrow' ); ?></span><p class="cx-hook">“<?php echo $t( 'hook_lead' ); ?> <span><?php echo $t( 'hook_emph' ); ?></span>”</p><<?php echo $tag; ?> class="h2"><?php echo $t( 'heading' ); ?> <br class="h2br"><span class="grad-text"><?php echo $t( 'highlight' ); ?></span></<?php echo $tag; ?>><p class="lead"><?php echo $t( 'description' ); ?></p></div>
<div class="aw-pgrid cxs-grid">
<div class="aw-plist"><?php echo $list; ?></div>
<div class="reveal cxs-vis"><div class="pq-pan qb"><div class="qb-doc"><span class="pq-mk">01</span><div class="qb-dh"><span class="qb-ic"><?php echo nexora_ph_ob_svg( nexora_ph_ce_setting( $settings, 'cmp_doc_icon', $d['doc_icon'] ), 14, '#FFFFFF', '2.2' ); ?></span><b><?php echo $t( 'doc_title' ); ?></b><em><?php echo $t( 'doc_badge' ); ?></em></div><ul><?php echo $doc; ?></ul><span class="qb-c"><?php echo $t( 'doc_note' ); ?></span></div><div class="qb-chat"><span class="pq-mk">03</span><?php echo $chat; ?><span class="qb-seen"><?php echo $t( 'chat_seen' ); ?></span></div><div class="qb-post"><span class="pq-mk">02</span><div class="pa-ph"><span class="cz-av "><?php echo $t( 'post_avatar' ); ?></span><div><b><?php echo $t( 'post_name' ); ?></b><small><?php echo $t( 'post_time' ); ?></small></div></div><p><?php echo $t( 'post_text' ); ?></p><div class="qb-eng"><?php echo $stats; ?></div></div><div class="qb-ai"><span class="pq-mk">04</span><small><?php echo nexora_ph_ob_svg( nexora_ph_ce_setting( $settings, 'cmp_ai_icon', $d['ai_icon'] ), 11, '#2374AC', '2.4' ); ?><?php echo $t( 'ai_label' ); ?></small><p class="q"><?php echo $t( 'ai_question' ); ?></p><p><?php echo $answer; ?></p><span class="qb-miss"><?php echo $svg( '<path d="M6 6l12 12M18 6L6 18"></path>', 10, '#FFFFFF', '3.4' ); ?><?php echo $t( 'ai_miss' ); ?></span></div></div></div>
</div>
</div>
</section>
