<?php
/**
 * GTM Workflow: content controls. Every template style is a compiled design preset (see includes/ph-tpl.php).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

if ( ! function_exists( 'nexora_ph_gtm_flow_register_content_controls' ) ) {
	/**
	 * Register content controls.
	 *
	 * @param \Elementor\Widget_Base $widget Widget.
	 */
	function nexora_ph_gtm_flow_register_content_controls( $widget ): void {
		if ( ! $widget instanceof \Elementor\Widget_Base ) {
			return;
		}

		require_once NEXORA_ELE_PATH . 'includes/ph-tpl.php';

		$widget->start_controls_section(
			'section_gtm_flow_template',
			[
				'label' => esc_html__( 'Template style', 'nexora-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);
		$widget->add_control(
			'flow_template',
			[
				'label'       => esc_html__( 'Template style', 'nexora-elementor' ),
				'type'        => Controls_Manager::SELECT,
				'render_type' => 'template',
				'default'     => 'gt',
				'options'     => [
					'gt' => esc_html__( 'Go-To-Market Services', 'nexora-elementor' ),
				],
				'description' => esc_html__( 'Selecting a style fills in its design copy. Every field stays editable.', 'nexora-elementor' ),
			]
		);
		$widget->end_controls_section();

		nexora_ph_tpl_register( $widget, 'ph-gtm-flow', 'gt', [ 'flow_template' => 'gt' ] );
	}
}
