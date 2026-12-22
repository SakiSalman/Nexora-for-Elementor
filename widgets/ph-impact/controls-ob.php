<?php
/**
 * Content controls for the PH Impact "Brand protection tabs" template style (Template 2).
 *
 * Every tab owns its text, bullets and one visual; the visual type decides which visual fields show.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! function_exists( 'nexora_ph_impact_ob_register_controls' ) ) {
	/**
	 * Register Template 2 controls.
	 *
	 * @param \Elementor\Widget_Base $widget Widget.
	 */
	function nexora_ph_impact_ob_register_controls( $widget ): void {
		if ( ! $widget instanceof \Elementor\Widget_Base || ! class_exists( Repeater::class ) ) {
			return;
		}

		require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
		require_once __DIR__ . '/defaults-ob.php';
		require_once __DIR__ . '/defaults-abm.php';

		// Template 2 (Outbound brand protection) and Template 3 (ABM expertise) share one renderer and one control set.
		nexora_ph_impact_tabs_controls( $widget, 'ob_', nexora_ph_impact_ob_defaults(), [ 'impact_template' => 'ob-brand' ] );
		nexora_ph_impact_tabs_controls( $widget, 'abm_', nexora_ph_impact_abm_defaults(), [ 'impact_template' => 'abm-expertise' ] );
	}
}

