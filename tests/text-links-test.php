<?php
/** Offline regression test for the approved Bowland and Denton text links. */

function get_header() {}
function get_footer() {}
function add_filter() {}
function get_template_part() {}
function wp_nonce_field() {}
function wp_reset_postdata() {}
function is_page() { return false; }
function do_shortcode() { return ''; }
function dp_phone() { return '0161 496 0000'; }
function bp_phone() { return '0161 496 0000'; }
function dp_phone_link() { return '01614960000'; }
function bp_phone_link() { return '01614960000'; }
function dp_pharmacy_name() { return 'Denton Pharmacy'; }
function bp_pharmacy_name() { return 'Bowland Pharmacy'; }
function dp_fa_class( $class ) { return $class; }
function bp_fa_class( $class ) { return $class; }
function dp_booking_url() { return home_url( '/book-appointment/' ); }
function bp_booking_url() { return home_url( '/book-appointment/' ); }
function bp_yellow_fever_booking_url() { return bp_booking_url(); }
function wp_get_attachment_image_url() { return home_url( '/test-image.jpg' ); }
function get_theme_file_uri( $path ) { return home_url( '/' . $path ); }
function content_url( $path ) { return home_url( '/wp-content' . $path ); }
function untrailingslashit( $path ) { return rtrim( $path, '/\\' ); }
function wp_kses_post( $text ) { return strip_tags( $text, '<a><strong>' ); }
function dp_npreg_keep_label() { return '2 years'; }
function bp_npreg_keep_label() { return '2 years'; }
function add_query_arg( $key, $value, $url ) { return $url . '?' . http_build_query( array( $key => $value ) ); }

class WP_Query {
    public function __construct( $args ) {}
    public function have_posts() { return false; }
}

function home_url( $path = '' ) {
    return 'https://pharmacy.example.test' . $path;
}

function esc_html( $value ) {
    return htmlspecialchars( (string) $value, ENT_QUOTES, 'UTF-8', false );
}

function esc_attr( $value ) { return esc_html( $value ); }
function esc_url( $value ) { return esc_html( $value ); }
function get_field( $name ) { return $GLOBALS['test_fields'][$name] ?? null; }
function dp_field( $name, $default = '' ) { return test_field( $name, $default ); }
function bp_field( $name, $default = '' ) { return test_field( $name, $default ); }
function dp_option( $name, $default = '' ) { return $default; }
function bp_option( $name, $default = '' ) { return $default; }

function test_field( $name, $default ) {
    $value = get_field( $name );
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
    $template = dirname( __DIR__ ) . "/$theme-pharmacy-theme/page-templates/page-$slug.php";
    ob_start();
    try {
        require $template;
        return ob_get_contents();
    } finally {
        ob_end_clean();
    }
}

function inline_link( $prefix, $escaped_words, $path ) {
    return '<a class="' . $prefix . '-text-link" href="' . esc_url( home_url( $path ) ) . '">' . $escaped_words . '</a>';
}

