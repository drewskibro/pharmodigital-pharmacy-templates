<?php
/** Offline regression test for the approved fixed sentences on Bowland and Denton pages. */

function get_header() {}
function get_footer() {}
function add_filter() {}
function get_template_part() {}
function wp_nonce_field() {}
function wp_reset_postdata() {}
function is_page() { return false; }
function do_shortcode() { return ''; }
function wp_get_attachment_image_url() { return home_url( '/test-image.jpg' ); }
function get_theme_file_uri( $path ) { return home_url( '/' . $path ); }
function content_url( $path ) { return home_url( '/wp-content' . $path ); }
function untrailingslashit( $path ) { return rtrim( $path, '/\\' ); }
function wp_kses_post( $text ) { return strip_tags( $text, '<a><strong>' ); }
function dp_npreg_keep_label() { return '2 years'; }
function bp_npreg_keep_label() { return '2 years'; }
function get_field( $name ) { return $GLOBALS['test_fields'][$name] ?? null; }
function dp_phone() { return '0161 496 0000'; }
function bp_phone() { return '0161 496 0000'; }
function dp_phone_link() { return '01614960000'; }
function bp_phone_link() { return '01614960000'; }
function dp_pharmacy_name() { return 'Denton Pharmacy'; }
function bp_pharmacy_name() { return 'Bowland Pharmacy'; }
function dp_fa_class( $class ) { return $class; }
function dp_open_days() { return 'Monday to Friday'; }
function bp_fa_class( $class ) { return $class; }
function dp_booking_url() { return home_url( '/book-appointment/' ); }
function bp_booking_url() { return home_url( '/book-appointment/' ); }
function bp_yellow_fever_booking_url() { return bp_booking_url(); }
function add_query_arg( $key, $value, $url ) { return $url . '?' . http_build_query( array( $key => $value ) ); }

class WP_Query {
    public function __construct( $args ) {}
    public function have_posts() { return false; }
}

function home_url( $path = '' ) { return 'https://pharmacy.example.test' . $path; }
function esc_html( $value ) { return htmlspecialchars( (string) $value, ENT_QUOTES, 'UTF-8', false ); }
function esc_attr( $value ) { return esc_html( $value ); }
function esc_url( $value ) { return esc_html( $value ); }
function dp_field( $name, $default = '' ) { return fixture_field( $name, $default ); }
function bp_field( $name, $default = '' ) { return fixture_field( $name, $default ); }
function dp_option( $name, $default = '' ) { return $default; }
function bp_option( $name, $default = '' ) { return $default; }

function fixture_field( $name, $default ) {
    $value = $GLOBALS['test_fields'][$name] ?? null;
    return null === $value || '' === $value ? $default : $value;
}

function have_rows( $name ) {
    $index = $GLOBALS['test_repeater_offsets'][$name] ?? 0;
    if ( ! isset( $GLOBALS['test_rows'][$name][$index] ) ) {
        return false;
    }
    $GLOBALS['test_repeater'] = $name;
    return true;
}

function the_row() {
    $name = $GLOBALS['test_repeater'];
    $index = $GLOBALS['test_repeater_offsets'][$name] ?? 0;
    $GLOBALS['test_row'] = $GLOBALS['test_rows'][$name][$index];
    $GLOBALS['test_repeater_offsets'][$name] = $index + 1;
}

function get_sub_field( $name ) { return $GLOBALS['test_row'][$name] ?? null; }

function check( $condition, $message ) {
    if ( ! $condition ) {
        throw new RuntimeException( $message );
    }
}

function render_template( $page, $fields, $rows ) {
    $GLOBALS['test_fields'] = $fields;
    $GLOBALS['test_rows'] = $rows;
    $GLOBALS['test_repeater_offsets'] = array();
    list( $theme, $slug ) = explode( '/', $page );
    ob_start();
    try {
        require dirname( __DIR__ ) . "/$theme-pharmacy-theme/page-templates/page-$slug.php";
        return ob_get_contents();
    } finally {
        ob_end_clean();
    }
}

function check_sentences( $page, $html, $sentences, $mode ) {
    $class = strpos( $page, 'denton/' ) === 0 ? 'dp-text-link' : 'bp-text-link';
    $document = new DOMDocument();
    $document->loadHTML( '<meta charset="UTF-8">' . $html, LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET );
    $xpath = new DOMXPath( $document );
    foreach ( $xpath->query( '//script | //style | //template | //*[@hidden]' ) as $node ) {
        $node->parentNode->removeChild( $node );
    }

    $visible_text = preg_replace( '/\s+/u', ' ', $document->textContent );
    foreach ( $sentences as $id => list( $sentence, $words, $path ) ) {
        $label = "$id ($page, $mode)";
        check( 1 === substr_count( $visible_text, $sentence ), "$label must appear exactly once in visible text" );

        $paragraphs = $xpath->query( "//p[.='$sentence']" );
        check( 1 === $paragraphs->length, "$label must be in its own paragraph" );
        $paragraph = $paragraphs->item( 0 );
        $forbidden_ancestors = 'ancestor::a | ancestor::button | ancestor::h1 | ancestor::h2 | ancestor::h3 | ancestor::h4 | ancestor::h5 | ancestor::h6';
        check( 0 === $xpath->query( $forbidden_ancestors, $paragraph )->length, "$label is nested in a link, button or heading" );

        $links = $xpath->query( './/a', $paragraph );
        check( 1 === $links->length, "$label must have exactly one link" );
        $anchor = $links->item( 0 );
        check( $anchor->parentNode === $paragraph && $class === $anchor->getAttribute( 'class' ), "$label has incorrect link markup" );
        check( home_url( $path ) === $anchor->getAttribute( 'href' ), "$label has the wrong address" );
        check( $words === $anchor->textContent && 0 === $xpath->query( './/*', $anchor )->length, "$label links the wrong words" );
        check( 0 === $xpath->query( $forbidden_ancestors, $anchor )->length, "$label link is nested in a link, button or heading" );

        if ( 'B04' === $id || 'B46' === $id ) {
            $previous = $xpath->query( 'preceding-sibling::*[1][self::p]', $paragraph )->item( 0 );
            $reference = 'B04' === $id
                ? 'A certificate is required for travellers aged 1 year or over arriving from a country with a risk of yellow fever transmission.'
                : 'The first dose covers you for about a year; the booster stretches that out to 25 years.';
            check( $previous && $reference === trim( $previous->textContent ), "$label is not after its repeater description" );
        }
    }
}

