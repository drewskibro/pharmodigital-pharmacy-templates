<?php
/** Hold Acuity on the rendered page only. Removing the include also removes the assets. */
namespace Bowland\CalendarOnRequest;

function panel($url)
{
    // Escape twice, once for the link and once for the containing srcdoc attribute.
    $href = htmlspecialchars($url, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $doc = '<!doctype html><html lang="en-GB"><head><meta charset="utf-8"><base target="_self">'
        . '<style>body{margin:0;background:#fff;color:#24364a;font:16px/1.5 system-ui,sans-serif;text-align:center}'
        . 'main{box-sizing:border-box;max-width:610px;margin:auto;padding:20px 14px;overflow-wrap:anywhere}'
        . 'h2{margin:0;font-size:21px;line-height:1.3;color:#1a202c}p{margin:10px 0 16px}'
        . 'a{display:inline-flex;align-items:center;justify-content:center;box-sizing:border-box;min-height:48px;'
        . 'padding:12px 18px;background:linear-gradient(to right,#3f73ae,#2a507a);border-radius:9999px;color:#fff;text-decoration:none;font-weight:700}'
        . 'a:focus{outline:3px solid #162739;outline-offset:4px}a:hover{text-decoration:underline}</style></head>'
        . '<body><main><h2>Choose a date and time</h2>'
        . '<p>Our booking calendar is run by Acuity. It also loads Google reCAPTCHA, which checks for robots, and Stripe, a payment company. All three save cookies when you open it.</p>'
        . '<a href="' . $href . '">Open the booking calendar</a></main></body></html>';
    return ' data-calendar-hold srcdoc="' . htmlspecialchars($doc, ENT_QUOTES | ENT_HTML5, 'UTF-8') . '"';
}

/** Read real attributes, including their byte positions. A quoted title can itself contain "src=". */
function attributes($tag)
{
    $attrs = array();
    $pos = 7; // Both <iframe and <script have seven bytes.
    $pattern = '~\G\s+([^\s=/><"\']+)(?:\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>"\']+))?~';
    while (preg_match($pattern, $tag, $m, PREG_OFFSET_CAPTURE, $pos)) {
        $key = strtolower($m[1][0]);
        if (isset($attrs[$key])) {
            throw new \UnexpectedValueException('Duplicate attribute');
        }
        $value = $m[2][0] ?? '';
        if ($value !== '' && ($value[0] === '"' || $value[0] === "'")) {
            $value = substr($value, 1, -1);
        }
        $attrs[$key] = array(html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8'), $m[1][1]);
        $pos += strlen($m[0][0]);
    }
    if (!preg_match('~\G\s*/?>\z~', $tag, $unused, 0, $pos)) {
        throw new \UnexpectedValueException('Incomplete tag');
    }
    return $attrs;
}

/**
 * Scan whole tags, skipping raw text and inert markup. Splice only the edits, in
 * source order, so WordPress markup and the original calendar URLs survive verbatim.
 * This function also runs in plain PHP without WordPress.
 */
function hold_calendars($html)
{
    if (!is_string($html) || stripos($html, '<iframe') === false) {
        return $html;
    }
    try {
        $pos = 0;
        $templates = 0;
        $edits = array();
        $held = false;
        while (preg_match('~<!--|<!|<\?|<(/?)([a-z][^\s/>]*)~i', $html, $start, PREG_OFFSET_CAPTURE, $pos)) {
            list($prefix, $offset) = $start[0];
            $pos = $offset + strlen($prefix);
            if ($prefix === '<!--') {
                $end = strpos($html, '-->', $pos);
                if ($end === false) {
                    return $html;
                }
                $pos = $end + 3;
                continue;
            }
            if (!preg_match('~\G(?:[^>"\']++|"[^"]*"|\'[^\']*\')*+>~', $html, $end, 0, $pos)) {
                return $html;
            }
            $pos += strlen($end[0]);
            $name = isset($start[2]) ? strtolower($start[2][0]) : '';
            if ($name === 'template') {
                $templates += $start[1][0] === '/' ? -1 : 1;
                if ($templates < 0) {
                    return $html;
                }
            }
            if (!$name || $start[1][0] === '/') {
                continue;
            }
            if (!in_array($name, array('iframe', 'script', 'style', 'textarea', 'noscript', 'title', 'xmp', 'noembed'), true)) {
                continue;
            }
            // Ignore everything up to the matching raw text end tag, even inside a template.
            if (!preg_match('~</' . $name . '\s*>~i', $html, $close, PREG_OFFSET_CAPTURE, $pos)) {
                return $html;
            }
            $pos = $close[0][1] + strlen($close[0][0]);
            if ($templates || ($name !== 'iframe' && $name !== 'script')) {
                continue;
            }
            $tag = $prefix . $end[0];
            $attrs = attributes($tag);
            if (!isset($attrs['src'])) {
                continue;
            }
            $src = trim($attrs['src'][0]);
            if ($name === 'script') {
                if ($src === 'https://embed.acuityscheduling.com/js/embed.js') {
                    // Keep any ignored script body inert after removing the external source.
                    if (isset($attrs['data-calendar-embed']) || isset($attrs['data-calendar-type'])) {
                        return $html;
                    }
                    $edits[] = array($offset + 7, 0, ' type="text/plain"');
                    foreach ($attrs as $key => $attr) {
                        if ($key === 'src') {
                            $edits[] = array($offset + $attr[1], 3, 'data-calendar-embed');
                        } elseif ($key === 'type') {
                            $edits[] = array($offset + $attr[1], 4, 'data-calendar-type');
                        }
                    }
                }
            } elseif (!isset($attrs['srcdoc']) && !isset($attrs['data-calendar-hold'])
                && preg_match('~^(?:https?:)?//(?:[a-z0-9-]+\.)*acuityscheduling\.com\.?(?::\d+)?(?:[/?#]|$)~i', $src)) {
                if (!preg_match('//u', $src) || preg_match('/[\x00-\x1f]/', $src)) {
                    return $html;
                }
                $edits[] = array($offset + 7, 0, panel($src));
                $held = true;
            }
        }
        if (!$held || $templates || preg_last_error() !== PREG_NO_ERROR) {
            return $html;
        }
        $result = '';
        $from = 0;
        foreach ($edits as list($at, $length, $insert)) {
            $result .= substr($html, $from, $at - $from) . $insert;
            $from = $at + $length;
        }
        return $result . substr($html, $from);
    } catch (\Throwable $error) {
        return $html;
    }
}

function assets()
{
    wp_add_inline_style('bowland-globals', 'iframe[data-calendar-hold]{min-height:0!important;height:var(--calendar-panel-height,320px)!important}'
        . '@media(max-width:480px){iframe[data-calendar-hold]{height:var(--calendar-panel-height,390px)!important}}'
        . '.book-amelia-container:has(iframe[data-calendar-hold]){min-height:0!important}');
    wp_enqueue_script('bowland-calendar-on-request', BOWLAND_PHARMACY_URI . '/assets/js/calendar-on-request.js',
        array(), filemtime(__DIR__ . '/../assets/js/calendar-on-request.js'), true);
}

function start()
{
    if (is_admin() || wp_doing_ajax() || is_feed() || is_embed() || is_preview() || is_trackback()
        || (defined('REST_REQUEST') && REST_REQUEST) || wp_is_json_request()
        || get_query_var('sitemap') || get_query_var('sitemap-stylesheet')
        || !is_readable(__DIR__ . '/../assets/js/calendar-on-request.js')) {
        return;
    }
    add_action('wp_enqueue_scripts', __NAMESPACE__ . '\assets', 20);
    // Start outside the optional FAQ buffer at priority 20 so it sees the original page.
    ob_start(static function ($html) {
        foreach (headers_list() as $header) {
            if (stripos($header, 'Content-Type:') === 0 && !preg_match('~^Content-Type:\s*text/html(?:\s*;|\s*$)~i', $header)) {
                return $html;
            }
        }
        return hold_calendars($html);
    });
}

if (function_exists('add_action')) {
    add_action('template_redirect', __NAMESPACE__ . '\start', 19);
}
