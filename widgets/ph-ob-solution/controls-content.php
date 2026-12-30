<?php
/**
 * Content controls for OB Solution.
 *
 * @param \Elementor\Widget_Base $widget Widget instance.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! function_exists( 'nexora_ph_ob_solution_register_content_controls' ) ) {
	/**
	 * Register content controls.
	 *
	 * @param \Elementor\Widget_Base $widget Widget.
	 */
	function nexora_ph_ob_solution_register_content_controls( $widget ): void {
		if ( ! $widget instanceof \Elementor\Widget_Base ) {
			return;
		}

		require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
		require_once __DIR__ . '/defaults.php';
		$d = nexora_ph_ob_solution_defaults();
		$c = 'nexora_ph_ob_control';
		require_once __DIR__ . '/defaults-abm.php';
		$a    = nexora_ph_ob_solution_abm_defaults();
		$obc  = [ 'solution_template!' => 'abm-plan' ];
		$abmc = [ 'solution_template' => 'abm-plan' ];
		$ob   = [ 'condition' => $obc ];
		$abm  = [ 'condition' => $abmc ];

		$widget->start_controls_section( 'section_schema', [ 'label' => esc_html__( 'Schema', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] );
		$widget->add_control( '_schema_version', [ 'type' => Controls_Manager::HIDDEN, 'default' => '1' ] );
		$widget->end_controls_section();

		$widget->start_controls_section( 'section_ob_solution_template', [ 'label' => esc_html__( 'Template style', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] );
		$c( $widget, 'solution_template', esc_html__( 'Template style', 'nexora-elementor' ), 'select', 'default', [ 'options' => [ 'default' => esc_html__( 'Default (GTM loop)', 'nexora-elementor' ), 'abm-plan' => esc_html__( 'Account plan card (ABM)', 'nexora-elementor' ) ] ] );
		$widget->end_controls_section();

		nexora_ph_ob_header_controls( $widget, '', $d, $obc );
		nexora_ph_ob_header_controls( $widget, 'abm_', $a, $abmc );

		$widget->start_controls_section( 'section_ob_solution_steps', [ 'label' => esc_html__( 'Steps', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] + $ob );
		$rep = new Repeater();
		$c( $rep, 'number', esc_html__( 'Number', 'nexora-elementor' ), 'text' );
		$c( $rep, 'kicker', esc_html__( 'Kicker', 'nexora-elementor' ), 'text' );
		$c( $rep, 'title', esc_html__( 'Title', 'nexora-elementor' ), 'text' );
		$c( $rep, 'html_tag', esc_html__( 'HTML Tag', 'nexora-elementor' ), 'select', 'h3', [ 'options' => nexora_ph_ob_heading_options() ] );
		$c( $rep, 'body', esc_html__( 'Description', 'nexora-elementor' ), 'textarea' );
		$widget->add_control(
			'steps',
			[
				'label'         => esc_html__( 'Steps', 'nexora-elementor' ),
				'type'          => Controls_Manager::REPEATER,
				'render_type'   => 'template',
				'fields'        => $rep->get_controls(),
				'default'       => $d['steps'],
				'title_field'   => '{{{ number }}} — {{{ title }}}',
				'prevent_empty' => false,
			]
		);
		$widget->end_controls_section();

		$widget->start_controls_section( 'section_ob_solution_abm_steps', [ 'label' => esc_html__( 'Steps', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] + $abm );
		$widget->add_control(
			'abm_steps',
			[
				'label'         => esc_html__( 'Steps', 'nexora-elementor' ),
				'type'          => Controls_Manager::REPEATER,
				'render_type'   => 'template',
				'fields'        => $rep->get_controls(),
				'default'       => $a['steps'],
				'title_field'   => '{{{ number }}} — {{{ title }}}',
				'prevent_empty' => false,
			]
		);
		$widget->end_controls_section();

		$widget->start_controls_section( 'section_ob_solution_button', [ 'label' => esc_html__( 'Button', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] );
		$c( $widget, 'btn_text', esc_html__( 'Button text', 'nexora-elementor' ), 'text', $d['btn_text'] );
		$c( $widget, 'btn_link', esc_html__( 'Button link', 'nexora-elementor' ), 'url', $d['btn_link'] );
		$widget->end_controls_section();

		$widget->start_controls_section( 'section_ob_solution_loop', [ 'label' => esc_html__( 'GTM loop visual', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] + $ob );
		$c( $widget, 'core_title', esc_html__( 'Center title', 'nexora-elementor' ), 'text', $d['core_title'] );
		$c( $widget, 'core_text', esc_html__( 'Center text', 'nexora-elementor' ), 'textarea', $d['core_text'] );
		$nrep = new Repeater();
		$c( $nrep, 'label', esc_html__( 'Label', 'nexora-elementor' ), 'text' );
		$c( $nrep, 'icon', esc_html__( 'Icon', 'nexora-elementor' ), 'select', 'target', [ 'options' => nexora_ph_ob_icon_options() ] );
		$widget->add_control(
			'nodes',
			[
				'label'         => esc_html__( 'Loop nodes', 'nexora-elementor' ),
				'type'          => Controls_Manager::REPEATER,
				'render_type'   => 'template',
				'fields'        => $nrep->get_controls(),
				'default'       => $d['nodes'],
				'title_field'   => '{{{ label }}}',
				'prevent_empty' => false,
				'description'   => esc_html__( 'The loop has four positions (top, right, bottom, left); the first four nodes are shown.', 'nexora-elementor' ),
			]
		);
		$c( $widget, 'tags', esc_html__( 'Check tags', 'nexora-elementor' ), 'textarea', $d['tags'], [ 'description' => esc_html__( 'One tag per line.', 'nexora-elementor' ) ] );
		$widget->end_controls_section();

		// Account plan card (ABM template style).
		$widget->start_controls_section( 'section_ob_solution_plan', [ 'label' => esc_html__( 'Account plan card', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT ] + $abm );
		$fields = [
			'plan_label'   => [ 'Card label', 'text' ],
			'plan_live'    => [ 'Live badge', 'text' ],
			'l1_k'         => [ 'Step 1 label', 'text' ],
			'l1_logo'      => [ 'Step 1 logo initials', 'text' ],
			'l1_name'      => [ 'Step 1 account name', 'text' ],
			'l1_meta'      => [ 'Step 1 account details', 'text' ],
			'l1_tier'      => [ 'Step 1 tier badge', 'text' ],
			'l1_fit_label' => [ 'Step 1 score label', 'text' ],
			'l1_fit'       => [ 'Step 1 score (0-100)', 'number' ],
			'l2_k'         => [ 'Step 2 label', 'text' ],
			'l2_roles'     => [ 'Step 2 roles', 'textarea', 'One per line: Initials | role | on (engaged).' ],
			'l2_sub'       => [ 'Step 2 note', 'text' ],
			'l3_k'         => [ 'Step 3 label', 'text' ],
			'l3_msgs'      => [ 'Step 3 messages', 'textarea', 'One per line: Role | message.' ],
			'l4_k'         => [ 'Step 4 label', 'text' ],
			'l4_title'     => [ 'Step 4 title', 'text' ],
			'l4_sub'       => [ 'Step 4 text', 'text' ],
		];
		foreach ( $fields as $id => $f ) {
			$extra = isset( $f[2] ) ? [ 'description' => $f[2], 'rows' => 6 ] : ( 'number' === $f[1] ? [ 'min' => 0, 'max' => 100 ] : [] );
			$c( $widget, 'abm_' . $id, $f[0], $f[1], $a[ $id ], $extra );
		}
		$widget->end_controls_section();
		require_once NEXORA_ELE_PATH . 'includes/ph-tpl.php';
		nexora_ph_tpl_setup( $widget, 'ph-ob-solution', 'solution_template', [ 'em' => esc_html__( 'Email Marketing', 'nexora-elementor' ) ] );
		nexora_ph_tpl_setup( $widget, 'ph-ob-solution', 'solution_template', [ 'gt' => esc_html__( 'Go-To-Market Services', 'nexora-elementor' ), 'fn' => esc_html__( 'Fintech Lead Generation', 'nexora-elementor' ), 'aw' => esc_html__( 'AI Workflow Automation', 'nexora-elementor' ) ] );
	}
}
