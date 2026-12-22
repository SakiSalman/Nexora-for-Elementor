<?php
/**
 * Default content for CM Results — design copy from the Content Marketing export (CM8 RESULTS).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'nexora_ph_cm_results_defaults' ) ) {
	/**
	 * The design defaults.
	 *
	 * @return array<string, mixed>
	 */
	function nexora_ph_cm_results_defaults(): array {
		if ( ! function_exists( 'nexora_ph_ob_media' ) ) {
			require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
		}
		$case = static function ( $i, $av, $name, $meta, $growth, $growth_note, $stats, $points ): array {
			return array(
				'_id'         => 'cm_c' . $i,
				'avatar'      => $av,
				'name'        => $name,
				'meta'        => $meta,
				'growth'      => $growth,
				'growth_note' => $growth_note,
				'stats'       => $stats,
				'points'      => $points,
			);
		};

		return array(
			'heading_tag'  => 'h2',
			'eyebrow'      => 'Business Impact',
			'heading'      => 'Content that creates',
			'highlight'    => 'measurable business impact',
			'description'  => 'Consistent, expert-led content builds visibility, starts inbound conversations, and earns trust before sales calls begin. Here is what it has done for our clients.',
			'cases'        => array(
				$case( 0, 'BS', 'B2B SaaS CEO', 'Global', '+93.8%', 'vs prior year', "10M+ | Impressions\n200K+ | Followers", "Inbound-only led growth
Revenue up 25% within 6 months\nRecognised thought leader in SaaS" ),
				$case( 1, 'BF', 'B2B Fintech CEO', 'Fintech', '', '', "1M+ | Impressions\n6K+ | Followers", "Founder-led LinkedIn content
Authority in fintech\nInbound conversations" ),
				$case( 2, 'CE', 'Commercial entrepreneur', 'Europe', '+48.7%', 'vs prior year', "850K+ | Impressions\n17K+ | Followers", "Qualified leads up 16% in 3 months
5 high-value industry partnerships\nSpeaking opportunities secured" ),
			),
			'quote'        => 'Before Prospects Hive, we posted when we had time and hoped something would stick. Now there is a clear plan behind every post, my content has reached over 10 million people, and the conversations it starts are with the right buyers. Content and outbound finally work together, and our pipeline shows it.',
			'quote_image'  => nexora_ph_ob_media( 'cm-quote-netta.png' ),
			'quote_alt'    => 'Netta Jenkins, B2B SaaS CEO',
			'quote_name'   => 'Netta Jenkins',
			'quote_role'   => 'CEO, B2B SaaS company',
			'quote_stat'   => '10M+ impressions · 200K+ followers',
			'impacts'      => "eye | Visibility with target buyers\nchat | More inbound conversations\nshield | Trust before sales calls\nlayers | One idea, many channels",
		);
	}
}
