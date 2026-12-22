<?php
/**
 * Shared helpers for the Outbound Marketing (ob-*) widgets and template styles.
 *
 * Builds on widgets/ph-ce-lib/fields.php (setting / text / rows / lines conventions).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'nexora_ph_ce_setting' ) ) {
	require_once NEXORA_ELE_PATH . 'widgets/ph-ce-lib/fields.php';
}

if ( ! function_exists( 'nexora_ph_ob_icons_extra' ) ) {
	/**
	 * Icons added from the newer designs (icons-extra.php).
	 *
	 * @return array<string, array{label: string, paths: string}>
	 */
	function nexora_ph_ob_icons_extra(): array {
		static $extra = null;
		if ( null === $extra ) {
			$extra = require __DIR__ . '/icons-extra.php';
		}

		return is_array( $extra ) ? $extra : array();
	}
}

if ( ! function_exists( 'nexora_ph_ob_icon_paths' ) ) {
	/**
	 * Line icons from the Outbound design, keyed by name: inner SVG markup on a 24x24 grid.
	 *
	 * @return array<string, string>
	 */
	function nexora_ph_ob_icon_paths(): array {
		$core = array(
			'database' => '<ellipse cx="12" cy="5" rx="8" ry="3"></ellipse><path d="M4 5v6c0 1.7 3.6 3 8 3s8-1.3 8-3V5M4 11v6c0 1.7 3.6 3 8 3s8-1.3 8-3v-6"></path>',
			'calendar' => '<rect x="3" y="4" width="18" height="18" rx="2"></rect><path d="M16 2v4M8 2v4M3 10h18M9 16l2 2 4-4"></path>',
			'compass'  => '<circle cx="12" cy="12" r="10"></circle><path d="M16.2 7.8l-2.1 6.3-6.3 2.1 2.1-6.3z"></path>',
			'send'     => '<path d="M22 2L11 13"></path><path d="M22 2l-7 20-4-9-9-4z"></path>',
			'crm'      => '<rect x="2" y="4" width="20" height="16" rx="2"></rect><path d="M2 9h20M7 14h4M7 17h7"></path>',
			'chart'    => '<path d="M3 3v18h18"></path><path d="M7 15l4-4 3 3 5-6"></path>',
			'target'   => '<circle cx="12" cy="12" r="9"></circle><circle cx="12" cy="12" r="5"></circle><circle cx="12" cy="12" r="1.5"></circle>',
			'chat'     => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path><path d="M8 9h8M8 13h4"></path>',
			'connect'  => '<circle cx="6" cy="6" r="3"></circle><circle cx="18" cy="18" r="3"></circle><path d="M9 6h5a4 4 0 0 1 4 4v5"></path>',
			'loop'     => '<path d="M21 12a9 9 0 0 1-15 6.7L3 16"></path><path d="M3 12a9 9 0 0 1 15-6.7L21 8"></path><path d="M21 3v5h-5M3 21v-5h5"></path>',
			'check'    => '<path d="M20 6L9 17l-5-5"></path>',
			'shield'   => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="M9 12l2 2 4-4"></path>',
			'filter'   => '<path d="M22 3H2l8 9.5V19l4 2v-8.5z"></path>',
			'gauge'    => '<path d="M12 14l4-4"></path><path d="M3.3 19a10 10 0 1 1 17.4 0"></path>',
			'eye'      => '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>',
			'pulse'    => '<path d="M22 12h-4l-3 9L9 3l-3 9H2"></path>',
			'clock'    => '<circle cx="12" cy="12" r="10"></circle><path d="M12 6v6l4 2"></path>',
			'team' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"></path>',
			'folder' => '<path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path><path d="M8 14h8M12 10v8"></path>',
			'route' => '<circle cx="6" cy="6" r="2.5"></circle><circle cx="18" cy="18" r="2.5"></circle><path d="M8.5 6H15a3 3 0 0 1 0 6H9a3 3 0 0 0 0 6h6.5"></path>',
			'zap' => '<path d="M13 2L3 14h8l-1 8 10-12h-8z"></path>',
			'checkcircle' => '<circle cx="12" cy="12" r="9"></circle><path d="M8 12l3 3 5-6"></path>',
			'mailcheck' => '<path d="M21 12V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h8"></path><path d="M3 7l9 6 9-6"></path><path d="M16 19l2 2 4-4"></path>',
			'inbox' => '<path d="M22 12h-6l-2 3h-4l-2-3H2"></path><path d="M5.5 5.1L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.5-6.9A2 2 0 0 0 16.8 4H7.2a2 2 0 0 0-1.7 1.1z"></path>',
			'chip' => '<rect x="5" y="5" width="14" height="14" rx="2"></rect><path d="M9 9h6v6H9zM9 2v3M15 2v3M9 19v3M15 19v3M2 9h3M2 15h3M19 9h3M19 15h3"></path>',
			'phone' => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"></path>',
			'building' => '<rect x="4" y="3" width="16" height="18" rx="2"></rect><path d="M9 7h1M14 7h1M9 11h1M14 11h1M10 21v-4h4v4"></path>',
			'sliders' => '<path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M1 14h6M9 8h6M17 16h6"></path>',
			'document' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><path d="M14 2v6h6M8 13h8M8 17h5"></path>',
			'sparkle' => '<path d="M12 3v4M12 17v4M3 12h4M17 12h4M5.6 5.6l2.8 2.8M15.6 15.6l2.8 2.8M5.6 18.4l2.8-2.8M15.6 8.4l2.8-2.8"></path>',
			'card' => '<rect x="2" y="4" width="20" height="16" rx="2"></rect><path d="M2 9h20M7 14h4M7 17h7"></path>',
			'trophy'   => '<path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0z"></path><path d="M17 5h3a3 3 0 0 1-3 4M7 5H4a3 3 0 0 0 3 4"></path>',
			'layers'   => '<path d="M12 2l10 5-10 5L2 7z"></path><path d="M2 17l10 5 10-5M2 12l10 5 10-5"></path>',
			'users'    => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"></path>',
			'linkedin' => '<rect x="3" y="3" width="18" height="18" rx="4"></rect><path d="M8 10.5V17M8 7.2v.01M12 17v-6.5M12 13.5a2.5 2.5 0 0 1 5 0V17"></path>',
			'handshake' => '<path d="M11 17l2 2a1 1 0 1 0 3-3"></path><path d="M14 14l2.5 2.5a1 1 0 1 0 3-3l-3.9-3.9a3 3 0 0 0-4.2 0l-.9.9a1 1 0 1 1-3-3l2.8-2.8a5.8 5.8 0 0 1 7.1-.9l.5.3a2 2 0 0 0 1.4.2L21 4"></path><path d="M21 3l1 11h-2M3 3L2 14l6.5 6.5a1 1 0 1 0 3-3M3 4h8"></path>',
			'pen'      => '<path d="M12 20h9"></path><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"></path>',
			'mail'     => '<rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="M3 7l9 6 9-6"></path>',
			'alert'    => '<path d="M10.3 3.9L1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"></path><path d="M12 9v4M12 17h.01"></path>',
			'globe'    => '<circle cx="12" cy="12" r="10"></circle><path d="M2 12h20M12 2a15 15 0 0 1 0 20M12 2a15 15 0 0 0 0 20"></path>',
		);
		$extra = nexora_ph_ob_icons_extra();
		foreach ( $extra as $key => $def ) {
			$core[ $key ] = $def['paths'];
		}

		return $core;
	}
}

