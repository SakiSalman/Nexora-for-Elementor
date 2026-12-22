<?php
/**
 * Default content for the PH Impact "Template 3: ABM expertise tabs" style (ABM6 EXPERTISE).
 * Generated from dist/ABM Services/goldens/abm-expertise.html; same renderer as Template 2.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'nexora_ph_impact_abm_defaults' ) ) {
	/**
	 * The design defaults.
	 *
	 * @return array<string, mixed>
	 */
	function nexora_ph_impact_abm_defaults(): array {
		return array(
			'heading_tag' => 'h2',
			'eyebrow'     => 'ABM Expertise',
			'heading'     => 'Where expert ABM work',
			'highlight'   => 'makes the real difference',
			'description' => 'ABM rewards careful decisions before, during, and after launch. These are the five areas where experience protects your budget and your pipeline.',
			'tabs_aria'   => 'ABM expertise areas',
			'tabs'        => array(
				array(
					'_id'         => 'abm_x0',
					'tab_label'   => 'Deal Fit',
					'tab_icon'    => 'gauge',
					'title'       => 'Prove ABM is worth the spend',
					'html_tag'    => 'h3',
					'body'        => 'Before launch, we test whether deal value, market size, sales capacity, and buying complexity justify focused account based marketing services.',
					'bullets'     => "Compare expected deal value with research, tooling, and campaign costs.\nConfirm the market is focused enough to support named account targeting.\nMatch account volume to the sales capacity available for proper follow-up.\nSet exit rules before weak-fit accounts keep consuming time and budget.",
					'vis_label'   => 'ABM fit check',
					'vis_icon'    => 'check',
					'vis_status'  => 'ABM is worth it',
					'vis_type'    => 'list',
					'list_big'    => "\$48K | Average deal value\n\$1.9K | Cost per target account",
					'list_bars'   => "Market focus | 86 | Strong | g\nSales capacity | 74 | 40 / rep | g\nBuying complexity | 62 | High | a",
					'list_checks' => "Exit rules set\nPilot first",
				),
				array(
					'_id'        => 'abm_x1',
					'tab_label'  => 'Buying Risk',
					'tab_icon'   => 'shield',
					'title'      => 'Stop deals from hanging on one contact',
					'html_tag'   => 'h3',
					'body'       => 'Most stalled ABM deals rely on a single champion. We map and engage the wider buying group, so one quiet contact never stops the whole account.',
					'bullets'    => "Map every role that can approve, influence, or block the deal.\nEngage at least three stakeholders in each priority account.\nFlag single-threaded accounts before momentum drops.\nPlan a route to the economic buyer from day one.",
					'vis_label'  => 'Stakeholder coverage',
					'vis_icon'   => 'users',
					'vis_status' => '4 of 6 roles',
					'vis_type'   => 'committee',
					'tbl_rows'   => "CF | CFO | Economic buyer | Engaged\nVO | VP Operations | Champion | Engaged\nIT | IT Lead | Technical evaluator | Engaged\nPR | Procurement | Possible blocker | Next to reach | x",
					'tbl_note'   => 'Single-threaded deals are flagged before they stall',
				),
				array(
					'_id'         => 'abm_x2',
					'tab_label'   => 'Signal Quality',
					'tab_icon'    => 'pulse',
					'title'       => 'Act on signals that actually mean something',
					'html_tag'    => 'h3',
					'body'        => 'Not every click is buying intent. We score signals by strength, account fit, and timing, so your team follows up on the ones worth acting on.',
					'bullets'     => "Combine website, intent, hiring, and engagement signals per account.\nWeight signals by strength instead of counting every action.\nFilter out noise such as single visits and bot traffic.\nSend only meaningful signals to sales, with context attached.",
					'vis_label'   => 'Signal scoring',
					'vis_icon'    => 'pulse',
					'vis_status'  => 'Noise filtered',
					'vis_type'    => 'list',
					'list_big'    => '',
					'list_bars'   => "Pricing page, 3 visits | 92 | High | g\nHiring for RevOps | 78 | High | g\nWebinar attended | 52 | Medium | a\nSingle blog view | 14 | Ignored | r",
					'list_checks' => "Matched to account\nMatched to role\nTimed",
				),
				array(
					'_id'        => 'abm_x3',
					'tab_label'  => 'Revenue Proof',
					'tab_icon'   => 'chart',
					'title'      => 'Show what ABM adds to revenue',
					'html_tag'   => 'h3',
					'body'       => 'ABM should be judged on pipeline, not impressions. We connect account engagement to opportunities and revenue in your CRM.',
					'bullets'    => "Track engaged accounts, meetings, and opportunities by tier.\nCompare target accounts against your non-ABM baseline.\nReport pipeline created and revenue won from the program.\nUse the results to decide where to invest next quarter.",
					'vis_label'  => 'ABM revenue view',
					'vis_icon'   => 'chart',
					'vis_status' => 'Last 2 quarters',
					'vis_type'   => 'revenue',
					'rev_stats'  => "64 | Accounts engaged\n18 | Opportunities\n\$860K | Pipeline created",
					'rev_cols'   => "Q1 | 30\nQ2 | 44\nQ3 | 58\nQ4 | 76\nQ5 | 94",
				),
				array(
					'_id'        => 'abm_x4',
					'tab_label'  => 'Account Control',
					'tab_icon'   => 'connect',
					'title'      => 'Keep every account owned and moving',
					'html_tag'   => 'h3',
					'body'       => 'Good accounts go cold when nobody owns the next step. We give every target account an owner, a next action, and a follow-up deadline.',
					'bullets'    => "Assign a clear owner to every target account.\nRoute new signals to that owner in real time.\nSet follow-up time limits so warm accounts are never left waiting.\nReview stalled accounts weekly and agree the next play.",
					'vis_label'  => 'Account ownership',
					'vis_icon'   => 'check',
					'vis_status' => 'Every account owned',
					'vis_type'   => 'owners',
					'seq_rows'   => "Tier 1 | Northwind Logistics | Owner: Sarah, AE | done | target\nTier 1 | Brightlane Health | Owner: Daniel, AE | done | target\nTier 2 | Oakfield Group | Signal waiting 2 days | now | alert\nTier 2 | Loopwise | Next step: Thursday |  | clock",
				),
			),
		);
	}
}
