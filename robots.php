<?php
$c = require __DIR__ . '/config.php';
header('Content-Type: text/plain; charset=utf-8');
echo "User-agent: *\nAllow: /\nDisallow: /config.php\nSitemap: " . rtrim($c['site_url'] ?? '', '/') . "/sitemap.xml\n";
