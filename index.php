<?php
/* DCC Express Logistics — main page. Edit your details in config.php, not here. */
$c = array_merge([
  'site_url'=>'', 'whatsapp'=>'', 'phone'=>'', 'email'=>'',
  'address_ar'=>'المملكة العربية السعودية', 'address_en'=>'Kingdom of Saudi Arabia',
  'maps_url'=>'https://www.google.com/maps/search/?api=1&query=DCC+Express+Logistics',
  'maps_embed'=>'', 'lat'=>'', 'lng'=>'', 'default_lang'=>'ar', 'intro_every_visit'=>false,
], require __DIR__ . '/config.php');
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
$waDigits  = preg_replace('/\D/', '', $c['whatsapp']);
$waLink    = 'https://wa.me/' . $waDigits;
$waDisplay = $waDigits ? '+' . preg_replace('/^(\d{3})(\d{2})(\d{3})(\d+)$/', '$1 $2 $3 $4', $waDigits) : 'WhatsApp';
$telRaw    = preg_replace('/[^\d+]/', '', $c['phone']);
$lang      = $c['default_lang'] === 'en' ? 'en' : 'ar';
$addr      = $lang === 'ar' ? $c['address_ar'] : $c['address_en'];
$url       = rtrim($c['site_url'], '/');
$title     = 'DCC Express Logistics | دي سي سي للخدمات اللوجستية — Customs Clearance & Transportation';
$desc      = 'DCC Express Logistics — customs clearance, land transportation and logistics coordination across Saudi Arabia and the Gulf. دي سي سي للخدمات اللوجستية: تخليص جمركي ونقل بري وتنسيق لوجستي في السعودية ودول الخليج.';
$ld = ['@context'=>'https://schema.org','@type'=>'LocalBusiness','name'=>'DCC Express Logistics','alternateName'=>'دي سي سي للخدمات اللوجستية',
  'description'=>$desc,'areaServed'=>['Saudi Arabia','United Arab Emirates','Kuwait','Bahrain','Qatar','Oman'],
  'address'=>['@type'=>'PostalAddress','addressCountry'=>'SA','streetAddress'=>$c['address_en']]];
if ($url) { $ld['url'] = $url . '/'; $ld['image'] = $url . '/assets/img/og-image.jpg'; $ld['logo'] = $url . '/assets/img/logo-512.png'; }
if ($c['phone'] || $waDigits) { $ld['telephone'] = $c['phone'] ?: '+' . $waDigits; }
if ($c['email']) { $ld['email'] = $c['email']; }
if ($c['lat'] && $c['lng']) { $ld['geo'] = ['@type'=>'GeoCoordinates','latitude'=>(float)$c['lat'],'longitude'=>(float)$c['lng']]; $ld['hasMap'] = $c['maps_url']; $ld['address']['addressLocality'] = 'Riyadh'; }
$js = ['whatsapp'=>$waDigits,'waDisplay'=>$waDisplay,'mapsUrl'=>$c['maps_url'],'address'=>['en'=>$c['address_en'],'ar'=>$c['address_ar']],'lang'=>$lang,'introEvery'=>(bool)$c['intro_every_visit']];
$v = '20261124';
?><!DOCTYPE html>
<html lang="<?= $lang ?>" dir="<?= $lang === 'ar' ? 'rtl' : 'ltr' ?>" class="no-js">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<meta name="theme-color" content="#06142a">
<meta name="robots" content="index,follow">
<?php if ($url): ?><link rel="canonical" href="<?= e($url) ?>/">
<meta property="og:url" content="<?= e($url) ?>/">
<meta property="og:image" content="<?= e($url) ?>/assets/img/og-image.jpg">
<meta name="twitter:image" content="<?= e($url) ?>/assets/img/og-image.jpg">
<?php endif; ?><meta property="og:type" content="website">
<meta property="og:site_name" content="DCC Express Logistics">
<meta property="og:title" content="DCC Express Logistics | دي سي سي للخدمات اللوجستية">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:locale" content="ar_SA"><meta property="og:locale:alternate" content="en_US">
<meta property="og:image:width" content="1200"><meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
<link rel="icon" href="assets/img/favicon-32.png" sizes="32x32" type="image/png">
<link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Saira:ital,wght@0,400;0,500;0,700;0,800;1,800;1,900&family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css?v=<?= $v ?>">
<script>document.documentElement.classList.replace('no-js','js');</script>
<script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
</head>
<body>

