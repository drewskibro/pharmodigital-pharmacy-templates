<?php
/** Offline regression test for the Denton and Bowland service page heroes. */

function get_header() {}
function get_footer() {}
function have_rows() { return false; }
function is_page() { return false; }
function get_posts() { return array(); }
function do_shortcode() { return ''; }
function wp_json_encode( $value ) { return json_encode( $value ); }
function wp_kses( $value ) { return strip_tags( $value, '<a>' ); }
function wp_get_attachment_image_url() { return 'https://example.test/hero.jpg'; }
function home_url( $path = '' ) { return 'https://example.test' . $path; }

function esc_html( $value ) {
    return htmlspecialchars( (string) $value, ENT_QUOTES, 'UTF-8', false );
}

function esc_attr( $value ) { return esc_html( $value ); }
function esc_url( $value ) { return esc_html( $value ); }

function get_field( $name, $scope = null ) {
    return 'option' === $scope ? ( $GLOBALS['test_options'][$name] ?? null ) : ( $GLOBALS['test_fields'][$name] ?? null );
}

// The theme helpers use their fallback for both null and empty strings.
function test_field( $name, $default, $scope = null ) {
    $value = get_field( $name, $scope );
    return null === $value || '' === $value ? $default : $value;
}

function dp_field( $name, $default = '' ) { return test_field( $name, $default ); }
function bp_field( $name, $default = '' ) { return test_field( $name, $default ); }
function dp_option( $name, $default = '' ) { return test_field( $name, $default, 'option' ); }
function bp_option( $name, $default = '' ) { return test_field( $name, $default, 'option' ); }
function dp_fa_class( $class ) { return $class; }
function bp_fa_class( $class ) { return $class; }
function dp_pharmacy_name() { return 'Denton Pharmacy'; }
function bp_pharmacy_name() { return 'Bowland Pharmacy'; }
function dp_phone_link() { return '01614960000'; }
function bp_phone_link() { return '01614960000'; }
function dp_phone() { return '0161 496 0000'; }
function bp_phone() { return '0161 496 0000'; }

function check( $condition, $message ) {
    if ( ! $condition ) {
        throw new RuntimeException( $message );
    }
}

function render_hero( $template, $options, $fields = array() ) {
    $GLOBALS['test_options'] = $options;
    $GLOBALS['test_fields'] = $fields;
    ob_start();
    try {
        require $template;
        $page = ob_get_contents();
    } finally {
        ob_end_clean();
    }
    check( preg_match( '~<section\b.*?</section>~s', $page, $matches ), 'Hero section missing' );

    $document = new DOMDocument();
    $document->loadHTML( '<meta charset="UTF-8">' . $matches[0], LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET );
    return new DOMXPath( $document );
}

