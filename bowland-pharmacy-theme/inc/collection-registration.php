<?php
/**
 * Collection requests share the private registrations queue, access checks,
 * setup audit and review process. They never enter the NHS nomination handler.
 *
 * @package Bowland_Pharmacy
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

const BP_COLLECT_LOGO = 'https://bowlandpharmacy.co.uk/wp-content/uploads/2026/04/Untitled-design-2026-04-14T123803.204.png';
const BP_COLLECT_TITLE = '24/7 collection request';
const BP_COLLECT_MOBILE_PERMISSION = 'If we send collection codes by text, ticking the box below gives us permission to use this number.';
const BP_COLLECT_CONFIRMATION = 'I am registering for myself. I can use the touchscreen and would like to collect suitable prescriptions from the machine. I can receive private texts on this number.';

const BP_COLLECT_EXCLUSIONS = 'I confirm that my prescription has no controlled drugs or items that need to be kept in a fridge. I understand that I cannot use the RoboWall for this prescription if it includes either.';
const BP_COLLECT_GUIDANCE = 'The RoboWall is not refrigerated. If you are unsure, ask the pharmacy team before registering.';

/**
 * Publishing only makes the static preview visible. Keep the server setting
 * absent until NPA confirmation, successful Titan testing and explicit release.
 * Never read a request, cookie or WordPress option to switch registration on.
 */
function bp_collect_page_id() {
    if ( ! defined( 'BOWLAND_ROBOWALL_REGISTRATION_OPEN' ) || true !== BOWLAND_ROBOWALL_REGISTRATION_OPEN ) {
        return 0;
    }
    $page = get_page_by_path( 'collect', OBJECT, array( 'page' ) );
    if ( ! $page || 'publish' !== $page->post_status || '' !== $page->post_password
        || 'page-templates/page-collect.php' !== get_page_template_slug( $page )
        || 'https://bowlandpharmacy.co.uk/collect/' !== home_url( '/collect/' ) ) {
        return 0;
    }
    return (int) $page->ID;
}

function bp_collect_fields() {
    return array(
        'first_name'   => 'First name',
        'last_name'    => 'Last name',
        'dob'          => 'Date of birth',
        'postcode'     => 'UK postcode',
        'mobile'       => 'Mobile number to verify against the PMR',
        'confirmation' => 'Request confirmed by the patient',
        'exclusions'   => 'Prescription exclusions confirmed by the patient',
    );
}

/** Allow only this form's fields. Do not accept an NHS instruction or free text. */
function bp_collect_validate( array $post ) {
    $values = array();
    $errors = array();
    foreach ( bp_collect_fields() as $key => $label ) {
        $raw = $post[ 'collect_' . $key ] ?? '';
        $values[ $key ] = is_string( $raw ) ? trim( wp_unslash( $raw ) ) : '';
    }
    foreach ( array( 'first_name', 'last_name' ) as $key ) {
        if ( ! preg_match( "/^(?=.*\p{L})[\p{L}\p{M} '’ʼ.\-]{1,80}$/uD", $values[ $key ] ) ) {
            $errors[ $key ] = 'Enter your ' . ( 'first_name' === $key ? 'first' : 'last' ) . ' name as it appears on your prescription.';
        }
    }
    $dob = $values['dob'];
    if ( ! preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/D', $dob, $parts )
        || ! checkdate( (int) $parts[2], (int) $parts[3], (int) $parts[1] )
        || $dob < '1900-01-01' || $dob > wp_date( 'Y-m-d' ) ) {
        $errors['dob'] = 'Enter a valid date of birth that is not in the future.';
    } else {
        $values['dob'] = $parts[3] . '/' . $parts[2] . '/' . $parts[1];
    }
    $postcode = strtoupper( str_replace( ' ', '', $values['postcode'] ) );
    if ( ! preg_match( '/^(GIR0AA|[A-PR-UWYZ][A-HK-Y]?\d[\dA-Z]?\d[ABD-HJLNP-UW-Z]{2})$/D', $postcode ) ) {
        $errors['postcode'] = 'Enter a UK postcode, for example M23 1JX.';
    }
    $values['postcode'] = substr( $postcode, 0, -3 ) . ' ' . substr( $postcode, -3 );
    $mobile = preg_replace( '/[ ()\-]/', '', $values['mobile'] );
    $mobile = preg_replace( '/^(?:\+44|0044)0?/', '0', $mobile );
    if ( ! preg_match( '/^07(?:[1-57-9]\d{8}|624\d{6})$/D', $mobile ) ) {
        $errors['mobile'] = 'Enter a UK mobile number, for example 07700 900123.';
    }
    $values['mobile'] = $mobile;
    if ( 'yes' !== $values['confirmation'] ) {
        $errors['confirmation'] = 'Please confirm the statement about using the touchscreen and receiving private texts, or ask at the pharmacy counter.';
    }
    $values['confirmation'] = BP_COLLECT_MOBILE_PERMISSION . "\n" . BP_COLLECT_CONFIRMATION;
    if ( 'yes' !== ( $post['collect_exclusions'] ?? '' ) ) {
        $errors['exclusions'] = 'Please confirm the prescription exclusions. If you are unsure, ask the pharmacy team before registering.';
    }
    // Record the exact statement, never a list of medicines or any caller supplied wording.
    $values['exclusions'] = BP_COLLECT_EXCLUSIONS;
    return compact( 'values', 'errors' );
}

