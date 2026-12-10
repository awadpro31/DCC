<?php
$c = require __DIR__ . '/config.php';
$u = rtrim($c['site_url'] ?? '', '/');
header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
  <url><loc><?= htmlspecialchars($u . '/', ENT_XML1) ?></loc><lastmod><?= date('Y-m-d', filemtime(__DIR__ . '/index.php')) ?></lastmod><priority>1.0</priority></url>
</urlset>