function check_hero( $template, $helper, $page, $prefix, $field, $price_line, $button_text, $button_price, $calendar ) {
    $rating = array( 'google_rating' => '4.8', 'google_review_count' => '137+' );
    $hero = render_hero( $template, $rating );
    $content = '//div[@class="' . $prefix . '-hero-content"]';
    $actions = $content . '/div[@class="' . $prefix . '-hero-actions"]';
    $booking = $actions . '/a[1]';
    $rating_line = $content . '/p[@class="' . $prefix . '-hero-rating"]';
    $price = $content . '/p[@class="' . $prefix . '-hero-price-line"]';

    $expected = array(
        'div:section-badge',
        'h1:' . $prefix . '-hero-title',
        'p:' . $prefix . '-hero-rating',
        'p:' . $prefix . '-hero-price-line',
        'div:' . $prefix . '-hero-actions',
    );
    if ( 'ear-wax-removal' === $page ) {
        $expected[] = 'h2:earwax-hero-subtitle';
    }
    $expected[] = 'p:' . $prefix . '-hero-description';
    $expected[] = 'div:' . $prefix . '-hero-trust';
    $actual = array();
    foreach ( $hero->query( $content . '/*' ) as $child ) {
        $actual[] = $child->tagName . ':' . $child->getAttribute( 'class' );
    }
    check( $expected === $actual, 'Hero sections are out of order' );
    check( 1 === $hero->query( $content . '/following-sibling::div[@class="' . $prefix . '-hero-visual"]' )->length, 'Visual must follow the text' );
    check( 1 === $hero->query( $rating_line . '/i[@class="fas fa-star" and @aria-hidden="true"]' )->length, 'Decorative star missing' );
    check( '4.8 on Google, 137+ reviews' === $hero->evaluate( "normalize-space($rating_line)" ), 'Configured rating and count missing' );
    check( $price_line === $hero->evaluate( "normalize-space($price)" ), 'Default price line missing' );
    check( "$button_text · $button_price" === $hero->evaluate( "normalize-space($booking)" ), 'Default button price missing' );
    check( $calendar === $hero->evaluate( "string($booking/@href)" ), 'Booking link fallback changed' );
    check( 'Call 0161 496 0000' === $hero->evaluate( "normalize-space($actions/a[2])" ), 'Call button missing' );
    check( 'tel:01614960000' === $hero->evaluate( "string($actions/a[2]/@href)" ), 'Call link changed' );

    $hero = render_hero( $template, $rating, array( $field . '_hero_cta_price' => '', 'ew_trust_3' => 'Old trust price' ) );
    check( $button_text === $hero->evaluate( "normalize-space($booking)" ), 'Blank price leaves a suffix or separator' );
    if ( 'ear-wax-removal' === $page ) {
        check( 2 === $hero->query( '//div[@class="earwax-hero-trust-item"]' )->length, 'Expected two ear wax trust items' );
    }

    $hero = render_hero( $template, array( 'google_rating' => '', 'google_review_count' => '137+' ) );
    check( 0 === $hero->query( $rating_line )->length, 'Blank rating leaves a rating line' );
    $hero = render_hero( $template, array( 'google_rating' => '4.6', 'google_review_count' => '' ) );
    check( '4.6 on Google' === $hero->evaluate( "normalize-space($rating_line)" ), 'Blank count leaves review text or punctuation' );
    $hero = render_hero( $template, array( 'google_rating' => '4.7' ) );
    check( '4.7 on Google' === $hero->evaluate( "normalize-space($rating_line)" ), 'Missing count leaves review text or punctuation' );

    $url = 'https://example.test/booking?service=one&week=two';
    $unescaped = '<b>"test" & input</b>';
    $hero = render_hero(
        $template,
        array( 'google_rating' => $unescaped, 'google_review_count' => $unescaped ),
        array(
            $field . '_hero_cta_url'     => $url,
            $field . '_hero_cta_text'    => 'Book ' . $unescaped,
            $field . '_hero_cta_price'   => 'from ' . $unescaped,
            $field . '_hero_price_line' => $unescaped,
        )
    );
    check( "$unescaped on Google, $unescaped reviews" === $hero->evaluate( "normalize-space($rating_line)" ), 'Rating or review count escaped incorrectly' );
    check( $unescaped === $hero->evaluate( "normalize-space($price)" ), 'Price line escaped incorrectly' );
    check( "Book $unescaped · from $unescaped" === $hero->evaluate( "normalize-space($booking)" ), 'Button text or price escaped incorrectly' );
    check( 0 === $hero->query( "$content//b" )->length, 'A field injected markup into the hero' );
    check( $url === $hero->evaluate( "string($booking/@href)" ), 'Configured booking URL changed' );

    $source = file_get_contents( $template );
    foreach ( array( 'google_rating', 'google_review_count' ) as $option ) {
        $calls = preg_match_all( '~\b\w+_option\(\s*[\'"]' . $option . '[\'"][^)]*\)~', $source, $matches );
        $without_default = $helper . "_option( '$option' )";
        $with_empty_default = $helper . "_option( '$option', '' )";
        check( 1 === $calls && in_array( $matches[0][0], array( $without_default, $with_empty_default ), true ), "$option must use the theme option helper without a numeric fallback" );
    }
    $rating_literal = '~\b\d+(?:\.\d+)?\+?\s*(?:stars?\b|(?:on\s+)?Google\b|reviews?\b)|\bGoogle\s+(?:rating|reviews?)\s*[:=]?\s*\d~i';
    check( ! preg_match( $rating_literal, $source ), 'Hardcoded Google rating or review count' );
}

set_error_handler( static function ( $severity, $message, $file, $line ) {
    throw new ErrorException( $message, 0, $severity, $file, $line );
} );

$cases = array(
    array( 'ear-wax-removal', 'earwax', 'ew', 'One ear £40 · Both ears £60 · Consultation included', 'Book Your Appointment', 'from £40', '#ear-wax-calendar' ),
    array( 'blood-testing', 'bloodtest', 'bt', 'Tests from £39', 'Book Blood Test', 'from £39', '#blood-testing-calendar' ),
);
$passed = true;
foreach ( array( 'denton' => 'dp', 'bowland' => 'bp' ) as $theme => $helper ) {
    foreach ( $cases as list( $page, $prefix, $field, $price_line, $button_text, $button_price, $calendar ) ) {
        $template = dirname( __DIR__ ) . "/$theme-pharmacy-theme/page-templates/page-$page.php";
        try {
            check_hero( $template, $helper, $page, $prefix, $field, $price_line, $button_text, $button_price, $calendar );
        } catch ( Throwable $error ) {
            fwrite( STDERR, "$theme $page: " . $error->getMessage() . "\n" );
            $passed = false;
        }
    }
}
echo $passed ? "RESULT: PASS\n" : "RESULT: FAIL\n";
exit( $passed ? 0 : 1 );
