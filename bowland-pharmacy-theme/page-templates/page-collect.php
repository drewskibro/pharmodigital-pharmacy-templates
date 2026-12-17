<?php
/**
 * Template Name: 24/7 prescription collection
 * Template Post Type: page
 *
 * A standalone first party form. Avoid the site's analytics, session replay,
 * embedded widgets and third party scripts, even if a visitor accepted cookies.
 *
 * @package Bowland_Pharmacy
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

nocache_headers();
header( 'Referrer-Policy: no-referrer' );
header( 'X-Robots-Tag: noindex, nofollow' );
$page_id  = (int) get_queried_object_id();
$open     = $page_id && ! is_preview() && bp_collect_page_id() === $page_id;
$target   = $open ? "'self'" : "'none'";
header( "Content-Security-Policy: default-src 'none'; img-src 'self'; font-src 'self'; style-src 'self'; form-action $target; base-uri 'none'; frame-ancestors 'self'" );
$errors   = array();
$received = false;
$action   = home_url( '/collect/' );
if ( $open && 'POST' === $_SERVER['REQUEST_METHOD'] ) {
    $result = bp_collect_submit( $page_id, $_POST );
    $errors = $result['errors'] ?? array();
    if ( ! $errors ) {
        $received = true;
        if ( get_transient( 'bp_collect_received_' . $result['receipt'] )
            && wp_safe_redirect( add_query_arg( 'received', $result['receipt'], $action ), 303 ) ) {
            exit;
        }
    }
} elseif ( $open && is_string( $_GET['received'] ?? null ) && wp_is_uuid( $_GET['received'], 4 ) ) {
    $received = (bool) get_transient( 'bp_collect_received_' . $_GET['received'] );
}

// Only return typed values to this browser after validation errors on an uncached POST.
$previous = static function ( $key ) use ( $errors ) {
    $raw = $_POST[ 'collect_' . $key ] ?? '';
    return $errors && ! isset( $errors['form'] ) && is_string( $raw ) && strlen( $raw ) <= 320 ? wp_unslash( $raw ) : '';
};
$invalid = static function ( $key ) use ( $errors ) {
    if ( isset( $errors[ $key ] ) ) {
        echo ' aria-invalid="true" aria-errormessage="error-' . esc_attr( $key ) . '"';
    }
};
?>
<!doctype html>
<html lang="en-GB">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo ! $open ? 'RoboWall prescription collection' : ( $received ? 'Request received' : 'Register for 24/7 prescription collection' ); ?> | Bowland Pharmacy</title>
  <link rel="stylesheet" href="<?php echo esc_url( BOWLAND_PHARMACY_URI . '/assets/fonts/fonts.css' ); ?>">
  <link rel="stylesheet" href="<?php echo esc_url( BOWLAND_PHARMACY_URI . '/assets/css/collect.css?v=' . filemtime( BOWLAND_PHARMACY_DIR . '/assets/css/collect.css' ) ); ?>">
</head>
<body class="collect">
<header class="collect-brand">
  <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( BP_COLLECT_LOGO ); ?>" width="42" height="42" alt="">Bowland Pharmacy</a>
</header>
<main class="collect-main">
<?php if ( ! $open ) : ?>
  <section class="collect-card collect-preview" aria-labelledby="preview-title">
    <h1 id="preview-title">RoboWall prescription collection</h1>
    <p class="collect-note"><strong>Registration is closed.</strong> You can preview the form below, but you cannot enter or send any details.</p>
    <h2>Form preview</h2>
    <div class="collect-pair">
      <div class="collect-example">First name</div>
      <div class="collect-example">Last name</div>
    </div>
    <div class="collect-pair">
      <div class="collect-example">Date of birth</div>
      <div class="collect-example">UK postcode</div>
    </div>
    <div class="collect-example">UK mobile number</div>
    <p id="mobile-hint"><?php echo esc_html( BP_COLLECT_MOBILE_PERMISSION ); ?></p>
    <div class="collect-check" role="checkbox" aria-checked="false" aria-disabled="true"><?php echo esc_html( BP_COLLECT_CONFIRMATION ); ?></div>
    <div class="collect-check" role="checkbox" aria-checked="false" aria-disabled="true"><?php echo esc_html( BP_COLLECT_EXCLUSIONS ); ?></div>
    <p class="collect-note"><?php echo esc_html( BP_COLLECT_GUIDANCE ); ?></p>
    <p class="collect-privacy">For help, call <a href="tel:01619987114">0161 998 7114</a>. <a href="<?php echo esc_url( home_url( '/privacy-policy/#collection' ) ); ?>">Read our privacy policy</a>.</p>
  </section>
<?php elseif ( $received ) : ?>
  <section class="collect-card collect-success">
    <span class="collect-kicker">24/7 prescription collection</span>
    <h1>Request received</h1>
    <p>Our team will check your details before setting up collection. Your NHS nomination stays the same.</p>
    <p><strong>Wait for your collection code.</strong> Your request does not mean your prescription is ready. Only visit the collection point once you receive a code confirming your prescription is ready.</p>
    <p>For help, call <a href="tel:01619987114">0161 998 7114</a> during pharmacy opening hours.</p>
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Return to Bowland Pharmacy</a>
  </section>
<?php else : ?>
  <section class="collect-intro">
    <h1>Register for <span>24/7</span> prescription collection</h1>
    <p>Request access to the collection point outside Bowland Pharmacy. Your NHS nomination stays the same.</p>
    <p class="collect-note"><strong>Wait for your collection code</strong>We will check your request first. Only visit the collection point once you receive a code confirming your prescription is ready.</p>
    <p><strong>Prefer to register in person?</strong> Ask at the pharmacy counter if you need help with the touchscreen or are registering for someone else.</p>
    <p>For help, call <a href="tel:01619987114">0161 998 7114</a> during pharmacy opening hours.</p>
  </section>
  <section class="collect-card" aria-labelledby="details">
    <h2 id="details">Your details</h2>
    <p>All fields are required. Use the details on your prescription.</p>
    <?php if ( $errors ) : ?>
      <div class="collect-errors" role="alert" tabindex="-1" autofocus>
        <strong>Please check your request</strong>
        <?php foreach ( $errors as $field => $message ) : ?>
          <?php if ( 'form' === $field ) : ?>
            <p><?php echo esc_html( $message ); ?></p>
          <?php else : ?>
            <a id="error-<?php echo esc_attr( $field ); ?>" href="#collect-<?php echo esc_attr( $field ); ?>"><?php echo esc_html( $message ); ?></a>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <form method="post" action="<?php echo esc_url( $action ); ?>">
      <fieldset>
        <input type="hidden" name="collect_nonce" value="<?php echo esc_attr( wp_create_nonce( 'bp_collect_' . $page_id ) ); ?>">
        <label hidden>Leave this field blank<input name="collect_website" tabindex="-1" autocomplete="off"></label>
        <div class="collect-pair">
          <label>First name<input id="collect-first_name" name="collect_first_name" autocomplete="given-name" maxlength="80" value="<?php echo esc_attr( $previous( 'first_name' ) ); ?>" required<?php $invalid( 'first_name' ); ?>></label>
          <label>Last name<input id="collect-last_name" name="collect_last_name" autocomplete="family-name" maxlength="80" value="<?php echo esc_attr( $previous( 'last_name' ) ); ?>" required<?php $invalid( 'last_name' ); ?>></label>
        </div>
        <div class="collect-pair">
          <label>Date of birth<input type="date" id="collect-dob" name="collect_dob" autocomplete="bday" min="1900-01-01" max="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>" value="<?php echo esc_attr( $previous( 'dob' ) ); ?>" required<?php $invalid( 'dob' ); ?>></label>
          <label>UK postcode<input id="collect-postcode" name="collect_postcode" autocomplete="postal-code" autocapitalize="characters" maxlength="10" value="<?php echo esc_attr( $previous( 'postcode' ) ); ?>" required<?php $invalid( 'postcode' ); ?>></label>
        </div>
        <label>UK mobile number<input type="tel" id="collect-mobile" name="collect_mobile" autocomplete="tel" maxlength="24" aria-describedby="mobile-hint" value="<?php echo esc_attr( $previous( 'mobile' ) ); ?>" required<?php $invalid( 'mobile' ); ?>></label>
        <p id="mobile-hint"><?php echo esc_html( BP_COLLECT_MOBILE_PERMISSION ); ?></p>
        <label class="collect-check"><input type="checkbox" id="collect-confirmation" name="collect_confirmation" value="yes" aria-describedby="mobile-hint" required<?php $invalid( 'confirmation' ); ?>><span><?php echo esc_html( BP_COLLECT_CONFIRMATION ); ?></span></label>
        <label class="collect-check"><input type="checkbox" id="collect-exclusions" name="collect_exclusions" value="yes" aria-describedby="exclusions-hint" required<?php $invalid( 'exclusions' ); ?>><span><?php echo esc_html( BP_COLLECT_EXCLUSIONS ); ?></span></label>
        <p id="exclusions-hint" class="collect-note"><?php echo esc_html( BP_COLLECT_GUIDANCE ); ?></p>
        <p class="collect-privacy">The pharmacy team reads your details in a private record. The email alert contains no answers. <a href="<?php echo esc_url( home_url( '/privacy-policy/#collection' ) ); ?>" target="_blank" rel="noopener noreferrer">Read our privacy policy</a>.</p>
        <button type="submit">Send my request</button>
      </fieldset>
    </form>
  </section>
<?php endif; ?>
</main>
</body>
</html>