<!-- ========= SHARED SVG DEFS ========= -->
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
 <defs>
  <linearGradient id="gChrome" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ffffff"/><stop offset=".38" stop-color="#cdd5de"/><stop offset=".52" stop-color="#7a8798"/><stop offset=".7" stop-color="#eef2f6"/><stop offset="1" stop-color="#8f9bab"/></linearGradient>
  <linearGradient id="gChromeH" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#7f8b9a"/><stop offset=".5" stop-color="#ffffff"/><stop offset="1" stop-color="#a6b1bd"/></linearGradient>
  <linearGradient id="gOr" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ffd08a"/><stop offset=".5" stop-color="#f7841e"/><stop offset="1" stop-color="#b44f08"/></linearGradient>
  <linearGradient id="gTrailer" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#2a5a92"/><stop offset=".55" stop-color="#123766"/><stop offset="1" stop-color="#081c38"/></linearGradient>
  <linearGradient id="gCab" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#2f66a5"/><stop offset=".6" stop-color="#143e70"/><stop offset="1" stop-color="#0a2140"/></linearGradient>
  <linearGradient id="gGlass" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#cfe7ff"/><stop offset=".45" stop-color="#5c8fc7"/><stop offset="1" stop-color="#16345e"/></linearGradient>
  <linearGradient id="gBeam" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#fff6dc" stop-opacity=".9"/><stop offset="1" stop-color="#fff6dc" stop-opacity="0"/></linearGradient>
  <radialGradient id="gGlow"><stop offset="0" stop-color="#fff"/><stop offset=".4" stop-color="#ffe7b0"/><stop offset="1" stop-color="#ffb14a" stop-opacity="0"/></radialGradient>

  <!-- side-view truck, faces right, 400x140 -->
  <symbol id="truck" viewBox="0 0 420 140">
   <polygon class="beam" points="372,70 420,52 420,104 372,84" fill="url(#gBeam)"/>
   <!-- trailer -->
   <rect x="6" y="12" width="238" height="84" rx="7" fill="url(#gTrailer)" stroke="url(#gChromeH)" stroke-width="2.5"/>
   <rect x="6" y="12" width="238" height="7" rx="3" fill="#ffffff" opacity=".12"/>
   <polygon points="6,74 244,64 244,72 6,82" fill="url(#gOr)"/>
   <polygon points="6,84 244,74 244,77 6,87" fill="#ffffff" opacity=".35"/>
   <text x="30" y="58" font-family="Saira,sans-serif" font-style="italic" font-weight="900" font-size="40" fill="url(#gChrome)">DC<tspan fill="url(#gOr)">C</tspan></text>
   <text x="134" y="44" font-family="Saira,sans-serif" font-weight="700" font-size="11" letter-spacing="3" fill="#ffc26a">EXPRESS</text>
   <text x="134" y="57" font-family="Saira,sans-serif" font-weight="700" font-size="11" letter-spacing="3" fill="#d6dee8">LOGISTICS</text>
   <!-- chassis -->
   <rect x="8" y="96" width="364" height="9" rx="3" fill="#07101d"/>
   <rect x="150" y="98" width="70" height="6" fill="#1c2b40"/>
   <!-- cab -->
   <path d="M252 30 Q252 8 272 8 L286 8 L286 30 Z" fill="url(#gCab)" stroke="url(#gChromeH)" stroke-width="2"/>
   <path d="M252 100 L252 36 Q252 28 262 28 L306 28 Q318 28 324 40 L338 66 L362 70 Q374 73 374 84 L374 100 Z" fill="url(#gCab)" stroke="url(#gChromeH)" stroke-width="2.5"/>
   <path d="M266 36 L302 36 Q310 36 314 44 L326 64 L266 64 Z" fill="url(#gGlass)" stroke="#0a1e38" stroke-width="2"/>
   <path d="M270 38 L284 38 L274 62 L266 62 Z" fill="#ffffff" opacity=".35"/>
   <path d="M252 80 L374 84 L374 89 L252 86 Z" fill="url(#gOr)"/>
   <rect x="244" y="2" width="7" height="40" rx="3" fill="url(#gChromeH)"/>
   <rect x="364" y="76" width="12" height="20" rx="2" fill="url(#gChromeH)"/>
   <rect x="348" y="96" width="30" height="9" rx="3" fill="url(#gChromeH)"/>
   <circle cx="370" cy="76" r="9" fill="url(#gGlow)"/>
   <ellipse cx="370" cy="76" rx="3.5" ry="3" fill="#fff"/>
   <rect x="290" y="88" width="34" height="12" rx="6" fill="url(#gChromeH)"/>
   <rect x="330" y="44" width="4" height="16" rx="2" fill="#0a1e38"/>
   <!-- wheels -->
   <g fill="#05080f"><path d="M150 100 a26 22 0 0 1 82 0 Z" opacity=".0"/></g>
   <g class="wheel"><circle cx="172" cy="108" r="16" fill="#06090f"/><circle cx="172" cy="108" r="9" fill="url(#gChrome)"/><path d="M172 99 V117 M163 108 H181" stroke="#4a5666" stroke-width="2"/><circle cx="172" cy="108" r="3" fill="#2a3442"/></g>
   <g class="wheel"><circle cx="208" cy="108" r="16" fill="#06090f"/><circle cx="208" cy="108" r="9" fill="url(#gChrome)"/><path d="M208 99 V117 M199 108 H217" stroke="#4a5666" stroke-width="2"/><circle cx="208" cy="108" r="3" fill="#2a3442"/></g>
   <g class="wheel"><circle cx="268" cy="108" r="16" fill="#06090f"/><circle cx="268" cy="108" r="9" fill="url(#gChrome)"/><path d="M268 99 V117 M259 108 H277" stroke="#4a5666" stroke-width="2"/><circle cx="268" cy="108" r="3" fill="#2a3442"/></g>
   <g class="wheel"><circle cx="342" cy="108" r="16" fill="#06090f"/><circle cx="342" cy="108" r="9" fill="url(#gChrome)"/><path d="M342 99 V117 M333 108 H351" stroke="#4a5666" stroke-width="2"/><circle cx="342" cy="108" r="3" fill="#2a3442"/></g>
  </symbol>

  <!-- full logo, 560x250 -->
  <linearGradient id="gStreak" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#dfe7f1" stop-opacity="0"/><stop offset="1" stop-color="#ffffff" stop-opacity=".95"/></linearGradient>
  <clipPath id="cC2"><path d="M496 84H402Q376 84 376 110V170Q376 196 402 196H496V168H412Q406 168 406 162V118Q406 112 412 112H496Z"/></clipPath>
  <!-- custom DCC lettering (logo coords 560x250) -->
  <symbol id="dccWord" viewBox="0 0 560 250" overflow="visible">
   <g transform="translate(60 0) skewX(-12)">
    <g fill="#26303d" transform="translate(4 6)"><path fill-rule="evenodd" d="M112 84H206Q232 84 232 110V170Q232 196 206 196H112Z M142 112V168H196Q202 168 202 162V118Q202 112 196 112Z"/><path d="M364 84H270Q244 84 244 110V170Q244 196 270 196H364V168H280Q274 168 274 162V118Q274 112 280 112H364Z"/><path d="M496 84H402Q376 84 376 110V170Q376 196 402 196H496V168H412Q406 168 406 162V118Q406 112 412 112H496Z"/></g>
    <g fill="url(#gChrome)" stroke="#ffffff" stroke-opacity=".55" stroke-width="1.4"><path fill-rule="evenodd" d="M112 84H206Q232 84 232 110V170Q232 196 206 196H112Z M142 112V168H196Q202 168 202 162V118Q202 112 196 112Z"/><path d="M364 84H270Q244 84 244 110V170Q244 196 270 196H364V168H280Q274 168 274 162V118Q274 112 280 112H364Z"/><path d="M496 84H402Q376 84 376 110V170Q376 196 402 196H496V168H412Q406 168 406 162V118Q406 112 412 112H496Z"/></g>
    <g clip-path="url(#cC2)"><path d="M366 80H426L414 114H352Z M432 80H460L448 114H420Z" fill="url(#gOr)"/></g>
    <path d="M112 86H230 M244 86H362 M378 86H494" stroke="#ffffff" stroke-opacity=".8" stroke-width="1.5"/>
   </g>
  </symbol>
  <!-- front three-quarter truck, 200x110 -->
  <symbol id="truck34" viewBox="0 0 200 110" overflow="visible">
   <g stroke="url(#gStreak)" stroke-linecap="round"><path d="M0 34H62M14 46H62M4 58H62M22 70H62" stroke-width="3"/><path d="M-20 40H60M-6 64H60" stroke-width="1.5"/></g>
   <path d="M60 26Q66 6 102 2L104 16Z" fill="url(#gCab)" stroke="url(#gChromeH)" stroke-width="1.5"/>
   <path d="M60 24L104 14V92L60 90Z" fill="url(#gCab)" stroke="url(#gChromeH)" stroke-width="1.5"/>
   <path d="M70 34L98 28V50L70 54Z" fill="url(#gGlass)"/>
   <path d="M60 78L104 80V84L60 82Z" fill="url(#gOr)"/>
   <rect x="93" y="-6" width="5" height="46" rx="2" fill="url(#gChromeH)"/><rect x="101" y="-4" width="5" height="44" rx="2" fill="url(#gChromeH)"/>
   <path d="M104 14L176 20L180 92H104Z" fill="url(#gCab)" stroke="url(#gChromeH)" stroke-width="1.5"/>
   <path d="M110 22L172 27L170 48L110 46Z" fill="url(#gGlass)" stroke="#0a1e38" stroke-width="1.5"/>
   <path d="M141 24V47" stroke="#0a1e38" stroke-width="2"/><path d="M114 25L128 26L118 44H112Z" fill="#fff" opacity=".35"/>
   <path d="M104 50L178 52L186 58L104 58Z" fill="url(#gChromeH)" opacity=".8"/>
   <rect x="138" y="58" width="36" height="32" rx="2" fill="url(#gChrome)"/>
   <path d="M143 61V87M148 61V87M153 61V87M158 61V87M163 61V87M168 61V87" stroke="#3b4757" stroke-width="1.6"/>
   <rect x="114" y="64" width="18" height="8" rx="2" fill="url(#gGlow)"/><rect x="117" y="66" width="12" height="4" rx="1" fill="#fff"/>
   <rect x="178" y="64" width="12" height="8" rx="2" fill="url(#gGlow)"/><rect x="180" y="66" width="7" height="4" rx="1" fill="#fff"/>
   <path d="M100 90L194 87V99L100 102Z" fill="url(#gChromeH)"/>
   <ellipse cx="74" cy="98" rx="8" ry="10" fill="#05080f"/><ellipse cx="74" cy="98" rx="4" ry="5" fill="url(#gChrome)"/>
   <ellipse cx="118" cy="102" rx="10" ry="11" fill="#05080f"/><ellipse cx="118" cy="102" rx="5" ry="6" fill="url(#gChrome)"/>
   <ellipse cx="184" cy="102" rx="7" ry="10" fill="#05080f"/>
  </symbol>
  <symbol id="logo" viewBox="0 -20 560 300" overflow="visible">
   <path d="M318 30C190 30 74 86 60 204L86 204C100 112 200 48 318 42Z" fill="url(#gChrome)"/>
   <path d="M312 54C204 58 120 108 104 200L122 200C140 126 214 74 312 64Z" fill="url(#gChrome)" opacity=".9"/>
   <path d="M306 76C246 78 196 94 150 126L156 130C200 100 248 88 306 82Z" fill="url(#gOr)"/>
   <use href="#dccWord" width="560" height="250"/>
   <use href="#truck34" x="222" y="-34" width="224" height="123"/>
   <text x="334" y="232" text-anchor="middle" font-family="Saira,sans-serif" font-weight="700" font-size="17" letter-spacing="9" fill="#f7841e">EXPRESS  <tspan fill="#e6ecf2">LOGISTICS</tspan></text>
  </symbol>

  <!-- icons -->
  <symbol id="iPhone" viewBox="0 0 24 24"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z" fill="#f7841e"/></symbol>
  <symbol id="iMail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2" fill="none" stroke="#f7841e" stroke-width="2"/><path d="M3.5 6.5 12 13l8.5-6.5" fill="none" stroke="#f7841e" stroke-width="2"/></symbol>
  <symbol id="iCustoms" viewBox="0 0 48 48"><rect x="9" y="6" width="24" height="32" rx="3" fill="none" stroke="#dfe7f1" stroke-width="2.5"/><path d="M14 14h14M14 20h14M14 26h8" stroke="#dfe7f1" stroke-width="2.5" stroke-linecap="round"/><circle cx="33" cy="33" r="9" fill="#f7841e"/><path d="M29 33l3 3 5-6" stroke="#1b0d00" stroke-width="2.6" fill="none" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="icTruck" viewBox="0 0 48 48"><rect x="4" y="12" width="26" height="20" rx="2" fill="none" stroke="#dfe7f1" stroke-width="2.5"/><path d="M30 18h8l6 7v7H30z" fill="none" stroke="#f7841e" stroke-width="2.5" stroke-linejoin="round"/><circle cx="13" cy="35" r="4" fill="#06142a" stroke="#dfe7f1" stroke-width="2.5"/><circle cx="36" cy="35" r="4" fill="#06142a" stroke="#dfe7f1" stroke-width="2.5"/></symbol>
  <symbol id="iPort" viewBox="0 0 48 48"><path d="M10 40V8h4l18 6M14 14h22M30 14v10" stroke="#dfe7f1" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/><rect x="25" y="24" width="10" height="8" rx="1" fill="#f7841e"/><path d="M4 40h40" stroke="#f7841e" stroke-width="2.5" stroke-linecap="round"/><path d="M38 34v6M42 34v6" stroke="#dfe7f1" stroke-width="2.5"/></symbol>
  <symbol id="iRoute" viewBox="0 0 48 48"><circle cx="10" cy="38" r="5" fill="#f7841e"/><circle cx="38" cy="10" r="5" fill="none" stroke="#dfe7f1" stroke-width="2.5"/><path d="M14 36c10-2 4-14 14-16s6-6 6-6" fill="none" stroke="#dfe7f1" stroke-width="2.5" stroke-dasharray="4 4" stroke-linecap="round"/></symbol>
  <symbol id="iReach" viewBox="0 0 48 48"><circle cx="24" cy="24" r="17" fill="none" stroke="#dfe7f1" stroke-width="2.5"/><path d="M7 24h34M24 7c-7 8-7 26 0 34M24 7c7 8 7 26 0 34" fill="none" stroke="#dfe7f1" stroke-width="2"/><circle cx="33" cy="15" r="4" fill="#f7841e"/></symbol>
  <symbol id="iCorr" viewBox="0 0 48 48"><path d="M6 18h30l-6-6M42 30H12l6 6" fill="none" stroke="#dfe7f1" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/><circle cx="24" cy="24" r="4" fill="#f7841e"/></symbol>
  <symbol id="iLink" viewBox="0 0 48 48"><rect x="4" y="18" width="12" height="12" rx="3" fill="#f7841e"/><rect x="18" y="18" width="12" height="12" rx="3" fill="none" stroke="#dfe7f1" stroke-width="2.5"/><rect x="32" y="18" width="12" height="12" rx="3" fill="none" stroke="#dfe7f1" stroke-width="2.5"/></symbol>
  <symbol id="iChat" viewBox="0 0 48 48"><path d="M8 10h32v22H20l-8 7v-7H8z" fill="none" stroke="#dfe7f1" stroke-width="2.5" stroke-linejoin="round"/><circle cx="17" cy="21" r="2.5" fill="#f7841e"/><circle cx="24" cy="21" r="2.5" fill="#f7841e"/><circle cx="31" cy="21" r="2.5" fill="#f7841e"/></symbol>
  <symbol id="iWa" viewBox="0 0 32 32"><path d="M16 3.5A12.5 12.5 0 0 0 5.2 22.3L3.6 28.4l6.3-1.6A12.5 12.5 0 1 0 16 3.5z" fill="#fff"/><path d="M12.2 9.6c-.3-.7-.6-.7-.9-.7h-.8c-.3 0-.7.1-1.1.5s-1.4 1.4-1.4 3.4 1.5 3.9 1.7 4.2 2.9 4.6 7.1 6.3c3.5 1.4 4.2 1.1 5 1s2.5-1 2.8-2 .3-1.8.2-2-.4-.3-.8-.5l-2.8-1.4c-.4-.2-.7-.2-.9.2l-1.3 1.6c-.2.3-.5.3-.9.1a10 10 0 0 1-5-4.4c-.4-.6.4-.6 1.1-2 .1-.3.1-.5 0-.7z" fill="#159447"/></symbol>
 </defs>