/** A single protected value keeps all the answers together. No patient details in the title or slug. */
function bp_collect_store( array $values ) {
    if ( ! bp_collect_page_id() || is_preview() || BP_COLLECT_EXCLUSIONS !== ( $values['exclusions'] ?? null ) ) {
        return 0;
    }
    $values = array_intersect_key( $values, bp_collect_fields() );
    $id = wp_insert_post( array(
        'post_type'    => BP_NPREG_POST_TYPE,
        'post_status'  => 'private',
        'post_title'   => BP_COLLECT_TITLE,
        'post_content' => '',
    ), true );
    if ( is_wp_error( $id ) || ! $id ) {
        return 0;
    }
    // Create the single setup row now. Later updates can require an exact previous value.
    update_post_meta( $id, '_bp_collect_setup', 'pending' );
    if ( 'pending' !== get_post_meta( $id, '_bp_collect_setup', true ) ) {
        return 0;
    }
    update_post_meta( $id, '_bp_collect_answers', wp_slash( $values ) );
    return $values === get_post_meta( $id, '_bp_collect_answers', true ) ? (int) $id : 0;
}

/** null is an ordinary NHS registration. A failed save must never look like a nomination. */
function bp_collect_answers( $post ) {
    $post = get_post( $post );
    if ( ! $post ) {
        return null;
    }
    $answers = get_post_meta( $post->ID, '_bp_collect_answers', true );
    if ( '' === $answers && BP_COLLECT_TITLE !== $post->post_title ) {
        return null;
    }
    if ( ! is_array( $answers ) || array_diff_key( bp_collect_fields(), $answers ) ) {
        return array();
    }
    foreach ( $answers as $answer ) {
        if ( ! is_string( $answer ) || '' === $answer ) {
            return array();
        }
    }
    return $answers;
}

/** A partial write is still New. Only a complete staff identity and time count. */
function bp_collect_setup_record( $state ) {
    if ( ! is_array( $state ) || ! is_int( $state['user'] ?? null ) || $state['user'] < 1
        || ! is_string( $state['by'] ?? null ) || '' === trim( $state['by'] )
        || ! is_int( $state['at'] ?? null ) || $state['at'] < 1 ) {
        return null;
    }
    return $state;
}

/**
 * Keep one staff identity together. Each update compares the previous state in
 * the database so another staff member cannot replace a completed entry or
 * attach a timestamp to someone else's details. A retry can finish a partial write.
 */
function bp_collect_mark_setup( $post_id, $user ) {
    $key      = '_bp_collect_setup';
    $previous = get_post_meta( $post_id, $key, true );
    if ( bp_collect_setup_record( $previous ) ) {
        return true;
    }
    $identity = array( 'by' => (string) $user->display_name, 'user' => (int) $user->ID );
    if ( $identity['user'] < 1 || '' === trim( $identity['by'] )
        || ( 'pending' !== $previous && ( ! is_array( $previous ) || ! $previous ) ) ) {
        return false;
    }
    update_post_meta( $post_id, $key, wp_slash( $identity ), $previous );
    if ( $identity !== get_post_meta( $post_id, $key, true ) ) {
        return false;
    }
    $complete = $identity + array( 'at' => time() );
    update_post_meta( $post_id, $key, wp_slash( $complete ), $identity );
    return $complete === bp_npreg_setup_record( $post_id );
}

