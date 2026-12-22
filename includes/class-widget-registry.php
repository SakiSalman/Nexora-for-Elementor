<?php
/**
 * Canonical catalog of Nexora Elementor widgets.
 *
 * Add new widgets here only — bootstrap + settings read from this registry.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Nexora_Ele_Widget_Registry', false ) ) {

	/**
	 * Widget registry.
	 */
	final class Nexora_Ele_Widget_Registry {

		/**
		 * Cached definitions.
		 *
		 * @var array<string, array<string, mixed>>|null
		 */
		private static $widgets = null;

		/**
		 * All widget definitions keyed by id.
		 *
		 * @return array<string, array<string, mixed>>
		 */
		public static function all(): array {
			if ( null !== self::$widgets ) {
				return self::$widgets;
			}

			$definitions = [
				'ele-gtm-funnel' => [
					'id'              => 'ele-gtm-funnel',
					'title'           => __( 'ELE GTM Funnel', 'nexora-elementor' ),
					'description'     => __( 'GTM strategy process cards with an interactive sales funnel.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-gtm-funnel.php',
					'class'           => 'Nexora_GTM_Funnel_Widget',
					'default_enabled' => true,
					'styles'          => [
						[
							'handle'   => 'nexora-plus-jakarta-font',
							'src'      => 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap',
							'deps'     => [],
							'ver'      => null,
							'external' => true,
						],
						[
							'handle' => 'nexora-ele-gtm-funnel',
							'src'    => 'assets/css/nexora-ele-gtm-funnel.css',
							'deps'   => [ 'nexora-plus-jakarta-font' ],
							'ver'    => true,
						],
					],
					'scripts'         => [
						[
							'handle'    => 'nexora-ele-gtm-funnel',
							'src'       => 'assets/js/nexora-ele-gtm-funnel.js',
							'deps'      => [ 'jquery' ],
							'ver'       => true,
							'in_footer' => true,
						],
					],
				],
				'ele-timeline' => [
					'id'              => 'ele-timeline',
					'title'           => __( 'ELE Timeline', 'nexora-elementor' ),
					'description'     => __( 'Scroll-driven storytelling timeline with sticky image and progress track.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-timeline.php',
					'class'           => 'Nexora_Timeline_Widget',
					'default_enabled' => true,
					'styles'          => [
						[
							'handle'   => 'nexora-plus-jakarta-font',
							'src'      => 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap',
							'deps'     => [],
							'ver'      => null,
							'external' => true,
						],
						[
							'handle' => 'nexora-ele-timeline',
							'src'    => 'assets/css/nexora-ele-timeline.css',
							'deps'   => [ 'nexora-plus-jakarta-font' ],
							'ver'    => true,
						],
					],
					'scripts'         => [
						[
							'handle'    => 'nexora-ele-timeline',
							'src'       => 'assets/js/nexora-ele-timeline.js',
							'deps'      => [ 'jquery' ],
							'ver'       => true,
							'in_footer' => true,
						],
					],
				],
				'ele-ph-nav' => [
					'id'              => 'ele-ph-nav',
					'title'           => __( 'PH Nav', 'nexora-elementor' ),
					'description'     => __( 'Prospects Hive navigation with mega menu and mobile menu.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-nav.php',
					'class'           => 'Nexora_PH_Nav_Widget',
					'default_enabled' => true,
					'styles'          => [
					[
						'handle'   => 'nexora-ph-fonts',
						'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
						'deps'     => [],
						'ver'      => null,
						'external' => true,
					],
					[
						'handle' => 'nexora-ph-shared',
						'src'    => 'assets/css/nexora-ph-shared.css',
						'deps'   => [ 'nexora-ph-fonts' ],
						'ver'    => true,
					],
					[
						'handle' => 'nexora-ph-nav',
						'src'    => 'assets/css/nexora-ph-nav.css',
						'deps'   => [ 'nexora-ph-shared' ],
						'ver'    => true,
					],
					],
					'scripts'         => [
						[
							'handle'    => 'nexora-ph-runtime',
							'src'       => 'assets/js/nexora-ph-runtime.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
						[
							'handle'    => 'nexora-ph-nav',
							'src'       => 'assets/js/nexora-ph-nav.js',
							'deps'      => [ 'jquery', 'nexora-ph-runtime' ],
							'ver'       => true,
							'in_footer' => true,
						],
					],
				],
				'ele-ph-hero' => [
					'id'              => 'ele-ph-hero',
					'title'           => __( 'PH Hero', 'nexora-elementor' ),
					'description'     => __( 'Prospects Hive hero with rating, artwork, and logo strip.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-hero.php',
					'class'           => 'Nexora_PH_Hero_Widget',
					'default_enabled' => true,
					'styles'          => [
					[
						'handle'   => 'nexora-ph-fonts',
						'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
						'deps'     => [],
						'ver'      => null,
						'external' => true,
					],
					[
						'handle' => 'nexora-ph-shared',
						'src'    => 'assets/css/nexora-ph-shared.css',
						'deps'   => [ 'nexora-ph-fonts' ],
						'ver'    => true,
					],
					[
						'handle' => 'nexora-ph-hero',
						'src'    => 'assets/css/nexora-ph-hero.css',
						'deps'   => [ 'nexora-ph-shared' ],
						'ver'    => true,
					],
					],
					'scripts'         => [],
				],
				'ele-ph-video' => [
					'id'              => 'ele-ph-video',
					'title'           => __( 'PH Video', 'nexora-elementor' ),
					'description'     => __( 'Prospects Hive video section.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-video.php',
					'class'           => 'Nexora_PH_Video_Widget',
					'default_enabled' => true,
					'styles'          => [
					[
						'handle'   => 'nexora-ph-fonts',
						'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
						'deps'     => [],
						'ver'      => null,
						'external' => true,
					],
					[
						'handle' => 'nexora-ph-shared',
						'src'    => 'assets/css/nexora-ph-shared.css',
						'deps'   => [ 'nexora-ph-fonts' ],
						'ver'    => true,
					],
					[
						'handle' => 'nexora-ph-video',
						'src'    => 'assets/css/nexora-ph-video.css',
						'deps'   => [ 'nexora-ph-shared' ],
						'ver'    => true,
					],
					],
					'scripts'         => [
						[
							'handle'    => 'nexora-ph-video',
							'src'       => 'assets/js/nexora-ph-video.js',
							'deps'      => [ 'jquery' ],
							'ver'       => true,
							'in_footer' => true,
						],
					],
				],
				'ele-ph-expertise' => [
					'id'              => 'ele-ph-expertise',
					'title'           => __( 'PH Expertise', 'nexora-elementor' ),
					'description'     => __( 'Prospects Hive expertise cards.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-expertise.php',
					'class'           => 'Nexora_PH_Expertise_Widget',
					'default_enabled' => true,
					'styles'          => [
					[
						'handle'   => 'nexora-ph-fonts',
						'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
						'deps'     => [],
						'ver'      => null,
						'external' => true,
					],
					[
						'handle' => 'nexora-ph-shared',
						'src'    => 'assets/css/nexora-ph-shared.css',
						'deps'   => [ 'nexora-ph-fonts' ],
						'ver'    => true,
					],
					[
						'handle' => 'nexora-ph-expertise',
						'src'    => 'assets/css/nexora-ph-expertise.css',
						'deps'   => [ 'nexora-ph-shared' ],
						'ver'    => true,
					],
					],
					'scripts'         => [
						[
							'handle'    => 'nexora-ph-expertise',
							'src'       => 'assets/js/nexora-ph-expertise.js',
							'deps'      => [ 'jquery' ],
							'ver'       => true,
							'in_footer' => true,
						],
					],
				],
				'ele-ph-challenge' => [
					'id'              => 'ele-ph-challenge',
					'title'           => __( 'PH Challenge', 'nexora-elementor' ),
					'description'     => __( 'Prospects Hive challenge comparison.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-challenge.php',
					'class'           => 'Nexora_PH_Challenge_Widget',
					'default_enabled' => true,
					'styles'          => [
					[
						'handle'   => 'nexora-ph-fonts',
						'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
						'deps'     => [],
						'ver'      => null,
						'external' => true,
					],
					[
						'handle' => 'nexora-ph-shared',
						'src'    => 'assets/css/nexora-ph-shared.css',
						'deps'   => [ 'nexora-ph-fonts' ],
						'ver'    => true,
					],
					[
						'handle' => 'nexora-ph-challenge',
						'src'    => 'assets/css/nexora-ph-challenge.css',
						'deps'   => [ 'nexora-ph-shared' ],
						'ver'    => true,
					],
					],
					'scripts'         => [],
				],
				'ele-ph-solutions' => [
					'id'              => 'ele-ph-solutions',
					'title'           => __( 'PH Solutions', 'nexora-elementor' ),
					'description'     => __( 'Prospects Hive solutions section.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-solutions.php',
					'class'           => 'Nexora_PH_Solutions_Widget',
					'default_enabled' => true,
					'styles'          => [
					[
						'handle'   => 'nexora-ph-fonts',
						'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
						'deps'     => [],
						'ver'      => null,
						'external' => true,
					],
					[
						'handle' => 'nexora-ph-shared',
						'src'    => 'assets/css/nexora-ph-shared.css',
						'deps'   => [ 'nexora-ph-fonts' ],
						'ver'    => true,
					],
					[
						'handle' => 'nexora-ph-solutions',
						'src'    => 'assets/css/nexora-ph-solutions.css',
						'deps'   => [ 'nexora-ph-shared' ],
						'ver'    => true,
					],
					],
					'scripts'         => [],
				],
				'ele-ph-framework' => [
					'id'              => 'ele-ph-framework',
					'title'           => __( 'PH GTM Framework', 'nexora-elementor' ),
					'description'     => __( 'Prospects Hive GTM framework tabs.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-framework.php',
					'class'           => 'Nexora_PH_Framework_Widget',
					'default_enabled' => true,
					'styles'          => [
					[
						'handle'   => 'nexora-ph-fonts',
						'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
						'deps'     => [],
						'ver'      => null,
						'external' => true,
					],
					[
						'handle' => 'nexora-ph-shared',
						'src'    => 'assets/css/nexora-ph-shared.css',
						'deps'   => [ 'nexora-ph-fonts' ],
						'ver'    => true,
					],
					[
						'handle' => 'nexora-ph-framework',
						'src'    => 'assets/css/nexora-ph-framework.css',
						'deps'   => [ 'nexora-ph-shared' ],
						'ver'    => true,
					],
					],
					'scripts'         => [
						[
							'handle'    => 'nexora-ph-runtime',
							'src'       => 'assets/js/nexora-ph-runtime.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
						[
							'handle'    => 'nexora-ph-framework',
							'src'       => 'assets/js/nexora-ph-framework.js',
							'deps'      => [ 'jquery', 'nexora-ph-runtime' ],
							'ver'       => true,
							'in_footer' => true,
						],
					],
				],
				'ele-ph-process' => [
					'id'              => 'ele-ph-process',
					'title'           => __( 'PH Process', 'nexora-elementor' ),
					'description'     => __( 'Prospects Hive scroll process timeline.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-process.php',
					'class'           => 'Nexora_PH_Process_Widget',
					'default_enabled' => true,
					'styles'          => [
					[
						'handle'   => 'nexora-ph-fonts',
						'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
						'deps'     => [],
						'ver'      => null,
						'external' => true,
					],
					[
						'handle' => 'nexora-ph-shared',
						'src'    => 'assets/css/nexora-ph-shared.css',
						'deps'   => [ 'nexora-ph-fonts' ],
						'ver'    => true,
					],
					[
						'handle' => 'nexora-ph-process',
						'src'    => 'assets/css/nexora-ph-process.css',
						'deps'   => [ 'nexora-ph-shared' ],
						'ver'    => true,
					],
					],
					'scripts'         => [
						[
							'handle'    => 'nexora-ph-process',
							'src'       => 'assets/js/nexora-ph-process.js',
							'deps'      => [ 'jquery' ],
							'ver'       => true,
							'in_footer' => true,
						],
					],
				],
				'ele-ph-impact' => [
					'id'              => 'ele-ph-impact',
					'title'           => __( 'PH GTM Impact', 'nexora-elementor' ),
					'description'     => __( 'Prospects Hive GTM impact tabs.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-impact.php',
					'class'           => 'Nexora_PH_Impact_Widget',
					'default_enabled' => true,
					'styles'          => [
					[
						'handle'   => 'nexora-ph-fonts',
						'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
						'deps'     => [],
						'ver'      => null,
						'external' => true,
					],
					[
						'handle' => 'nexora-ph-shared',
						'src'    => 'assets/css/nexora-ph-shared.css',
						'deps'   => [ 'nexora-ph-fonts' ],
						'ver'    => true,
					],
					[
						'handle' => 'nexora-ph-impact',
						'src'    => 'assets/css/nexora-ph-impact.css',
						'deps'   => [ 'nexora-ph-shared' ],
						'ver'    => true,
					],
						[
							'handle' => 'nexora-ph-abm-expertise',
							'src'    => 'assets/css/nexora-ph-abm-expertise.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-ob-brand',
							'src'    => 'assets/css/nexora-ph-ob-brand.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-svc',
							'src'    => 'assets/css/nexora-ph-svc.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
					],
					'scripts'         => [
						[
							'handle'    => 'nexora-ph-runtime',
							'src'       => 'assets/js/nexora-ph-runtime.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
						[
							'handle'    => 'nexora-ph-impact',
							'src'       => 'assets/js/nexora-ph-impact.js',
							'deps'      => [ 'jquery', 'nexora-ph-runtime' ],
							'ver'       => true,
							'in_footer' => true,
						],
						[
							'handle'    => 'nexora-ph-ob',
							'src'       => 'assets/js/nexora-ph-ob.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
					],
				],
				'ele-ph-growth' => [
					'id'              => 'ele-ph-growth',
					'title'           => __( 'PH Growth System', 'nexora-elementor' ),
					'description'     => __( 'Prospects Hive growth system funnel.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-growth.php',
					'class'           => 'Nexora_PH_Growth_Widget',
					'default_enabled' => true,
					'styles'          => [
					[
						'handle'   => 'nexora-ph-fonts',
						'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
						'deps'     => [],
						'ver'      => null,
						'external' => true,
					],
					[
						'handle' => 'nexora-ph-shared',
						'src'    => 'assets/css/nexora-ph-shared.css',
						'deps'   => [ 'nexora-ph-fonts' ],
						'ver'    => true,
					],
					[
						'handle' => 'nexora-ph-growth',
						'src'    => 'assets/css/nexora-ph-growth.css',
						'deps'   => [ 'nexora-ph-shared' ],
						'ver'    => true,
					],
					],
					'scripts'         => [
						[
							'handle'    => 'nexora-ph-growth',
							'src'       => 'assets/js/nexora-ph-growth.js',
							'deps'      => [ 'jquery' ],
							'ver'       => true,
							'in_footer' => true,
						],
					],
				],
				'ele-ph-why' => [
					'id'              => 'ele-ph-why',
					'title'           => __( 'PH Why Choose', 'nexora-elementor' ),
					'description'     => __( 'Prospects Hive why choose section.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-why.php',
					'class'           => 'Nexora_PH_Why_Widget',
					'default_enabled' => true,
					'styles'          => [
					[
						'handle'   => 'nexora-ph-fonts',
						'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
						'deps'     => [],
						'ver'      => null,
						'external' => true,
					],
					[
						'handle' => 'nexora-ph-shared',
						'src'    => 'assets/css/nexora-ph-shared.css',
						'deps'   => [ 'nexora-ph-fonts' ],
						'ver'    => true,
					],
					[
						'handle' => 'nexora-ph-why',
						'src'    => 'assets/css/nexora-ph-why.css',
						'deps'   => [ 'nexora-ph-shared' ],
						'ver'    => true,
					],
					],
					'scripts'         => [],
				],
				'ele-ph-approach' => [
					'id'              => 'ele-ph-approach',
					'title'           => __( 'PH Approach', 'nexora-elementor' ),
					'description'     => __( 'Prospects Hive approach section.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-approach.php',
					'class'           => 'Nexora_PH_Approach_Widget',
					'default_enabled' => true,
					'styles'          => [
					[
						'handle'   => 'nexora-ph-fonts',
						'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
						'deps'     => [],
						'ver'      => null,
						'external' => true,
					],
					[
						'handle' => 'nexora-ph-shared',
						'src'    => 'assets/css/nexora-ph-shared.css',
						'deps'   => [ 'nexora-ph-fonts' ],
						'ver'    => true,
					],
					[
						'handle' => 'nexora-ph-approach',
						'src'    => 'assets/css/nexora-ph-approach.css',
						'deps'   => [ 'nexora-ph-shared' ],
						'ver'    => true,
					],
						[
							'handle' => 'nexora-ph-abm-approach',
							'src'    => 'assets/css/nexora-ph-abm-approach.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
					],
					'scripts'         => [],
				],
				'ele-ph-cases' => [
					'id'              => 'ele-ph-cases',
					'title'           => __( 'PH Case Studies', 'nexora-elementor' ),
					'description'     => __( 'Prospects Hive case study carousel.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-cases.php',
					'class'           => 'Nexora_PH_Cases_Widget',
					'default_enabled' => true,
					'styles'          => [
					[
						'handle'   => 'nexora-ph-fonts',
						'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
						'deps'     => [],
						'ver'      => null,
						'external' => true,
					],
					[
						'handle' => 'nexora-ph-shared',
						'src'    => 'assets/css/nexora-ph-shared.css',
						'deps'   => [ 'nexora-ph-fonts' ],
						'ver'    => true,
					],
					[
						'handle' => 'nexora-ph-cases',
						'src'    => 'assets/css/nexora-ph-cases.css',
						'deps'   => [ 'nexora-ph-shared' ],
						'ver'    => true,
					],
					],
					'scripts'         => [
						[
							'handle'    => 'nexora-ph-runtime',
							'src'       => 'assets/js/nexora-ph-runtime.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
						[
							'handle'    => 'nexora-ph-cases',
							'src'       => 'assets/js/nexora-ph-cases.js',
							'deps'      => [ 'jquery', 'nexora-ph-runtime' ],
							'ver'       => true,
							'in_footer' => true,
						],
					],
				],
				'ele-ph-industries' => [
					'id'              => 'ele-ph-industries',
					'title'           => __( 'PH Industries', 'nexora-elementor' ),
					'description'     => __( 'Prospects Hive industry tiles.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-industries.php',
					'class'           => 'Nexora_PH_Industries_Widget',
					'default_enabled' => true,
					'styles'          => [
					[
						'handle'   => 'nexora-ph-fonts',
						'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
						'deps'     => [],
						'ver'      => null,
						'external' => true,
					],
					[
						'handle' => 'nexora-ph-shared',
						'src'    => 'assets/css/nexora-ph-shared.css',
						'deps'   => [ 'nexora-ph-fonts' ],
						'ver'    => true,
					],
					[
						'handle' => 'nexora-ph-industries',
						'src'    => 'assets/css/nexora-ph-industries.css',
						'deps'   => [ 'nexora-ph-shared' ],
						'ver'    => true,
					],
					],
					'scripts'         => [
						[
							'handle'    => 'nexora-ph-runtime',
							'src'       => 'assets/js/nexora-ph-runtime.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
						[
							'handle'    => 'nexora-ph-industries',
							'src'       => 'assets/js/nexora-ph-industries.js',
							'deps'      => [ 'jquery', 'nexora-ph-runtime' ],
							'ver'       => true,
							'in_footer' => true,
						],
					],
				],
				'ele-ph-tech' => [
					'id'              => 'ele-ph-tech',
					'title'           => __( 'PH Tech Stack', 'nexora-elementor' ),
					'description'     => __( 'Prospects Hive tech stack marquee.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-tech.php',
					'class'           => 'Nexora_PH_Tech_Widget',
					'default_enabled' => true,
					'styles'          => [
					[
						'handle'   => 'nexora-ph-fonts',
						'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
						'deps'     => [],
						'ver'      => null,
						'external' => true,
					],
					[
						'handle' => 'nexora-ph-shared',
						'src'    => 'assets/css/nexora-ph-shared.css',
						'deps'   => [ 'nexora-ph-fonts' ],
						'ver'    => true,
					],
					[
						'handle' => 'nexora-ph-tech',
						'src'    => 'assets/css/nexora-ph-tech.css',
						'deps'   => [ 'nexora-ph-shared' ],
						'ver'    => true,
					],
					[
						'handle' => 'nexora-ph-tech-crm',
						'src'    => 'assets/css/nexora-ph-tech-crm.css',
						'deps'   => [ 'nexora-ph-tech' ],
						'ver'    => true,
					],
						[
							'handle' => 'nexora-ph-svc',
							'src'    => 'assets/css/nexora-ph-svc.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
					],
					'scripts'         => [],
				],
				'ele-ph-pricing' => [
					'id'              => 'ele-ph-pricing',
					'title'           => __( 'PH Pricing', 'nexora-elementor' ),
					'description'     => __( 'Prospects Hive pricing tabs.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-pricing.php',
					'class'           => 'Nexora_PH_Pricing_Widget',
					'default_enabled' => true,
					'styles'          => [
					[
						'handle'   => 'nexora-ph-fonts',
						'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
						'deps'     => [],
						'ver'      => null,
						'external' => true,
					],
					[
						'handle' => 'nexora-ph-shared',
						'src'    => 'assets/css/nexora-ph-shared.css',
						'deps'   => [ 'nexora-ph-fonts' ],
						'ver'    => true,
					],
					[
						'handle' => 'nexora-ph-pricing',
						'src'    => 'assets/css/nexora-ph-pricing.css',
						'deps'   => [ 'nexora-ph-shared' ],
						'ver'    => true,
					],
					],
					'scripts'         => [
						[
							'handle'    => 'nexora-ph-runtime',
							'src'       => 'assets/js/nexora-ph-runtime.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
						[
							'handle'    => 'nexora-ph-pricing',
							'src'       => 'assets/js/nexora-ph-pricing.js',
							'deps'      => [ 'jquery', 'nexora-ph-runtime' ],
							'ver'       => true,
							'in_footer' => true,
						],
					],
				],
				'ele-ph-stories' => [
					'id'              => 'ele-ph-stories',
					'title'           => __( 'PH Success Stories', 'nexora-elementor' ),
					'description'     => __( 'Prospects Hive testimonial carousel.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-stories.php',
					'class'           => 'Nexora_PH_Stories_Widget',
					'default_enabled' => true,
					'styles'          => [
					[
						'handle'   => 'nexora-ph-fonts',
						'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
						'deps'     => [],
						'ver'      => null,
						'external' => true,
					],
					[
						'handle' => 'nexora-ph-shared',
						'src'    => 'assets/css/nexora-ph-shared.css',
						'deps'   => [ 'nexora-ph-fonts' ],
						'ver'    => true,
					],
					[
						'handle' => 'nexora-ph-stories',
						'src'    => 'assets/css/nexora-ph-stories.css',
						'deps'   => [ 'nexora-ph-shared' ],
						'ver'    => true,
					],
						[
							'handle' => 'nexora-ph-svc',
							'src'    => 'assets/css/nexora-ph-svc.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
					],
					'scripts'         => [
						[
							'handle'    => 'nexora-ph-stories',
							'src'       => 'assets/js/nexora-ph-stories.js',
							'deps'      => [ 'jquery' ],
							'ver'       => true,
							'in_footer' => true,
						],
					],
				],
				'ele-ph-partners' => [
					'id'              => 'ele-ph-partners',
					'title'           => __( 'PH Partners', 'nexora-elementor' ),
					'description'     => __( 'Prospects Hive partner badges.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-partners.php',
					'class'           => 'Nexora_PH_Partners_Widget',
					'default_enabled' => true,
					'styles'          => [
					[
						'handle'   => 'nexora-ph-fonts',
						'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
						'deps'     => [],
						'ver'      => null,
						'external' => true,
					],
					[
						'handle' => 'nexora-ph-shared',
						'src'    => 'assets/css/nexora-ph-shared.css',
						'deps'   => [ 'nexora-ph-fonts' ],
						'ver'    => true,
					],
					[
						'handle' => 'nexora-ph-partners',
						'src'    => 'assets/css/nexora-ph-partners.css',
						'deps'   => [ 'nexora-ph-shared' ],
						'ver'    => true,
					],
						[
							'handle' => 'nexora-ph-abm-partners',
							'src'    => 'assets/css/nexora-ph-abm-partners.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
					],
					'scripts'         => [],
				],
				'ele-ph-faq' => [
					'id'              => 'ele-ph-faq',
					'title'           => __( 'PH FAQ', 'nexora-elementor' ),
					'description'     => __( 'Prospects Hive FAQ accordion.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-faq.php',
					'class'           => 'Nexora_PH_Faq_Widget',
					'default_enabled' => true,
					'styles'          => [
					[
						'handle'   => 'nexora-ph-fonts',
						'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
						'deps'     => [],
						'ver'      => null,
						'external' => true,
					],
					[
						'handle' => 'nexora-ph-shared',
						'src'    => 'assets/css/nexora-ph-shared.css',
						'deps'   => [ 'nexora-ph-fonts' ],
						'ver'    => true,
					],
					[
						'handle' => 'nexora-ph-faq',
						'src'    => 'assets/css/nexora-ph-faq.css',
						'deps'   => [ 'nexora-ph-shared' ],
						'ver'    => true,
					],
						[
							'handle' => 'nexora-ph-abm-faq',
							'src'    => 'assets/css/nexora-ph-abm-faq.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-svc',
							'src'    => 'assets/css/nexora-ph-svc.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
					],
					'scripts'         => [
						[
							'handle'    => 'nexora-ph-faq',
							'src'       => 'assets/js/nexora-ph-faq.js',
							'deps'      => [ 'jquery' ],
							'ver'       => true,
							'in_footer' => true,
						],
					],
				],
				'ele-ph-contact' => [
					'id'              => 'ele-ph-contact',
					'title'           => __( 'PH Contact', 'nexora-elementor' ),
					'description'     => __( 'Prospects Hive contact section.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-contact.php',
					'class'           => 'Nexora_PH_Contact_Widget',
					'default_enabled' => true,
					'styles'          => [
					[
						'handle'   => 'nexora-ph-fonts',
						'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
						'deps'     => [],
						'ver'      => null,
						'external' => true,
					],
					[
						'handle' => 'nexora-ph-shared',
						'src'    => 'assets/css/nexora-ph-shared.css',
						'deps'   => [ 'nexora-ph-fonts' ],
						'ver'    => true,
					],
					[
						'handle' => 'nexora-ph-contact',
						'src'    => 'assets/css/nexora-ph-contact.css',
						'deps'   => [ 'nexora-ph-shared' ],
						'ver'    => true,
					],
					],
					'scripts'         => [],
				],
				'ele-ph-insights' => [
					'id'              => 'ele-ph-insights',
					'title'           => __( 'PH Insights', 'nexora-elementor' ),
					'description'     => __( 'Prospects Hive insights section.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-insights.php',
					'class'           => 'Nexora_PH_Insights_Widget',
					'default_enabled' => true,
					'styles'          => [
					[
						'handle'   => 'nexora-ph-fonts',
						'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
						'deps'     => [],
						'ver'      => null,
						'external' => true,
					],
					[
						'handle' => 'nexora-ph-shared',
						'src'    => 'assets/css/nexora-ph-shared.css',
						'deps'   => [ 'nexora-ph-fonts' ],
						'ver'    => true,
					],
					[
						'handle' => 'nexora-ph-insights',
						'src'    => 'assets/css/nexora-ph-insights.css',
						'deps'   => [ 'nexora-ph-shared' ],
						'ver'    => true,
					],
					],
					'scripts'         => [],
				],
				'ele-ph-cta' => [
					'id'              => 'ele-ph-cta',
					'title'           => __( 'PH Final CTA', 'nexora-elementor' ),
					'description'     => __( 'Prospects Hive final call to action.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-cta.php',
					'class'           => 'Nexora_PH_Cta_Widget',
					'default_enabled' => true,
					'styles'          => [
					[
						'handle'   => 'nexora-ph-fonts',
						'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
						'deps'     => [],
						'ver'      => null,
						'external' => true,
					],
					[
						'handle' => 'nexora-ph-shared',
						'src'    => 'assets/css/nexora-ph-shared.css',
						'deps'   => [ 'nexora-ph-fonts' ],
						'ver'    => true,
					],
					[
						'handle' => 'nexora-ph-cta',
						'src'    => 'assets/css/nexora-ph-cta.css',
						'deps'   => [ 'nexora-ph-shared' ],
						'ver'    => true,
					],
						[
							'handle' => 'nexora-ph-abm-cta',
							'src'    => 'assets/css/nexora-ph-abm-cta.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-svc',
							'src'    => 'assets/css/nexora-ph-svc.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
					],
					'scripts'         => [],
				],
				'ele-ph-footer' => [
					'id'              => 'ele-ph-footer',
					'title'           => __( 'PH Footer', 'nexora-elementor' ),
					'description'     => __( 'Prospects Hive footer.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-footer.php',
					'class'           => 'Nexora_PH_Footer_Widget',
					'default_enabled' => true,
					'styles'          => [
					[
						'handle'   => 'nexora-ph-fonts',
						'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
						'deps'     => [],
						'ver'      => null,
						'external' => true,
					],
					[
						'handle' => 'nexora-ph-shared',
						'src'    => 'assets/css/nexora-ph-shared.css',
						'deps'   => [ 'nexora-ph-fonts' ],
						'ver'    => true,
					],
					[
						'handle' => 'nexora-ph-footer',
						'src'    => 'assets/css/nexora-ph-footer.css',
						'deps'   => [ 'nexora-ph-shared' ],
						'ver'    => true,
					],
					],
					'scripts'         => [],
				],
				'ele-ph-ce-hero' => [
					'id'              => 'ele-ph-ce-hero',
					'title'           => __( 'CE Hero', 'nexora-elementor' ),
					'description'     => __( 'Cold Email hero with campaign card and client logo strip.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-ce-hero.php',
					'class'           => 'Nexora_PH_CE_Hero_Widget',
					'default_enabled' => true,
					'styles'          => [
						[
							'handle'   => 'nexora-ph-fonts',
							'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
							'deps'     => [],
							'ver'      => null,
							'external' => true,
						],
						[
							'handle' => 'nexora-ph-shared',
							'src'    => 'assets/css/nexora-ph-shared.css',
							'deps'   => [ 'nexora-ph-fonts' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-ce-hero',
							'src'    => 'assets/css/nexora-ph-ce-hero.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
					],
					'scripts'         => [
						[
							'handle'    => 'nexora-ph-ce-anchors',
							'src'       => 'assets/js/nexora-ph-ce-anchors.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
					],
				],
				'ele-ph-ce-problem' => [
					'id'              => 'ele-ph-ce-problem',
					'title'           => __( 'CE Problem', 'nexora-elementor' ),
					'description'     => __( 'Cold Email problem: sticky leak card image and scrolling timeline.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-ce-problem.php',
					'class'           => 'Nexora_PH_CE_Problem_Widget',
					'default_enabled' => true,
					'styles'          => [
						[
							'handle'   => 'nexora-ph-fonts',
							'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
							'deps'     => [],
							'ver'      => null,
							'external' => true,
						],
						[
							'handle' => 'nexora-ph-shared',
							'src'    => 'assets/css/nexora-ph-shared.css',
							'deps'   => [ 'nexora-ph-fonts' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-ce-problem',
							'src'    => 'assets/css/nexora-ph-ce-problem.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-ob-problem',
							'src'    => 'assets/css/nexora-ph-ob-problem.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-cm-problem',
							'src'    => 'assets/css/nexora-ph-cm-problem.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-svc',
							'src'    => 'assets/css/nexora-ph-svc.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
					],
					'scripts'         => [
						[
							'handle'    => 'nexora-ph-ce-problem',
							'src'       => 'assets/js/nexora-ph-ce-problem.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
						[
							'handle'    => 'nexora-ph-ob',
							'src'       => 'assets/js/nexora-ph-ob.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
					],
				],
				'ele-ph-ce-solution' => [
					'id'              => 'ele-ph-ce-solution',
					'title'           => __( 'CE Solution', 'nexora-elementor' ),
					'description'     => __( 'Cold Email solution: sticky side title and stacked delivery cards.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-ce-solution.php',
					'class'           => 'Nexora_PH_CE_Solution_Widget',
					'default_enabled' => true,
					'styles'          => [
						[
							'handle'   => 'nexora-ph-fonts',
							'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
							'deps'     => [],
							'ver'      => null,
							'external' => true,
						],
						[
							'handle' => 'nexora-ph-shared',
							'src'    => 'assets/css/nexora-ph-shared.css',
							'deps'   => [ 'nexora-ph-fonts' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-ce-solution',
							'src'    => 'assets/css/nexora-ph-ce-solution.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
					],
					'scripts'         => [
						[
							'handle'    => 'nexora-ph-ce-solution',
							'src'       => 'assets/js/nexora-ph-ce-solution.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
					],
				],
				'ele-ph-ce-services' => [
					'id'              => 'ele-ph-ce-services',
					'title'           => __( 'CE Services', 'nexora-elementor' ),
					'description'     => __( 'Cold Email services bento grid with hover-highlight cards.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-ce-services.php',
					'class'           => 'Nexora_PH_CE_Services_Widget',
					'default_enabled' => true,
					'styles'          => [
						[
							'handle'   => 'nexora-ph-fonts',
							'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
							'deps'     => [],
							'ver'      => null,
							'external' => true,
						],
						[
							'handle' => 'nexora-ph-shared',
							'src'    => 'assets/css/nexora-ph-shared.css',
							'deps'   => [ 'nexora-ph-fonts' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-ce-services',
							'src'    => 'assets/css/nexora-ph-ce-services.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-svc',
							'src'    => 'assets/css/nexora-ph-svc.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
					],
					'scripts'         => [
						[
							'handle'    => 'nexora-ph-ce-hover',
							'src'       => 'assets/js/nexora-ph-ce-hover.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
					],
				],
				'ele-ph-ce-pipeline' => [
					'id'              => 'ele-ph-ce-pipeline',
					'title'           => __( 'CE Pipeline', 'nexora-elementor' ),
					'description'     => __( 'Cold Email B2B pipeline with animated stage progress.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-ce-pipeline.php',
					'class'           => 'Nexora_PH_CE_Pipeline_Widget',
					'default_enabled' => true,
					'styles'          => [
						[
							'handle'   => 'nexora-ph-fonts',
							'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
							'deps'     => [],
							'ver'      => null,
							'external' => true,
						],
						[
							'handle' => 'nexora-ph-shared',
							'src'    => 'assets/css/nexora-ph-shared.css',
							'deps'   => [ 'nexora-ph-fonts' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-ce-pipeline',
							'src'    => 'assets/css/nexora-ph-ce-pipeline.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
					],
					'scripts'         => [
						[
							'handle'    => 'nexora-ph-runtime',
							'src'       => 'assets/js/nexora-ph-runtime.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
						[
							'handle'    => 'nexora-ph-ce-pipeline',
							'src'       => 'assets/js/nexora-ph-ce-pipeline.js',
							'deps'      => [ 'jquery', 'nexora-ph-runtime' ],
							'ver'       => true,
							'in_footer' => true,
						],
					],
				],
				'ele-ph-ce-process' => [
					'id'              => 'ele-ph-ce-process',
					'title'           => __( 'CE Process', 'nexora-elementor' ),
					'description'     => __( 'Cold Email process: sticky stacked step cards with visuals.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-ce-process.php',
					'class'           => 'Nexora_PH_CE_Process_Widget',
					'default_enabled' => true,
					'styles'          => [
						[
							'handle'   => 'nexora-ph-fonts',
							'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
							'deps'     => [],
							'ver'      => null,
							'external' => true,
						],
						[
							'handle' => 'nexora-ph-shared',
							'src'    => 'assets/css/nexora-ph-shared.css',
							'deps'   => [ 'nexora-ph-fonts' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-ce-process',
							'src'    => 'assets/css/nexora-ph-ce-process.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-abm-process',
							'src'    => 'assets/css/nexora-ph-abm-process.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-cm-process',
							'src'    => 'assets/css/nexora-ph-cm-process.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-svc',
							'src'    => 'assets/css/nexora-ph-svc.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
					],
					'scripts'         => [],
				],
				'ele-ph-ce-outlook' => [
					'id'              => 'ele-ph-ce-outlook',
					'title'           => __( 'CE Outlook', 'nexora-elementor' ),
					'description'     => __( 'Cold Email 90-day outlook growth chart.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-ce-outlook.php',
					'class'           => 'Nexora_PH_CE_Outlook_Widget',
					'default_enabled' => true,
					'styles'          => [
						[
							'handle'   => 'nexora-ph-fonts',
							'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
							'deps'     => [],
							'ver'      => null,
							'external' => true,
						],
						[
							'handle' => 'nexora-ph-shared',
							'src'    => 'assets/css/nexora-ph-shared.css',
							'deps'   => [ 'nexora-ph-fonts' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-ce-outlook',
							'src'    => 'assets/css/nexora-ph-ce-outlook.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
					],
					'scripts'         => [],
				],
				'ele-ph-ce-why' => [
					'id'              => 'ele-ph-ce-why',
					'title'           => __( 'CE Why', 'nexora-elementor' ),
					'description'     => __( 'Cold Email reasons to choose us with hover-highlight cards.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-ce-why.php',
					'class'           => 'Nexora_PH_CE_Why_Widget',
					'default_enabled' => true,
					'styles'          => [
						[
							'handle'   => 'nexora-ph-fonts',
							'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
							'deps'     => [],
							'ver'      => null,
							'external' => true,
						],
						[
							'handle' => 'nexora-ph-shared',
							'src'    => 'assets/css/nexora-ph-shared.css',
							'deps'   => [ 'nexora-ph-fonts' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-ce-why',
							'src'    => 'assets/css/nexora-ph-ce-why.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-abm-why',
							'src'    => 'assets/css/nexora-ph-abm-why.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-svc',
							'src'    => 'assets/css/nexora-ph-svc.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
					],
					'scripts'         => [
						[
							'handle'    => 'nexora-ph-ce-hover',
							'src'       => 'assets/js/nexora-ph-ce-hover.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
					],
				],
				'ele-ph-ce-signal' => [
					'id'              => 'ele-ph-ce-signal',
					'title'           => __( 'CE Signal', 'nexora-elementor' ),
					'description'     => __( 'Cold Email signal-based message showcase.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-ce-signal.php',
					'class'           => 'Nexora_PH_CE_Signal_Widget',
					'default_enabled' => true,
					'styles'          => [
						[
							'handle'   => 'nexora-ph-fonts',
							'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
							'deps'     => [],
							'ver'      => null,
							'external' => true,
						],
						[
							'handle' => 'nexora-ph-shared',
							'src'    => 'assets/css/nexora-ph-shared.css',
							'deps'   => [ 'nexora-ph-fonts' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-ce-signal',
							'src'    => 'assets/css/nexora-ph-ce-signal.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
					],
					'scripts'         => [],
				],
				'ele-ph-li-signal' => [
					'id'              => 'ele-ph-li-signal',
					'title'           => __( 'LI Signal', 'nexora-elementor' ),
					'description'     => __( 'LinkedIn signal-based outreach radar.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-li-signal.php',
					'class'           => 'Nexora_PH_LI_Signal_Widget',
					'default_enabled' => true,
					'styles'          => [
						[
							'handle'   => 'nexora-ph-fonts',
							'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
							'deps'     => [],
							'ver'      => null,
							'external' => true,
						],
						[
							'handle' => 'nexora-ph-shared',
							'src'    => 'assets/css/nexora-ph-shared.css',
							'deps'   => [ 'nexora-ph-fonts' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-li-signal',
							'src'    => 'assets/css/nexora-ph-li-signal.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-svc',
							'src'    => 'assets/css/nexora-ph-svc.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
					],
					'scripts'         => [
						[
							'handle'    => 'nexora-ph-li-signal',
							'src'       => 'assets/js/nexora-ph-li-signal.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
					],
				],
				'ele-ph-em-flow' => [
					'id'              => 'ele-ph-em-flow',
					'title'           => __( 'Email Automation Flow', 'nexora-elementor' ),
					'description'     => __( 'Email automation workflow canvas with branches and results.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-em-flow.php',
					'class'           => 'Nexora_PH_Em_Flow_Widget',
					'default_enabled' => true,
					'styles'          => [
						[
							'handle'   => 'nexora-ph-fonts',
							'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
							'deps'     => [],
							'ver'      => null,
							'external' => true,
						],
						[
							'handle' => 'nexora-ph-shared',
							'src'    => 'assets/css/nexora-ph-shared.css',
							'deps'   => [ 'nexora-ph-fonts' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-svc',
							'src'    => 'assets/css/nexora-ph-svc.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
					],
					'scripts'         => [],
				],
				'ele-ph-em-list' => [
					'id'              => 'ele-ph-em-list',
					'title'           => __( 'Email List Growth', 'nexora-elementor' ),
					'description'     => __( 'Four list-growth cards, each with a mini chart.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-em-list.php',
					'class'           => 'Nexora_PH_Em_List_Widget',
					'default_enabled' => true,
					'styles'          => [
						[
							'handle'   => 'nexora-ph-fonts',
							'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
							'deps'     => [],
							'ver'      => null,
							'external' => true,
						],
						[
							'handle' => 'nexora-ph-shared',
							'src'    => 'assets/css/nexora-ph-shared.css',
							'deps'   => [ 'nexora-ph-fonts' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-svc',
							'src'    => 'assets/css/nexora-ph-svc.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
					],
					'scripts'         => [],
				],
				'ele-ph-at-hub' => [
					'id'              => 'ele-ph-at-hub',
					'title'           => __( 'Attio GTM Hub', 'nexora-elementor' ),
					'description'     => __( 'Hub-and-spoke diagram with the CRM at the centre of the GTM system.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-at-hub.php',
					'class'           => 'Nexora_PH_At_Hub_Widget',
					'default_enabled' => true,
					'styles'          => [
						[
							'handle'   => 'nexora-ph-fonts',
							'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
							'deps'     => [],
							'ver'      => null,
							'external' => true,
						],
						[
							'handle' => 'nexora-ph-shared',
							'src'    => 'assets/css/nexora-ph-shared.css',
							'deps'   => [ 'nexora-ph-fonts' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-svc',
							'src'    => 'assets/css/nexora-ph-svc.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
					],
					'scripts'         => [],
				],
				'ele-ph-crm-tabs' => [
					'id'              => 'ele-ph-crm-tabs',
					'title'           => __( 'CRM Solution Tabs', 'nexora-elementor' ),
					'description'     => __( 'Four tabs with a CRM mockup panel each (Attio, HubSpot).', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-crm-tabs.php',
					'class'           => 'Nexora_PH_CRM_Tabs_Widget',
					'default_enabled' => true,
					'styles'          => [
						[
							'handle'   => 'nexora-ph-fonts',
							'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
							'deps'     => [],
							'ver'      => null,
							'external' => true,
						],
						[
							'handle' => 'nexora-ph-shared',
							'src'    => 'assets/css/nexora-ph-shared.css',
							'deps'   => [ 'nexora-ph-fonts' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-svc',
							'src'    => 'assets/css/nexora-ph-svc.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
					],
					'scripts'         => [
						[
							'handle'    => 'nexora-ph-crm-tabs',
							'src'       => 'assets/js/nexora-ph-crm-tabs.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
					],
				],
				'ele-ph-crm-checks' => [
					'id'              => 'ele-ph-crm-checks',
					'title'           => __( 'CRM Setup Checks', 'nexora-elementor' ),
					'description'     => __( 'Setup checks: vertical list (Attio) or horizontal stepper (HubSpot).', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-crm-checks.php',
					'class'           => 'Nexora_PH_CRM_Checks_Widget',
					'default_enabled' => true,
					'styles'          => [
						[
							'handle'   => 'nexora-ph-fonts',
							'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
							'deps'     => [],
							'ver'      => null,
							'external' => true,
						],
						[
							'handle' => 'nexora-ph-shared',
							'src'    => 'assets/css/nexora-ph-shared.css',
							'deps'   => [ 'nexora-ph-fonts' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-svc',
							'src'    => 'assets/css/nexora-ph-svc.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
					],
					'scripts'         => [],
				],
				'ele-ph-ob-hero' => [
					'id'              => 'ele-ph-ob-hero',
					'title'           => __( 'OB Hero', 'nexora-elementor' ),
					'description'     => __( 'Outbound hero with animated tool orbit and client logo strip.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-ob-hero.php',
					'class'           => 'Nexora_PH_OB_Hero_Widget',
					'default_enabled' => true,
					'styles'          => [
						[
							'handle'   => 'nexora-ph-fonts',
							'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
							'deps'     => [],
							'ver'      => null,
							'external' => true,
						],
						[
							'handle' => 'nexora-ph-shared',
							'src'    => 'assets/css/nexora-ph-shared.css',
							'deps'   => [ 'nexora-ph-fonts' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-ob-hero',
							'src'    => 'assets/css/nexora-ph-ob-hero.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-abm-hero',
							'src'    => 'assets/css/nexora-ph-abm-hero.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-cm-hero',
							'src'    => 'assets/css/nexora-ph-cm-hero.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-svc',
							'src'    => 'assets/css/nexora-ph-svc.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
					],
					'scripts'         => [
						[
							'handle'    => 'nexora-ph-ob',
							'src'       => 'assets/js/nexora-ph-ob.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
						[
							'handle'    => 'nexora-ph-ce-anchors',
							'src'       => 'assets/js/nexora-ph-ce-anchors.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
					],
				],
				'ele-ph-ob-solution' => [
					'id'              => 'ele-ph-ob-solution',
					'title'           => __( 'OB Solution', 'nexora-elementor' ),
					'description'     => __( 'Outbound solution steps with the connected GTM loop.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-ob-solution.php',
					'class'           => 'Nexora_PH_OB_Solution_Widget',
					'default_enabled' => true,
					'styles'          => [
						[
							'handle'   => 'nexora-ph-fonts',
							'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
							'deps'     => [],
							'ver'      => null,
							'external' => true,
						],
						[
							'handle' => 'nexora-ph-shared',
							'src'    => 'assets/css/nexora-ph-shared.css',
							'deps'   => [ 'nexora-ph-fonts' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-ob-solution',
							'src'    => 'assets/css/nexora-ph-ob-solution.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-abm-solution',
							'src'    => 'assets/css/nexora-ph-abm-solution.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-svc',
							'src'    => 'assets/css/nexora-ph-svc.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
					],
					'scripts'         => [
						[
							'handle'    => 'nexora-ph-ob',
							'src'       => 'assets/js/nexora-ph-ob.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
						[
							'handle'    => 'nexora-ph-ce-anchors',
							'src'       => 'assets/js/nexora-ph-ce-anchors.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
					],
				],
				'ele-ph-ob-metrics' => [
					'id'              => 'ele-ph-ob-metrics',
					'title'           => __( 'OB Metrics', 'nexora-elementor' ),
					'description'     => __( 'Outbound performance tracking scorecard and metric list.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-ob-metrics.php',
					'class'           => 'Nexora_PH_OB_Metrics_Widget',
					'default_enabled' => true,
					'styles'          => [
						[
							'handle'   => 'nexora-ph-fonts',
							'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
							'deps'     => [],
							'ver'      => null,
							'external' => true,
						],
						[
							'handle' => 'nexora-ph-shared',
							'src'    => 'assets/css/nexora-ph-shared.css',
							'deps'   => [ 'nexora-ph-fonts' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-ob-metrics',
							'src'    => 'assets/css/nexora-ph-ob-metrics.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
					],
					'scripts'         => [
						[
							'handle'    => 'nexora-ph-ob',
							'src'       => 'assets/js/nexora-ph-ob.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
						[
							'handle'    => 'nexora-ph-ce-anchors',
							'src'       => 'assets/js/nexora-ph-ce-anchors.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
					],
				],
				'ele-ph-abm-tech' => [
					'id'              => 'ele-ph-abm-tech',
					'title'           => __( 'ABM Tech Stack', 'nexora-elementor' ),
					'description'     => __( 'ABM tech stack flow: tools per stage and a connected target account.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-abm-tech.php',
					'class'           => 'Nexora_PH_ABM_Tech_Widget',
					'default_enabled' => true,
					'styles'          => [
						[
							'handle'   => 'nexora-ph-fonts',
							'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
							'deps'     => [],
							'ver'      => null,
							'external' => true,
						],
						[
							'handle' => 'nexora-ph-shared',
							'src'    => 'assets/css/nexora-ph-shared.css',
							'deps'   => [ 'nexora-ph-fonts' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-abm-tech',
							'src'    => 'assets/css/nexora-ph-abm-tech.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-cm-tech',
							'src'    => 'assets/css/nexora-ph-cm-tech.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-svc',
							'src'    => 'assets/css/nexora-ph-svc.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
					],
					'scripts'         => [
						[
							'handle'    => 'nexora-ph-ob',
							'src'       => 'assets/js/nexora-ph-ob.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
						[
							'handle'    => 'nexora-ph-ce-anchors',
							'src'       => 'assets/js/nexora-ph-ce-anchors.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
					],
				],
				'ele-ph-abm-models' => [
					'id'              => 'ele-ph-abm-models',
					'title'           => __( 'ABM Models', 'nexora-elementor' ),
					'description'     => __( 'ABM models pyramid card with the model list.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-abm-models.php',
					'class'           => 'Nexora_PH_ABM_Models_Widget',
					'default_enabled' => true,
					'styles'          => [
						[
							'handle'   => 'nexora-ph-fonts',
							'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
							'deps'     => [],
							'ver'      => null,
							'external' => true,
						],
						[
							'handle' => 'nexora-ph-shared',
							'src'    => 'assets/css/nexora-ph-shared.css',
							'deps'   => [ 'nexora-ph-fonts' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-abm-models',
							'src'    => 'assets/css/nexora-ph-abm-models.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
					],
					'scripts'         => [
						[
							'handle'    => 'nexora-ph-ob',
							'src'       => 'assets/js/nexora-ph-ob.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
						[
							'handle'    => 'nexora-ph-ce-anchors',
							'src'       => 'assets/js/nexora-ph-ce-anchors.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
					],
				],
				'ele-ph-cm-solution' => [
					'id'              => 'ele-ph-cm-solution',
					'title'           => __( 'CM Solution', 'nexora-elementor' ),
					'description'     => __( 'Content strategy steps with a sticky tabbed panel.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-cm-solution.php',
					'class'           => 'Nexora_PH_CM_Solution_Widget',
					'default_enabled' => true,
					'styles'          => [
						[
							'handle'   => 'nexora-ph-fonts',
							'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
							'deps'     => [],
							'ver'      => null,
							'external' => true,
						],
						[
							'handle' => 'nexora-ph-shared',
							'src'    => 'assets/css/nexora-ph-shared.css',
							'deps'   => [ 'nexora-ph-fonts' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-cm-solution',
							'src'    => 'assets/css/nexora-ph-cm-solution.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
					],
					'scripts'         => [
						[
							'handle'    => 'nexora-ph-ob',
							'src'       => 'assets/js/nexora-ph-ob.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
						[
							'handle'    => 'nexora-ph-ce-anchors',
							'src'       => 'assets/js/nexora-ph-ce-anchors.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
					],
				],
				'ele-ph-cm-gtm' => [
					'id'              => 'ele-ph-cm-gtm',
					'title'           => __( 'CM GTM Alignment', 'nexora-elementor' ),
					'description'     => __( 'Content and GTM alignment cards with an example result funnel.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-cm-gtm.php',
					'class'           => 'Nexora_PH_CM_GTM_Widget',
					'default_enabled' => true,
					'styles'          => [
						[
							'handle'   => 'nexora-ph-fonts',
							'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
							'deps'     => [],
							'ver'      => null,
							'external' => true,
						],
						[
							'handle' => 'nexora-ph-shared',
							'src'    => 'assets/css/nexora-ph-shared.css',
							'deps'   => [ 'nexora-ph-fonts' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-cm-gtm',
							'src'    => 'assets/css/nexora-ph-cm-gtm.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
					],
					'scripts'         => [
						[
							'handle'    => 'nexora-ph-ob',
							'src'       => 'assets/js/nexora-ph-ob.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
						[
							'handle'    => 'nexora-ph-ce-anchors',
							'src'       => 'assets/js/nexora-ph-ce-anchors.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
					],
				],
				'ele-ph-cm-results' => [
					'id'              => 'ele-ph-cm-results',
					'title'           => __( 'CM Results', 'nexora-elementor' ),
					'description'     => __( 'Business impact case cards, client quote and impact chips.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-cm-results.php',
					'class'           => 'Nexora_PH_CM_Results_Widget',
					'default_enabled' => true,
					'styles'          => [
						[
							'handle'   => 'nexora-ph-fonts',
							'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
							'deps'     => [],
							'ver'      => null,
							'external' => true,
						],
						[
							'handle' => 'nexora-ph-shared',
							'src'    => 'assets/css/nexora-ph-shared.css',
							'deps'   => [ 'nexora-ph-fonts' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-cm-results',
							'src'    => 'assets/css/nexora-ph-cm-results.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
					],
					'scripts'         => [
						[
							'handle'    => 'nexora-ph-ob',
							'src'       => 'assets/js/nexora-ph-ob.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
						[
							'handle'    => 'nexora-ph-ce-anchors',
							'src'       => 'assets/js/nexora-ph-ce-anchors.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
					],
				],
				'ele-ph-cm-brand' => [
					'id'              => 'ele-ph-cm-brand',
					'title'           => __( 'CM Personal Brand', 'nexora-elementor' ),
					'description'     => __( 'Personal brand profile card with numbered points.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-cm-brand.php',
					'class'           => 'Nexora_PH_CM_Brand_Widget',
					'default_enabled' => true,
					'styles'          => [
						[
							'handle'   => 'nexora-ph-fonts',
							'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
							'deps'     => [],
							'ver'      => null,
							'external' => true,
						],
						[
							'handle' => 'nexora-ph-shared',
							'src'    => 'assets/css/nexora-ph-shared.css',
							'deps'   => [ 'nexora-ph-fonts' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-cm-brand',
							'src'    => 'assets/css/nexora-ph-cm-brand.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
					],
					'scripts'         => [
						[
							'handle'    => 'nexora-ph-ob',
							'src'       => 'assets/js/nexora-ph-ob.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
						[
							'handle'    => 'nexora-ph-ce-anchors',
							'src'       => 'assets/js/nexora-ph-ce-anchors.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
					],
				],
				'ele-ph-cm-compare' => [
					'id'              => 'ele-ph-cm-compare',
					'title'           => __( 'CM Comparison Table', 'nexora-elementor' ),
					'description'     => __( 'Multi-column comparison table with a highlighted best-fit column.', 'nexora-elementor' ),
					'file'            => 'widgets/class-ele-ph-cm-compare.php',
					'class'           => 'Nexora_PH_CM_Compare_Widget',
					'default_enabled' => true,
					'styles'          => [
						[
							'handle'   => 'nexora-ph-fonts',
							'src'      => 'https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Poppins:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap',
							'deps'     => [],
							'ver'      => null,
							'external' => true,
						],
						[
							'handle' => 'nexora-ph-shared',
							'src'    => 'assets/css/nexora-ph-shared.css',
							'deps'   => [ 'nexora-ph-fonts' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-cm-compare',
							'src'    => 'assets/css/nexora-ph-cm-compare.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
						[
							'handle' => 'nexora-ph-svc',
							'src'    => 'assets/css/nexora-ph-svc.css',
							'deps'   => [ 'nexora-ph-shared' ],
							'ver'    => true,
						],
					],
					'scripts'         => [
						[
							'handle'    => 'nexora-ph-ob',
							'src'       => 'assets/js/nexora-ph-ob.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
						[
							'handle'    => 'nexora-ph-ce-anchors',
							'src'       => 'assets/js/nexora-ph-ce-anchors.js',
							'deps'      => [],
							'ver'       => true,
							'in_footer' => true,
						],
					],
				],
			];

			/**
			 * Filter the Nexora widget registry.
			 *
			 * @param array<string, array<string, mixed>> $definitions Widget definitions.
			 */
			self::$widgets = apply_filters( 'nexora_ele_widget_registry', $definitions );

			return self::$widgets;
		}

		/**
		 * Single widget definition.
		 *
		 * @param string $id Widget id.
		 * @return array<string, mixed>|null
		 */
		public static function get( string $id ): ?array {
			$all = self::all();
			return isset( $all[ $id ] ) && is_array( $all[ $id ] ) ? $all[ $id ] : null;
		}

		/**
		 * Widget ids.
		 *
		 * @return string[]
		 */
		public static function ids(): array {
			return array_keys( self::all() );
		}
	}
}
