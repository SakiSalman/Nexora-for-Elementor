<?php
/**
 * Template presets ("tpl"): a design section compiled to markup + schema (bin/ph-tpl-compile.cjs).
 *
 * widgets/<dir>/tpl/<key>.html   markup with {{field}} placeholders
 * widgets/<dir>/tpl/<key>.json   sections, fields and the design copy used as defaults
 *
 * A widget picks the preset with its "Template style" select. Each preset has its own controls
 * (ids prefixed tpl_<key>_), pre-filled with the design copy, so selecting the template fills the
 * content and every value stays editable. Nothing here touches the widget's default controls.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'nexora_ph_tpl_load' ) ) {
	/**
	 * Load a preset.
	 *
	 * @param string $dir Widget directory (ph-faq).
	 * @param string $key Preset key.
	 * @return array{schema: array<string, mixed>, html: string}|null
	 */
	function nexora_ph_tpl_load( string $dir, string $key ) {
		static $cache = array();
		$id = $dir . '/' . $key;
		if ( isset( $cache[ $id ] ) ) {
			return $cache[ $id ];
		}
		$base = NEXORA_ELE_PATH . 'widgets/' . preg_replace( '/[^a-z0-9_-]/i', '', $dir ) . '/tpl/' . preg_replace( '/[^a-z0-9_-]/i', '', $key );
		if ( ! is_readable( $base . '.json' ) || ! is_readable( $base . '.html' ) ) {
			return null;
		}
		$schema = json_decode( (string) file_get_contents( $base . '.json' ), true );
		if ( ! is_array( $schema ) ) {
			return null;
		}
		$cache[ $id ] = array(
			'schema' => $schema,
			'html'   => rtrim( (string) file_get_contents( $base . '.html' ) ),
		);

		return $cache[ $id ];
	}
}

if ( ! function_exists( 'nexora_ph_tpl_image_url' ) ) {
	/**
	 * Library URL of a design image ("assets/x.webp").
	 *
	 * @param string $rel Relative design path.
	 */
	function nexora_ph_tpl_image_url( string $rel ): string {
		return NEXORA_ELE_URL . 'assets/images/prospects/' . preg_replace( '#^(\./)?(assets/)?#', '', ltrim( $rel, '/' ) );
	}
}

if ( ! function_exists( 'nexora_ph_tpl_control' ) ) {
	/**
	 * Add one field control to a widget or repeater.
	 *
	 * @param \Elementor\Widget_Base|\Elementor\Repeater $target Target.
	 * @param string                                      $id     Control id.
	 * @param array<string, mixed>                        $f      Field schema.
	 * @param mixed                                       $def    Default value.
	 */
	function nexora_ph_tpl_control( $target, string $id, array $f, $def ): void {
		$cm    = \Elementor\Controls_Manager::class;
		$label = isset( $f['label'] ) ? (string) $f['label'] : $id;
		$type  = isset( $f['type'] ) ? (string) $f['type'] : 'text';
		$args  = array( 'label' => $label );
		if ( 'hidden' === $type ) {
			$args['type']    = $cm::HIDDEN;
			$args['default'] = (string) $def;
		} elseif ( 'icon' === $type ) {
			if ( ! function_exists( 'nexora_ph_ob_icon_options' ) ) {
				require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
			}
			$args['type']    = $cm::SELECT;
			$args['default'] = (string) $def;
			$args['options'] = nexora_ph_ob_icon_options();
		} elseif ( 'url' === $type ) {
			$args['type']    = $cm::URL;
			$args['default'] = array(
				'url'         => (string) $def,
				'is_external' => false,
				'nofollow'    => false,
			);
		} elseif ( 'image' === $type ) {
			$args['type']    = $cm::MEDIA;
			$args['default'] = array(
				'url' => nexora_ph_tpl_image_url( (string) $def ),
				'id'  => '',
			);
		} elseif ( 'select' === $type ) {
			$args['type']    = $cm::SELECT;
			$args['default'] = (string) $def;
			$args['options'] = isset( $f['options'] ) && is_array( $f['options'] ) ? $f['options'] : array();
		} elseif ( 'textarea' === $type ) {
			$args['type']        = $cm::TEXTAREA;
			$args['default']     = (string) $def;
			$args['label_block'] = true;
		} else {
			$args['type']        = $cm::TEXT;
			$args['default']     = (string) $def;
			$args['label_block'] = true;
		}
		$target->add_control( $id, $args );
	}
}

