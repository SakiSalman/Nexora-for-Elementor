<?php
/**
 * Default content for the ABM Tech Stack "Layered stack" template style (CM10 TECH, Content Marketing design).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'nexora_ph_abm_tech_cm_defaults' ) ) {
	/**
	 * The design defaults.
	 *
	 * @return array<string, mixed>
	 */
	function nexora_ph_abm_tech_cm_defaults(): array {
		$layer = static function ( $id, $k, $icon, $title, $text, $tools ): array {
			return array(
				'_id'   => $id,
				'kicker' => $k,
				'icon'  => $icon,
				'title' => $title,
				'text'  => $text,
				'tools' => $tools,
			);
		};

		return array(
			'heading_tag' => 'h2',
			'eyebrow'     => 'Tech Stack',
			'heading'     => 'The content stack',
			'highlight'   => 'behind every piece',
			'description' => 'Research tools find the right topics, AI speeds up writing without losing your voice, and SEO, AEO, and distribution tools make sure the right buyers see it.',
			'layers'      => array(
				$layer( 'cm_l0', 'Layer 01', 'eye', 'Discover and strategy', 'Topic research, competitor analysis, keyword research, and search intent', "Semrush | tool-cm-semrush.png\nPerplexity | tool-cm-perplexity.png\nClay | tool-icon-ob-02.png\nApollo | tool-abm-apollo.png" ),
				$layer( 'cm_l1', 'Layer 02', 'pen', 'AI-assisted writing and editing', 'Drafting, editing, and originality and plagiarism checks', "Claude | tool-cm-claude.png\nChatGPT | tool-cm-chatgpt.png\nGrok | tool-cm-grok.png\nGrammarly | tool-cm-grammarly.png" ),
				$layer( 'cm_l2', 'Layer 03', 'target', 'SEO and AEO optimization', 'On-page and technical SEO, plus visibility in AI answers', "Search Console | tool-cm-search-console.png\nGoogle Analytics | tool-cm-google-analytics.png\nWordPress | tool-cm-wordpress.png\nWebflow | tool-cm-webflow.png" ),
				$layer( 'cm_l3', 'Layer 04', 'send', 'Design and distribution', 'Visuals, newsletters, LinkedIn, and outbound', "Canva | tool-cm-canva.png\nFigma | tool-cm-figma.png\nLinkedIn | tool-abm-salesnav.png\nSubstack | tool-cm-substack.png\nMailchimp | tool-cm-mailchimp.png\nHeyReach | tool-abm-heyreach.png\nlemlist | tool-abm-lemlist.png\nInstantly | tool-icon-ob-01.png" ),
				$layer( 'cm_l4', 'Layer 05', 'crm', 'CRM and reporting', 'Engagement signals, pipeline, and content planning', "HubSpot | tool-abm-hubspot.png\nAttio | tool-abm-attio.png\nSlack | tool-cm-slack.png\nClickUp | tool-cm-clickup.png\nNotion | tool-cm-notion.png\nGoogle Sheets | tool-cm-google-sheets.png" ),
			),
		);
	}
}
