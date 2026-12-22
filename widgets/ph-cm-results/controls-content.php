<?php
/**
 * Content controls for CM Results.
 *
 * @param \Elementor\Widget_Base $widget Widget instance.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! function_exists( 'nexora_ph_cm_results_register_content_controls' ) ) {
	/**
	 * Register content controls.
	 *
	 * @param \Elementor\Widget_Base $widget Widget.
	 */
	function nexora_ph_cm_results_register_content_controls( $widget ): void {
		if ( ! $widget instanceof \Elementor\Widget_Base ) {
			return;
		}

		require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
		require_once __DIR__ . '/defaults.php';
		$d = nexora_ph_cm_results_defaults();
		$c = 'nexora_ph_ob_control';

		$widget->start_controls_section( 'section_schema', [ 'label' => esc_html__( 'Schema', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] );
		$widget->add_control( '_schema_version', [ 'type' => Controls_Manager::HIDDEN, 'default' => '1' ] );
		$widget->end_controls_section();

		nexora_ph_ob_header_controls( $widget, '', $d );

		$widget->start_controls_section( 'section_cm_results_cases', [ 'label' => esc_html__( 'Case cards', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] );
		$rep = new Repeater();
		$c( $rep, 'avatar', esc_html__( 'Avatar initials', 'nexora-elementor' ), 'text' );
		$c( $rep, 'name', esc_html__( 'Name', 'nexora-elementor' ), 'text' );
		$c( $rep, 'meta', esc_html__( 'Market / region', 'nexora-elementor' ), 'text' );
		$c( $rep, 'growth', esc_html__( 'Growth (optional)', 'nexora-elementor' ), 'text' );
		$c( $rep, 'growth_note', esc_html__( 'Growth note', 'nexora-elementor' ), 'text' );
		$c( $rep, 'stats', esc_html__( 'Stats', 'nexora-elementor' ), 'textarea', null, [ 'description' => esc_html__( 'One per line: Value | label.', 'nexora-elementor' ) ] );
		$c( $rep, 'points', esc_html__( 'Results', 'nexora-elementor' ), 'textarea', null, [ 'description' => esc_html__( 'One per line.', 'nexora-elementor' ) ] );
		$widget->add_control(
			'cases',
			[
				'label'         => esc_html__( 'Cases', 'nexora-elementor' ),
				'type'          => Controls_Manager::REPEATER,
				'render_type'   => 'template',
				'fields'        => $rep->get_controls(),
				'default'       => $d['cases'],
				'title_field'   => '{{{ name }}}',
				'prevent_empty' => false,
			]
		);
		$widget->end_controls_section();

		$widget->start_controls_section( 'section_cm_results_quote', [ 'label' => esc_html__( 'Quote', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] );
		$c( $widget, 'quote', esc_html__( 'Quote', 'nexora-elementor' ), 'textarea', $d['quote'] );
		$c( $widget, 'quote_image', esc_html__( 'Photo', 'nexora-elementor' ), 'media', $d['quote_image'] );
		$c( $widget, 'quote_alt', esc_html__( 'Photo alt', 'nexora-elementor' ), 'text', $d['quote_alt'] );
		$c( $widget, 'quote_name', esc_html__( 'Name', 'nexora-elementor' ), 'text', $d['quote_name'] );
		$c( $widget, 'quote_role', esc_html__( 'Role', 'nexora-elementor' ), 'text', $d['quote_role'] );
		$c( $widget, 'quote_stat', esc_html__( 'Highlight', 'nexora-elementor' ), 'text', $d['quote_stat'] );
		$widget->end_controls_section();

		$widget->start_controls_section( 'section_cm_results_impacts', [ 'label' => esc_html__( 'Impact chips', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] );
		$c( $widget, 'impacts', esc_html__( 'Chips', 'nexora-elementor' ), 'textarea', $d['impacts'], [ 'rows' => 5, 'description' => esc_html__( 'One per line: icon | text. Icons: eye, chat, shield, layers, target, pulse, check, send, mail…', 'nexora-elementor' ) ] );
		$widget->end_controls_section();
	}
}