if ( ! function_exists( 'nexora_ph_ob_icon_options' ) ) {
	/**
	 * Icon choices for SELECT controls.
	 *
	 * @return array<string, string>
	 */
	function nexora_ph_ob_icon_options(): array {
		$core = array(
			'database' => 'Database',
			'calendar' => 'Calendar check',
			'compass'  => 'Compass',
			'send'     => 'Send',
			'crm'      => 'CRM card',
			'chart'    => 'Chart',
			'target'   => 'Target',
			'chat'     => 'Chat',
			'connect'  => 'Connect',
			'loop'     => 'Loop',
			'check'    => 'Check',
			'shield'   => 'Shield',
			'filter'   => 'Filter',
			'gauge'    => 'Gauge',
			'eye'      => 'Eye',
			'pulse'    => 'Pulse',
			'clock'    => 'Clock',
			'trophy'   => 'Trophy',
			'card' => 'Card',
			'sparkle' => 'Sparkle',
			'document' => 'Document',
			'sliders' => 'Sliders',
			'building' => 'Building',
			'phone' => 'Phone',
			'chip' => 'Chip',
			'inbox' => 'Inbox',
			'mailcheck' => 'Mail check',
			'checkcircle' => 'Check circle',
			'zap' => 'Lightning',
			'route' => 'Route',
			'folder' => 'Folder plus',
			'team' => 'Team',
			'layers'   => 'Layers',
			'linkedin' => 'LinkedIn',
			'handshake' => 'Handshake',
			'pen'      => 'Pen',
			'mail'     => 'Mail',
			'alert'    => 'Alert',
			'globe'    => 'Globe',
			'users'    => 'Users',
		);
		foreach ( nexora_ph_ob_icons_extra() as $key => $def ) {
			$core[ $key ] = $def['label'];
		}

		return $core;
	}
}

