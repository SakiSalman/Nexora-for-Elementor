<?php
/**
 * Default content for OB Solution — design copy from the Outbound Marketing export (OB4 SOLUTION).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'nexora_ph_ob_solution_defaults' ) ) {
	/**
	 * The design defaults.
	 *
	 * @return array<string, mixed>
	 */
	function nexora_ph_ob_solution_defaults(): array {
		if ( ! function_exists( 'nexora_ph_ob_link_default' ) ) {
			require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
		}

		return array(
			'heading_tag' => 'h2',
			'eyebrow'     => 'The Solution',
			'heading'     => 'Outbound marketing strategies',
			'highlight'   => 'that reach and convert buyers',
			'description' => 'As your outbound marketing agency, we improve the full GTM motion. Better research, clearer messaging, stronger follow-up, and connected CRM workflows keep good accounts moving.',
			'steps'       => array(
				array(
					'_id'      => 'ob_s0',
					'number'   => '01',
					'kicker'   => 'Find',
					'title'    => 'Find the right prospects',
					'html_tag' => 'h3',
					'body'     => 'We combine ICP research, intent signals, and AI-assisted scoring to identify accounts worth pursuing. Your outreach starts with better-fit prospects and fewer wasted conversations.',
				),
				array(
					'_id'      => 'ob_s1',
					'number'   => '02',
					'kicker'   => 'Engage',
					'title'    => 'Make every message more relevant',
					'html_tag' => 'h3',
					'body'     => 'We turn buyer pain points into clear, relevant messages. Every email and LinkedIn touch has a clear reason behind it, adds context, earns attention, and gives prospects a reason to engage.',
				),
				array(
					'_id'      => 'ob_s2',
					'number'   => '03',
					'kicker'   => 'Meet',
					'title'    => 'Book meetings that move forward',
					'html_tag' => 'h3',
					'body'     => 'We track replies, buying signals, and follow-up timing to keep strong prospects moving. Qualified conversations reach sales with useful context, so the next step is easier to take.',
				),
				array(
					'_id'      => 'ob_s3',
					'number'   => '04',
					'kicker'   => 'Connect',
					'title'    => 'Build one connected GTM system',
					'html_tag' => 'h3',
					'body'     => 'We connect research, outreach, follow-ups, CRM activity, and reporting in one Go-to-Market (GTM) system. Every campaign stays visible, measurable, and easier to improve as you grow.',
				),
			),
			'btn_text'    => 'Book A Call',
			'btn_link'    => nexora_ph_ob_link_default( 'https://tidycal.com/prospectshive/discovery-call' ),
			'core_title'  => 'Connected GTM system',
			'core_text'   => 'Research, outreach, CRM and reporting in one loop',
			'nodes'       => array(
				array(
					'_id'   => 'ob_n0',
					'label' => 'Find',
					'icon'  => 'target',
				),
				array(
					'_id'   => 'ob_n1',
					'label' => 'Engage',
					'icon'  => 'chat',
				),
				array(
					'_id'   => 'ob_n2',
					'label' => 'Meet',
					'icon'  => 'calendar',
				),
				array(
					'_id'   => 'ob_n3',
					'label' => 'Connect',
					'icon'  => 'connect',
				),
			),
			'tags'        => "Better-fit accounts\nRelevant touches\nClear handoffs",
		);
	}
}
