<?php
/**
 * Content controls for PH stories.
 *
 * @param \Elementor\Widget_Base $widget Widget instance.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

if ( ! function_exists( 'nexora_ph_stories_register_content_controls' ) ) {
	/**
	 * Register content controls. Defaults are the original design copy.
	 *
	 * @param \Elementor\Widget_Base $widget Widget.
	 */
	function nexora_ph_stories_register_content_controls( $widget ): void {
		if ( ! $widget instanceof \Elementor\Widget_Base ) {
			return;
		}

		$widget->start_controls_section(
			'section_schema',
			[
				'label' => esc_html__( 'Schema', 'nexora-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$widget->add_control(
			'_schema_version',
			[
				'type'    => Controls_Manager::HIDDEN,
				'default' => '1',
			]
		);

		$widget->end_controls_section();

		$widget->start_controls_section(
			'section_stories_template',
			[
				'label' => esc_html__( 'Template style', 'nexora-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);
		$widget->add_control(
			'stories_template',
			[
				'label'       => esc_html__( 'Template style', 'nexora-elementor' ),
				'type'        => Controls_Manager::SELECT,
				'render_type' => 'template',
				'default'     => 'default',
				'options'     => [
					'default' => esc_html__( 'Default', 'nexora-elementor' ),
					'crm'     => esc_html__( 'Results that earn trust (service pages)', 'nexora-elementor' ),
				],
			]
		);
		$widget->add_control(
			'stories_crm_design',
			[
				'label'       => esc_html__( 'Page design', 'nexora-elementor' ),
				'type'        => Controls_Manager::SELECT,
				'render_type' => 'template',
				'default'     => 'em',
				'options'     => [
					'em' => esc_html__( 'Email Marketing', 'nexora-elementor' ),
					'at' => esc_html__( 'Attio CRM Setup', 'nexora-elementor' ),
					'hs' => esc_html__( 'HubSpot CRM Consulting', 'nexora-elementor' ),
					'gt' => esc_html__( 'Go-To-Market Services', 'nexora-elementor' ),
					'fn' => esc_html__( 'Fintech Lead Generation', 'nexora-elementor' ),
					'aw' => esc_html__( 'AI Workflow Automation', 'nexora-elementor' ),
				],
				'condition'   => [ 'stories_template' => 'crm' ],
			]
		);
		$widget->add_control(
			'stories_crm_f1',
			[
				'label'     => esc_html__( 'Eyebrow', 'nexora-elementor' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => 'Review',
				'condition' => [ 'stories_template' => 'crm' ],
			]
		);
		$widget->add_control(
			'stories_crm_f2',
			[
				'label'     => esc_html__( 'Heading', 'nexora-elementor' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => 'Results that ',
				'condition' => [ 'stories_template' => 'crm' ],
			]
		);
		$widget->add_control(
			'stories_crm_f3',
			[
				'label'     => esc_html__( 'Highlight', 'nexora-elementor' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => 'earn trust',
				'condition' => [ 'stories_template' => 'crm' ],
			]
		);
		$widget->add_control(
			'stories_crm_f4',
			[
				'label'       => esc_html__( 'Description', 'nexora-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => 'See what clients value most about working with Prospects Hive, from clear strategy to dependable execution and ongoing support.',
				'label_block' => true,
				'condition'   => [ 'stories_template' => 'crm' ],
			]
		);
		$widget->end_controls_section();

		if ( ! function_exists( 'nexora_ph_register_mapped_controls' ) ) {
			require_once NEXORA_ELE_PATH . 'includes/ph-content.php';
		}
		nexora_ph_register_mapped_controls( $widget, 'stories' );
	}
}