</svg>

<!-- ========= INTRO ========= -->
<div id="intro" aria-hidden="true">
 <canvas id="iCanvas"></canvas>
 <div class="floor"></div>
 <div class="stage" id="stage">
  <svg id="iSwoosh" viewBox="0 0 560 250">
   <path d="M318 30C190 30 74 86 60 204L86 204C100 112 200 48 318 42Z" fill="url(#gChrome)"/>
   <path d="M312 54C204 58 120 108 104 200L122 200C140 126 214 74 312 64Z" fill="url(#gChrome)" opacity=".9"/>
   <path d="M306 76C246 78 196 94 150 126L156 130C200 100 248 88 306 82Z" fill="url(#gOr)"/>
  </svg>
  <svg viewBox="0 0 560 250" id="iWordSvg">
   <defs><linearGradient id="gShine" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#fff" stop-opacity="0"/><stop offset=".5" stop-color="#fff" stop-opacity=".95"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></linearGradient>
    <clipPath id="cWord"><g transform="translate(60 0) skewX(-12)"><path d="M112 84H206Q232 84 232 110V170Q232 196 206 196H112Z"/><path d="M364 84H270Q244 84 244 110V170Q244 196 270 196H364V168H280Q274 168 274 162V118Q274 112 280 112H364Z"/><path d="M496 84H402Q376 84 376 110V170Q376 196 402 196H496V168H412Q406 168 406 162V118Q406 112 412 112H496Z"/></g></clipPath></defs>
   <g id="iWord">
    <use href="#dccWord" width="560" height="250"/>
    <g clip-path="url(#cWord)"><rect id="shine" x="-200" y="40" width="120" height="180" fill="url(#gShine)" transform="skewX(-20)"/></g>
   </g>
  </svg>
  <div id="iShadow"></div>
  <div id="iTruck" class="moving lit"><svg viewBox="0 0 420 140"><use href="#truck"/></svg></div>
  <svg id="iT34" viewBox="0 0 560 250" style="pointer-events:none;z-index:4"><use href="#truck34" x="222" y="-34" width="224" height="123"/></svg>
  <svg id="iTag" viewBox="0 0 560 250" style="pointer-events:none">
   <text class="t1" x="334" y="232" text-anchor="middle" font-family="Saira,sans-serif" font-weight="700" font-size="17" fill="#f7841e">EXPRESS <tspan fill="#d9e1ea">LOGISTICS</tspan></text>
   <g class="t2"><path d="M150 256H196M472 256H518" stroke="#f7841e" stroke-width="2"/><text x="334" y="262" text-anchor="middle" font-family="Cairo,sans-serif" font-weight="700" font-size="17" fill="#dfe7f1">شركة دي سي سي للخدمات اللوجستية</text></g>
  </svg>
 </div>
 <button class="skip" id="skip" data-i="skip">Skip</button>
