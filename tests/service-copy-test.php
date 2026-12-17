<?php
/** Check both default and previously saved service text without a WordPress install. */
define( 'ABSPATH', dirname( __DIR__ ) . '/' );
require __DIR__ . '/text-links-test.php';

function is_admin() { return $GLOBALS['admin_mode'] ?? false; }
function get_page_template_slug( $id ) { return $GLOBALS['copy_template']; }

foreach ( array( 'bowland' => 'bp', 'denton' => 'dp' ) as $branch => $prefix ) {
    require ABSPATH . $branch . '-pharmacy-theme/inc/service-copy.php';
    $filter = $prefix . '_service_copy';
    $field  = array( 'name' => 'private_notes', 'type' => 'text' );
    $old    = '2 or 3 doses depending on age';
    $new    = '1, 2 or 3 doses depending on age and immune status';
    $GLOBALS['copy_template'] = 'page-templates/page-prices.php';
    check( $new === $filter( $old, 101, $field ), "$branch saved HPV note" );
    check( $old === $filter( $old, 'option', $field ), "$branch option isolation" );
    check( $old === $filter( $old, 101, array( 'type' => 'url' ) ), "$branch nontext isolation" );
    check( $old . '.' === $filter( $old . '.', 101, $field ), "$branch later edits preserved" );
    $GLOBALS['admin_mode'] = true;
    check( $old === $filter( $old, 101, $field ), "$branch editor isolation" );
    $GLOBALS['admin_mode'] = false;
    $GLOBALS['copy_template'] = 'page-templates/page-travel-health.php';
    check( $old === $filter( $old, 101, $field ), "$branch template isolation" );
    check( 'Available' === $filter( 'Available', 101, $field ), "$branch label isolation" );
    check( 'Travel vaccines' === $filter( 'Available', 101, array( 'type' => 'text', 'name' => 'th_vaccines_title_highlight' ) ), "$branch saved travel heading" );

    $rows = array( 'prices_travel' => array(
        array( 'travel_vaccine_name' => 'Cholera (two-dose oral vaccine)', 'travel_price_per_dose' => '£35', 'travel_course_price' => '£70 (2 doses)' ),
        array( 'travel_vaccine_name' => 'Cholera (single-dose oral vaccine)', 'travel_course_price' => '£70 (single dose)' ),
        array( 'travel_vaccine_name' => 'Dengue Fever', 'travel_price_per_dose' => '£100' ),
        array( 'travel_vaccine_name' => 'Hepatitis A+B Combined' ),
        array( 'travel_vaccine_name' => 'Example malaria prevention', 'travel_category' => 'antimalarial' ),
        array( 'travel_vaccine_name' => 'Example', 'travel_course_price' => '£70 (2 doses)' ),
    ) );
    $prices = render_template( "$branch/prices", array(), $rows );
    check( 1 === substr_count( $prices, '£70 (2 doses)' ), "$branch unrelated course price" );
    check( false !== strpos( $prices, '£70 for 2 doses from age 6' ) && false !== strpos( $prices, 'Ages 2 to 5 need 3 doses' ), "$branch cholera age bands" );
    check( false !== strpos( $prices, 'The course price shown is for three doses.' ), "$branch combined course" );
    check( false !== strpos( $prices, '>Malaria prevention</h3>' ), "$branch malaria heading" );
    check( 3 === substr_count( $prices, 'Enquiries only.' ), "$branch price table availability" );
    $page = render_template( "$branch/pneumonia", array(), array() );
    check( false !== strpos( $page, 'from age 2 for private pneumococcal vaccination' ) && false !== strpos( $page, '65 or over' ), "$branch private and NHS distinction" );
    foreach ( array( 'cholera', 'dengue' ) as $service ) {
        $page = render_template( "$branch/$service", array( 'vaccine_cta_text' => 'Book Now' ), array() );
        check( 1 === substr_count( $page, 'id="booking-widget"' ) && false !== strpos( $page, 'Contact the pharmacy' ), "$branch $service contact" );
        check( ! preg_match( '/<iframe|acuityscheduling|Book Now|Book Appointment/i', $page ), "$branch $service direct booking" );
    }
    echo "$branch service text passed\n";
}

// The saved answer has different surrounding sentences from the template default.
$GLOBALS['copy_template'] = 'page-templates/page-yellow-fever.php';
$question = array( 'name' => 'answer', 'type' => 'textarea' );
$answer = 'Yellow fever vaccination must be given at least 10 days before travel. The certificate becomes valid 10 days after vaccination. We recommend booking as early as possible to ensure you\'re protected before your departure.';
check( 'A first certificate becomes valid 10 days after vaccination. Please seek travel advice as early as possible. If you have been vaccinated before, ask our pharmacist to check your certificate.' === dp_service_copy( $answer, 12, $question ), 'Denton saved certificate timing' );
check( $answer . ' Updated' === dp_service_copy( $answer . ' Updated', 12, $question ), 'Denton revised FAQ preserved' );

$booster = render_template( 'bowland/dtp', array(), array() );
$article = inline_link( 'bp', 'private travel booster', '/health-hub/polio-booster-before-travel/' );
check( 1 === substr_count( $booster, $article ), 'Bowland revised booster introduction links to the polio guide' );
echo "Saved certificate and booster link passed\n";