if ( ! function_exists( 'nexora_ph_tpl_row_defaults' ) ) {
	/**
	 * Repeater rows as Elementor stores them (media and url fields are arrays).
	 *
	 * @param array<string, mixed> $r Repeater schema.
	 * @return array<int, array<string, mixed>>
	 */
	function nexora_ph_tpl_row_defaults( array $r ): array {
		$types = array();
		foreach ( $r['fields'] as $f ) {
			$types[ $f['id'] ] = $f['type'];
		}
		$out = array();
		foreach ( $r['rows'] as $row ) {
			foreach ( $row as $id => $v ) {
				if ( 'image' === ( $types[ $id ] ?? '' ) ) {
					$row[ $id ] = array( 'url' => '' === (string) $v ? '' : nexora_ph_tpl_image_url( (string) $v ), 'id' => '' );
				} elseif ( 'url' === ( $types[ $id ] ?? '' ) ) {
					$row[ $id ] = array( 'url' => (string) $v, 'is_external' => false, 'nofollow' => false );
				}
			}
			$out[] = $row;
		}
		return $out;
	}
}

if ( ! function_exists( 'nexora_ph_tpl_hide_defaults' ) ) {
	/**
	 * Hide every existing content control while one of the presets is selected.
	 * Only adds a "select is not one of the presets" condition: nothing else about the controls changes.
	 *
	 * @param \Elementor\Widget_Base $widget Widget being registered.
	 * @param string                  $ctl    Template select id.
	 * @param array<int, string>      $keys   Preset keys.
	 */
	function nexora_ph_tpl_hide_defaults( $widget, string $ctl, array $keys ): void {
		$controls = $widget->get_controls();
		if ( ! isset( $controls[ $ctl ] ) ) {
			return;
		}
		$keep = isset( $controls[ $ctl ]['section'] ) ? (string) $controls[ $ctl ]['section'] : '';
		foreach ( $controls as $id => $c ) {
			if ( $id === $ctl || $id === $keep || 0 === strpos( (string) $id, 'tpl_' ) || 0 === strpos( (string) $id, 'section_tpl_' ) ) {
				continue;
			}
			if ( ! isset( $c['tab'] ) || 'content' !== $c['tab'] || ( isset( $c['section'] ) && (string) $c['section'] === $keep ) ) {
				continue;
			}
			$cond = isset( $c['condition'] ) && is_array( $c['condition'] ) ? $c['condition'] : array();
			$ck   = $ctl . '!';
			$cond[ $ck ] = isset( $cond[ $ck ] ) ? array_values( array_unique( array_merge( (array) $cond[ $ck ], $keys ) ) ) : $keys;
			$widget->update_control( $id, array( 'condition' => $cond ) );
		}
	}
}

if ( ! function_exists( 'nexora_ph_tpl_setup' ) ) {
	/**
	 * One call per widget: add the presets to its template select, hide the default controls
	 * while a preset is selected (optional) and register each preset's controls.
	 *
	 * @param \Elementor\Widget_Base       $widget  Widget being registered.
	 * @param string                        $dir     Widget directory under widgets/.
	 * @param string                        $ctl     Template select id.
	 * @param array<string, string>         $presets Preset key => label.
	 * @param bool                          $hide    Hide the default controls for the presets.
	 */
	function nexora_ph_tpl_setup( $widget, string $dir, string $ctl, array $presets, bool $hide = true ): void {
		$controls = $widget->get_controls();
		if ( ! isset( $controls[ $ctl ] ) ) {
			return;
		}
		$options = isset( $controls[ $ctl ]['options'] ) && is_array( $controls[ $ctl ]['options'] ) ? $controls[ $ctl ]['options'] : array();
		foreach ( $presets as $key => $label ) {
			$options[ $key ] = $label;
		}
		$widget->update_control( $ctl, array( 'options' => $options ) );
		if ( $hide ) {
			nexora_ph_tpl_hide_defaults( $widget, $ctl, array_keys( $presets ) );
		}
		foreach ( array_keys( $presets ) as $key ) {
			nexora_ph_tpl_register( $widget, $dir, (string) $key, array( $ctl => (string) $key ) );
		}
	}
}