</div>

<!-- ========= HEADER ========= -->
<header>
 <nav class="nav" aria-label="Main">
  <a class="brand" href="#top" aria-label="DCC Express Logistics"><svg viewBox="40 -22 520 268"><use href="#logo" y="-20" width="560" height="300"/></svg></a>
  <div class="links" id="links">
   <a href="#about" data-i="n_about">About</a><a href="#services" data-i="n_services">Services</a><a href="#network" data-i="n_network">Network</a><a href="#transport" data-i="n_transport">Transport</a><a href="#partners" data-i="n_partners">Partners</a><a href="#why" data-i="n_why">Why DCC</a><a href="#contact" data-i="n_contact">Contact</a>
  </div>
  <button class="lang" id="lang" aria-label="Switch language">عربي</button>
  <a class="btn btn-or navcta" href="#contact" data-i="quote">Get a quote</a>
  <button class="menu" id="menu" aria-label="Menu" aria-expanded="false"><svg width="22" height="22" viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18" stroke="#fff" stroke-width="2" stroke-linecap="round"/></svg></button>
 </nav>
</header>

<main id="top">
<!-- ========= HERO ========= -->
<section class="hero" id="hero">
 <canvas id="trails"></canvas>
 <div class="sky"><svg viewBox="0 0 1600 300" preserveAspectRatio="xMidYMax slice" id="skyline"></svg></div>
 <div class="road"><i></i><i></i><i></i></div>
 <div class="hero-in">
  <div>
   <div class="kick rv"><b></b><span data-i="h_kick">Customs clearance · Transportation · Logistics solutions</span></div>
   <h1 class="rv d1" data-i="h_title" data-html>Your cargo, <em>cleared</em> and moving across the Gulf.</h1>
   <p class="lead rv d2" data-i="h_lead">DCC Express Logistics handles customs processing, land transport and end-to-end coordination for importers, exporters and industrial clients — built around speed, compliance, experience and clear communication.</p>
   <div class="ctas rv d3">
    <a class="btn btn-wa waLink" href="<?= e($waLink) ?>" target="_blank" rel="noopener"><svg viewBox="0 0 32 32"><use href="#iWa"/></svg><span data-i="h_cta1">Chat on WhatsApp</span></a>
    <a class="btn btn-ghost" href="#services" data-i="h_cta2">Explore services</a>
   </div>
   <div class="vals rv d3"><span data-i="v1">Speed</span><span data-i="v2">Compliance</span><span data-i="v3">Experience</span><span data-i="v4">Clear communication</span></div>
  </div>
  <div class="cwrap" id="cwrap">
   <div>
    <div class="box"><div class="rot" id="rot">
     <div class="face f-front corr"><svg class="mk" viewBox="120 78 425 128"><use href="#dccWord" width="560" height="250"/></svg><small>EXPRESS LOGISTICS</small></div>
     <div class="face f-back corr"></div>
     <div class="face f-right"></div><div class="face f-left"></div>
     <div class="face f-top"></div><div class="face f-bot"></div>
    </div></div>
    <div class="cshadow"></div>
   </div>
  </div>
 </div>
