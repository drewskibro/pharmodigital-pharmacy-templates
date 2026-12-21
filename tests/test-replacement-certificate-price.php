<?php
/** Offline WP-CLI fixtures. Run: php tests/test-replacement-certificate-price.php */
define( 'WP_CLI', true );
class WP_CLI {
    public static function error( $message ) { throw new RuntimeException( $message ); }
    public static function success( $message ) {}
}
function check_fee( $ok, $message ) {
    if ( ! $ok ) {
        throw new LogicException( $message );
    }
}
function home_url() { return 'https://' . $GLOBALS['site'] . 'pharmacy.co.uk'; }
function wp_parse_url( $url, $part ) { return parse_url( $url, $part ); }
function get_page_by_path( $path ) { return 'prices' === $path ? $GLOBALS['fixture_page'] : null; }
function get_page_template_slug( $page ) { return 'page-templates/page-prices.php'; }
function get_post( $id ) { return $GLOBALS['fixture_page']; }
function get_post_meta( $id, $key, $single ) {
    $value = $GLOBALS['meta'][ $key ] ?? null;
    return $single ? $value : (array) $value;
}
function get_option( $name, $fallback = false ) { return $GLOBALS['saved'] ?? $fallback; }
function add_option( $name, $value, $unused, $autoload ) {
    if ( isset( $GLOBALS['saved'] ) || 'backup' === $GLOBALS['case'] ) {
        return false;
    }
    $GLOBALS['saved'] = $value;
    return true;
}
function update_option( $name, $value, $autoload ) {
    $GLOBALS['saved'] = $value;
    return true;
}
function clean_post_cache( $id ) {
    if ( 'move' === $GLOBALS['case'] ) {
        $GLOBALS['meta']['prices_travel_1_travel_vaccine_name'] = 'Other';
    }
}
function update_post_meta( $id, $key, $new, $old ) {
    check_fee( $GLOBALS['fixture_page']->ID === $id && 'prices_travel_1_travel_price_per_dose' === $key, 'Wrong field' );
    check_fee( '£10' === $old && '£15' === $new && $GLOBALS['saved']['original']['value'] === $old, 'Missing guard or snapshot' );
    ++$GLOBALS['writes'];
    if ( 'failed' === $GLOBALS['case'] || $GLOBALS['meta'][ $key ] !== $old ) {
        return false;
    }
    $GLOBALS['meta'][ $key ] = $new;
    return true;
}

function run_updater( $branch ) {
    require dirname( __DIR__ ) . "/$branch-pharmacy-theme/bin/update-replacement-certificate-price.php";
}

foreach ( array( 'bowland' => array( 689, '15:53:26' ), 'denton' => array( 743, '15:51:26' ) ) as $branch => $identity ) {
    foreach ( array( 'change', 'already', 'domain', 'revision', 'missing', 'duplicate', 'price', 'vaccination', 'exemption', 'backup', 'move', 'failed' ) as $case ) {
        $site = 'domain' === $case ? 'wrong' : $branch;
        $fixture_page = (object) array( 'ID' => $identity[0], 'post_status' => 'publish', 'post_modified_gmt' => '2026-12-14 ' . $identity[1] );
        $meta = array( 'prices_travel' => '4' );
        foreach ( array(
            array( 'Yellow Fever', '£69' ), array( 'Yellow Fever Replacement Certificate', '£10' ),
            array( 'Yellow Fever Exemption Certificate', '£20' ), array( 'Unrelated', '£10' ),
        ) as $i => $row ) {
            $meta[ "prices_travel_{$i}_travel_vaccine_name" ] = $row[0];
            $meta[ "prices_travel_{$i}_travel_price_per_dose" ] = $row[1];
        }
        $key = 'prices_travel_1_travel_price_per_dose';
        switch ( $case ) {
            case 'already': $meta[ $key ] = '£15'; break;
            case 'revision': $fixture_page->post_modified_gmt = '2026-12-21 12:00:00'; break;
            case 'missing': $meta['prices_travel_1_travel_vaccine_name'] = 'Other'; break;
            case 'duplicate': $meta['prices_travel_3_travel_vaccine_name'] = 'Yellow Fever Replacement Certificate'; break;
            case 'price': $meta[ $key ] = '£16'; break;
            case 'vaccination': $meta['prices_travel_0_travel_price_per_dose'] = '£70'; break;
            case 'exemption': $meta['prices_travel_2_travel_price_per_dose'] = '£19'; break;
        }
        $before = $meta;
        $saved = null;
        $writes = 0;
        $rejected = false;
        try { run_updater( $branch ); } catch ( RuntimeException $error ) { $rejected = true; }
        $valid = in_array( $case, array( 'change', 'already' ), true );
        check_fee( $valid !== $rejected, "$branch $case: unexpected result" );
        if ( $valid ) {
            $before[ $key ] = '£15';
            check_fee( $before === $meta && ! empty( $saved['completed'] ), 'Wrong price, receipt or unrelated change' );
            $meta[ $key ] = '£10';
            run_updater( $branch );
            check_fee( '£10' === $meta[ $key ], 'Replayed a completed change' );
        }
        check_fee( $writes === (int) in_array( $case, array( 'change', 'failed' ), true ), "$branch $case: unexpected write count" );
    }
}
echo "Both sites passed 12 replacement fee checks each.\n";
