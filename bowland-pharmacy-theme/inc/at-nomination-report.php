<?php
/**
 * Internal totals for the three pharmacy adverts. Each website loads one copy.
 * No person identifiers, referrers, click IDs, cookie data or free text in reports.
 */
defined('ABSPATH') || exit;

function at_nomination_config($settings = null) {
    static $config;
    if ($settings !== null && $config === null) {
        $config = $settings;
    }
    return $config;
}

function at_nomination_register($branch, $type, $setup_key) {
    $ads = array(
        'bowland'  => array('r27b', '120249733230700408'),
        'wilmslow' => array('r27w', '120249733230710408'),
        'denton'   => array('r27d', '120249733230740408'),
    );
    if (!isset($ads[$branch]) || at_nomination_config() !== null) {
        return;
    }
    at_nomination_config(array(
        'branch' => $branch, 'type' => $type, 'setup' => $setup_key,
        'at_ref' => $ads[$branch][0], 'ad_id' => $ads[$branch][1],
        'campaign_id' => '120249733230690408',
    ));
    add_action('init', 'at_nomination_start_coverage');
    add_action('rest_api_init', 'at_nomination_routes');
    add_action('admin_post_at_nomination_outcome', 'at_nomination_correct');
    add_action('admin_footer', 'at_nomination_correction_form');
}

function at_nomination_start_coverage() {
    // Only full London days count. Never backfill earlier weeks as zero.
    $key = 'at_nomination_from_' . at_nomination_config()['at_ref'];
    if (get_option($key, false) === false) {
        $day = new DateTimeImmutable('tomorrow', new DateTimeZone('Europe/London'));
        add_option($key, $day->format('Y-m-d'), '', false);
    }
}

// December keeps its original link. Only the calendar suffix changes on later copies.
function at_nomination_month_ref($when) {
    $month = $when->setTimezone(new DateTimeZone('Europe/London'))->format('Ym');
    if ($month < '202612') {
        return '';
    }
    return at_nomination_config()['at_ref'] . ($month === '202612' ? '' : $month);
}

function at_nomination_known_ref($ref) {
    $base = at_nomination_config()['at_ref'];
    if ($ref === $base) {
        return true;
    }
    if (!is_string($ref) || substr($ref, 0, strlen($base)) !== $base) {
        return false;
    }
    $month = substr($ref, strlen($base));
    return preg_match('/^[0-9]{4}(0[1-9]|1[0-2])$/D', $month) && $month >= '202701'
        && $month <= (new DateTimeImmutable('now', new DateTimeZone('Europe/London')))->format('Ym');
}

function at_nomination_capture($post_id, $ref, $consent) {
    $config = at_nomination_config();
    if ('yes' !== $consent || !is_string($ref) || $ref === '' || !$post_id
        || get_post_type($post_id) !== $config['type'] || 'private' !== get_post_status($post_id)) {
        return false;
    }
    // The server checks both the current month and the timestamp of the private save.
    $received = get_post_field('post_date_gmt', $post_id, 'raw');
    $saved = DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', (string) $received, new DateTimeZone('UTC'));
    if (!$saved || $saved->format('Y-m-d H:i:s') !== $received
        || $ref !== at_nomination_month_ref($saved) || $ref !== at_nomination_month_ref(new DateTimeImmutable())) {
        return false;
    }
    // The code is only written with explicit consent to the version 1 wording.
    // The private request already holds its submission time and retention rules.
    if (!add_post_meta($post_id, '_at_nomination_consent_v1', $ref, true)) {
        if (get_post_meta($post_id, '_at_nomination_consent_v1', true) !== $ref) {
            update_option('at_nomination_gap_' . $ref, true, false);
        }
        return false;
    }
    return true;
}

function at_nomination_editable($post_id) {
    $config = at_nomination_config();
    return $post_id && get_post_type($post_id) === $config['type']
        && get_post_status($post_id) === 'private'
        && current_user_can('edit_post', $post_id)
        && at_nomination_known_ref(get_post_meta($post_id, '_at_nomination_consent_v1', true));
}