</section>

<!-- ========= ABOUT + SERVICES ========= -->
<section class="band light" id="about">
 <div class="wrap">
  <div class="about">
   <div class="rv"><div class="eyebrow" data-i="a_eye">Who we are</div><h2 data-i="a_title">A logistics partner built for speed and compliance.</h2></div>
   <div class="rv d1"><p class="lead" data-i="a_text">DCC Express Logistics is a professional logistics partner specializing in customs clearance, transportation and end-to-end logistics coordination. We support importers, exporters and industrial/commercial clients with practical solutions built around speed, compliance, experience and clear communication.</p>
    <div class="trio"><span data-i="t1">Confident</span><span data-i="t2">Professional</span><span data-i="t3">Experienced</span></div></div>
  </div>
  <div class="eyebrow rv" id="services" data-i="s_eye">Core services</div>
  <div class="svc">
   <article class="card tilt rv"><div class="ico"><svg><use href="#iCustoms"/></svg></div><h3 data-i="s1t">Customs clearance</h3><p data-i="s1p">Professional customs processing and shipment coordination.</p></article>
   <article class="card tilt rv d1"><div class="ico"><svg><use href="#icTruck"/></svg></div><h3 data-i="s2t">Transportation</h3><p data-i="s2p">Land transportation solutions for domestic and cross-border movements.</p></article>
   <article class="card tilt rv d2"><div class="ico"><svg><use href="#iPort"/></svg></div><h3 data-i="s3t">Port &amp; border operations</h3><p data-i="s3p">Coordination across Saudi ports, border crossings and selected UAE gateways.</p></article>
   <article class="card tilt rv d3"><div class="ico"><svg><use href="#iRoute"/></svg></div><h3 data-i="s4t">Logistics coordination</h3><p data-i="s4p">From collection to delivery, with clear operational follow-up.</p></article>
  </div>
 </div>
