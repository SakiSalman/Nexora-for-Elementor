<?php
/**
 * Default content for CM Personal Brand — design copy from the Content Marketing export (CM9 PERSONAL BRAND).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'nexora_ph_cm_brand_defaults' ) ) {
	/**
	 * The design defaults.
	 *
	 * @return array<string, mixed>
	 */
	function nexora_ph_cm_brand_defaults(): array {
		if ( ! function_exists( 'nexora_ph_ob_link_default' ) ) {
			require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
		}
		$item = static function ( $i, $title, $body ): array {
			return array(
				'_id'      => 'cm_b' . $i,
				'number'   => sprintf( '%02d', $i + 1 ),
				'title'    => $title,
				'html_tag' => 'h3',
				'body'     => $body,
			);
		};

		return array(
			'heading_tag'  => 'h2',
			'eyebrow'      => 'Personal Brand',
			'heading'      => 'How we build a stronger',
			'highlight'    => 'personal brand presence',
			'description'  => 'Your expertise already exists. We help turn your ideas, experience, and industry perspective into LinkedIn content that builds recognition and starts meaningful conversations.',
			'items'        => array(
				$item( 0, 'Lead with your perspective', 'Your opinions, lessons, and experience become content that shows how you think, instead of repeating common industry messages.' ),
				$item( 1, 'Turn insights into content', 'We transform market observations, customer questions, and professional experience into posts your audience wants to engage with.' ),
				$item( 2, 'Stay visible consistently', 'A steady content presence helps your audience recognize your expertise long before a direct sales conversation begins.' ),
				$item( 3, 'Extend every strong idea', 'One insight becomes LinkedIn content, newsletters, sales assets, and outreach support, instead of being used only once.' ),
			),
			'btn_text'     => 'Book A Call',
			'btn_link'     => nexora_ph_ob_link_default( 'https://tidycal.com/prospectshive/discovery-call' ),
			'avatar'       => 'YN',
			'name'         => 'Your Name',
			'role'         => 'Founder · Helping B2B teams grow pipeline',
			'badge'        => 'Example profile',
			'stats'        => "Followers | 12.4K | +38%\nMonthly impressions | 180K | +64%\nTarget account viewers | 64 | +21",
			'chart_label'  => 'Audience growth, last 6 months',
			'top_label'    => 'Top post this month',
			'top_text'     => '“We stopped chasing leads. Here is what we do instead.”',
			'top_stats'    => "2,941 reactions\n14 inbound DMs",
		);
	}
}
