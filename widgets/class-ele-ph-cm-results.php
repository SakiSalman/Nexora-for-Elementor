<?php
/**
 * CM Results widget (Content Marketing design).
 *
 * Markup and CSS come from the Content Marketing design export; every string, link and image is a control.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once dirname( __DIR__ ) . '/includes/class-widget-base.php';
require_once __DIR__ . '/ph-cm-results/controls-content.php';

if ( ! class_exists( 'Nexora_PH_CM_Results_Widget', false ) ) {

	/**
	 * CM Results.
	 */
	class Nexora_PH_CM_Results_Widget extends Nexora_Ele_Widget_Base {

		/**
		 * Widget name.
		 */
		public function get_name(): string {
			return 'ele-ph-cm-results';
		}

		/**
		 * Widget title.
		 */
		public function get_title(): string {
			return esc_html__( 'CM Results', 'nexora-elementor' );
		}

		/**
		 * Widget icon.
		 */
		public function get_icon(): string {
			return 'eicon-counter';
		}

		/**
		 * Widget categories.
		 */
		public function get_categories(): array {
			return [ 'nexora' ];
		}

		/**
		 * Widget keywords.
		 */
		public function get_keywords(): array {
			return [ 'nexora', 'content', 'results', 'impact', 'case' ];
		}

		/**
		 * Style dependencies.
		 */
		public function get_style_depends(): array {
			if ( ! $this->is_nexora_widget_enabled() ) {
				return [];
			}

			return [ 'nexora-ph-fonts', 'nexora-ph-shared', 'nexora-ph-cm-results' ];
		}

		/**
		 * Script dependencies.
		 */
		public function get_script_depends(): array {
			if ( ! $this->is_nexora_widget_enabled() ) {
				return [];
			}

			return [ 'nexora-ph-ob', 'nexora-ph-ce-anchors' ];
		}

		/**
		 * Elementor compatibility: keep the inner wrapper when optimized markup is off,
		 * so Advanced > Layout margin/padding (and background/border) have a target.
		 */
		public function has_widget_inner_wrapper(): bool {
			return ! \Elementor\Plugin::$instance->experiments->is_feature_active( 'e_optimized_markup' );
		}

		/**
		 * Register controls.
		 */
		protected function register_controls(): void {
			if ( function_exists( 'nexora_ph_cm_results_register_content_controls' ) ) {
				nexora_ph_cm_results_register_content_controls( $this );
			}
		}

		/**
		 * Render widget.
		 */
		protected function render(): void {
			if ( ! $this->is_nexora_widget_enabled() ) {
				$this->render_disabled_placeholder();
				return;
			}

			$raw = (string) $this->get_id();
			if ( '' === $raw ) {
				$raw = wp_unique_id();
			}

			$uid      = 'ph' . sanitize_html_class( $raw );
			$settings = $this->get_settings_for_display();
			if ( ! is_array( $settings ) ) {
				$settings = [];
			}

			if ( ! function_exists( 'nexora_ph_render_section' ) ) {
				require_once NEXORA_ELE_PATH . 'includes/ph-markup.php';
			}

			ob_start();
			include NEXORA_ELE_PATH . 'widgets/ph-cm-results/template.php';
			$html = (string) ob_get_clean();

			nexora_ph_render_section( 'cm-results', $uid, false, [], $html );
		}
	}
}
