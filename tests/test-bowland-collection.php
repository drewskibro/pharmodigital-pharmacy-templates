<?php
/**
 * php tests/test-bowland-collection.php
 * The production form, staff screen and intercepted mail run with in-memory WordPress fakes.
 * No network, real registrations, mail transport or WordPress installation required.
 */
if ( 'cli' !== PHP_SAPI ) {
    exit;
}
define( 'BOWLAND_COLLECTION_TESTS', true );
define( 'ABSPATH', __DIR__ . '/' );
define( 'OBJECT', 'OBJECT' );
define( 'MINUTE_IN_SECONDS', 60 );
define( 'HOUR_IN_SECONDS', 3600 );
define( 'BOWLAND_PHARMACY_DIR', dirname( __DIR__ ) . '/bowland-pharmacy-theme' );
define( 'BOWLAND_PHARMACY_URI', '/theme' );
require __DIR__ . '/test-nhs-registration-store.php';
$GLOBALS['T_PREFIX'] = 'bp';
$GLOBALS['T_SLUG']   = 'bowland';
t_reset();
require BOWLAND_PHARMACY_DIR . '/inc/nhs-registration.php';

function is_preview() { return $GLOBALS['T']['preview'] ?? false; }
function get_queried_object_id() { return $GLOBALS['T']['page_id'] ?? 33; }
function get_page_template_slug( $page ) { return $page->template; }
function nocache_headers() {}
function wp_slash( $value ) { return $value; } // Fake update_post_meta does not strip slashes.
function wp_generate_uuid4() { return '87654321-1234-4321-8678-abcdef123456'; }
function wp_is_uuid( $uuid, $version ) { return $uuid === wp_generate_uuid4(); }
function add_query_arg( $name, $value, $url ) { return "$url?$name=$value"; }
function remove_action( $hook, $cb ) {
    $callbacks = &$GLOBALS['T']['actions'][ $hook ];
    unset( $callbacks[ array_search( $cb, $callbacks, true ) ] );
}
function collect_reset() {
    t_reset();
    do_action( 'init' );
    $GLOBALS['T']['home'] = 'https://bowlandpharmacy.co.uk';
    $GLOBALS['T']['pages']['collect'] = array(
        'ID' => 33, 'post_status' => 'publish', 'post_password' => '', 'template' => 'page-templates/page-collect.php',
    );
    $_SERVER['REQUEST_METHOD'] = 'POST';
}
function collect_post( $overrides = array() ) {
    return array_merge( array(
        'collect_nonce' => wp_create_nonce( 'bp_collect_33' ), 'collect_website' => '',
        'collect_first_name' => 'Example', 'collect_last_name' => 'Testperson', 'collect_dob' => '1992-02-29',
        'collect_postcode' => 'm23 1jx', 'collect_mobile' => '+44 7700 900123', 'collect_confirmation' => 'yes', 'collect_exclusions' => 'yes',
    ), $overrides );
}
function collect_render( $file = 'page-collect.php' ) {
    ob_start();
    try {
        include BOWLAND_PHARMACY_DIR . '/page-templates/' . $file;
        return ob_get_contents();
    } finally {
        ob_end_clean();
    }
}
function collect_staff( $id, $column = '' ) {
    $GLOBALS['T']['user_caps'] = t_branch_caps();
    ob_start();
    if ( $column ) {
        bp_npreg_column( $column, $id );
    } else {
        bp_npreg_meta_box_html( get_post( $id ) );
    }
    return ob_get_clean();
}
function collect_rejected( $overrides = array(), $id = 33 ) {
    $result = bp_collect_submit( $id, collect_post( $overrides ) );
    t_assert( ! empty( $result['errors'] ) && empty( $GLOBALS['T']['posts'] ) && empty( $GLOBALS['T']['mail'] ), 'rejected without a record or alert' );
}

function collect_check_privacy_notice() {
    $privacy = collect_render( 'page-privacy-policy.php' );
    t_assert( preg_match( '~<h2 id="collection">.*?(?=<h2\b|$)~s', $privacy, $section ), 'collection notice always available' );
    $text = strip_tags( $section[0] );
    t_assert( str_contains( $text, 'Registering to use the prescription collection point' )
        && str_contains( $text, 'If you ask to use the collection point, we use' ), 'collection notice describes a conditional request' );
    t_assert( str_contains( $text, 'We do not ask for medicine names.' ), 'no medicine names requested' );
    t_assert( ! preg_match( '~24\s*/\s*7|24\s*hours?|round the clock|always open~i', $text ), 'collection notice makes no opening hours claim' );
}

