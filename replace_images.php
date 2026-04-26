<?php
$file = $argv[1];
if (!$file || !file_exists($file)) die("File not found\n");
$content = file_get_contents($file);

// Replace SITE_URL . 'scrapper/imgs/' . $var['field']
$content = preg_replace("/SITE_URL\s*\.\s*'scrapper\/imgs\/'\s*\.\s*([\$][a-zA-Z0-9_\[\]'\"-]+)/", "get_image_path($1)", $content);

// Replace SITE_URL.'scrapper/imgs/'....
$content = preg_replace("/SITE_URL\s*\.\s*\"scrapper\/imgs\/\"\s*\.\s*([\$][a-zA-Z0-9_\[\]'\"-]+)/", "get_image_path($1)", $content);

// Variants with single quotes around the whole string part
$content = preg_replace("/SITE_URL\s*\.\s*'scrapper\/imgs\/'\s*\.\s*([\$][a-zA-Z0-9_]+\['[a-zA-Z0-9_]+'\])/", "get_image_path($1)", $content);

// Also handle config_item('base_url')
$content = preg_replace("/config_item\('base_url'\)\s*\.\s*'scrapper\/imgs\/'\s*\.\s*([\$][a-zA-Z0-9_\[\]'\"-]+)/", "get_image_path($1)", $content);

// Also handle just 'scrapper/imgs/' without dots if any (unlikely in PHP but just in case)

file_put_contents($file, $content);
echo "Done\n";