function check_helper( $prefix ) {
    $helper = $prefix . '_text_link';
    $path = '/one/?a=1&b=2';
    $link = inline_link( $prefix, 'MMR', $path );
    $existing = '<A href="/other/"><strong>MMR</strong></A>';
    $quoted_tag = '<span title="Look > MMR" data-label="MMR">Before</span>';
    $cases = array(
        array( 'MMR or MMR', 'MMR', "$link or MMR" ),
        array( 'MMRV preMMR MMR2 MMR_word éMMR MMRé (MMR).', 'MMR', "MMRV preMMR MMR2 MMR_word éMMR MMRé ($link)." ),
        array( 'mmr or Mmr', 'MMR', 'mmr or Mmr' ),
        array( 'No occurrence.', 'MMR', 'No occurrence.' ),
        array( 'No occurrence.', '', 'No occurrence.' ),
        array( $existing, 'MMR', $existing ),
        array( "$quoted_tag <!-- MMR > --> $existing MMR", 'MMR', "$quoted_tag <!-- MMR > --> $existing $link" ),
        array( '&ldquo;intro&rdquo;&mdash;MMR.', 'MMR', "&ldquo;intro&rdquo;&mdash;$link." ),
        array( '&#65;MMR MMR&#x56; &#77;MR', 'MMR', '&#65;MMR MMR&#x56; ' . inline_link( $prefix, '&#77;MR', $path ) ),
        array( 'Try A &amp; B.', 'A & B', 'Try ' . inline_link( $prefix, 'A &amp; B', $path ) . '.' ),
        array( 'Try A &#38; B.', 'A &amp; B', 'Try ' . inline_link( $prefix, 'A &#38; B', $path ) . '.' ),
        array( 'Your child&#039;s dose', "child's", 'Your ' . inline_link( $prefix, 'child&#039;s', $path ) . ' dose' ),
        array( 'Your child&rsquo;s dose', 'child’s', 'Your ' . inline_link( $prefix, 'child&rsquo;s', $path ) . ' dose' ),
        array( 'Tetanus/Diphtheria/Polio', 'Tetanus/Diphtheria/Polio', inline_link( $prefix, 'Tetanus/Diphtheria/Polio', $path ) ),
    );
    foreach ( $cases as list( $html, $words, $expected ) ) {
        check( $expected === $helper( $html, $words, $path ), "$prefix helper failed for $html" );
    }

    $one = $helper( 'MMR or shingles', 'MMR', $path );
    $two = $helper( $one, 'shingles', '/two/' );
    check( "$link or " . inline_link( $prefix, 'shingles', '/two/' ) === $two, "$prefix helper lost one of two links" );
    check( $two === $helper( $two, 'MMR', '/three/' ), "$prefix helper replaced an existing anchor" );
}

function check_template_links( $page, $html, $links ) {
    $prefix = strpos( $page, 'denton/' ) === 0 ? 'dp' : 'bp';
    $document = new DOMDocument();
    $document->loadHTML( '<meta charset="UTF-8">' . $html, LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET );
    $xpath = new DOMXPath( $document );
    $anchors = $xpath->query( "//a[@class='$prefix-text-link']" );
    // A page can also carry approved new sentences, each with its own link.
    $new_sentences = require __DIR__ . '/new-sentences.php';
    $expected_total = count( $links );
    foreach ( $new_sentences[$page] ?? array() as $id => list( $sentence, $words, $path ) ) {
        $new_anchor = $xpath->query( "//p[.='$sentence']/a[@class='$prefix-text-link' and @href='" . home_url( $path ) . "' and .='$words']" );
        check( 1 === $new_anchor->length, "$page did not render the new sentence $id once" );
        $expected_total++;
    }
    check( $expected_total === $anchors->length, "$page rendered {$anchors->length} approved links, expected $expected_total" );

    foreach ( $links as $id => list( $words, $path, $sentence ) ) {
        $matches = 0;
        foreach ( $anchors as $anchor ) {
            if ( $anchor->textContent !== $words || $anchor->getAttribute( 'href' ) !== home_url( $path ) ) {
                continue;
            }

            $before = '';
            $after = '';
            for ( $node = $anchor->previousSibling; $node; $node = $node->previousSibling ) {
                $before = $node->textContent . $before;
            }
            for ( $node = $anchor->nextSibling; $node; $node = $node->nextSibling ) {
                $after .= $node->textContent;
            }
            list( $left, $right ) = explode( $words, $sentence, 2 );
            if ( false === strpos( $before . "\0" . $after, $left . "\0" . $right ) ) {
                continue;
            }

            $parent_tags = 'B37' === $id ? array( 'h3' ) : array( 'p', 'li' );
            check( in_array( $anchor->parentNode->nodeName, $parent_tags, true ), "$id has the wrong parent" );
            check( 0 === $xpath->query( 'ancestor::a | ancestor::button | .//*[not(self::wbr)]', $anchor )->length, "$id has nesting or extra markup" );
            check( ( 'B37' === $id ? 2 : 0 ) === $xpath->query( './/wbr', $anchor )->length, "$id has the wrong number of line break points" );
            $matches++;
        }
        check( 1 === $matches, "$id did not link the exact approved words in the approved sentence to $path" );
    }
}

