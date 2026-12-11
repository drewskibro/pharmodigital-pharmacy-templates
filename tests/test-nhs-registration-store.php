<?php
/**
 * Run: php tests/test-nhs-registration-store.php
 *
 * Denton and Bowland NHS prescription registration form (inc/nhs-registration.php):
 * answers are kept in a private record, the email carries none of them, the record
 * is deleted after 2 years by a daily scheduled task, and the medication question
 * has gone. WordPress is replaced by small in-memory fakes; each theme runs in its
 * own PHP process. The last part reads the changed templates as text and renders
 * the three legal pages, so no draft marker or third-party font address ships.
 * The access cases check that administrators and the branch login (its own role) can
 * open registrations and mark them as set up, that only administrators can delete one,
 * that nobody else can do anything, and that a delete never uses the bin.
 */

$themes = array( 'denton' => 'dp', 'bowland' => 'bp' );

if ( 3 === $argc && 'theme' === $argv[1] ) {
    define( 'ABSPATH', __DIR__ . '/' );
    define( 'DAY_IN_SECONDS', 86400 );
    define( 'HOUR_IN_SECONDS', 3600 );
    $GLOBALS['T_SLUG']   = $argv[2];
    $GLOBALS['T_PREFIX'] = $themes[ $argv[2] ];
    exit( run_theme_cases( $argv[2], $themes[ $argv[2] ] ) );
}

$failed = 0;
foreach ( array_keys( $themes ) as $slug ) {
    $command = implode( ' ', array_map( 'escapeshellarg', array( PHP_BINARY, __FILE__, 'theme', $slug ) ) );
    $output  = array();
    $status  = 0;
    exec( $command . ' 2>&1', $output, $status );
    fwrite( STDOUT, implode( PHP_EOL, $output ) . PHP_EOL );
    // A theme passes only if it exits 0 AND reports that every case ran.
    if ( 0 !== $status || ! in_array( "done $slug: all cases passed", $output, true ) ) {
        $failed++;
    }
}
if ( $failed ) {
    fwrite( STDERR, "NHS registration tests failed.\n" );
    exit( 1 );
}
fwrite( STDOUT, "All NHS registration and legal page checks passed for both themes.\n" );
exit( 0 );

/* ======================================================================= fakes */

class T_Json_Exit extends Exception {
    public $success;
    public $data;
    public function __construct( $success, $data ) {
        parent::__construct( 'json' );
        $this->success = $success;
        $this->data    = $data;
    }
}

function t_reset() {
    $GLOBALS['T'] = array(
        'posts'      => array(),
        'meta'       => array(),
        'next_id'    => 100,
        'mail'       => array(),
        'events'     => array(),
        'transients' => array(),
        'actions'    => isset( $GLOBALS['T']['actions'] ) ? $GLOBALS['T']['actions'] : array(),
        'post_types' => isset( $GLOBALS['T']['post_types'] ) ? $GLOBALS['T']['post_types'] : array(),
        'insert_ok'  => true,
        'email_opt'  => null,
        'screen'     => null,
        'roles'      => array(),
        'add_role_n' => 0,
        'user_caps'  => null,
        'boxes_out'  => array(),
        'pagenow'    => '',
        'submenus'   => array(),
        'user_obj'   => (object) array( 'ID' => 7, 'display_name' => 'Jo Smith' ),
    );
    $_POST   = array();
    $_SERVER = array( 'REMOTE_ADDR' => '203.0.113.7' );
}

