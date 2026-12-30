<?php
/**
 * The plugin's rules, kept apart from WordPress hooks so they can be tested alone: what a site key looks like, where
 * the loader comes from, and the attributes the loader's script tag carries (the same tag the install step shows).
 *
 * @package TalkyOwl_Site_Assistant_Embed
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The embed rules.
 */
final class TalkyOwl_Site_Assistant_Embed {

	/** The option that holds the site key. */
	const OPTION = 'talkyowl_site_assistant_embed_key';

	/** Where the loader is served unless a filter says otherwise. */
	const DEFAULT_WIDGET_URL = 'https://widget.talkyowl.com';

	/** The loader's file on the widget host. */
	const LOADER_PATH = '/l.js';

	/** A site key: the public key the assistant's install step shows (`pk_` and 8 to 40 letters or digits). */
	const KEY_PATTERN = '/^pk_[A-Za-z0-9]{8,40}$/';

	/**
	 * Whether a value is a site key.
	 *
	 * @param mixed $value The value to check.
	 * @return bool
	 */
	public static function is_key( $value ) {
		return is_string( $value ) && 1 === preg_match( self::KEY_PATTERN, $value );
	}

	/**
	 * A typed key as it is stored: spaces trimmed, and nothing when it is not a site key.
	 *
	 * @param mixed $value The typed value.
	 * @return string
	 */
	public static function clean_key( $value ) {
		$key = is_string( $value ) ? trim( $value ) : '';
		return self::is_key( $key ) ? $key : '';
	}

	/**
	 * The loader's address on a widget host (an https origin; anything else falls back to the default).
	 *
	 * @param string $widget_url The widget host's origin.
	 * @return string
	 */
	public static function loader_url( $widget_url ) {
		$origin = is_string( $widget_url ) ? rtrim( $widget_url, '/' ) : '';
		if ( 1 !== preg_match( '#^https://[A-Za-z0-9.-]+(:[0-9]+)?$#', $origin ) ) {
			$origin = self::DEFAULT_WIDGET_URL;
		}
		return $origin . self::LOADER_PATH;
	}

	/**
	 * The attributes added to the loader's script tag: the site key the loader reads.
	 *
	 * @param string $key The site key.
	 * @return string
	 */
	public static function tag_attributes( $key ) {
		return self::is_key( $key ) ? ' data-assistant-site="' . $key . '"' : '';
	}
}
