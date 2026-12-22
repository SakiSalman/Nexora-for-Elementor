<?php
/**
 * Default content for the CE Problem "Outbound health audit" template style.
 * Design copy from the Outbound Marketing export (OB3 PROBLEM).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'nexora_ph_ce_problem_ob_defaults' ) ) {
	/**
	 * The design defaults.
	 *
	 * @return array<string, mixed>
	 */
	function nexora_ph_ce_problem_ob_defaults(): array {
		return array(
			'heading_tag'  => 'h2',
			'eyebrow'      => 'The Problem',
			'heading'      => 'Why your outbound campaigns',
			'highlight'    => 'fail to build qualified pipeline',
			'description'  => 'More B2B outreach will not fix poor targeting. Vague messages still get ignored. Broken systems stop good accounts from moving forward.',
			'card_label'   => 'Example outbound health audit',
			'card_badge'   => 'Needs attention',
			'score'        => '38',
			'score_sub'    => 'out of 100',
			'score_fill'   => '38',
			'sum_key'      => 'Pipeline from outbound',
			'sum_status'   => 'Stalled',
			'sum_text'     => 'Plenty of activity, but the system behind it is losing good accounts at every step.',
			'spark_label'  => 'Qualified meetings, last 6 months',
			'gauges'       => "Sales-ready conversations | 3 of 20 calls | Too few | 15\nICP-fit prospects | 41% | Off target | 41\nPositive replies | 0.8% | Weak | 9\nConnected tools | 2 of 6 | Broken | 33",
			'footnote'     => 'Fix the system, and the same effort turns into qualified pipeline.',
			'rows'         => array(
				array(
					'_id'           => 'ob_p0',
					'problem_num'   => '01.',
					'problem_title' => 'Too few sales-ready conversations',
					'problem_body'  => 'Your calendar may be busy, but sales still have little value. Low-fit contacts take up time. Strong buying intent is often missing from the conversation.',
				),
				array(
					'_id'           => 'ob_p1',
					'problem_num'   => '02.',
					'problem_title' => 'Reaching the wrong prospects',
					'problem_body'  => 'Strong campaigns fail when they target the wrong accounts or contacts. Weak ICP research and inaccurate data waste budget. The right buyers never see a message built for their needs or priorities.',
				),
				array(
					'_id'           => 'ob_p2',
					'problem_num'   => '03.',
					'problem_title' => 'Unclear messaging, weak replies',
					'problem_body'  => 'Prospects ignore messages that feel generic or miss key priorities. When your value is unclear, reply rates fall. Conversations end before buyers understand why your solution deserves attention.',
				),
				array(
					'_id'           => 'ob_p3',
					'problem_num'   => '04.',
					'problem_title' => 'Disconnected outbound that does not scale',
					'problem_body'  => 'Manual research, scattered tools, and CRM gaps slow down your Go-to-Market (GTM) motion. Your team spends more time fixing workflows than running outreach, managing follow-ups, and building pipeline.',
				),
			),
		);
	}
}
