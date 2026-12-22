<?php
/**
 * Default content for ABM Tech Stack — design copy from the ABM Services export (ABM8 TECH).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'nexora_ph_abm_tech_defaults' ) ) {
	/**
	 * The design defaults.
	 *
	 * @return array<string, mixed>
	 */
	function nexora_ph_abm_tech_defaults(): array {
		if ( ! function_exists( 'nexora_ph_ob_media' ) ) {
			require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
		}
		$img   = 'nexora_ph_ob_media';
		$stage = static function ( $id, $k, $icon, array $tools, $names, $text ) use ( $img ): array {
			$row = array(
				'_id'    => $id,
				'kicker' => $k,
				'icon'   => $icon,
				'names'  => $names,
				'text'   => $text,
			);
			foreach ( $tools as $i => $tool ) {
				$row[ 'tool' . ( $i + 1 ) . '_image' ] = $img( $tool[0] );
				$row[ 'tool' . ( $i + 1 ) . '_alt' ]   = $tool[1];
			}
			return $row;
		};
		$more = array();
		foreach ( array( 'r0-00', 'r0-01', 'r0-02', 'r0-03', 'r0-06', 'r0-07', 'r0-09', 'r1-00', 'r1-01', 'r1-02', 'r1-03' ) as $i => $f ) {
			$more[] = array(
				'_id'   => 'abm_m' . $i,
				'image' => $img( 'tool-icon-' . $f . '.png' ),
			);
		}

		return array(
			'heading_tag' => 'h2',
			'eyebrow'     => 'Tech stack',
			'heading'     => 'The ABM tech stack',
			'highlight'   => 'behind every target account',
			'description' => 'Research, data, multichannel outreach and CRM, connected so every account has one clear record and next step.',
			'stages'      => array(
				$stage( 'abm_c0', '01 Research', 'compass', array( array( 'tool-icon-ob-02.png', 'Clay' ), array( 'tool-abm-salesnav.png', 'LinkedIn Sales Navigator' ), array( 'tool-abm-apify.png', 'Apify' ) ), 'Clay · Sales Navigator · Apify', 'Finds and enriches best-fit accounts, adds news, hiring and intent.' ),
				$stage( 'abm_c1', '02 Data', 'users', array( array( 'tool-abm-apollo.png', 'Apollo.io' ), array( 'tool-abm-icypeas.png', 'Icypeas' ), array( 'tool-abm-prospeo.png', 'Prospeo' ) ), 'Apollo · Icypeas · Prospeo', 'Finds verified contacts for every role in the buying committee.' ),
				$stage( 'abm_c2', '03 Outreach', 'send', array( array( 'tool-abm-lemlist.png', 'lemlist' ), array( 'tool-abm-heyreach.png', 'HeyReach' ), array( 'tool-icon-ob-01.png', 'Instantly' ) ), 'lemlist · HeyReach · Instantly', 'Runs email and LinkedIn touches under one account plan.' ),
				$stage( 'abm_c3', '04 CRM', 'crm', array( array( 'tool-abm-hubspot.png', 'HubSpot' ), array( 'tool-abm-attio.png', 'Attio' ), array( 'tool-abm-zoho.png', 'Zoho' ) ), 'HubSpot · Attio · Zoho', 'Keeps one account record, alerts sales and tracks pipeline.' ),
			),
			'end_title'   => 'Target account',
			'end_text'    => 'One record, one owner, one next step',
			'more_label'  => 'Plus the tools we connect around it',
			'more'        => $more,
		);
	}
}
