<?php
/**
 * Default content for the OB Hero "Centered with tier cards" template style (ABM1 HERO).
 * The logo strip below it uses the shared OB Hero logo controls.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'nexora_ph_ob_hero_abm_defaults' ) ) {
	/**
	 * The design defaults.
	 *
	 * @return array<string, mixed>
	 */
	function nexora_ph_ob_hero_abm_defaults(): array {
		return array(
			'eyebrow'     => 'ABM Services',
			'line_1'      => 'Account Based Marketing Services',
			'line_2'      => 'Built for',
			'highlight'   => 'High-Value Accounts',
			'description' => 'How do you reach the accounts most likely to buy? We have the answer. Our account based marketing services find the right companies, engage key stakeholders, and create sales opportunities.',
			'tiers'       => array(
				array(
					'_id'    => 'abm_t0',
					'icon'   => 'target',
					'kicker' => 'Tier 1 · Strategic',
					'value'  => '25 accounts',
					'text'   => 'Deep research and 1:1 plays for the highest-value accounts.',
				),
				array(
					'_id'    => 'abm_t1',
					'icon'   => 'layers',
					'kicker' => 'Tier 2 · ABM Lite',
					'value'  => '90 accounts',
					'text'   => 'Focused clusters that share the same problems and priorities.',
				),
				array(
					'_id'    => 'abm_t2',
					'icon'   => 'globe',
					'kicker' => 'Tier 3 · Programmatic',
					'value'  => '300 accounts',
					'text'   => 'Relevant messaging at scale for a wider target list.',
				),
			),
		);
	}
}