if ( ! function_exists( 'nexora_ph_tpl_register' ) ) {
	/**
	 * Register the controls of one preset on a widget.
	 *
	 * @param \Elementor\Widget_Base $widget    Widget.
	 * @param string                 $dir       Widget directory (ph-faq).
	 * @param string                 $key       Preset key.
	 * @param array<string, mixed>   $condition Panel condition (template control => value).
	 */
	function nexora_ph_tpl_register( $widget, string $dir, string $key, array $condition ): void {
		$tpl = nexora_ph_tpl_load( $dir, $key );
		if ( ! $tpl || ! class_exists( '\Elementor\Controls_Manager' ) ) {
			return;
		}
		$cm     = \Elementor\Controls_Manager::class;
		$prefix = 'tpl_' . $key . '_';
		$i      = 0;
		foreach ( (array) ( $tpl['schema']['append'] ?? array() ) as $extra_key ) {
			nexora_ph_tpl_register( $widget, $dir, (string) $extra_key, $condition );
		}
		foreach ( (array) $tpl['schema']['sections'] as $sec ) {
			++$i;
			$widget->start_controls_section(
				'section_tpl_' . $key . '_' . $i,
				array(
					'label'     => isset( $sec['label'] ) ? (string) $sec['label'] : 'Content',
					'tab'       => $cm::TAB_CONTENT,
					'condition' => $condition,
				)
			);
			foreach ( (array) ( $sec['fields'] ?? array() ) as $f ) {
				nexora_ph_tpl_control( $widget, $prefix . $f['id'], $f, $f['default'] ?? '' );
			}
			if ( ! empty( $sec['repeater'] ) ) {
				$r        = $sec['repeater'];
				$repeater = new \Elementor\Repeater();
				$first    = isset( $r['rows'][0] ) ? $r['rows'][0] : array();
				$title    = '';
				foreach ( $r['fields'] as $f ) {
					nexora_ph_tpl_control( $repeater, $f['id'], $f, $first[ $f['id'] ] ?? '' );
					if ( '' === $title && 'hidden' !== $f['type'] && in_array( $f['type'], array( 'text', 'textarea' ), true ) ) {
						$title = '{{{ ' . $f['id'] . ' }}}';
					}
				}
				$widget->add_control(
					$prefix . $r['id'],
					array(
						'label'         => esc_html( isset( $sec['label'] ) ? (string) $sec['label'] : 'Items' ),
						'type'          => $cm::REPEATER,
						'fields'        => $repeater->get_controls(),
						'default'       => nexora_ph_tpl_row_defaults( $r ),
						'prevent_empty' => false,
						'title_field'   => $title,
					)
				);
			}
			$widget->end_controls_section();
		}
	}
}

