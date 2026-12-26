<?php
/**
 * NHS prescription registration form: what happens to an answer once it is sent.
 *
 * The form itself is page-templates/page-nhs-prescriptions-register.php, posting to
 * admin-ajax.php (action dp_npreg_form) through assets/js/nhs-prescriptions-register.js.
 *
 * - Each registration is kept as a private dp_nhs_registration post (wp-admin > NHS
 *   registrations). Two kinds of login can open it: a WordPress administrator, and the
 *   branch's own login with the "Branch: NHS registrations only" role, which can read
 *   registrations and mark them as set up, and nothing else on the site. Both work through
 *   one capability, DP_NPREG_CAP.
 * - Once staff have set the person up on the PMR they press "Mark as set up", which records
 *   who did it and when. The list shows each form as New or Set up.
 * - Only administrators can delete a registration (capability DP_NPREG_DELETE_CAP, which
 *   the branch role never has). Deleting removes it for good at once; it never sits in the bin.
 *   A registration already in the bin from before stays there until an administrator
 *   restores it or deletes it; WordPress's own 30 day bin clear-out skips these records.
 * - The branch login lands on NHS registrations after signing in.
 * - The email to the pharmacy inbox says only that a new form is waiting. None of the
 *   answers are in it, because email is not a safe place for a date of birth, an NHS
 *   number or an exemption category (which can reveal a health condition).
 * - The website never deletes a registration on its own (the owner's decision, following
 *   the NHS Records Management Code and SPS advice). DP_NPREG_KEEP_YEARS years (2) after a registration
 *   arrives it is "Due for deletion": the list says so and administrators can list only the
 *   due ones. It stays until an administrator reviews it and deletes it. An administrator can
 *   put a registration on hold, which keeps it off the due list until the hold is removed.
 *   The daily clear-out that PR 465 scheduled is removed from the schedule on sight.
 *   The pharmacy's own NHS system remains the record that counts.
 *
 * Same approach as the Wilmslow Pharmacy registration form. The form no longer asks what
 * medication someone needs, the NHS number is optional (checked when given), and the
 * Summary Care Record permission box is optional.
 *
 * @package Denton_Pharmacy
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! defined( 'DP_NPREG_KEEP_YEARS' ) ) {
    define( 'DP_NPREG_KEEP_YEARS', 2 );
}
define( 'DP_NPREG_POST_TYPE', 'dp_nhs_registration' );
define( 'DP_NPREG_PURGE_HOOK', 'dp_npreg_purge' );
define( 'DP_NPREG_MAX_PER_HOUR', 5 );
define( 'DP_NPREG_CAP', 'dp_nhs_registrations' );
define( 'DP_NPREG_ROLE', 'dp_branch_registrations' );
define( 'DP_NPREG_DELETE_CAP', 'dp_nhs_registrations_delete' );
define( 'DP_NPREG_SETUP_ACTION', 'dp_npreg_mark_setup' );
define( 'DP_NPREG_HOLD_ACTION', 'dp_npreg_hold' );
define( 'DP_NPREG_DUE_VIEW', 'dp_npreg_due' );

require_once __DIR__ . '/at-nomination-report.php';
at_nomination_register( 'denton', DP_NPREG_POST_TYPE, '_dp_npreg_setup__at' );

/** How long a registration is kept, in words: "2 years". */
function dp_npreg_keep_label() {
    $years = (int) DP_NPREG_KEEP_YEARS;
    return $years . ( 1 === $years ? ' year' : ' years' );
}

/** The moment a registration that arrived at $arrived (a timestamp) is due for review and deletion. */
function dp_npreg_review_due( $arrived ) {
    return strtotime( '+' . (int) DP_NPREG_KEEP_YEARS . ' years', (int) $arrived );
}

/** A registration that arrived on or before this GMT date and time is due ("Y-m-d H:i:s"). */
function dp_npreg_due_cutoff() {
    return gmdate( 'Y-m-d H:i:s', strtotime( '-' . (int) DP_NPREG_KEEP_YEARS . ' years', time() ) );
}

/* ------------------------------------------------------------------ how long an answer may be, here and on the contact form */

/**
 * The most characters each contact form box takes, checked when it is sent. The page has no maxlength:
 * a browser cuts a pasted answer there without a word, and half a list would be read as the whole of it.
 */
function dp_contact_form_limits() {
    return array(
        'contact_name'    => 100,
        'contact_email'   => 254,
        'contact_phone'   => 100,
        'contact_subject' => 60,
        'contact_message' => 5000,
    );
}

/** The same for each NHS registration box. */
function dp_npreg_limits() {
    return array(
        'npreg_name'             => 120,
        'npreg_dob'              => 20,
        'npreg_phone'            => 100,
        'npreg_email'            => 254,
        'npreg_address'          => 300,
        'npreg_postcode'         => 15,
        'npreg_nhs_number'       => 20,
        'npreg_gp_practice'      => 150,
        'npreg_exemption'        => 20,
        'npreg_collection'       => 20,
        'npreg_order_management' => 20,
        'npreg_scr_consent'      => 20,
        'npreg_referral'         => 20,
        'npreg_comments'         => 5000,
    );
}

/** True when every box is within its limit. A line break counts once. */
function dp_form_lengths_ok( array $fields, array $limits ) {
    foreach ( $limits as $field => $limit ) {
        $value = $fields[ $field ] ?? '';
        if ( ! is_string( $value ) ) {
            return false;
        }
        if ( strlen( $value ) > $limit && mb_strlen( str_replace( "\r\n", "\n", $value ), 'UTF-8' ) > $limit ) {
            return false;
        }
    }
    return true;
}

