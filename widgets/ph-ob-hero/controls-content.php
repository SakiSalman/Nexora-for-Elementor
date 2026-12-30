<?php
/**
 * Content controls for OB Hero. Every visible string, link and image is editable.
 *
 * @param \Elementor\Widget_Base $widget Widget instance.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! function_exists( 'nexora_ph_ob_hero_register_content_controls' ) ) {
	/**
	 * Register content controls.
	 *
	 * @param \Elementor\Widget_Base $widget Widget.
	 */
	function nexora_ph_ob_hero_register_content_controls( $widget ): void {
		if ( ! $widget instanceof \Elementor\Widget_Base ) {
			return;
		}

		require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
		require_once __DIR__ . '/defaults.php';
		$d = nexora_ph_ob_hero_defaults();
		$c = 'nexora_ph_ob_control';
		require_once __DIR__ . '/defaults-abm.php';
		$a   = nexora_ph_ob_hero_abm_defaults();
		require_once __DIR__ . '/defaults-cm.php';
		$cm  = nexora_ph_ob_hero_cm_defaults();
		$ob  = [ 'condition' => [ 'hero_template!' => [ 'abm-centered', 'cm-orbit' ] ] ];
		$cmc = [ 'condition' => [ 'hero_template' => 'cm-orbit' ] ];
		$abm = [ 'condition' => [ 'hero_template' => 'abm-centered' ] ];

		$widget->start_controls_section( 'section_schema', [ 'label' => esc_html__( 'Schema', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] );
		$widget->add_control( '_schema_version', [ 'type' => Controls_Manager::HIDDEN, 'default' => '1' ] );
		$widget->end_controls_section();

		// Template style.
		$widget->start_controls_section( 'section_ob_hero_template', [ 'label' => esc_html__( 'Template style', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] );
		$c( $widget, 'hero_template', esc_html__( 'Template style', 'nexora-elementor' ), 'select', 'default', [ 'options' => [ 'default' => esc_html__( 'Default (text + tool orbit)', 'nexora-elementor' ), 'abm-centered' => esc_html__( 'Centered with tier cards (ABM)', 'nexora-elementor' ), 'cm-orbit' => esc_html__( 'Content engine orbit (Content Marketing)', 'nexora-elementor' ) ] ] );
		$widget->end_controls_section();

		// Header.
		$widget->start_controls_section( 'section_ob_hero_header', [ 'label' => esc_html__( 'Header', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] );
		$c( $widget, 'heading_tag', esc_html__( 'HTML Tag', 'nexora-elementor' ), 'select', $d['heading_tag'], [ 'options' => nexora_ph_ob_heading_options() ] );
		$c( $widget, 'eyebrow', esc_html__( 'Eyebrow', 'nexora-elementor' ), 'text', $d['eyebrow'], $ob );
		$c( $widget, 'line_1', esc_html__( 'Heading line 1', 'nexora-elementor' ), 'text', $d['line_1'], $ob );
		$c( $widget, 'line_2', esc_html__( 'Heading line 2', 'nexora-elementor' ), 'text', $d['line_2'], $ob );
		$c( $widget, 'line_3', esc_html__( 'Heading line 3 (before highlight)', 'nexora-elementor' ), 'text', $d['line_3'], $ob );
		$c( $widget, 'highlight', esc_html__( 'Highlighted words', 'nexora-elementor' ), 'text', $d['highlight'], $ob );
		$c( $widget, 'description', esc_html__( 'Description', 'nexora-elementor' ), 'textarea', $d['description'], $ob );
		$c( $widget, 'abm_eyebrow', esc_html__( 'Eyebrow', 'nexora-elementor' ), 'text', $a['eyebrow'], $abm );
		$c( $widget, 'abm_line_1', esc_html__( 'Heading line 1', 'nexora-elementor' ), 'text', $a['line_1'], $abm );
		$c( $widget, 'abm_line_2', esc_html__( 'Heading line 2 (before highlight)', 'nexora-elementor' ), 'text', $a['line_2'], $abm );
		$c( $widget, 'abm_highlight', esc_html__( 'Highlighted words', 'nexora-elementor' ), 'text', $a['highlight'], $abm );
		$c( $widget, 'abm_description', esc_html__( 'Description', 'nexora-elementor' ), 'textarea', $a['description'], $abm );
		$c( $widget, 'cm_eyebrow', esc_html__( 'Eyebrow', 'nexora-elementor' ), 'text', $cm['eyebrow'], $cmc );
		$c( $widget, 'cm_line_1', esc_html__( 'Heading line 1', 'nexora-elementor' ), 'text', $cm['line_1'], $cmc );
		$c( $widget, 'cm_line_2', esc_html__( 'Heading line 2', 'nexora-elementor' ), 'text', $cm['line_2'], $cmc );
		$c( $widget, 'cm_highlight', esc_html__( 'Heading line 3 (gradient)', 'nexora-elementor' ), 'text', $cm['highlight'], $cmc );
		$c( $widget, 'cm_description', esc_html__( 'Description', 'nexora-elementor' ), 'textarea', $cm['description'], $cmc );
		$c( $widget, 'cm_stats', esc_html__( 'Stats under the buttons', 'nexora-elementor' ), 'textarea', $cm['stats'], $cmc + [ 'description' => esc_html__( 'One per line: Value | label.', 'nexora-elementor' ) ] );
		$c( $widget, 'btn1_text', esc_html__( 'Primary button text', 'nexora-elementor' ), 'text', $d['btn1_text'] );
		$c( $widget, 'btn1_link', esc_html__( 'Primary button link', 'nexora-elementor' ), 'url', $d['btn1_link'] );
		$c( $widget, 'btn2_text', esc_html__( 'Secondary button text', 'nexora-elementor' ), 'text', $d['btn2_text'] );
		$c( $widget, 'btn2_link', esc_html__( 'Secondary button link', 'nexora-elementor' ), 'url', $d['btn2_link'] );
		$widget->end_controls_section();

		// Animated visual.
		$widget->start_controls_section( 'section_ob_hero_visual', [ 'label' => esc_html__( 'Animated visual', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] + $ob );
		$c( $widget, 'vis_aria', esc_html__( 'Visual description (screen readers)', 'nexora-elementor' ), 'text', $d['vis_aria'] );
		$c( $widget, 'core_image', esc_html__( 'Center logo', 'nexora-elementor' ), 'media', $d['core_image'] );
		$c( $widget, 'core_label', esc_html__( 'Center label', 'nexora-elementor' ), 'text', $d['core_label'] );

		$icon_rep = new Repeater();
		$c( $icon_rep, 'image', esc_html__( 'Tool icon', 'nexora-elementor' ), 'media' );
		$widget->add_control(
			'outer_icons',
			[
				'label'         => esc_html__( 'Outer ring icons', 'nexora-elementor' ),
				'type'          => Controls_Manager::REPEATER,
				'render_type'   => 'template',
				'fields'        => $icon_rep->get_controls(),
				'default'       => $d['outer_icons'],
				'title_field'   => '<img src="{{ image.url }}" style="height:18px;vertical-align:middle"> Icon',
				'prevent_empty' => false,
				'description'   => esc_html__( 'Icons are spread evenly around the ring.', 'nexora-elementor' ),
			]
		);
		$widget->add_control(
			'inner_icons',
			[
				'label'         => esc_html__( 'Inner ring icons', 'nexora-elementor' ),
				'type'          => Controls_Manager::REPEATER,
				'render_type'   => 'template',
				'fields'        => $icon_rep->get_controls(),
				'default'       => $d['inner_icons'],
				'title_field'   => '<img src="{{ image.url }}" style="height:18px;vertical-align:middle"> Icon',
				'prevent_empty' => false,
			]
		);
		$widget->end_controls_section();

		// Floating cards and flow bar.
		$widget->start_controls_section( 'section_ob_hero_cards', [ 'label' => esc_html__( 'Floating cards and flow', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] + $ob );
		$c( $widget, 'float1_title', esc_html__( 'Top card title', 'nexora-elementor' ), 'text', $d['float1_title'] );
		$c( $widget, 'float1_sub', esc_html__( 'Top card text', 'nexora-elementor' ), 'text', $d['float1_sub'] );
		$c( $widget, 'float2_title', esc_html__( 'Bottom card title', 'nexora-elementor' ), 'text', $d['float2_title'] );
		$c( $widget, 'float2_sub', esc_html__( 'Bottom card text', 'nexora-elementor' ), 'text', $d['float2_sub'] );

		$flow_rep = new Repeater();
		$c( $flow_rep, 'label', esc_html__( 'Label', 'nexora-elementor' ), 'text' );
		$c( $flow_rep, 'icon', esc_html__( 'Icon', 'nexora-elementor' ), 'select', 'compass', [ 'options' => nexora_ph_ob_icon_options() ] );
		$widget->add_control(
			'flow',
			[
				'label'         => esc_html__( 'Flow steps', 'nexora-elementor' ),
				'type'          => Controls_Manager::REPEATER,
				'render_type'   => 'template',
				'fields'        => $flow_rep->get_controls(),
				'default'       => $d['flow'],
				'title_field'   => '{{{ label }}}',
				'prevent_empty' => false,
			]
		);
		$widget->end_controls_section();

		// Tier cards (ABM template style).
		$widget->start_controls_section( 'section_ob_hero_tiers', [ 'label' => esc_html__( 'Tier cards', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] + $abm );
		$tier_rep = new Repeater();
		$c( $tier_rep, 'icon', esc_html__( 'Icon', 'nexora-elementor' ), 'select', 'target', [ 'options' => nexora_ph_ob_icon_options() ] );
		$c( $tier_rep, 'kicker', esc_html__( 'Label', 'nexora-elementor' ), 'text' );
		$c( $tier_rep, 'value', esc_html__( 'Value', 'nexora-elementor' ), 'text' );
		$c( $tier_rep, 'text', esc_html__( 'Text', 'nexora-elementor' ), 'textarea' );
		$widget->add_control(
			'abm_tiers',
			[
				'label'         => esc_html__( 'Tier cards', 'nexora-elementor' ),
				'type'          => Controls_Manager::REPEATER,
				'render_type'   => 'template',
				'fields'        => $tier_rep->get_controls(),
				'default'       => $a['tiers'],
				'title_field'   => '{{{ kicker }}}',
				'prevent_empty' => false,
			]
		);
		$widget->end_controls_section();

		// Content engine orbit (Content Marketing template style).
		$widget->start_controls_section( 'section_ob_hero_cm_orbit', [ 'label' => esc_html__( 'Content orbit', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] + $cmc );
		$c( $widget, 'cm_core_image', esc_html__( 'Center logo', 'nexora-elementor' ), 'media', $cm['core_image'] );
		$c( $widget, 'cm_core_alt', esc_html__( 'Center logo alt', 'nexora-elementor' ), 'text', $cm['core_alt'] );
		$c( $widget, 'cm_core_title', esc_html__( 'Center title', 'nexora-elementor' ), 'text', $cm['core_title'] );
		$c( $widget, 'cm_core_text', esc_html__( 'Center text', 'nexora-elementor' ), 'text', $cm['core_text'] );
		$fmt_rep = new Repeater();
		$c( $fmt_rep, 'label', esc_html__( 'Label', 'nexora-elementor' ), 'text' );
		$c( $fmt_rep, 'icon', esc_html__( 'Icon', 'nexora-elementor' ), 'select', 'linkedin', [ 'options' => nexora_ph_ob_icon_options() ] );
		$c( $fmt_rep, 'color', esc_html__( 'Color', 'nexora-elementor' ), 'select', 'li', [ 'options' => [ 'li' => 'LinkedIn blue', 'cr' => 'Carousel', 'nl' => 'Newsletter', 'bl' => 'Article', 'cs' => 'Case study', 'ob' => 'Outbound orange' ] ] );
		$widget->add_control(
			'cm_formats',
			[
				'label'         => esc_html__( 'Orbit formats', 'nexora-elementor' ),
				'type'          => Controls_Manager::REPEATER,
				'render_type'   => 'template',
				'fields'        => $fmt_rep->get_controls(),
				'default'       => $cm['formats'],
				'title_field'   => '{{{ label }}}',
				'prevent_empty' => false,
				'description'   => esc_html__( 'Spread evenly around the circle.', 'nexora-elementor' ),
			]
		);
		$widget->end_controls_section();

		// Logo strip.
		$widget->start_controls_section( 'section_ob_hero_logos', [ 'label' => esc_html__( 'Logo strip', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] );
		$c( $widget, 'rating_aria', esc_html__( 'Rating label (screen readers)', 'nexora-elementor' ), 'text', $d['rating_aria'] );
		$c( $widget, 'count', esc_html__( 'Count', 'nexora-elementor' ), 'text', $d['count'] );
		$c( $widget, 'count_label', esc_html__( 'Count label', 'nexora-elementor' ), 'text', $d['count_label'] );
		$c( $widget, 'trust_text', esc_html__( 'Trust text', 'nexora-elementor' ), 'textarea', $d['trust_text'] );

		$logo_rep = new Repeater();
		$c( $logo_rep, 'image', esc_html__( 'Logo', 'nexora-elementor' ), 'media' );
		$c( $logo_rep, 'alt', esc_html__( 'Company name (alt)', 'nexora-elementor' ), 'text' );
		$widget->add_control(
			'logos',
			[
				'label'         => esc_html__( 'Client logos', 'nexora-elementor' ),
				'type'          => Controls_Manager::REPEATER,
				'render_type'   => 'template',
				'fields'        => $logo_rep->get_controls(),
				'default'       => $d['logos'],
				'title_field'   => '{{{ alt }}}',
				'prevent_empty' => false,
				'description'   => esc_html__( 'The scrolling strip repeats these logos automatically.', 'nexora-elementor' ),
			]
		);

		$c( $widget, 'partner_text', esc_html__( 'Partner line text', 'nexora-elementor' ), 'text', $d['partner_text'] );
		$c( $widget, 'partner_bold', esc_html__( 'Partner line bold text', 'nexora-elementor' ), 'text', $d['partner_bold'] );
		$widget->add_control(
			'badges',
			[
				'label'         => esc_html__( 'Partner badges', 'nexora-elementor' ),
				'type'          => Controls_Manager::REPEATER,
				'render_type'   => 'template',
				'fields'        => $logo_rep->get_controls(),
				'default'       => $d['badges'],
				'title_field'   => '{{{ alt }}}',
				'prevent_empty' => false,
			]
		);
		$widget->end_controls_section();
		require_once NEXORA_ELE_PATH . 'includes/ph-tpl.php';
		nexora_ph_tpl_setup( $widget, 'ph-ob-hero', 'hero_template', [ 'em' => esc_html__( 'Email Marketing', 'nexora-elementor' ), 'at' => esc_html__( 'Attio CRM Setup', 'nexora-elementor' ), 'hs' => esc_html__( 'HubSpot CRM Consulting', 'nexora-elementor' ) ] );
		nexora_ph_tpl_setup( $widget, 'ph-ob-hero', 'hero_template', [ 'gt' => esc_html__( 'Go-To-Market Services', 'nexora-elementor' ), 'fn' => esc_html__( 'Fintech Lead Generation', 'nexora-elementor' ), 'aw' => esc_html__( 'AI Workflow Automation', 'nexora-elementor' ) ] );
	}
}
