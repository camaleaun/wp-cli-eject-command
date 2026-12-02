<?php

namespace Camaleaun\Eject;

/**
 * The languages wordpress.org has a core translation for, per WordPress
 * version: a site language without one (WPLANG 'en', a typo) makes
 * Playground's setSiteLanguage step fail, so it is treated as en_US.
 */
class Translations {

	const API = 'https://api.wordpress.org/translations/core/1.0/?version=%s';

	/**
	 * @param bool $refresh Ask the API even when the list is cached.
	 * @return string[]|null Languages with a core translation; null when the API cannot be reached.
	 */
	public static function languages( $wp_version, $refresh = false ) {
		$key = 'core-translations/' . preg_replace( '/[^a-z0-9._-]/', '-', strtolower( (string) $wp_version ) ) . '.json';
		if ( ! $refresh ) {
			$cached = Cache::get( $key );
			if ( null !== $cached ) {
				$body = json_decode( (string) file_get_contents( $cached ), true );
				@unlink( $cached ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
				if ( isset( $body['translations'] ) && is_array( $body['translations'] ) ) {
					return self::names( $body['translations'] );
				}
			}
		}
		list( $status, $body ) = Http::json( sprintf( self::API, rawurlencode( (string) $wp_version ) ) );
		if ( 200 !== $status || ! isset( $body['translations'] ) || ! is_array( $body['translations'] ) ) {
			return null;
		}
		$file = tempnam( \WP_CLI\Utils\get_temp_dir(), 'wp-eject-' );
		file_put_contents( $file, json_encode( array( 'translations' => $body['translations'] ) ) );
		Cache::put( $key, $file );
		@unlink( $file ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
		return self::names( $body['translations'] );
	}

	/**
	 * The language a blueprint can use for a site language.
	 *
	 * @return array{0:string,1:string} [locale, warning or ''].
	 */
	public static function resolve( $locale, $wp_version ) {
		$locale = (string) $locale;
		if ( '' === $locale || 'en_US' === $locale ) {
			return array( 'en_US', '' );
		}
		$languages = self::languages( $wp_version );
		if ( null !== $languages && ! in_array( $locale, $languages, true ) ) {
			$languages = self::languages( $wp_version, true ); // A cached list may be older than a new translation.
		}
		if ( null === $languages ) {
			if ( 'en' === $locale ) {
				return array( 'en_US', "WPLANG 'en' is not a WordPress locale: treated as en_US (the translations API could not be reached)." );
			}
			return array( $locale, "Could not check WPLANG '{$locale}' against the WordPress {$wp_version} translations" . ( '' !== Http::$last_error ? ': ' . Http::$last_error : '' ) . '; kept as is.' );
		}
		if ( in_array( $locale, $languages, true ) ) {
			return array( $locale, '' );
		}
		return array( 'en_US', "WPLANG '{$locale}' has no WordPress {$wp_version} translation: treated as en_US." );
	}

	/** @return string[] */
	private static function names( array $translations ) {
		$names = array();
		foreach ( $translations as $translation ) {
			if ( isset( $translation['language'] ) ) {
				$names[] = (string) $translation['language'];
			}
		}
		return $names;
	}
}
