<?php
/**
 * Master URL Router & URL Preservation Controller
 * Shree Ashirwad Packers and Movers
 * 
 * Strict Accounting of all 46 URLs from the official source of truth (pages)
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/seo.php';

// Parse Request Path
$request_uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';
$path = parse_url($request_uri, PHP_URL_PATH);
$path = '/' . ltrim($path ? $path : '/', '/');

// Block direct HTTP access to sensitive database, JSON, and include files
if (preg_match('#^/(database|includes)/|\.(sqlite|json)$#i', $path)) {
    http_response_code(403);
    exit('403 Forbidden');
}

// Serve static assets directly when running under PHP built-in dev server
if (php_sapi_name() === 'cli-server' && is_file(__DIR__ . $path)) {
    return false;
}

// 301 Permanent Canonical Redirects for 9 Service /index URLs to /service/
$service_slugs = [
    'residential-shifting',
    'business-shifting',
    'vehicle-shifting',
    'packing-and-unpacking',
    'loading-and-unloading-services',
    'warehouse-service',
    'international-service',
    'domestics-service',
    'insurance-service'
];

foreach ($service_slugs as $svc) {
    if (preg_match('#^/' . preg_quote($svc, '#') . '(\.php)?$#i', $path) ||
        preg_match('#^/' . preg_quote($svc, '#') . '/index(\.php)?/?$#i', $path)) {
        header('HTTP/1.1 301 Moved Permanently');
        header('Location: ' . SITE_BASE_URL . '/' . $svc . '/');
        exit;
    }
}

// 301 Permanent Canonical Redirects to strip /pages/ prefix if accessed directly
if (preg_match('#^/pages/(.+)$#i', $path, $matches)) {
    header('HTTP/1.1 301 Moved Permanently');
    header('Location: ' . SITE_BASE_URL . '/' . ltrim($matches[1], '/'));
    exit;
}

// 301 Permanent Canonical Redirects for Historical Backlinks, Spelling Duplicates & Consolidation
$redirect_map = [
    // Historical Backlinks Rescued from Semrush Audit
    'packers-and-movers-in-dhanbad-for-home-and-vehicles-move' => '/packers-and-movers-in-dhanbad',
    'hire-packers-and-movers-in-jamshedpur-jharkhand' => '/packers-and-movers-in-jamshedpur',
    'packers-and-movers-in-bundu-ranchi' => '/packers-and-movers-in-bundu',
    'packers-and-movers-in-burmu-ranchi' => '/',
    'packers-and-movers-in-chanho-ranchi' => '/packers-and-movers-in-chanho',
    'packers-and-movers-in-kanke-ranchi' => '/packers-and-movers-in-kanke',
    'packers-and-movers-in-khalari-ranchi' => '/',
    'packers-and-movers-in-lapung-ranchi' => '/packers-and-movers-in-lapung',
    'packers-and-movers-in-mandar-ranchi' => '/packers-and-movers-in-mandar',
    'packers-and-movers-in-nagri-ranchi' => '/',
    'packers-and-movers-in-namkum-ranchi' => '/packers-and-movers-in-namkum',
    'packers-and-movers-in-ormanjhi-ranchi' => '/packers-and-movers-in-ormanjhi',
    'packers-and-movers-in-rahe-ranchi' => '/',
    'packers-and-movers-in-ratu-ranchi' => '/packers-and-movers-in-ratu',
    'packers-and-movers-in-silli-ranchi' => '/packers-and-movers-in-silli',
    'packers-and-movers-in-sonahatu-ranchi' => '/packers-and-movers-in-sonahatu',

    // Ranchi Head-Term & Service Cannibalization Consolidation to Canonical Hubs
    'packers-and-movers-in-ranchi-jharkhand' => '/',
    'professional-packers-and-movers-in-ranchi' => '/',
    'packers-and-movers-in-ranchi' => '/',
    'warehouse-services-in-ranchi' => '/warehouse-service/',
    'household-goods-storage-and-warehousing' => '/warehouse-service/',
    'household-storage-guide-ranchi' => '/warehouse-service/',
    'residential-shifting-services-in-ranchi' => '/residential-shifting/',
    'household-shifting-services-in-ranchi' => '/residential-shifting/',
    'local-shifting-services-in-ranchi' => '/residential-shifting/',
    'office-shifting-services-in-ranchi' => '/business-shifting/',
    'it-office-and-data-center-relocation-in-ranchi' => '/business-shifting/',
    'server-and-it-data-center-relocation-ranchi' => '/business-shifting/',
    'data-center-server-and-office-relocation' => '/business-shifting/',
    'vehicle-shifting-services-in-ranchi' => '/vehicle-shifting/',
    'bike-transport-guide-ranchi' => '/bike-transport-in-ranchi',

    // Spelling Duplicates & Regional Slugs
    'packers-and-movers-in-bahragora' => '/packers-and-movers-in-baharagora',
    'packers-and-movers-in-nagaruntari' => '/packers-and-movers-in-nagar-untari',
    'packers-and-movers-in-husainabad' => '/packers-and-movers-in-hussainabad',
    'packers-and-movers-in-garhwa' => '/packers-and-movers-in-gharwha',
    'packers-and-movers-in-seraikela-kharsawan' => '/packers-and-movers-in-saraikela-kharsawan',
    'packers-and-movers-in-medininagar' => '/packers-and-movers-in-daltonganj',
    'packers-and-movers-in-chas-bokaro' => '/packers-and-movers-in-chas',
    'bokaro-to-bokaro-steel-city-packers-and-movers' => '/packers-and-movers-in-bokaro',
    'bangalore-to-bokaro-packers-and-movers' => '/packers-and-movers-bangalore-to-bokaro',
    'services' => '/',
    'jharkhand' => '/',
    'packers-and-movers-in-jharkhand' => '/',
    'cost-calculator' => '/packers-and-movers-charges-in-ranchi',
    'pricing' => '/packers-and-movers-charges-in-ranchi',
    'contact-us' => '/contact',

    // Surya Packers Exact Locality Slugs (Capturing Competitor Search & Backlink Traffic)
    'packers-and-movers-booty-more-ranchi' => '/packers-and-movers-in-booty-more-ranchi',
    'packers-and-movers-bariatu-ranchi' => '/packers-and-movers-in-bariatu-ranchi',
    'packers-and-movers-kanke-ranchi' => '/packers-and-movers-in-kanke',
    'packers-and-movers-lalpur-ranchi' => '/packers-and-movers-in-lalpur-ranchi',
    'packers-and-movers-doranda-ranchi' => '/packers-and-movers-in-doranda-ranchi',
    'packers-and-movers-harmu-ranchi' => '/packers-and-movers-in-harmu-ranchi',
    'packers-and-movers-hatia-ranchi' => '/packers-and-movers-in-hatia-ranchi',
    'packers-and-movers-morabadi-ranchi' => '/packers-and-movers-in-morabadi-ranchi',
    'packers-and-movers-kokar-ranchi' => '/packers-and-movers-in-kokar-ranchi',
    'packers-and-movers-ratu-road-ranchi' => '/packers-and-movers-in-ratu-road-ranchi',

    // Surya Packers Exact Jharkhand District Slugs
    'packers-and-movers-ramgarh-jharkhand' => '/packers-and-movers-in-ramgarh',
    'packers-and-movers-deoghar-jharkhand' => '/packers-and-movers-in-deoghar',
    'packers-and-movers-dumka-jharkhand' => '/packers-and-movers-in-dumka',
    'packers-and-movers-bokaro' => '/packers-and-movers-in-bokaro',
    'packers-and-movers-dhanbad' => '/packers-and-movers-in-dhanbad',
    'packers-and-movers-hazaribagh' => '/packers-and-movers-in-hazaribagh',
    'packers-and-movers-jamshedpur' => '/packers-and-movers-in-jamshedpur',
    'packers-and-movers-giridih-jharkhand' => '/packers-and-movers-in-giridih',
    'packers-and-movers-koderma-jharkhand' => '/packers-and-movers-in-koderma',
    'packers-and-movers-jamtara-jharkhand' => '/packers-and-movers-in-jamtara',
    'packers-and-movers-chatra-jharkhand' => '/packers-and-movers-in-chatra',
    'packers-and-movers-khunti-jharkhand' => '/packers-and-movers-in-khunti',
    'packers-and-movers-lohardaga-jharkhand' => '/packers-and-movers-in-lohardaga',
    'packers-and-movers-gumla-jharkhand' => '/packers-and-movers-in-gumla',
    'packers-and-movers-latehar-jharkhand' => '/packers-and-movers-in-latehar',
    'packers-and-movers-simdega-jharkhand' => '/packers-and-movers-in-simdega',
    'packers-and-movers-palamu-jharkhand' => '/packers-and-movers-in-daltonganj',
    'packers-and-movers-godda-jharkhand' => '/packers-and-movers-in-godda',
    'packers-and-movers-pakur-jharkhand' => '/packers-and-movers-in-pakur',
    'packers-and-movers-sahibganj-jharkhand' => '/packers-and-movers-in-sahibganj',

    // Surya Packers Exact Route Corridors
    'packers-movers-from-ranchi-to-delhi' => '/ranchi-to-delhi-packers-and-movers',
    'packers-movers-from-ranchi-to-mumbai' => '/ranchi-to-mumbai-packers-and-movers',
    'packers-movers-from-ranchi-to-kolkata' => '/ranchi-to-kolkata-packers-and-movers',
    'packers-movers-from-ranchi-to-patna' => '/ranchi-to-patna-packers-and-movers',
    'packers-movers-from-ranchi-to-bangalore' => '/ranchi-to-bangalore-packers-and-movers',
    'packers-movers-from-ranchi-to-pune' => '/ranchi-to-pune-packers-and-movers',
    'packers-movers-from-ranchi-to-hyderabad' => '/ranchi-to-hyderabad-packers-and-movers',
    'packers-movers-from-ranchi-to-chennai' => '/ranchi-to-chennai-packers-and-movers',
    'packers-movers-from-ranchi-to-lucknow' => '/ranchi-to-lucknow-packers-and-movers',
    'packers-movers-from-ranchi-to-jamshedpur' => '/ranchi-to-jamshedpur-packers-and-movers',
    'packers-movers-from-ranchi-to-dhanbad' => '/ranchi-to-dhanbad-packers-and-movers',

    // GSC 404 Rescue & Normalization Redirects
    'index' => '/',
    'index.html' => '/',
    'contact-us.html' => '/contact',
    'car-shifting-charges-calculator' => '/car-transportation-cost-calculator',
    'intercity-packers-and-movers-cost-calculator' => '/packers-and-movers-cost-calculator',
    'intercity-relocation-services' => '/domestics-service/',
    'intercity-packers-and-movers' => '/packers-and-movers-cost-calculator',
    'ranchi-to-delhi-relocation-guide' => '/ranchi-to-delhi-shifting-guide',
    'ranchi-to-bangalore-relocation-guide' => '/ranchi-to-bangalore-packers-and-movers',
    'ranchi-to-patna-relocation-guide' => '/ranchi-to-patna-packers-and-movers',
    'ranchi-to-kolkata-relocation-guide' => '/ranchi-to-kolkata-packers-and-movers',
    'packers-and-movers-ranchi-to-patna' => '/ranchi-to-patna-packers-and-movers',
    'packers-and-movers-ranchi' => '/',
    'packers-and-movers-in-harmu' => '/packers-and-movers-in-harmu-ranchi',
    'packers-and-movers-in-morabadi' => '/packers-and-movers-in-morabadi-ranchi',
    'packers-and-movers-in-bariatu' => '/packers-and-movers-in-bariatu-ranchi',
    'packers-and-movers-in-doranda' => '/packers-and-movers-in-doranda-ranchi',
    'packers-and-movers-in-lalpur' => '/packers-and-movers-in-lalpur-ranchi',
    'packers-and-movers-in-ashok-nagar' => '/packers-and-movers-in-ashok-nagar-ranchi',
    'packers-and-movers-in-ratu-road' => '/packers-and-movers-in-ratu-road-ranchi',
    'packers-and-movers-in-kanke-road-ranchi' => '/packers-and-movers-in-kanke',
    'packers-and-movers-in-main-road-ranchi' => '/',
    'packers-and-movers-in-harmu-housing-colony-ranchi' => '/packers-and-movers-in-harmu-housing-colony',
    'packers-and-movers-in-thane-mumbai' => '/packers-and-movers-in-thane',
    'packers-and-movers-in-andheri-mumbai' => '/packers-and-movers-in-andheri-west-mumbai',
    'packers-and-movers-in-villupuram' => '/packers-and-movers-in-puducherry',
    'packers-and-movers-in-mandsaur' => '/packers-and-movers-in-ratlam',
    'packers-and-movers-in-damoh' => '/packers-and-movers-in-sagar',
    'chandigarh-to-mumbai-packers-and-movers' => '/bangalore-to-chandigarh-packers-and-movers',
    'chandigarh-to-pune-packers-and-movers' => '/bangalore-to-chandigarh-packers-and-movers',
    'mumbai-to-chandigarh-packers-and-movers' => '/bangalore-to-chandigarh-packers-and-movers',
    'patna-to-mumbai-packers-and-movers' => '/delhi-to-patna-packers-and-movers',
    'mumbai-to-patna-packers-and-movers' => '/delhi-to-patna-packers-and-movers',
    'patna-to-kolkata-packers-and-movers' => '/delhi-to-patna-packers-and-movers',
    'kolkata-to-patna-packers-and-movers' => '/delhi-to-patna-packers-and-movers',
    'jamshedpur-to-delhi-packers-and-movers' => '/delhi-to-jamshedpur-packers-and-movers',
    'ghatshila-to-jamshedpur-packers-and-movers' => '/packers-and-movers-in-jamshedpur',
    'bhubaneswar-to-jamshedpur-packers-and-movers' => '/jamshedpur-to-bhubaneswar-packers-and-movers',
    'ramgarh-to-ranchi-packers-and-movers' => '/ranchi-to-ramgarh-packers-and-movers',
    'chennai-to-salem-packers-and-movers' => '/chennai-to-tirunelveli-packers-and-movers',
    'salem-to-chennai-packers-and-movers' => '/tirunelveli-to-chennai-packers-and-movers',
    'hyderabad-to-nagpur-packers-and-movers' => '/nagpur-to-pune-packers-and-movers',
    'nagpur-to-hyderabad-packers-and-movers' => '/nagpur-to-pune-packers-and-movers',
    'packers-and-movers-in-hinoo' => '/',
    'packers-and-movers-in-tupudana' => '/',
    'routes' => '/'
];

// 301 Permanent Canonical Redirect of Sister Domains to Primary Domain Homepage
$http_host = strtolower($_SERVER['HTTP_HOST'] ?? '');
if (strpos($http_host, 'shreeashirwadpackersandmovers.com') !== false || strpos($http_host, 'shreeashirwadpackers.in') !== false) {
    header('HTTP/1.1 301 Moved Permanently');
    header('Location: ' . PRODUCTION_CANONICAL_DOMAIN . '/');
    exit;
}

$raw_slug = preg_replace('/\.(php|html)$/i', '', trim($path, '/'));
if (isset($redirect_map[$raw_slug])) {
    header('HTTP/1.1 301 Moved Permanently');
    header('Location: ' . SITE_BASE_URL . $redirect_map[$raw_slug]);
    exit;
}
if (preg_match('#^packers-and-movers-in-ratu-ranchi.*#i', $raw_slug)) {
    header('HTTP/1.1 301 Moved Permanently');
    header('Location: ' . SITE_BASE_URL . '/packers-and-movers-in-ratu');
    exit;
}

// 301 Canonical URL Normalization: Remove .php and .html extensions
if (preg_match('#\.(php|html)$#i', $path)) {
    $clean_url = preg_replace('#\.(php|html)$#i', '', $path);
    header('HTTP/1.1 301 Moved Permanently');
    header('Location: ' . SITE_BASE_URL . ($clean_url ? $clean_url : '/'));
    exit;
}

// 301 Canonical URL Normalization: Strip trailing slashes for non-service, non-root URLs
if ($path !== '/' && substr($path, -1) === '/' && !in_array(trim($path, '/'), $service_slugs)) {
    $clean_url = rtrim($path, '/');
    header('HTTP/1.1 301 Moved Permanently');
    header('Location: ' . SITE_BASE_URL . $clean_url);
    exit;
}

// Direct file check for standalone scripts, pages, and static assets
$clean_slug = preg_replace('/\.php$/i', '', trim($path, '/'));
if (!empty($clean_slug) && file_exists(__DIR__ . '/pages/' . $clean_slug . '.php')) {
    // Protect sitewide quality score: send X-Robots-Tag noindex,follow for out-of-Jharkhand doorway pages
    $jharkhand_anchors = [
        'ranchi', 'bokaro', 'dhanbad', 'jamshedpur', 'hazaribagh', 'deoghar', 'giridih', 'ramgarh',
        'dumka', 'daltonganj', 'palamu', 'chaibasa', 'koderma', 'gumla', 'lohardaga', 'chatra',
        'garhwa', 'gharwha', 'godda', 'jamtara', 'khunti', 'latehar', 'pakur', 'sahibganj',
        'saraikela', 'seraikela', 'simdega', 'jharkhand', 'medininagar', 'chas', 'phusro',
        'ghatshila', 'baharagora', 'chakradharpur', 'madhupur', 'jasidih', 'jhumri', 'chirkunda',
        'barhi', 'barkagaon', 'namkum', 'harmu', 'morabadi', 'bariatu', 'kanke', 'lalpur',
        'doranda', 'hatia', 'dhurwa', 'kokar', 'ratu', 'booty-more', 'ashok-nagar', 'bundu',
        'chanho', 'lapung', 'mandar', 'ormanjhi', 'silli', 'sonahatu', 'bermo', 'gomia',
        'chandrapura', 'jharia', 'katras', 'sindri', 'govindpur', 'nirsa', 'adityapur', 'gamharia',
        'patratu', 'mandi', 'bhurkunda', 'rajrappa', 'basukinath', 'rajmahal', 'barharwa',
        'hussainabad', 'nagar-untari', 'bishrampur', 'chakulia', 'musabani', 'jadugora', 'manoharpur',
        'noamundi', 'barajamda', 'torpa', 'tamar', 'angara', 'muri', 'tatisilwai', 'tupudana', 'hinoo'
    ];
    $out_of_state_metros = [
        '-bangalore', '-bengaluru', '-mumbai', '-pune', '-hyderabad', '-chennai', '-delhi',
        '-noida', '-gurgaon', '-gurugram', '-faridabad', '-ghaziabad', '-kolkata', '-howrah',
        '-jaipur', '-ahmedabad', '-surat', '-vadodara', '-rajkot', '-indore', '-bhopal',
        '-lucknow', '-kanpur', '-chandigarh', '-mohali', '-panchkula', '-haldwani', '-dehradun',
        '-srinagar', '-jammu', '-amritsar', '-ludhiana', '-jalandhar', '-nagpur', '-nashik',
        '-thane', '-navi-mumbai', '-kochi', '-coimbatore', '-madurai', '-vijayawada',
        '-visakhapatnam', '-vizag', '-mysore', '-mangalore', '-guwahati', '-bhubaneswar',
        '-cuttack', '-raipur', '-patna', '-varanasi', '-agra', '-meerut', '-jodhpur', '-udaipur',
        '-kota', '-gwalior', '-jabalpur', '-ujjain', '-sagar', '-ratlam', '-morbi', '-tirupur',
        '-salem', '-tirunelveli', '-kurnool', '-guntur', '-nellore', '-warangal', '-puducherry',
        '-jhansi', '-bareilly', '-aligarh', '-gorakhpur', '-allahabad', '-prayagraj', '-siliguri',
        '-durgapur', '-asansol', '-kharagpur', '-rourkela', '-sambalpur', '-bilaspur', '-bhilai'
    ];
    $is_jharkhand_slug = false;
    foreach ($jharkhand_anchors as $anchor) {
        if (strpos($clean_slug, $anchor) !== false) {
            $is_jharkhand_slug = true;
            break;
        }
    }
    $is_non_jh_doorway = false;
    if (!$is_jharkhand_slug) {
        // Non-Jharkhand city/locality doorway page
        if (strpos($clean_slug, 'packers-and-movers-in-') === 0) {
            foreach ($out_of_state_metros as $metro) {
                if (strpos($clean_slug, $metro) !== false) {
                    $is_non_jh_doorway = true;
                    break;
                }
            }
        }
        // Non-Jharkhand intercity corridor (neither city is in Jharkhand)
        if (preg_match('/^[a-z-]+-to-[a-z-]+-packers-and-movers$/i', $clean_slug)) {
            $is_non_jh_doorway = true;
        }
    }
    if ($is_non_jh_doorway) {
        header('X-Robots-Tag: noindex, follow');
    }
    include __DIR__ . '/pages/' . $clean_slug . '.php';
    exit;
}

// Vizag <-> Visakhapatnam corridor slug canonical 301 redirect (eliminates HTTP 200 duplicates)
if (!empty($clean_slug)) {
    if (strpos($clean_slug, '-vizag-') !== false) {
        $alt_slug = str_replace('-vizag-', '-visakhapatnam-', $clean_slug);
        if (file_exists(__DIR__ . '/pages/' . $alt_slug . '.php')) {
            header('HTTP/1.1 301 Moved Permanently');
            header('Location: ' . SITE_BASE_URL . '/' . $alt_slug);
            exit;
        }
    } elseif (strpos($clean_slug, '-visakhapatnam-') !== false) {
        $alt_slug = str_replace('-visakhapatnam-', '-vizag-', $clean_slug);
        if (file_exists(__DIR__ . '/pages/' . $alt_slug . '.php')) {
            header('HTTP/1.1 301 Moved Permanently');
            header('Location: ' . SITE_BASE_URL . '/' . $alt_slug);
            exit;
        }
    }
}

$real_file = __DIR__ . str_replace('/', DIRECTORY_SEPARATOR, $path);
if ($path !== '/' && file_exists($real_file . '.php')) {
    include $real_file . '.php';
    exit;
}
if ($path !== '/' && file_exists($real_file) && !is_dir($real_file)) {
    $ext = strtolower(pathinfo($real_file, PATHINFO_EXTENSION));
    if ($ext === 'php') {
        include $real_file;
        exit;
    }
    $mimes = [
        'css' => 'text/css; charset=UTF-8',
        'js' => 'application/javascript; charset=UTF-8',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'webp' => 'image/webp',
        'svg' => 'image/svg+xml',
        'ico' => 'image/x-icon',
        'json' => 'application/json',
        'xml' => 'application/xml',
        'txt' => 'text/plain; charset=UTF-8'
    ];
    if (isset($mimes[$ext])) {
        header('Content-Type: ' . $mimes[$ext]);
    }
    readfile($real_file);
    exit;
}

// Master Registry of all 46 Official URLs from "pages"
$routes_registry = [
    // 1. Homepage
    '/' => [
        'type' => 'homepage',
        'title' => 'Packers and Movers Ranchi - 9835565233',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/'
    ],

    // 2-4. Core / Utility Pages (No trailing slashes in source list)
    '/about' => [
        'type' => 'utility',
        'title' => 'About Shree Ashirwad Packers - 9835565233',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/about'
    ],
    '/gallery' => [
        'type' => 'utility',
        'title' => 'Gallery - Shree Ashirwad Packers and Movers Jharkhand',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/gallery'
    ],
    '/contact' => [
        'type' => 'utility',
        'title' => 'Contact Us - Shree Ashirwad Packers and Movers Ranchi',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/contact'
    ],
    '/pay-online' => [
        'type' => 'utility',
        'title' => 'Pay Online for Your Moving Services - Shree Ashirwad Packers',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/pay-online'
    ],

    // 5-13. 9 Core Services (With trailing slashes in source list)
    '/residential-shifting/' => [
        'type' => 'service',
        'title' => 'Residential Shifting Services in Ranchi - 9835565233',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/residential-shifting/'
    ],
    '/business-shifting/' => [
        'type' => 'service',
        'title' => 'Business Shifting Services in Ranchi - 9835565233',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/business-shifting/'
    ],
    '/vehicle-shifting/' => [
        'type' => 'service',
        'title' => 'Vehicle Shifting Services in Ranchi - 9835565233',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/vehicle-shifting/'
    ],
    '/packing-and-unpacking/' => [
        'type' => 'service',
        'title' => 'Packing and Unpacking Services in Ranchi - 9835565233',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/packing-and-unpacking/'
    ],
    '/loading-and-unloading-services/' => [
        'type' => 'service',
        'title' => 'Loading and Unloading Services in Ranchi - 9835565233',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/loading-and-unloading-services/'
    ],
    '/warehouse-service/' => [
        'type' => 'service',
        'title' => 'Warehouse Services in Ranchi - 9835565233',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/warehouse-service/'
    ],
    '/international-service/' => [
        'type' => 'service',
        'title' => 'International Moving Services in Ranchi - 9835565233',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/international-service/'
    ],
    '/domestics-service/' => [
        'type' => 'service',
        'title' => 'Domestic Moving Services in Ranchi - 9835565233',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/domestics-service/'
    ],
    '/insurance-service/' => [
        'type' => 'service',
        'title' => 'Insurance Services in Ranchi - 9835565233',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/insurance-service/'
    ],

    // 14-36. 23 Jharkhand Location Pages (No trailing slashes in source list)
    '/packers-and-movers-in-hazaribagh' => [
        'type' => 'location',
        'city' => 'Hazaribagh',
        'title' => 'Packers and Movers in Hazaribagh | Shree Ashirwad Packers',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/packers-and-movers-in-hazaribagh'
    ],
    '/packers-and-movers-in-dhanbad' => [
        'type' => 'location',
        'city' => 'Dhanbad',
        'title' => 'Packers and Movers in Dhanbad | Shree Ashirwad Packers',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/packers-and-movers-in-dhanbad'
    ],
    '/packers-and-movers-in-jamshedpur' => [
        'type' => 'location',
        'city' => 'Jamshedpur',
        'title' => 'Packers and Movers in Jamshedpur | Shree Ashirwad Packers',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/packers-and-movers-in-jamshedpur'
    ],
    '/packers-and-movers-in-deoghar' => [
        'type' => 'location',
        'city' => 'Deoghar',
        'title' => 'Packers and Movers in Deoghar | Trusted Relocation Service',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/packers-and-movers-in-deoghar'
    ],
    '/packers-and-movers-in-bokaro' => [
        'type' => 'location',
        'city' => 'Bokaro',
        'title' => 'Packers and Movers in Bokaro | Trusted Relocation Service',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/packers-and-movers-in-bokaro'
    ],
    '/packers-and-movers-in-giridih' => [
        'type' => 'location',
        'city' => 'Giridih',
        'title' => 'Packers and Movers in Giridih | Trusted Movers',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/packers-and-movers-in-giridih'
    ],
    '/packers-and-movers-in-chaibasa' => [
        'type' => 'location',
        'city' => 'Chaibasa',
        'title' => 'Packers and Movers in Chaibasa for Hassle-Free Relocation',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/packers-and-movers-in-chaibasa'
    ],
    '/packers-and-movers-in-simdega' => [
        'type' => 'location',
        'city' => 'Simdega',
        'title' => 'Packers and Movers in Simdega | Shree Ashirwad Packers',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/packers-and-movers-in-simdega'
    ],
    '/packers-and-movers-in-khunti' => [
        'type' => 'location',
        'city' => 'Khunti',
        'title' => 'Packers and Movers in Khunti for Seamless Shifting',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/packers-and-movers-in-khunti'
    ],
    '/packers-and-movers-in-ramgarh' => [
        'type' => 'location',
        'city' => 'Ramgarh',
        'title' => 'Shree Ashirwad Packers – Your Packers and Movers in Ramgarh',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/packers-and-movers-in-ramgarh'
    ],
    '/packers-and-movers-in-saraikela-kharsawan' => [
        'type' => 'location',
        'city' => 'Saraikela-Kharsawan',
        'title' => 'Packers and Movers in Saraikela-Kharsawan | Shree Ashirwad Packers',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/packers-and-movers-in-saraikela-kharsawan'
    ],
    '/packers-and-movers-in-pakur' => [
        'type' => 'location',
        'city' => 'Pakur',
        'title' => 'Packers and Movers in Pakur for Home, Office & Vehicle Shifting',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/packers-and-movers-in-pakur'
    ],
    '/packers-and-movers-in-koderma' => [
        'type' => 'location',
        'city' => 'Koderma',
        'title' => 'Shree Ashirwad Packers and Movers in Koderma',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/packers-and-movers-in-koderma'
    ],
    '/packers-and-movers-in-chatra' => [
        'type' => 'location',
        'city' => 'Chatra',
        'title' => 'Packers and Movers in Chatra | Shree Ashirwad Packers',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/packers-and-movers-in-chatra'
    ],
    '/packers-and-movers-in-godda' => [
        'type' => 'location',
        'city' => 'Godda',
        'title' => 'Expert Packers and Movers in Godda | Shree Ashirwad Packers',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/packers-and-movers-in-godda'
    ],
    '/packers-and-movers-in-latehar' => [
        'type' => 'location',
        'city' => 'Latehar',
        'title' => 'Best Packers and Movers in Latehar | Shree Ashirwad Packers',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/packers-and-movers-in-latehar'
    ],
    '/packers-and-movers-in-palamu' => [
        'type' => 'location',
        'city' => 'Palamu',
        'title' => 'Reliable Packers and Movers in Palamu | Shree Ashirwad Packers',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/packers-and-movers-in-palamu'
    ],
    '/packers-and-movers-in-dumka' => [
        'type' => 'location',
        'city' => 'Dumka',
        'title' => 'Packers and Movers in Dumka | Shree Ashirwad Packers',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/packers-and-movers-in-dumka'
    ],
    '/packers-and-movers-in-gumla' => [
        'type' => 'location',
        'city' => 'Gumla',
        'title' => 'Trusted Packers and Movers in Gumla | Shree Ashirwad Packers',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/packers-and-movers-in-gumla'
    ],
    '/packers-and-movers-in-jamtara' => [
        'type' => 'location',
        'city' => 'Jamtara',
        'title' => 'Professional Packers and Movers in Jamtara | Shree Ashirwad Packers',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/packers-and-movers-in-jamtara'
    ],
    '/packers-and-movers-in-gharwha' => [
        'type' => 'location',
        'city' => 'Garhwa',
        'title' => 'Packers and Movers in Garhwa - Reliable Moving Services',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/packers-and-movers-in-gharwha'
    ],
    '/packers-and-movers-in-daltonganj' => [
        'type' => 'location',
        'city' => 'Daltonganj',
        'title' => 'Packers and Movers in Daltonganj - Safe & Secure Shifting',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/packers-and-movers-in-daltonganj'
    ],
    '/packers-and-movers-in-lohardaga' => [
        'type' => 'location',
        'city' => 'Lohardaga',
        'title' => 'Packers and Movers in Lohardaga – Shree Ashirwad Packers',
        'canonical' => PRODUCTION_CANONICAL_DOMAIN . '/packers-and-movers-in-lohardaga'
    ],
];

// Exact Route Match
$matched_route = null;
if (isset($routes_registry[$path])) {
    $matched_route = $routes_registry[$path];
} else {
    // Flexible Trailing Slash Lookup (matches /about/ -> /about or /residential-shifting -> /residential-shifting/)
    $alt_path = (substr($path, -1) === '/') ? rtrim($path, '/') : $path . '/';
    if (isset($routes_registry[$alt_path])) {
        $matched_route = $routes_registry[$alt_path];
    }
}

// 1. Dispatch Homepage
if ($path === '/' || $path === '/index.php' || ($matched_route && $matched_route['type'] === 'homepage')) {
    include __DIR__ . '/index.php';
    exit;
}

// 1a. Dispatch Dedicated Standalone Page (Location or Content Page if file exists)
$clean_slug = preg_replace('/\.php$/i', '', trim($path, '/'));
if (!empty($clean_slug)) {
    $potential_page = __DIR__ . '/pages/' . $clean_slug . '.php';
    if (file_exists($potential_page)) {
        include $potential_page;
        exit;
    }
    $potential_root = __DIR__ . '/' . $clean_slug . '.php';
    if (file_exists($potential_root)) {
        include $potential_root;
        exit;
    }
}

// 1b. Dispatch Dedicated About Page
if ($path === '/about' || $path === '/about/') {
    if (file_exists(__DIR__ . '/pages/about.php')) {
        include __DIR__ . '/pages/about.php';
        exit;
    } elseif (file_exists(__DIR__ . '/about.php')) {
        include __DIR__ . '/about.php';
        exit;
    }
}

// 1c. Dispatch Dedicated Residential Shifting Page
if ($path === '/residential-shifting' || $path === '/residential-shifting/') {
    if (file_exists(__DIR__ . '/pages/residential-shifting.php')) {
        include __DIR__ . '/pages/residential-shifting.php';
        exit;
    } elseif (file_exists(__DIR__ . '/residential-shifting.php')) {
        include __DIR__ . '/residential-shifting.php';
        exit;
    }
}

// 1d. Dispatch Dedicated Business Shifting Page
if ($path === '/business-shifting' || $path === '/business-shifting/') {
    if (file_exists(__DIR__ . '/pages/business-shifting.php')) {
        include __DIR__ . '/pages/business-shifting.php';
        exit;
    } elseif (file_exists(__DIR__ . '/business-shifting.php')) {
        include __DIR__ . '/business-shifting.php';
        exit;
    }
}

// 1e. Dispatch Dedicated Vehicle Shifting Page
if ($path === '/vehicle-shifting' || $path === '/vehicle-shifting/') {
    if (file_exists(__DIR__ . '/pages/vehicle-shifting.php')) {
        include __DIR__ . '/pages/vehicle-shifting.php';
        exit;
    } elseif (file_exists(__DIR__ . '/vehicle-shifting.php')) {
        include __DIR__ . '/vehicle-shifting.php';
        exit;
    }
}

// 1f. Dispatch Dedicated Packing and Unpacking Page
if ($path === '/packing-and-unpacking' || $path === '/packing-and-unpacking/') {
    if (file_exists(__DIR__ . '/pages/packing-and-unpacking.php')) {
        include __DIR__ . '/pages/packing-and-unpacking.php';
        exit;
    } elseif (file_exists(__DIR__ . '/packing-and-unpacking.php')) {
        include __DIR__ . '/packing-and-unpacking.php';
        exit;
    }
}

// 1g. Dispatch Dedicated Loading and Unloading Page
if ($path === '/loading-and-unloading-services' || $path === '/loading-and-unloading-services/') {
    if (file_exists(__DIR__ . '/pages/loading-and-unloading-services.php')) {
        include __DIR__ . '/pages/loading-and-unloading-services.php';
        exit;
    } elseif (file_exists(__DIR__ . '/loading-and-unloading-services.php')) {
        include __DIR__ . '/loading-and-unloading-services.php';
        exit;
    }
}

// 1h. Dispatch Dedicated Warehouse Service Page
if ($path === '/warehouse-service' || $path === '/warehouse-service/') {
    if (file_exists(__DIR__ . '/pages/warehouse-service.php')) {
        include __DIR__ . '/pages/warehouse-service.php';
        exit;
    } elseif (file_exists(__DIR__ . '/warehouse-service.php')) {
        include __DIR__ . '/warehouse-service.php';
        exit;
    }
}

// 1i. Dispatch Dedicated International Moving Page
if ($path === '/international-service' || $path === '/international-service/') {
    if (file_exists(__DIR__ . '/pages/international-service.php')) {
        include __DIR__ . '/pages/international-service.php';
        exit;
    } elseif (file_exists(__DIR__ . '/international-service.php')) {
        include __DIR__ . '/international-service.php';
        exit;
    }
}

// 1j. Dispatch Dedicated Domestic Moving Page
if ($path === '/domestics-service' || $path === '/domestics-service/') {
    if (file_exists(__DIR__ . '/pages/domestics-service.php')) {
        include __DIR__ . '/pages/domestics-service.php';
        exit;
    } elseif (file_exists(__DIR__ . '/domestics-service.php')) {
        include __DIR__ . '/domestics-service.php';
        exit;
    }
}

// 1k. Dispatch Dedicated Insurance Services Page
if ($path === '/insurance-service' || $path === '/insurance-service/') {
    if (file_exists(__DIR__ . '/pages/insurance-service.php')) {
        include __DIR__ . '/pages/insurance-service.php';
        exit;
    } elseif (file_exists(__DIR__ . '/insurance-service.php')) {
        include __DIR__ . '/insurance-service.php';
        exit;
    }
}

// 1l. Dispatch Dedicated Gallery Page
if ($path === '/gallery' || $path === '/gallery/') {
    if (file_exists(__DIR__ . '/pages/gallery.php')) {
        include __DIR__ . '/pages/gallery.php';
        exit;
    } elseif (file_exists(__DIR__ . '/gallery.php')) {
        include __DIR__ . '/gallery.php';
        exit;
    }
}

// 1m. Dispatch Dedicated Contact Page
if ($path === '/contact' || $path === '/contact/') {
    if (file_exists(__DIR__ . '/pages/contact.php')) {
        include __DIR__ . '/pages/contact.php';
        exit;
    } elseif (file_exists(__DIR__ . '/contact.php')) {
        include __DIR__ . '/contact.php';
        exit;
    }
}

// 2. Fallback: If a registered route lacks a physical page file, return proper 404 (never a thin soft-404 200 page)
if ($matched_route) {
    http_response_code(404);
    header('X-Robots-Tag: noindex, follow');
    $base_url = SITE_BASE_URL;
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>404 - Page Not Found | Shree Ashirwad Packers</title>
      <meta name="robots" content="noindex, follow">
      <link rel="stylesheet" href="<?php echo $base_url; ?>/assets/css/style.css">
      <link rel="icon" type="image/png" href="<?php echo $base_url; ?>/assets/images/favicon.png">
    </head>
    <body>
      <?php include __DIR__ . '/includes/header.php'; ?>
      <main style="padding: 60px 0; background: #f8fafc; min-height: 50vh;">
        <div class="container" style="max-width: 720px; text-align: center; background: #ffffff; padding: 40px 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
          <h1 style="font-size: 2.4rem; color: #0f223d; margin: 0 0 12px; font-weight: 800;">Page Not Found</h1>
          <p style="color: #64748b; font-size: 1.02rem; line-height: 1.6; margin-bottom: 24px;">
            The requested relocation page is no longer available. Explore our core Ranchi &amp; Jharkhand moving services or call us directly for assistance.
          </p>
          <div style="display:flex; justify-content:center; gap: 14px; flex-wrap: wrap;">
            <a href="tel:<?php echo PRIMARY_PHONE_RAW; ?>" class="btn-hero-call">Call: <?php echo PRIMARY_PHONE; ?></a>
            <a href="<?php echo WHATSAPP_LINK; ?>" target="_blank" rel="noopener noreferrer" class="btn-hero-whatsapp">WhatsApp Quote</a>
            <a href="<?php echo $base_url; ?>/" class="btn-header-quote">Back to Home</a>
          </div>
        </div>
      </main>
      <?php include __DIR__ . '/includes/footer.php'; ?>
    </body>
    </html>
    <?php
    exit;
}

// Safeguard: If a 404 is hit from a redirected sister domain or referrer, redirect to homepage instead of showing 404
$referer = strtolower($_SERVER['HTTP_REFERER'] ?? '');
if (strpos($referer, 'shreeashirwadpackersandmovers.com') !== false || strpos($referer, 'shreeashirwadpackers.in') !== false) {
    header('HTTP/1.1 301 Moved Permanently');
    header('Location: ' . SITE_BASE_URL . '/');
    exit;
}

// 3. Fallback: 404 handler for completely unregistered URLs
http_response_code(404);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>404 - Page Not Found | Shree Ashirwad Packers</title>
  <meta name="robots" content="noindex, follow">
  <link rel="stylesheet" href="<?php echo SITE_BASE_URL; ?>/assets/css/style.css">
</head>
<body style="display:flex; flex-direction:column; min-height:100vh;">
  <?php include __DIR__ . '/includes/header.php'; ?>
  <main style="flex:1; display:flex; align-items:center; justify-content:center; padding: 60px 20px; text-align:center;">
    <div style="max-width: 500px;">
      <h1 style="font-size: 4rem; color: var(--accent); font-weight: 800; margin-bottom: 8px;">404</h1>
      <h2 style="font-size: 1.5rem; color: var(--primary); margin-bottom: 14px;">Page Not Found</h2>
      <p style="color: var(--text-muted); margin-bottom: 24px;">The page you are looking for might have been moved or does not exist.</p>
      <a href="<?php echo SITE_BASE_URL; ?>/" class="btn-hero-call">Return to Homepage</a>
    </div>
  </main>
  <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
