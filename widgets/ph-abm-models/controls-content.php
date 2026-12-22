<?php
/**
 * Content controls for ABM Models.
 *
 * @param \Elementor\Widget_Base $widget Widget instance.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! function_exists( 'nexora_ph_abm_models_register_content_controls' ) ) {
	/**
	 * Register content controls.
	 *
	 * @param \Elementor\Widget_Base $widget Widget.
	 */
	function nexora_ph_abm_models_register_content_controls( $widget ): void {
		if ( ! $widget instanceof \Elementor\Widget_Base ) {
			return;
		}

		require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
		require_once __DIR__ . '/defaults.php';
		$d = nexora_ph_abm_models_defaults();
		$c = 'nexora_ph_ob_control';

		$widget->start_controls_section( 'section_schema', [ 'label' => esc_html__( 'Schema', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] );
		$widget->add_control( '_schema_version', [ 'type' => Controls_Manager::HIDDEN, 'default' => '1' ] );
		$widget->end_controls_section();

		$widget->start_controls_section( 'section_abm_models_header', [ 'label' => esc_html__( 'Header', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] );
		$c( $widget, 'heading_tag', esc_html__( 'HTML Tag', 'nexora-elementor' ), 'select', $d['heading_tag'], [ 'options' => nexora_ph_ob_heading_options() ] );
		$c( $widget, 'eyebrow', esc_html__( 'Eyebrow', 'nexora-elementor' ), 'text', $d['eyebrow'] );
		$c( $widget, 'heading', esc_html__( 'Heading', 'nexora-elementor' ), 'text', $d['heading'] );
		$c( $widget, 'highlight', esc_html__( 'Highlighted words', 'nexora-elementor' ), 'text', $d['highlight'] );
		$widget->end_controls_section();

		$widget->start_controls_section( 'section_abm_models_card', [ 'label' => esc_html__( 'Model card', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] );
		$c( $widget, 'card_label', esc_html__( 'Card label', 'nexora-elementor' ), 'text', $d['card_label'] );
		$c( $widget, 'card_badge', esc_html__( 'Card badge', 'nexora-elementor' ), 'text', $d['card_badge'] );
		$c( $widget, 'axis_left', esc_html__( 'Axis label left', 'nexora-elementor' ), 'text', $d['axis_left'] );
		$c( $widget, 'axis_right', esc_html__( 'Axis label right', 'nexora-elementor' ), 'text', $d['axis_right'] );
		$trep = new Repeater();
		$c( $trep, 'key', esc_html__( 'Ratio', 'nexora-elementor' ), 'text' );
		$c( $trep, 'title', esc_html__( 'Title', 'nexora-elementor' ), 'text' );
		$c( $trep, 'sub', esc_html__( 'Text', 'nexora-elementor' ), 'text' );
		$c( $trep, 'tag', esc_html__( 'Tag', 'nexora-elementor' ), 'text' );
		$widget->add_control(
			'tiers',
			[
				'label'         => esc_html__( 'Pyramid rows', 'nexora-elementor' ),
				'type'          => Controls_Manager::REPEATER,
				'render_type'   => 'template',
				'fields'        => $trep->get_controls(),
				'default'       => $d['tiers'],
				'title_field'   => '{{{ key }}} — {{{ title }}}',
				'prevent_empty' => false,
				'description'   => esc_html__( 'The design styles three widths (top, middle, base).', 'nexora-elementor' ),
			]
		);
		$c( $widget, 'pilot_bold', esc_html__( 'Footer bold text', 'nexora-elementor' ), 'text', $d['pilot_bold'] );
		$c( $widget, 'pilot_text', esc_html__( 'Footer text', 'nexora-elementor' ), 'text', $d['pilot_text'] );
		$widget->end_controls_section();

		$widget->start_controls_section( 'section_abm_models_list', [ 'label' => esc_html__( 'Models list', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] );
		$mrep = new Repeater();
		$c( $mrep, 'icon', esc_html__( 'Icon', 'nexora-elementor' ), 'select', 'target', [ 'options' => nexora_ph_ob_icon_options() ] );
		$c( $mrep, 'title', esc_html__( 'Title', 'nexora-elementor' ), 'text' );
		$c( $mrep, 'html_tag', esc_html__( 'HTML Tag', 'nexora-elementor' ), 'select', 'h3', [ 'options' => nexora_ph_ob_heading_options() ] );
		$c( $mrep, 'tag', esc_html__( 'Tag', 'nexora-elementor' ), 'text' );
		$c( $mrep, 'body', esc_html__( 'Description', 'nexora-elementor' ), 'textarea' );
		$c( $mrep, 'note', esc_html__( 'Account range note', 'nexora-elementor' ), 'text' );
		$widget->add_control(
			'models',
			[
				'label'         => esc_html__( 'Models', 'nexora-elementor' ),
				'type'          => Controls_Manager::REPEATER,
				'render_type'   => 'template',
				'fields'        => $mrep->get_controls(),
				'default'       => $d['models'],
				'title_field'   => '{{{ title }}}',
				'prevent_empty' => false,
			]
		);
		$widget->end_controls_section();
	}
}
