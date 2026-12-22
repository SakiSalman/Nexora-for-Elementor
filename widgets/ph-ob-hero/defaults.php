<?php
/**
 * Default content for OB Hero — design copy from the Outbound Marketing export (OB1 HERO + OB2 LOGOS).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'nexora_ph_ob_hero_defaults' ) ) {
	/**
	 * The design defaults.
	 *
	 * @return array<string, mixed>
	 */
	function nexora_ph_ob_hero_defaults(): array {
		if ( ! function_exists( 'nexora_ph_ob_media' ) ) {
			require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
		}
		$img  = 'nexora_ph_ob_media';
		$icon = static function ( string $id, string $file ) use ( $img ): array {
			return array(
				'_id'   => $id,
				'image' => $img( $file ),
			);
		};

		return array(
			'heading_tag'  => 'h1',
			'eyebrow'      => 'Outbound Marketing Services',
			'line_1'       => 'Outbound Marketing',
			'line_2'       => 'Services Built Around',
			'line_3'       => 'Your',
			'highlight'    => 'GTM Strategy',
			'description'  => 'Getting replies but not enough qualified opportunities? We fix that. Our B2B outbound marketing services combine targeting, prospect research, email, LinkedIn outreach, and lead qualification. We build a stronger sales pipeline. Not dead-end meetings.',
			'btn1_text'    => 'Book A Call',
			'btn1_link'    => nexora_ph_ob_link_default( 'https://tidycal.com/prospectshive/discovery-call' ),
			'btn2_text'    => 'Ask A Quote',
			'btn2_link'    => nexora_ph_ob_link_default( '#contact', false ),
			'vis_aria'     => 'GTM tools connected into one outbound system',
			'outer_icons'  => array(
				$icon( 'ob_o0', 'tool-icon-r0-01.png' ),
				$icon( 'ob_o1', 'tool-icon-r0-03.png' ),
				$icon( 'ob_o2', 'tool-icon-r0-06.png' ),
				$icon( 'ob_o3', 'tool-icon-r0-07.png' ),
				$icon( 'ob_o4', 'tool-icon-r0-09.png' ),
				$icon( 'ob_o5', 'tool-icon-r1-01.png' ),
				$icon( 'ob_o6', 'tool-icon-r1-03.png' ),
				$icon( 'ob_o7', 'tool-icon-r1-06.png' ),
			),
			'inner_icons'  => array(
				$icon( 'ob_i0', 'tool-icon-ob-01.png' ),
				$icon( 'ob_i1', 'tool-icon-ob-02.png' ),
				$icon( 'ob_i2', 'tool-icon-r0-05.png' ),
				$icon( 'ob_i3', 'tool-icon-ob-03.png' ),
				$icon( 'ob_i4', 'tool-icon-r0-00.png' ),
				$icon( 'ob_i5', 'tool-icon-r1-02.png' ),
			),
			'core_image'   => $img( 'icon.png' ),
			'core_label'   => 'Unified GTM system',
			'float1_title' => 'Data synced',
			'float1_sub'   => 'Research to CRM, automatically',
			'float2_title' => 'Meeting booked',
			'float2_sub'   => 'Owner and next step set',
			'flow'         => array(
				array(
					'_id'   => 'ob_f0',
					'label' => 'Research',
					'icon'  => 'compass',
				),
				array(
					'_id'   => 'ob_f1',
					'label' => 'Outreach',
					'icon'  => 'send',
				),
				array(
					'_id'   => 'ob_f2',
					'label' => 'CRM',
					'icon'  => 'crm',
				),
				array(
					'_id'   => 'ob_f3',
					'label' => 'Reporting',
					'icon'  => 'chart',
				),
			),
			'rating_aria'  => 'Rated 5 out of 5',
			'count'        => '200+',
			'count_label'  => 'startups supported',
			'trust_text'   => 'B2B teams from around the world trust us to build their pipeline.',
			'logos'        => array(
				array(
					'_id'   => 'ob_l0',
					'image' => $img( 'logoc1.png' ),
					'alt'   => 'Createful Spaces',
				),
				array(
					'_id'   => 'ob_l1',
					'image' => $img( 'logoc2.png' ),
					'alt'   => 'Aerodei',
				),
				array(
					'_id'   => 'ob_l2',
					'image' => $img( 'logoc3.png' ),
					'alt'   => 'Simply Downsized',
				),
				array(
					'_id'   => 'ob_l3',
					'image' => $img( 'logoc4.png' ),
					'alt'   => 'Earnworthy',
				),
				array(
					'_id'   => 'ob_l4',
					'image' => $img( 'logoc5.png' ),
					'alt'   => 'Relativity',
				),
			),
			'partner_text' => 'Certified partner of',
			'partner_bold' => 'Instantly, HeyReach, GetSales, lemlist & Apollo',
			'badges'       => array(
				array(
					'_id'   => 'ob_b0',
					'image' => $img( 'badge-instantly.webp' ),
					'alt'   => 'Instantly certified partner',
				),
				array(
					'_id'   => 'ob_b1',
					'image' => $img( 'badge-getsales.webp' ),
					'alt'   => 'GetSales certified partner',
				),
				array(
					'_id'   => 'ob_b2',
					'image' => $img( 'badge-heyreach.webp' ),
					'alt'   => 'HeyReach certified partner',
				),
				array(
					'_id'   => 'ob_b3',
					'image' => $img( 'badge-lemlist.webp' ),
					'alt'   => 'lemlist certified partner',
				),
				array(
					'_id'   => 'ob_b4',
					'image' => $img( 'badge-apollo.webp' ),
					'alt'   => 'Apollo.io certified partner',
				),
			),
		);
	}
}
