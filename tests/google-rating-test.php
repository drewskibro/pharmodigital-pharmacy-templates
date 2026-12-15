<?php
/** Offline test: the Denton and Bowland sites show Google's live rating, and fall back to the typed one. */
define( 'ABSPATH', __DIR__ );
define( 'DAY_IN_SECONDS', 86400 );
$saved = array(); $typed = array(); $answer = null; $hooks = array(); $scheduled = array(); $failures = array();
function add_action( $hook, $callback ) { $GLOBALS['hooks'][$hook][] = $callback; }
function get_option( $key ) { return $GLOBALS['saved'][$key] ?? false; }
function update_option( $key, $value, $autoload = null ) { $GLOBALS['saved'][$key] = $value; }
function get_field( $name, $scope ) { return $GLOBALS['typed'][$name] ?? null; }
function wp_remote_get( $url, $args ) { $GLOBALS['asked'] = array( $url, $args ); return $GLOBALS['answer']; }
function is_wp_error( $thing ) { return 'error' === $thing; }
function wp_remote_retrieve_response_code( $response ) { return $response['code']; }
function wp_remote_retrieve_body( $response ) { return $response['body']; }
function wp_next_scheduled( $hook ) { return $GLOBALS['scheduled'][$hook] ?? false; }
function wp_schedule_event( $when, $every, $hook ) { $GLOBALS['scheduled'][$hook] = $when; }
$check = static function ( $ok, $label ) use ( &$failures ) { if ( ! $ok ) { $failures[] = $label; } };

foreach ( array( 'denton' => 'dp', 'bowland' => 'bp' ) as $branch => $p ) {
    $theme = dirname( __DIR__ ) . "/$branch-pharmacy-theme";
    require "$theme/inc/google-rating.php";
    $functions = file_get_contents( "$theme/functions.php" );
    $check( 1 === substr_count( $functions, "'/inc/google-rating.php';" ), "$branch loads the file once" );
    $check( 1 === preg_match( "/^function {$p}_option\(.*?^}/ms", $functions, $found ), "$branch option helper found" );
    eval( $found[0] );
    $option = "{$p}_option"; $collect = "{$p}_google_rating_collect"; $copy = "{$p}_google_rating_copy";
    $place = constant( strtoupper( $p ) . '_RATING_PLACE' );
    $day = static fn( $ago ) => gmdate( 'Y-m-d', time() - $ago * 86400 );
    $feed = static fn( $change = array() ) => array_merge( array( 'place_id' => $place, 'rating' => 4.8, 'review_count' => 237, 'as_of' => $day( 0 ) ), $change );
    $run = static function ( $body, $code = 200 ) use ( $collect ) {
        $GLOBALS['answer'] = array( 'code' => $code, 'body' => is_string( $body ) ? $body : json_encode( $body ) );
        return $collect();
    };
    $typed = array( 'google_rating' => '4.7', 'google_review_count' => '200+', 'phone' => '0161' );
    $check( '4.7' === $option( 'google_rating' ) && '200+' === $option( 'google_review_count' ), "$branch uses the typed values before the first collection" );
    $check( true === $run( $feed() ), "$branch keeps a good answer" );
    $check( str_starts_with( $asked[0], 'https://' ) && str_ends_with( $asked[0], $place ) && 0 === $asked[1]['redirection'], "$branch asks for its own place and follows no redirect" );
    $check( '4.8' === $option( 'google_rating' ) && '237' === $option( 'google_review_count' ), "$branch shows the live figures" );
    $check( '0161' === $option( 'phone' ) && 'x' === $option( 'missing', 'x' ), "$branch leaves every other option alone" );
    $kept = $saved[ $copy ];
    foreach ( array(
        'another place' => array( 'place_id' => 'ChIJother' ), 'no rating' => array( 'rating' => null ), 'a text rating' => array( 'rating' => '4.8<b>' ),
        'a rating over 5' => array( 'rating' => 5.1 ), 'a zero rating' => array( 'rating' => 0 ), 'no count' => array( 'review_count' => null ),
        'a zero count' => array( 'review_count' => 0 ), 'a text count' => array( 'review_count' => '9<i>' ), 'no date' => array( 'as_of' => null ),
        'a junk date' => array( 'as_of' => 'today' ), 'a future date' => array( 'as_of' => $day( -5 ) ), 'an old date' => array( 'as_of' => $day( 9 ) ),
    ) as $label => $change ) {
        $check( false === $run( $feed( $change ) ) && $kept === $saved[ $copy ], "$branch refuses $label" );
    }
    $check( false === $run( '<html>' ) && false === $run( $feed(), 503 ) && $kept === $saved[ $copy ], "$branch refuses a broken answer" );
    $answer = 'error';
    $check( false === $collect() && $kept === $saved[ $copy ], "$branch survives the feed being down" );
    $run( $feed( array( 'rating' => 5, 'review_count' => 1234 ) ) );
    $check( '5.0' === $option( 'google_rating' ) && '1,234' === $option( 'google_review_count' ), "$branch writes whole scores and large counts properly" );
    foreach ( array( array_merge( $kept, array( 'as_of' => $day( 9 ) ) ), 'junk', array_merge( $kept, array( 'rating' => 'five' ) ) ) as $bad ) {
        $saved[ $copy ] = $bad;
        $check( '4.7' === $option( 'google_rating' ) && '200+' === $option( 'google_review_count' ), "$branch falls back to the typed values" );
    }
    $check( isset( $hooks["{$p}_google_rating_collect"], $hooks['init'], $hooks['switch_theme'] ), "$branch schedules and clears the job" );
}
foreach ( $hooks['init'] as $callback ) { $callback(); $callback(); }
$check( 2 === count( $scheduled ), 'Both branches schedule one job each' );
if ( $failures ) { echo implode( "\n", $failures ), "\nRESULT: FAIL\n"; exit( 1 ); }
echo "RESULT: PASS\n";
