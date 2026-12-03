<?php require __DIR__.'/inc/db.php';header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
echo '<url><loc>'.SITE_URL.'/</loc><changefreq>daily</changefreq><priority>1.0</priority></url>';
foreach($db->query("SELECT id,title FROM products ORDER BY id DESC LIMIT 5000") as $p)echo '<url><loc>'.e(SITE_URL.purl($p)).'</loc><changefreq>weekly</changefreq><priority>0.8</priority></url>';
echo '</urlset>';