// Publication, a valid nonce and request parameters cannot open the release control.
collect_reset();
$declaration = 'I confirm that my prescription has no controlled drugs or items that need to be kept in a fridge. I understand that I cannot use the RoboWall for this prescription if it includes either.';
$guidance = 'The RoboWall is not refrigerated. If you are unsure, ask the pharmacy team before registering.';
$_GET = $_COOKIE = array( 'BOWLAND_ROBOWALL_REGISTRATION_OPEN' => 'true', 'received' => wp_generate_uuid4() );
$_POST = collect_post( $_GET );
$closed = collect_render();
t_assert( ! bp_collect_page_id() && str_contains( $closed, 'Registration is closed.' ) && str_contains( $closed, 'RoboWall prescription collection' ), 'published by default as a preview' );
t_assert( ! preg_match( '~<(?:form|input|textarea|select|button|script)\b|collect_nonce|autocomplete|24/7|pharmacy counter|Testperson|Request received~i', $closed ), 'no controls, echoed answers, claims or scripts while closed' );
t_assert( 2 === substr_count( $closed, 'aria-disabled="true"' ) && str_contains( $closed, $declaration ) && str_contains( $closed, $guidance ), 'both statements visible as static preview text' );
collect_rejected( $_GET );
t_assert( ! bp_collect_store( bp_collect_validate( $_POST )['values'] ) && ! bp_collect_alert( 100 ), 'store and alert also fail closed' );
t_assert( ! $GLOBALS['T']['posts'] && ! $GLOBALS['T']['mail'] && ! $GLOBALS['T']['transients'], 'nothing saved or sent before release' );
$_COOKIE = array();
$_SERVER['REQUEST_METHOD'] = 'GET';
t_assert( $closed === collect_render(), 'closed GET and POST render identical previews' );
collect_check_privacy_notice();

// Simulate the separate server release only in this offline PHP process.
define( 'BOWLAND_ROBOWALL_REGISTRATION_OPEN', true );
// Pausing registration closes the form but leaves the privacy notice available.
collect_reset();
foreach ( array(
    array( 'post_status' => 'draft' ), array( 'post_status' => 'private' ), array( 'post_status' => 'trash' ),
    array( 'post_password' => 'protected' ), array( 'template' => 'default' ), array( 'ID' => 34 ),
) as $change ) {
    collect_reset();
    $GLOBALS['T']['pages']['collect'] = $change + $GLOBALS['T']['pages']['collect'];
    collect_rejected();
    $form = collect_render();
    collect_check_privacy_notice();
    t_assert( $closed === $form, 'closed form has no active submit control or nonce' );
}
collect_reset();
unset( $GLOBALS['T']['pages']['collect'] );
collect_rejected();
collect_check_privacy_notice();
collect_reset();
$GLOBALS['T']['home'] = 'https://staging.example.test';
collect_rejected();
collect_reset();
$GLOBALS['T']['preview'] = true;
collect_rejected();
collect_reset();
$_SERVER['REQUEST_METHOD'] = 'GET';
collect_rejected();
$form = collect_render();
t_assert( str_contains( $form, '<form method="post"' ) && ! str_contains( $form, '<script' ), 'no JS needed or tracking added' );
t_assert( ! str_contains( $form, 'npreg_' ) && ! str_contains( $form, 'type="email"' ), 'no nomination controls' );
t_assert( str_contains( $form, '/privacy-policy/#collection' ), 'specific privacy notice link' );
t_assert( str_contains( $form, $declaration ) && str_contains( $form, $guidance ), 'open form uses the same exclusions and guidance' );
t_assert( preg_match_all( '/<input type="checkbox"[^>]* required>/', $form ) === 2 && ! str_contains( $form, ' checked' ), 'two distinct required unchecked boxes' );
t_assert( ! str_contains( $form, '<textarea' ) && ! str_contains( $form, 'collect_medicines' ), 'no free text about medicines' );
collect_check_privacy_notice();
t_assert( str_contains( $form, 'someone else' ) && str_contains( $form, 'pharmacy counter' ), 'desk alternative' );
t_assert( str_contains( $form, 'I am registering for myself. I can use the touchscreen and would like to collect suitable prescriptions from the machine. I can receive private texts on this number.' ), 'touchscreen and collection request' );
t_assert( str_contains( $form, 'If we send collection codes by text,' ) && str_contains( $form, '0161 998 7114' ), 'conditional text permission and phone help' );
t_assert( str_contains( $form, 'Only visit the collection point once you receive a code confirming your prescription is ready.' ), 'no promised notification channel' );
$_GET['received'] = wp_generate_uuid4();
t_assert( ! str_contains( collect_render(), 'Request received' ), 'no invented success' );