</section>

<!-- ========= NETWORK ========= -->
<section class="band net" id="network">
 <div class="wrap">
  <div class="rv"><div class="eyebrow" data-i="n_eye">Customs clearance network</div><h2 data-i="n_title">Land borders, seaports and airports — one network.</h2></div>
  <div class="net-g">
   <div>
    <div class="reg rv"><h3><i style="background:#4f9cff;box-shadow:0 0 12px #4f9cff"></i><span data-i="ksa_t">Saudi Arabia</span></h3><p data-i="ksa_p">DCC provides customs clearance services through a broad operational network covering land border crossings, seaports and airports across the Kingdom.</p></div>
    <div class="reg rv d1"><h3><i style="background:var(--or);box-shadow:0 0 12px var(--or)"></i><span data-i="uae_t">United Arab Emirates</span></h3><p data-i="uae_p">Our cross-border coverage also extends to Al Ghuwaifat Border Crossing and UAE seaports, supporting movements between Saudi Arabia and the UAE.</p></div>
    <div class="corr-chip rv d2"><strong><span data-i="c_ksa">Saudi Arabia</span><svg viewBox="0 0 46 20"><path d="M2 6h38l-5-4M44 14H6l5 4" stroke="#f4aa22" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg><span data-i="c_uae">GCC</span></strong><span data-i="c_sub">Customs clearance · Ports · Border coordination</span></div>
   </div>
   <div class="mapbox rv d1">
    <div class="map3d" id="map3d"><svg id="map" viewBox="0 0 810 700" role="img" aria-label="Map of the Saudi–UAE customs and transport corridor"></svg></div>
    <div class="legend"><span><i style="background:#4f9cff"></i><b data-i="lg1">Saudi Arabia</b></span><span><i style="background:var(--or)"></i><b data-i="lg2">GCC states</b></span><span><i style="background:#fff"></i><b data-i="lg3">Gateways: land, sea, air</b></span></div>
   </div>
  </div>
 </div>
