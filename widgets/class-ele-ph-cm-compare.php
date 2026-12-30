<?php
/**
 * CM Comparison Table widget (Content Marketing design).
 *
 * Markup and CSS come from the Content Marketing design export; every string, link and image is a control.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once dirname( __DIR__ ) . '/includes/class-widget-base.php';
require_once __DIR__ . '/ph-cm-compare/controls-content.php';

if ( ! class_exists( 'Nexora_PH_CM_Compare_Widget', false ) ) {

	/**
	 * CM Comparison Table.
	 */
	class Nexora_PH_CM_Compare_Widget extends Nexora_Ele_Widget_Base {

		/**
		 * Widget name.
		 */
		public function get_name(): string {
			return 'ele-ph-cm-compare';
		}

		/**
		 * Widget title.
		 */
		public function get_title(): string {
			return esc_html__( 'CM Comparison Table', 'nexora-elementor' );
		}

		/**
		 * Widget icon.
		 */
		public function get_icon(): string {
			return 'eicon-table';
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
			return [ 'nexora', 'content', 'comparison', 'table', 'versus' ];
		}

		/**
		 * Style dependencies.
		 */
		public function get_style_depends(): array {
			if ( ! $this->is_nexora_widget_enabled() ) {
				return [];
			}

			if ( ! function_exists( 'nexora_ph_tpl_style_depends' ) ) {
				require_once NEXORA_ELE_PATH . 'includes/ph-tpl.php';
			}

			return nexora_ph_tpl_style_depends( $this, 'compare_template', [ 'nexora-ph-fonts', 'nexora-ph-shared', 'nexora-ph-cm-compare', 'nexora-ph-svc', 'nexora-ph-svc-gt', 'nexora-ph-svc-aw' ] );
		}

		/**
		 * Script dependencies.
		 */
		public function get_script_depends(): array {
			if ( ! $this->is_nexora_widget_enabled() ) {
				return [];
			}

			$deps = [ 'nexora-ph-ob', 'nexora-ph-ce-anchors' ];
			// Phone cards: only for the presets that use the svc-gt design.
			if ( in_array( 'nexora-ph-svc-gt', $this->get_style_depends(), true ) ) {
				$deps[] = 'nexora-ph-svc-gt';
			}

			return $deps;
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
			if ( function_exists( 'nexora_ph_cm_compare_register_content_controls' ) ) {
				nexora_ph_cm_compare_register_content_controls( $this );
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

			// Template presets: the design copy of a service page, compiled from its design (see includes/ph-tpl.php).
			if ( isset( $settings['compare_template'] ) && in_array( $settings['compare_template'], [ 'em', 'at', 'atc', 'hsc', 'gt', 'fn', 'aw' ], true ) ) {
				require_once NEXORA_ELE_PATH . 'includes/ph-tpl.php';
				nexora_ph_tpl_render( 'cm-compare', 'ph-cm-compare', (string) $settings['compare_template'], $uid, $settings );
				return;
			}

			ob_start();
			include NEXORA_ELE_PATH . 'widgets/ph-cm-compare/template.php';
			$html = (string) ob_get_clean();

			nexora_ph_render_section( 'cm-compare', $uid, false, [], $html );
		}
	}
}
