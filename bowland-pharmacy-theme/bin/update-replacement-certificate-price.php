<?php
/** Change only the standalone replacement certificate fee once, via WP-CLI. */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
    return;
}

if ( 'bowlandpharmacy.co.uk' !== wp_parse_url( home_url(), PHP_URL_HOST ) ) {
    WP_CLI::error( 'Unexpected website for the replacement certificate price.' );
}
$option = 'at_replacement_certificate_20261221';
$receipt = get_option( $option, false );
if ( ! empty( $receipt['completed'] ) ) {
    // Later price changes belong to the editor, never replay this one.
    return;
}

$page = get_page_by_path( 'prices' );
if ( ! $page || 689 !== (int) $page->ID || 'publish' !== $page->post_status
    || 'page-templates/page-prices.php' !== get_page_template_slug( $page )
    || '2026-12-14 15:53:26' !== $page->post_modified_gmt ) {
    WP_CLI::error( 'Prices page or revision has changed. Check before proceeding.' );
}

// Read the stored repeater directly through WordPress so the conditional write
// can target a single field and the readback does not use the ACF value cache.
$read = static function () use ( $page ) {
    $count = (int) get_post_meta( $page->ID, 'prices_travel', true );
    if ( $count < 3 || $count > 200 ) {
        WP_CLI::error( 'Unexpected travel price table.' );
    }
    $fees = array();
    for ( $i = 0; $i < $count; ++$i ) {
        $prefix = 'prices_travel_' . $i . '_';
        $name = get_post_meta( $page->ID, $prefix . 'travel_vaccine_name', true );
        if ( ! in_array( $name, array( 'Yellow Fever', 'Yellow Fever Replacement Certificate', 'Yellow Fever Exemption Certificate' ), true ) ) {
            continue;
        }
        $key = $prefix . 'travel_price_per_dose';
        $values = get_post_meta( $page->ID, $key, false );
        if ( isset( $fees[ $name ] ) || 1 !== count( $values ) ) {
            WP_CLI::error( 'Ambiguous yellow fever price.' );
        }
        $fees[ $name ] = array( 'field' => $key, 'value' => $values[0] );
    }
    if ( 3 !== count( $fees ) || '£69' !== $fees['Yellow Fever']['value'] || '£20' !== $fees['Yellow Fever Exemption Certificate']['value'] ) {
        WP_CLI::error( 'Yellow fever vaccination or exemption fee changed.' );
    }
    return $fees['Yellow Fever Replacement Certificate'];
};

$target = $read();
if ( ! in_array( $target['value'], array( '£10', '£15' ), true ) ) {
    WP_CLI::error( 'Unexpected replacement fee.' );
}
if ( false === $receipt ) {
    $receipt = array( 'page' => $page->ID, 'original' => $target, 'started' => gmdate( 'c' ) );
    if ( ! add_option( $option, $receipt, '', false ) ) {
        WP_CLI::error( 'Could not reserve the original fee for rollback.' );
    }
}
if ( $receipt['page'] !== $page->ID || $receipt['original']['field'] !== $target['field']
    || ( '£15' !== $target['value'] && $receipt['original'] !== $target ) ) {
    WP_CLI::error( 'Replacement fee no longer matches the saved snapshot.' );
}
clean_post_cache( $page->ID );
if ( $target !== $read() || $page->post_modified_gmt !== get_post( $page->ID )->post_modified_gmt ) {
    WP_CLI::error( 'Prices changed since preflight.' );
}
if ( '£10' === $target['value'] ) {
    update_post_meta( $page->ID, $target['field'], '£15', '£10' );
}
clean_post_cache( $page->ID );
$target['value'] = '£15';
if ( $target !== $read() ) {
    WP_CLI::error( 'Replacement certificate fee failed readback.' );
}
$receipt['completed'] = gmdate( 'c' );
if ( ! update_option( $option, $receipt, false ) && get_option( $option ) !== $receipt ) {
    WP_CLI::error( 'Could not confirm the completed price change.' );
}
WP_CLI::success( sprintf( 'Verified page %d, %s at £15. Vaccination £69, exemption £20.', $page->ID, $target['field'] ) );
