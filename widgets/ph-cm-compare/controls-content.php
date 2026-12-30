<?php
/**
 * Content controls for CM Comparison Table.
 *
 * @param \Elementor\Widget_Base $widget Widget instance.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! function_exists( 'nexora_ph_cm_compare_register_content_controls' ) ) {
	/**
	 * Register content controls.
	 *
	 * @param \Elementor\Widget_Base $widget Widget.
	 */
	function nexora_ph_cm_compare_register_content_controls( $widget ): void {
		if ( ! $widget instanceof \Elementor\Widget_Base ) {
			return;
		}

		require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
		require_once __DIR__ . '/defaults.php';
		$d = nexora_ph_cm_compare_defaults();
		$c = 'nexora_ph_ob_control';

		$widget->start_controls_section( 'section_schema', [ 'label' => esc_html__( 'Schema', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] );
		$widget->add_control( '_schema_version', [ 'type' => Controls_Manager::HIDDEN, 'default' => '1' ] );
		$widget->end_controls_section();

		$widget->start_controls_section(
			'section_cm_compare_template',
			[
				'label' => esc_html__( 'Template style', 'nexora-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);
		$widget->add_control(
			'compare_template',
			[
				'label'       => esc_html__( 'Template style', 'nexora-elementor' ),
				'type'        => Controls_Manager::SELECT,
				'render_type' => 'template',
				'default'     => 'default',
				'options'     => [
					'default' => esc_html__( 'Default', 'nexora-elementor' ),
					'em' => esc_html__( 'Email Marketing', 'nexora-elementor' ),
				],
			]
		);
		$widget->end_controls_section();

		nexora_ph_ob_header_controls( $widget, '', $d, [ 'compare_template' => 'default' ] );

		$widget->start_controls_section( 'section_cm_compare_table', [ 'label' => esc_html__( 'Table', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT, 'condition' => [ 'compare_template' => 'default' ] ] );
		$c( $widget, 'columns', esc_html__( 'Other options (columns)', 'nexora-elementor' ), 'textarea', $d['columns'], [ 'description' => esc_html__( 'One column name per line.', 'nexora-elementor' ) ] );
		$c( $widget, 'us_name', esc_html__( 'Your column name', 'nexora-elementor' ), 'text', $d['us_name'] );
		$c( $widget, 'us_badge', esc_html__( 'Your column badge', 'nexora-elementor' ), 'text', $d['us_badge'] );
		$c( $widget, 'rows', esc_html__( 'Rows', 'nexora-elementor' ), 'textarea', $d['rows'], [ 'rows' => 10, 'description' => esc_html__( 'One per line: Label | one cell per column | your cell. Cells: y = check, n = cross, p = partly, or any short text.', 'nexora-elementor' ) ] );
		$c( $widget, 'partly', esc_html__( 'Text for "p" cells', 'nexora-elementor' ), 'text', $d['partly'] );
		$c( $widget, 'btn_text', esc_html__( 'Button text (empty hides it)', 'nexora-elementor' ), 'text', $d['btn_text'] );
		$c( $widget, 'btn_link', esc_html__( 'Button link', 'nexora-elementor' ), 'url', $d['btn_link'] );
		$widget->end_controls_section();
		require_once NEXORA_ELE_PATH . 'includes/ph-tpl.php';
		nexora_ph_tpl_register( $widget, 'ph-cm-compare', 'em', [ 'compare_template' => 'em' ] );
		require_once NEXORA_ELE_PATH . 'includes/ph-tpl.php';
		nexora_ph_tpl_setup( $widget, 'ph-cm-compare', 'compare_template', [ 'at' => esc_html__( 'Attio CRM Setup (why teams move)', 'nexora-elementor' ), 'atc' => esc_html__( 'Attio CRM Setup (basic vs connected)', 'nexora-elementor' ), 'hsc' => esc_html__( 'HubSpot CRM Consulting (basic vs connected)', 'nexora-elementor' ) ], false );
		nexora_ph_tpl_setup( $widget, 'ph-cm-compare', 'compare_template', [ 'gt' => esc_html__( 'Go-To-Market Services', 'nexora-elementor' ), 'fn' => esc_html__( 'Fintech Lead Generation', 'nexora-elementor' ), 'aw' => esc_html__( 'AI Workflow Automation', 'nexora-elementor' ) ] );
	}
}
