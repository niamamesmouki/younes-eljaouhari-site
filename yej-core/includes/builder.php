<?php
/**
 * Générateur de balisage de blocs (contenu initial et compositions réutilisables).
 * Le balisage produit est identique à celui de l'éditeur : tout reste modifiable visuellement.
 */

defined( 'ABSPATH' ) || exit;

class YEJ_B {

	private static function attrs( $a ) {
		$a = array_filter(
			$a,
			function ( $v ) {
				return null !== $v && '' !== $v && array() !== $v;
			}
		);
		return $a ? ' ' . wp_json_encode( $a, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) : '';
	}

	private static function cls( $list ) {
		return trim( implode( ' ', array_filter( $list ) ) );
	}

	public static function p( $html, $class = '', $align = '' ) {
		$a   = array( 'align' => $align, 'className' => $class );
		$cls = self::cls( array( $align ? 'has-text-align-' . $align : '', $class ) );
		return "<!-- wp:paragraph" . self::attrs( $a ) . " -->\n<p" . ( $cls ? ' class="' . esc_attr( $cls ) . '"' : '' ) . ">$html</p>\n<!-- /wp:paragraph -->";
	}

	public static function h( $html, $level = 2, $class = '', $align = '' ) {
		$a   = array( 'textAlign' => $align, 'level' => 2 === $level ? null : $level, 'className' => $class );
		$cls = self::cls( array( 'wp-block-heading', $align ? 'has-text-align-' . $align : '', $class ) );
		return "<!-- wp:heading" . self::attrs( $a ) . " -->\n<h$level class=\"" . esc_attr( $cls ) . "\">$html</h$level>\n<!-- /wp:heading -->";
	}

	/**
	 * Groupe (section).
	 *
	 * @param string $inner  Blocs enfants.
	 * @param array  $o      bg, text, class, align, layout (constrained|grid|flex|default), min (largeur mini grille), tag.
	 */
	public static function group( $inner, $o = array() ) {
		$layout = isset( $o['layout'] ) ? $o['layout'] : 'constrained';
		$l      = array( 'type' => $layout );
		if ( 'grid' === $layout ) {
			$l['minimumColumnWidth'] = isset( $o['min'] ) ? $o['min'] : '16rem';
		}
		if ( 'flex' === $layout ) {
			$l['flexWrap'] = 'wrap';
		}
		if ( 'default' === $layout ) {
			$l = null;
		}
		$a   = array(
			'tagName'         => isset( $o['tag'] ) ? $o['tag'] : null,
			'align'           => isset( $o['align'] ) ? $o['align'] : null,
			'className'       => isset( $o['class'] ) ? $o['class'] : null,
			'backgroundColor' => isset( $o['bg'] ) ? $o['bg'] : null,
			'textColor'       => isset( $o['text'] ) ? $o['text'] : null,
			'layout'          => $l,
		);
		$cls = self::cls(
			array(
				'wp-block-group',
				isset( $o['align'] ) ? 'align' . $o['align'] : '',
				isset( $o['class'] ) ? $o['class'] : '',
				isset( $o['text'] ) ? 'has-' . $o['text'] . '-color has-text-color' : '',
				isset( $o['bg'] ) ? 'has-' . $o['bg'] . '-background-color has-background' : '',
			)
		);
		$tag = isset( $o['tag'] ) ? $o['tag'] : 'div';
		return "<!-- wp:group" . self::attrs( $a ) . " -->\n<$tag class=\"" . esc_attr( $cls ) . "\">$inner</$tag>\n<!-- /wp:group -->";
	}

	/**
	 * Section pleine largeur au style du site.
	 */
	public static function section( $inner, $bg = 'ivory', $class = '' ) {
		return self::group(
			$inner,
			array(
				'align' => 'full',
				'bg'    => $bg,
				'text'  => 'navy' === $bg ? 'ivory' : null,
				'class' => trim( 'yej-sec ' . $class ),
			)
		);
	}

	public static function head( $eyebrow, $title, $lead = '', $center = false ) {
		$out = '';
		if ( $eyebrow ) {
			$out .= self::p( $eyebrow, 'yej-eyebrow', $center ? 'center' : '' );
		}
		$out .= self::h( $title, 2, '', $center ? 'center' : '' );
		if ( $lead ) {
			$out .= self::p( $lead, 'yej-lead', $center ? 'center' : '' );
		}
		return self::group( $out, array( 'class' => 'yej-sec-head' . ( $center ? ' aligncenter' : '' ), 'layout' => 'default' ) );
	}

	public static function columns( $cols, $class = '', $valign = '' ) {
		$a   = array( 'verticalAlignment' => $valign, 'align' => 'wide', 'className' => $class );
		$cls = self::cls( array( 'wp-block-columns', 'alignwide', $valign ? 'are-vertically-aligned-' . $valign : '', $class ) );
		return "<!-- wp:columns" . self::attrs( $a ) . " -->\n<div class=\"" . esc_attr( $cls ) . '">' . implode( "\n\n", $cols ) . "</div>\n<!-- /wp:columns -->";
	}

	public static function column( $inner, $width = '', $class = '', $valign = '' ) {
		$a     = array( 'verticalAlignment' => $valign, 'width' => $width, 'className' => $class );
		$cls   = self::cls( array( 'wp-block-column', $valign ? 'is-vertically-aligned-' . $valign : '', $class ) );
		$style = $width ? ' style="flex-basis:' . $width . '"' : '';
		return "<!-- wp:column" . self::attrs( $a ) . " -->\n<div class=\"" . esc_attr( $cls ) . "\"$style>$inner</div>\n<!-- /wp:column -->";
	}

