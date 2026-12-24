<?php
// php tests/saturday-opening-test.php
define( 'ABSPATH', __DIR__ );
$GLOBALS['filters'] = array();
function add_filter( $tag, $fn, $p = 10 ) { $GLOBALS['filters'][ $tag ] = $fn; }
function add_action( $tag, $fn, $p = 10 ) { $GLOBALS['actions'][ $tag ] = $fn; }
require dirname( __DIR__ ) . '/denton-pharmacy-theme/inc/saturday-opening.php';
$fails = 0;
function same( $want, $got, $label ) { global $fails; $ok = $want === $got; $fails += $ok ? 0 : 1; echo ( $ok ? 'PASS ' : 'FAIL ' ) . $label . ( $ok ? '' : ' got ' . var_export( $got, true ) ) . "\n"; }
$faq = 'Monday – Friday: 9am–5:30pm. Closed Saturdays and Sundays. For bank holiday hours, please call us or check our social media pages.';
same( '9am–1pm', dp_saturday_hours_value( 'Closed', '2026-12-26' ), 'first Saturday' );
same( '9am–1pm', dp_saturday_hours_value( null, '2027-02-27' ), 'last Saturday, nothing saved' );
same( 'Closed', dp_saturday_hours_value( 'Closed', '2027-02-28' ), 'day after goes back to closed' );
same( '10am–2pm', dp_saturday_hours_value( '10am–2pm', '2026-12-26' ), 'typed hours win' );
same( 'Monday – Friday: 9am–5:30pm. Saturday: 9am–1pm. Closed Sundays. For bank holiday hours, please call us or check our social media pages.', dp_saturday_saved_text( $faq, '2026-12-26' ), 'FAQ' );
same( $faq, dp_saturday_saved_text( $faq, '2027-02-28' ), 'FAQ goes back' );
same( 'Open Monday to Saturday', dp_saturday_saved_text( 'Open Monday to Friday', '2026-12-26' ), 'badge' );
same( 'Open Monday to Friday', dp_saturday_saved_text( 'Open Monday to Friday', '2027-02-28' ), 'badge goes back' );
same( array( 'url' => 'x' ), dp_saturday_saved_text( array( 'url' => 'x' ), '2026-12-26' ), 'other values untouched' );
same( 'Monday to Friday', dp_open_days( '2027-02-28' ), 'open days go back' );
$html = '<p>We are at 14 Ashton Road, Denton, M34 3EX, open Monday to Friday, 9am to 5:30pm, and closed at weekends. You can book.</p>';
same( '<p>We are at 14 Ashton Road, Denton, M34 3EX, open Monday to Friday, 9am to 5:30pm, and Saturday, 9am to 1pm. You can book.</p>', dp_saturday_page_html( $html, '2026-12-26' ), 'blog post, closed at weekends' );
same( $html, dp_saturday_page_html( $html, '2027-02-28' ), 'blog post goes back' );
same( 'Monday to Friday, 9am to 5.30pm, and Saturday, 9am to 1pm. We are closed on Sundays.', dp_saturday_page_html( 'Monday to Friday, 9am to 5.30pm. We are closed at weekends.', '2026-12-26' ), 'travel clinic FAQ' );
same( 'Open Monday to Friday, 9am to 5.30pm, and Saturday, 9am to 1pm.', dp_saturday_page_html( 'Open Monday to Friday, 9am to 5.30pm.', '2026-12-26' ), 'service page' );
same( 'free local delivery, Monday to Friday, 9am to 5:30pm.', dp_saturday_page_html( 'free local delivery, Monday to Friday, 9am to 5:30pm.', '2026-12-26' ), 'delivery times stay weekday' );
same( 'walk in Monday to Saturday, subject to stock.', dp_saturday_page_html( 'walk in Monday to Friday, subject to stock.', '2026-12-26' ), 'walk in' );
same( 'Monday to Friday 9am to 5.30pm, Saturday 9am to 1pm', dp_saturday_page_html( 'Monday to Friday 9am to 5.30pm', '2026-12-26' ), 'phone line' );
same( 'Monday to Friday<br>9am to 5.30pm, Saturday 9am to 1pm', dp_saturday_page_html( 'Monday to Friday<br>9am to 5.30pm', '2026-12-26' ), 'phone line split by a tag' );
same( dp_saturday_page_html( $html, '2026-12-26' ), dp_saturday_page_html( dp_saturday_page_html( $html, '2026-12-26' ), '2026-12-26' ), 'running twice changes nothing' );
same( true, dp_saturday_skips_page( '/health-hub/private-blood-tests-denton/' ), 'blood test post keeps weekday hours' );
same( true, dp_saturday_skips_page( '/blood-testing/' ), 'blood test page keeps weekday hours' );
same( false, dp_saturday_skips_page( '/travel-clinic-stockport/' ), 'travel page is covered' );
exit( $fails ? 1 : 0 );