function add_action( $hook, $callback, $priority = 10, $args = 1 ) { $GLOBALS['T']['actions'][ $hook ][] = $callback; }
function add_filter( $hook, $callback, $priority = 10, $args = 1 ) { $GLOBALS['T']['actions'][ $hook ][] = $callback; }
function do_action( $hook ) {
    foreach ( isset( $GLOBALS['T']['actions'][ $hook ] ) ? $GLOBALS['T']['actions'][ $hook ] : array() as $cb ) {
        call_user_func( $cb );
    }
}
function register_post_type( $type, $args ) { $GLOBALS['T']['post_types'][ $type ] = $args; }
function apply_filters( $hook, $value, ...$args ) {
    foreach ( isset( $GLOBALS['T']['actions'][ $hook ] ) ? $GLOBALS['T']['actions'][ $hook ] : array() as $cb ) {
        $value = call_user_func( $cb, $value, ...$args );
    }
    return $value;
}
function get_role( $role ) { return isset( $GLOBALS['T']['roles'][ $role ] ) ? (object) $GLOBALS['T']['roles'][ $role ] : null; }
function add_role( $role, $name, $caps ) {
    $GLOBALS['T']['add_role_n']++;
    $GLOBALS['T']['roles'][ $role ] = array( 'name' => $name, 'capabilities' => $caps );
}
/** The signed-in user's primitive capabilities (null = nobody signed in), passed through user_has_cap like WordPress. */
function t_user_caps() {
    return null === $GLOBALS['T']['user_caps'] ? array() : apply_filters( 'user_has_cap', $GLOBALS['T']['user_caps'], array(), array(), null );
}
function is_user_logged_in() { return null !== $GLOBALS['T']['user_caps']; }
function current_user_can( $cap, ...$args ) {
    // Meta capabilities on a registration map to the post type's own capability, as WordPress does with map_meta_cap off.
    if ( in_array( $cap, array( 'edit_post', 'read_post', 'delete_post' ), true ) ) {
        if ( ! isset( $GLOBALS['T']['post_types'][ constant( strtoupper( $GLOBALS['T_PREFIX'] ) . '_NPREG_POST_TYPE' ) ] ) ) {
            do_action( 'init' );
        }
        $type = $GLOBALS['T']['post_types'][ constant( strtoupper( $GLOBALS['T_PREFIX'] ) . '_NPREG_POST_TYPE' ) ];
        $cap  = $type['capabilities'][ $cap ];
    }
    $caps = t_user_caps();
    return ! empty( $caps[ $cap ] );
}
function get_delete_post_link( $id, $deprecated = '', $force = false ) {
    return 'https://example.test/wp-admin/post.php?post=' . $id . '&action=' . ( $force ? 'delete' : 'trash' ) . '&_wpnonce=n';
}
function add_submenu_page( $parent, $title, $menu, $cap, $slug, $cb ) { $GLOBALS['T']['submenus'][] = compact( 'parent', 'title', 'menu', 'cap', 'slug', 'cb' ); }
function remove_meta_box( $id, $screen, $context ) { $GLOBALS['T']['boxes_out'][] = array( $id, $screen, $context ); }
class WP_User {
    public $caps;
    public function __construct( $caps ) { $this->caps = $caps; }
    public function has_cap( $cap ) { return ! empty( $this->caps[ $cap ] ) || ( ! empty( $this->caps['manage_options'] ) && $GLOBALS['T_PREFIX'] . '_nhs_registrations' === $cap ); }
}
class T_Redirect extends Exception {}
function wp_safe_redirect( $url ) { throw new T_Redirect( $url ); }
function wp_unslash( $value ) { return is_array( $value ) ? array_map( 'wp_unslash', $value ) : stripslashes( (string) $value ); }
function sanitize_text_field( $s ) { return trim( preg_replace( '/\s+/', ' ', strip_tags( (string) $s ) ) ); }
function sanitize_textarea_field( $s ) { return trim( strip_tags( (string) $s ) ); }
function sanitize_email( $s ) { return trim( (string) $s ); }
function is_email( $s ) { return (bool) filter_var( $s, FILTER_VALIDATE_EMAIL ); }
function wp_date( $format, $ts = null ) { return gmdate( $format, null === $ts ? time() : $ts ); }
function is_wp_error( $x ) { return false; }
function wp_insert_post( $args, $wp_error = false ) {
    if ( ! $GLOBALS['T']['insert_ok'] ) {
        return 0;
    }
    $id = $GLOBALS['T']['next_id']++;
    $GLOBALS['T']['posts'][ $id ] = array_merge( $args, array( 'ID' => $id, 'post_date_gmt' => gmdate( 'Y-m-d H:i:s' ) ) );
    return $id;
}
function update_post_meta( $id, $key, $value ) { $GLOBALS['T']['meta'][ $id ][ $key ] = $value; }
function get_post_meta( $id, $key, $single = false ) { return isset( $GLOBALS['T']['meta'][ $id ][ $key ] ) ? $GLOBALS['T']['meta'][ $id ][ $key ] : ''; }
function get_posts( $q ) {
    if ( ! in_array( 'trash', (array) $q['post_status'], true ) || ! in_array( 'any', (array) $q['post_status'], true ) ) {
        throw new Exception( 'purge must look at every status, the bin included' );
    }
    $before = $q['date_query'][0]['before'];
    if ( 'post_date_gmt' !== $q['date_query'][0]['column'] || true !== $q['date_query'][0]['inclusive'] ) {
        throw new Exception( 'purge must compare post_date_gmt inclusively' );
    }
    $ids = array();
    foreach ( $GLOBALS['T']['posts'] as $id => $p ) {
        if ( $p['post_type'] === $q['post_type'] && $p['post_date_gmt'] <= $before ) {
            $ids[] = $id;
        }
    }
    return array_slice( $ids, 0, $q['posts_per_page'] );
}
function wp_delete_post( $id, $force = false ) {
    if ( true !== $force ) {
        throw new Exception( 'registrations must be deleted outright, not sent to the bin' );
    }
    if ( ! isset( $GLOBALS['T']['posts'][ $id ] ) ) {
        return false;
    }
    unset( $GLOBALS['T']['posts'][ $id ], $GLOBALS['T']['meta'][ $id ] );
    return true;
}
function get_post_field( $field, $post ) { return $GLOBALS['T']['posts'][ is_object( $post ) ? $post->ID : $post ][ $field ]; }
function get_post( $id ) { return isset( $GLOBALS['T']['posts'][ $id ] ) ? (object) $GLOBALS['T']['posts'][ $id ] : null; }
function wp_get_current_user() { return $GLOBALS['T']['user_obj']; }
function wp_create_nonce( $action ) { return 'ok:' . $action; }
class T_Die extends Exception {}
function wp_die( $message ) { throw new T_Die( $message ); }
function wp_mail( $to, $subject, $body, $headers ) { $GLOBALS['T']['mail'][] = compact( 'to', 'subject', 'body', 'headers' ); return true; }
function admin_url( $path = '' ) { return 'https://example.test/wp-admin/' . $path; }
function home_url( $path = '' ) { return 'https://example.test' . $path; }
function wp_parse_url( $url, $component ) { return parse_url( $url, $component ); }
function wp_next_scheduled( $hook ) { return isset( $GLOBALS['T']['events'][ $hook ] ) ? $GLOBALS['T']['events'][ $hook ]['ts'] : false; }
function wp_schedule_event( $ts, $recurrence, $hook ) {
    if ( isset( $GLOBALS['T']['events'][ $hook ] ) ) {
        throw new Exception( 'purge scheduled twice' );
    }
    $GLOBALS['T']['events'][ $hook ] = array( 'ts' => $ts, 'recurrence' => $recurrence );
    return true;
}
function wp_clear_scheduled_hook( $hook ) { unset( $GLOBALS['T']['events'][ $hook ] ); }
function get_transient( $k ) { return isset( $GLOBALS['T']['transients'][ $k ] ) ? $GLOBALS['T']['transients'][ $k ] : false; }
function set_transient( $k, $v, $ttl ) { $GLOBALS['T']['transients'][ $k ] = $v; return true; }
function wp_hash( $s ) { return hash( 'sha256', 'salt' . $s ); }
function wp_verify_nonce( $nonce, $action ) {
    return ( 'good-nonce' === $nonce && $GLOBALS['T_PREFIX'] . '_npreg_form_nonce' === $action ) || 'ok:' . $action === $nonce;
}
function wp_send_json_error( $data ) { throw new T_Json_Exit( false, $data ); }
function wp_send_json_success( $data ) { throw new T_Json_Exit( true, $data ); }
function get_current_screen() { return $GLOBALS['T']['screen']; }
function add_meta_box() {}
function esc_html( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_url( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function get_header() {}
function get_footer() {}

// Theme helpers both themes provide in functions.php.
function t_site_name() { return 'denton' === $GLOBALS['T_SLUG'] ? 'Denton Pharmacy' : 'Bowland Pharmacy'; }
function t_option( $key, $default = null ) {
    if ( 'pharmacy_email' === $key && null !== $GLOBALS['T']['email_opt'] ) {
        return $GLOBALS['T']['email_opt'];
    }
    return $default;
}
function t_phone() { return 'denton' === $GLOBALS['T_SLUG'] ? '0161 336 2548' : '0161 998 7114'; }
function t_phone_link() { return str_replace( ' ', '', t_phone() ); }
function dp_pharmacy_name() { return t_site_name(); }
function bp_pharmacy_name() { return t_site_name(); }
function dp_option( $k, $d = null ) { return t_option( $k, $d ); }
function bp_option( $k, $d = null ) { return t_option( $k, $d ); }
function dp_phone() { return t_phone(); }
function bp_phone() { return t_phone(); }
function dp_phone_link() { return t_phone_link(); }
function bp_phone_link() { return t_phone_link(); }

/* ======================================================================= helpers */

function t_assert( $cond, $message ) {
    if ( ! $cond ) {
        throw new Exception( $message );
    }
}

function t_call( $suffix, ...$args ) {
    return call_user_func_array( $GLOBALS['T_PREFIX'] . '_' . $suffix, $args );
}

function t_good_post( $overrides = array() ) {
    $P = $GLOBALS['T_PREFIX'];
    return array_merge( array(
        $P . '_npreg_nonce'      => 'good-nonce',
        'npreg_name'             => 'Jane Testperson',
        'npreg_dob'              => '1970-02-03',
        'npreg_phone'            => '07700 900123',
        'npreg_email'            => 'jane@example.test',
        'npreg_address'          => '1 Sample Street, Testtown',
        'npreg_postcode'         => 'zz9 9zz',
        'npreg_nhs_number'       => '943 476 5919',
        'npreg_gp_practice'      => 'Sample Medical Practice',
        'npreg_exemption'        => 'E',
        'npreg_collection'       => 'delivery',
        'npreg_order_management' => 'acknowledged',
        'npreg_scr_consent'      => '1',
        'npreg_referral'         => 'leaflet',
        'npreg_comments'         => 'Please ring after 5pm',
        'npreg_medication'       => 'Ramipril 5mg',
    ), $overrides );
}

/** Posts a form through the real handler; returns array( success, message ). */
function t_submit( array $post ) {
    $_POST = $post;
    try {
        t_call( 'npreg_form_handler' );
    } catch ( T_Json_Exit $exit ) {
        return array( $exit->success, (string) $exit->data['message'] );
    }
    throw new Exception( 'handler returned without replying' );
}

function t_age_post( $id, $seconds_old ) {
    $GLOBALS['T']['posts'][ $id ]['post_date_gmt'] = gmdate( 'Y-m-d H:i:s', time() - $seconds_old );
}

/** Seconds in the keep period ending now (2 calendar years). */
function t_keep_seconds() {
    return time() - strtotime( '-2 years', time() );
}

function t_admin_caps() { return array( 'read' => true, 'manage_options' => true, 'edit_posts' => true ); }
function t_branch_caps() { return get_role( constant( strtoupper( $GLOBALS['T_PREFIX'] ) . '_NPREG_ROLE' ) )->capabilities; }

/* ======================================================================= cases */

function run_theme_cases( $slug, $P ) {
    $C    = strtoupper( $P );
    $root = dirname( __DIR__ ) . '/' . $slug . '-pharmacy-theme';
    t_reset();
    require $root . '/inc/nhs-registration.php';

    $cases = array();

    $cases['keeps answers for 2 years, in a private type only its own capabilities open'] = function () use ( $P, $C ) {
        t_assert( 2 === constant( $C . '_NPREG_KEEP_YEARS' ), 'keep years must be 2' );
        t_assert( ! defined( $C . '_NPREG_KEEP_DAYS' ), 'the old 14 day setting is gone' );
        t_assert( '2 years' === t_call( 'npreg_keep_label' ), 'keep period in words' );
        do_action( 'init' );
        $type = $GLOBALS['T']['post_types'][ constant( $C . '_NPREG_POST_TYPE' ) ];
        t_assert( false === $type['public'] && false === $type['publicly_queryable'], 'type must not be public' );
        t_assert( false === $type['show_in_rest'], 'type must stay out of the REST API' );
        t_assert( 'do_not_allow' === $type['capabilities']['create_posts'], 'nobody may create one by hand' );
        t_assert( $P . '_nhs_registrations' === constant( $C . '_NPREG_CAP' ), 'one capability to open registrations' );
        t_assert( $P . '_nhs_registrations_delete' === constant( $C . '_NPREG_DELETE_CAP' ), 'a separate capability to delete them' );
        foreach ( $type['capabilities'] as $cap => $needs ) {
            $want = 0 === strpos( $cap, 'delete_' ) ? constant( $C . '_NPREG_DELETE_CAP' ) : ( 'create_posts' === $cap ? 'do_not_allow' : constant( $C . '_NPREG_CAP' ) );
            t_assert( $want === $needs, "capability $cap must need $want" );
        }
    };

    $cases['administrators and the branch login open registrations, nobody else'] = function () use ( $P, $C ) {
        do_action( 'init' );
        do_action( 'init' );
        $role = get_role( constant( $C . '_NPREG_ROLE' ) );
        t_assert( null !== $role && 1 === $GLOBALS['T']['add_role_n'], 'branch role is added once' );
        t_assert( array( 'read' => true, constant( $C . '_NPREG_CAP' ) => true ) === $role->capabilities, 'branch role can sign in and open registrations, nothing more' );
        t_assert( 'Branch: NHS registrations only' === $role->name, 'branch role name' );

        // label => caps, can open (edit_post, read_post), can delete (delete_post)
        $who = array(
            'administrator'  => array( t_admin_caps(), true, true ),
            'branch login'   => array( $role->capabilities, true, false ),
            'branch login given the delete capability by mistake' => array( $role->capabilities + array( constant( $C . '_NPREG_DELETE_CAP' ) => true ), true, false ),
            'editor'         => array( array( 'read' => true, 'edit_posts' => true, 'edit_others_posts' => true, 'delete_others_posts' => true ), false, false ),
            'subscriber'     => array( array( 'read' => true ), false, false ),
            'signed out'     => array( null, false, false ),
        );
        foreach ( $who as $label => list( $caps, $open, $delete ) ) {
            $GLOBALS['T']['user_caps'] = $caps;
            foreach ( array( 'edit_post' => $open, 'read_post' => $open, 'delete_post' => $delete ) as $meta => $allowed ) {
                t_assert( $allowed === current_user_can( $meta, 101 ), "$label: $meta should be " . ( $allowed ? 'allowed' : 'refused' ) );
            }
            t_assert( $delete === current_user_can( constant( $C . '_NPREG_DELETE_CAP' ) ), "$label: delete capability" );
        }
        $GLOBALS['T']['user_caps'] = $role->capabilities;
        t_assert( false === current_user_can( 'manage_options' ), 'the branch role is never an administrator' );
    };

    $cases['the branch login lands on NHS registrations, administrators keep the dashboard'] = function () use ( $P, $C ) {
        do_action( 'init' );
        $GLOBALS['pagenow'] = 'index.php';
        $GLOBALS['T']['user_caps'] = get_role( constant( $C . '_NPREG_ROLE' ) )->capabilities;
        t_assert( t_call( 'npreg_is_branch_user' ), 'branch login is recognised' );
        $sent = '';
        try {
            do_action( 'admin_init' );
        } catch ( T_Redirect $r ) {
            $sent = $r->getMessage();
        }
        t_assert( 'https://example.test/wp-admin/edit.php?post_type=' . constant( $C . '_NPREG_POST_TYPE' ) === $sent, 'branch login is sent to NHS registrations' );

        $list   = 'https://example.test/wp-admin/edit.php?post_type=' . constant( $C . '_NPREG_POST_TYPE' );
        $branch = new WP_User( get_role( constant( $C . '_NPREG_ROLE' ) )->capabilities );
        $admin  = new WP_User( array( 'read' => true, 'manage_options' => true, 'edit_posts' => true ) );
        $record = 'https://example.test/wp-admin/post.php?post=1064&action=edit';
        t_assert( $list === apply_filters( 'login_redirect', 'https://example.test/wp-admin/', '', $branch ), 'branch login goes to the list after signing in' );
        t_assert( $list === apply_filters( 'login_redirect', 'https://example.test/wp-admin/', 'https://example.test/wp-admin/', $branch ), 'also when the sign-in page asked for the dashboard' );
        t_assert( $record === apply_filters( 'login_redirect', $record, $record, $branch ), 'a link to one registration is kept' );
        t_assert( 'https://example.test/wp-admin/' === apply_filters( 'login_redirect', 'https://example.test/wp-admin/', '', $admin ), 'administrators are not moved' );
        t_assert( 'x' === apply_filters( 'login_redirect', 'x', '', null ), 'a failed sign-in is left alone' );

        $GLOBALS['pagenow'] = 'admin-ajax.php';
        do_action( 'admin_init' );

        $GLOBALS['pagenow']        = 'index.php';
        $GLOBALS['T']['user_caps'] = array( 'read' => true, 'manage_options' => true, 'edit_posts' => true );
        t_assert( ! t_call( 'npreg_is_branch_user' ), 'an administrator is not the branch login' );
        do_action( 'admin_init' );
        $GLOBALS['T']['user_caps'] = array( 'read' => true );
        do_action( 'admin_init' );
    };

    $cases['the menu keeps a second page, so the branch login can reach the list'] = function () use ( $P, $C ) {
        do_action( 'admin_menu' );
        t_assert( 1 === count( $GLOBALS['T']['submenus'] ), 'one help page added' );
        $sub = $GLOBALS['T']['submenus'][0];
        t_assert( 'edit.php?post_type=' . constant( $C . '_NPREG_POST_TYPE' ) === $sub['parent'] && constant( $C . '_NPREG_CAP' ) === $sub['cap'], 'help page sits under NHS registrations with the same capability' );
        ob_start();
        call_user_func( $sub['cb'] );
        $html = ob_get_clean();
        t_assert( false !== strpos( $html, 'Mark as set up' ) && false !== strpos( $html, 'PMR' ), 'help page explains Mark as set up' );
        t_assert( false !== strpos( $html, 'kept for 2 years and then deleted automatically' ), 'help page gives the 2 years' );
        t_assert( false !== strpos( $html, 'Only administrators can delete a registration.' ), 'help page says only administrators delete' );
        t_assert( false === strpos( $html, 'Delete this registration now' ) && false === strpos( $html, '14 days' ), 'old delete wording gone' );
        t_assert( false === strpos( $html, ' - ' ) && false === strpos( $html, '—' ) && false === strpos( $html, '–' ), 'no dashes as punctuation' );
    };

    $cases['only administrators delete, for good, never to the bin'] = function () use ( $P, $C ) {
        do_action( 'init' );
        $values = t_call( 'npreg_validate', t_good_post() )['values'];
        $id     = t_call( 'npreg_store', $values );
        $reg    = get_post( $id );
        $reg->ID = $id;

        // A branch login asking for the bin (or a delete) is refused and the record stays.
        $GLOBALS['T']['user_caps'] = t_branch_caps();
        t_assert( false === t_call( 'npreg_never_bin', null, $reg ), 'a bin request from the branch login is refused' );
        t_assert( isset( $GLOBALS['T']['posts'][ $id ] ) && isset( $GLOBALS['T']['meta'][ $id ] ), 'the registration is still there' );
        t_assert( ! current_user_can( 'delete_post', $id ), 'the branch login cannot delete (WordPress checks this before any delete)' );

        // An administrator's bin request deletes for good.
        $GLOBALS['T']['user_caps'] = t_admin_caps();
        t_assert( true === t_call( 'npreg_never_bin', null, $reg ), 'an administrator bin request is answered by deleting' );
        t_assert( ! isset( $GLOBALS['T']['posts'][ $id ] ) && ! isset( $GLOBALS['T']['meta'][ $id ] ), 'the registration and its answers are gone' );
        $page = (object) array( 'ID' => 5, 'post_type' => 'page' );
        t_assert( null === t_call( 'npreg_never_bin', null, $page ), 'other content still uses the bin as normal' );

        // Quick Edit or the edit screen cannot bin or rename a record for the branch login.
        $id2  = t_call( 'npreg_store', $values );
        $GLOBALS['T']['user_caps'] = t_branch_caps();
        $want = array( 'post_type' => $P . '_nhs_registration', 'post_status' => 'trash', 'post_title' => 'Renamed', 'post_content' => '', 'post_name' => 'x', 'post_date' => '2020-01-01 00:00:00', 'post_date_gmt' => '2020-01-01 00:00:00' );
        $got  = t_call( 'npreg_lock_record', $want, array( 'ID' => $id2 ) );
        $was  = get_post( $id2 );
        t_assert( $got['post_status'] === $was->post_status && $got['post_title'] === $was->post_title, 'the branch login cannot bin or rename a record by saving it' );
        t_assert( ( $was->post_date ?? null ) === ( $got['post_date'] ?? null ) || ! isset( $was->post_date ), 'the branch login cannot change the date a record arrived' );
        $GLOBALS['T']['user_caps'] = t_admin_caps();
        t_assert( 'trash' === t_call( 'npreg_lock_record', $want, array( 'ID' => $id2 ) )['post_status'], 'an administrator save is left alone' );
        $new = t_call( 'npreg_lock_record', $want, array() );
        t_assert( 'Renamed' === $new['post_title'], 'a brand new record (the public form) is not touched' );

        $id  = t_call( 'npreg_store', $values );
        $reg = get_post( $id );
        $reg->ID = $id;
        $actions = t_call( 'npreg_row_actions', array( 'edit' => 'Edit', 'inline hide-if-no-js' => 'Quick Edit', 'trash' => 'Trash' ), $reg );
        t_assert( ! isset( $actions['trash'] ) && ! isset( $actions['inline hide-if-no-js'] ), 'no bin or Quick Edit link' );
        t_assert( isset( $actions['edit'] ) && false !== strpos( $actions['delete'], 'post=' . $id . '&amp;action=delete' ) && false !== strpos( $actions['delete'], 'confirm(' ), 'administrators get a confirmed Delete now link that deletes for good' );
        $page_actions = t_call( 'npreg_row_actions', array( 'trash' => 'Trash' ), $page );
        t_assert( array( 'trash' => 'Trash' ) === $page_actions, 'other content keeps its links' );
        $bulk = apply_filters( 'bulk_actions-edit-' . constant( $C . '_NPREG_POST_TYPE' ), array( 'edit' => 'Edit', 'trash' => 'Move to Trash' ) );
        t_assert( array( 'delete' => 'Delete now' ) === $bulk, 'administrators: bulk action deletes for good, no bulk edit' );
        ob_start();
        t_call( 'npreg_meta_box_html', $reg );
        $html = ob_get_clean();
        t_assert( false !== strpos( $html, 'Delete this registration now' ) && false !== strpos( $html, 'action=delete' ), 'administrators have a delete button on the record' );

        foreach ( array( 'branch login' => t_branch_caps(), 'subscriber' => array( 'read' => true ) ) as $label => $caps ) {
            $GLOBALS['T']['user_caps'] = $caps;
            $actions = t_call( 'npreg_row_actions', array( 'edit' => 'Edit', 'trash' => 'Trash', 'delete' => 'Delete Permanently' ), $reg );
            t_assert( ! isset( $actions['delete'] ) && ! isset( $actions['trash'] ), "$label: no delete link" );
            $bulk = apply_filters( 'bulk_actions-edit-' . constant( $C . '_NPREG_POST_TYPE' ), array( 'edit' => 'Edit', 'trash' => 'Move to Trash', 'delete' => 'Delete Permanently' ) );
            t_assert( array() === $bulk, "$label: no bulk delete" );
        }

        do_action( 'add_meta_boxes' );
        t_assert( in_array( array( 'submitdiv', constant( $C . '_NPREG_POST_TYPE' ), 'side' ), $GLOBALS['T']['boxes_out'], true ), 'no Publish box, so no Move to Trash on the record' );
        $GLOBALS['T']['user_caps'] = t_branch_caps();
        ob_start();
        t_call( 'npreg_meta_box_html', $reg );
        $html = ob_get_clean();
        t_assert( false === strpos( $html, 'Delete this registration now' ) && false === strpos( $html, 'action=delete' ), 'the branch login has no delete button' );
        t_assert( false !== strpos( $html, 'Mark as set up' ) && false !== strpos( $html, 'form="' . $P . '-npreg-setup-form"' ), 'the branch login has the Mark as set up button' );
        t_assert( false !== strpos( $html, '1970-02-03' ), 'the record shows the answers' );
    };

    $cases['Mark as set up records who and when, with a nonce and the right login'] = function () use ( $P, $C ) {
        do_action( 'init' );
        $values = t_call( 'npreg_validate', t_good_post() )['values'];
        $id     = t_call( 'npreg_store', $values );
        $nonce  = 'ok:' . constant( $C . '_NPREG_SETUP_ACTION' ) . '_' . $id;
        $GLOBALS['T']['posts'][5] = array( 'ID' => 5, 'post_type' => 'page', 'post_date_gmt' => gmdate( 'Y-m-d H:i:s' ) );

        $GLOBALS['T']['user_caps'] = t_branch_caps();
        t_assert( ! t_call( 'npreg_mark_setup', $id, '' ), 'no nonce is refused' );
        t_assert( ! t_call( 'npreg_mark_setup', $id, 'forged' ), 'a forged nonce is refused' );
        t_assert( ! t_call( 'npreg_mark_setup', $id, 'ok:' . constant( $C . '_NPREG_SETUP_ACTION' ) . '_999' ), 'a nonce for another registration is refused' );
        t_assert( ! t_call( 'npreg_mark_setup', 5, 'ok:' . constant( $C . '_NPREG_SETUP_ACTION' ) . '_5' ), 'something that is not a registration is refused' );
        t_assert( ! t_call( 'npreg_mark_setup', 4040, 'ok:' . constant( $C . '_NPREG_SETUP_ACTION' ) . '_4040' ), 'a missing registration is refused' );
        t_assert( ! isset( $GLOBALS['T']['meta'][5] ), 'nothing written to the other post' );
        foreach ( array( 'subscriber' => array( 'read' => true ), 'editor' => array( 'read' => true, 'edit_posts' => true, 'edit_others_posts' => true ), 'signed out' => null ) as $label => $caps ) {
            $GLOBALS['T']['user_caps'] = $caps;
            t_assert( ! t_call( 'npreg_mark_setup', $id, $nonce ), "$label is refused" );
        }
        t_assert( null === t_call( 'npreg_setup_record', $id ), 'still not set up after refusals' );

        $GLOBALS['T']['user_caps'] = t_branch_caps();
        ob_start();
        t_call( 'npreg_column', $P . '_npreg_status', $id );
        t_assert( 'New' === ob_get_clean(), 'the list shows New before it is set up' );

        $before = time();
        t_assert( t_call( 'npreg_mark_setup', $id, $nonce ), 'the branch login can mark it as set up' );
        $meta = $GLOBALS['T']['meta'][ $id ];
        t_assert( 7 === $meta[ '_' . $P . '_npreg_setup__by_user' ] && 'Jo Smith' === $meta[ '_' . $P . '_npreg_setup__by_name' ], 'who set it up is stored' );
        t_assert( $meta[ '_' . $P . '_npreg_setup__at' ] >= $before && $meta[ '_' . $P . '_npreg_setup__at' ] <= time(), 'when it was set up is stored' );
        t_assert( '1970-02-03' === $meta[ '_' . $P . '_npreg_dob' ], 'the answers are untouched' );

        $GLOBALS['T']['user_obj'] = (object) array( 'ID' => 1, 'display_name' => 'Someone Else' );
        $GLOBALS['T']['user_caps'] = t_admin_caps();
        t_assert( t_call( 'npreg_mark_setup', $id, $nonce ), 'marking again is harmless' );
        t_assert( 'Jo Smith' === $GLOBALS['T']['meta'][ $id ][ '_' . $P . '_npreg_setup__by_name' ], 'the first record stands' );

        $when = wp_date( 'j M Y, H:i', $meta[ '_' . $P . '_npreg_setup__at' ] );
        ob_start();
        t_call( 'npreg_column', $P . '_npreg_status', $id );
        t_assert( 'Set up (Jo Smith, ' . $when . ')' === ob_get_clean(), 'the list shows who set it up and when' );
        $cols = apply_filters( 'manage_' . constant( $C . '_NPREG_POST_TYPE' ) . '_posts_columns', array( 'cb' => '<input>', 'title' => 'Title', 'date' => 'Date' ) );
        t_assert( 'Status' === $cols[ $P . '_npreg_status' ], 'the list has a Status column' );

        $reg = get_post( $id );
        $reg->ID = $id;
        $GLOBALS['T']['user_caps'] = t_branch_caps();
        ob_start();
        t_call( 'npreg_meta_box_html', $reg );
        $html = ob_get_clean();
        t_assert( false !== strpos( $html, 'Set up by Jo Smith on ' . wp_date( 'j F Y, H:i', $meta[ '_' . $P . '_npreg_setup__at' ] ) ), 'the record says who set it up and when' );
        t_assert( false === strpos( $html, 'Mark as set up</button>' ), 'no button once it is set up' );

        t_assert( in_array( $P . '_npreg_mark_setup_handler', $GLOBALS['T']['actions'][ 'admin_post_' . constant( $C . '_NPREG_SETUP_ACTION' ) ], true ), 'the button is wired to admin-post.php' );
        t_assert( ! isset( $GLOBALS['T']['actions'][ 'admin_post_nopriv_' . constant( $C . '_NPREG_SETUP_ACTION' ) ] ), 'not open to visitors' );
        $id2   = t_call( 'npreg_store', $values );
        $_POST = array( $P . '_npreg_post' => $id2, $P . '_npreg_setup_nonce' => 'forged' );
        $died  = false;
        try {
            t_call( 'npreg_mark_setup_handler' );
        } catch ( T_Die $e ) {
            $died = true;
        }
        t_assert( $died && null === t_call( 'npreg_setup_record', $id2 ), 'the handler refuses a forged nonce' );
        $_POST = array( $P . '_npreg_post' => $id2, $P . '_npreg_setup_nonce' => 'ok:' . constant( $C . '_NPREG_SETUP_ACTION' ) . '_' . $id2 );
        $sent  = '';
        try {
            t_call( 'npreg_mark_setup_handler' );
        } catch ( T_Redirect $r ) {
            $sent = $r->getMessage();
        }
        t_assert( 'https://example.test/wp-admin/post.php?post=' . $id2 . '&action=edit' === $sent && null !== t_call( 'npreg_setup_record', $id2 ), 'the handler marks it and returns to the record' );
    };

    $cases['medication is not asked or stored, NHS number optional'] = function () use ( $P ) {
        t_assert( ! array_key_exists( 'medication', t_call( 'npreg_fields' ) ), 'medication must not be a stored field' );
        $ok = t_call( 'npreg_validate', t_good_post( array( 'npreg_nhs_number' => '' ) ) );
        t_assert( '' === $ok['error'], 'blank NHS number must be accepted: ' . $ok['error'] );
        $ok = t_call( 'npreg_validate', t_good_post( array( 'npreg_nhs_number' => '9434765919' ) ) );
        t_assert( '' === $ok['error'] && '9434765919' === $ok['values']['nhs_number'], 'valid NHS number 9434765919 must pass' );
        foreach ( array( '9434765918', '12345', 'abcdefghij', '94347659190' ) as $bad ) {
            $r = t_call( 'npreg_validate', t_good_post( array( 'npreg_nhs_number' => $bad ) ) );
            t_assert( '' !== $r['error'], "bad NHS number $bad must be rejected" );
        }
        foreach ( array( 'npreg_name', 'npreg_dob', 'npreg_phone', 'npreg_email', 'npreg_address', 'npreg_postcode', 'npreg_gp_practice', 'npreg_exemption', 'npreg_collection' ) as $field ) {
            $r = t_call( 'npreg_validate', t_good_post( array( $field => '' ) ) );
            t_assert( '' !== $r['error'], "$field must be required" );
        }
        $r = t_call( 'npreg_validate', t_good_post( array( 'npreg_medication' => '' ) ) );
        t_assert( '' === $r['error'], 'medication must not be required' );
        $r = t_call( 'npreg_validate', t_good_post( array( 'npreg_email' => 'not-an-email' ) ) );
        t_assert( '' !== $r['error'], 'bad email must be rejected' );
        $r = t_call( 'npreg_validate', t_good_post( array( 'npreg_exemption' => 'Z' ) ) );
        t_assert( '' !== $r['error'], 'unknown exemption code must be rejected' );
    };

    $cases['a good form is stored, and the alert email carries no answer'] = function () use ( $P ) {
        list( $ok, $msg ) = t_submit( t_good_post() );
        t_assert( $ok, 'good form must succeed: ' . $msg );
        t_assert( 1 === count( $GLOBALS['T']['posts'] ), 'exactly one record must be stored' );
        $id   = array_keys( $GLOBALS['T']['posts'] )[0];
        $post = $GLOBALS['T']['posts'][ $id ];
        t_assert( 'private' === $post['post_status'] && '' === $post['post_content'], 'record must be private with no body' );
        $meta = $GLOBALS['T']['meta'][ $id ];
        t_assert( '9434765919' === $meta[ '_' . $P . '_npreg_nhs_number' ], 'NHS number stored without spaces' );
        t_assert( 'ZZ9 9ZZ' === $meta[ '_' . $P . '_npreg_postcode' ], 'postcode stored in capitals' );
        t_assert( false === strpos( serialize( $meta ) . serialize( $post ), 'Ramipril' ), 'a posted medication answer must be ignored' );

        t_assert( 1 === count( $GLOBALS['T']['mail'] ), 'one alert email' );
        $mail = $GLOBALS['T']['mail'][0];
        t_assert( 'info@' . $GLOBALS['T_SLUG'] . 'pharmacy.co.uk' === $mail['to'], 'alert goes to the pharmacy inbox' );
        t_assert( false !== strpos( $mail['subject'], 'log in to read it' ), 'subject says to log in' );
        $everything = $mail['subject'] . "\n" . $mail['body'] . "\n" . implode( "\n", $mail['headers'] );
        foreach ( array( 'Jane', 'Testperson', '1970', '07700', 'jane@example', 'Sample Street', 'ZZ9', '9434765919', '943 476', 'Sample Medical', 'Medical Exemption', 'MedEx', 'delivery', 'after 5pm', 'Leaflet', 'Ramipril' ) as $answer ) {
            t_assert( false === stripos( $everything, $answer ), "alert email must not contain '$answer'" );
        }
        foreach ( $mail['headers'] as $h ) {
            t_assert( 0 !== stripos( $h, 'Reply-To' ), 'alert email must not reply to the patient' );
        }
        t_assert( false !== strpos( $mail['body'], 'post=' . $id . '&action=edit' ), 'alert links to the record' );
        t_assert( false !== strpos( $mail['body'], 'kept for 2 years and then deleted automatically' ), 'alert says when the copy is deleted' );
        t_assert( false !== strpos( $mail['body'], 'Mark as set up' ) && false === strpos( $mail['body'], '14 days' ), 'alert says to mark it as set up' );
    };

    $cases['security checks stop a form before anything is kept'] = function () use ( $P ) {
        $tries = array(
            'bad nonce'        => t_good_post( array( $P . '_npreg_nonce' => 'forged' ) ),
            'no nonce'         => array_diff_key( t_good_post(), array( $P . '_npreg_nonce' => 1 ) ),
            'honeypot'         => t_good_post( array( 'npreg_website' => 'http://spam.test' ) ),
            'bad NHS number'   => t_good_post( array( 'npreg_nhs_number' => '9434765918' ) ),
            'missing name'     => t_good_post( array( 'npreg_name' => '' ) ),
            'no ordering box'  => t_good_post( array( 'npreg_order_management' => '' ) ),
        );
        foreach ( $tries as $label => $post ) {
            list( $ok ) = t_submit( $post );
            t_assert( ! $ok, "$label must be refused" );
        }
        t_assert( 0 === count( $GLOBALS['T']['posts'] ) && 0 === count( $GLOBALS['T']['mail'] ), 'refused forms keep and send nothing' );
    };

    $cases['Summary Care Record permission is optional'] = function () use ( $P ) {
        $r = t_call( 'npreg_validate', t_good_post( array( 'npreg_scr_consent' => '' ) ) );
        t_assert( '' === $r['error'], 'a form without the SCR tick must pass validation: ' . $r['error'] );
        $post = t_good_post();
        unset( $post['npreg_scr_consent'] );
        list( $ok, $msg ) = t_submit( $post );
        t_assert( $ok, 'a form without the SCR tick must be accepted: ' . $msg );
        $id = array_keys( $GLOBALS['T']['posts'] )[0];
        t_assert( 'Not given' === $GLOBALS['T']['meta'][ $id ][ '_' . $P . '_npreg_scr_consent' ], 'staff see that permission was not given' );
        list( $ok ) = t_submit( t_good_post() );
        $id = array_keys( $GLOBALS['T']['posts'] )[1];
        t_assert( $ok && 0 === strpos( $GLOBALS['T']['meta'][ $id ][ '_' . $P . '_npreg_scr_consent' ], 'Permission given' ), 'a ticked box is recorded as permission given' );
    };

    $cases['five forms an hour from one connection'] = function () use ( $P ) {
        for ( $i = 1; $i <= 5; $i++ ) {
            list( $ok, $msg ) = t_submit( t_good_post() );
            t_assert( $ok, "form $i must succeed: $msg" );
        }
        list( $ok, $msg ) = t_submit( t_good_post() );
        t_assert( ! $ok && false !== strpos( $msg, t_phone() ), 'sixth form is refused with the phone number' );
        t_assert( 5 === count( $GLOBALS['T']['posts'] ), 'only five stored' );
        foreach ( array_keys( $GLOBALS['T']['transients'] ) as $key ) {
            t_assert( false === strpos( $key, '203.0.113.7' ), 'the internet address is not stored as it is' );
        }
    };

    $cases['a failed save tells the person to call'] = function () use ( $P ) {
        $GLOBALS['T']['insert_ok'] = false;
        list( $ok, $msg ) = t_submit( t_good_post() );
        t_assert( ! $ok && false !== strpos( $msg, t_phone() ), 'failed save must say to call' );
        t_assert( 0 === count( $GLOBALS['T']['mail'] ), 'no alert for a form that was not saved' );
    };

    $cases['a broken inbox setting still keeps the form'] = function () use ( $P ) {
        $GLOBALS['T']['email_opt'] = 'not an address';
        $old = ini_set( 'error_log', '/dev/null' );
        list( $ok ) = t_submit( t_good_post() );
        ini_set( 'error_log', $old );
        t_assert( $ok && 1 === count( $GLOBALS['T']['posts'] ) && 0 === count( $GLOBALS['T']['mail'] ), 'stored, no alert' );
    };

    $cases['clear-out deletes at 2 years and keeps younger forms'] = function () use ( $P, $C ) {
        do_action( 'init' );
        $values = t_call( 'npreg_validate', t_good_post() )['values'];
        $fresh  = t_call( 'npreg_store', $values );
        $weeks  = t_call( 'npreg_store', $values );
        $young  = t_call( 'npreg_store', $values );
        $edge   = t_call( 'npreg_store', $values );
        $old    = t_call( 'npreg_store', $values );
        t_age_post( $weeks, 15 * DAY_IN_SECONDS );
        t_age_post( $young, t_keep_seconds() - 120 );
        t_age_post( $edge, t_keep_seconds() );
        t_age_post( $old, 3 * 365 * DAY_IN_SECONDS );
        $GLOBALS['T']['user_caps'] = t_branch_caps();
        $gone = t_call( 'npreg_purge' );
        t_assert( 2 === $gone, "two must go, $gone went" );
        t_assert( isset( $GLOBALS['T']['posts'][ $fresh ], $GLOBALS['T']['posts'][ $weeks ] ), 'new and 15 day old forms stay' );
        t_assert( isset( $GLOBALS['T']['posts'][ $young ] ), 'a form just under 2 years old stays' );
        t_assert( ! isset( $GLOBALS['T']['posts'][ $edge ] ) && ! isset( $GLOBALS['T']['meta'][ $edge ] ), 'a form exactly 2 years old goes, answers too, even with the branch login signed in' );
        t_assert( ! isset( $GLOBALS['T']['posts'][ $old ] ), 'an older form goes' );
        $arrived = strtotime( '2026-12-11 10:00:00 UTC' );
        t_assert( '11 December 2028' === gmdate( 'j F Y', t_call( 'npreg_expiry', $arrived ) ), 'deletion date is 2 years after arrival' );
    };

    $cases['clear-out handles a backlog in batches'] = function () use ( $P ) {
        $values = t_call( 'npreg_validate', t_good_post() )['values'];
        for ( $i = 0; $i < 250; $i++ ) {
            t_age_post( t_call( 'npreg_store', $values ), 3 * 365 * DAY_IN_SECONDS );
        }
        t_assert( 250 === t_call( 'npreg_purge' ) && 0 === count( $GLOBALS['T']['posts'] ), 'all 250 old forms deleted' );
    };

    $cases['each new form and the admin screen run the clear-out'] = function () use ( $P, $C ) {
        $values = t_call( 'npreg_validate', t_good_post() )['values'];
        $stale  = t_call( 'npreg_store', $values );
        t_age_post( $stale, 3 * 365 * DAY_IN_SECONDS );
        list( $ok ) = t_submit( t_good_post() );
        t_assert( $ok && ! isset( $GLOBALS['T']['posts'][ $stale ] ), 'submitting a form clears stale ones' );

        $stale = t_call( 'npreg_store', $values );
        t_age_post( $stale, 3 * 365 * DAY_IN_SECONDS );
        $GLOBALS['T']['screen'] = (object) array( 'post_type' => 'page' );
        do_action( 'current_screen' );
        t_assert( isset( $GLOBALS['T']['posts'][ $stale ] ), 'other admin screens do not run it' );
        $GLOBALS['T']['screen'] = (object) array( 'post_type' => constant( $C . '_NPREG_POST_TYPE' ) );
        do_action( 'current_screen' );
        t_assert( ! isset( $GLOBALS['T']['posts'][ $stale ] ), 'opening NHS registrations clears stale ones' );
    };

    $cases['daily clear-out is scheduled once and removed on theme switch'] = function () use ( $P, $C ) {
        $hook = constant( $C . '_NPREG_PURGE_HOOK' );
        do_action( 'init' );
        do_action( 'init' );
        do_action( 'init' );
        t_assert( 1 === count( $GLOBALS['T']['events'] ), 'one scheduled event' );
        t_assert( 'daily' === $GLOBALS['T']['events'][ $hook ]['recurrence'], 'runs daily' );
        t_assert( in_array( $P . '_npreg_purge', $GLOBALS['T']['actions'][ $hook ], true ), 'event runs the clear-out' );
        do_action( 'switch_theme' );
        t_assert( 0 === count( $GLOBALS['T']['events'] ), 'switching theme removes the event' );
    };

    $cases['handler is wired for visitors'] = function () use ( $P ) {
        foreach ( array( 'wp_ajax_' . $P . '_npreg_form', 'wp_ajax_nopriv_' . $P . '_npreg_form' ) as $hook ) {
            t_assert( in_array( $P . '_npreg_form_handler', $GLOBALS['T']['actions'][ $hook ], true ), "$hook must be wired" );
        }
    };

    $cases['templates carry no draft markers, Google Fonts, cdnjs or flagcdn'] = function () use ( $P, $root ) {
        $banned = array( '[CHECK', 'PENDING', '[Delete', '[Option', 'by continuing to use', 'fonts.googleapis', 'fonts.gstatic', 'cdnjs', 'flagcdn' );
        $files  = array(
            'page-templates/page-privacy-policy.php', 'page-templates/page-cookie-policy.php',
            'page-templates/page-terms-conditions.php', 'page-templates/page-book-appointment.php',
            'page-templates/page-nhs-prescriptions-register.php', 'header.php', 'footer.php',
            'assets/fonts/fonts.css', 'assets/css/book-appointment.css',
        );
        foreach ( $files as $file ) {
            $text = file_get_contents( $root . '/' . $file );
            foreach ( $banned as $word ) {
                t_assert( false === stripos( $text, $word ), "$file contains '$word'" );
            }
        }
        $functions = file_get_contents( $root . '/functions.php' );
        foreach ( array( 'fonts.googleapis', 'fonts.gstatic', 'cdnjs.cloudflare.com', "'Medication list'", 'Medication:' ) as $word ) {
            t_assert( false === strpos( $functions, $word ), "functions.php still contains $word" );
        }
        t_assert( false !== strpos( $functions, "require_once get_theme_file_path( 'inc/nhs-registration.php' );" ), 'functions.php loads the registration module' );
        t_assert( 1 === substr_count( $functions, "'wp_ajax_nopriv_" . $P . "_npreg_form'" ) + substr_count( file_get_contents( $root . '/inc/nhs-registration.php' ), "'wp_ajax_nopriv_" . $P . "_npreg_form'" ), 'only one registration handler' );
        $form = file_get_contents( $root . '/page-templates/page-nhs-prescriptions-register.php' );
        t_assert( false === strpos( $form, 'npreg_medication' ), 'medication field removed' );
        t_assert( ! preg_match( '/name="npreg_nhs_number"[^>]*required/', $form ), 'NHS number not required' );
        t_assert( ! preg_match( '/name="npreg_scr_consent"[^>]*required/', $form ), 'SCR box not required' );
        t_assert( false !== strpos( $form, 'Optional: I give <?php echo esc_html( ' . $P . '_pharmacy_name() ); ?> permission to look at my Summary Care Record (my GP medication record) when it helps my care. I can change my mind at any time by telling the pharmacy.' ), 'SCR label wording' );
        t_assert( false !== strpos( $form, 'class="npreg-privacy"' ) && false !== strpos( $form, 'Information Commission (the ICO)' ), 'privacy line at the form' );
        $book = file_get_contents( $root . '/page-templates/page-book-appointment.php' );
        t_assert( false !== strpos( $book, '<p class="booking-terms-line">NHS services are free, apart from any NHS prescription charge for medicines you take away, unless you are exempt. For private services, you pay after your appointment. Nothing is paid in advance.' ), 'booking line present' );
        t_assert( false !== strpos( $book, 'There is no charge for cancelling or moving.' ), 'booking line says no charge' );
        t_assert( ( 'bowland' === $GLOBALS['T_SLUG'] ) === ( false !== strpos( $book, 'If the link does not work, please call us.' ) ), 'link fallback line only on Bowland' );
        t_assert( false === strpos( $book, 'Within 12 hours' ), 'old 12-hour wording gone' );
        $footer = file_get_contents( $root . '/footer.php' );
        t_assert( 2 === substr_count( $footer, "home_url( '/terms-conditions/' )" ), 'footer links Terms twice' );
        foreach ( array( 'dm-sans-latin.woff2', 'dm-sans-latin-ext.woff2', 'playfair-display-latin.woff2', 'playfair-display-latin-ext.woff2', 'syne-latin.woff2', 'syne-latin-ext.woff2', 'OFL-dmsans.txt', 'OFL-playfairdisplay.txt', 'OFL-syne.txt' ) as $f ) {
            t_assert( filesize( $root . '/assets/fonts/' . $f ) > 1000, "font file $f present" );
        }
        foreach ( array( 'css/all.min.css', 'LICENSE.txt', 'webfonts/fa-solid-900.woff2', 'webfonts/fa-regular-400.woff2', 'webfonts/fa-brands-400.woff2', 'webfonts/fa-v4compatibility.woff2' ) as $f ) {
            t_assert( is_file( $root . '/assets/vendor/fontawesome/' . $f ), "Font Awesome $f present" );
        }
        foreach ( array( 'th', 'in', 'vn', 'ke', 'br', 'cv' ) as $cc ) {
            t_assert( is_file( $root . '/assets/images/flags/' . $cc . '.png' ), "flag $cc present" );
        }
    };

    $cases['legal pages render with no square bracket and the agreed wording'] = function () use ( $P, $root ) {
        $want = array(
            'page-privacy-policy.php'   => array( 'privacy lead', 'Information Commission (the ICO)', 'Complaining to us first', 'id="nhs-registration-form"', 'deleted automatically 2 years after you send it', 'the website copy is deleted automatically after 2 years,', "We use Deltera (Deltera HealthTech Ltd) to run our private clinical services. When you fill in a health questionnaire or have a private consultation, your answers and record are stored on Deltera's system, on UK servers. Only authorised staff can see them. AT Health Ltd remains responsible for your information.", '<h2>AI Website Assistant</h2>
    <p>We switched this assistant off in November 2026. While it is off, it collects nothing.', 'Your data protection rights, and how to complain to us or to the Information Commission (the ICO), are described elsewhere in this policy.', 'Website statistics: Google Analytics keeps them for up to 14 months. Clarity keeps recordings for 30 days, and a small sample for up to 9 months.', 'Unsplash provides some of our photographs.', 'Registered office: Wilmslow Pharmacy', t_phone() ),
            'page-cookie-policy.php'    => array( $P . '_consent', 'Kept for 30 minutes.', '"Essential only" is just as easy', 'Google Maps' ),
            'page-terms-conditions.php' => array( 'id="appointments"', 'id="complaints"', 'There is no charge for cancelling or moving.', 'For private services, you pay after your appointment, at the pharmacy, for the service you receive. Nothing is paid in advance. NHS services are free, apart from any NHS prescription charge for medicines you take away, unless you are exempt.', 'If it has changed since you booked, we will tell you before your appointment starts, and you can cancel free.', 'NHS Greater Manchester Integrated Care Board', 'GB 429880260' ),
        );
        foreach ( $want as $file => $phrases ) {
            ob_start();
            include $root . '/page-templates/' . $file;
            $html = ob_get_clean();
            t_assert( false === strpos( $html, '[' ) && false === strpos( $html, ']' ), "$file renders a square bracket" );
            t_assert( false === stripos( $html, 'by continuing to use' ), "$file still says by continuing to use" );
            foreach ( $phrases as $phrase ) {
                t_assert( false !== strpos( $html, $phrase ), "$file is missing: $phrase" );
            }
            t_assert( false === strpos( $html, '14-16 Ashton Road' ), "$file default address must be 14 Ashton Road" );
            foreach ( array( "Information Commissioner's Office", 'may use them only on our instructions', 'on the day', 'Within 12 hours' ) as $gone ) {
                t_assert( false === strpos( $html, $gone ), "$file still says: $gone" );
            }
        }
    };

    $failed = 0;
    foreach ( $cases as $name => $case ) {
        t_reset();
        try {
            $case();
            fwrite( STDOUT, "ok $slug: $name\n" );
        } catch ( Throwable $e ) {
            $failed++;
            fwrite( STDOUT, "not ok $slug: $name: {$e->getMessage()}\n" );
        }
    }
    if ( ! $failed ) {
        fwrite( STDOUT, "done $slug: all cases passed\n" );
    }
    return $failed ? 1 : 0;
}
