<?php
/**
 * CE Why widget.
 *
 * Markup, CSS, and behavior are copied from the Cold Email design export.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once dirname( __DIR__ ) . '/includes/class-widget-base.php';
require_once __DIR__ . '/ph-ce-why/controls-content.php';

if ( ! class_exists( 'Nexora_PH_CE_Why_Widget', false ) ) {

	/**
	 * Cold Email why widget.
	 */
	class Nexora_PH_CE_Why_Widget extends Nexora_Ele_Widget_Base {

		/**
		 * Widget name.
		 */
		public function get_name(): string {
			return 'ele-ph-ce-why';
		}

		/**
		 * Widget title.
		 */
		public function get_title(): string {
			return esc_html__( 'CE Why', 'nexora-elementor' );
		}

		/**
		 * Widget icon.
		 */
		public function get_icon(): string {
			return 'eicon-favorite';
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
			return [ 'nexora', 'cold email', 'why', 'reasons', 'choose' ];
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

			return nexora_ph_tpl_style_depends( $this, 'why_template', [ 'nexora-ph-fonts', 'nexora-ph-shared', 'nexora-ph-ce-why', 'nexora-ph-abm-why', 'nexora-ph-svc', 'nexora-ph-svc-gt', 'nexora-ph-svc-aw' ] );
		}

		/**
		 * Script dependencies.
		 */
		public function get_script_depends(): array {
			if ( ! $this->is_nexora_widget_enabled() ) {
				return [];
			}

			return [ 'nexora-ph-ce-hover' ];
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
			if ( function_exists( 'nexora_ph_ce_why_register_content_controls' ) ) {
				nexora_ph_ce_why_register_content_controls( $this );
			}

			if ( function_exists( 'nexora_ph_register_style_colors' ) ) {
				nexora_ph_register_style_colors( $this, 'ce-why' );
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

			$uid = 'ph' . sanitize_html_class( $raw );

			require NEXORA_ELE_PATH . 'widgets/ph-ce-why/render.php';
		}
	}
}
