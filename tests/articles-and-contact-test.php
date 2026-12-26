<?php
/**
 * Offline checks for article headings, video cards, article data for Google and the contact form's lengths, on both sites.
 * Usage: php tests/articles-and-contact-test.php
 * The headings part needs WordPress's own files: WP_DIR=/path/to/wordpress php tests/articles-and-contact-test.php
 */
define( 'ABSPATH', dirname( __DIR__ ) . '/' );
define( 'DAY_IN_SECONDS', 86400 );
$GLOBALS['fails'] = 0;
function ok( $pass, $label ) { $GLOBALS['fails'] += $pass ? 0 : 1; echo ( $pass ? 'PASS ' : 'FAIL ' ) . $label . "\n"; }

/** Loads named functions out of a theme file, without running the rest of it. */
function load_functions( $file, array $names ) {
    $source = file_get_contents( ABSPATH . $file );
    foreach ( $names as $name ) {
        if ( ! preg_match( '/^function ' . $name . '\(.*?^}$/ms', $source, $found ) ) {
            throw new Exception( "$name is not in $file" );
        }
        eval( $found[0] );
    }
}

class Sent extends Exception {}
function wp_send_json_error( $data ) { throw new Sent( $data['message'] ); }
function wp_send_json_success( $data ) { throw new Sent( $data['message'] ); }
function wp_verify_nonce() { return true; }
function wp_unslash( $value ) { return $value; }
function sanitize_text_field( $value ) { return trim( $value ); }
function sanitize_textarea_field( $value ) { return trim( $value ); }
function sanitize_email( $value ) { return trim( $value ); }
function is_email( $value ) { return (bool) filter_var( $value, FILTER_VALIDATE_EMAIL ); }
function home_url( $path = '' ) { return 'https://example.com' . $path; }
function wp_parse_url( $url, $part = -1 ) { return parse_url( $url, $part ); }
function wp_mail() { $GLOBALS['mails'] = ( $GLOBALS['mails'] ?? 0 ) + 1; return true; }
function esc_attr( $value ) { return htmlspecialchars( $value, ENT_QUOTES, 'UTF-8', false ); }
function esc_html( $value ) { return esc_attr( $value ); }
function esc_url( $value ) { return str_replace( "'", '&#039;', $value ); }
function shortcode_atts( $defaults, $given ) { return array_merge( $defaults, $given ); }
function get_transient() { return ''; }
function wp_json_encode( $value, $flags = 0 ) { return json_encode( $value, $flags ); }
function wp_strip_all_tags( $value ) { return trim( strip_tags( $value ) ); }
function is_single() { return true; }
function get_post_type() { return 'post'; }
function get_the_ID() { return 1; }
function sanitize_title( $value ) { return trim( preg_replace( '/[^a-z0-9]+/', '-', strtolower( $value ) ), '-' ); }

$wp = getenv( 'WP_DIR' );
if ( $wp ) {
    foreach ( array( 'class-wp-token-map.php', 'html-api/class-wp-html-attribute-token.php', 'html-api/class-wp-html-span.php', 'html-api/class-wp-html-doctype-info.php', 'html-api/class-wp-html-text-replacement.php', 'html-api/class-wp-html-decoder.php', 'html-api/class-wp-html-tag-processor.php' ) as $file ) {
        require_once "$wp/wp-includes/$file";
    }
    if ( ! function_exists( 'wp_has_noncharacters' ) ) { function wp_has_noncharacters() { return false; } }
    if ( ! function_exists( 'wp_kses_uri_attributes' ) ) { function wp_kses_uri_attributes() { return array( 'href', 'src' ); } }
}

