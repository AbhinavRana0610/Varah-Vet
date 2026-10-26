<?php
// Breadcrumb + structured data (BreadcrumbList, Product, WebSite, Organization).
// Included at the end of every header.php, so it runs once per page right below the navbar.

if (!function_exists('vv_schema_render')) {

function vv_schema_render($page_title, $description)
{
    $domain = 'https://varahvet.org/';
    $org_id = $domain . '#organization';

    // Path of the current page relative to the site root, e.g. "west-bengal/calcium-liquid.php"
    $root   = str_replace('\\', '/', __DIR__);
    $script = str_replace('\\', '/', realpath($_SERVER['SCRIPT_FILENAME']));
    if (strpos($script, $root . '/') !== 0) return;
    $rel    = substr($script, strlen($root) + 1);
    $file   = basename($rel);
    $folder = strpos($rel, '/') !== false ? dirname($rel) : '';
    $prefix = $folder === '' ? '' : '../';

    $url = function ($path) use ($domain) {
        return $domain . implode('/', array_map('rawurlencode', explode('/', $path)));
    };

    $products = [
        'animal-feed-supplements.php'              => ['Animal Feed Supplements', 'images/animal-feed-supplements.webp'],
        'animal-nutrition-supplements.php'         => ['Animal Nutrition Supplements', 'images/animal-nutrition-supplements.webp'],
        'calcium-liquid.php'                       => ['Calcium Liquid', 'images/calcium-liquid.webp'],
        'chick-feed-supplements.php'               => ['Chick Feed Supplements', 'images/chick-feed-supplements.webp'],
        'dairy-cattle-feed-supplements.php'        => ['Dairy Cattle Feed Supplements', 'images/dairy-cattle-feed-supplements.webp'],
        'export-animal-feed-supplements.php'       => ['Export Animal Feed Supplements', 'images/multivitamin-export.webp'],
        'growth-promoter-supplements.php'          => ['Growth Promoter Supplements', 'images/growth-promoter-supplements.webp'],
        'livestock-feed-supplements.php'           => ['Livestock Feed Supplements', 'images/livestock-feed-supplements.webp'],
        'mineral-mixture.php'                      => ['Mineral Mixture', 'images/mineral-mixture.webp'],
        'poultry-feed-supplements.php'             => ['Poultry Feed Supplements', 'images/poultry-feed-supplements.webp'],
        'private-label-animal-feed-supplement.php' => ['Private Label Animal Feed Supplements', 'images/private-label-vitamin-supplement.webp'],
        'cattle-and-poultry-feed.php'              => ['Cattle and Poultry Feed', 'images/cattle.webp'],
    ];

    $pages = [
        'about-us.php'            => 'About Us',
        'blog.php'                => 'Blog',
        'contact-us.php'          => 'Contact Us',
        'contract-manufacturer-of-animal-feed-supplement.php' => 'Contract Manufacturing',
        'disclaimer.php'          => 'Disclaimer',
        'locations.php'           => 'Locations',
        'privacy-policy.php'      => 'Privacy Policy',
        'product.php'             => 'Product Range',
        'products.php'            => 'Products',
        'search.php'              => 'Search',
        'site-map.php'            => 'Sitemap',
        'terms-and-condition.php' => 'Terms and Conditions',
    ];

    $cities = [
    'abuja' => 'Abuja',
    'addis-ababa' => 'Addis Ababa',
    'afghanistan' => 'Afghanistan',
    'albania' => 'Albania',
    'algeria' => 'Algeria',
    'angola' => 'Angola',
    'ankara' => 'Ankara',
    'antananarivo' => 'Antananarivo',
    'argentina' => 'Argentina',
    'armenia' => 'Armenia',
    'astana' => 'Astana',
    'asuncion' => 'Asunción',
    'athens' => 'Athens',
    'australia' => 'Australia',
    'austria' => 'Austria',
    'azerbaijan' => 'Azerbaijan',
    'baghdad' => 'Baghdad',
    'baku' => 'Baku',
    'balikesir' => 'Balıkesir',
    'bamako' => 'Bamako',
    'bandung' => 'Bandung',
    'bangkok' => 'Bangkok',
    'bangladesh' => 'Bangladesh',
    'bangui' => 'Bangui',
    'barbados' => 'Barbados',
    'beijing' => 'Beijing',
    'beirut' => 'Beirut',
    'belarus' => 'Belarus',
    'belgium' => 'Belgium',
    'belgorod' => 'Belgorod',
    'belize' => 'Belize',
    'benin' => 'Benin',
    'berlin' => 'Berlin',
    'bhutan' => 'Bhutan',
    'binh-phuoc' => 'Binh Phuoc',
    'bishkek' => 'Bishkek',
    'bogota' => 'Bogota',
    'bolivia' => 'Bolivia',
    'bolu' => 'Bolu',
    'bosnia-and-herzegovina' => 'Bosnia and Herzegovina',
    'botswana' => 'Botswana',
    'brasilia' => 'Brasília',
    'bratislava' => 'Bratislava',
    'brazil' => 'Brazil',
    'brazzaville' => 'Brazzaville',
    'brussels' => 'Brussels',
    'bucharest' => 'Bucharest',
    'budapest' => 'Budapest',
    'buenos-aires' => 'Buenos Aires',
    'bulgaria' => 'Bulgaria',
    'buriram' => 'Buriram',
    'burkina-faso' => 'Burkina Faso',
    'burundi' => 'Burundi',
    'california' => 'California',
    'cambodia' => 'Cambodia',
    'cameroon' => 'Cameroon',
    'canada' => 'Canada',
    'canberra' => 'Canberra',
    'cape-verde' => 'Cape Verde',
    'caracas' => 'Caracas',
    'central-african-republic' => 'Central African Republic',
    'chachoengsao' => 'Chachoengsao',
    'chad' => 'Chad',
    'chattogram' => 'Chattogram',
    'chiba' => 'Chiba',
    'chile' => 'Chile',
    'china' => 'China',
    'colombia' => 'Colombia',
    'colorado' => 'Colorado',
    'comoros' => 'Comoros',
    'conakry' => 'Conakry',
    'copenhagen' => 'Copenhagen',
    'costa-rica' => 'Costa Rica',
    'croatia' => 'Croatia',
    'cuba' => 'Cuba',
    'cyprus' => 'Cyprus',
    'czechia' => 'Czechia',
    'democratic-republic-of-the-congo' => 'DR Congo',
    'dakar' => 'Dakar',
    'damascus' => 'Damascus',
    'denmark' => 'Denmark',
    'dhaka' => 'Dhaka',
    'djibouti' => 'Djibouti',
    'dodoma' => 'Dodoma',
    'doha' => 'Doha',
    'dominica' => 'Dominica',
    'dominican-republic' => 'Dominican Republic',
    'dublin' => 'Dublin',
    'ecuador' => 'Ecuador',
    'egypt' => 'Egypt',
    'el-salvador' => 'El Salvador',
    'equatorial-guinea' => 'Equatorial Guinea',
    'eritrea' => 'Eritrea',
    'estonia' => 'Estonia',
    'eswatini' => 'Eswatini',
    'ethiopia' => 'Ethiopia',
    'fiji' => 'Fiji',
    'finland' => 'Finland',
    'florida' => 'Florida',
    'france' => 'France',
    'gabon' => 'Gabon',
    'gaborone' => 'Gaborone',
    'gambia' => 'Gambia',
    'georgetown' => 'Georgetown',
    'georgia' => 'Georgia',
    'germany' => 'Germany',
    'ghana' => 'Ghana',
    'greece' => 'Greece',
    'guatemala' => 'Guatemala',
    'guinea-bissau' => 'Guinea-Bissau',
    'guinea' => 'Guinea',
    'guyana' => 'Guyana',
    'haiti' => 'Haiti',
    'hanoi' => 'Hanoi',
    'harare' => 'Harare',
    'havana' => 'Havana',
    'helsinki' => 'Helsinki',
    'ho-chi-minh' => 'Ho Chi Minh',
    'honduras' => 'Honduras',
    'hungary' => 'Hungary',
    'ibaraki' => 'Ibaraki',
    'iceland' => 'Iceland',
    'illinois' => 'Illinois',
    'india' => 'India',
    'indonesia' => 'Indonesia',
    'iran' => 'Iran',
    'iraq' => 'Iraq',
    'ireland' => 'Ireland',
    'isfahan' => 'Isfahan',
    'israel' => 'Israel',
    'italy' => 'Italy',
    'ivory-coast' => 'Ivory Coast',
    'iwate' => 'Iwate',
    'jakarta' => 'Jakarta',
    'jalisco' => 'Jalisco',
    'jamaica' => 'Jamaica',
    'japan' => 'Japan',
    'jerusalem' => 'Jerusalem',
    'johor' => 'Johor',
    'jordan' => 'Jordan',
    'kabul' => 'Kabul',
    'kagoshima' => 'Kagoshima',
    'kampala' => 'Kampala',
    'karaj' => 'Karaj',
    'kathmandu' => 'Kathmandu',
    'kazakhstan' => 'Kazakhstan',
    'kenya' => 'Kenya',
    'khartoum' => 'Khartoum',
    'kigali' => 'Kigali',
    'kinshasa' => 'Kinshasa',
    'kuala-lumpur' => 'Kuala Lumpur',
    'kuwait' => 'Kuwait',
    'kyiv' => 'Kyiv',
    'kyrgyzstan' => 'Kyrgyzstan',
    'la-paz' => 'La Paz',
    'laos' => 'Laos',
    'latvia' => 'Latvia',
    'lebanon' => 'Lebanon',
    'leningrad' => 'Leningrad',
    'lesotho' => 'Lesotho',
    'liberia' => 'Liberia',
    'libya' => 'Libya',
    'lima' => 'Lima',
    'lisbon' => 'Lisbon',
    'lithuania' => 'Lithuania',
    'ljubljana' => 'Ljubljana',
    'lome' => 'Lomé',
    'london' => 'London',
    'lopburi' => 'Lopburi',
    'los-angeles' => 'Los Angeles',
    'lusaka' => 'Lusaka',
    'luxembourg' => 'Luxembourg',
    'madagascar' => 'Madagascar',
    'madrid' => 'Madrid',
    'malawi' => 'Malawi',
    'malaysia' => 'Malaysia',
    'mali' => 'Mali',
    'malta' => 'Malta',
    'managua' => 'Managua',
    'manila' => 'Manila',
    'manisa' => 'Manisa',
    'maputo' => 'Maputo',
    'massachusetts' => 'Massachusetts',
    'mauritania' => 'Mauritania',
    'melaka' => 'Melaka',
    'mexico-city' => 'Mexico City',
    'mexico' => 'Mexico',
    'micronesia' => 'Micronesia',
    'minsk' => 'Minsk',
    'mogadishu' => 'Mogadishu',
    'moldova' => 'Moldova',
    'mongolia' => 'Mongolia',
    'monrovia' => 'Monrovia',
    'montenegro' => 'Montenegro',
    'montevideo' => 'Montevideo',
    'morocco' => 'Morocco',
    'moscow' => 'Moscow',
    'mozambique' => 'Mozambique',
    'muscat' => 'Muscat',
    'myanmar' => 'Myanmar',
    'nairobi' => 'Nairobi',
    'nakhon-ratchasima' => 'Nakhon Ratchasima',
    'namibia' => 'Namibia',
    'naypyidaw' => 'Naypyidaw',
    'negeri' => 'Negeri',
    'nepal' => 'Nepal',
    'netherlands' => 'Netherlands',
    'new-caledonia' => 'New Caledonia',
    'new-york' => 'New York',
    'new-zealand' => 'New Zealand',
    'niamey' => 'Niamey',
    'nicaragua' => 'Nicaragua',
    'nicosia' => 'Nicosia',
    'niger' => 'Niger',
    'nigeria' => 'Nigeria',
    'north-macedonia' => 'North Macedonia',
    'norway' => 'Norway',
    'nouakchott' => 'Nouakchott',
    'noumea' => 'Nouméa',
    'odessa' => 'Odessa',
    'oman' => 'Oman',
    'oregon' => 'Oregon',
    'ottawa' => 'Ottawa',
    'ouagadougou' => 'Ouagadougou',
    'pakistan' => 'Pakistan',
    'palestine' => 'Palestine',
    'panama-city' => 'Panama City',
    'panama' => 'Panama',
    'papua-new-guinea' => 'Papua New Guinea',
    'paraguay' => 'Paraguay',
    'paris' => 'Paris',
    'perak' => 'Perak',
    'peru' => 'Peru',
    'philippines' => 'Philippines',
    'phnom-penh' => 'Phnom Penh',
    'poland' => 'Poland',
    'port-moresby' => 'Port Moresby',
    'port-vila' => 'Port Vila',
    'port-au-prince' => 'Port-au-Prince',
    'porto-novo' => 'Porto-Novo',
    'portugal' => 'Portugal',
    'prachinburi' => 'Prachinburi',
    'prague' => 'Prague',
    'pretoria' => 'Pretoria',
    'puerto-rico' => 'Puerto Rico',
    'qatar' => 'Qatar',
    'quito' => 'Quito',
    'rabat' => 'Rabat',
    'ramallah' => 'Ramallah',
    'republic-of-the-congo' => 'Republic of the Congo',
    'riga' => 'Riga',
    'riyadh' => 'Riyadh',
    'romania' => 'Romania',
    'rome' => 'Rome',
    'roseau' => 'Roseau',
    'russia' => 'Russia',
    'rwanda' => 'Rwanda',
    'saint-johns' => 'Saint John’s',
    'saint-lucia' => 'Saint Lucia',
    'sakarya' => 'Sakarya',
    'salvador' => 'Salvador',
    'samoa' => 'Samoa',
    'san-jose' => 'San José',
    'san-juan' => 'San Juan',
    'san-salvador' => 'San Salvador',
    'sanaa' => "Sana'a",
    'santiago' => 'Santiago',
    'santo-domingo' => 'Santo Domingo',
    'sarajevo' => 'Sarajevo',
    'saudi-arabia' => 'Saudi Arabia',
    'senegal' => 'Senegal',
    'seoul' => 'Seoul',
    'serbia' => 'Serbia',
    'seremban' => 'Seremban',
    'shanghai' => 'Shanghai',
    'shiraz' => 'Shiraz',
    'sierra-leone' => 'Sierra Leone',
    'singapore' => 'Singapore',
    'skopje' => 'Skopje',
    'slovakia' => 'Slovakia',
    'slovenia' => 'Slovenia',
    'sofia' => 'Sofia',
    'solomon-islands' => 'Solomon Islands',
    'somalia' => 'Somalia',
    'south-africa' => 'South Africa',
    'south-korea' => 'South Korea',
    'south-sudan' => 'South Sudan',
    'spain' => 'Spain',
    'sri-lanka' => 'Sri Lanka',
    'stockholm' => 'Stockholm',
    'sucre' => 'Sucre',
    'sudan' => 'Sudan',
    'surabaya' => 'Surabaya',
    'surin' => 'Surin',
    'suriname' => 'Suriname',
    'suva' => 'Suva',
    'sweden' => 'Sweden',
    'switzerland' => 'Switzerland',
    'syria' => 'Syria',
    'taipei' => 'Taipei',
    'taiwan' => 'Taiwan',
    'tajikistan' => 'Tajikistan',
    'tallinn' => 'Tallinn',
    'tanzania' => 'Tanzania',
    'tashkent' => 'Tashkent',
    'tatarstan' => 'Tatarstan',
    'tbilisi' => 'Tbilisi',
    'tegucigalpa' => 'Tegucigalpa',
    'tehran' => 'Tehran',
    'texas' => 'Texas',
    'thailand' => 'Thailand',
    'thimphu' => 'Thimphu',
    'timor-leste' => 'Timor-Leste',
    'tirana' => 'Tirana',
    'togo' => 'Togo',
    'tokyo' => 'Tokyo',
    'tonga' => 'Tonga',
    'trinidad-and-tobago' => 'Trinidad and Tobago',
    'tripoli' => 'Tripoli',
    'tunis' => 'Tunis',
    'tunisia' => 'Tunisia',
    'turkey' => 'Turkey',
    'turkmenistan' => 'Turkmenistan',
    'uganda' => 'Uganda',
    'ukraine' => 'Ukraine',
    'ulaanbaatar' => 'Ulaanbaatar',
    'united-arab-emirates' => 'United Arab Emirates',
    'united-kingdom' => 'United Kingdom',
    'united-states' => 'United States',
    'uruguay' => 'Uruguay',
    'uzbekistan' => 'Uzbekistan',
    'vaduz' => 'Vaduz',
    'valletta' => 'Valletta',
    'vanuatu' => 'Vanuatu',
    'venezuela' => 'Venezuela',
    'veracruz' => 'Veracruz',
    'vienna' => 'Vienna',
    'vientiane' => 'Vientiane',
    'vietnam' => 'Vietnam',
    'vilnius' => 'Vilnius',
    'warsaw' => 'Warsaw',
    'washington' => 'Washington',
    'wellington' => 'Wellington',
    'windhoek' => 'Windhoek',
    'yamoussoukro' => 'Yamoussoukro',
    'yaounde' => 'Yaoundé',
    'yemen' => 'Yemen',
    'yerevan' => 'Yerevan',
    'zagreb' => 'Zagreb',
    'zambia' => 'Zambia',
    'zimbabwe' => 'Zimbabwe',
    'ahmedabad' => 'Ahmedabad',
    'amritsar' => 'Amritsar',
    'andhra-pradesh' => 'Andhra Pradesh',
    'assam' => 'Assam',
    'ayodhya' => 'Ayodhya',
    'bengaluru' => 'Bengaluru',
    'bhopal' => 'Bhopal',
    'bihar' => 'Bihar',
    'chandigarh' => 'Chandigarh',
    'chennai' => 'Chennai',
    'dehradun' => 'Dehradun',
    'delhi' => 'Delhi',
    'gujarat' => 'Gujarat',
    'guwahati' => 'Guwahati',
    'gwalior' => 'Gwalior',
    'haridwar' => 'Haridwar',
    'haryana' => 'Haryana',
    'himachal-pradesh' => 'Himachal Pradesh',
    'hyderabad' => 'Hyderabad',
    'jaipur' => 'Jaipur',
    'jharkhand' => 'Jharkhand',
    'kanpur' => 'Kanpur',
    'karnataka' => 'Karnataka',
    'kerala' => 'Kerala',
    'kolkata' => 'Kolkata',
    'lucknow' => 'Lucknow',
    'ludhiana' => 'Ludhiana',
    'madhya-pradesh' => 'Madhya Pradesh',
    'maharashtra' => 'Maharashtra',
    'manipur' => 'Manipur',
    'mathura' => 'Mathura',
    'meghalaya' => 'Meghalaya',
    'mumbai' => 'Mumbai',
    'nagaland' => 'Nagaland',
    'odisha' => 'Odisha',
    'patna' => 'Patna',
    'pune' => 'Pune',
    'punjab' => 'Punjab',
    'raipur' => 'Raipur',
    'rajasthan' => 'Rajasthan',
    'ranchi' => 'Ranchi',
    'rishikesh' => 'Rishikesh',
    'sikkim' => 'Sikkim',
    'surat' => 'Surat',
    'tamil-nadu' => 'Tamil Nadu',
    'tirupati' => 'Tirupati',
    'udaipur' => 'Udaipur',
    'uttar-pradesh' => 'Uttar Pradesh',
    'vadodara' => 'Vadodara',
    'west-bengal' => 'West Bengal',
    ];

    // Organization goes on every page; WebSite only on the homepage.
    $schemas = [[
        '@context' => 'https://schema.org',
        '@type'    => 'Organization',
        '@id'      => $org_id,
        'name'          => 'Varah Healthcare',
        'alternateName' => 'VarahVet',
        'url'           => $domain,
        'logo'          => $url('images/logo.png'),
        'email'         => 'varahvet@gmail.com',
        'telephone'     => '+91-8475070000',
        'address'       => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => 'C-80, U.P.S.I.D.C, Pilkhani',
            'addressLocality' => 'Saharanpur',
            'addressRegion'   => 'Uttar Pradesh',
            'postalCode'      => '247001',
            'addressCountry'  => 'IN',
        ],
        'contactPoint' => [
            '@type'       => 'ContactPoint',
            'telephone'   => '+91-8475070000',
            'email'       => 'varahvet@gmail.com',
            'contactType' => 'sales',
        ],
        'sameAs' => [
            'https://www.facebook.com/people/Varahvet/61576279684602/',
            'https://www.youtube.com/@VarahVet',
            'https://www.instagram.com/varahvet/',
        ],
    ]];

    // Homepage: WebSite, no breadcrumb.
    if ($folder === '' && $file === 'index.php') {
        $schemas[] = [
            '@context'      => 'https://schema.org',
            '@type'         => 'WebSite',
            '@id'           => $domain . '#website',
            'name'          => 'VarahVet',
            'alternateName' => 'Varah Healthcare',
            'url'           => $domain,
            'inLanguage'    => 'en',
            'publisher'     => ['@id' => $org_id],
        ];
    } else {
        // Breadcrumb trail: [label, path or null for the current page]
        $crumbs = [['Home', '']];
        if ($folder === '') {
            if (isset($products[$file])) {
                $crumbs[] = ['Products', 'products.php'];
                $crumbs[] = [$products[$file][0], null];
            } else {
                $label = isset($pages[$file]) ? $pages[$file] : trim(explode('|', $page_title)[0]);
                $crumbs[] = [$label, null];
            }
        } else {
            $city  = isset($cities[$folder]) ? $cities[$folder] : str_replace('-', ' ', $folder);
            $label = isset($products[$file]) ? $products[$file][0] : (isset($pages[$file]) ? $pages[$file] : trim(explode('|', $page_title)[0]));
            $crumbs[] = ['Locations', 'locations.php'];
            if ($file === 'animal-feed-supplements.php') {
                $crumbs[] = [$label . ' in ' . $city, null];
            } else {
                $crumbs[] = [$city, $folder . '/animal-feed-supplements.php'];
                $crumbs[] = [$label, null];
            }
        }

        $items = [];
        $html  = '';
        $last  = count($crumbs) - 1;
        foreach ($crumbs as $i => $c) {
            $item = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0]];
            $path = $c[1] === null ? $rel : $c[1];
            $item['item'] = $path === '' ? $domain : $url($path);
            $items[] = $item;

            $name = htmlspecialchars($c[0], ENT_QUOTES, 'UTF-8');
            if ($i === $last) {
                $html .= '<li aria-current="page">' . $name . '</li>';
            } else {
                // Relative link from the current folder
                if ($c[1] === '') {
                    $href = $prefix === '' ? './' : $prefix;
                } elseif ($folder !== '' && strpos($c[1], $folder . '/') === 0) {
                    $href = rawurlencode(substr($c[1], strlen($folder) + 1));
                } else {
                    $href = $prefix . $c[1];
                }
                $html .= '<li><a href="' . htmlspecialchars($href, ENT_QUOTES, 'UTF-8') . '">' . $name . '</a></li>';
            }
        }
        $schemas[] = [
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => $items,
        ];

        if (isset($products[$file])) {
            $product = [
                '@context'    => 'https://schema.org',
                '@type'       => 'Product',
                'name'        => $products[$file][0],
                'url'         => $url($rel),
                'image'       => $url($products[$file][1]),
                'brand'       => ['@type' => 'Brand', 'name' => 'VARAH'],
                'manufacturer' => [
                    '@type' => 'Organization',
                    '@id'   => $org_id,
                    'name'  => 'Varah Healthcare',
                    'url'   => $domain,
                ],
            ];
            if (trim($description) !== '') $product['description'] = trim($description);
            $schemas[] = $product;
        }
?>
<style>
  .vv-breadcrumb{background:#f8f9fa;border-bottom:1px solid #eee}
  .vv-breadcrumb ol{list-style:none;display:flex;flex-wrap:wrap;align-items:center;max-width:1400px;margin:0 auto !important;padding:10px 20px !important;font-size:14px;line-height:1.5;color:#666}
  .vv-breadcrumb li{display:flex;align-items:center}
  .vv-breadcrumb li + li::before{content:"\203A";margin:0 8px;color:#999}
  .vv-breadcrumb a{color:#00aeb7;text-decoration:none}
  .vv-breadcrumb a:hover{text-decoration:underline}
  .vv-breadcrumb li[aria-current]{color:#333;font-weight:600}
</style>
<nav class="vv-breadcrumb" aria-label="Breadcrumb"><ol><?php echo $html; ?></ol></nav>
<?php
    }

    foreach ($schemas as $s) {
        echo '<script type="application/ld+json">' . json_encode($s, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT) . "</script>\n";
    }
}

}

vv_schema_render(isset($page_title) ? $page_title : '', isset($description) ? $description : '');