/** No form answers, names, mobile numbers or codes in the alert, including the text alternative. */
function bp_collect_alert( $id ) {
    if ( ! bp_collect_page_id() || is_preview() ) {
        return false;
    }
    require_once __DIR__ . '/email-soft-band.php';

    $to        = 'info@bowlandpharmacy.co.uk';
    $subject   = 'Bowland Pharmacy | New 24/7 collection request';
    $preview   = 'Sign in to WordPress to review the request.';
    $heading   = 'New 24/7 collection request';
    $intro     = 'Sign in to WordPress and open NHS registrations. The patient’s details are only in the private record.';
    $section   = 'What you need to do';
    $check     = 'Match the patient and verify the mobile number before setting up 24/7 collection on the PMR. Do not change the NHS nomination.';
    $finish    = 'If anything is unclear, leave the request open and check with the pharmacist. Once the PMR is updated, select “Mark as set up”.';
    $button    = 'Open private request';
    $url       = admin_url( 'post.php?post=' . (int) $id . '&action=edit' );
    $reason    = 'You got this email because Bowland Pharmacy receives requests for 24/7 collection.';
    $office    = 'AT Health Ltd, registered in England and Wales, company number 14519140. Registered office: Wilmslow Pharmacy, Unit 2 Summerfields Village Centre, Dean Row Road, Wilmslow, SK9 2TA.';
    $body      = bp_email_paragraph( esc_html( $intro ) ) . bp_email_section_heading( $section )
        . bp_email_paragraph( esc_html( $check ) ) . bp_email_paragraph( esc_html( $finish ) )
        . bp_email_button( $button, $url );
    $html      = bp_email_soft_band( $heading, $preview, $body, esc_html( $reason ), array( esc_html( $office ) ) );
    $text      = implode( "\n\n", array( 'Bowland Pharmacy', $heading, $intro, $section, $check, $finish, $button . "\n" . $url, $reason, $office ) );
    $headers   = array( 'Content-Type: text/html; charset=UTF-8', 'From: Bowland Pharmacy <wordpress@bowlandpharmacy.co.uk>' );

    // WordPress can reuse its mailer. Scope the text part to this alert and restore it afterwards.
    $mailer = null;
    $previous = '';
    $set_text = static function ( $instance ) use ( $subject, $text, &$mailer, &$previous ) {
        if ( $instance->Subject === $subject ) {
            $mailer   = $instance;
            $previous = $mailer->AltBody;
            $mailer->AltBody = $text;
        }
    };
    add_action( 'phpmailer_init', $set_text );
    try {
        return wp_mail( $to, $subject, $html, $headers );
    } catch ( Throwable $error ) {
        // The private record is already saved. A transport error must not ask for a second submission.
        return false;
    } finally {
        remove_action( 'phpmailer_init', $set_text );
        if ( $mailer ) {
            $mailer->AltBody = $previous;
        }
    }
}

/** Return field errors, or a short lived receipt with no link to the patient or record. */
function bp_collect_submit( $page_id, array $post ) {
    if ( ! $page_id || bp_collect_page_id() !== $page_id || is_preview()
        || 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' )
        || ! is_string( $post['collect_nonce'] ?? null )
        || ! wp_verify_nonce( $post['collect_nonce'], 'bp_collect_' . $page_id )
        || ! empty( $post['collect_website'] ) ) {
        return array( 'errors' => array( 'form' => 'Please refresh this page and try again, or ask at the pharmacy counter.' ) );
    }
    $checked = bp_collect_validate( $post );
    if ( $checked['errors'] ) {
        return array( 'errors' => $checked['errors'] );
    }
    if ( ! bp_npreg_rate_ok( 'bp_collect_rate_' ) ) {
        return array( 'errors' => array( 'form' => 'We have received several requests from this connection. Please ask at the pharmacy counter.' ) );
    }
    $id = bp_collect_store( $checked['values'] );
    if ( ! $id ) {
        return array( 'errors' => array( 'form' => 'We could not save your request. Please ask at the pharmacy counter.' ) );
    }
    if ( bp_collect_alert( $id ) ) {
        update_post_meta( $id, '_bp_collect_alert', 'accepted' );
    } else {
        error_log( 'Bowland Pharmacy could not send the collection alert. Check the private registrations queue.' );
    }

    // Redirect after POST so a refresh cannot resubmit the form. The receipt only means “saved”.
    $receipt = wp_generate_uuid4();
    set_transient( 'bp_collect_received_' . $receipt, 1, 15 * MINUTE_IN_SECONDS );
    return array( 'receipt' => $receipt );
}

/** Shared by the private record and the branch help screen. */
function bp_collect_staff_steps() {
    echo '<ol>'
        . '<li>Match the name, date of birth and postcode to one existing patient record on the PMR. Check for a previous request or an existing setup.</li>'
        . '<li>Verify the mobile number against the PMR. If any detail differs, including the mobile number, or there is no clear match, leave the request open. Check with the pharmacist and confirm with the patient using contact details already on file or in person. Do not overwrite a number or create a duplicate record.</li>'
        . '<li>Follow D52. Check that the patient agrees to use the machine and can use the touchscreen. Verify the tested notification route against current contact details already on file. If the route is unclear, leave the request open and confirm it with the patient. Do not assume the code will go by text.</li>'
        . '<li>Independently check every prescription before loading. Do not use the RoboWall for any prescription containing a controlled drug or an item that needs refrigeration. The patient’s confirmation does not replace this check. Refer any uncertainty to the pharmacist.</li>'
        . '<li>Record the agreement and notification route in Titan. Only then select “Mark as set up”. This records your action in WordPress. It does not update Titan, release a prescription or send a message.</li>'
        . '</ol>';
}