collect_reset();
foreach ( collect_post() as $key => $value ) {
    if ( 'collect_website' !== $key ) {
        collect_rejected( array( $key => '' ) );
        collect_rejected( array( $key => array( 'bad' ) ) );
    }
}
foreach ( array(
    'collect_nonce' => array( 'good-nonce', 'ok:bp_collect_45' ),
    'collect_website' => array( 'bot' ),
    'collect_confirmation' => array( 'no', '1', 'proxy' ),
    'collect_exclusions' => array( 'no', '1', 'yes ', 'custom answer' ),
    'collect_dob' => array( '1991-02-29', '1992-13-01', '2999-02-12', '01/01/2000' ),
    'collect_first_name' => array( '<b>Example</b>', '12345', str_repeat( 'a', 81 ) ),
    'collect_postcode' => array( 'MM', '123456', 'M23 111', 'Q1 1QZ' ),
    'collect_mobile' => array( '01614960000', '07700900', 'words07700900123', '07000900123', '07600900123', '077009001234' ),
) as $key => $bad_values ) {
    foreach ( $bad_values as $bad ) {
        collect_rejected( array( $key => $bad ) );
    }
}
$missing = collect_post();
unset( $missing['collect_exclusions'] );
$_POST = $missing;
t_assert( ! empty( bp_collect_submit( 33, $missing )['errors']['exclusions'] ) && str_contains( collect_render(), 'error-exclusions' )
    && empty( $GLOBALS['T']['posts'] ) && empty( $GLOBALS['T']['mail'] ), 'missing second confirmation cannot save or alert' );
$valid = bp_collect_validate( collect_post( array( 'collect_mobile' => '07700 900123', 'collect_first_name' => 'Éva', 'collect_last_name' => "O\'Neil-Smith" ) ) );
t_assert( ! $valid['errors'] && "O'Neil-Smith" === $valid['values']['last_name'], 'accept names with punctuation and accents' );
$_POST = collect_post( array( 'collect_last_name' => '"><script>bad</script>' ) );
$error = collect_render();
t_assert( str_contains( $error, 'aria-invalid="true"' ) && ! str_contains( $error, '<script>' ), 'error escaped and linked' );