function vaccine_row( $name, $description ) {
    return array( 'name' => $name, 'description' => $description, 'badge_color' => 'blue' );
}

$prices = 'Clear, upfront pricing across our weight loss treatments, travel vaccinations, private services and NHS care.';
$shingles = 'After chickenpox, the virus stays dormant in the body and can reappear later in life as shingles.';
$nomination = 'so prescriptions from your GP practice come to us';
$microsuction = 'Wax removal by microsuction, with the ear checked as we go and progress explained to you.';
$kenya = 'We are a designated Yellow Fever Vaccination Centre.';
$brazil = 'Recommended for travel to many parts of Brazil. We are a designated Yellow Fever Vaccination Centre.';
$dengue = 'Dengue fever is a risk nationwide.';
$hepatitis = 'Hepatitis B vaccination can be considered for any traveller.';
$je_india = 'These details help assess whether Japanese encephalitis vaccination is appropriate for you.';
$je_thailand = 'Dengue mosquitoes bite mainly in the day, and malaria and Japanese encephalitis mosquitoes mainly between dusk and dawn.';

$links = array(
    'denton/blister-packs' => array(
        'D01' => array( 'blister packs', '/health-hub/blister-packs-pharmacy-denton/', 'If you take three or more different medications a day, blister packs remove the guesswork.' ),
        'D17' => array( 'repeat prescriptions', '/nhs-prescriptions/', 'We sort repeat prescriptions directly with your GP.' ),
    ),
    'denton/contraception' => array( 'D07' => array( 'oral contraceptive pill', '/health-hub/contraceptive-pill-pharmacy-without-gp/', 'Start or continue your oral contraceptive pill directly with our pharmacist — no GP appointment needed.' ) ),
    'denton/travel-kenya' => array( 'D10' => array( 'Yellow Fever Vaccination Centre', '/yellow-fever-manchester/', $kenya ) ),
    'denton/team' => array( 'D13' => array( 'medical weight loss', '/weight-loss/', 'As an Independent Prescriber, he specialises in travel health, medical weight loss, and ear wax removal.' ) ),
    'denton/switch-provider' => array( 'D14' => array( 'weight loss programme', '/weight-loss/', "Already on a weight loss programme that isn't delivering?" ) ),
    'denton/nhs-services' => array( 'D15' => array( 'Pharmacy First consultations', '/pharmacy-first/', 'Prescriptions, Pharmacy First consultations, flu jabs, and more' ) ),
    'denton/nhs-prescriptions-register' => array( 'D18' => array( 'prescriptions from your GP practice', '/nhs-prescriptions/', $nomination ) ),
    'denton/covid-vaccination' => array( 'D20' => array( 'Flu Vaccination page', '/flu-vaccination/', 'See our Flu Vaccination page for details.' ) ),
    'denton/pneumonia' => array( 'D21' => array( 'flu vaccination', '/flu-vaccination/', 'Can be given at the same appointment as your flu vaccination, saving you a return visit.' ) ),
    'denton/corporate' => array( 'D22' => array( 'seasonal flu', '/flu-vaccination/', 'From seasonal flu to travel health — all in one place' ) ),
    'denton/chickenpox' => array(
        'D23' => array( 'shingles', '/shingles-vaccination/', $shingles ),
        'D36' => array( 'MMR', '/mmr-vaccination/', "including how it fits around your child's NHS MMR or MMRV doses." ),
    ),
    'denton/blood-testing' => array( 'D26' => array( 'iron studies', '/health-hub/tired-all-the-time-blood-test-denton/', 'cholesterol and lipid profiles, vitamin D, iron studies, and more.' ) ),
    'denton/ear-wax-removal' => array( 'D30' => array( 'Wax removal by microsuction', '/health-hub/microsuction-ear-wax-appointment-denton/', $microsuction ) ),
    'bowland/yellow-fever' => array( 'B03' => array( 'lifelong protection', '/health-hub/how-long-does-yellow-fever-vaccine-last/', 'One injection provides lifelong protection for most travellers.' ) ),
    'bowland/ear-wax-removal' => array( 'B05' => array( 'blocked ears', '/health-hub/blocked-ears-ear-wax-advice/', "Don't let blocked ears hold you back. Recognise these common symptoms?" ) ),
    'bowland/typhoid' => array( 'B08' => array( 'free on the NHS', '/health-hub/the-ultimate-pre-travel-health-checklist/', 'Typhoid vaccine for travel can be free on the NHS from your GP surgery.' ) ),
    'bowland/flu-vaccination' => array( 'B10' => array( 'COVID Vaccination page', '/covid-vaccination/', 'See our COVID Vaccination page for details.' ) ),
    'bowland/corporate' => array(
        'B11' => array( 'COVID-19 vaccinations', '/covid-vaccination/', 'COVID-19 vaccinations require a check of age, previous doses and suitability.' ),
        'B16' => array( 'travel vaccinations', '/travel-clinic/', 'We can discuss seasonal flu, COVID vaccination, travel vaccinations and occupational hepatitis B. We confirm the options and location after assessment.' ),
        'B20' => array( 'Yellow Fever', '/yellow-fever-manchester/', 'Yellow Fever vaccination requires a designated centre. Ask about hepatitis A, hepatitis B, typhoid and malaria prevention.' ),
        'B23' => array( 'seasonal flu', '/flu-vaccination/', 'From seasonal flu to travel health — all in one place' ),
    ),
    'bowland/chickenpox' => array( 'B13' => array( 'shingles', '/shingles-vaccination/', $shingles ) ),
    'bowland/prices' => array(
        'B17' => array( 'travel vaccinations', '/travel-clinic/', $prices ),
        'B29' => array( 'weight loss treatments', '/weight-loss/', $prices ),
    ),
    'bowland/travel-kenya' => array( 'B18' => array( 'Yellow Fever Vaccination Centre', '/yellow-fever-manchester/', $kenya ) ),
    'bowland/travel-brazil' => array(
        'B19' => array( 'Yellow Fever Vaccination Centre', '/yellow-fever-manchester/', $brazil ),
        'B34' => array( 'Dengue fever', '/dengue-fever-vaccination/', $dengue . ' Zika and Chikungunya are also present.' ),
    ),
    'bowland/pneumonia' => array( 'B21' => array( 'flu jab', '/flu-vaccination/', 'Can be combined with your flu jab' ) ),
    'bowland/dtp' => array( 'B24' => array( 'polio booster before you travel', '/health-hub/polio-booster-before-travel/', 'our Wythenshawe pharmacy can give a single combined diphtheria, tetanus and polio booster before you travel.' ) ),
    'bowland/switch-provider' => array( 'B28' => array( 'weight loss care', '/weight-loss/', 'Discover why patients across Greater Manchester are choosing Bowland Pharmacy for their weight loss care' ) ),
    'bowland/travel-vietnam' => array( 'B33' => array( 'Dengue fever', '/dengue-fever-vaccination/', 'Malaria risk is low in major cities and coastal resorts but present in rural areas. ' . $dengue ) ),
    'bowland/travel-india' => array(
        'B35' => array( 'Japanese encephalitis vaccination', '/japanese-encephalitis-vaccination/', $je_india ),
        'B47' => array( 'Hepatitis B vaccination', '/hepatitis-b-occupational/', $hepatitis ),
    ),
    'bowland/travel-thailand' => array(
        'B36' => array( 'Japanese encephalitis', '/japanese-encephalitis-vaccination/', $je_thailand ),
        'B37' => array( 'Tetanus/Diphtheria/Polio', '/dtp-vaccination/', 'Tetanus/Diphtheria/Polio' ),
    ),
    'bowland/meningitis-b' => array( 'B38' => array( 'MenACWY vaccine', '/meningitis-acwy-vaccination/', 'The MenACWY vaccine helps protect against four other groups (A, C, W and Y).' ) ),
    'bowland/nhs-prescriptions-register' => array( 'B49' => array( 'prescriptions from your GP practice', '/nhs-prescriptions/', $nomination ) ),
    'bowland/dengue' => array( 'B51' => array( 'Thailand', '/travel-thailand/', 'Dengue is found in places such as Thailand, Indonesia, Vietnam, Brazil and the Caribbean.' ) ),
);

