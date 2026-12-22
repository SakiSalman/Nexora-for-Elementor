<?php
/**
 * Default content for the OB Solution "Account plan card" template style (ABM4 SOLUTION).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'nexora_ph_ob_solution_abm_defaults' ) ) {
	/**
	 * The design defaults.
	 *
	 * @return array<string, mixed>
	 */
	function nexora_ph_ob_solution_abm_defaults(): array {
		return array(
			'heading_tag'  => 'h2',
			'eyebrow'      => 'The Solution',
			'heading'      => 'Build a better way to win',
			'highlight'    => 'high-value accounts',
			'description'  => 'We connect account selection, buying committee research, messaging, outreach, and CRM workflows to your go-to-market strategy. Every part works together to move the right accounts toward a real sales opportunity.',
			'steps'        => array(
				array(
					'_id'      => 'abm_s0',
					'number'   => '01',
					'kicker'   => 'Focus',
					'title'    => 'Focus on accounts that fit',
					'html_tag' => 'h3',
					'body'     => 'We use account fit, revenue potential, and buying signals to rank companies worth pursuing. Then we build a focused target account list around the strongest opportunities.',
				),
				array(
					'_id'      => 'abm_s1',
					'number'   => '02',
					'kicker'   => 'Reach',
					'title'    => 'Reach the full buying group',
					'html_tag' => 'h3',
					'body'     => 'We map the full buying committee, including champions, economic buyers, users, and technical evaluators. This gives each account more than one path into a sales conversation.',
				),
				array(
					'_id'      => 'abm_s2',
					'number'   => '03',
					'kicker'   => 'Relate',
					'title'    => 'Make every message relevant',
					'html_tag' => 'h3',
					'body'     => 'We create role-based messaging around each account’s priorities, buying stage, and business problems. Every touch feels specific, useful, and tied to the wider GTM strategy.',
				),
				array(
					'_id'      => 'abm_s3',
					'number'   => '04',
					'kicker'   => 'Act',
					'title'    => 'Turn engagement into action',
					'html_tag' => 'h3',
					'body'     => 'We connect account engagement to clear ownership, sales alerts, and timely follow-up. Each signal is captured, routed, and used to keep promising accounts moving toward a decision.',
				),
			),
			'plan_label'   => 'Account plan',
			'plan_live'    => 'Live',
			'l1_k'         => '01 · Focus',
			'l1_logo'      => 'NL',
			'l1_name'      => 'Northwind Logistics',
			'l1_meta'      => 'Logistics · 1,200 employees',
			'l1_tier'      => 'Tier 1',
			'l1_fit_label' => 'Fit score',
			'l1_fit'       => '92',
			'l2_k'         => '02 · Reach',
			'l2_roles'     => "CF | CFO | on\nVO | VP Ops | on\nIT | IT Lead | on\nOM | Users | on\nPR | Procure\nHF | Finance",
			'l2_sub'       => '4 of 6 roles engaged',
			'l3_k'         => '03 · Relate',
			'l3_msgs'      => "CFO | Cost per order as volume grows\nVP Ops | A 30-day rollout plan\nIT Lead | Fits the current stack",
			'l4_k'         => '04 · Act',
			'l4_title'     => 'Meeting booked with the CFO',
			'l4_sub'       => 'Thursday 10:00 · routed to Sarah, AE',
		);
	}
}
