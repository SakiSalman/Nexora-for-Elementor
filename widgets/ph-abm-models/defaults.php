<?php
/**
 * Default content for ABM Models — design copy from the ABM Services export (ABM9 MODELS).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'nexora_ph_abm_models_defaults' ) ) {
	/**
	 * The design defaults.
	 *
	 * @return array<string, mixed>
	 */
	function nexora_ph_abm_models_defaults(): array {
		return array(
			'heading_tag' => 'h2',
			'eyebrow'     => 'ABM Models',
			'heading'     => 'Choose the right ABM',
			'highlight'   => 'model for your market',
			'card_label'  => 'Personalization vs reach',
			'card_badge'  => 'Pick by deal value',
			'axis_left'   => 'More personal',
			'axis_right'  => 'More accounts',
			'tiers'       => array(
				array(
					'_id'   => 'abm_p0',
					'key'   => '1:1',
					'title' => 'Strategic ABM',
					'sub'   => 'Deep research, tailored plays',
					'tag'   => 'High touch',
				),
				array(
					'_id'   => 'abm_p1',
					'key'   => '1:few',
					'title' => 'ABM Lite',
					'sub'   => 'Shared problems, focused clusters',
					'tag'   => 'Balanced',
				),
				array(
					'_id'   => 'abm_p2',
					'key'   => '1:many',
					'title' => 'Programmatic ABM',
					'sub'   => 'Shared messaging, automation',
					'tag'   => 'Scaled',
				),
			),
			'pilot_bold'  => 'Not sure yet?',
			'pilot_text'  => 'A 90-day pilot tests fit, messaging and sales response first.',
			'models'      => array(
				array(
					'_id'      => 'abm_d0',
					'icon'     => 'target',
					'title'    => 'Strategic ABM',
					'html_tag' => 'h3',
					'tag'      => '1:1',
					'body'     => 'Best for a small number of valuable accounts. We use deeper research and tailored outreach. This helps us engage complex buying groups with more relevance.',
					'note'     => '5 to 25 accounts',
				),
				array(
					'_id'      => 'abm_d1',
					'icon'     => 'layers',
					'title'    => 'ABM Lite',
					'html_tag' => 'h3',
					'tag'      => '1:few',
					'body'     => 'Best for groups of accounts with similar needs. We build focused campaigns around shared problems and priorities. You get personalization without starting from zero each time.',
					'note'     => '25 to 200 accounts',
				),
				array(
					'_id'      => 'abm_d2',
					'icon'     => 'globe',
					'title'    => 'Programmatic ABM',
					'html_tag' => 'h3',
					'tag'      => '1:many',
					'body'     => 'Best for reaching a larger account list. We use shared messaging, content, and automation to scale the campaign. Targeting still stays focused and relevant.',
					'note'     => '200+ accounts',
				),
				array(
					'_id'      => 'abm_d3',
					'icon'     => 'compass',
					'title'    => 'Start with an ABM pilot',
					'html_tag' => 'h3',
					'tag'      => 'Pilot',
					'body'     => 'Not ready to scale yet? We start with a smaller ABM pilot. It tests account fit, messaging, channels, and sales response before you commit more budget.',
					'note'     => '10 to 30 accounts, 90 days',
				),
			),
		);
	}
}
