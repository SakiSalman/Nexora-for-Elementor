<?php
/**
 * Content controls for CE Problem. Phase 2: every visible string is editable; defaults
 * are the design copy from defaults.php.
 *
 * @param \Elementor\Widget_Base $widget Widget instance.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! function_exists( 'nexora_ph_ce_problem_register_content_controls' ) ) {
	/**
	 * Register content controls.
	 *
	 * @param \Elementor\Widget_Base $widget Widget.
	 */
	function nexora_ph_ce_problem_register_content_controls( $widget ): void {
		if ( ! $widget instanceof \Elementor\Widget_Base ) {
			return;
		}

		// Pulled in here so the defaults function is available in this scope.
		require_once __DIR__ . '/defaults.php';

		$ce_d = nexora_ph_ce_problem_defaults();

		$widget->start_controls_section(
			'section_schema',
			[
				'label' => esc_html__( 'Schema', 'nexora-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$widget->add_control(
			'_schema_version',
			[
				'type'    => Controls_Manager::HIDDEN,
				'default' => '1',
			]
		);

		$widget->end_controls_section();


		$widget->start_controls_section(
			'section_problem_template',
			[
				'label' => esc_html__( 'Template style', 'nexora-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$widget->add_control(
			'problem_template',
			[
				'label'       => esc_html__( 'Template style', 'nexora-elementor' ),
				'type'        => Controls_Manager::SELECT,
				'render_type' => 'template',
				'default'     => 'default',
				'options'     => array(
					'default'  => esc_html__( 'Default (leak chart card)', 'nexora-elementor' ),
					'ob-audit' => esc_html__( 'Outbound health audit card', 'nexora-elementor' ),
					'cm-collage' => esc_html__( 'Problem list + collage (Content Marketing)', 'nexora-elementor' ),
				),
			]
		);

		$widget->end_controls_section();

		$widget->start_controls_section(
			'section_problem_header',
			[
				'label' => esc_html__( 'Header', 'nexora-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
				'condition' => array( 'problem_template!' => array( 'ob-audit', 'cm-collage' ) ),
			]
		);

		$widget->add_control(
			'problem_heading_tag',
			[
				'label'   => esc_html__( 'HTML Tag', 'nexora-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'options' => array(
					'h1'   => 'H1',
					'h2'   => 'H2',
					'h3'   => 'H3',
					'h4'   => 'H4',
					'h5'   => 'H5',
					'h6'   => 'H6',
					'p'    => 'p',
					'div'  => 'div',
					'span' => 'span',
				),
				'default' => $ce_d['heading_tag'],
			]
		);

		$widget->add_control(
			'problem_eyebrow',
			[
				'label'   => esc_html__( 'Eyebrow', 'nexora-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => $ce_d['eyebrow'],
				'dynamic' => array( 'active' => true ),
			]
		);

		$widget->add_control(
			'problem_heading',
			[
				'label'   => esc_html__( 'Heading', 'nexora-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => $ce_d['heading'],
				'dynamic' => array( 'active' => true ),
			]
		);

		$widget->add_control(
			'problem_highlight',
			[
				'label'       => esc_html__( 'Highlighted words', 'nexora-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => $ce_d['highlight'],
				'dynamic'     => array( 'active' => true ),
				'description' => esc_html__( 'Shown with the gradient inside the heading.', 'nexora-elementor' ),
			]
		);

		$widget->add_control(
			'problem_description',
			[
				'label'   => esc_html__( 'Description', 'nexora-elementor' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => $ce_d['description'],
				'dynamic' => array( 'active' => true ),
			]
		);

		$widget->end_controls_section();

		$widget->start_controls_section(
			'section_problem_chart',
			[
				'label' => esc_html__( 'Leak chart', 'nexora-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
				'condition' => array( 'problem_template!' => array( 'ob-audit', 'cm-collage' ) ),
			]
		);

		$widget->add_control(
			'problem_chart_label',
			[
				'label'   => esc_html__( 'Chart label', 'nexora-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => $ce_d['chart_label'],
				'dynamic' => array( 'active' => true ),
			]
		);

		$widget->add_control(
			'problem_leaks_label',
			[
				'label'   => esc_html__( 'Leaks label', 'nexora-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => $ce_d['leaks_label'],
				'dynamic' => array( 'active' => true ),
			]
		);

		$widget->add_control(
			'problem_footnote',
			[
				'label'   => esc_html__( 'Chart footnote', 'nexora-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => $ce_d['footnote'],
				'dynamic' => array( 'active' => true ),
			]
		);

		$chart_repeater = new Repeater();

		$chart_repeater->add_control(
			'bar_label',
			[
				'label'   => esc_html__( 'Bar label', 'nexora-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic' => array( 'active' => true ),
			]
		);

		$chart_repeater->add_control(
			'bar_width',
			[
				'label'       => esc_html__( 'Bar width (%)', 'nexora-elementor' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0,
				'max'         => 100,
				'step'        => 1,
				'default'     => '50',
				'description' => esc_html__( 'Width of the bar, 0 to 100.', 'nexora-elementor' ),
			]
		);

		$chart_repeater->add_control(
			'leak_label',
			[
				'label'       => esc_html__( 'Leak badge text', 'nexora-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'dynamic'     => array( 'active' => true ),
				'description' => esc_html__( 'Leave empty to hide the badge for this bar.', 'nexora-elementor' ),
			]
		);

		$widget->add_control(
			'problem_chart_rows',
			[
				'label'         => esc_html__( 'Chart bars', 'nexora-elementor' ),
				'type'          => Controls_Manager::REPEATER,
				'fields'        => $chart_repeater->get_controls(),
				'default'       => $ce_d['chart_rows'],
				'title_field'   => '{{{ bar_label }}}',
				'prevent_empty' => false,
				'render_type'   => 'template',
			]
		);

		$widget->end_controls_section();

		$widget->start_controls_section(
			'section_problem_rows',
			[
				'label' => esc_html__( 'Timeline steps', 'nexora-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
				'condition' => array( 'problem_template!' => array( 'ob-audit', 'cm-collage' ) ),
			]
		);

		$rows_repeater = new Repeater();

		$rows_repeater->add_control(
			'problem_num',
			[
				'label'   => esc_html__( 'Number', 'nexora-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic' => array( 'active' => true ),
			]
		);

		$rows_repeater->add_control(
			'problem_title',
			[
				'label'   => esc_html__( 'Title', 'nexora-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic' => array( 'active' => true ),
			]
		);

		$rows_repeater->add_control(
			'problem_body',
			[
				'label'   => esc_html__( 'Body', 'nexora-elementor' ),
				'type'    => Controls_Manager::TEXTAREA,
				'dynamic' => array( 'active' => true ),
			]
		);

		$widget->add_control(
			'problem_rows',
			[
				'label'       => esc_html__( 'Timeline steps', 'nexora-elementor' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $rows_repeater->get_controls(),
				'default'     => $ce_d['rows'],
				'title_field' => 'problem_title',
				'render_type' => 'template',
			]
		);

		$widget->end_controls_section();

		// Outbound health audit template style.
		require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
		require_once __DIR__ . '/defaults-ob.php';
		$ob   = nexora_ph_ce_problem_ob_defaults();
		$cond = array( 'problem_template' => 'ob-audit' );
		$c    = 'nexora_ph_ob_control';
		$pct  = array( 'min' => 0, 'max' => 100, 'step' => 1 );

		nexora_ph_ob_header_controls( $widget, 'ob_', $ob, $cond );

		$widget->start_controls_section( 'section_problem_ob_card', array( 'label' => esc_html__( 'Audit card', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT, 'condition' => $cond ) );
		$c( $widget, 'ob_card_label', esc_html__( 'Card label', 'nexora-elementor' ), 'text', $ob['card_label'] );
		$c( $widget, 'ob_card_badge', esc_html__( 'Warning badge', 'nexora-elementor' ), 'text', $ob['card_badge'] );
		$c( $widget, 'ob_score', esc_html__( 'Score', 'nexora-elementor' ), 'text', $ob['score'] );
		$c( $widget, 'ob_score_sub', esc_html__( 'Score caption', 'nexora-elementor' ), 'text', $ob['score_sub'] );
		$c( $widget, 'ob_score_fill', esc_html__( 'Ring fill (%)', 'nexora-elementor' ), 'number', $ob['score_fill'], $pct );
		$c( $widget, 'ob_sum_key', esc_html__( 'Summary label', 'nexora-elementor' ), 'text', $ob['sum_key'] );
		$c( $widget, 'ob_sum_status', esc_html__( 'Summary status', 'nexora-elementor' ), 'text', $ob['sum_status'] );
		$c( $widget, 'ob_sum_text', esc_html__( 'Summary text', 'nexora-elementor' ), 'textarea', $ob['sum_text'] );
		$c( $widget, 'ob_spark_label', esc_html__( 'Trend caption', 'nexora-elementor' ), 'text', $ob['spark_label'] );
		$c( $widget, 'ob_gauges', esc_html__( 'Gauges', 'nexora-elementor' ), 'textarea', $ob['gauges'], array( 'rows' => 6, 'description' => esc_html__( 'One per line: Title | value | tag | ring fill %.', 'nexora-elementor' ) ) );
		$c( $widget, 'ob_footnote', esc_html__( 'Card footnote', 'nexora-elementor' ), 'text', $ob['footnote'] );
		$widget->end_controls_section();

		$widget->start_controls_section( 'section_problem_ob_rows', array( 'label' => esc_html__( 'Timeline steps', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT, 'condition' => $cond ) );
		$widget->add_control(
			'ob_rows',
			array(
				'label'         => esc_html__( 'Timeline steps', 'nexora-elementor' ),
				'type'          => Controls_Manager::REPEATER,
				'fields'        => $rows_repeater->get_controls(),
				'default'       => $ob['rows'],
				'title_field'   => '{{{ problem_title }}}',
				'render_type'   => 'template',
				'prevent_empty' => false,
			)
		);
		$widget->end_controls_section();

		// Problem list + collage template style (Content Marketing).
		require_once __DIR__ . '/defaults-cm.php';
		$cmd  = nexora_ph_ce_problem_cm_defaults();
		$cmc  = array( 'problem_template' => 'cm-collage' );

		nexora_ph_ob_header_controls( $widget, 'cmp_', $cmd, $cmc );
		$widget->start_controls_section( 'section_problem_cm_hook', array( 'label' => esc_html__( 'Quote hook', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT, 'condition' => $cmc ) );
		$c( $widget, 'cmp_hook_lead', esc_html__( 'Hook text', 'nexora-elementor' ), 'text', $cmd['hook_lead'] );
		$c( $widget, 'cmp_hook_emph', esc_html__( 'Hook emphasis', 'nexora-elementor' ), 'text', $cmd['hook_emph'] );
		$widget->end_controls_section();

		$widget->start_controls_section( 'section_problem_cm_rows', array( 'label' => esc_html__( 'Problems', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT, 'condition' => $cmc ) );
		$cm_rep = new Repeater();
		$c( $cm_rep, 'number', esc_html__( 'Number', 'nexora-elementor' ), 'text' );
		$c( $cm_rep, 'title', esc_html__( 'Title', 'nexora-elementor' ), 'text' );
		$c( $cm_rep, 'html_tag', esc_html__( 'HTML Tag', 'nexora-elementor' ), 'select', 'h3', array( 'options' => nexora_ph_ob_heading_options() ) );
		$c( $cm_rep, 'body', esc_html__( 'Description', 'nexora-elementor' ), 'textarea' );
		$widget->add_control(
			'cmp_rows',
			array(
				'label'         => esc_html__( 'Problems', 'nexora-elementor' ),
				'type'          => Controls_Manager::REPEATER,
				'fields'        => $cm_rep->get_controls(),
				'default'       => $cmd['rows'],
				'title_field'   => '{{{ number }}} — {{{ title }}}',
				'render_type'   => 'template',
				'prevent_empty' => false,
			)
		);
		$widget->end_controls_section();

		$widget->start_controls_section( 'section_problem_cm_collage', array( 'label' => esc_html__( 'Collage', 'nexora-elementor' ), 'tab' => Controls_Manager::TAB_CONTENT, 'condition' => $cmc ) );
		$cm_fields = array(
			'doc_icon'    => array( 'Ideas card icon', 'select' ),
			'doc_title'   => array( 'Ideas card title', 'text' ),
			'doc_badge'   => array( 'Ideas card badge', 'text' ),
			'doc_items'   => array( 'Ideas', 'textarea', 'One per line. Add " | x" to strike one out.' ),
			'doc_note'    => array( 'Ideas card note', 'text' ),
			'chat'        => array( 'Chat messages', 'textarea', 'One per line: Initials | color (b or o) | name | message.' ),
			'chat_seen'   => array( 'Chat footer', 'text' ),
			'post_avatar' => array( 'Post avatar initials', 'text' ),
			'post_name'   => array( 'Post author', 'text' ),
			'post_time'   => array( 'Post time', 'text' ),
			'post_text'   => array( 'Post text', 'textarea' ),
			'post_stats'  => array( 'Post stats', 'textarea', 'One per line; the last line is highlighted.' ),
			'ai_icon'     => array( 'AI card icon', 'select' ),
			'ai_label'    => array( 'AI card label', 'text' ),
			'ai_question' => array( 'AI question', 'text' ),
			'ai_answer'   => array( 'AI answer', 'textarea', 'Wrap names in [[double brackets]] to bold them.' ),
			'ai_miss'     => array( 'AI warning', 'text' ),
		);
		foreach ( $cm_fields as $id => $fd ) {
			$c( $widget, 'cmp_' . $id, $fd[0], $fd[1], $cmd[ $id ], 'select' === $fd[1] ? array( 'options' => nexora_ph_ob_icon_options() ) : ( isset( $fd[2] ) ? array( 'description' => $fd[2] ) : array() ) );
		}
		$widget->end_controls_section();
		require_once NEXORA_ELE_PATH . 'includes/ph-tpl.php';
		nexora_ph_tpl_setup( $widget, 'ph-ce-problem', 'problem_template', [ 'em' => esc_html__( 'Email Marketing', 'nexora-elementor' ), 'at' => esc_html__( 'Attio CRM Setup', 'nexora-elementor' ), 'hs' => esc_html__( 'HubSpot CRM Consulting', 'nexora-elementor' ) ] );
		nexora_ph_tpl_setup( $widget, 'ph-ce-problem', 'problem_template', [ 'gt' => esc_html__( 'Go-To-Market Services', 'nexora-elementor' ), 'fn' => esc_html__( 'Fintech Lead Generation', 'nexora-elementor' ), 'aw' => esc_html__( 'AI Workflow Automation', 'nexora-elementor' ) ] );
	}
}
