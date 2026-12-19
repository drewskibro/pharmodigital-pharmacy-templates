<?php
/**
 * Newsletter sign up form at the top of the footer (designs approved by Ahmed, 19 December 2026).
 *
 * Shows nothing until $news below is filled in with the four values from Mailchimp's own embedded
 * form code (they are public, every visitor can see them). Fill them in only once the privacy policy
 * says Mailchimp sends these emails, and with "double opt-in" switched on for the audience.
 *
 * assets/js/at-news.js shows the answer in place. Without it the form opens Mailchimp's own page.
 *
 * @package Bowland_Pharmacy
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$news = array(
    'host' => '', // Like "example.us21.list-manage.com".
    'u'    => '',
    'id'   => '',
    'tag'  => '', // The number of the "Bowland Pharmacy" tag.
);
if ( in_array( '', $news, true ) ) {
    return;
}
$news_action  = 'https://' . $news['host'] . '/subscribe/post?u=' . rawurlencode( $news['u'] ) . '&id=' . rawurlencode( $news['id'] );
$news_contact = 'call us on <a href="tel:' . esc_attr( bp_phone_link() ) . '">' . esc_html( bp_phone() ) . '</a>';
wp_enqueue_script( 'at-news', get_template_directory_uri() . '/assets/js/at-news.js', array(), (string) filemtime( get_template_directory() . '/assets/js/at-news.js' ), true );
?>
<style>
.at-news{position:relative;display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.25fr);gap:6px 40px;align-items:start;padding-bottom:36px;margin-bottom:40px;border-bottom:1px solid #ffffff26;font-size:16px;line-height:1.5;color:#e2e8f0;text-align:left}
.at-news [hidden],.at-news-trap{display:none}
.at-news p{margin:0;font-size:inherit;color:inherit}
.at-news .at-news-title{margin:0 0 6px;font:700 24px/1.2 var(--font-heading);color:#fff}
.at-news-form{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.4fr) auto;gap:10px;align-items:end;margin:0}
.at-news-form label{display:block;margin:0;font-size:14.5px;font-weight:400;color:#e2e8f0}
.at-news-form input{display:block;width:100%;height:48px;margin:4px 0 0;padding:0 14px;border:1px solid #8796a5;border-radius:24px;background:#fff;color:#15202b;font-family:inherit;font-size:16px}
.at-news-form button{height:48px;margin:0;padding:0 24px;border:0;border-radius:24px;background:var(--brand-primary);color:#fff;font-family:inherit;font-size:15px;font-weight:700;white-space:nowrap;cursor:pointer}
.at-news-form button:disabled{opacity:.6;cursor:default}
.at-news :is(input,button,a):focus-visible{outline:3px solid #f59e0b;outline-offset:2px}
.at-news .at-news-small,.at-news .at-news-error{grid-column:2;font-size:14.5px}
.at-news a{color:inherit;text-decoration:underline;text-underline-offset:2px}
.at-news .at-news-error{color:#fff;font-weight:700}
.at-news-done{grid-column:1/-1}.at-news-done p+p{margin-top:6px}
@media(max-width:900px){.at-news,.at-news-form{grid-template-columns:minmax(0,1fr)}.at-news{gap:14px}.at-news>*,.at-news .at-news-small,.at-news .at-news-error{grid-column:1}.at-news-form button{width:100%}}
</style>
<section class="at-news" aria-labelledby="at-news-title">
  <div>
    <p class="at-news-title" id="at-news-title">Pharmacy news by email</p>
    <p>Opening hours, new services and local health news. No more than one email a month.</p>
  </div>
  <form class="at-news-form" action="<?php echo esc_url( $news_action ); ?>" method="post" target="_blank" rel="noreferrer">
    <label>First name<input type="text" name="FNAME" autocomplete="given-name" maxlength="50" required></label>
    <label>Email address<input type="email" name="EMAIL" autocomplete="email" maxlength="254" required></label>
    <span class="at-news-trap" aria-hidden="true"><input type="text" name="<?php echo esc_attr( 'b_' . $news['u'] . '_' . $news['id'] ); ?>" tabindex="-1" autocomplete="off"></span><input type="hidden" name="tags" value="<?php echo esc_attr( $news['tag'] ); ?>">
    <button type="submit">Sign up</button>
  </form>
  <p class="at-news-error" role="alert" hidden>Sorry, that did not go through. Please try again, or <?php echo $news_contact; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above ?>.</p>
  <p class="at-news-small">We use Mailchimp to send these emails. You can unsubscribe at any time. <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy policy</a></p>
  <div class="at-news-done" tabindex="-1" hidden>
    <p class="at-news-title">Please check your inbox</p>
    <p>We have sent you an email. Click the link in it to join the list.</p>
    <p>No email after a few minutes? Check your junk folder, or <?php echo $news_contact; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above ?>.</p>
  </div>
</section>