// Use the approved wording in saved data with a suffix to distinguish it from a PHP default.
$saved_field_names = array(
    'denton/contraception' => array( 'contra_hero_description', 'D07' ),
    'denton/nhs-services' => array( 'nhs_hero_description', 'D15' ),
    'denton/corporate' => array( 'vaccine_about_desc', 'D22' ),
    'denton/chickenpox' => array( 'vaccine_callout_text', 'D23' ),
    'bowland/ear-wax-removal' => array( 'ew_symptoms_description', 'B05' ),
    'bowland/corporate' => array( 'vaccine_about_desc', 'B23' ),
    'bowland/chickenpox' => array( 'vaccine_callout_text', 'B13' ),
    'bowland/prices' => array( 'prices_hero_description', 'B29' ),
    'bowland/dtp' => array( 'vaccine_hero_description', 'B24' ),
    'bowland/switch-provider' => array( 'sp_benefits_description', 'B28' ),
    'bowland/travel-vietnam' => array( 'td_malaria_intro', 'B33' ),
);
$fields = array();
foreach ( $saved_field_names as $page => list( $field, $id ) ) {
    $fields[$page][$field] = $links[$page][$id][2] . ' <Saved & verified>';
}
$fields['denton/blister-packs']['bp_hero_description'] = 'Ask us about blister packs or repeat prescriptions.';
$fields['bowland/travel-brazil']['td_malaria_intro'] = 'Dengue fever is also discussed below. Malaria risk is high in the Amazon basin. ' . $links['bowland/travel-brazil']['B34'][2];

