<?php
/**
 * Saturday opening, 9am to 1pm, up to and including Saturday 27 February 2027.
 *
 * Denton Pharmacy opens on Saturdays from 26 December 2026. Until the last
 * date below, this file shows the Saturday hours everywhere the theme prints
 * them (location panel, contact page, footer, FAQ and search engine data).
 * The day after, the saved settings ("Closed") show again by themselves.
 *
 * To keep Saturdays going, move DENTON_PHARMACY_SATURDAY_LAST on. To make them
 * permanent, save the hours in Contact & Location and delete this file.
 *
 * @package Denton_Pharmacy
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

const DENTON_PHARMACY_SATURDAY_LAST  = '2027-02-27';
const DENTON_PHARMACY_SATURDAY_HOURS = '9am–1pm';

/**
 * True while the pharmacy opens on Saturdays.
 *
 * @param string $today Date to test as YYYY-MM-DD. Defaults to today in the UK.
 */
function dp_saturday_open( $today = '' ) {
    if ( '' === $today ) {
        $today = ( new DateTimeImmutable( 'now', new DateTimeZone( 'Europe/London' ) ) )->format( 'Y-m-d' );
    }
    return $today <= DENTON_PHARMACY_SATURDAY_LAST;
}

/**
 * "Monday to Saturday" while Saturdays are open, otherwise "Monday to Friday".
 */
function dp_open_days( $today = '' ) {
    return dp_saturday_open( $today ) ? 'Monday to Saturday' : 'Monday to Friday';
}

/**
 * Saturday hours for the site settings. Only replaces "Closed" or nothing, so
 * hours typed into Contact & Location always win.
 */
function dp_saturday_hours_value( $value, $today = '' ) {
    $saved = strtolower( trim( (string) $value ) );
    if ( ( '' === $saved || 'closed' === $saved ) && dp_saturday_open( $today ) ) {
        return DENTON_PHARMACY_SATURDAY_HOURS;
    }
    return $value;
}

add_filter( 'acf/format_value/name=hours_saturday', function ( $value ) {
    return dp_saturday_hours_value( $value );
}, 30 );

/**
 * Saved page text that says we are closed on Saturdays or open weekdays only.
 */
function dp_saturday_saved_text( $value, $today = '' ) {
    if ( ! is_string( $value ) || '' === $value || ! dp_saturday_open( $today ) ) {
        return $value;
    }
    $value = str_replace( 'Closed Saturdays and Sundays.', 'Saturday: ' . DENTON_PHARMACY_SATURDAY_HOURS . '. Closed Sundays.', $value );
    if ( 0 === strcasecmp( trim( $value ), 'Open Monday to Friday' ) ) {
        return 'Open Monday to Saturday';
    }
    return $value;
}

add_filter( 'acf/format_value', function ( $value ) {
    return dp_saturday_saved_text( $value );
}, 30 );

/**
 * Sentences saved in pages and blog posts that give weekday hours only. Matches
 * the exact wording in use, so delivery times and blood test hours, which stay
 * Monday to Friday, are left alone.
 */
function dp_saturday_page_html( $html, $today = '' ) {
    if ( ! is_string( $html ) || '' === $html || ! dp_saturday_open( $today ) ) {
        return $html;
    }
    $rules = array(
        '/Monday to Friday, 9am to 5([:.])30pm\. We are closed at weekends\./u'
            => 'Monday to Friday, 9am to 5${1}30pm, and Saturday, 9am to 1pm. We are closed on Sundays.',
        '/(?<!delivery, )Monday to Friday, 9am to 5([:.])30pm(?:, and closed at weekends)?(?!, and Saturday)/u'
            => 'Monday to Friday, 9am to 5${1}30pm, and Saturday, 9am to 1pm',
        '/Monday to Friday((?:\s|<[^>]*>)*)9am to 5\.30pm(?!, Saturday)/u'
            => 'Monday to Friday${1}9am to 5.30pm, Saturday 9am to 1pm',
        '/Monday to Friday, subject to stock/u'
            => 'Monday to Saturday, subject to stock',
    );
    $changed = preg_replace( array_keys( $rules ), array_values( $rules ), $html );
    return null === $changed ? $html : $changed;
}

/**
 * Pages about blood tests keep their weekday hours: we take blood on weekdays only.
 */
function dp_saturday_skips_page( $path ) {
    return false !== strpos( (string) $path, 'blood-test' );
}

add_action( 'template_redirect', function () {
    if ( is_admin() || is_feed() || is_embed() || is_trackback() || wp_is_json_request() || get_query_var( 'sitemap' ) || ! dp_saturday_open() ) {
        return;
    }
    $path = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ) : '';
    if ( dp_saturday_skips_page( $path ) ) {
        return;
    }
    ob_start( function ( $html ) {
        foreach ( headers_list() as $header ) {
            if ( 0 === stripos( $header, 'Content-Type:' ) && false === stripos( $header, 'text/html' ) ) {
                return $html;
            }
        }
        return dp_saturday_page_html( $html );
    } );
}, 0 );