/** What the person sees when an answer is longer than its box takes. */
function dp_form_too_long_message() {
    return 'One of your answers is too long. Please shorten it and try again, or call us on ' . dp_phone() . ' instead.';
}

/* ------------------------------------------------------------------ the answers */

/** Every stored answer, in the order it is asked, with the label staff see in wp-admin. */
function dp_npreg_fields() {
    return array(
        'name'             => 'Full name',
        'dob'              => 'Date of birth',
        'phone'            => 'Phone number',
        'email'            => 'Email address',
        'address'          => 'Home address',
        'postcode'         => 'Postcode',
        'nhs_number'       => 'NHS number',
        'gp_practice'      => 'GP practice',
        'exemption'        => 'Do they pay for prescriptions?',
        'collection'       => 'Collection or delivery',
        'order_management' => 'Repeat prescriptions',
        'scr_consent'      => 'Summary Care Record',
        'referral'         => 'How they heard about us',
        'comments'         => 'Other comments',
    );
}

function dp_npreg_exemption_labels() {
    return array(
        'pay' => 'I pay for my prescriptions (£9.90 per item)',
        'A'   => 'A — Aged 60 or over / under 16',
        'B'   => 'B — Aged 16–18 in full-time education',
        'D'   => 'D — Maternity Exemption Certificate (MatEx)',
        'E'   => 'E — Medical Exemption Certificate (MedEx)',
        'F'   => 'F — Prescription Prepayment Certificate (PPC)',
        'W'   => 'W — HRT Prescription Prepayment Certificate',
        'G'   => 'G — Ministry of Defence exemption',
        'L'   => 'L — HC2 certificate (full help)',
        'H'   => 'H — Income Support or income-related ESA',
        'K'   => "K — Income-based Jobseeker's Allowance",
        'M'   => 'M — Tax Credit exemption certificate',
        'S'   => 'S — Pension Credit Guarantee Credit',
        'U'   => 'U — Universal Credit (meets criteria)',
    );
}

/** Exactly 10 digits and the standard NHS Modulus 11 check digit. */
function dp_npreg_nhs_number_is_valid( $digits ) {
    $digits = (string) $digits;
    if ( ! preg_match( '/^\d{10}$/', $digits ) ) {
        return false;
    }
    $sum = 0;
    for ( $i = 0; $i < 9; $i++ ) {
        $sum += ( (int) $digits[ $i ] ) * ( 10 - $i );
    }
    $check = 11 - ( $sum % 11 );
    if ( 11 === $check ) {
        $check = 0;
    }
    if ( 10 === $check ) {
        return false;
    }
    return $check === (int) $digits[9];
}

/**
 * Reads, sanitises and checks one submission.
 *
 * @param array $raw The posted fields ($_POST).
 * @return array array( 'values' => field => string, 'error' => '' or a message for the person ).
 */
function dp_npreg_validate( array $raw ) {
    $raw = wp_unslash( $raw );

    // Lengths first, before anything else reads the answers.
    if ( ! dp_form_lengths_ok( $raw, dp_npreg_limits() ) ) {
        return array( 'values' => array(), 'error' => dp_form_too_long_message() );
    }

    $collection_labels = array(
        'collect'  => 'Will collect from the pharmacy',
        'delivery' => 'Would like home delivery',
    );
    $referral_labels = array(
        'social'  => 'Social Media (Facebook / Instagram)',
        'leaflet' => 'Leaflet Drop',
        'wom'     => 'Word of Mouth',
        'other'   => 'Other',
    );

    $exemption  = sanitize_text_field( $raw['npreg_exemption'] ?? '' );
    $collection = sanitize_text_field( $raw['npreg_collection'] ?? '' );
    $referral   = sanitize_text_field( $raw['npreg_referral'] ?? '' );
    $exemptions = dp_npreg_exemption_labels();

    $values = array(
        'name'             => sanitize_text_field( $raw['npreg_name'] ?? '' ),
        'dob'              => sanitize_text_field( $raw['npreg_dob'] ?? '' ),
        'phone'            => sanitize_text_field( $raw['npreg_phone'] ?? '' ),
        'email'            => sanitize_email( $raw['npreg_email'] ?? '' ),
        'address'          => sanitize_textarea_field( $raw['npreg_address'] ?? '' ),
        'postcode'         => strtoupper( sanitize_text_field( $raw['npreg_postcode'] ?? '' ) ),
        'nhs_number'       => preg_replace( '/\s+/u', '', sanitize_text_field( $raw['npreg_nhs_number'] ?? '' ) ),
        'gp_practice'      => sanitize_text_field( $raw['npreg_gp_practice'] ?? '' ),
        'exemption'        => isset( $exemptions[ $exemption ] ) ? $exemptions[ $exemption ] : '',
        'collection'       => isset( $collection_labels[ $collection ] ) ? $collection_labels[ $collection ] : '',
        'order_management' => ( 'acknowledged' === ( $raw['npreg_order_management'] ?? '' ) ) ? 'Understands they order their own repeat prescriptions (NHS App or surgery)' : '',
        'scr_consent'      => empty( $raw['npreg_scr_consent'] ) ? 'Not given' : 'Permission given to look at their Summary Care Record when it helps their care (record it on the PMR)',
        'referral'         => isset( $referral_labels[ $referral ] ) ? $referral_labels[ $referral ] : '',
        'comments'         => sanitize_textarea_field( $raw['npreg_comments'] ?? '' ),
    );

    $required = array( 'name', 'dob', 'phone', 'email', 'address', 'postcode', 'gp_practice', 'exemption', 'collection' );
    foreach ( $required as $field ) {
        if ( '' === $values[ $field ] ) {
            return array( 'values' => $values, 'error' => 'Please fill in all required fields.' );
        }
    }

    if ( ! is_email( $values['email'] ) ) {
        return array( 'values' => $values, 'error' => 'Please enter a valid email address.' );
    }

    if ( '' !== $values['nhs_number'] && ! dp_npreg_nhs_number_is_valid( $values['nhs_number'] ) ) {
        return array( 'values' => $values, 'error' => 'That NHS number does not look right. Please check it, or leave it blank and we will find it.' );
    }

    if ( '' === $values['order_management'] ) {
        return array( 'values' => $values, 'error' => 'Please confirm you understand you will need to order your own repeat prescriptions.' );
    }

    return array( 'values' => $values, 'error' => '' );
}