// The real form POST redirects without exposing data, and the resulting GET cannot repeat it.
collect_reset();
$_POST = collect_post( array( 'npreg_nhs_number' => '1234567890', 'npreg_comments' => 'ignore this', 'npreg_collection' => 'delivery', 'collect_medicines' => 'Never store this' ) );
try {
    collect_render();
    throw new Exception( 'missing receipt redirect' );
} catch ( T_Redirect $redirect ) {
    t_assert( home_url( '/collect/?received=' . wp_generate_uuid4() ) === $redirect->getMessage(), 'only a random receipt in the URL' );
}
$_POST = array();
$_SERVER['REQUEST_METHOD'] = 'GET';
$_GET['received'] = wp_generate_uuid4();
$success = collect_render();
t_assert( str_contains( $success, 'Request received' ) && str_contains( $success, 'Wait for your collection code' ) && ! str_contains( $success, 'a text' ) && str_contains( $success, '0161 998 7114' ) && ! str_contains( $success, '<form' ), 'pending review and wait for code' );
t_assert( 1 === count( $GLOBALS['T']['posts'] ) && 1 === count( $GLOBALS['T']['mail'] ), 'one save and one alert' );
$post = get_post( 100 );
t_assert( BP_NPREG_POST_TYPE === $post->post_type && 'private' === $post->post_status && BP_COLLECT_TITLE === $post->post_title && '' === $post->post_content, 'existing private queue, no answers in post fields' );
$answers = bp_collect_answers( $post );
t_assert( array( 'Example', 'Testperson', '29/02/1992', 'M23 1JX', '07700900123', BP_COLLECT_MOBILE_PERMISSION . "\n" . BP_COLLECT_CONFIRMATION, $declaration ) === array_values( $answers ), 'exact data and consent recorded' );
t_assert( ! get_post_meta( 100, '_bp_npreg_collection', true ), 'no nomination metadata' );
$mail = $GLOBALS['T']['mail'][0];
t_assert( 'info@bowlandpharmacy.co.uk' === $mail['to'] && 2 === count( $mail['headers'] ), 'only Bowland' );
t_assert( str_contains( $mail['headers'][1], 'wordpress@bowlandpharmacy.co.uk' ), 'NHS sender route' );
t_assert( str_contains( $mail['body'], 'prefers-color-scheme:dark' ) && str_contains( $mail['body'], 'v:roundrect' ), 'shared email frame' );
foreach ( array( $mail['body'], $mail['text'] ) as $part ) {
    $part = html_entity_decode( $part, ENT_QUOTES, 'UTF-8' );
    foreach ( array( 'NHS registrations', 'Do not change the NHS nomination', 'Mark as set up', 'post.php?post=100&action=edit', '14519140' ) as $word ) {
        t_assert( str_contains( $part, $word ), 'alert missing ' . $word );
    }
}
foreach ( array( 'Testperson', '29/02/1992', '1992-02-29', 'M23 1JX', '07700900123', '900123', '1234567890', 'ignore this', 'Never store this', 'controlled drugs', 'fridge', 'touchscreen' ) as $answer ) {
    t_assert( ! str_contains( serialize( $mail ), $answer ) && ! str_contains( serialize( $GLOBALS['T']['transients'] ), $answer ), 'no answers in mail or transients' );
}
t_assert( '' === $GLOBALS['T']['mailer']->AltBody && empty( $GLOBALS['T']['actions']['phpmailer_init'] ), 'mailer restored after alert' );
$detail = collect_staff( 100 );
$column = collect_staff( 100, 'bp_npreg_how' );
t_assert( str_contains( $column, '24/7 collection only' ) && ! str_contains( $column, 'failed' ), 'clear request type in list' );
foreach ( array( '24/7 collection only', 'Do not change the NHS nomination', 'existing patient record', 'leave the request open', 'duplicate', '07700900123', 'Follow D52', 'can use the touchscreen', 'Independently check every prescription', 'Refer any uncertainty to the pharmacist', $declaration, 'tested notification route', 'Record the agreement and notification route in Titan', 'Mark as set up', 'release a prescription or send a message' ) as $word ) {
    t_assert( str_contains( $detail, $word ), 'staff view missing ' . $word );
}
ob_start();
bp_npreg_help_page();
$help = ob_get_clean();
t_assert( str_contains( $help, 'Follow D52' ) && str_contains( $help, 'Record the agreement and notification route in Titan' ), 'staff help reflects the same instructions' );
t_assert( ! str_contains( $detail, 'Delete this registration' ) && ! str_contains( $detail, 'GP practice' ), 'staff cannot delete and see no NHS fields' );
$nonce = wp_create_nonce( BP_NPREG_SETUP_ACTION . '_100' );
$GLOBALS['T']['user_caps'] = null;
t_assert( ! bp_npreg_mark_setup( 100, $nonce ), 'no public setup' );
$GLOBALS['T']['user_caps'] = t_branch_caps();
t_assert( ! bp_npreg_mark_setup( 100, 'bad' ) && bp_npreg_mark_setup( 100, $nonce ), 'existing staff action requires its nonce' );
t_assert( str_contains( collect_staff( 100 ), 'Set up by' ) && ! str_contains( collect_staff( 100 ), 'Mark as set up' ), 'setup audited' );
t_age_post( 100, t_keep_seconds() );
t_assert( bp_npreg_is_due( 100 ), 'review inherited' );

// Simulate partial staff identity writes and a failed time write, including a false success from storage.
foreach ( array( 'by', 'user', 'at' ) as $lost ) {
    collect_reset();
    bp_collect_submit( 33, collect_post() );
    $GLOBALS['T']['user_caps'] = t_branch_caps();
    $damage = static function ( $override, $id, $key, $value ) use ( $lost ) {
        if ( '_bp_collect_setup' === $key && isset( $value[ $lost ] ) ) {
            unset( $value[ $lost ] );
            $GLOBALS['T']['meta'][ $id ][ $key ] = $value;
            return true;
        }
        return $override;
    };
    add_filter( 'update_post_metadata', $damage, 10, 4 );
    $_POST = array( 'bp_npreg_post' => 100, 'bp_npreg_setup_nonce' => $nonce );
    try {
        bp_npreg_mark_setup_handler();
        throw new Exception( 'a failed confirmation must not redirect to success' );
    } catch ( T_Die $error ) {
        t_assert( str_contains( $error->getMessage(), 'Do not repeat the PMR update' ) && str_contains( $error->getMessage(), 'in WordPress only' ), 'specific retry guidance' );
    }
    remove_action( 'update_post_metadata', $damage );
    $partial = get_post_meta( 100, '_bp_collect_setup', true );
    t_assert( ! isset( $partial['at'] ) && 'New' === collect_staff( 100, 'bp_npreg_status' ), 'missing ' . $lost . ' stays New' );
    t_assert( bp_npreg_mark_setup( 100, $nonce ) && 7 === bp_npreg_setup_record( 100 )['user'], 'staff can retry after a missing ' . $lost );
    t_assert( count( $GLOBALS['T']['mail'] ) === 1, 'no duplicate email on retry' );
}