function at_nomination_choices($allow_new) {
    $choices = array('pending' => 'Awaiting confirmation or unsure');
    if ($allow_new) {
        $choices['verified_new'] = 'First request. This pharmacy was not nominated before and is now active.';
    }
    $choices['already'] = 'This pharmacy was already nominated';
    $choices['duplicate'] = 'Repeat request for the same change';
    $choices['other'] = 'Closed without a confirmed new nomination';
    return $choices;
}

function at_nomination_confirm($post_id, $outcome) {
    // Called only after the existing, nonce checked setup writes its timestamp.
    if (!is_string($outcome) || !at_nomination_editable($post_id)
        || !isset(at_nomination_choices(true)[$outcome])
        || (int) get_post_meta($post_id, at_nomination_config()['setup'], true) <= 0) {
        return false;
    }
    // Never replace a previous decision on a double click or a stale setup.
    return add_post_meta($post_id, '_at_nomination_outcome', $outcome, true);
}

function at_nomination_select_html($form, $choices, $value) {
    echo '<label>Nomination outcome <select name="at_outcome" form="' . esc_attr($form) . '">';
    foreach ($choices as $key => $label) {
        echo '<option value="' . esc_attr($key) . '"' . selected($value, $key, false) . '>'
            . esc_html($label) . '</option>';
    }
    echo '</select></label>';
}

function at_nomination_selector($post_id, $form_id) {
    if (!at_nomination_editable($post_id) || get_post_meta($post_id, '_at_nomination_outcome', true) !== '') {
        return;
    }
    echo '<p>Use only the outcome you know from normal pharmacy work. Count a change once. Leave it pending if you cannot confirm it.</p><p>';
    at_nomination_select_html($form_id, at_nomination_choices(true), 'pending');
    echo '</p>';
}

function at_nomination_correction($post_id) {
    if (!at_nomination_editable($post_id)) {
        return;
    }
    $done = (int) get_post_meta($post_id, at_nomination_config()['setup'], true) > 0;
    $choices = at_nomination_choices($done);
    $choices['withdraw'] = 'Withdraw consent for advert measurement';
    $value = get_post_meta($post_id, '_at_nomination_outcome', true);
    echo '<details' . ($done || $value !== '' ? ' open' : '') . '><summary>Review the outcome or withdraw consent for advert measurement</summary>'
        . '<p>Use only facts confirmed in routine care. Withdrawal removes this request from future advert totals. It does not change the NHS nomination or stop care.</p><p>';
    at_nomination_select_html('at-nomination-correction', $choices, $value ?: 'pending');
    echo ' <button class="button" type="submit" form="at-nomination-correction">Save reporting choice</button></p></details>';
    $GLOBALS['at_nomination_correction_id'] = (int) $post_id;
}

function at_nomination_correction_form() {
    $id = isset($GLOBALS['at_nomination_correction_id']) ? (int) $GLOBALS['at_nomination_correction_id'] : 0;
    if (!$id || !at_nomination_editable($id)) {
        return;
    }
    echo '<form id="at-nomination-correction" method="post" action="' . esc_url(admin_url('admin-post.php')) . '" hidden>'
        . '<input type="hidden" name="action" value="at_nomination_outcome">'
        . '<input type="hidden" name="at_post" value="' . $id . '">';
    wp_nonce_field('at_nomination_outcome_' . $id, 'at_nonce', false);
    echo '</form>';
}