/* ------------------------------------------------------------------ the store */

function dp_npreg_register_post_type() {
    register_post_type( DP_NPREG_POST_TYPE, array(
        'labels'              => array(
            'name'          => 'NHS registrations',
            'singular_name' => 'NHS registration',
            'menu_name'     => 'NHS registrations',
            'all_items'     => 'All NHS registrations',
            'edit_item'     => 'NHS registration',
            'search_items'  => 'Search NHS registrations',
            'not_found'     => 'No NHS registrations waiting.',
        ),
        'public'              => false,
        'publicly_queryable'  => false,
        'exclude_from_search' => true,
        'has_archive'         => false,
        'rewrite'             => false,
        'query_var'           => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_nav_menus'   => false,
        'show_in_admin_bar'   => false,
        'show_in_rest'        => false,
        'delete_with_user'    => false,
        'menu_icon'           => 'dashicons-clipboard',
        'menu_position'       => 26,
        'supports'            => array( 'title' ),
        'map_meta_cap'        => false,
        'capabilities'        => array(
            'edit_post'              => DP_NPREG_CAP,
            'read_post'              => DP_NPREG_CAP,
            'delete_post'            => DP_NPREG_DELETE_CAP,
            'edit_posts'             => DP_NPREG_CAP,
            'edit_others_posts'      => DP_NPREG_CAP,
            'delete_posts'           => DP_NPREG_DELETE_CAP,
            'delete_others_posts'    => DP_NPREG_DELETE_CAP,
            'publish_posts'          => DP_NPREG_CAP,
            'read_private_posts'     => DP_NPREG_CAP,
            'edit_published_posts'   => DP_NPREG_CAP,
            'delete_published_posts' => DP_NPREG_DELETE_CAP,
            'delete_private_posts'   => DP_NPREG_DELETE_CAP,
            'edit_private_posts'     => DP_NPREG_CAP,
            'create_posts'           => 'do_not_allow',
        ),
    ) );
}
add_action( 'init', 'dp_npreg_register_post_type' );

/* ------------------------------------------------------------------ who can open them */

/**
 * Every administrator keeps access: anyone who can manage the site can open registrations,
 * and only they can delete one. The branch role is never given the delete capability.
 */
function dp_npreg_grant_admins( $allcaps ) {
    if ( ! empty( $allcaps['manage_options'] ) ) {
        $allcaps[ DP_NPREG_CAP ]        = true;
        $allcaps[ DP_NPREG_DELETE_CAP ] = true;
    } else {
        unset( $allcaps[ DP_NPREG_DELETE_CAP ] );
    }
    return $allcaps;
}
add_filter( 'user_has_cap', 'dp_npreg_grant_admins' );

/**
 * The branch login's role: it can sign in (read), open NHS registrations and mark them as
 * set up. It cannot delete them. Nothing else: no pages, posts, media, plugins, settings or
 * other users.
 */
function dp_npreg_add_role() {
    if ( ! get_role( DP_NPREG_ROLE ) ) {
        add_role( DP_NPREG_ROLE, 'Branch: NHS registrations only', array(
            'read'       => true,
            DP_NPREG_CAP => true,
        ) );
    }
}
add_action( 'init', 'dp_npreg_add_role' );

/** True for the branch login: it can open registrations but cannot edit the site's content. */
function dp_npreg_is_branch_user() {
    return is_user_logged_in() && current_user_can( DP_NPREG_CAP ) && ! current_user_can( 'edit_posts' );
}

/** The branch login lands on NHS registrations, not on the dashboard. */
function dp_npreg_branch_landing() {
    global $pagenow;
    if ( 'index.php' === $pagenow && dp_npreg_is_branch_user() ) {
        wp_safe_redirect( admin_url( 'edit.php?post_type=' . DP_NPREG_POST_TYPE ) );
        exit;
    }
}
add_action( 'admin_init', 'dp_npreg_branch_landing' );

/**
 * After signing in, the branch login goes to NHS registrations. Without this, WordPress
 * sends a login that cannot edit posts to its Profile page. A link to a particular
 * registration (as in the alert email) is kept as it is.
 */
function dp_npreg_login_redirect( $redirect_to, $requested, $user ) {
    if ( ! ( $user instanceof WP_User ) || ! $user->has_cap( DP_NPREG_CAP ) || $user->has_cap( 'edit_posts' ) ) {
        return $redirect_to;
    }
    if ( '' === (string) $requested || in_array( $redirect_to, array( 'wp-admin/', admin_url(), admin_url( 'profile.php' ) ), true ) ) {
        return admin_url( 'edit.php?post_type=' . DP_NPREG_POST_TYPE );
    }
    return $redirect_to;
}
add_filter( 'login_redirect', 'dp_npreg_login_redirect', 10, 3 );

/**
 * A short help page under NHS registrations. It also keeps the list reachable for the
 * branch login: with "Add New" switched off the menu would hold one item, WordPress then
 * drops that submenu, and a login that cannot edit ordinary posts is refused the list page.
 */
