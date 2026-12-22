<?php
/**
 * Content controls for CM GTM Alignment.
 *
 * @param \Elementor\Widget_Base $widget Widget instance.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! function_exists( 'nexora_ph_cm_gtm_register_content_controls' ) ) {
	/**
	 * Register content controls.
	 *
	 * @param \Elementor\Widget_Base $widget Widget.
	 */
	function nexora_ph_cm_gtm_register_content_controls( $widget ): void {
		if ( ! $widget instanceof \Elementor\Widget_Base ) {
			return;
		}

		require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
		require_once __DIR__ . '/defaults.php';
		$d = nexora_ph_cm_gtm_defaults();
		$c = 'nexora_ph_ob_control';

		$widget->start_controls_section( 'section_schema', [ 'label' => esc_html__( 'Schema', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] );
		$widget->add_control( '_schema_version', [ 'type' => Controls_Manager::HIDDEN, 'default' => '1' ] );
		$widget->end_controls_section();

		nexora_ph_ob_header_controls( $widget, '', $d );

		$widget->start_controls_section( 'section_cm_gtm_cards', [ 'label' => esc_html__( 'Cards', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] );
		$rep = new Repeater();
		$c( $rep, 'icon', esc_html__( 'Icon', 'nexora-elementor' ), 'select', 'linkedin', [ 'options' => nexora_ph_ob_icon_options() ] );
		$c( $rep, 'number', esc_html__( 'Number', 'nexora-elementor' ), 'text' );
		$c( $rep, 'kicker', esc_html__( 'Label', 'nexora-elementor' ), 'text' );
		$c( $rep, 'title', esc_html__( 'Title', 'nexora-elementor' ), 'text' );
		$c( $rep, 'html_tag', esc_html__( 'HTML Tag', 'nexora-elementor' ), 'select', 'h3', [ 'options' => nexora_ph_ob_heading_options() ] );
		$c( $rep, 'text', esc_html__( 'Description', 'nexora-elementor' ), 'textarea' );
		$c( $rep, 'tags', esc_html__( 'Check tags', 'nexora-elementor' ), 'textarea', null, [ 'description' => esc_html__( 'One per line.', 'nexora-elementor' ) ] );
		$widget->add_control(
			'cards',
			[
				'label'         => esc_html__( 'Cards', 'nexora-elementor' ),
				'type'          => Controls_Manager::REPEATER,
				'render_type'   => 'template',
				'fields'        => $rep->get_controls(),
				'default'       => $d['cards'],
				'title_field'   => '{{{ number }}} — {{{ title }}}',
				'prevent_empty' => false,
			]
		);
		$widget->end_controls_section();

		$widget->start_controls_section( 'section_cm_gtm_result', [ 'label' => esc_html__( 'Example result', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] );
		$c( $widget, 'res_kicker', esc_html__( 'Label', 'nexora-elementor' ), 'text', $d['res_kicker'] );
		$c( $widget, 'res_title', esc_html__( 'Title', 'nexora-elementor' ), 'text', $d['res_title'] );
		$c( $widget, 'res_text', esc_html__( 'Text', 'nexora-elementor' ), 'textarea', $d['res_text'] );
		$c( $widget, 'res_big', esc_html__( 'Big number', 'nexora-elementor' ), 'text', $d['res_big'] );
		$c( $widget, 'res_big_label', esc_html__( 'Big number label', 'nexora-elementor' ), 'textarea', $d['res_big_label'], [ 'description' => esc_html__( 'Each line is a new line.', 'nexora-elementor' ) ] );
		$rep = new Repeater();
		$c( $rep, 'icon', esc_html__( 'Icon', 'nexora-elementor' ), 'select', 'pulse', [ 'options' => nexora_ph_ob_icon_options() ] );
		$c( $rep, 'conversion', esc_html__( 'Conversion badge (optional)', 'nexora-elementor' ), 'text' );
		$c( $rep, 'value', esc_html__( 'Value', 'nexora-elementor' ), 'text' );
		$c( $rep, 'label', esc_html__( 'Label', 'nexora-elementor' ), 'text' );
		$c( $rep, 'bar', esc_html__( 'Bar width (%)', 'nexora-elementor' ), 'number', null, [ 'min' => 0, 'max' => 100 ] );
		$widget->add_control(
			'steps',
			[
				'label'         => esc_html__( 'Funnel steps', 'nexora-elementor' ),
				'type'          => Controls_Manager::REPEATER,
				'render_type'   => 'template',
				'fields'        => $rep->get_controls(),
				'default'       => $d['steps'],
				'title_field'   => '{{{ value }}} {{{ label }}}',
				'prevent_empty' => false,
			]
		);
		$widget->end_controls_section();
	}
}