if ( ! function_exists( 'nexora_ph_ob_svg' ) ) {
	/**
	 * One line icon. Attribute order matches the design export.
	 *
	 * @param mixed  $key    Icon key.
	 * @param int    $size   Width / height.
	 * @param string $stroke Stroke color.
	 * @param string $width  Stroke width.
	 */
	function nexora_ph_ob_svg( $key, int $size, string $stroke, string $width ): string {
		$paths = nexora_ph_ob_icon_paths();
		$key   = (string) $key;
		if ( ! isset( $paths[ $key ] ) ) {
			return '';
		}

		return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="' . esc_attr( $stroke ) . '" stroke-width="' . esc_attr( $width ) . '" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths[ $key ] . '</svg>';
	}
}

if ( ! function_exists( 'nexora_ph_ob_media' ) ) {
	/**
	 * MEDIA control default for a plugin image under assets/images/prospects/.
	 *
	 * @param string $file File name.
	 * @return array{url: string, id: string}
	 */
	function nexora_ph_ob_media( string $file ): array {
		return array(
			'url' => NEXORA_ELE_URL . 'assets/images/prospects/' . $file,
			'id'  => '',
		);
	}
}

if ( ! function_exists( 'nexora_ph_ob_src' ) ) {
	/**
	 * Printable image src for a MEDIA value.
	 *
	 * Plugin images go back to the design's relative assets/{file} path (the section renderer maps
	 * that to the plugin URL). Any other URL is escaped and its "assets/" is entity-encoded so the
	 * renderer's assets/ rewrite cannot touch it; browsers decode &#47; back to "/".
	 *
	 * @param mixed $media MEDIA value (array with url) or a URL string.
	 */
	function nexora_ph_ob_src( $media ): string {
		$url = is_array( $media ) ? ( isset( $media['url'] ) ? (string) $media['url'] : '' ) : (string) $media;
		if ( '' === $url ) {
			return '';
		}

		$base = NEXORA_ELE_URL . 'assets/images/prospects/';
		if ( 0 === strpos( $url, $base ) ) {
			return 'assets/' . esc_attr( substr( $url, strlen( $base ) ) );
		}
		if ( 0 === strpos( $url, 'assets/' ) ) {
			return esc_attr( $url );
		}

		return str_replace( 'assets/', 'assets&#47;', esc_url( $url ) );
	}
}

if ( ! function_exists( 'nexora_ph_ob_num' ) ) {
	/**
	 * Clamp a number and print it without trailing zeros (74, 33.5).
	 *
	 * @param mixed $value Raw value.
	 * @param float $min   Minimum.
	 * @param float $max   Maximum.
	 */
	function nexora_ph_ob_num( $value, float $min = 0, float $max = 100 ): string {
		$n = max( $min, min( $max, (float) $value ) );

		return rtrim( rtrim( number_format( $n, 2, '.', '' ), '0' ), '.' );
	}
}

if ( ! function_exists( 'nexora_ph_ob_parts' ) ) {
	/**
	 * Split one "a | b | c" line into trimmed parts, padding missing parts from the default line.
	 *
	 * @param string   $line     The line.
	 * @param string[] $fallback Default parts for this slot.
	 * @return string[]
	 */
	function nexora_ph_ob_parts( string $line, array $fallback ): array {
		$parts = array_map( 'trim', explode( '|', $line ) );
		foreach ( $fallback as $i => $value ) {
			if ( ! isset( $parts[ $i ] ) ) {
				$parts[ $i ] = $value;
			}
		}

		return $parts;
	}
}

if ( ! function_exists( 'nexora_ph_ob_heading_options' ) ) {
	/**
	 * HTML Tag options shared by every OB heading.
	 *
	 * @return array<string, string>
	 */
	function nexora_ph_ob_heading_options(): array {
		return array(
			'h1'   => 'H1',
			'h2'   => 'H2',
			'h3'   => 'H3',
			'h4'   => 'H4',
			'h5'   => 'H5',
			'h6'   => 'H6',
			'p'    => 'p',
			'div'  => 'div',
			'span' => 'span',
		);
	}
}

