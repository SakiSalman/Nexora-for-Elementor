<?php
/**
 * Default content for CM Comparison Table — design copy from the Content Marketing export (CM11 COMPARISON).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'nexora_ph_cm_compare_defaults' ) ) {
	/**
	 * The design defaults.
	 *
	 * @return array<string, mixed>
	 */
	function nexora_ph_cm_compare_defaults(): array {
		if ( ! function_exists( 'nexora_ph_ob_link_default' ) ) {
			require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
		}

		return array(
			'heading_tag' => 'h2',
			'eyebrow'     => 'Comparison',
			'heading'     => 'The smarter way to',
			'highlight'   => 'scale your content',
			'description' => 'Hire in-house, use freelancers, or work with a typical agency? Here is how a GTM-led content partner compares on what actually drives pipeline.',
			'columns'     => "In-house content hire\nFreelance writers\nTypical content agency",
			'us_name'     => 'Prospects Hive',
			'us_badge'    => 'Best fit',
			'rows'        => "Content strategy tied to pipeline | p | n | p | y\nLinkedIn, newsletter, SEO and AEO in one plan | p | n | p | y\nFounder voice and thought leadership | y | p | p | y\nEngagement turned into warm outbound leads | n | n | n | y\nConsistent output, every week | p | n | y | y\nLive in weeks, not months | n | y | p | y\nNo hiring, training, or managing | n | p | y | y\nReporting on conversations and pipeline | p | n | p | y",
			'partly'      => 'Partly',
			'btn_text'    => 'Book A Call',
			'btn_link'    => nexora_ph_ob_link_default( 'https://tidycal.com/prospectshive/discovery-call' ),
		);
	}
}