function at_nomination_change($id, $nonce, $outcome) {
    if (!is_string($nonce) || !is_string($outcome) || !wp_verify_nonce($nonce, 'at_nomination_outcome_' . $id)
        || !at_nomination_editable($id)) {
        return false;
    }
    $setup = (int) get_post_meta($id, at_nomination_config()['setup'], true) > 0;
    if ('withdraw' !== $outcome && !isset(at_nomination_choices($setup)[$outcome])) {
        return false;
    }
    $guard = at_nomination_config()['branch'] === 'wilmslow' && function_exists('wph_nomination_trusted_meta');
    if ($guard) {
        wph_nomination_trusted_meta(true);
    }
    try {
        if ('withdraw' === $outcome) {
            delete_post_meta($id, '_at_nomination_consent_v1');
            delete_post_meta($id, '_at_nomination_outcome');
            return get_post_meta($id, '_at_nomination_consent_v1', true) === ''
                && get_post_meta($id, '_at_nomination_outcome', true) === '';
        }
        update_post_meta($id, '_at_nomination_outcome', $outcome);
        return get_post_meta($id, '_at_nomination_outcome', true) === $outcome;
    } finally {
        if ($guard) {
            wph_nomination_trusted_meta(false);
        }
    }
}

function at_nomination_correct() {
    $id = isset($_POST['at_post']) && is_string($_POST['at_post']) ? absint($_POST['at_post']) : 0;
    if (!$id || !at_nomination_change($id, $_POST['at_nonce'] ?? '', $_POST['at_outcome'] ?? '')) {
        wp_die('The reporting choice could not be saved. Refresh the registration and try again.', '', array('response' => 403));
    }
    wp_safe_redirect(admin_url('post.php?post=' . $id . '&action=edit'));
    exit;
}

function at_nomination_routes() {
    register_rest_route('at-health/v1', '/nomination-summary', array(
        'methods' => 'GET',
        'permission_callback' => 'at_nomination_report_allowed',
        'callback' => 'at_nomination_report',
    ));
}

function at_nomination_report_allowed() {
    return current_user_can('manage_options');
}

function at_nomination_totals($from, $today, $rows) {
    $config = at_nomination_config();
    $tz = new DateTimeZone('Europe/London');
    $start = DateTimeImmutable::createFromFormat('!Y-m-d', (string) $from, $tz);
    if (!$start || $start->format('Y-m-d') !== $from || $start > $today->modify('+1 day') || !is_array($rows)) {
        return null;
    }
    $weeks = array();
    for ($d = $start->modify('monday this week'); $start < $today && $d < $today; $d = $d->modify('+7 days')) {
        $monday = $d->format('Y-m-d');
        $weeks[$monday] = array('week_start' => $monday, 'requests' => 0, 'verified_new' => 0,
            'pending' => 0, 'already' => 0, 'duplicate' => 0, 'other' => 0);
    }
    foreach ($rows as $row) {
        $stamp = DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $row['received'], new DateTimeZone('UTC'));
        if (!$stamp || $stamp->format('Y-m-d H:i:s') !== $row['received'] || (int) $row['copies'] !== 1) {
            return null;
        }
        $day = $stamp->setTimezone($tz);
        if ($day < $start || $day >= $today) {
            continue;
        }
        $key = $day->modify('monday this week')->format('Y-m-d');
        $outcome = $row['outcome'] ?: 'pending';
        if (!isset(at_nomination_choices(true)[$outcome])) {
            return null;
        }
        if ($outcome === 'verified_new' && (int) $row['setup'] <= 0) {
            $outcome = 'pending';
        }
        ++$weeks[$key]['requests'];
        ++$weeks[$key][$outcome];
    }
    return array(
        'version' => 1, 'branch' => $config['branch'], 'at_ref' => $config['at_ref'],
        'campaign_id' => $config['campaign_id'], 'ad_id' => $config['ad_id'],
        'as_of' => $today->format('Y-m-d'), 'coverage_start' => $from,
        'coverage_end' => $today->modify('-1 day')->format('Y-m-d'), 'weeks' => array_values($weeks),
    );
}