	public static function buttons( $btns, $align = '' ) {
		$a   = $align ? array( 'layout' => array( 'type' => 'flex', 'justifyContent' => $align ) ) : array();
		$out = '';
		foreach ( $btns as $b ) {
			$out .= self::button( $b[0], $b[1], isset( $b[2] ) ? $b[2] : '' );
		}
		return "<!-- wp:buttons" . self::attrs( $a ) . " -->\n<div class=\"wp-block-buttons\">$out</div>\n<!-- /wp:buttons -->";
	}

	public static function button( $label, $url, $class = '' ) {
		$a   = array( 'className' => $class );
		$cls = self::cls( array( 'wp-block-button', $class ) );
		return "<!-- wp:button" . self::attrs( $a ) . " -->\n<div class=\"" . esc_attr( $cls ) . '"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $url ) . "\">$label</a></div>\n<!-- /wp:button -->";
	}

	public static function image( $id, $alt = '', $class = '', $size = 'large' ) {
		$url = $id ? wp_get_attachment_image_url( $id, $size ) : '';
		if ( ! $url ) {
			return '';
		}
		$a   = array( 'id' => (int) $id, 'sizeSlug' => $size, 'linkDestination' => 'none', 'className' => $class );
		$cls = self::cls( array( 'wp-block-image', 'size-' . $size, $class ) );
		return "<!-- wp:image" . self::attrs( $a ) . " -->\n<figure class=\"" . esc_attr( $cls ) . '"><img src="' . esc_url( $url ) . '" alt="' . esc_attr( $alt ) . '" class="wp-image-' . (int) $id . "\"/></figure>\n<!-- /wp:image -->";
	}

	public static function ul( $items, $class = '', $ordered = false ) {
		$a     = array( 'ordered' => $ordered ? true : null, 'className' => $class );
		$tag   = $ordered ? 'ol' : 'ul';
		$cls   = self::cls( array( 'wp-block-list', $class ) );
		$inner = '';
		foreach ( $items as $it ) {
			$inner .= "<!-- wp:list-item -->\n<li>$it</li>\n<!-- /wp:list-item -->";
		}
		return "<!-- wp:list" . self::attrs( $a ) . " -->\n<$tag class=\"" . esc_attr( $cls ) . "\">$inner</$tag>\n<!-- /wp:list -->";
	}

	public static function quote( $text, $cite = '', $class = 'yej-quote' ) {
		$a = array( 'className' => $class );
		return "<!-- wp:quote" . self::attrs( $a ) . " -->\n<blockquote class=\"" . esc_attr( self::cls( array( 'wp-block-quote', $class ) ) ) . '">' . self::p( $text ) . ( $cite ? "<cite>$cite</cite>" : '' ) . "</blockquote>\n<!-- /wp:quote -->";
	}

	public static function details( $summary, $text ) {
		return "<!-- wp:details -->\n<details class=\"wp-block-details\"><summary>$summary</summary>" . self::p( $text ) . "</details>\n<!-- /wp:details -->";
	}

	public static function dyn( $name, $attrs = array() ) {
		return '<!-- wp:yej/' . $name . self::attrs( $attrs ) . ' /-->';
	}

	public static function separator() {
		return "<!-- wp:separator -->\n<hr class=\"wp-block-separator has-alpha-channel-opacity\"/>\n<!-- /wp:separator -->";
	}

	public static function embed( $url, $provider = 'youtube' ) {
		$a = array(
			'url'              => $url,
			'type'             => 'video',
			'providerNameSlug' => $provider,
			'responsive'       => true,
			'className'        => 'wp-embed-aspect-16-9 wp-has-aspect-ratio',
		);
		return "<!-- wp:embed" . self::attrs( $a ) . " -->\n<figure class=\"wp-block-embed is-type-video is-provider-$provider wp-block-embed-$provider wp-embed-aspect-16-9 wp-has-aspect-ratio\"><div class=\"wp-block-embed__wrapper\">\n$url\n</div></figure>\n<!-- /wp:embed -->";
	}

	/**
	 * Carte (icône + titre + texte).
	 */
	public static function card( $title, $text, $icon = '', $extra = '', $class = 'yej-card' ) {
		$inner = ( $icon ? self::dyn( 'icon', array( 'name' => $icon ) ) : '' ) . self::h( $title, 3 ) . $extra . ( $text ? self::p( $text ) : '' );
		return self::group( $inner, array( 'class' => $class, 'layout' => 'default' ) );
	}

	public static function grid( $items, $min = '16rem', $class = 'yej-cards' ) {
		// Nombre de colonnes équilibré selon le nombre d'éléments (pas de ligne orpheline).
		$cols = array( 1 => 1, 2 => 2, 3 => 3, 4 => 4, 5 => 5, 6 => 3, 7 => 4, 8 => 4, 9 => 3 );
		$mins = array( 1 => '40rem', 2 => '26rem', 3 => '20rem', 4 => '15rem', 5 => '12rem' );
		$n    = count( $items );
		$min  = $mins[ isset( $cols[ $n ] ) ? $cols[ $n ] : 4 ];
		return self::group( implode( "\n\n", $items ), array( 'layout' => 'grid', 'min' => $min, 'class' => $class, 'align' => 'wide' ) );
	}

	public static function cta( $title, $text, $btn, $url ) {
		return self::section(
			self::columns(
				array(
					self::column( self::h( $title, 2, 'yej-title-dot' ) . ( $text ? self::p( $text, 'yej-lead' ) : '' ), '66.66%', '', 'center' ),
					self::column( self::buttons( array( array( $btn, $url, 'yej-btn-lime' ) ), 'right' ), '33.33%', '', 'center' ),
				),
				'',
				'center'
			),
			'navy',
			'yej-sec--cta yej-sec--tight yej-deco-circles'
		);
	}
}