function dp_npreg_help_menu() {
    add_submenu_page( 'edit.php?post_type=' . DP_NPREG_POST_TYPE, 'How NHS registrations work', 'How this works', DP_NPREG_CAP, 'dp-npreg-help', 'dp_npreg_help_page' );
}
add_action( 'admin_menu', 'dp_npreg_help_menu' );

function dp_npreg_help_page() {
    echo '<div class="wrap"><h1>How NHS registrations work</h1>';
    echo '<p>When someone fills in the NHS registration form on the website, it appears under All NHS registrations and an email tells the pharmacy inbox that one is waiting. The email never contains their answers.</p>';
    echo '<ol>';
    echo '<li>Open the registration to read their answers.</li>';
    echo '<li>Set them up on the PMR, as you would for anyone registering in person.</li>';
    echo '<li>Press "Mark as set up". The list then shows who set them up and when.</li>';
    echo '</ol>';
    echo '<p>Registrations are kept for ' . esc_html( dp_npreg_keep_label() ) . ', then reviewed by an administrator and deleted. Only administrators can delete a registration.</p>';
    echo '<p>When a registration reaches ' . esc_html( dp_npreg_keep_label() ) . ', its Status shows "Due for deletion". An administrator can press "Hold" on it to keep it off the due list while it is still needed.</p>';
    echo '</div>';
}

/** Keeps one registration as a private post. Returns its ID, or 0 if it could not be saved. */
function dp_npreg_store( array $values, $ref = '', $consent = '' ) {
    $title = ( '' === $values['name'] ? 'NHS registration' : $values['name'] ) . ' — ' . wp_date( 'j M Y' );
    $id    = wp_insert_post( array(
        'post_type'    => DP_NPREG_POST_TYPE,
        'post_status'  => 'private',
        'post_title'   => $title,
        'post_content' => '',
    ), true );
    if ( is_wp_error( $id ) || ! $id ) {
        return 0;
    }
    foreach ( array_keys( dp_npreg_fields() ) as $field ) {
        update_post_meta( $id, '_dp_npreg_' . $field, $values[ $field ] ?? '' );
    }
    // This is separate from the answers and must never be included in an alert.
    at_nomination_capture( $id, $ref, $consent );
    return (int) $id;
}

/* ------------------------------------------------------------------ the alert */

function dp_npreg_alert_subject() {
    return '[' . dp_pharmacy_name() . '] New NHS registration form: log in to read it';
}

/** A short alert. Deliberately carries none of the answers, not even the name. */
function dp_npreg_alert_body( $post_id ) {
    $lines = array(
        'A new NHS prescription registration form is waiting on the ' . dp_pharmacy_name() . ' website.',
        '',
        'For privacy, the answers are not in this email. Log in to WordPress and open NHS registrations to read it:',
        admin_url( 'post.php?post=' . (int) $post_id . '&action=edit' ),
        '',
        'Once you have set them up on the PMR, open the registration and press "Mark as set up". The website copy is kept for ' . dp_npreg_keep_label() . ', then reviewed by an administrator and deleted.',
        '',
        'Received ' . wp_date( 'j F Y, H:i' ) . '.',
    );
    return implode( "\n", $lines );
}

function dp_npreg_send_alert( $post_id ) {
    $to = dp_option( 'pharmacy_email', 'info@dentonpharmacy.co.uk' );
    if ( ! is_email( $to ) ) {
        error_log( 'denton-pharmacy: pharmacy_email is not a valid address; NHS registration ' . (int) $post_id . ' was stored but no alert was sent.' );
        return false;
    }
    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'From: ' . dp_pharmacy_name() . ' <wordpress@' . wp_parse_url( home_url(), PHP_URL_HOST ) . '>',
    );
    return wp_mail( $to, dp_npreg_alert_subject(), dp_npreg_alert_body( $post_id ), $headers );
}

/* ------------------------------------------------------------------ the review (only an administrator deletes) */

/** Who put a registration on hold and when: array( 'by' => name, 'user' => ID, 'at' => timestamp ), or null. */
function dp_npreg_hold_record( $post_id ) {
    $at = (int) get_post_meta( $post_id, '_dp_npreg_hold__at', true );
    if ( ! $at ) {
        return null;
    }
    return array(
        'by'   => (string) get_post_meta( $post_id, '_dp_npreg_hold__by_name', true ),
        'user' => (int) get_post_meta( $post_id, '_dp_npreg_hold__by_user', true ),
        'at'   => $at,
    );
}

/** True once a registration is DP_NPREG_KEEP_YEARS years old (exactly then included) and not on hold. */
function dp_npreg_is_due( $post ) {
    $post = get_post( $post );
    if ( ! $post || DP_NPREG_POST_TYPE !== $post->post_type || dp_npreg_hold_record( $post->ID ) ) {
        return false;
    }
    return (string) $post->post_date_gmt <= dp_npreg_due_cutoff();
}

/**
 * Puts a registration on hold ($hold true) or removes the hold ($hold false). Administrators
 * only (they alone can delete), with a nonce for this registration, and only a registration.
 * Returns true if the registration is now in the state asked for.
 */
function dp_npreg_set_hold( $post_id, $hold, $nonce ) {
    $post_id = (int) $post_id;
    if ( ! $post_id || ! wp_verify_nonce( (string) $nonce, DP_NPREG_HOLD_ACTION . '_' . $post_id ) ) {
        return false;
    }
    $post = get_post( $post_id );
    if ( ! $post || DP_NPREG_POST_TYPE !== $post->post_type || ! current_user_can( 'delete_post', $post_id ) ) {
        return false;
    }
    if ( ! $hold ) {
        delete_post_meta( $post_id, '_dp_npreg_hold__at' );
        delete_post_meta( $post_id, '_dp_npreg_hold__by_user' );
        delete_post_meta( $post_id, '_dp_npreg_hold__by_name' );
        return true;
    }
    if ( dp_npreg_hold_record( $post_id ) ) {
        return true;
    }
    $user = wp_get_current_user();
    update_post_meta( $post_id, '_dp_npreg_hold__by_user', (int) $user->ID );
    update_post_meta( $post_id, '_dp_npreg_hold__by_name', (string) $user->display_name );
    update_post_meta( $post_id, '_dp_npreg_hold__at', time() );
    return true;
}

