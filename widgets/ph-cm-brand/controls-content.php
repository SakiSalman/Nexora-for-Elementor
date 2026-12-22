<?php
/**
 * Content controls for CM Personal Brand.
 *
 * @param \Elementor\Widget_Base $widget Widget instance.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! function_exists( 'nexora_ph_cm_brand_register_content_controls' ) ) {
	/**
	 * Register content controls.
	 *
	 * @param \Elementor\Widget_Base $widget Widget.
	 */
	function nexora_ph_cm_brand_register_content_controls( $widget ): void {
		if ( ! $widget instanceof \Elementor\Widget_Base ) {
			return;
		}

		require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
		require_once __DIR__ . '/defaults.php';
		$d = nexora_ph_cm_brand_defaults();
		$c = 'nexora_ph_ob_control';

		$widget->start_controls_section( 'section_schema', [ 'label' => esc_html__( 'Schema', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] );
		$widget->add_control( '_schema_version', [ 'type' => Controls_Manager::HIDDEN, 'default' => '1' ] );
		$widget->end_controls_section();

		nexora_ph_ob_header_controls( $widget, '', $d );

		$widget->start_controls_section( 'section_cm_brand_points', [ 'label' => esc_html__( 'Points', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] );
		$rep = new Repeater();
		$c( $rep, 'number', esc_html__( 'Number', 'nexora-elementor' ), 'text' );
		$c( $rep, 'title', esc_html__( 'Title', 'nexora-elementor' ), 'text' );
		$c( $rep, 'html_tag', esc_html__( 'HTML Tag', 'nexora-elementor' ), 'select', 'h3', [ 'options' => nexora_ph_ob_heading_options() ] );
		$c( $rep, 'body', esc_html__( 'Description', 'nexora-elementor' ), 'textarea' );
		$widget->add_control(
			'items',
			[
				'label'         => esc_html__( 'Points', 'nexora-elementor' ),
				'type'          => Controls_Manager::REPEATER,
				'render_type'   => 'template',
				'fields'        => $rep->get_controls(),
				'default'       => $d['items'],
				'title_field'   => '{{{ number }}} — {{{ title }}}',
				'prevent_empty' => false,
			]
		);
		$c( $widget, 'btn_text', esc_html__( 'Button text (empty hides it)', 'nexora-elementor' ), 'text', $d['btn_text'] );
		$c( $widget, 'btn_link', esc_html__( 'Button link', 'nexora-elementor' ), 'url', $d['btn_link'] );
		$widget->end_controls_section();

		$widget->start_controls_section( 'section_cm_brand_profile', [ 'label' => esc_html__( 'Profile card', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] );
		$c( $widget, 'avatar', esc_html__( 'Avatar initials', 'nexora-elementor' ), 'text', $d['avatar'] );
		$c( $widget, 'name', esc_html__( 'Name', 'nexora-elementor' ), 'text', $d['name'] );
		$c( $widget, 'role', esc_html__( 'Headline', 'nexora-elementor' ), 'text', $d['role'] );
		$c( $widget, 'badge', esc_html__( 'Badge', 'nexora-elementor' ), 'text', $d['badge'] );
		$c( $widget, 'stats', esc_html__( 'Stats', 'nexora-elementor' ), 'textarea', $d['stats'], [ 'description' => esc_html__( 'One per line: Label | value | change.', 'nexora-elementor' ) ] );
		$c( $widget, 'chart_label', esc_html__( 'Chart label', 'nexora-elementor' ), 'text', $d['chart_label'] );
		$c( $widget, 'top_label', esc_html__( 'Top post label', 'nexora-elementor' ), 'text', $d['top_label'] );
		$c( $widget, 'top_text', esc_html__( 'Top post text', 'nexora-elementor' ), 'textarea', $d['top_text'] );
		$c( $widget, 'top_stats', esc_html__( 'Top post stats', 'nexora-elementor' ), 'textarea', $d['top_stats'], [ 'description' => esc_html__( 'One per line.', 'nexora-elementor' ) ] );
		$widget->end_controls_section();
	}
}
