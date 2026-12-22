<?php
/**
 * Default content for the PH Impact "Brand protection tabs" template style.
 * Design copy from the Outbound Marketing export (OB6 BRAND PROTECTION).
 *
 * Each tab picks one visual type; only that type's fields are used.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'nexora_ph_impact_ob_defaults' ) ) {
	/**
	 * The design defaults.
	 *
	 * @return array<string, mixed>
	 */
	function nexora_ph_impact_ob_defaults(): array {
		return array(
			'heading_tag' => 'h2',
			'eyebrow'     => 'Brand Protection',
			'heading'     => 'Avoid the mistakes that quietly',
			'highlight'   => 'ruin outbound results',
			'description' => 'Outbound only works while your domains, data, and reputation stay healthy. We build protection into every campaign before the first message goes out.',
			'tabs_aria'   => 'Brand protection areas',
			'tabs'        => array(
				array(
					'_id'         => 'ob_t0',
					'tab_label'   => 'Domain Safety',
					'tab_icon'    => 'shield',
					'title'       => 'Protect your sending domains',
					'html_tag'    => 'h3',
					'body'        => 'We reduce deliverability risk to your primary company domain. Each sending domain is authenticated, checked, and monitored before campaigns begin.',
					'bullets'     => "Configure SPF, DKIM, DMARC, domain alignment, DNS, and TLS.\nUse clearly branded secondary domains to reduce risk to your primary domain.\nCheck DNS records, tracking links, and mailbox settings.\nMonitor domain reputation and authentication issues throughout campaigns.",
					'vis_type'    => 'domain',
					'vis_label'   => 'Sending domain',
					'vis_status'  => 'Primary domain protected',
					'vis_icon'    => 'shield',
					'dom_name'    => 'get-yourbrand.com',
					'dom_sub'     => 'Secondary domain, 3 inboxes',
					'dom_records' => "SPF | v=spf1 include:_spf... | Pass\nDKIM | 2048-bit key | Pass\nDMARC | p=quarantine | Pass\nTracking | Custom domain | Pass\nTLS | Enforced | Pass",
				),
				array(
					'_id'        => 'ob_t1',
					'tab_label'  => 'List Quality',
					'tab_icon'   => 'filter',
					'title'      => 'Keep every prospect list clean',
					'html_tag'   => 'h3',
					'body'       => 'Bad data hurts more than reply rates. We verify every record before it enters a campaign, so bounces stay low and messages reach real decision-makers.',
					'bullets'    => "Verify every email address before launch.\nRemove risky catch-all, role-based, and invalid addresses.\nExclude current customers, open deals, and do-not-contact accounts.\nRefresh outdated records before each new campaign.",
					'vis_type'   => 'list',
					'vis_label'  => 'List verification',
					'vis_status' => 'Ready to send',
					'vis_icon'   => 'check',
					'list_big'   => "4,120 | Records checked\n3,790 | Cleared for outreach",
					'list_bars'  => "Valid | 92 | 92% | g\nCatch-all removed | 5 | 5% | a\nInvalid removed | 3 | 3% | r\nDuplicates and customers | 4 | 146 | r",
				),
				array(
					'_id'        => 'ob_t2',
					'tab_label'  => 'Send Control',
					'tab_icon'   => 'gauge',
					'title'      => 'Send at a pace inboxes trust',
					'html_tag'   => 'h3',
					'body'       => 'Volume spikes are the fastest way to burn a domain. We warm up every inbox and control daily limits so your outreach grows without raising flags.',
					'bullets'    => "Warm up new inboxes gradually before the first campaign.\nSet daily limits per inbox, per domain, and per LinkedIn profile.\nSpread volume across inboxes and send in the prospect’s business hours.\nScale volume only when health metrics stay strong.",
					'vis_type'   => 'send',
					'vis_label'  => 'Send control',
					'vis_status' => 'Business hours, local time',
					'vis_icon'   => 'clock',
					'send_boxes' => "alex@get-yourbrand.com | 93 | 28/30 | Warm\nsam@get-yourbrand.com | 100 | 30/30 | Warm\njo@try-yourbrand.com | 73 | 22/30 | Warming | w\nkim@try-yourbrand.com | 40 | 12/30 | Warming | w",
					'send_limits'=> "30 | Max sends per inbox a day\n25 | LinkedIn invites per profile a day",
				),
				array(
					'_id'          => 'ob_t3',
					'tab_label'    => 'Message Review',
					'tab_icon'     => 'eye',
					'title'        => 'Review every message before it goes out',
					'html_tag'     => 'h3',
					'body'         => 'AI helps us research and draft, but people approve what buyers read. Every sequence is checked for accuracy, tone, and personalization before launch.',
					'bullets'      => "Human review of every sequence before it goes live.\nCheck personalization fields and fallbacks for every record.\nRemove spam triggers, risky links, and heavy formatting.\nKeep claims accurate and every message on brand.",
					'vis_type'     => 'message',
					'vis_label'    => 'Message review',
					'vis_status'   => 'Approved by strategist',
					'vis_icon'     => 'check',
					'mail_meta'    => 'Email 1 of 4',
					'mail_subject' => 'month-end close at Northwind',
					'mail_body'    => "Hi Priya, noticed [[Northwind is hiring for AP]]. Sounds like a busy quarter.\nWhen teams grow like that, month-end approvals often turn into a lot of chasing. We put together a simple checklist that's helped a few finance teams [[close 2 to 3 days faster]].\nWant me to send it over?",
					'mail_checks'  => "Personal fields checked\nNo spam triggers\nClaims verified\nOn brand",
				),
				array(
					'_id'         => 'ob_t4',
					'tab_label'   => 'Risk Monitoring',
					'tab_icon'    => 'pulse',
					'title'       => 'Catch problems before they spread',
					'html_tag'    => 'h3',
					'body'        => 'We watch campaign health every day. If bounces, complaints, or blocklist hits rise, sending pauses before your reputation takes the damage.',
					'bullets'     => "Track bounce and spam complaint rates daily.\nRun blocklist checks for every sending domain.\nPause campaigns automatically when risk thresholds are crossed.\nShare a weekly health summary with your team.",
					'vis_type'    => 'risk',
					'vis_label'   => 'Risk monitor',
					'vis_status'  => 'All domains healthy',
					'vis_icon'    => 'pulse',
					'risk_line'   => 'Auto-pause threshold',
					'risk_stats'  => "0.9% | Bounce rate\n0.02% | Spam complaints\n0 | Blocklist hits",
				),
			),
		);
	}
}
