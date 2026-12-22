<?php
/**
 * Content controls for CM Solution.
 *
 * @param \Elementor\Widget_Base $widget Widget instance.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! function_exists( 'nexora_ph_cm_solution_register_content_controls' ) ) {
	/**
	 * Register content controls.
	 *
	 * @param \Elementor\Widget_Base $widget Widget.
	 */
	function nexora_ph_cm_solution_register_content_controls( $widget ): void {
		if ( ! $widget instanceof \Elementor\Widget_Base ) {
			return;
		}

		require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
		require_once __DIR__ . '/defaults.php';
		$d = nexora_ph_cm_solution_defaults();
		$c = 'nexora_ph_ob_control';

		$widget->start_controls_section( 'section_schema', [ 'label' => esc_html__( 'Schema', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] );
		$widget->add_control( '_schema_version', [ 'type' => Controls_Manager::HIDDEN, 'default' => '1' ] );
		$widget->end_controls_section();

		nexora_ph_ob_header_controls( $widget, '', $d );

		$widget->start_controls_section( 'section_cm_solution_steps', [ 'label' => esc_html__( 'Steps (tabs)', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] );
		$rep = new Repeater();
		$c( $rep, 'number', esc_html__( 'Number', 'nexora-elementor' ), 'text' );
		$c( $rep, 'icon', esc_html__( 'Icon', 'nexora-elementor' ), 'select', 'target', [ 'options' => nexora_ph_ob_icon_options() ] );
		$c( $rep, 'kicker', esc_html__( 'Tab / label', 'nexora-elementor' ), 'text' );
		$c( $rep, 'title', esc_html__( 'Title', 'nexora-elementor' ), 'text' );
		$c( $rep, 'html_tag', esc_html__( 'HTML Tag', 'nexora-elementor' ), 'select', 'h3', [ 'options' => nexora_ph_ob_heading_options() ] );
		$c( $rep, 'body', esc_html__( 'Description', 'nexora-elementor' ), 'textarea' );
		$c( $rep, 'result', esc_html__( 'Result line', 'nexora-elementor' ), 'text' );
		$widget->add_control(
			'steps',
			[
				'label'         => esc_html__( 'Steps', 'nexora-elementor' ),
				'type'          => Controls_Manager::REPEATER,
				'render_type'   => 'template',
				'fields'        => $rep->get_controls(),
				'default'       => $d['steps'],
				'title_field'   => '{{{ number }}} — {{{ kicker }}}',
				'prevent_empty' => false,
			]
		);
		$widget->add_control( 'cm_solution_note', [ 'type' => Controls_Manager::RAW_HTML, 'raw' => esc_html__( 'The sticky panel has four designed scenes; step 1 shows scene 1 and so on. Edit the scene texts in the Panel scenes sections below.', 'nexora-elementor' ), 'content_classes' => 'elementor-descriptor' ] );
		$c( $widget, 'btn_text', esc_html__( 'Button text (empty hides it)', 'nexora-elementor' ), 'text', $d['btn_text'] );
		$c( $widget, 'btn_link', esc_html__( 'Button link', 'nexora-elementor' ), 'url', $d['btn_link'] );
		$widget->end_controls_section();

		$fields = include __DIR__ . '/scene-fields.php';
		$names  = [ 'Panel scene 1 (Relevance)', 'Panel scene 2 (Authority)', 'Panel scene 3 (Pipeline)', 'Panel scene 4 (Visibility)' ];
		foreach ( $names as $si => $label ) {
			$widget->start_controls_section( 'section_cm_solution_scene_' . ( $si + 1 ), [ 'label' => $label, 'tab' => Controls_Manager::TAB_CONTENT ] );
			foreach ( $fields as $id => $f ) {
				if ( $f[0] !== $si ) {
					continue;
				}
				if ( 'icon' === $f[3] ) {
					$c( $widget, $id, $f[1], 'select', $f[2], [ 'options' => nexora_ph_ob_icon_options() ] );
					continue;
				}
				$c( $widget, $id, $f[1], $f[3], $f[2], 'number' === $f[3] ? [ 'min' => 0, 'max' => 100 ] : [] );
			}
			$widget->end_controls_section();
		}
	}
}