$kenya_rows = array( 'ke_vaccinations' => array( vaccine_row( 'Other advice', 'Yellow Fever Vaccination Centre' ), vaccine_row( 'Yellow Fever', 'Saved risk advice. ' . $kenya ) ) );
$rows = array(
    'denton/blister-packs' => array(
        'bp_elig_items' => array( array( 'title' => 'Multiple daily medications', 'description' => $links['denton/blister-packs']['D01'][2] ) ),
        'bp_process_steps' => array( array( 'title' => 'Collect or We Deliver', 'description' => $links['denton/blister-packs']['D17'][2] ) ),
        'bp_faqs' => array( array( 'question' => 'Who can use this?', 'answer' => 'Ask us about repeat prescriptions.' ) ),
    ),
    'denton/blood-testing' => array( 'bt_faqs' => array(
        array( 'question' => 'Do I need a referral?', 'answer' => 'Ask us about iron studies.' ),
        array( 'question' => 'Which tests can I get?', 'answer' => 'We offer ' . $links['denton/blood-testing']['D26'][2] ),
    ) ),
    'denton/ear-wax-removal' => array( 'ew_process_steps' => array(
        array( 'title' => 'Initial Assessment', 'description' => 'Wax removal by microsuction is discussed here.' ),
        array( 'title' => 'Microsuction Treatment', 'description' => $microsuction . ' Saved step.' ),
    ) ),
    'denton/switch-provider' => array( 'sp_process_steps' => array(
        array( 'title' => 'Book Consultation', 'description' => $links['denton/switch-provider']['D14'][2] . ' Saved step.' ),
        array( 'title' => 'We Handle Everything', 'description' => 'Ask about your weight loss programme.' ),
    ) ),
    'denton/team' => array( 'team_members' => array(
        array( 'name' => 'Someone else', 'bio' => 'Ask about medical weight loss.' ),
        array( 'name' => 'Ahmed', 'bio' => 'Saved biography. ' . $links['denton/team']['D13'][2] ),
    ) ),
    'denton/travel-kenya' => $kenya_rows,
    'bowland/travel-kenya' => $kenya_rows,
    'bowland/travel-brazil' => array( 'td_vaccinations' => array( vaccine_row( 'Yellow Fever', $brazil . ' Saved advice.' ) ) ),
    'bowland/travel-india' => array( 'in_vaccinations' => array(
        vaccine_row( 'General advice', 'Ask about Japanese encephalitis vaccination and Hepatitis B vaccination.' ),
        vaccine_row( 'Hepatitis B', $hepatitis . ' Saved advice.' ),
        vaccine_row( 'Japanese Encephalitis', 'Tell the pharmacist your itinerary. ' . $je_india ),
    ) ),
    'bowland/travel-thailand' => array(
        'td_vaccinations' => array( vaccine_row( 'Tetanus/Diphtheria/Polio', 'Check your routine vaccinations.' ) ),
        'td_health_tips' => array(
            array( 'title' => 'General advice', 'description' => 'Ask about Japanese encephalitis.' ),
            array( 'title' => 'Insect Protection', 'description' => 'Use repellent. ' . $je_thailand ),
        ),
    ),
);