foreach ( array( 'bowland' => 'bp', 'denton' => 'dp' ) as $site => $p ) {
    eval( "function {$p}_phone() { return '0161 000 0000'; } function {$p}_option( \$name, \$default ) { return \$default; } function {$p}_pharmacy_name() { return 'Example Pharmacy'; }" );
    load_functions( "$site-pharmacy-theme/inc/nhs-registration.php", array( "{$p}_contact_form_limits", "{$p}_form_lengths_ok", "{$p}_form_too_long_message" ) );
    load_functions( "$site-pharmacy-theme/inc/seo.php", array( "{$site}_pharmacy_encode_schema" ) );
    load_functions( "$site-pharmacy-theme/functions.php", array( "{$p}_contact_form_handler", "{$site}_pharmacy_vimeo_shortcode", "{$site}_pharmacy_add_toc", "{$site}_pharmacy_post_schema" ) );

    // The contact form.
    $send = function ( array $changes = array() ) use ( $p ) {
        $_POST = $changes + array( "{$p}_contact_nonce" => 'x', 'contact_name' => 'Margaret Example', 'contact_email' => 'margaret@example.com', 'contact_phone' => '', 'contact_subject' => 'General Enquiry', 'contact_message' => 'Hello' );
        $GLOBALS['mails'] = 0;
        try { ( "{$p}_contact_form_handler" )(); } catch ( Sent $sent ) { return array( $sent->getMessage(), $GLOBALS['mails'] ); }
    };
    $too_long = array( 'One of your answers is too long. Please shorten it and try again, or call us on 0161 000 0000 instead.', 0 );
    foreach ( ( "{$p}_contact_form_limits" )() as $box => $limit ) {
        ok( $too_long === $send( array( $box => str_repeat( 'a', $limit + 1 ) ) ), "$site $box over its limit is refused and not emailed" );
    }
    ok( 1 === $send( array( 'contact_message' => str_repeat( 'a', 5000 ) ) )[1], "$site full message is emailed" );
    ok( 1 === $send( array( 'contact_phone' => '0161 496 0000 extension 2045 (ask for Margaret)' ) )[1], "$site phone number with a note is emailed" );

    // A video card keeps its address in one place, as plain text.
    $card = new DOMDocument();
    $card->loadHTML( ( "{$site}_pharmacy_vimeo_shortcode" )( array( 'url' => "https://vimeo.com/123?a='b", 'title' => 'Example' ) ) );
    $box = $card->getElementsByTagName( 'div' )->item( 0 );
    ok( "https://vimeo.com/123?a='b" === $box->getAttribute( 'data-video-url' ), "$site video card holds its address" );
    ok( "openVideoModal(this.getAttribute('data-video-url'))" === $box->getAttribute( 'onclick' ), "$site video card opens that address" );

    // Article data keeps its marks encoded and reads back the same.
    $source = file_get_contents( ABSPATH . "$site-pharmacy-theme/functions.php" );
    preg_match( "/^function {$site}_pharmacy_post_schema\(.*?^}$/ms", $source, $schema );
    ok( 2 === substr_count( $schema[0], "{$site}_pharmacy_encode_schema(" ) && false === strpos( $schema[0], 'wp_json_encode' ), "$site article and FAQ data use the shared encoder" );
    $data = array( 'name' => 'Is 5 < 6 & "7" > 6?' );
    $text = ( "{$site}_pharmacy_encode_schema" )( $data );
    ok( ! preg_match( '/[<>&\']/', $text ) && $data === json_decode( $text, true ), "$site article data reads back the same" );

    // Headings and the contents list.
    if ( ! $wp ) {
        echo "SKIP $site headings: set WP_DIR to include them\n";
        continue;
    }
    $page = new DOMDocument();
    $page->loadHTML( '<meta charset="UTF-8"><div>' . ( "{$site}_pharmacy_add_toc" )( '<h2 data-id="x1">First part</h2><p>a</p><h2 class="x" id="own-id">Second part</h2><h3 title="it\'s &quot;third&quot;">Third part</h3><h2>First part again</h2>' ) . '</div>', LIBXML_NOERROR );
    $ids = $links = $titles = array();
    foreach ( ( new DOMXPath( $page ) )->query( '//h2[@id]|//h3[@id]' ) as $heading ) { $ids[] = $heading->getAttribute( 'id' ); $titles[] = $heading->getAttribute( 'title' ); }
    foreach ( ( new DOMXPath( $page ) )->query( '//nav//a' ) as $link ) { $links[] = ltrim( $link->getAttribute( 'href' ), '#' ); }
    ok( array( 'first-part', 'own-id', 'third-part', 'first-part-again' ) === $ids, "$site headings get and keep their ids" );
    ok( $ids === $links, "$site contents links match the headings" );
    ok( 'it\'s "third"' === $titles[2], "$site other heading attributes are unchanged" );
}
echo ( $GLOBALS['fails'] ? 'RESULT: FAIL' : 'RESULT: PASS' ) . ( $wp ? '' : ' (headings not included)' ) . "\n";
exit( $GLOBALS['fails'] ? 1 : 0 );