if ( ! function_exists( 'nexora_ph_tpl_value' ) ) {
	/**
	 * Output value of a text/url/image field.
	 *
	 * @param array<string, mixed> $f   Field schema.
	 * @param mixed                $val Saved value, or null for the design default.
	 * @param bool                 $raw Raw output.
	 */
	function nexora_ph_tpl_value( array $f, $val, bool $raw = false ): string {
		$type = isset( $f['type'] ) ? (string) $f['type'] : 'text';
		$def  = isset( $f['default'] ) ? $f['default'] : '';
		if ( 'url' === $type || 'image' === $type ) {
			$url = is_array( $val ) ? (string) ( $val['url'] ?? '' ) : ( null === $val ? '' : (string) $val );
			if ( '' === $url ) {
				return htmlspecialchars( (string) $def, ENT_QUOTES, 'UTF-8' );
			}
			if ( 'image' === $type ) {
				$lib = nexora_ph_tpl_image_url( '' );
				if ( 0 === strpos( $url, $lib ) ) {
					return htmlspecialchars( 'assets/' . substr( $url, strlen( $lib ) ), ENT_QUOTES, 'UTF-8' );
				}
				return 0 === strpos( $url, 'assets/' ) ? htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' ) : esc_url( $url );
			}
			return ( $url === (string) $def || 0 === strpos( $url, '#' ) ) ? htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' ) : esc_url( $url );
		}
		$s = null === $val ? (string) $def : (string) $val;
		return $raw ? $s : htmlspecialchars( $s, ENT_QUOTES, 'UTF-8' );
	}
}

if ( ! function_exists( 'nexora_ph_tpl_fill' ) ) {
	/**
	 * Replace placeholders in a block.
	 *
	 * @param string                                $html   Markup.
	 * @param array<string, array<string, mixed>>   $fields Field schemas by id.
	 * @param array<string, mixed>                  $values Values by field id (missing = default).
	 */
	function nexora_ph_tpl_fill( string $html, array $fields, array $values ): string {
		// {{?field}}...{{/?field}}: printed only when the field has a value (an optional logo, for example).
		$html = (string) preg_replace_callback(
			'/\{\{\?(\w+)\}\}(.*?)\{\{\/\?\1\}\}/s',
			static function ( $m ) use ( $fields, $values ) {
				return isset( $fields[ $m[1] ] ) && '' !== nexora_ph_tpl_value( $fields[ $m[1] ], $values[ $m[1] ] ?? null ) ? $m[2] : '';
			},
			$html
		);
		$html = preg_replace_callback(
			'/\{\{\{(\w+)\}\}\}/',
			static function ( $m ) use ( $fields, $values ) {
				return isset( $fields[ $m[1] ] ) ? nexora_ph_tpl_value( $fields[ $m[1] ], $values[ $m[1] ] ?? null, true ) : '';
			},
			$html
		);
		$html = preg_replace_callback(
			'/\{\{~(\w+)\}\}/',
			static function ( $m ) use ( $fields, $values ) {
				if ( ! function_exists( 'nexora_ph_ob_icon_paths' ) ) {
					require_once NEXORA_ELE_PATH . 'widgets/ph-ob-lib/lib.php';
				}
				$paths = nexora_ph_ob_icon_paths();
				$f     = $fields[ $m[1] ] ?? array();
				$key   = isset( $values[ $m[1] ] ) && '' !== (string) $values[ $m[1] ] ? (string) $values[ $m[1] ] : (string) ( $f['default'] ?? '' );

				return $paths[ $key ] ?? '';
			},
			(string) $html
		);
		$html = preg_replace_callback(
			'/\{\{@?(\w+)\}\}/',
			static function ( $m ) use ( $fields, $values ) {
				return isset( $fields[ $m[1] ] ) ? nexora_ph_tpl_value( $fields[ $m[1] ], $values[ $m[1] ] ?? null ) : '';
			},
			(string) $html
		);

		return (string) $html;
	}
}