$sentences_by_page = require __DIR__ . '/new-sentences.php';

$card = array( 'icon' => 'fas fa-check', 'title' => 'Saved card', 'description' => 'Saved card description.' );
$faq_rows = array( 'vaccine_faqs' => array(
    array( 'question' => 'First saved question?', 'answer' => 'First saved answer.' ),
    array( 'question' => 'Last saved question?', 'answer' => 'Last saved answer.' ),
) );
$vaccine = array( 'icon' => 'fas fa-shield-virus', 'badge_color' => 'gray', 'badge_text' => 'Certificate', 'short_desc' => 'Entry requirement' );
$rows_by_page = array(
    'denton/pneumonia' => $faq_rows,
    'bowland/travel-cape-verde' => array( 'cv_vaccinations' => array(
        array( 'name' => 'Yellow Fever', 'description' => 'A certificate is required for travellers aged 1 year or over arriving from a country with a risk of yellow fever transmission.' ) + $vaccine,
        array( 'name' => 'Other advice', 'description' => 'Other saved travel advice.' ) + $vaccine,
    ) ),
    'bowland/travel-kenya' => array( 'ke_stats' => array( array( 'icon' => 'fas fa-check', 'number' => 'Saved', 'label' => 'Itinerary' ) ) ),
    'bowland/pneumonia' => $faq_rows,
    'bowland/nhs-prescriptions' => array( 'np_process_steps' => array( $card ) ),
    'bowland/typhoid' => $faq_rows,
    'bowland/hepatitisa' => array( 'vaccine_protect_features' => array(
        array( 'title' => 'Dose One, Then a Top-Up', 'description' => 'The first dose covers you for about a year; the booster stretches that out to 25 years.' ) + $card,
        $card,
    ) ),
    'bowland/japaneseencephalitis' => array( 'vaccine_about_cards' => array( $card ) ),
    'bowland/malaria' => array( 'vaccine_details' => array( $card ) ),
    'denton/dtp' => array( 'vaccine_protect_features' => array( $card ) ),
);
$fields_by_page = array(
    'bowland/travel-kenya' => array( 'ke_hero_description' => 'Saved introduction.' ),
    'bowland/nhs-prescriptions' => array( 'np_process_description' => 'Nominate Bowland Pharmacy once and receive your medication, month after month.' ),
    // These two templates use fixed question lists.
    'bowland/mmr' => array( 'vaccine_faq_title' => 'Saved MMR questions' ),
    'denton/flu-vaccination' => array( 'flu_hero_description' => 'Saved flu introduction.' ),
);

// These sections print only when the field is saved, as it is on the live page.
$needed_fields = array(
    'bowland/nhs-prescriptions' => array( 'np_process_title' => 'Saved steps title' ),
    'denton/nhs-prescriptions' => array( 'np_hero_description' => 'Saved introduction.' ),
);

set_error_handler( static function ( $severity, $message, $file, $line ) {
    throw new ErrorException( $message, 0, $severity, $file, $line );
} );

try {
    $root = dirname( __DIR__ );
    require $root . '/bowland-pharmacy-theme/inc/travel-booking.php';
    require $root . '/bowland-pharmacy-theme/inc/text-links.php';
    require $root . '/denton-pharmacy-theme/inc/text-links.php';

    $total = array_sum( array_map( 'count', $sentences_by_page ) );
    check( $total >= 13, 'The 13 sentences of 17 December 2026 must stay in the list' );
    foreach ( $sentences_by_page as $page => $sentences ) {
        check_sentences( $page, render_template( $page, $needed_fields[$page] ?? array(), array() ), $sentences, 'defaults' );

        $saved_rows = $rows_by_page[$page] ?? array();
        $html = render_template( $page, $fields_by_page[$page] ?? $needed_fields[$page] ?? array(), $saved_rows );
        foreach ( $saved_rows as $repeater => $entries ) {
            check( count( $entries ) === ( $GLOBALS['test_repeater_offsets'][$repeater] ?? 0 ), "$page did not render the saved $repeater fixture" );
        }
        check_sentences( $page, $html, $sentences, 'saved' );
    }

    echo "RESULT: PASS ($total new sentences)\n";
} catch ( Throwable $error ) {
    fwrite( STDERR, $error->getMessage() . "\n" );
    echo "RESULT: FAIL\n";
    exit( 1 );
}
