<?php
/** Shared Soft band frame for Bowland Pharmacy, adapted from the Wilmslow PHP port of email-house-style/builder/master.py.
 * Business name, logo, CSS, Outlook fallbacks and button follow the house template.
 * Body, reason and footer parameters accept HTML already escaped by the calling template.
 */
if (!defined('ABSPATH')) {
    exit;
}

function bp_email_paragraph($escaped_html)
{
    return '<p class="txt" style="margin:8px 0 0;font-family:-apple-system,BlinkMacSystemFont,\'Segoe UI\',Roboto,Helvetica,Arial,sans-serif;font-size:16px;line-height:24px;color:#2F3E4E;">' . $escaped_html . '</p>';
}

function bp_email_section_heading($label)
{
    return '<h2 class="ink" style="margin:20px 0 0;font-family:-apple-system,BlinkMacSystemFont,\'Segoe UI\',Roboto,Helvetica,Arial,sans-serif;font-size:17px;line-height:24px;font-weight:700;color:#0B1F33;">' . esc_html($label) . '</h2>';
}

function bp_email_link($url, $label)
{
    return '<a class="lnk" style="color:#005EB8;text-decoration:underline;overflow-wrap:anywhere;word-break:break-word;" href="' . esc_url($url) . '">' . esc_html($label) . '</a>';
}

/** The same 48px pill in Outlook and HTML email clients. */
function bp_email_button($label, $url)
{
    $width = max(220, min(520, 9 * strlen($label) + 72));
    ob_start();
    ?><table role="presentation" class="btn-wrap" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:12px;"><tr><td align="left"><!--[if mso]><v:roundrect xmlns:v="urn:schemas-microsoft-com:vml" xmlns:w="urn:schemas-microsoft-com:office:word" href="<?php echo esc_url($url); ?>" style="height:48px;v-text-anchor:middle;width:<?php echo (int) $width; ?>px;" arcsize="50%" stroke="f" fillcolor="#005EB8"><w:anchorlock/><center style="color:#ffffff;font-family:Arial,sans-serif;font-size:16px;font-weight:bold;"><?php echo esc_html($label); ?></center></v:roundrect><![endif]--><!--[if !mso]><!--><a href="<?php echo esc_url($url); ?>" class="btn" style="display:inline-block;background:#005EB8;color:#ffffff;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;font-size:16px;line-height:20px;font-weight:700;text-decoration:none;padding:14px 32px;border-radius:999px;min-width:180px;text-align:center;mso-hide:all;"><?php echo esc_html($label); ?></a><!--<![endif]--></td></tr></table>
<?php
    return (string) ob_get_clean();
}