if ( ! function_exists( 'nexora_ph_tpl_style_depends' ) ) {
	/**
	 * Style handles for a widget. A service-page preset (Email Marketing / Attio / HubSpot) brings its whole design
	 * stylesheet (nexora-ph-svc), so the widget's own per-template CSS is left out and cannot interfere with it.
	 *
	 * @param object $widget  Widget instance.
	 * @param string $control Template select control id.
	 * @param array  $deps    Default style handles.
	 * @return array
	 */
	function nexora_ph_tpl_style_depends( $widget, $control, array $deps ): array {
		$val = '';
		if ( is_object( $widget ) && method_exists( $widget, 'get_settings' ) ) {
			// Elementor also calls this on a bare widget type (editor preview) that has no settings yet: never let that fatal.
			try {
				$raw = $widget->get_settings( $control );
				$val = is_string( $raw ) ? $raw : '';
			} catch ( \Throwable $e ) {
				return $deps;
			}
		}
		if ( '' === $val ) {
			return $deps;
		}
		if ( 'aw' === $val ) {
			return array_values( array_intersect( $deps, array( 'nexora-ph-fonts', 'nexora-ph-shared', 'nexora-ph-stories', 'nexora-ph-svc-aw' ) ) );
		}
		if ( in_array( $val, array( 'gt', 'fn' ), true ) ) {
			// Stories keeps its own stylesheet: only its header changes with the page design.
			return array_values( array_intersect( $deps, array( 'nexora-ph-fonts', 'nexora-ph-shared', 'nexora-ph-stories', 'nexora-ph-cases', 'nexora-ph-svc-gt' ) ) );
		}
		// Every other template never uses the Go-To-Market / Fintech or AI Workflow stylesheets.
		$deps = array_values( array_diff( $deps, array( 'nexora-ph-svc-gt', 'nexora-ph-svc-aw' ) ) );
		if ( 'stories_crm_design' === $control || ! in_array( $val, array( 'em', 'at', 'hs', 'atc', 'hsc' ), true ) ) {
			return $deps;
		}

		return array_values( array_intersect( $deps, array( 'nexora-ph-fonts', 'nexora-ph-shared', 'nexora-ph-svc' ) ) );
	}
}