/** admin-post.php handler for the "Hold" and "Remove hold" buttons. */
function dp_npreg_hold_handler() {
    $post_id = isset( $_POST['dp_npreg_post'] ) ? (int) $_POST['dp_npreg_post'] : 0;
    $nonce   = isset( $_POST['dp_npreg_hold_nonce'] ) ? (string) $_POST['dp_npreg_hold_nonce'] : '';
    $hold    = isset( $_POST['dp_npreg_hold'] ) && 'release' !== $_POST['dp_npreg_hold'];
    if ( ! dp_npreg_set_hold( $post_id, $hold, $nonce ) ) {
        wp_die( 'Sorry, the hold on this registration could not be changed. Only administrators can do this. Please go back, refresh the page and try again.', 'Hold not changed', array( 'response' => 403, 'back_link' => true ) );
    }
    wp_safe_redirect( admin_url( 'post.php?post=' . $post_id . '&action=edit' ) );
    exit;
}
add_action( 'admin_post_' . DP_NPREG_HOLD_ACTION, 'dp_npreg_hold_handler' );

/**
 * PR 465 scheduled a daily task that deleted registrations at 2 years. Nothing is attached to
 * it any more; this removes the leftover event from the schedule.
 */
function dp_npreg_unschedule_purge() {
    if ( wp_next_scheduled( DP_NPREG_PURGE_HOOK ) ) {
        wp_clear_scheduled_hook( DP_NPREG_PURGE_HOOK );
    }
}
add_action( 'init', 'dp_npreg_unschedule_purge' );
add_action( 'switch_theme', 'dp_npreg_unschedule_purge' );

/** Administrators only: the list can show just the registrations due for deletion. */
function dp_npreg_due_view_requested() {
    return isset( $_GET[ DP_NPREG_DUE_VIEW ] ) && '1' === (string) $_GET[ DP_NPREG_DUE_VIEW ] && current_user_can( DP_NPREG_DELETE_CAP );
}

/** The query arguments that pick out due registrations (same rule as dp_npreg_is_due). */
function dp_npreg_due_query_args() {
    return array(
        'date_query' => array( array( 'before' => dp_npreg_due_cutoff(), 'column' => 'post_date_gmt', 'inclusive' => true ) ),
        'meta_query' => array( array( 'key' => '_dp_npreg_hold__at', 'compare' => 'NOT EXISTS' ) ),
    );
}

function dp_npreg_due_view_query( $query ) {
    if ( ! is_admin() || ! $query->is_main_query() || DP_NPREG_POST_TYPE !== $query->get( 'post_type' ) || ! dp_npreg_due_view_requested() ) {
        return;
    }
    foreach ( dp_npreg_due_query_args() as $key => $value ) {
        $query->set( $key, $value );
    }
}
add_action( 'pre_get_posts', 'dp_npreg_due_view_query' );

/** How many registrations are due (not counting the bin). */
function dp_npreg_due_count() {
    $ids = get_posts( array_merge( array(
        'post_type'        => DP_NPREG_POST_TYPE,
        'post_status'      => 'any',
        'fields'           => 'ids',
        'posts_per_page'   => -1,
        'no_found_rows'    => true,
        'suppress_filters' => true,
    ), dp_npreg_due_query_args() ) );
    return count( $ids );
}

/** Adds "Due for deletion (n)" to the links above the list, for administrators. */
function dp_npreg_views( $views ) {
    if ( ! current_user_can( DP_NPREG_DELETE_CAP ) ) {
        return $views;
    }
    $url   = admin_url( 'edit.php?post_type=' . DP_NPREG_POST_TYPE . '&' . DP_NPREG_DUE_VIEW . '=1' );
    $class = dp_npreg_due_view_requested() ? ' class="current" aria-current="page"' : '';
    if ( $class && isset( $views['all'] ) ) {
        $views['all'] = str_replace( array( ' class="current"', ' aria-current="page"' ), '', $views['all'] );
    }
    $views[ DP_NPREG_DUE_VIEW ] = '<a href="' . esc_url( $url ) . '"' . $class . '>Due for deletion <span class="count">(' . (int) dp_npreg_due_count() . ')</span></a>';
    return $views;
}
add_filter( 'views_edit-' . DP_NPREG_POST_TYPE, 'dp_npreg_views' );

/* ------------------------------------------------------------------ deleting one (administrators only) */

/** The link that deletes one registration for good (WordPress asks for no bin step). */
function dp_npreg_delete_link( $post_id ) {
    return get_delete_post_link( $post_id, '', true );
}

function dp_npreg_delete_confirm() {
    return "return confirm('Delete this registration now? This cannot be undone.');";
}

/** In the list: no Quick Edit, no bin; one "Delete now" link, for administrators only. */
function dp_npreg_row_actions( $actions, $post ) {
    if ( ! $post || DP_NPREG_POST_TYPE !== $post->post_type ) {
        return $actions;
    }
    unset( $actions['trash'], $actions['inline hide-if-no-js'], $actions['view'], $actions['delete'] );
    if ( current_user_can( 'delete_post', $post->ID ) ) {
        $actions['delete'] = '<a href="' . esc_url( dp_npreg_delete_link( $post->ID ) ) . '" class="submitdelete" onclick="' . esc_attr( dp_npreg_delete_confirm() ) . '">Delete now</a>';
    }
    return $actions;
}
add_filter( 'post_row_actions', 'dp_npreg_row_actions', 10, 2 );

