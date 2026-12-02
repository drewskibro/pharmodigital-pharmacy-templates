<?php
/** Apply the 2 December 2026 MMR price once on the published Denton pages. */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
    return;
}
if ( 'dentonpharmacy.co.uk' !== wp_parse_url( home_url(), PHP_URL_HOST ) ) {
    WP_CLI::error( 'Expected the Denton production website.' );
}
$option = 'denton_mmr_price_20261202';
$receipt = get_option( $option, false );
if ( is_array( $receipt ) && ! empty( $receipt['completed'] ) ) {
    WP_CLI::log( 'The December MMR price change has already been applied.' );
    return;
}
$prices = get_page_by_path( 'prices' );
$service = get_page_by_path( 'mmr-vaccination' );
if ( ! $prices || ! $service || 'publish' !== $prices->post_status || 'publish' !== $service->post_status
    || 'page-templates/page-prices.php' !== get_page_template_slug( $prices )
    || 'page-templates/page-mmr.php' !== get_page_template_slug( $service ) ) {
    WP_CLI::error( 'The published Denton Prices and MMR templates must both match.' );
}
$rows = get_field( 'prices_private', $prices->ID );
if ( ! is_array( $rows ) ) {
    WP_CLI::error( 'The saved Private Services table is missing.' );
}
$matches = array_keys( array_column( $rows, 'private_service_name' ), 'MMR Vaccine', true );
if ( 1 !== count( $matches ) ) {
    WP_CLI::error( 'Expected one MMR Vaccine row.' );
}
$index = $matches[0];
$prefix = 'prices_private_' . $index . '_';
if ( 'MMR Vaccine' !== get_post_meta( $prices->ID, $prefix . 'private_service_name', true ) ) {
    WP_CLI::error( 'The physical price row does not match the MMR service.' );
}
$changes = array();
foreach ( array( 'private_price' => array( '£25 per dose', '£29 per dose' ), 'private_notes' => array( 'Full course £50', 'Full course £58' ) ) as $field => $pair ) {
    $key = $prefix . $field;
    $value = get_post_meta( $prices->ID, $key, true );
    if ( ! in_array( $value, $pair, true ) ) {
        WP_CLI::error( 'Unexpected saved value for ' . $field );
    }
    $changes[] = array( $prices->ID, $key, $value, $pair[1] );
}
// Blank fields continue using the theme defaults. Preserve every word in saved copy.
foreach ( array( 'vaccine_price_amount', 'vaccine_price_note', '_yoast_wpseo_metadesc', '_yoast_wpseo_opengraph-description', '_yoast_wpseo_twitter-description' ) as $key ) {
    $value = get_post_meta( $service->ID, $key, true );
    if ( '' === $value ) {
        continue;
    }
    if ( 'vaccine_price_amount' === $key && ! in_array( $value, array( '£50', '£58' ), true ) ) {
        WP_CLI::error( 'Unexpected saved MMR course price.' );
    }
    $new = preg_replace( array( '/£25(?![\d.])/u', '/£50(?![\d.])/u' ), array( '£29', '£58' ), $value );
    if ( $value !== $new ) {
        $changes[] = array( $service->ID, $key, $value, $new );
    }
}
// Capture the original fields before the first write. A retry reuses that snapshot.
if ( false === $receipt ) {
    $receipt = array( 'started' => gmdate( 'c' ), 'fields' => $changes );
    if ( ! add_option( $option, $receipt, '', false ) ) {
        WP_CLI::error( 'Could not preserve the original MMR values.' );
    }
}
foreach ( $receipt['fields'] as list( $post_id, $key, $before, $after ) ) {
    $current = get_post_meta( $post_id, $key, true );
    if ( $before !== $current && $after !== $current ) {
        WP_CLI::error( 'MMR value changed since the original snapshot: ' . $key );
    }
}
foreach ( $receipt['fields'] as list( $post_id, $key, $before, $after ) ) {
    if ( get_post_meta( $post_id, $key, true ) !== $after ) {
        update_post_meta( $post_id, $key, wp_slash( $after ), $before );
    }
    if ( get_post_meta( $post_id, $key, true ) !== $after ) {
        WP_CLI::error( 'MMR field readback failed: ' . $key );
    }
    WP_CLI::log( sprintf( 'Verified page %d field %s.', $post_id, $key ) );
}
// Refresh the service index so search, social and schema use the saved description.
$updated = wp_update_post( array( 'ID' => $service->ID ), true );
if ( is_wp_error( $updated ) ) {
    WP_CLI::error( $updated->get_error_message() );
}
$receipt['completed'] = gmdate( 'c' );
update_option( $option, $receipt, false );
WP_CLI::success( sprintf( 'Verified MMR row %d of %d private services and the MMR page.', $index + 1, count( $rows ) ) );