if ( ! function_exists( 'nexora_ph_impact_tabs_controls' ) ) {
	/**
	 * Header + tabs repeater for one tab template style.
	 *
	 * @param \Elementor\Widget_Base $widget Widget.
	 * @param string                 $px     Control id prefix.
	 * @param array<string, mixed>   $d      Defaults.
	 * @param array<string, mixed>   $cond   Section condition.
	 */
	function nexora_ph_impact_tabs_controls( $widget, string $px, array $d, array $cond ): void {
		$c = 'nexora_ph_ob_control';

		nexora_ph_ob_header_controls( $widget, $px, $d, $cond );

		$widget->start_controls_section(
			'section_impact_' . $px . 'tabs',
			[
				'label'     => esc_html__( 'Tabs', 'nexora-elementor' ),
				'tab'       => Controls_Manager::TAB_CONTENT,
				'condition' => $cond,
			]
		);

		$c( $widget, $px . 'tabs_aria', esc_html__( 'Tab list label (screen readers)', 'nexora-elementor' ), 'text', $d['tabs_aria'] );

		$rep   = new Repeater();
		$lines = esc_html__( 'One item per line.', 'nexora-elementor' );
		$vis   = static function ( string $type ): array {
			return [ 'condition' => [ 'vis_type' => $type ] ];
		};
		$area  = static function ( string $help ) use ( $vis ) {
			return static function ( string $type ) use ( $vis, $help ): array {
				return array_merge( $vis( $type ), [ 'rows' => 5, 'description' => $help ] );
			};
		};

		$rep->add_control( 'ob_tab_head', [ 'label' => esc_html__( 'Tab and text', 'nexora-elementor' ), 'type' => Controls_Manager::HEADING ] );
		$c( $rep, 'tab_label', esc_html__( 'Tab label', 'nexora-elementor' ), 'text' );
		$c( $rep, 'tab_icon', esc_html__( 'Tab icon', 'nexora-elementor' ), 'select', 'shield', [ 'options' => nexora_ph_ob_icon_options() ] );
		$c( $rep, 'title', esc_html__( 'Title', 'nexora-elementor' ), 'text' );
		$c( $rep, 'html_tag', esc_html__( 'HTML Tag', 'nexora-elementor' ), 'select', 'h3', [ 'options' => nexora_ph_ob_heading_options() ] );
		$c( $rep, 'body', esc_html__( 'Description', 'nexora-elementor' ), 'textarea' );
		$c( $rep, 'bullets', esc_html__( 'Check list', 'nexora-elementor' ), 'textarea', null, [ 'rows' => 5, 'description' => $lines ] );

		$rep->add_control( 'ob_vis_head', [ 'label' => esc_html__( 'Visual card', 'nexora-elementor' ), 'type' => Controls_Manager::HEADING, 'separator' => 'before' ] );
		$c(
			$rep,
			'vis_type',
			esc_html__( 'Visual type', 'nexora-elementor' ),
			'select',
			'domain',
			[
				'options' => [
					'domain'  => esc_html__( 'Domain records', 'nexora-elementor' ),
					'list'    => esc_html__( 'List verification', 'nexora-elementor' ),
					'send'    => esc_html__( 'Inbox send control', 'nexora-elementor' ),
					'message' => esc_html__( 'Email review', 'nexora-elementor' ),
					'risk'    => esc_html__( 'Risk monitor', 'nexora-elementor' ),
					'committee' => esc_html__( 'Stakeholder table', 'nexora-elementor' ),
					'revenue'   => esc_html__( 'Revenue stats + columns', 'nexora-elementor' ),
					'owners'    => esc_html__( 'Account owners list', 'nexora-elementor' ),
				],
			]
		);
		$c( $rep, 'vis_label', esc_html__( 'Card label', 'nexora-elementor' ), 'text' );
		$c( $rep, 'vis_status', esc_html__( 'Status badge', 'nexora-elementor' ), 'text' );
		$c( $rep, 'vis_icon', esc_html__( 'Status icon', 'nexora-elementor' ), 'select', 'check', [ 'options' => nexora_ph_ob_icon_options() ] );

		// Domain records.
		$c( $rep, 'dom_name', esc_html__( 'Domain', 'nexora-elementor' ), 'text', null, $vis( 'domain' ) );
		$c( $rep, 'dom_sub', esc_html__( 'Domain note', 'nexora-elementor' ), 'text', null, $vis( 'domain' ) );
		$c( $rep, 'dom_records', esc_html__( 'Records', 'nexora-elementor' ), 'textarea', null, $area( esc_html__( 'One per line: Name | value | result.', 'nexora-elementor' ) )( 'domain' ) );

		// List verification.
		$c( $rep, 'list_big', esc_html__( 'Big numbers', 'nexora-elementor' ), 'textarea', null, $area( esc_html__( 'One per line: Number | label. The second number is orange.', 'nexora-elementor' ) )( 'list' ) );
		$c( $rep, 'list_bars', esc_html__( 'Bars', 'nexora-elementor' ), 'textarea', null, $area( esc_html__( 'One per line: Label | width % | value | color (g = green, a = amber, r = red).', 'nexora-elementor' ) )( 'list' ) );
		$c( $rep, 'list_checks', esc_html__( 'Check chips (optional)', 'nexora-elementor' ), 'textarea', null, $area( esc_html__( 'One per line. Leave empty for no chips. Leave Big numbers empty to show only the bars.', 'nexora-elementor' ) )( 'list' ) );

		// Stakeholder table.
		$c( $rep, 'tbl_rows', esc_html__( 'Stakeholders', 'nexora-elementor' ), 'textarea', null, $area( esc_html__( 'One per line: Initials | name | role | status | x (optional, dims the row).', 'nexora-elementor' ) )( 'committee' ) );
		$c( $rep, 'tbl_note', esc_html__( 'Warning note', 'nexora-elementor' ), 'text', null, $vis( 'committee' ) );

		// Revenue stats + columns.
		$c( $rep, 'rev_stats', esc_html__( 'Stats', 'nexora-elementor' ), 'textarea', null, $area( esc_html__( 'One per line: Value | label.', 'nexora-elementor' ) )( 'revenue' ) );
		$c( $rep, 'rev_cols', esc_html__( 'Columns', 'nexora-elementor' ), 'textarea', null, $area( esc_html__( 'One per line: Label | height %.', 'nexora-elementor' ) )( 'revenue' ) );

		// Account owners list.
		$c( $rep, 'seq_rows', esc_html__( 'Accounts', 'nexora-elementor' ), 'textarea', null, $area( esc_html__( 'One per line: Tag | account | note | state (done, now or empty) | icon (target, alert, clock, check...).', 'nexora-elementor' ) )( 'owners' ) );

		// Send control.
		$c( $rep, 'send_boxes', esc_html__( 'Inboxes', 'nexora-elementor' ), 'textarea', null, $area( esc_html__( 'One per line: Inbox | fill % | count | status | w (optional, warming color).', 'nexora-elementor' ) )( 'send' ) );
		$c( $rep, 'send_limits', esc_html__( 'Limits', 'nexora-elementor' ), 'textarea', null, $area( esc_html__( 'One per line: Number | label.', 'nexora-elementor' ) )( 'send' ) );

		// Email review.
		$c( $rep, 'mail_meta', esc_html__( 'Email meta', 'nexora-elementor' ), 'text', null, $vis( 'message' ) );
		$c( $rep, 'mail_subject_label', esc_html__( 'Subject label', 'nexora-elementor' ), 'text', 'Subject:', $vis( 'message' ) );
		$c( $rep, 'mail_subject', esc_html__( 'Email subject', 'nexora-elementor' ), 'text', null, $vis( 'message' ) );
		$c( $rep, 'mail_body', esc_html__( 'Email body', 'nexora-elementor' ), 'textarea', null, $area( esc_html__( 'One paragraph per line. Wrap words in [[double brackets]] to highlight them.', 'nexora-elementor' ) )( 'message' ) );
		$c( $rep, 'mail_checks', esc_html__( 'Review checks', 'nexora-elementor' ), 'textarea', null, $area( $lines )( 'message' ) );

		// Risk monitor.
		$c( $rep, 'risk_line', esc_html__( 'Threshold label', 'nexora-elementor' ), 'text', null, $vis( 'risk' ) );
		$c( $rep, 'risk_stats', esc_html__( 'Stats', 'nexora-elementor' ), 'textarea', null, $area( esc_html__( 'One per line: Value | label.', 'nexora-elementor' ) )( 'risk' ) );

		$widget->add_control(
			$px . 'tabs',
			[
				'label'         => esc_html__( 'Tabs', 'nexora-elementor' ),
				'type'          => Controls_Manager::REPEATER,
				'render_type'   => 'template',
				'fields'        => $rep->get_controls(),
				'default'       => $d['tabs'],
				'title_field'   => '{{{ tab_label }}}',
				'prevent_empty' => false,
			]
		);

		$widget->end_controls_section();
	}
}