/** Bulk actions: never "Move to Trash" or bulk edit; "Delete now" for administrators only. */
function dp_npreg_bulk_actions( $actions ) {
    unset( $actions['trash'], $actions['edit'], $actions['delete'] );
    if ( current_user_can( DP_NPREG_DELETE_CAP ) ) {
        $actions['delete'] = 'Delete now';
    }
    return $actions;
}
add_filter( 'bulk_actions-edit-' . DP_NPREG_POST_TYPE, 'dp_npreg_bulk_actions' );

/**
 * Anything that would send a registration to the bin deletes it for good instead, but only
 * for a signed-in administrator (someone allowed to delete). Anyone else, and anything
 * running with nobody signed in, is refused, so no automatic task can remove one this way.
 */
function dp_npreg_never_bin( $check, $post ) {
    if ( null === $check && $post && DP_NPREG_POST_TYPE === $post->post_type ) {
        if ( ! is_user_logged_in() || ! current_user_can( 'delete_post', $post->ID ) ) {
            return false;
        }
        return (bool) wp_delete_post( $post->ID, true );
    }
    return $check;
}
add_filter( 'pre_trash_post', 'dp_npreg_never_bin', 10, 2 );

/**
 * WordPress empties its bin every day (anything binned more than 30 days ago). A registration
 * left in the bin from before is not deleted that way: an administrator restores or deletes it.
 */
function dp_npreg_keep_from_bin_clearout( $check, $post ) {
    if ( null === $check && $post && DP_NPREG_POST_TYPE === $post->post_type && function_exists( 'doing_action' ) && doing_action( 'wp_scheduled_delete' ) ) {
        return false;
    }
    return $check;
}
add_filter( 'pre_delete_post', 'dp_npreg_keep_from_bin_clearout', 10, 2 );

/** A registration restored from the bin goes back to private (WordPress would make it a draft). */
function dp_npreg_untrash_status( $new_status, $post_id, $previous_status ) {
    $post = get_post( $post_id );
    if ( $post && DP_NPREG_POST_TYPE === $post->post_type ) {
        return 'private';
    }
    return $new_status;
}
add_filter( 'wp_untrash_post_status', 'dp_npreg_untrash_status', 10, 3 );

/**
 * Quick Edit and the edit screen can change a record's status (to the bin) or title without
 * going through pre_trash_post. Anyone who cannot delete a registration keeps its stored
 * status, title, text and slug, so the record stays as it arrived until an administrator deletes it.
 */
function dp_npreg_lock_record( $data, $postarr ) {
    if ( empty( $data['post_type'] ) || DP_NPREG_POST_TYPE !== $data['post_type'] || empty( $postarr['ID'] ) || ! is_user_logged_in() ) {
        return $data;
    }
    if ( current_user_can( 'delete_post', (int) $postarr['ID'] ) ) {
        return $data;
    }
    $stored = get_post( (int) $postarr['ID'] );
    if ( ! $stored ) {
        return $data;
    }
    // Every stored field stays as it was (status, title, text, slug, dates, author and the rest).
    foreach ( array_keys( $data ) as $field ) {
        if ( 'post_modified' === $field || 'post_modified_gmt' === $field ) {
            continue;
        }
        if ( isset( $stored->$field ) ) {
            $data[ $field ] = function_exists( 'wp_slash' ) ? wp_slash( $stored->$field ) : $stored->$field;
            if ( 'post_name' === $field ) {
                // WordPress adds this to the stored slug before a refused bin request reaches us.
                $data[ $field ] = preg_replace( '/__trashed$/', '', (string) $data[ $field ] );
            }
        }
    }
    return $data;
}
add_filter( 'wp_insert_post_data', 'dp_npreg_lock_record', 10, 2 );

/* ------------------------------------------------------------------ marking one as set up */

/** Who set a registration up and when: array( 'by' => name, 'user' => ID, 'at' => timestamp ), or null if not yet. */
function dp_npreg_setup_record( $post_id ) {
    $at = (int) get_post_meta( $post_id, '_dp_npreg_setup__at', true );
    if ( ! $at ) {
        return null;
    }
    return array(
        'by'   => (string) get_post_meta( $post_id, '_dp_npreg_setup__by_name', true ),
        'user' => (int) get_post_meta( $post_id, '_dp_npreg_setup__by_user', true ),
        'at'   => $at,
    );
}

/** "Set up by Jo Smith on 3 March 2027, 14:05" */
function dp_npreg_setup_text( array $record ) {
    return 'Set up by ' . ( '' === $record['by'] ? 'a staff member' : $record['by'] ) . ' on ' . wp_date( 'j F Y, H:i', $record['at'] );
}

/**
 * Records that a registration has been set up. Checks the nonce and that the signed-in user
 * can open registrations, and that the ID really is a registration. The first record stands.
 * Returns true if the registration is (now) marked as set up.
 */