if ( ! function_exists( 'nexora_ph_ob_header_controls' ) ) {
	/**
	 * Header section (tag, eyebrow, heading, highlight, description) used by every OB section.
	 *
	 * @param \Elementor\Widget_Base $widget    Widget.
	 * @param string                 $prefix    Control id prefix.
	 * @param array<string, string>  $d         Defaults with heading_tag, eyebrow, heading, highlight, description.
	 * @param array<string, mixed>   $condition Optional section condition.
	 * @param string                 $label     Section label.
	 */
	function nexora_ph_ob_header_controls( $widget, string $prefix, array $d, array $condition = array(), string $label = 'Header' ): void {
		$manager = \Elementor\Controls_Manager::class;
		$args    = array(
			'label' => $label,
			'tab'   => $manager::TAB_CONTENT,
		);
		if ( $condition ) {
			$args['condition'] = $condition;
		}
		$widget->start_controls_section( 'section_' . $prefix . 'header', $args );

		$widget->add_control(
			$prefix . 'heading_tag',
			array(
				'label'       => esc_html__( 'HTML Tag', 'nexora-elementor' ),
				'type'        => $manager::SELECT,
				'render_type' => 'template',
				'options'     => nexora_ph_ob_heading_options(),
				'default'     => $d['heading_tag'],
			)
		);
		$widget->add_control(
			$prefix . 'eyebrow',
			array(
				'label'   => esc_html__( 'Eyebrow', 'nexora-elementor' ),
				'type'    => $manager::TEXT,
				'default' => $d['eyebrow'],
				'dynamic' => array( 'active' => true ),
			)
		);
		$widget->add_control(
			$prefix . 'heading',
			array(
				'label'   => esc_html__( 'Heading', 'nexora-elementor' ),
				'type'    => $manager::TEXT,
				'default' => $d['heading'],
				'dynamic' => array( 'active' => true ),
			)
		);
		$widget->add_control(
			$prefix . 'highlight',
			array(
				'label'       => esc_html__( 'Highlighted words', 'nexora-elementor' ),
				'type'        => $manager::TEXT,
				'default'     => $d['highlight'],
				'dynamic'     => array( 'active' => true ),
				'description' => esc_html__( 'Shown with the gradient on the next line.', 'nexora-elementor' ),
			)
		);
		$widget->add_control(
			$prefix . 'description',
			array(
				'label'   => esc_html__( 'Description', 'nexora-elementor' ),
				'type'    => $manager::TEXTAREA,
				'default' => $d['description'],
				'dynamic' => array( 'active' => true ),
			)
		);

		$widget->end_controls_section();
	}
}

if ( ! function_exists( 'nexora_ph_ob_control' ) ) {
	/**
	 * Add one simple control (text / textarea / url / media / select / number) with an optional condition.
	 *
	 * @param object               $target   Widget or Repeater.
	 * @param string               $id       Control id.
	 * @param string               $label    Label.
	 * @param string               $type     text|textarea|url|media|select|number.
	 * @param mixed                $default  Default.
	 * @param array<string, mixed> $extra    Extra control args (options, description, condition, ...).
	 */
	function nexora_ph_ob_control( $target, string $id, string $label, string $type, $default = null, array $extra = array() ): void {
		$manager = \Elementor\Controls_Manager::class;
		$types   = array(
			'text'     => $manager::TEXT,
			'textarea' => $manager::TEXTAREA,
			'url'      => $manager::URL,
			'media'    => $manager::MEDIA,
			'select'   => $manager::SELECT,
			'number'   => $manager::NUMBER,
		);
		$args    = array(
			'label' => $label,
			'type'  => isset( $types[ $type ] ) ? $types[ $type ] : $manager::TEXT,
		);
		if ( null !== $default ) {
			$args['default'] = $default;
		}
		if ( in_array( $type, array( 'text', 'textarea', 'url' ), true ) ) {
			$args['dynamic'] = array( 'active' => true );
		}
		if ( 'select' === $type ) {
			$args['render_type'] = 'template';
		}
		$target->add_control( $id, array_merge( $args, $extra ) );
	}
}

if ( ! function_exists( 'nexora_ph_ob_link_default' ) ) {
	/**
	 * URL control default.
	 *
	 * @param string $url      URL.
	 * @param bool   $external Opens in a new tab.
	 * @return array<string, mixed>
	 */
	function nexora_ph_ob_link_default( string $url, bool $external = true ): array {
		return array(
			'url'         => $url,
			'is_external' => $external ? 'on' : '',
			'nofollow'    => '',
		);
	}
}