function bp_email_soft_band($heading, $preheader, $body_html, $reason_html, array $footer_lines)
{
    ob_start();
    ?><!doctype html>
<html lang="en-GB" xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="x-apple-disable-message-reformatting"><meta name="format-detection" content="telephone=no, date=no, address=no, email=no, url=no">
<meta name="color-scheme" content="light dark"><meta name="supported-color-schemes" content="light dark"><title><?php echo esc_html($heading); ?></title>
<!--[if mso]><noscript><xml><o:OfficeDocumentSettings><o:AllowPNG/><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml></noscript>
<style>td,th,div,p,a,h1,span{font-family:Arial,sans-serif!important;}</style><![endif]-->
<style>
:root{color-scheme:light dark;supported-color-schemes:light dark}
body{margin:0;padding:0;width:100%!important;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%}
table{border-collapse:collapse;mso-table-lspace:0pt;mso-table-rspace:0pt}
img{border:0;outline:none;text-decoration:none;-ms-interpolation-mode:bicubic}
a[x-apple-data-detectors]{color:inherit!important;text-decoration:none!important;font-size:inherit!important;font-family:inherit!important;font-weight:inherit!important;line-height:inherit!important}
u + #body a{color:inherit;text-decoration:none}
#MessageViewBody a{color:inherit;text-decoration:none}
.btn:hover{background:#004A92!important}
@media only screen and (max-width:620px){
  .outer{padding:12px 8px!important} .px{padding-left:22px!important;padding-right:22px!important}
  .h1{font-size:24px!important;line-height:30px!important}
  .btn{display:block!important;width:100%!important;box-sizing:border-box!important;text-align:center!important}
  .kv td{display:block!important;width:auto!important;border-top-width:0!important} .kv .k{padding:12px 16px 0!important} .kv .v{padding:2px 16px 12px!important}
  .kv tr+tr td.k{border-top-width:1px!important}
}
@media only screen and (max-width:360px){
  .px{padding-left:16px!important;padding-right:16px!important} .h1{font-size:22px!important;line-height:28px!important} .name{font-size:16px!important}
}
@media (prefers-color-scheme:dark){
.bg{background:#0E1620!important}.card{background:#16202B!important;border-color:#2A3746!important}
.band{background:#14273B!important}.ink{color:#E8EEF5!important}.txt{color:#C9D3DE!important}.muted{color:#9FB0C2!important}
.panel{background:#1C2836!important}.line{border-color:#2A3746!important}.foot{background:#121B25!important;border-color:#2A3746!important}
.tile{background:#FFFFFF!important}.chip-good{background:#24361A!important;color:#CFE89A!important}
.chip-bad{background:#3A1D1D!important;color:#F4B4B4!important}.chip-warn{background:#3A2C10!important;color:#F1D08A!important}
.chip-info{background:#16304D!important;color:#A9CCF3!important}.btn{background:#2F80D8!important;color:#FFFFFF!important}
.lnk{color:#7DB5F2!important}.code{background:#1C2836!important;color:#E8EEF5!important;border-color:#2A3746!important}}
[data-ogsc] .ink{color:#E8EEF5!important} [data-ogsc] .txt{color:#C9D3DE!important} [data-ogsc] .muted{color:#9FB0C2!important}
[data-ogsb] .card{background:#16202B!important} [data-ogsb] .band{background:#14273B!important} [data-ogsb] .panel,[data-ogsb] .foot{background:#1C2836!important}
[data-ogsb] .tile{background:#FFFFFF!important} [data-ogsb] .code{background:#1C2836!important} [data-ogsc] .code{color:#E8EEF5!important}
[data-ogsb] .chip-good{background:#24361A!important} [data-ogsc] .chip-good{color:#CFE89A!important} [data-ogsb] .chip-bad{background:#3A1D1D!important} [data-ogsc] .chip-bad{color:#F4B4B4!important}
[data-ogsb] .chip-warn{background:#3A2C10!important} [data-ogsc] .chip-warn{color:#F1D08A!important} [data-ogsb] .chip-info{background:#16304D!important} [data-ogsc] .chip-info{color:#A9CCF3!important}
[data-ogsb] .btn{background:#2F80D8!important} [data-ogsc] .btn{color:#FFFFFF!important} [data-ogsc] .lnk{color:#7DB5F2!important}
</style></head>
<body id="body" class="bg" style="margin:0;padding:0;background:#F3F6F9;word-spacing:normal;">
<div style="display:none;max-height:0;max-width:0;overflow:hidden;opacity:0;mso-hide:all;font-size:1px;line-height:1px;color:#F3F6F9;"><?php echo esc_html($preheader) . str_repeat('&#847;&zwnj;&nbsp;&#8199;&shy;', 90); ?></div>
<table role="presentation" class="bg" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#F3F6F9;"><tr><td class="outer" align="center" style="padding:28px 12px;">
<!--[if mso]><table role="presentation" width="600" align="center" cellpadding="0" cellspacing="0" border="0"><tr><td><![endif]-->
<table role="presentation" class="card line" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:600px;background:#FFFFFF;border:1px solid #E2E8EF;border-radius:18px;border-collapse:separate;border-spacing:0;overflow:hidden;">
<tr><td style="height:5px;line-height:5px;font-size:0;background:#90C024;border-radius:18px 18px 0 0;">&nbsp;</td></tr>
<tr><td class="band px" style="padding:20px 32px;background:#EEF5FC;"><table role="presentation" cellpadding="0" cellspacing="0" border="0"><tr><td class="tile" valign="middle" style="padding:3px;border-radius:10px;"><img src="<?php echo esc_url( BP_COLLECT_LOGO ); ?>" width="36" height="36" alt="" style="display:block;width:36px;height:36px;border:0;"></td><td valign="middle" style="padding-left:10px;"><div class="ink name" style="font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;font-size:19px;line-height:24px;font-weight:700;color:#0B1F33;">Bowland Pharmacy</div></td></tr></table></td></tr>
<tr><td class="px" style="padding:30px 32px 34px;">
<h1 class="h1 ink" style="margin:0;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;font-size:26px;line-height:32px;font-weight:700;color:#0B1F33;"><?php echo esc_html($heading); ?></h1>
<?php echo $body_html; ?>
</td></tr>
<tr><td class="foot px line" style="padding:20px 32px 24px;background:#F7F9FB;border-top:1px solid #E2E8EF;border-radius:0 0 18px 18px;">
<p class="muted" style="margin:0;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;font-size:13px;line-height:19px;color:#5D6B7A;"><?php echo $reason_html; ?></p>
<?php foreach ($footer_lines as $line_html) { ?>
<p class="muted" style="margin:10px 0 0;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;font-size:12px;line-height:18px;color:#5D6B7A;"><?php echo $line_html; ?></p>
<?php } ?>
</td></tr></table>
<!--[if mso]></td></tr></table><![endif]-->
</td></tr></table></body></html>
<?php
    return (string) ob_get_clean();
}
