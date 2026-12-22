<?php
/**
 * Default content for the OB Hero "Content engine orbit" template style (CM1 HERO, Content Marketing design).
 * The logo strip below it uses the shared OB Hero logo controls.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'nexora_ph_ob_hero_cm_defaults' ) ) {
	/**
	 * The design defaults.
	 *
	 * @return array<string, mixed>
	 */
	function nexora_ph_ob_hero_cm_defaults(): array {
		if ( ! function_exists( 'nexora_ph_ob_media' ) ) {
			require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
		}
		$fmt = static function ( $id, $label, $icon, $color ): array {
			return array(
				'_id'   => $id,
				'label' => $label,
				'icon'  => $icon,
				'color' => $color,
			);
		};

		return array(
			'eyebrow'     => 'B2B Content Marketing Services',
			'line_1'      => 'Strategic B2B Content',
			'line_2'      => 'That Generates',
			'highlight'   => 'Qualified Leads',
			'description' => 'Creating content but not getting enough leads? Prospects Hive builds B2B content around real buyer pain points, so your LinkedIn, newsletters, and website build visibility, attract inbound leads, and give outbound prospects more reasons to reply.',
			'stats'       => "1 idea | turned into 6 formats\n5 channels | LinkedIn, email, web, sales, outbound",
			'formats'     => array(
				$fmt( 'cm_f0', 'LinkedIn post', 'linkedin', 'li' ),
				$fmt( 'cm_f1', 'Carousel', 'layers', 'cr' ),
				$fmt( 'cm_f2', 'Newsletter', 'mail', 'nl' ),
				$fmt( 'cm_f3', 'SEO and AEO article', 'eye', 'bl' ),
				$fmt( 'cm_f4', 'Case study', 'trophy', 'cs' ),
				$fmt( 'cm_f5', 'Outbound opener', 'send', 'ob' ),
			),
			'core_image'  => nexora_ph_ob_media( 'icon.png' ),
			'core_alt'    => 'Prospects Hive',
			'core_title'  => 'Content engine',
			'core_text'   => 'One idea, six formats',
		);
	}
}