</section>

<!-- ========= TRANSPORT ========= -->
<section class="band" id="transport" style="background:var(--navy)">
 <div class="wrap">
  <div class="tr-top">
   <div class="rv"><div class="eyebrow" data-i="tr_eye">Transportation &amp; logistics</div><h2 data-i="tr_title">The right truck, the right route, the right plan.</h2></div>
   <div class="rv d1"><h3 data-i="tr_h">Dependable transportation coordination</h3><p data-i="tr_p">DCC provides dependable transportation coordination for cargo moving within Saudi Arabia and across the Saudi–UAE corridor. Our approach focuses on selecting the appropriate vehicle, route and operational plan according to cargo type, weight, dimensions and delivery requirements.</p></div>
  </div>
  <div class="ctr">
   <div class="cont rv"><div class="cbox"><div class="inside"><svg viewBox="0 0 48 48"><use href="#icTruck"/></svg></div><div class="door l"></div><div class="door r"></div></div><h3 data-i="c1t">Land transport</h3><p data-i="c1p">Flexible truck solutions for general, industrial and project cargo.</p></div>
   <div class="cont rv d1"><div class="cbox"><div class="inside"><svg viewBox="0 0 48 48"><use href="#iCorr"/></svg></div><div class="door l"></div><div class="door r"></div></div><h3 data-i="c2t">Cross-border</h3><p data-i="c2p">Saudi–UAE coordination with customs and border procedures.</p></div>
   <div class="cont rv d2"><div class="cbox"><div class="inside"><svg viewBox="0 0 48 48"><use href="#iRoute"/></svg></div><div class="door l"></div><div class="door r"></div></div><h3 data-i="c3t">Delivery control</h3><p data-i="c3p">Operational follow-up from pickup through final delivery.</p></div>
  </div>
 </div>
</section>

<!-- ========= PARTNERS ========= -->
<section class="band light" id="partners">
 <div class="wrap">
  <div class="rv" style="text-align:center"><div class="eyebrow" style="justify-content:center" data-i="p_eye">Success partners</div><h2 data-i="p_title">Trusted by leading names in the region.</h2><p class="lead" style="margin:14px auto 0" data-i="p_text">We are proud of the trust a group of companies and institutions place in our services. The names below are among our success partners.</p></div>
  <div class="ring-stage" id="ringStage"><div class="ring" id="ring"></div></div>
 </div>
</section>

<!-- ========= WHY ========= -->
<section class="band" id="why" style="background:linear-gradient(180deg,var(--navy),#081d3a)">
 <div class="wrap">
  <div class="rv"><div class="eyebrow" data-i="w_eye">Why DCC</div><h2 data-i="w_title">Clearance, transport and coordination — in one workflow.</h2></div>
  <div class="why">
   <div class="wi rv"><svg><use href="#iReach"/></svg><h3 data-i="w1t">Nationwide reach</h3><p data-i="w1p">Customs clearance coverage across Saudi land, sea and air gateways.</p></div>
   <div class="wi rv d1"><svg><use href="#iCorr"/></svg><h3 data-i="w2t">Saudi–UAE corridor</h3><p data-i="w2p">Operational support through Al Ghuwaifat and UAE seaports.</p></div>
   <div class="wi rv d2"><svg><use href="#iLink"/></svg><h3 data-i="w3t">Integrated service</h3><p data-i="w3p">Clearance + transportation + logistics coordination in one workflow.</p></div>
   <div class="wi rv d3"><svg><use href="#iChat"/></svg><h3 data-i="w4t">Reliable communication</h3><p data-i="w4p">Fast updates, clear documentation and practical problem solving.</p></div>
  </div>
 </div>
</section>

