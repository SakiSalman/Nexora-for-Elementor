<?php
/**
 * Default content for the CE Problem "Problem list + collage" template style (CM3 PROBLEM, Content Marketing design).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'nexora_ph_ce_problem_cm_defaults' ) ) {
	/**
	 * The design defaults.
	 *
	 * @return array<string, mixed>
	 */
	function nexora_ph_ce_problem_cm_defaults(): array {
		return array(
			'heading_tag' => 'h2',
			'eyebrow'     => 'The Problem',
			'hook_lead'   => 'Posting is easy.',
			'hook_emph'   => 'Getting pipeline from it is not.',
			'heading'     => 'Why your content fails to create',
			'highlight'   => 'qualified conversations',
			'description' => 'Most B2B teams can publish. Few create content consistently enough to build visibility, earn trust, and generate qualified leads.',
			'rows'        => array(
				array(
					'_id'      => 'cm_p0',
					'number'   => '01',
					'title'    => 'No clear content strategy',
					'html_tag' => 'h3',
					'body'     => 'Without a plan, topics feel random. Your content misses real buyer pain points, priorities, and business goals, so it never builds momentum.',
				),
				array(
					'_id'      => 'cm_p1',
					'number'   => '02',
					'title'    => 'Content that does not generate leads',
					'html_tag' => 'h3',
					'body'     => 'Views and traffic alone do not create growth. If content does not reach the right prospects or start conversations, it will not fill your pipeline.',
				),
				array(
					'_id'      => 'cm_p2',
					'number'   => '03',
					'title'    => 'No dedicated team or time for content',
					'html_tag' => 'h3',
					'body'     => 'Consistent content takes research, writing, editing, and distribution. Without time or support, your LinkedIn, newsletter, and website go quiet.',
				),
				array(
					'_id'      => 'cm_p3',
					'number'   => '04',
					'title'    => 'Slow to build visibility and authority',
					'html_tag' => 'h3',
					'body'     => 'Growing brands need consistent, relevant content to earn trust. Without it, social visibility, buyer trust, and search presence take far longer to grow.',
				),
			),
			'doc_icon'    => 'document',
			'doc_title'   => 'Content ideas (v7)',
			'doc_badge'   => 'Draft',
			'doc_items'   => "Post about the office party?\nShare the new feature\nSomething about AI\nIndustry news roundup | x",
			'doc_note'    => 'No topic linked to a buyer problem',
			'chat'        => "MK | b | Marketing | Who is writing this week’s post?\nCE | o | CEO | No time this week. Skip it?",
			'chat_seen'   => 'Seen 2d ago',
			'post_avatar' => 'YB',
			'post_name'   => 'Your Brand',
			'post_time'   => '3 weeks ago',
			'post_text'   => 'We are hiring! Join our amazing team 🚀',
			'post_stats'  => "👍 11\n0 comments\n0 leads",
			'ai_icon'     => 'sparkle',
			'ai_label'    => 'AI answer',
			'ai_question' => 'Best B2B onboarding experts?',
			'ai_answer'   => 'Top names include [[Competitor A]] and [[Competitor B]].',
			'ai_miss'     => 'Your brand not mentioned',
		);
	}
}
