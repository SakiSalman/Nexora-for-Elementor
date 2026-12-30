<?php
/**
 * Content controls for PH faq.
 *
 * @param \Elementor\Widget_Base $widget Widget instance.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

if ( ! function_exists( 'nexora_ph_faq_register_content_controls' ) ) {
	/**
	 * Register content controls. Defaults are the original design copy.
	 *
	 * @param \Elementor\Widget_Base $widget Widget.
	 */
	function nexora_ph_faq_register_content_controls( $widget ): void {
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
			'section_faq_template',
			[
				'label' => esc_html__( 'Template style', 'nexora-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);
		$widget->add_control(
			'faq_template',
			[
				'label'       => esc_html__( 'Template style', 'nexora-elementor' ),
				'type'        => Controls_Manager::SELECT,
				'render_type' => 'template',
				'default'     => 'default',
				'options'     => [
					'default' => esc_html__( 'Default', 'nexora-elementor' ),
					'abm'     => esc_html__( 'Wide intro column, non-sticky (Outbound / ABM)', 'nexora-elementor' ),
					'em' => esc_html__( 'Email Marketing', 'nexora-elementor' ),
					'at' => esc_html__( 'Attio CRM Setup', 'nexora-elementor' ),
					'hs' => esc_html__( 'HubSpot CRM Consulting', 'nexora-elementor' ),
				],
			]
		);
		$widget->end_controls_section();

		if ( ! function_exists( 'nexora_ph_register_mapped_controls' ) ) {
			require_once NEXORA_ELE_PATH . 'includes/ph-content.php';
		}
		nexora_ph_register_mapped_controls( $widget, 'faq' );
		require_once NEXORA_ELE_PATH . 'includes/ph-tpl.php';
		nexora_ph_tpl_register( $widget, 'ph-faq', 'em', [ 'faq_template' => 'em' ] );
		nexora_ph_tpl_register( $widget, 'ph-faq', 'at', [ 'faq_template' => 'at' ] );
		nexora_ph_tpl_register( $widget, 'ph-faq', 'hs', [ 'faq_template' => 'hs' ] );
		nexora_ph_tpl_setup( $widget, 'ph-faq', 'faq_template', [ 'gt' => esc_html__( 'Go-To-Market Services', 'nexora-elementor' ), 'fn' => esc_html__( 'Fintech Lead Generation', 'nexora-elementor' ), 'aw' => esc_html__( 'AI Workflow Automation', 'nexora-elementor' ) ] );
	}
}
