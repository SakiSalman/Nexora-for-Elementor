<?php
/**
 * Default content for CM Solution — design copy from the Content Marketing export (CM4 SOLUTION).
 * Scene texts live in scene-fields.php (one control per text node of the sticky panel).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'nexora_ph_cm_solution_defaults' ) ) {
	/**
	 * The design defaults.
	 *
	 * @return array<string, mixed>
	 */
	function nexora_ph_cm_solution_defaults(): array {
		if ( ! function_exists( 'nexora_ph_ob_link_default' ) ) {
			require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
		}
		$step = static function ( $i, $icon, $k, $title, $body, $res ): array {
			return array(
				'_id'      => 'cm_x' . $i,
				'number'   => sprintf( '%02d', $i + 1 ),
				'icon'     => $icon,
				'kicker'   => $k,
				'title'    => $title,
				'html_tag' => 'h3',
				'body'     => $body,
				'result'   => $res,
			);
		};

		return array(
			'heading_tag' => 'h2',
			'eyebrow'     => 'The Solution',
			'heading'     => 'A content strategy built',
			'highlight'   => 'for business growth',
			'description' => 'Strong B2B content marketing needs more than regular posting. We connect buyer pain points, your expertise, and business goals, so every piece has a clear job in building trust, visibility, and pipeline.',
			'steps'       => array(
				$step( 0, 'target', 'Relevance', 'Align content with buyer pain points', 'We plan content around real challenges, priorities, and questions, so every message is relevant to the people you want to reach.', 'Topics your buyers care about' ),
				$step( 1, 'pen', 'Authority', 'Create content that builds trust', 'We turn your expertise into content that earns trust with prospects and positions you as the go-to expert in your market.', 'Trust before the first call' ),
				$step( 2, 'handshake', 'Pipeline', 'Connect content with sales goals', 'Your content supports sales and outbound, helping prospects understand your value before and after the first conversation.', 'Warmer sales conversations' ),
				$step( 3, 'eye', 'Visibility', 'Show up where prospects pay attention', 'We build visibility across LinkedIn, newsletters, email, and search, including AI answers, so buyers see your brand more often.', 'Found on LinkedIn, search and AI' ),
			),
			'btn_text'    => 'Book A Call',
			'btn_link'    => nexora_ph_ob_link_default( 'https://tidycal.com/prospectshive/discovery-call' ),
		);
	}
}
