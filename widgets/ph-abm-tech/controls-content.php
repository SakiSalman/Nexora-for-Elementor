<?php
/**
 * Content controls for ABM Tech Stack.
 *
 * @param \Elementor\Widget_Base $widget Widget instance.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! function_exists( 'nexora_ph_abm_tech_register_content_controls' ) ) {
	/**
	 * Register content controls.
	 *
	 * @param \Elementor\Widget_Base $widget Widget.
	 */
	function nexora_ph_abm_tech_register_content_controls( $widget ): void {
		if ( ! $widget instanceof \Elementor\Widget_Base ) {
			return;
		}

		require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
		require_once __DIR__ . '/defaults.php';
		$d = nexora_ph_abm_tech_defaults();
		$c = 'nexora_ph_ob_control';

		$widget->start_controls_section( 'section_schema', [ 'label' => esc_html__( 'Schema', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] );
		$widget->add_control( '_schema_version', [ 'type' => Controls_Manager::HIDDEN, 'default' => '1' ] );
		$widget->end_controls_section();

		require_once __DIR__ . '/defaults-cm.php';
		$cm   = nexora_ph_abm_tech_cm_defaults();
		$defc = [ 'tech_template' => 'default' ];
		$cmc  = [ 'tech_template' => 'cm-layers' ];

		$widget->start_controls_section( 'section_abm_tech_template', [ 'label' => esc_html__( 'Template style', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] );
		$c( $widget, 'tech_template', esc_html__( 'Template style', 'nexora-elementor' ), 'select', 'default', [ 'options' => [ 'default' => esc_html__( 'Default (stage flow)', 'nexora-elementor' ), 'cm-layers' => esc_html__( 'Layered stack (Content Marketing)', 'nexora-elementor' ), 'em' => esc_html__( 'Email Marketing', 'nexora-elementor' ) ] ] );
		$widget->end_controls_section();

		nexora_ph_ob_header_controls( $widget, '', $d, $defc );
		nexora_ph_ob_header_controls( $widget, 'cmt_', $cm, $cmc );

		$widget->start_controls_section( 'section_abm_tech_cm_layers', [ 'label' => esc_html__( 'Stack layers', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT, 'condition' => $cmc ] );
		$lrep = new Repeater();
		$c( $lrep, 'kicker', esc_html__( 'Layer label', 'nexora-elementor' ), 'text' );
		$c( $lrep, 'icon', esc_html__( 'Icon', 'nexora-elementor' ), 'select', 'eye', [ 'options' => nexora_ph_ob_icon_options() ] );
		$c( $lrep, 'title', esc_html__( 'Title', 'nexora-elementor' ), 'text' );
		$c( $lrep, 'text', esc_html__( 'Text', 'nexora-elementor' ), 'text' );
		$c( $lrep, 'tools', esc_html__( 'Tools', 'nexora-elementor' ), 'textarea', null, [ 'rows' => 8, 'description' => esc_html__( 'One per line: Name | image. The image is a plugin file name (as in the defaults) or an image URL from the Media Library; leave it empty for a text-only chip.', 'nexora-elementor' ) ] );
		$widget->add_control(
			'cmt_layers',
			[
				'label'         => esc_html__( 'Layers', 'nexora-elementor' ),
				'type'          => Controls_Manager::REPEATER,
				'render_type'   => 'template',
				'fields'        => $lrep->get_controls(),
				'default'       => $cm['layers'],
				'title_field'   => '{{{ kicker }}} — {{{ title }}}',
				'prevent_empty' => false,
			]
		);
		$widget->end_controls_section();

		$widget->start_controls_section( 'section_abm_tech_stages', [ 'label' => esc_html__( 'Stack stages', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT, 'condition' => $defc ] );
		$rep = new Repeater();
		$c( $rep, 'kicker', esc_html__( 'Stage label', 'nexora-elementor' ), 'text' );
		$c( $rep, 'icon', esc_html__( 'Icon', 'nexora-elementor' ), 'select', 'compass', [ 'options' => nexora_ph_ob_icon_options() ] );
		for ( $n = 1; $n <= 3; $n++ ) {
			/* translators: %d: tool number */
			$c( $rep, 'tool' . $n . '_image', sprintf( esc_html__( 'Tool %d logo', 'nexora-elementor' ), $n ), 'media' );
			/* translators: %d: tool number */
			$c( $rep, 'tool' . $n . '_alt', sprintf( esc_html__( 'Tool %d name (alt)', 'nexora-elementor' ), $n ), 'text' );
		}
		$c( $rep, 'names', esc_html__( 'Tool names line', 'nexora-elementor' ), 'text' );
		$c( $rep, 'text', esc_html__( 'Description', 'nexora-elementor' ), 'textarea' );
		$widget->add_control(
			'stages',
			[
				'label'         => esc_html__( 'Stages', 'nexora-elementor' ),
				'type'          => Controls_Manager::REPEATER,
				'render_type'   => 'template',
				'fields'        => $rep->get_controls(),
				'default'       => $d['stages'],
				'title_field'   => '{{{ kicker }}}',
				'prevent_empty' => false,
				'description'   => esc_html__( 'Up to three tool logos per stage; empty logos are skipped.', 'nexora-elementor' ),
			]
		);
		$c( $widget, 'end_title', esc_html__( 'End card title', 'nexora-elementor' ), 'text', $d['end_title'] );
		$c( $widget, 'end_text', esc_html__( 'End card text', 'nexora-elementor' ), 'text', $d['end_text'] );
		$widget->end_controls_section();

		$widget->start_controls_section( 'section_abm_tech_more', [ 'label' => esc_html__( 'More tools row', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT, 'condition' => $defc ] );
		$c( $widget, 'more_label', esc_html__( 'Label', 'nexora-elementor' ), 'text', $d['more_label'] );
		$mrep = new Repeater();
		$c( $mrep, 'image', esc_html__( 'Tool icon', 'nexora-elementor' ), 'media' );
		$widget->add_control(
			'more',
			[
				'label'         => esc_html__( 'Tool icons', 'nexora-elementor' ),
				'type'          => Controls_Manager::REPEATER,
				'render_type'   => 'template',
				'fields'        => $mrep->get_controls(),
				'default'       => $d['more'],
				'title_field'   => '<img src="{{ image.url }}" style="height:18px;vertical-align:middle"> Icon',
				'prevent_empty' => false,
			]
		);
		$widget->end_controls_section();
		require_once NEXORA_ELE_PATH . 'includes/ph-tpl.php';
		nexora_ph_tpl_register( $widget, 'ph-abm-tech', 'em', [ 'tech_template' => 'em' ] );
		nexora_ph_tpl_setup( $widget, 'ph-abm-tech', 'tech_template', [ 'gt' => esc_html__( 'Go-To-Market Services', 'nexora-elementor' ), 'fn' => esc_html__( 'Fintech Lead Generation', 'nexora-elementor' ), 'aw' => esc_html__( 'AI Workflow Automation', 'nexora-elementor' ) ] );
	}
}