set_error_handler( static function ( $severity, $message, $file, $line ) {
    throw new ErrorException( $message, 0, $severity, $file, $line );
} );

try {
    $root = dirname( __DIR__ );
    require $root . '/bowland-pharmacy-theme/inc/travel-booking.php';

    // Render each saved fixture before loading the optional link helper.
    $unlinked = array();
    foreach ( $links as $page => $approved ) {
        $unlinked[$page] = render_template( $page, $fields[$page] ?? array(), $rows[$page] ?? array() );
    }

    foreach ( array( 'denton' => 'dp', 'bowland' => 'bp' ) as $theme => $prefix ) {
        require "$root/$theme-pharmacy-theme/inc/text-links.php";
        check_helper( $prefix );
    }

    check( 40 === array_sum( array_map( 'count', $links ) ), 'Expected 40 approved rows' );
    foreach ( $links as $page => $approved ) {
        $html = render_template( $page, $fields[$page] ?? array(), $rows[$page] ?? array() );
        check_template_links( $page, $html, $approved );
        check( strip_tags( $unlinked[$page] ) === strip_tags( $html ), "$page visible text changed" );

        if ( isset( $saved_field_names[$page] ) ) {
            check( false !== strpos( $html, '&lt;Saved &amp; verified&gt;' ), "$page did not escape the saved field" );
        }
        if ( isset( $rows[$page] ) && ! in_array( $page, array( 'denton/blister-packs', 'denton/switch-provider' ), true ) ) { // these two have no such words in their defaults
            $html = render_template( $page, $fields[$page] ?? array(), array() );
            check_template_links( $page, $html, $approved );
        }
    }

    // This long name must be able to break after each slash, or phones scroll sideways.
    foreach ( array( 'bowland/travel-india' => 'in_vaccinations', 'denton/travel-india' => 'in_vaccinations', 'bowland/travel-thailand' => 'td_vaccinations', 'denton/travel-thailand' => 'td_vaccinations' ) as $page => $field ) {
        foreach ( array( array( $field => array( vaccine_row( 'Tetanus/Diphtheria/Polio', 'Saved advice.' ) ) ), array() ) as $vaccines ) {
            $html = render_template( $page, array(), $vaccines );
            check( 1 === substr_count( $html, 'Tetanus/<wbr>Diphtheria/<wbr>Polio' ) && false === strpos( $html, 'Tetanus/Diphtheria/Polio' ), "$page heading cannot break on a phone" );
        }
    }

    $image_steps = $rows['denton/ear-wax-removal'];
    $image_steps['ew_process_steps'] = array( $image_steps['ew_process_steps'][1] + array( 'image' => 123 ) );
    check_template_links( 'denton/ear-wax-removal', render_template( 'denton/ear-wax-removal', array(), $image_steps ), $links['denton/ear-wax-removal'] );

    echo "RESULT: PASS (40 approved links)\n";
} catch ( Throwable $error ) {
    fwrite( STDERR, $error->getMessage() . "\n" );
    echo "RESULT: FAIL\n";
    exit( 1 );
}