if ( ! function_exists( 'nexora_ph_ob_link' ) ) {
	/**
	 * URL control -> ' href="…" target="_blank" rel="noopener"' attribute string.
	 *
	 * @param array<string, mixed> $settings Settings.
	 * @param string               $id       Control id.
	 * @param array<string, mixed> $default  Default URL value (nexora_ph_ob_link_default()).
	 */
	function nexora_ph_ob_link( $settings, string $id, array $default ): string {
		$value = nexora_ph_ce_setting( $settings, $id, $default );
		if ( ! is_array( $value ) ) {
			$value = array( 'url' => (string) $value );
		}
		$url      = isset( $value['url'] ) ? (string) $value['url'] : '';
		$new      = ! empty( $value['is_external'] ) && 'off' !== $value['is_external'];
		$nofollow = ! empty( $value['nofollow'] ) && 'off' !== $value['nofollow'];
		$out      = ' href="' . esc_url( $url ) . '"';
		if ( $new ) {
			$out .= ' target="_blank" rel="' . ( $nofollow ? 'noopener nofollow' : 'noopener' ) . '"';
		} elseif ( $nofollow ) {
			$out .= ' rel="nofollow"';
		}

		return $out;
	}
}

if ( ! function_exists( 'nexora_ph_ob_mapped_html' ) ) {
	/**
	 * A content-map PH widget's markup with the saved content applied (same bytes the default render prints),
	 * so a template style can adjust layout attributes around the editable copy.
	 *
	 * @param string               $slug     Widget slug (approach, faq, ...).
	 * @param array<string, mixed> $settings Settings.
	 */
	function nexora_ph_ob_mapped_html( string $slug, array $settings ): string {
		$file = NEXORA_ELE_PATH . 'widgets/ph-' . $slug . '/markup.html';
		if ( ! is_readable( $file ) ) {
			return '';
		}
		if ( ! function_exists( 'nexora_ph_apply_content' ) ) {
			require_once NEXORA_ELE_PATH . 'includes/ph-content.php';
		}

		return (string) nexora_ph_apply_content( (string) file_get_contents( $file ), $slug, $settings );
	}
}

if ( ! function_exists( 'nexora_ph_ob_break_heading' ) ) {
	/**
	 * Put the first heading's gradient words on their own line (desktop), like the Outbound / ABM designs.
	 *
	 * @param string $html Markup.
	 */
	function nexora_ph_ob_break_heading( string $html ): string {
		$out = preg_replace( '/(<h2\b[^>]*>(?:(?!<\/h2>).)*?) ?<span class="grad-text">/s', '$1 <br class="h2br"><span class="grad-text">', $html, 1 );

		return is_string( $out ) ? $out : $html;
	}
}

if ( ! function_exists( 'nexora_ph_ob_render_variant' ) ) {
	/**
	 * Print a template-style variant of a content-map widget inside the .abm-tpl scope.
	 *
	 * @param string $slug Widget slug.
	 * @param string $uid  Element id suffix.
	 * @param string $html Prepared markup.
	 */
	function nexora_ph_ob_render_variant( string $slug, string $uid, string $html ): void {
		if ( ! function_exists( 'nexora_ph_render_section' ) ) {
			require_once NEXORA_ELE_PATH . 'includes/ph-markup.php';
		}
		nexora_ph_render_section( $slug, $uid, false, [], '<div class="abm-tpl">' . $html . '</div>' );
	}
}

if ( ! function_exists( 'nexora_ph_ob_line_src' ) ) {
	/**
	 * Image for a "Name | image" text line: a bare file name is a plugin image (assets/images/prospects/),
	 * anything else is treated as a URL (paste it from the Media Library).
	 *
	 * @param string $value File name or URL.
	 */
	function nexora_ph_ob_line_src( string $value ): string {
		$value = trim( $value );
		if ( '' === $value ) {
			return '';
		}
		if ( preg_match( '/^[A-Za-z0-9._-]+\.(png|webp|jpe?g|svg|gif)$/', $value ) ) {
			return 'assets/' . $value;
		}

		return nexora_ph_ob_src( $value );
	}
}

if ( ! function_exists( 'nexora_ph_ob_shared_icon_options' ) ) {
	/**
	 * The shared icon library as options for the Cold Email icon selects (keys "ob:name"), so a section built
	 * from any design (Cold Email, Outbound, ABM, Content Marketing) can pick its own icons.
	 *
	 * @return array<string, string>
	 */
	function nexora_ph_ob_shared_icon_options(): array {
		$out = array();
		foreach ( nexora_ph_ob_icon_options() as $key => $label ) {
			$out[ 'ob:' . $key ] = $label . ' (shared)';
		}

		return $out;
	}
}
