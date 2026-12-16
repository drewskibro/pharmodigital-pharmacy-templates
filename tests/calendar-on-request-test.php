<?php
/** Offline regression tests. No WordPress, network or database required. */
if (PHP_SAPI !== 'cli' || defined('ABSPATH')) {
    exit(2);
}
require dirname(__DIR__) . '/denton-pharmacy-theme/inc/calendar-on-request.php';
require dirname(__DIR__) . '/bowland-pharmacy-theme/inc/calendar-on-request.php';
$transforms = array(
    'Denton' => 'Denton\CalendarOnRequest\hold_calendars',
    'Bowland' => 'Bowland\CalendarOnRequest\hold_calendars',
);

function check_calendar($ok, $message)
{
    if (!$ok) {
        throw new RuntimeException($message);
    }
}

function decoded($text)
{
    return html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

function check_page($transform, $page, $html, $expected, $scripts)
{
    $held = $transform($html);
    check_calendar($transform($held) === $held, "$page changed on the second pass");
    if (!$expected) {
        check_calendar($held === $html, "$page changed without a calendar");
    }
    $pattern = '~(<iframe) data-calendar-hold srcdoc="([^"]*)"((?:[^>"\']++|"[^"]*"|\'[^\']*\')*+)>~i';
    preg_match_all($pattern, $held, $matches, PREG_SET_ORDER);
    $urls = array();
    foreach ($matches as $frame) {
        check_calendar(preg_match('~\ssrc\s*=\s*(["\'])(.*?)\1~is', $frame[3], $src), "$page lost src");
        $url = decoded($src[2]);
        $urls[] = $url;
        $doc = decoded($frame[2]);
        check_calendar(strpos($doc, 'lang="en-GB"') !== false && strpos($doc, '<base target="_self">') !== false, "$page panel language or target");
        check_calendar(preg_match('~<a href="([^"]+)">Open the booking calendar</a>~', $doc, $link)
            && decoded($link[1]) === $url, "$page fallback link changed");
        $words = '<h2>Choose a date and time</h2>'
            . '<p>Our booking calendar is run by Acuity. It also loads Google reCAPTCHA, which checks for robots, and Stripe, a payment company. All three save cookies when you open it.</p>'
            . $link[0];
        check_calendar(strpos($doc, '<body><main>' . $words . '</main></body>') !== false, "$page panel words changed");
        check_calendar(!preg_match('~<script|<link|\ssrc=|url\(|@import~i', $doc), "$page panel requests another resource");
    }
    check_calendar($urls === $expected, "$page calendar addresses or order changed");
    $restored = preg_replace($pattern, '$1$3>', $held);
    $restored = preg_replace_callback('~(<script) type="text/plain"([^>]*\sdata-calendar-embed\s*=[^>]*)>~i', static function ($m) {
        return $m[1] . str_replace(array('data-calendar-embed', 'data-calendar-type'), array('src', 'type'), $m[2]) . '>';
    }, $restored, -1, $count);
    check_calendar($count === $scripts, "$page held $count embed scripts, expected $scripts");
    check_calendar($restored === $html, "$page changed unrelated bytes");
}

function fixtures($transform)
{
    $one = 'https://app.acuityscheduling.com/schedule.php?calendarID=12&appointmentType[]=34';
    $two = 'https://acuityscheduling.com/path?q="test"&x=2';
    $a = "<IFRAME title='1 > 0' src = '" . str_replace('&', '&amp;', $one) . "'></IFRAME>";
    $b = '<iframe src="https://acuityscheduling.com/path?q=&quot;test&quot;&#038;x=2"></iframe>';
    $script = "<script async src='https://embed.acuityscheduling.com/js/embed.js'></script>";
    $inert = "<!-- $a $script --><script>var tag = \"$a\";</script><style>/* $a */</style>"
        . "<textarea>$b</textarea><template><template>$a</template>$b $script</template><noscript>$b $script</noscript>"
        . '<div title="' . $a . '"></div><iframe></iframe><iframe src="about:blank"></iframe>'
        . '<iframe data-src="' . $one . '" src="https://other.example/"></iframe>'
        . '<iframe src="https://acuityscheduling.com.example/"></iframe>'
        . '<iframe src="https://notacuityscheduling.com/"></iframe>'
        . '<iframe src="https://acuityscheduling.com@other.example/"></iframe>'
        . '<iframe srcdoc="Already supplied" src="' . $one . '"></iframe>'
        . '<script src="https://example.org/js/embed.js"></script>';
    check_page($transform, 'inert markup', $inert . $script, array(), 0);
    check_page($transform, 'two calendars', $script . $inert . $a . $b . $script, array($one, $two), 2);
    $body = '<script type="text/javascript" src="https://embed.acuityscheduling.com/js/embed.js">' . $a . '</script>';
    check_page($transform, 'ignored script body', $body . $b, array($two), 1);
    check_page($transform, 'no embed script', $a, array($one), 0);
    $quoted = "//sub.app.acuityscheduling.com/book?label='group'";
    check_page($transform, 'nested quotes', '<iframe src="' . $quoted . '"></iframe>', array($quoted), 0);
    foreach (array('<!--', '<template>', '<style>', '<script>', '<iframe src="oops>', '<iframe src="a" src="b"></iframe>') as $bad) {
        check_calendar($transform($a . $bad) === $a . $bad, 'Ambiguous HTML was changed');
    }
}

function saved_pages($transform, $folder, $baseline)
{
    $remaining = json_decode(file_get_contents($baseline), true, 512, JSON_THROW_ON_ERROR);
    $files = glob(rtrim($folder, '/') . '/*.html');
    check_calendar($files && $remaining, 'Missing saved HTML or baseline addresses');
    $pages = 0;
    $frames = 0;
    foreach ($files as $file) {
        $page = 'https://' . str_replace('__', '/', basename($file, '.html')) . '/';
        $html = file_get_contents($file);
        check_calendar($html !== false && $html !== '', "Cannot read $page");
        $expected = $remaining[$page] ?? array();
        unset($remaining[$page]);
        if ($expected) {
            ++$pages;
            $frames += count($expected);
        }
        $scripts = preg_match_all('~<script\b[^>]*\ssrc\s*=\s*(["\'])https://embed\.acuityscheduling\.com/js/embed\.js\1~i', $html);
        check_page($transform, $page, $html, $expected, $expected ? $scripts : 0);
    }
    check_calendar(!$remaining, 'Missing saved page for ' . implode(', ', array_keys($remaining)));
    echo count($files) . " saved pages, $pages booking pages, $frames calendars passed\n";
}

$folder = getenv('CAL_PAGES');
$baseline = getenv('CAL_BASELINE');
foreach ($transforms as $site => $transform) {
    fixtures($transform);
    echo "$site calendar fixtures passed\n";
    if ($folder && $baseline) {
        saved_pages($transform, $folder, $baseline);
    }
}
if (!$folder || !$baseline) {
    echo "Saved pages skipped. Set CAL_PAGES and CAL_BASELINE to include them.\n";
}
