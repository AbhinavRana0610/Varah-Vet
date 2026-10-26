<?php
// Builds sitemap.xml from the pages that actually exist on disk.
// Run from the site root:  php tools/generate-sitemap.php
// Re-run whenever pages are added, removed or edited.

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$base_url = 'https://varahvet.org/';
$root     = dirname(__DIR__);

// Root pages that are real, indexable pages ('' = homepage, served from index.php)
$root_pages = [
    ''                                                  => 1.00,
    'about-us.php'                                      => 0.80,
    'product.php'                                       => 0.80,
    'products.php'                                      => 0.80,
    'animal-feed-supplements.php'                       => 0.80,
    'dairy-cattle-feed-supplements.php'                 => 0.80,
    'animal-nutrition-supplements.php'                  => 0.80,
    'export-animal-feed-supplements.php'                => 0.80,
    'private-label-animal-feed-supplement.php'          => 0.80,
    'calcium-liquid.php'                                => 0.80,
    'livestock-feed-supplements.php'                    => 0.80,
    'chick-feed-supplements.php'                        => 0.80,
    'poultry-feed-supplements.php'                      => 0.80,
    'growth-promoter-supplements.php'                   => 0.80,
    'mineral-mixture.php'                               => 0.80,
    'cattle-and-poultry-feed.php'                       => 0.80,
    'contract-manufacturer-of-animal-feed-supplement.php' => 0.80,
    'blog.php'                                          => 0.64,
    'contact-us.php'                                    => 0.64,
    'locations.php'                                     => 0.64,
    'site-map.php'                                      => 0.40,
    'privacy-policy.php'                                => 0.30,
    'terms-and-condition.php'                           => 0.30,
    'disclaimer.php'                                    => 0.30,
    'pdf/cattle-catalogue.pdf'                          => 0.50,
    'pdf/poultry-catalogue.pdf'                         => 0.50,
];

// Pages inside every location folder (index.php is left out: .htaccess 301s it to animal-feed-supplements.php)
$location_pages = [
    'animal-feed-supplements.php'              => 0.70,
    'dairy-cattle-feed-supplements.php'        => 0.60,
    'animal-nutrition-supplements.php'         => 0.60,
    'export-animal-feed-supplements.php'       => 0.60,
    'private-label-animal-feed-supplement.php' => 0.60,
    'calcium-liquid.php'                       => 0.60,
    'livestock-feed-supplements.php'           => 0.60,
    'chick-feed-supplements.php'               => 0.60,
    'poultry-feed-supplements.php'             => 0.60,
    'growth-promoter-supplements.php'          => 0.60,
    'mineral-mixture.php'                      => 0.60,
    'blog.php'                                 => 0.50,
];

// Last change of a page = newest of the page itself and the shared files it includes
function last_modified($files)
{
    $time = 0;
    foreach ($files as $file) {
        if (is_file($file)) {
            $time = max($time, filemtime($file));
        }
    }
    return gmdate('Y-m-d', $time);
}

function url_for($base_url, $path)
{
    return $base_url . implode('/', array_map('rawurlencode', explode('/', $path)));
}

$entries = [];
$shared  = [$root . '/header.php', $root . '/footer.php', $root . '/schema.php'];

foreach ($root_pages as $path => $priority) {
    $file = $root . '/' . ($path === '' ? 'index.php' : $path);
    if (!is_file($file)) {
        fwrite(STDERR, "Skipped (file not found): $path\n");
        continue;
    }
    $deps = substr($file, -4) === '.php' ? array_merge([$file], $shared) : [$file];
    $entries[] = [url_for($base_url, $path), last_modified($deps), $priority];
}

// A location folder is any folder that has its own animal-feed-supplements.php
$folders = [];
foreach (scandir($root) as $name) {
    if ($name[0] !== '.' && is_file("$root/$name/animal-feed-supplements.php")) {
        $folders[] = $name;
    }
}
natcasesort($folders);

foreach ($folders as $folder) {
    $dir    = "$root/$folder";
    $shared = ["$dir/header.php", "$dir/footer.php", $root . '/schema.php'];
    foreach ($location_pages as $page => $priority) {
        if (!is_file("$dir/$page")) {
            fwrite(STDERR, "Skipped (file not found): $folder/$page\n");
            continue;
        }
        $entries[] = [url_for($base_url, "$folder/$page"), last_modified(array_merge(["$dir/$page"], $shared)), $priority];
    }
}

$xml  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
$xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($entries as [$loc, $lastmod, $priority]) {
    $xml .= "<url>\n";
    $xml .= '  <loc>' . htmlspecialchars($loc, ENT_XML1) . "</loc>\n";
    $xml .= "  <lastmod>$lastmod</lastmod>\n";
    $xml .= '  <priority>' . number_format($priority, 2) . "</priority>\n";
    $xml .= "</url>\n";
}
$xml .= "</urlset>\n";

file_put_contents($root . '/sitemap.xml', $xml);
echo count($entries) . ' URLs written to sitemap.xml (' . count($folders) . " location folders)\n";