function dp_npreg_mark_setup( $post_id, $nonce, $outcome = 'unknown' ) {
    $post_id = (int) $post_id;
    if ( ! $post_id || ! wp_verify_nonce( (string) $nonce, DP_NPREG_SETUP_ACTION . '_' . $post_id ) ) {
        return false;
    }
    $post = get_post( $post_id );
    if ( ! $post || DP_NPREG_POST_TYPE !== $post->post_type || 'private' !== $post->post_status || ! current_user_can( 'edit_post', $post_id ) ) {
        return false;
    }
    if ( dp_npreg_setup_record( $post_id ) ) {
        return true;
    }
    $user = wp_get_current_user();
    update_post_meta( $post_id, '_dp_npreg_setup__by_user', (int) $user->ID );
    update_post_meta( $post_id, '_dp_npreg_setup__by_name', (string) $user->display_name );
    update_post_meta( $post_id, '_dp_npreg_setup__at', time() );
    if ( ! dp_npreg_setup_record( $post_id ) ) {
        return false;
    }
    // Setup alone is not evidence of a new nomination. Replays keep the first result.
    at_nomination_confirm( $post_id, $outcome );
    return true;
}

/** admin-post.php handler for the "Mark as set up" button. */
function dp_npreg_mark_setup_handler() {
    $post_id = isset( $_POST['dp_npreg_post'] ) ? (int) $_POST['dp_npreg_post'] : 0;
    $nonce   = isset( $_POST['dp_npreg_setup_nonce'] ) ? (string) $_POST['dp_npreg_setup_nonce'] : '';
    $outcome = is_string( $_POST['at_outcome'] ?? null ) ? $_POST['at_outcome'] : 'unknown';
    if ( ! dp_npreg_mark_setup( $post_id, $nonce, $outcome ) ) {
        wp_die( 'Sorry, this registration could not be marked as set up. Please go back, refresh the page and try again.', 'Not marked as set up', array( 'response' => 403, 'back_link' => true ) );
    }
    wp_safe_redirect( admin_url( 'post.php?post=' . $post_id . '&action=edit' ) );
    exit;
}
add_action( 'admin_post_' . DP_NPREG_SETUP_ACTION, 'dp_npreg_mark_setup_handler' );

/**
 * The form the "Mark as set up" button submits. It is printed at the foot of the page because
 * the meta box sits inside WordPress's own edit form, and a form inside a form is ignored.
 */
function dp_npreg_setup_form() {
    $screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
    $post   = isset( $GLOBALS['post'] ) ? $GLOBALS['post'] : null;
    if ( ! $screen || DP_NPREG_POST_TYPE !== $screen->post_type || 'post' !== $screen->base || ! $post || DP_NPREG_POST_TYPE !== $post->post_type ) {
        return;
    }
    if ( ! dp_npreg_setup_record( $post->ID ) && current_user_can( 'edit_post', $post->ID ) ) {
        echo '<form id="dp-npreg-setup-form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="display:none">'
            . '<input type="hidden" name="action" value="' . esc_attr( DP_NPREG_SETUP_ACTION ) . '">'
            . '<input type="hidden" name="dp_npreg_post" value="' . (int) $post->ID . '">'
            . '<input type="hidden" name="dp_npreg_setup_nonce" value="' . esc_attr( wp_create_nonce( DP_NPREG_SETUP_ACTION . '_' . $post->ID ) ) . '">'
            . '</form>';
    }
    // The "Hold" or "Remove hold" button, administrators only.
    if ( current_user_can( 'delete_post', $post->ID ) ) {
        echo '<form id="dp-npreg-hold-form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="display:none">'
            . '<input type="hidden" name="action" value="' . esc_attr( DP_NPREG_HOLD_ACTION ) . '">'
            . '<input type="hidden" name="dp_npreg_post" value="' . (int) $post->ID . '">'
            . '<input type="hidden" name="dp_npreg_hold" value="' . ( dp_npreg_hold_record( $post->ID ) ? 'release' : 'hold' ) . '">'
            . '<input type="hidden" name="dp_npreg_hold_nonce" value="' . esc_attr( wp_create_nonce( DP_NPREG_HOLD_ACTION . '_' . $post->ID ) ) . '">'
            . '</form>';
    }
}
add_action( 'admin_footer', 'dp_npreg_setup_form' );

/* ------------------------------------------------------------------ the form handler */

function dp_npreg_rate_ok() {
    $ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? (string) $_SERVER['REMOTE_ADDR'] : '';
    $key = 'dp_npreg_rate_' . substr( wp_hash( $ip ), 0, 20 );
    $hits = (int) get_transient( $key );
    if ( $hits >= DP_NPREG_MAX_PER_HOUR ) {
        return false;
    }
    set_transient( $key, $hits + 1, HOUR_IN_SECONDS );
    return true;
}

/**
 * admin-ajax.php handler for the registration form. Replies in JSON for
 * assets/js/nhs-prescriptions-register.js.
 */
function dp_npreg_form_handler() {
    if ( ! isset( $_POST['dp_npreg_nonce'] ) || ! wp_verify_nonce( $_POST['dp_npreg_nonce'], 'dp_npreg_form_nonce' ) ) {
        wp_send_json_error( array( 'message' => 'Security check failed. Please refresh the page and try again.' ) );
    }

    if ( ! empty( $_POST['npreg_website'] ) ) {
        wp_send_json_error( array( 'message' => 'Spam detected.' ) );
    }

    $checked = dp_npreg_validate( $_POST );
    if ( '' !== $checked['error'] ) {
        wp_send_json_error( array( 'message' => $checked['error'] ) );
    }

    if ( ! dp_npreg_rate_ok() ) {
        wp_send_json_error( array( 'message' => 'We have had a lot of registrations from your connection. Please call us on ' . dp_phone() . ' instead.' ) );
    }

    $ref     = is_string( $_POST['at_ref'] ?? null ) ? $_POST['at_ref'] : '';
    $consent = is_string( $_POST['at_measure'] ?? null ) ? $_POST['at_measure'] : '';
    $post_id = dp_npreg_store( $checked['values'], $ref, $consent );
    if ( ! $post_id ) {
        wp_send_json_error( array( 'message' => 'Sorry, there was an error sending your registration. Please call us on ' . dp_phone() . ' instead.' ) );
    }

    dp_npreg_send_alert( $post_id );

    wp_send_json_success( array(
        'message' => 'Thank you for registering with ' . dp_pharmacy_name() . '. We will be in touch within 1 working day to confirm your registration.',
    ) );
}
add_action( 'wp_ajax_dp_npreg_form', 'dp_npreg_form_handler' );
add_action( 'wp_ajax_nopriv_dp_npreg_form', 'dp_npreg_form_handler' );

