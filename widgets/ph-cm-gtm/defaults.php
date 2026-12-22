<?php
/**
 * Default content for CM GTM Alignment — design copy from the Content Marketing export (CM6 GTM ALIGNMENT).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'nexora_ph_cm_gtm_defaults' ) ) {
	/**
	 * The design defaults.
	 *
	 * @return array<string, mixed>
	 */
	function nexora_ph_cm_gtm_defaults(): array {
		$card = static function ( $i, $icon, $k, $title, $text, $tag ): array {
			return array(
				'_id'      => 'cm_g' . $i,
				'icon'     => $icon,
				'number'   => sprintf( '%02d', $i + 1 ),
				'kicker'   => $k,
				'title'    => $title,
				'html_tag' => 'h3',
				'text'     => $text,
				'tags'     => $tag,
			);
		};
		$step = static function ( $i, $icon, $cv, $value, $label, $bar ): array {
			return array(
				'_id'        => 'cm_s' . $i,
				'icon'       => $icon,
				'conversion' => $cv,
				'value'      => $value,
				'label'      => $label,
				'bar'        => $bar,
			);
		};

		return array(
			'heading_tag' => 'h2',
			'eyebrow'     => 'GTM Alignment',
			'heading'     => 'How our content supports',
			'highlight'   => 'outbound and GTM',
			'description' => 'Content and outbound work better together. We plan content around the accounts your sales team targets, then use engagement to time and personalize every outreach.',
			'cards'       => array(
				$card( 0, 'linkedin', 'Social visibility', 'Build familiarity before outreach', 'Founder content on LinkedIn puts your expertise in front of target accounts, so prospects know your name before the first message.', "Founder insights on LinkedIn
Visible to target accounts" ),
				$card( 1, 'pulse', 'Engagement signals', 'Spot who is paying attention', 'We track likes, comments, profile views, and newsletter clicks from your ICP, then score them as buying signals.', "ICP engagement tracking
Signal scoring" ),
				$card( 2, 'send', 'Outbound support', 'Warm up every outreach', 'Outreach references the content each prospect engaged with, so messages feel relevant instead of cold.', "Content-led openers
Warm lead lists" ),
				$card( 3, 'trophy', 'Sales enablement', 'Give sales proof to share', 'Case studies, one-pagers, and posts help reps answer objections and move deals forward with confidence.', "Case studies
Objection content" ),
				$card( 4, 'mail', 'Nurture and follow-up', 'Stay top of mind until they are ready', 'Newsletters and helpful content keep not-ready prospects warm until the timing is right to buy.', "Newsletter nurture
Re-engagement" ),
			),
			'res_kicker'  => 'Example result',
			'res_title'   => 'What one LinkedIn post did in one week',
			'res_text'    => 'Content creates the signal. Outbound turns it into meetings.',
			'res_big'     => '4',
			'res_big_label' => "meetings booked\nfrom 1 post",
			'steps'       => array(
				$step( 0, 'linkedin', '', '1', 'Post published', '100' ),
				$step( 1, 'pulse', '', '312', 'ICP engagements', '100' ),
				$step( 2, 'users', '15%', '48', 'Warm leads', '62' ),
				$step( 3, 'chat', '23%', '11', 'Replies', '38' ),
				$step( 4, 'calendar', '36%', '4', 'Meetings booked', '22' ),
			),
		);
	}
}