// An overlapping staff member finishes while the original request is about to save the time.
collect_reset();
bp_collect_submit( 33, collect_post() );
$GLOBALS['T']['user_caps'] = t_branch_caps();
$race = static function ( $override, $id, $key, $value ) use ( &$race, $nonce ) {
    if ( '_bp_collect_setup' === $key && isset( $value['at'] ) ) {
        remove_action( 'update_post_metadata', $race );
        $first = $GLOBALS['T']['user_obj'];
        $GLOBALS['T']['user_obj'] = (object) array( 'ID' => 21, 'display_name' => 'Second example' );
        t_assert( bp_npreg_mark_setup( $id, $nonce ), 'second staff member finishes first' );
        $GLOBALS['T']['user_obj'] = $first;
    }
    return $override;
};
add_filter( 'update_post_metadata', $race, 10, 4 );
t_assert( ! bp_npreg_mark_setup( 100, $nonce ), 'an overlapping confirmation cannot overwrite the first complete identity' );
$winner = bp_npreg_setup_record( 100 );
t_assert( 21 === $winner['user'] && 'Second example' === $winner['by'] && $winner['at'] > 0, 'complete identity and date stay together' );
t_assert( bp_npreg_mark_setup( 100, $nonce ) && $winner === bp_npreg_setup_record( 100 ), 'completed confirmation stays put on retry' );

collect_reset();
$GLOBALS['T']['failed_key'] = '_bp_collect_setup';
t_assert( isset( bp_collect_submit( 33, collect_post() )['errors'] ) && ! $GLOBALS['T']['mail'], 'no alert without the initial setup state' );
collect_reset();
$GLOBALS['T']['insert_ok'] = false;
collect_rejected();
collect_reset();
$GLOBALS['T']['failed_key'] = '_bp_collect_answers';
$failed = bp_collect_submit( 33, collect_post() );
t_assert( ! empty( $failed['errors'] ) && empty( $GLOBALS['T']['mail'] ) && str_contains( collect_staff( 100 ), 'Incomplete request' )
    && ! bp_npreg_mark_setup( 100, $nonce ), 'partial save can never become a nomination or be marked as set up' );
collect_reset();
$GLOBALS['T']['mail_ok'] = false;
$old = ini_set( 'error_log', '/dev/null' );
$saved = bp_collect_submit( 33, collect_post() );
ini_set( 'error_log', $old );
t_assert( isset( $saved['receipt'] ) && str_contains( collect_staff( 100, 'bp_npreg_how' ), 'Email alert failed' ), 'keep and flag failed alert' );
collect_reset();
$throw = static function () { throw new RuntimeException( 'Simulated transport failure' ); };
add_action( 'phpmailer_init', $throw );
$old = ini_set( 'error_log', '/dev/null' );
$saved = bp_collect_submit( 33, collect_post() );
ini_set( 'error_log', $old );
remove_action( 'phpmailer_init', $throw );
t_assert( isset( $saved['receipt'] ) && str_contains( collect_staff( 100, 'bp_npreg_how' ), 'Email alert failed' ), 'mail exception must not lose a saved request' );
collect_reset();
for ( $i = 0; $i < BP_NPREG_MAX_PER_HOUR; ++$i ) {
    t_assert( isset( bp_collect_submit( 33, collect_post() )['receipt'] ), 'under rate limit' );
}
t_assert( ! empty( bp_collect_submit( 33, collect_post() )['errors'] ) && bp_npreg_rate_ok(), 'rate limit separate from NHS registrations' );
$nhs = bp_npreg_store( bp_npreg_validate( t_good_post() )['values'] );
t_assert( null === bp_collect_answers( $nhs ) && ! str_contains( collect_staff( $nhs ), '24/7' ), 'ordinary NHS request unchanged' );
echo "All Bowland 24/7 collection checks passed. No mail sent.\n";