<!-- ========= CONTACT ========= -->
<section class="band contact" id="contact">
 <div class="wrap">
  <div class="rv"><div class="eyebrow" data-i="ct_eye">Contact</div><h2 data-i="ct_title">Move your next shipment with DCC.</h2></div>
  <div class="ct-g">
   <form id="qf" class="rv" novalidate>
    <label><span data-i="f_name">Name</span><input id="f_name" autocomplete="name"></label>
    <label><span data-i="f_co">Company</span><input id="f_co" autocomplete="organization"></label>
    <label class="full"><span data-i="f_svc">Service</span><select id="f_svc"><option value="0" data-i="o1">Customs clearance</option><option value="1" data-i="o2">Transportation</option><option value="2" data-i="o3">Port &amp; border operations</option><option value="3" data-i="o4">Logistics coordination</option><option value="4" data-i="o5">Clearance + transport (full service)</option></select></label>
    <label><span data-i="f_from">From</span><input id="f_from"></label>
    <label><span data-i="f_to">To</span><input id="f_to"></label>
    <label class="full"><span data-i="f_cargo">Cargo details (type, weight, dimensions)</span><textarea id="f_cargo"></textarea></label>
    <a class="btn btn-wa waLink" id="sendWa" href="<?= e($waLink) ?>" target="_blank" rel="noopener"><svg viewBox="0 0 32 32"><use href="#iWa"/></svg><span data-i="f_send">Send request on WhatsApp</span></a>
    <p class="fnote" data-i="f_note">Your details open as a ready-to-send WhatsApp message — nothing is stored on this site.</p>
   </form>
   <div class="loc rv d1">
    <?php if ($c['maps_embed']): ?><iframe class="gmap" src="<?= e($c['maps_embed']) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Map"></iframe><?php else: ?><div class="minimap"><div class="grid"></div><div class="roadl"></div><div class="pin3d"><span class="ripple"></span><span class="ripple b"></span><span class="pin-sh"></span><span class="pin"><span class="head"></span></span></div></div><?php endif; ?>
    <div class="loc-b">
     <h3 data-i="l_t">Our office</h3>
     <p class="addr"><?= e($addr) ?></p>
     <a class="c-line" href="<?= e($waLink) ?>" target="_blank" rel="noopener"><svg viewBox="0 0 32 32"><use href="#iWa"/></svg><span class="waNum"><?= e($waDisplay) ?></span></a>
     <?php if ($c['phone']): ?><a class="c-line" href="tel:<?= e($telRaw) ?>"><svg viewBox="0 0 24 24"><use href="#iPhone"/></svg><span><?= e($c['phone']) ?></span></a><?php endif; ?>
     <?php if ($c['email']): ?><a class="c-line" href="mailto:<?= e($c['email']) ?>"><svg viewBox="0 0 24 24"><use href="#iMail"/></svg><span><?= e($c['email']) ?></span></a><?php endif; ?>
     <a class="btn btn-or mapLink" href="<?= e($c['maps_url']) ?>" target="_blank" rel="noopener" data-i="l_btn">Open in Google Maps</a>
    </div>
   </div>
  </div>
 </div>
</section>
</main>

<footer>
 <div class="ft">
  <svg viewBox="40 -22 520 300"><use href="#logo" y="-20" width="560" height="300"/><path d="M150 266H196M472 266H518" stroke="#f7841e" stroke-width="2"/><text x="334" y="272" text-anchor="middle" font-family="Cairo,sans-serif" font-weight="700" font-size="17" fill="#a9b8cb">شركة دي سي سي للخدمات اللوجستية</text></svg>
  <span class="tg" data-i="ft_tg">Confident · Professional · Experienced</span>
  <span class="ft-c"><a href="<?= e($waLink) ?>" target="_blank" rel="noopener"><?= e($waDisplay) ?></a><?php if ($c['phone'] && ltrim($telRaw, '+') !== $waDigits): ?><a href="tel:<?= e($telRaw) ?>"><?= e($c['phone']) ?></a><?php endif; ?><?php if ($c['email']): ?><a href="mailto:<?= e($c['email']) ?>"><?= e($c['email']) ?></a><?php endif; ?></span>
  <span>© <?= date('Y') ?> <span data-i="ft_c">DCC Express Logistics. Customs clearance &amp; transportation.</span></span>
 </div>
</footer>

<!-- ========= FLOATING 3D BUTTONS ========= -->
<div class="fabs">
 <button class="fab fab-loc" id="locBtn" aria-label="Office location" aria-expanded="false">
  <span class="ground"><span class="ripple"></span><span class="ripple b"></span></span>
  <span class="pinbox"><span class="pin-sh"></span><span class="pin"><span class="head"></span></span></span>
  <span class="tip" data-i="tip_loc">Find our office</span>
 </button>
 <a class="fab waLink" href="<?= e($waLink) ?>" target="_blank" rel="noopener" aria-label="WhatsApp">
  <span class="wa-ring"></span><span class="wa-ring b"></span>
  <span class="coin"><i class="bk"></i><i style="transform:translateZ(-2px)"></i><i style="transform:translateZ(-4px)"></i><i style="transform:translateZ(-6px)"></i><i style="transform:translateZ(-8px)"></i><i class="fc"><svg viewBox="0 0 32 32"><use href="#iWa"/></svg></i></span>
  <span class="tip" data-i="tip_wa">Chat with us</span>
 </a>
</div>
<div class="pop" id="pop" role="dialog" aria-label="Office location">
 <button class="x" id="popX" aria-label="Close">×</button>
 <?php if ($c['maps_embed']): ?><iframe class="gmap" src="<?= e($c['maps_embed']) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Map"></iframe><?php else: ?><div class="minimap"><div class="grid"></div><div class="roadl"></div><div class="pin3d"><span class="ripple"></span><span class="ripple b"></span><span class="pin-sh"></span><span class="pin"><span class="head"></span></span></div></div><?php endif; ?>
 <div class="loc-b"><h3 data-i="l_t">Our office</h3><p class="addr"><?= e($addr) ?></p><a class="btn btn-or mapLink" href="<?= e($c['maps_url']) ?>" target="_blank" rel="noopener" data-i="l_btn">Open in Google Maps</a></div>
</div>

<script>window.DCC = <?= json_encode($js, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>;</script>
<script src="assets/js/main.js?v=<?= $v ?>" defer></script>
</body>
</html>
