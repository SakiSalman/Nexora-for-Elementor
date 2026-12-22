<?php
/**
 * Content controls for OB Metrics.
 *
 * @param \Elementor\Widget_Base $widget Widget instance.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! function_exists( 'nexora_ph_ob_metrics_register_content_controls' ) ) {
	/**
	 * Register content controls.
	 *
	 * @param \Elementor\Widget_Base $widget Widget.
	 */
	function nexora_ph_ob_metrics_register_content_controls( $widget ): void {
		if ( ! $widget instanceof \Elementor\Widget_Base ) {
			return;
		}

		require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
		require_once __DIR__ . '/defaults.php';
		$d   = nexora_ph_ob_metrics_defaults();
		$c   = 'nexora_ph_ob_control';
		$pct = [ 'min' => 0, 'max' => 100, 'step' => 1 ];

		$widget->start_controls_section( 'section_schema', [ 'label' => esc_html__( 'Schema', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] );
		$widget->add_control( '_schema_version', [ 'type' => Controls_Manager::HIDDEN, 'default' => '1' ] );
		$widget->end_controls_section();

		nexora_ph_ob_header_controls( $widget, '', $d );

		$widget->start_controls_section( 'section_ob_metrics_card', [ 'label' => esc_html__( 'Scorecard', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] );
		$c( $widget, 'card_label', esc_html__( 'Card label', 'nexora-elementor' ), 'text', $d['card_label'] );
		$c( $widget, 'card_badge', esc_html__( 'Card badge', 'nexora-elementor' ), 'text', $d['card_badge'] );

		$widget->add_control( 'ob_t1_head', [ 'label' => esc_html__( 'Tile 1 — stacked bar', 'nexora-elementor' ), 'type' => Controls_Manager::HEADING, 'separator' => 'before' ] );
		$c( $widget, 't1_label', esc_html__( 'Label', 'nexora-elementor' ), 'text', $d['t1_label'] );
		$c( $widget, 't1_value', esc_html__( 'Value', 'nexora-elementor' ), 'text', $d['t1_value'] );
		$c( $widget, 't1_suffix', esc_html__( 'Value suffix', 'nexora-elementor' ), 'text', $d['t1_suffix'] );
		$c( $widget, 't1_segments', esc_html__( 'Segments', 'nexora-elementor' ), 'textarea', $d['t1_segments'], [ 'description' => esc_html__( 'One per line: Label | width %. Up to four colors, then they repeat.', 'nexora-elementor' ) ] );

		$widget->add_control( 'ob_t2_head', [ 'label' => esc_html__( 'Tile 2 — progress', 'nexora-elementor' ), 'type' => Controls_Manager::HEADING, 'separator' => 'before' ] );
		$c( $widget, 't2_label', esc_html__( 'Label', 'nexora-elementor' ), 'text', $d['t2_label'] );
		$c( $widget, 't2_value', esc_html__( 'Value', 'nexora-elementor' ), 'text', $d['t2_value'] );
		$c( $widget, 't2_suffix', esc_html__( 'Value suffix', 'nexora-elementor' ), 'text', $d['t2_suffix'] );
		$c( $widget, 't2_progress', esc_html__( 'Progress (%)', 'nexora-elementor' ), 'number', $d['t2_progress'], $pct );
		$c( $widget, 't2_note', esc_html__( 'Note', 'nexora-elementor' ), 'text', $d['t2_note'] );

		$widget->add_control( 'ob_t3_head', [ 'label' => esc_html__( 'Tile 3 — ring', 'nexora-elementor' ), 'type' => Controls_Manager::HEADING, 'separator' => 'before' ] );
		$c( $widget, 't3_value', esc_html__( 'Ring value text', 'nexora-elementor' ), 'text', $d['t3_value'] );
		$c( $widget, 't3_fill', esc_html__( 'Ring fill (%)', 'nexora-elementor' ), 'number', $d['t3_fill'], $pct );
		$c( $widget, 't3_label', esc_html__( 'Label', 'nexora-elementor' ), 'text', $d['t3_label'] );
		$c( $widget, 't3_note', esc_html__( 'Note', 'nexora-elementor' ), 'text', $d['t3_note'] );

		$widget->add_control( 'ob_t4_head', [ 'label' => esc_html__( 'Tile 4 — pipeline bars', 'nexora-elementor' ), 'type' => Controls_Manager::HEADING, 'separator' => 'before' ] );
		$c( $widget, 't4_label', esc_html__( 'Label', 'nexora-elementor' ), 'text', $d['t4_label'] );
		$c( $widget, 't4_rows', esc_html__( 'Bars', 'nexora-elementor' ), 'textarea', $d['t4_rows'], [ 'description' => esc_html__( 'One per line: Label | width % | value. The first bar is dark, the rest orange.', 'nexora-elementor' ) ] );
		$widget->end_controls_section();

		$widget->start_controls_section( 'section_ob_metrics_items', [ 'label' => esc_html__( 'Metric list', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] );
		$rep = new Repeater();
		$c( $rep, 'icon', esc_html__( 'Icon', 'nexora-elementor' ), 'select', 'chat', [ 'options' => nexora_ph_ob_icon_options() ] );
		$c( $rep, 'title', esc_html__( 'Title', 'nexora-elementor' ), 'text' );
		$c( $rep, 'html_tag', esc_html__( 'HTML Tag', 'nexora-elementor' ), 'select', 'h3', [ 'options' => nexora_ph_ob_heading_options() ] );
		$c( $rep, 'body', esc_html__( 'Description', 'nexora-elementor' ), 'textarea' );
		$widget->add_control(
			'items',
			[
				'label'         => esc_html__( 'Metrics', 'nexora-elementor' ),
				'type'          => Controls_Manager::REPEATER,
				'render_type'   => 'template',
				'fields'        => $rep->get_controls(),
				'default'       => $d['items'],
				'title_field'   => '{{{ title }}}',
				'prevent_empty' => false,
			]
		);
		$widget->end_controls_section();
	}
}