if ( ! function_exists( 'nexora_ph_tpl_html' ) ) {
	/**
	 * Markup of a preset with the saved content applied.
	 *
	 * @param string               $dir      Widget directory.
	 * @param string               $key      Preset key.
	 * @param array<string, mixed> $settings Widget settings.
	 */
	function nexora_ph_tpl_html( string $dir, string $key, array $settings, bool $inner = false ): string {
		$tpl = nexora_ph_tpl_load( $dir, $key );
		if ( ! $tpl ) {
			return '';
		}
		$prefix = 'tpl_' . $key . '_';
		$html   = $tpl['html'];
		$single = array();
		$values = array();
		foreach ( (array) $tpl['schema']['sections'] as $sec ) {
			foreach ( (array) ( $sec['fields'] ?? array() ) as $f ) {
				$single[ $f['id'] ] = $f;
				if ( array_key_exists( $prefix . $f['id'], $settings ) ) {
					$values[ $f['id'] ] = $settings[ $prefix . $f['id'] ];
				}
			}
			if ( ! empty( $sec['repeater'] ) ) {
				$r      = $sec['repeater'];
				$fields = array();
				foreach ( $r['fields'] as $f ) {
					$fields[ $f['id'] ] = $f;
				}
				$first = isset( $r['rows'][0] ) ? $r['rows'][0] : array();
				$rows  = isset( $settings[ $prefix . $r['id'] ] ) && is_array( $settings[ $prefix . $r['id'] ] ) ? $settings[ $prefix . $r['id'] ] : $r['rows'];
				$html  = preg_replace_callback(
					'/\{\{#' . preg_quote( $r['id'], '/' ) . '\}\}(.*?)\{\{\/' . preg_quote( $r['id'], '/' ) . '\}\}/s',
					static function ( $m ) use ( $rows, $fields, $first ) {
						$out = '';
						foreach ( $rows as $row ) {
							if ( ! is_array( $row ) ) {
								continue;
							}
							$vals = array();
							foreach ( $fields as $fid => $f ) {
								$vals[ $fid ] = array_key_exists( $fid, $row ) ? $row[ $fid ] : ( $first[ $fid ] ?? null );
								if ( 'hidden' !== $f['type'] && ! array_key_exists( $fid, $row ) ) {
									$vals[ $fid ] = '';
								}
							}
							$out .= nexora_ph_tpl_fill( $m[1], $fields, $vals );
						}
						return $out;
					},
					(string) $html
				);
			}
		}
		$html = nexora_ph_tpl_fill( (string) $html, $single, $values );
		foreach ( (array) ( $tpl['schema']['append'] ?? array() ) as $extra_key ) {
			$html .= nexora_ph_tpl_html( $dir, (string) $extra_key, $settings, true );
		}
		if ( $inner ) {
			return $html;
		}
		// Plugin widget CSS forces some properties with !important (mobile overrides, shared text colours), which would beat the inline
		// values of the design. Inline declarations are made !important so they keep winning, except the properties scripts animate.
		$html = preg_replace_callback(
			'/<[a-z][a-z0-9]*\s[^>]*\bstyle="[^"]*"[^>]*>/i',
			static function ( $m ) {
				static $force = null;
				if ( null === $force ) {
					$force = require NEXORA_ELE_PATH . 'includes/ph-svc-map.php';
				}
				$skip = array();
				if ( preg_match( '/\bclass="([^"]*)"/', $m[0], $cm ) ) {
					foreach ( preg_split( '/\s+/', trim( $cm[1] ) ) as $cls ) {
						if ( isset( $force[ $cls ] ) ) {
							$skip = array_merge( $skip, $force[ $cls ] );
						}
					}
				}
				return preg_replace_callback(
					'/\bstyle="([^"]*)"/',
					static function ( $s ) use ( $skip ) {
						$keep = '/^(?:--|transform|transition|animation|will-change|opacity|display|visibility|z-index|height|top|left|clip-path)/i';
						$out  = array();
						foreach ( preg_split( '/;(?![^(]*\))/', $s[1] ) as $decl ) {
							$decl = trim( $decl );
							if ( '' === $decl ) {
								continue;
							}
							$prop = strtolower( trim( (string) strstr( $decl, ':', true ) ) );
							$hit = false;
							foreach ( $skip as $sp ) {
								if ( $prop === $sp || 0 === strpos( $sp, $prop . '-' ) || 0 === strpos( $prop, $sp . '-' ) ) {
									$hit = true;
									break;
								}
							}
							if ( $hit && false !== strpos( $decl, ':' ) && ! preg_match( $keep, $decl ) && ! preg_match( '/!important\s*$/i', $decl ) ) {
								$decl .= ' !important';
							}
							$out[] = $decl;
						}
						return 'style="' . implode( '; ', $out ) . '"';
					},
					$m[0]
				);
			},
			$html
		);

		$wrap = isset( $tpl['schema']['wrap'] ) ? (string) $tpl['schema']['wrap'] : '';

		if ( '' !== $wrap ) {
			$html = '<div class="' . esc_attr( $wrap ) . '">' . $html . '</div>';
		}
		$design = isset( $tpl['schema']['design'] ) ? preg_replace( '/[^a-z]/', '', (string) $tpl['schema']['design'] ) : '';

		// Design stylesheet scope (assets/css/nexora-ph-svc.css): nothing outside this wrapper is affected.
		return '<div class="nx-svc' . ( '' !== $design ? ' nx-' . $design : '' ) . '">' . $html . '</div>';
	}
}

if ( ! function_exists( 'nexora_ph_tpl_render' ) ) {
	/**
	 * Print a preset through the shared Prospects Hive section renderer.
	 *
	 * @param string               $slug     Style slug (faq).
	 * @param string               $dir      Widget directory (ph-faq).
	 * @param string               $key      Preset key.
	 * @param string               $uid      Element id suffix.
	 * @param array<string, mixed> $settings Widget settings.
	 */
	function nexora_ph_tpl_render( string $slug, string $dir, string $key, string $uid, array $settings ): void {
		if ( ! function_exists( 'nexora_ph_render_section' ) ) {
			require_once NEXORA_ELE_PATH . 'includes/ph-markup.php';
		}
		nexora_ph_render_section( $slug, $uid, false, array(), nexora_ph_tpl_html( $dir, $key, $settings ) );
	}
}
