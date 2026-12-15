<?php
declare(strict_types=1);
require_once __DIR__ . '/includes_storage.php';

$sessionKey = normalize_session($_GET['s'] ?? 'morning');
$sessionMeta = SESSIONS[$sessionKey];

$customPng = __DIR__ . '/assets/cert-' . $sessionKey . '.png';
if (is_file($customPng)) {
    header('Content-Type: image/png');
    header('Cache-Control: public, max-age=86400');
    readfile($customPng);
    exit;
}

header('Content-Type: image/svg+xml; charset=utf-8');
header('Cache-Control: public, max-age=86400');

$focus = e($sessionMeta['focus']);
$time = e($sessionMeta['time']);
?>
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 2000 1414" width="2000" height="1414">
  <defs>
    <linearGradient id="maroonGrad" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="#8b161b"/>
      <stop offset="55%" stop-color="#6e0f13"/>
      <stop offset="100%" stop-color="#45070a"/>
    </linearGradient>
    <linearGradient id="goldGrad" x1="0" y1="0" x2="1" y2="0">
      <stop offset="0%" stop-color="#b68921"/>
      <stop offset="50%" stop-color="#f5df8e"/>
      <stop offset="100%" stop-color="#b68921"/>
    </linearGradient>
  </defs>

  <rect width="2000" height="1414" fill="#fbf7ef"/>
  <rect x="44" y="44" width="1912" height="1326" fill="none" stroke="url(#goldGrad)" stroke-width="8"/>
  <rect x="64" y="64" width="1872" height="1286" fill="none" stroke="#6e0f13" stroke-width="3"/>

  <polygon points="44,44 380,44 44,320" fill="url(#maroonGrad)"/>
  <line x1="44" y1="336" x2="396" y2="44" stroke="url(#goldGrad)" stroke-width="6"/>

  <polygon points="1956,44 1620,44 1956,320" fill="url(#maroonGrad)"/>
  <line x1="1956" y1="336" x2="1604" y2="44" stroke="url(#goldGrad)" stroke-width="6"/>

  <polygon points="44,1370 420,1370 44,1060" fill="url(#maroonGrad)"/>
  <line x1="44" y1="1044" x2="438" y2="1370" stroke="url(#goldGrad)" stroke-width="6"/>

  <polygon points="1956,1370 1580,1370 1956,1060" fill="url(#maroonGrad)"/>
  <line x1="1956" y1="1044" x2="1562" y2="1370" stroke="url(#goldGrad)" stroke-width="6"/>

  <text x="1040" y="185" text-anchor="middle" font-family="Georgia, serif" font-size="52" font-weight="700" fill="#5e0f13">
    Northwestern Visayan Colleges
  </text>
  <text x="1040" y="242" text-anchor="middle" font-family="Arial, sans-serif" font-size="28" font-weight="700" letter-spacing="3" fill="#2b2121">
    COLLEGE OF TOURISM AND HOSPITALITY MANAGEMENT
  </text>

  <text x="1040" y="375" text-anchor="middle" font-family="Georgia, serif" font-size="58" font-weight="700" letter-spacing="2" fill="#1e1616">
    CERTIFICATE OF PARTICIPATION
  </text>
  <text x="1040" y="475" text-anchor="middle" font-family="Georgia, serif" font-size="38" fill="#3a2d2d">
    This certificate is proudly presented to
  </text>

  <line x1="560" y1="785" x2="1520" y2="785" stroke="url(#goldGrad)" stroke-width="4"/>

  <text x="1040" y="865" text-anchor="middle" font-family="Georgia, serif" font-size="30" fill="#2b2121">
    In recognition of their participation in the SEMINAR ON RISK MANAGEMENT: FOOD SAFETY AND CYBER HYGIENE 101
  </text>
  <text x="1040" y="910" text-anchor="middle" font-family="Georgia, serif" font-size="30" fill="#2b2121">
    held at Northwestern Visayan Colleges, on November 17, 2026, from <?= $time ?>.
  </text>
  <text x="1040" y="985" text-anchor="middle" font-family="Georgia, serif" font-size="29" fill="#2b2121">
    This certificate is awarded in recognition of their participation and commitment to learning about
  </text>
  <text x="1040" y="1026" text-anchor="middle" font-family="Georgia, serif" font-size="30" font-weight="700" fill="#5e0f13">
    <?= $focus ?> in the tourism and hospitality industry.
  </text>

  <text x="1040" y="1115" text-anchor="middle" font-family="Georgia, serif" font-size="28" fill="#3a2d2d">
    Given this 17th day of November 2026 at Northwestern Visayan Colleges, Kalibo, Aklan.
  </text>

  <line x1="790" y1="1245" x2="1290" y2="1245" stroke="#5e0f13" stroke-width="2"/>
  <text x="1040" y="1285" text-anchor="middle" font-family="Arial, sans-serif" font-size="26" font-weight="700" fill="#1e1616">
    RAFAEL I. DELA CRUZ LPT, MBA
  </text>
  <text x="1040" y="1318" text-anchor="middle" font-family="Arial, sans-serif" font-size="22" fill="#4a3d3d">
    CTHM DEAN
  </text>
</svg>