/* ------------------------------------------------------------------ wp-admin */

function dp_npreg_meta_box() {
    add_meta_box( 'dp-npreg-answers', 'What they told us', 'dp_npreg_meta_box_html', DP_NPREG_POST_TYPE, 'normal', 'high' );
    // Nothing on a registration is meant to be changed, so no Publish or Update box (and no "Move to Trash").
    remove_meta_box( 'submitdiv', DP_NPREG_POST_TYPE, 'side' );
}
add_action( 'add_meta_boxes', 'dp_npreg_meta_box' );

function dp_npreg_review_date( $post ) {
    $arrived = strtotime( get_post_field( 'post_date_gmt', $post ) . ' UTC' );
    return wp_date( 'j F Y', dp_npreg_review_due( $arrived ) );
}

/** "On hold (Jo Smith, 3 Mar 2029, 14:05)" */
function dp_npreg_hold_text( array $record ) {
    return 'On hold (' . ( '' === $record['by'] ? 'an administrator' : $record['by'] ) . ', ' . wp_date( 'j M Y, H:i', $record['at'] ) . ')';
}

function dp_npreg_meta_box_html( $post ) {
    $hold = dp_npreg_hold_record( $post->ID );
    echo '<p>Review due on ' . esc_html( dp_npreg_review_date( $post ) ) . '. An administrator then reviews this copy and deletes it.</p>';
    if ( dp_npreg_is_due( $post ) ) {
        echo '<p><strong>Due for deletion.</strong></p>';
    }
    if ( $hold ) {
        echo '<p><strong>' . esc_html( dp_npreg_hold_text( $hold ) ) . '.</strong> It stays off the due list until an administrator removes the hold.</p>';
    }
    echo '<table class="widefat striped"><tbody>';
    foreach ( dp_npreg_fields() as $field => $label ) {
        $value = (string) get_post_meta( $post->ID, '_dp_npreg_' . $field, true );
        if ( '' === $value ) {
            continue;
        }
        echo '<tr><th scope="row" style="width:38%">' . esc_html( $label ) . '</th><td>' . nl2br( esc_html( $value ) ) . '</td></tr>';
    }
    echo '</tbody></table>';
    $record = dp_npreg_setup_record( $post->ID );
    if ( $record ) {
        echo '<p style="margin-top:1.5em"><strong>' . esc_html( dp_npreg_setup_text( $record ) ) . '.</strong></p>';
    } elseif ( current_user_can( 'edit_post', $post->ID ) ) {
        at_nomination_selector( $post->ID, 'dp-npreg-setup-form' );
        echo '<p style="margin-top:1.5em">Once you have set them up on the PMR, press the button. '
            . '<button type="submit" form="dp-npreg-setup-form" class="button button-primary">Mark as set up</button></p>';
    }
    if ( current_user_can( 'edit_post', $post->ID ) ) {
        at_nomination_correction( $post->ID );
    }
    if ( current_user_can( 'delete_post', $post->ID ) ) {
        echo '<p style="margin-top:1.5em">Administrators only: '
            . '<button type="submit" form="dp-npreg-hold-form" class="button">' . ( $hold ? 'Remove hold' : 'Hold' ) . '</button> '
            . '<a class="button button-link-delete" href="' . esc_url( dp_npreg_delete_link( $post->ID ) ) . '" onclick="' . esc_attr( dp_npreg_delete_confirm() ) . '">Delete this registration now</a></p>';
    }
}

function dp_npreg_columns( $columns ) {
    return array(
        'cb'              => isset( $columns['cb'] ) ? $columns['cb'] : '',
        'title'           => 'NHS registration',
        'dp_npreg_status' => 'Status',
        'dp_npreg_how'    => 'Collection or delivery',
        'dp_npreg_review' => 'Review due on',
        'date'            => isset( $columns['date'] ) ? $columns['date'] : 'Date',
    );
}
add_filter( 'manage_' . DP_NPREG_POST_TYPE . '_posts_columns', 'dp_npreg_columns' );

function dp_npreg_column( $column, $post_id ) {
    if ( 'dp_npreg_status' === $column ) {
        $record = dp_npreg_setup_record( $post_id );
        echo esc_html( $record ? 'Set up (' . ( '' === $record['by'] ? 'a staff member' : $record['by'] ) . ', ' . wp_date( 'j M Y, H:i', $record['at'] ) . ')' : 'New' );
        $hold = dp_npreg_hold_record( $post_id );
        if ( $hold ) {
            echo '<br>' . esc_html( dp_npreg_hold_text( $hold ) );
        } elseif ( dp_npreg_is_due( $post_id ) ) {
            echo '<br><strong>Due for deletion</strong>';
        }
    } elseif ( 'dp_npreg_how' === $column ) {
        echo esc_html( (string) get_post_meta( $post_id, '_dp_npreg_collection', true ) );
    } elseif ( 'dp_npreg_review' === $column ) {
        echo esc_html( dp_npreg_review_date( get_post( $post_id ) ) );
    }
}
add_action( 'manage_' . DP_NPREG_POST_TYPE . '_posts_custom_column', 'dp_npreg_column', 10, 2 );
