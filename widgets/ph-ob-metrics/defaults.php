<?php
/**
 * Default content for OB Metrics — design copy from the Outbound Marketing export (OB9 METRICS).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'nexora_ph_ob_metrics_defaults' ) ) {
	/**
	 * The design defaults.
	 *
	 * @return array<string, mixed>
	 */
	function nexora_ph_ob_metrics_defaults(): array {
		return array(
			'heading_tag'  => 'h2',
			'eyebrow'      => 'Performance Tracking',
			'heading'      => 'The metrics that show your',
			'highlight'    => 'outbound marketing impact',
			'description'  => 'We report on the numbers that show real pipeline progress, not just how many messages went out.',
			'card_label'   => 'Outbound scorecard',
			'card_badge'   => 'Last 30 days',
			't1_label'     => 'Reply quality',
			't1_value'     => '38%',
			't1_suffix'    => 'positive',
			't1_segments'  => "Positive | 38\nNeutral | 27\nNot now | 21\nAuto | 14",
			't2_label'     => 'Qualified meetings',
			't2_value'     => '24',
			't2_suffix'    => 'of 31 booked',
			't2_progress'  => '77',
			't2_note'      => '7 low-fit calls kept out of the report',
			't3_value'     => '86%',
			't3_fill'      => '86',
			't3_label'     => 'Attendance',
			't3_note'      => '21 attended, 3 rescheduled',
			't4_label'     => 'Pipeline from outbound',
			't4_rows'      => "Created | 100 | \$420K\nWon | 23 | \$96K",
			'items'        => array(
				array(
					'_id'      => 'ob_m0',
					'icon'     => 'chat',
					'title'    => 'Measure positive reply quality',
					'html_tag' => 'h3',
					'body'     => 'We separate genuine interest from polite, negative, or automated replies. This shows whether your messages and targeting are working.',
				),
				array(
					'_id'      => 'ob_m1',
					'icon'     => 'target',
					'title'    => 'Track qualified sales meetings',
					'html_tag' => 'h3',
					'body'     => 'Only meetings that match your ICP and show buying intent count as qualified. Low-fit calls never inflate your campaign reports.',
				),
				array(
					'_id'      => 'ob_m2',
					'icon'     => 'calendar',
					'title'    => 'Track meeting attendance rates',
					'html_tag' => 'h3',
					'body'     => 'We track booked meetings, show rates, and no-shows. This tells us whether reminders, timing, and the meeting value are strong enough.',
				),
				array(
					'_id'      => 'ob_m3',
					'icon'     => 'trophy',
					'title'    => 'Track pipeline created and won',
					'html_tag' => 'h3',
					'body'     => 'With CRM access, we connect meetings to opportunities, pipeline, and closed-won revenue. This shows the return on your outbound investment.',
				),
			),
		);
	}
}