/** Split crossing weeks at London month boundaries, retaining their original Monday. */
function at_nomination_months($from, $today, $rows) {
    $tz = new DateTimeZone('Europe/London');
    $start = DateTimeImmutable::createFromFormat('!Y-m-d', (string) $from, $tz);
    if (!$start || $start->format('Y-m-d') !== $from || $from < '2026-12-18'
        || $start > $today->modify('+1 day') || !is_array($rows)) {
        return null;
    }
    $by_ref = array();
    foreach ($rows as $row) {
        if (!is_string($row['at_ref'] ?? null) || (int) $row['copies'] !== 1) {
            return null;
        }
        $by_ref[$row['at_ref']][] = $row;
    }
    $months = array();
    for ($month = new DateTimeImmutable('2026-12-01', $tz); $month <= $today; $month = $month->modify('+1 month')) {
        $ref = at_nomination_month_ref($month);
        $first = max($start, $month);
        $end = min($month->modify('+1 month'), $today);
        $weeks = array();
        if ($first < $end) {
            // Receipts outside this code's calendar month never roll into a different copy.
            $part = at_nomination_totals($first->format('Y-m-d'), $end, $by_ref[$ref] ?? array());
            if ($part === null) {
                return null;
            }
            $weeks = $part['weeks'];
        }
        $months[] = array('month' => $month->format('Y-m'), 'at_ref' => $ref, 'weeks' => $weeks);
    }
    $config = at_nomination_config();
    return array(
        'version' => 2, 'branch' => $config['branch'], 'campaign_id' => $config['campaign_id'],
        'as_of' => $today->format('Y-m-d'), 'coverage_start' => $from,
        'coverage_end' => $today->modify('-1 day')->format('Y-m-d'), 'months' => $months,
    );
}

function at_nomination_report($request = null) {
    global $wpdb;
    if (!at_nomination_report_allowed()) {
        return new WP_Error('forbidden', 'Access denied.', array('status' => 403));
    }
    $query = $request ? $request->get_query_params() : array();
    $monthly = isset($query['series']);
    if ($monthly && $query['series'] !== 'months') {
        return new WP_Error('invalid_series', 'Unknown report series.', array('status' => 400));
    }
    $config = at_nomination_config();
    $ref = $config['at_ref'];
    $from = get_option('at_nomination_from_' . $ref);
    $today = new DateTimeImmutable('today', new DateTimeZone('Europe/London'));
    $data = null;
    if (is_string($from) && !get_option('at_nomination_gap_' . $ref)) {
        // Group by the private request in SQL. Never select the applicant's details.
        // A duplicate metadata row is an integrity error, not another conversion.
        $match = $monthly ? 'LIKE' : '=';
        $pattern = $monthly ? $wpdb->esc_like($ref) . '%' : $ref;
        $sql = $wpdb->prepare(
            "SELECT p.post_date_gmt AS received, MAX(c.meta_value) AS at_ref, MAX(o.meta_value) AS outcome,
                    MAX(s.meta_value) AS setup, COUNT(*) AS copies
             FROM {$wpdb->posts} p
             INNER JOIN {$wpdb->postmeta} c ON c.post_id=p.ID AND c.meta_key='_at_nomination_consent_v1'
             LEFT JOIN {$wpdb->postmeta} o ON o.post_id=p.ID AND o.meta_key='_at_nomination_outcome'
             LEFT JOIN {$wpdb->postmeta} s ON s.post_id=p.ID AND s.meta_key=%s
             WHERE p.post_type=%s AND p.post_status='private' AND c.meta_value {$match} %s
             GROUP BY p.ID, p.post_date_gmt", $config['setup'], $config['type'], $pattern
        );
        $rows = $wpdb->get_results($sql, ARRAY_A);
        if (!$wpdb->last_error) {
            $data = $monthly ? at_nomination_months($from, $today, $rows) : at_nomination_totals($from, $today, $rows);
            foreach ($data['months'] ?? array() as $month) {
                if (get_option('at_nomination_gap_' . $month['at_ref'])) {
                    $data = null;
                    break;
                }
            }
        }
    }
    if ($data === null) {
        return new WP_Error('unavailable', 'Totals are unavailable.', array('status' => 503));
    }
    $response = new WP_REST_Response($data, 200);
    $response->header('Cache-Control', 'private, no-store, max-age=0');
    $response->header('Vary', 'Authorization, Cookie');
    return $response;
}
