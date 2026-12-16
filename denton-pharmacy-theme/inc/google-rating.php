<?php
/**
 * The live Google rating and review count for this branch.
 *
 * The figures used to be typed into Theme Options and went out of date. Google's own figures now reach
 * the pharmacy group's OPS system every morning, which serves them publicly for these websites.
 * A scheduled job keeps a copy, so no visitor waits. dp_option() uses the copy for google_rating and
 * google_review_count, and falls back to the typed values when there is no copy or it is over seven days old.
 *
 * @package Denton_Pharmacy
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'DP_RATING_PLACE', 'ChIJN_DKvey1e0gRqb0Ftl4CNFo' ); // Denton Pharmacy's public Google place id.
define( 'DP_RATING_URL', 'https://tlfyevjyogfinulsmljv.supabase.co/functions/v1/website_reviews?place=' . DP_RATING_PLACE );
define( 'DP_RATING_COPY', 'dp_google_rating_copy' );
define( 'DP_RATING_HOOK', 'dp_google_rating_collect' );
define( 'DP_RATING_MAX_AGE', 7 * DAY_IN_SECONDS );

/** The rating, count and date when all are believable and recent, or null. */
function dp_google_rating_check( $data ) {
    if ( ! is_array( $data ) || ( $data['place_id'] ?? null ) !== DP_RATING_PLACE ) {
        return null;
    }
    $rating = $data['rating'] ?? null;
    $count  = $data['review_count'] ?? null;
    $as_of  = $data['as_of'] ?? null;
    if ( ( ! is_int( $rating ) && ! is_float( $rating ) ) || ! is_finite( (float) $rating ) || $rating < 1 || $rating > 5 ) {
        return null;
    }
    if ( ! is_int( $count ) || $count < 1 ) {
        return null;
    }
    if ( ! is_string( $as_of ) || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $as_of ) ) {
        return null;
    }
    $day = strtotime( $as_of . ' 00:00:00 UTC' );
    if ( false === $day || $day > time() + DAY_IN_SECONDS || time() - $day > DP_RATING_MAX_AGE ) {
        return null;
    }
    return array( 'place_id' => DP_RATING_PLACE, 'rating' => (float) $rating, 'review_count' => $count, 'as_of' => $as_of );
}

/** Collects once. Whatever goes wrong, the last good copy stays until it is too old to use. */
function dp_google_rating_collect() {
    $response = wp_remote_get( DP_RATING_URL, array(
        'timeout'     => 15,
        'redirection' => 0,
        'headers'     => array( 'Accept' => 'application/json' ),
        'user-agent'  => 'Denton Pharmacy website (dentonpharmacy.co.uk)',
    ) );
    if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
        return false;
    }
    $copy = dp_google_rating_check( json_decode( wp_remote_retrieve_body( $response ), true ) );
    if ( null === $copy ) {
        return false;
    }
    update_option( DP_RATING_COPY, $copy, true );
    return true;
}
add_action( DP_RATING_HOOK, 'dp_google_rating_collect' );

/** The live value for google_rating or google_review_count, or null to use the typed one. */
function dp_google_rating_live( $field_name ) {
    if ( 'google_rating' !== $field_name && 'google_review_count' !== $field_name ) {
        return null;
    }
    $copy = dp_google_rating_check( get_option( DP_RATING_COPY ) );
    if ( null === $copy ) {
        return null;
    }
    return 'google_rating' === $field_name ? number_format( $copy['rating'], 1, '.', '' ) : number_format( $copy['review_count'] );
}

function dp_google_rating_schedule() {
    if ( ! wp_next_scheduled( DP_RATING_HOOK ) ) {
        wp_schedule_event( time() + 30, 'twicedaily', DP_RATING_HOOK );
    }
}
add_action( 'init', 'dp_google_rating_schedule' );

function dp_google_rating_unschedule() {
    wp_clear_scheduled_hook( DP_RATING_HOOK );
}
add_action( 'switch_theme', 'dp_google_rating_unschedule' );
