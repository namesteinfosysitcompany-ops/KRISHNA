<?php
/**
 * Frontend-only media & presentation helpers for Krishna Education Foundation.
 * Ensures every image, logo, course card, destination, and accreditation asset renders
 * cleanly without modifying database records or backend behavior.
 */

if (!function_exists('kefResolveExistingLogo')) {
    function kefResolveExistingLogo(array $siteSettings, string $basePath = '/', bool $preferMark = false, bool $onDark = false): string {
        $candidates = [];
        $customDark = trim((string)($siteSettings['site_logo'] ?? ''));
        $customLight = trim((string)($siteSettings['site_logo_light'] ?? ''));
        // Treat legacy placeholder 'assets/images/logo.png' as unset unless overridden by a real upload/asset
        $hasCustomDark = ($customDark !== '' && $customDark !== 'assets/images/logo.png');
        $hasCustomLight = ($customLight !== '');

        if ($preferMark) {
            $candidates[] = 'assets/images/img4.png';
            if ($hasCustomDark) {
                $candidates[] = $customDark;
            }
            $candidates[] = 'assets/images/logo-full.png';
            $candidates[] = 'assets/images/logo1.png';
        } elseif ($onDark) {
            if ($hasCustomLight) {
                $candidates[] = $customLight;
            }
            $candidates[] = 'assets/images/logo-full-light.png';
            if ($hasCustomDark) {
                $candidates[] = $customDark;
            }
            $candidates[] = 'assets/images/logo-full.png';
            $candidates[] = 'assets/images/logo1.png';
        } else {
            if ($hasCustomDark) {
                $candidates[] = $customDark;
            }
            $candidates[] = 'assets/images/logo-full.png';
            $candidates[] = 'assets/images/logo1.png';
            $candidates[] = 'assets/images/logo.png';
            $candidates[] = 'assets/images/img4.png';
        }

        foreach ($candidates as $path) {
            if (strpos($path, 'http://') === 0 || strpos($path, 'https://') === 0) {
                return $path;
            }
            $clean = ltrim($path, '/');
            $abs = __DIR__ . '/../' . $clean;
            if (file_exists($abs)) {
                return $basePath . $clean . '?v=' . filemtime($abs);
            }
        }
        return $basePath . 'assets/images/logo-full.png';
    }
}

if (!function_exists('kefResolveVideoUrl')) {
    function kefResolveVideoUrl(?string $rawPath, string $basePath = '/', string $fallback = 'assets/videos/hero-bg.mp4'): string {
        $candidates = [];
        $raw = trim((string)$rawPath);
        if ($raw !== '') {
            $candidates[] = $raw;
        }
        if ($fallback !== '' && $fallback !== $raw) {
            $candidates[] = $fallback;
        }
        foreach ($candidates as $path) {
            $clean = ltrim(str_replace('\\', '/', $path), '/');
            if ($clean === '' || strpos($clean, '..') !== false) {
                continue;
            }
            $abs = __DIR__ . '/../' . $clean;
            if (is_file($abs)) {
                return $basePath . $clean . '?v=' . filemtime($abs);
            }
        }
        return '';
    }
}

if (!function_exists('kefResolveImageUrl')) {
    function kefResolveImageUrl(?string $rawPath, string $basePath = '/', string $fallback = 'assets/images/amity.png'): string {
        $raw = trim((string)$rawPath);

        // Map known broken external Unsplash URLs to verified local campus/city assets
        $brokenUrlMap = [
            'photo-1523050854058-8df90110c9f1' => 'assets/images/manav_rachana.jpg',
            'photo-1507679799987-c73779587ccf' => 'assets/images/sharda.jpg',
            'photo-1589136777351-fdc9c9c8c482' => 'assets/images/subharti.jpg',
            'photo-1562608264-a690e7552aa9' => 'assets/images/chandigarh.jpg',
            'photo-1609137144813-7d9921338f24' => 'assets/images/cgc_landran.jpg',
            'photo-1600585154340-be6161a56a0c' => 'assets/images/delhi_tech.jpg',
            'photo-1626621341517-bbf3d9990a23' => 'assets/images/chitkara.jpg',
            'photo-1626014903708-ec99c855a452' => 'assets/images/bhubaneswar.jpg',
        ];

        foreach ($brokenUrlMap as $needle => $localReplacement) {
            if ($raw !== '' && strpos($raw, $needle) !== false && file_exists(__DIR__ . '/../' . $localReplacement)) {
                return $basePath . $localReplacement;
            }
        }

        // Map missing accreditation files (nat1.jpeg..nat3.jpeg) to crisp local SVG emblems
        $missingFileMap = [
            'nat1.jpeg' => 'assets/images/nat1.svg',
            'nat2.jpeg' => 'assets/images/nat2.svg',
            'nat3.jpeg' => 'assets/images/nat3.svg',
            'assets/images/nat1.jpeg' => 'assets/images/nat1.svg',
            'assets/images/nat2.jpeg' => 'assets/images/nat2.svg',
            'assets/images/nat3.jpeg' => 'assets/images/nat3.svg',
        ];
        $normalizedKey = ltrim($raw, '/');
        if (isset($missingFileMap[$normalizedKey]) && file_exists(__DIR__ . '/../' . $missingFileMap[$normalizedKey])) {
            return $basePath . $missingFileMap[$normalizedKey];
        }

        if ($raw === '') {
            return $basePath . ltrim($fallback, '/');
        }

        if (strpos($raw, 'http://') === 0 || strpos($raw, 'https://') === 0) {
            return $raw;
        }

        $clean = ltrim($raw, '/');
        if (file_exists(__DIR__ . '/../' . $clean)) {
            return $basePath . $clean;
        }
        if (file_exists(__DIR__ . '/../assets/images/' . $clean)) {
            return $basePath . 'assets/images/' . $clean;
        }
        if (file_exists(__DIR__ . '/../uploads/' . $clean)) {
            return $basePath . 'uploads/' . $clean;
        }

        return $basePath . ltrim($fallback, '/');
    }
}

if (!function_exists('kefGetCourseVisual')) {
    function kefGetCourseVisual(array $course, string $basePath = '/'): array {
        $name = strtolower(trim($course['name'] ?? ''));
        $rawImg = trim((string)($course['img'] ?? ''));

        $map = [
            'nursing' => ['img' => 'assets/images/nursing.jpg', 'tag' => 'B.Sc / GNM / M.Sc', 'icon' => 'fa-user-nurse'],
            'engineering' => ['img' => 'assets/images/engineering.jpg', 'tag' => 'B.Tech / M.Tech / AI', 'icon' => 'fa-gears'],
            'pharmacy' => ['img' => 'assets/images/pharmacy.jpg', 'tag' => 'B.Pharm / Pharm.D', 'icon' => 'fa-pills'],
            'management' => ['img' => 'assets/images/management.jpg', 'tag' => 'BBA / MBA / Finance', 'icon' => 'fa-briefcase'],
            'computer' => ['img' => 'assets/images/computer_it.jpg', 'tag' => 'BCA / MCA / CS & AI', 'icon' => 'fa-laptop-code'],
            'dental' => ['img' => 'assets/images/dental.jpg', 'tag' => 'BDS / MDS Programs', 'icon' => 'fa-tooth'],
            'behavioral' => ['img' => 'assets/images/behavioral_science.jpg', 'tag' => 'Psychology & Social', 'icon' => 'fa-people-group'],
            'allied' => ['img' => 'assets/images/allied_health.jpg', 'tag' => 'BMLT / BPT / MIT', 'icon' => 'fa-heart-pulse'],
            'agriculture' => ['img' => 'assets/images/agriculture.jpg', 'tag' => 'B.Sc Agri / Forestry', 'icon' => 'fa-wheat-awn'],
            'medical' => ['img' => 'assets/images/medical.jpg', 'tag' => 'MBBS / MD / MS', 'icon' => 'fa-stethoscope'],
            'paramedical' => ['img' => 'assets/images/allied_health.jpg', 'tag' => 'BMLT / Optometry', 'icon' => 'fa-kit-medical'],
            'design' => ['img' => 'assets/images/chitkara.jpg', 'tag' => 'B.Des / UI-UX / Interior', 'icon' => 'fa-compass-drafting'],
            'arts' => ['img' => 'assets/images/behavioral_science.jpg', 'tag' => 'BA / MA Humanities', 'icon' => 'fa-palette'],
            'media' => ['img' => 'assets/images/manav_rachana.jpg', 'tag' => 'BJMC / Journalism', 'icon' => 'fa-bullhorn'],
            'science' => ['img' => 'assets/images/delhi_tech.jpg', 'tag' => 'B.Sc / M.Sc Research', 'icon' => 'fa-microscope'],
            'hotel' => ['img' => 'assets/images/amity.png', 'tag' => 'BHM / Hospitality', 'icon' => 'fa-bell-concierge'],
            'law' => ['img' => 'assets/images/chandigarh.jpg', 'tag' => 'BA LLB / BBA LLB', 'icon' => 'fa-scale-balanced'],
            'education' => ['img' => 'assets/images/sharda.jpg', 'tag' => 'B.Ed / M.Ed Teaching', 'icon' => 'fa-chalkboard-user'],
        ];

        $matched = ['img' => 'assets/images/amity.png', 'tag' => 'Degree Pathway', 'icon' => ($course['icon'] ?? 'fa-graduation-cap')];
        foreach ($map as $keyword => $meta) {
            if (strpos($name, $keyword) !== false) {
                $matched = $meta;
                break;
            }
        }

        if ($rawImg !== '' && strpos($rawImg, 'photo-1576091160550') === false && strpos($rawImg, 'photo-1541339907198') === false) {
            $imgUrl = kefResolveImageUrl($rawImg, $basePath, $matched['img']);
        } else {
            $imgUrl = kefResolveImageUrl($matched['img'], $basePath, 'assets/images/amity.png');
        }

        return [
            'img' => $imgUrl,
            'tag' => $matched['tag'],
            'icon' => !empty($course['icon']) ? $course['icon'] : $matched['icon'],
        ];
    }
}

if (!function_exists('kefGetDestinationVisual')) {
    function kefGetDestinationVisual(array $dest, string $basePath = '/'): string {
        $name = strtolower(trim($dest['name'] ?? ''));
        $rawImg = trim((string)($dest['img'] ?? ''));

        $cityFallbacks = [
            'delhi' => 'assets/images/delhi_tech.jpg',
            'bangalore' => 'assets/images/amity.png',
            'mumbai' => 'assets/images/manav_rachana.jpg',
            'coimbatore' => 'assets/images/coimbatore.jpg',
            'bhubaneswar' => 'assets/images/bhubaneswar.jpg',
            'visakhapatnam' => 'assets/images/coimbatore.jpg',
            'shimla' => 'assets/images/chandigarh.jpg',
            'punjab' => 'assets/images/cgc_landran.jpg',
            'chandigarh' => 'assets/images/chandigarh.jpg',
            'nagpur' => 'assets/images/chitkara.jpg',
            'kolkata' => 'assets/images/bhubaneswar.jpg',
            'dehradun' => 'assets/images/subharti.jpg',
        ];

        $fallback = 'assets/images/amity.png';
        foreach ($cityFallbacks as $key => $path) {
            if (strpos($name, $key) !== false) {
                $fallback = $path;
                break;
            }
        }

        return kefResolveImageUrl($rawImg, $basePath, $fallback);
    }
}

if (!function_exists('kefGetInstitutionVisual')) {
    function kefGetInstitutionVisual(array $uni, string $basePath = '/'): string {
        $name = strtolower(trim($uni['name'] ?? ''));
        $rawImg = trim((string)($uni['img'] ?? ''));

        $uniFallbacks = [
            'sharda' => 'assets/images/sharda.jpg',
            'chandigarh' => 'assets/images/chandigarh.jpg',
            'lovely' => 'assets/images/cgc_landran.jpg',
            'lpu' => 'assets/images/cgc_landran.jpg',
            'parul' => 'assets/images/manav_rachana.jpg',
            'srm' => 'assets/images/amity.png',
            'bangalore' => 'assets/images/delhi_tech.jpg',
            'manipal' => 'assets/images/chitkara.jpg',
            'alliance' => 'assets/images/subharti.jpg',
            'amity' => 'assets/images/amity.png',
            'chitkara' => 'assets/images/chitkara.jpg',
            'subharti' => 'assets/images/subharti.jpg',
        ];

        $fallback = 'assets/images/amity.png';
        foreach ($uniFallbacks as $key => $path) {
            if (strpos($name, $key) !== false) {
                $fallback = $path;
                break;
            }
        }

        return kefResolveImageUrl($rawImg, $basePath, $fallback);
    }
}

if (!function_exists('kefNormalizeFactLabel')) {
    function kefNormalizeFactLabel(string $label): string {
        // Polish legacy seed phrasing in frontend display without altering DB rows
        return str_ireplace('Admissions Seeded', 'Admissions Placed', $label);
    }
}

if (!function_exists('kefNormalizeSiteSettings')) {
    /**
     * Populate empty contact/hero defaults for frontend display without overwriting
     * values saved explicitly through the admin panel CMS.
     */
    function kefNormalizeSiteSettings(array $settings): array {
        $loc = trim((string)($settings['contact_location'] ?? ''));
        if ($loc === '') {
            $settings['contact_location'] = 'College Road, Biratnagar, Morang Nepal (Opposite side of Sikhshadeep college)';
        }

        $email = trim((string)($settings['contact_email'] ?? ''));
        if ($email === '') {
            $settings['contact_email'] = 'info.kefnepal@gmail.com';
        }

        $phone = trim((string)($settings['contact_phone'] ?? ''));
        if ($phone === '') {
            $settings['contact_phone'] = '+977-9907765812 / 977-9700519638';
        }

        $wa = trim((string)($settings['whatsapp_number'] ?? ''));
        if ($wa === '') {
            $settings['whatsapp_number'] = '+9779907765812';
        }

        $heroTitle = trim((string)($settings['hero_title'] ?? ''));
        if ($heroTitle === '') {
            $settings['hero_title'] = "Unlock Your Full\nEducational Potential in India and Abroad";
        }

        return $settings;
    }
}

if (!function_exists('kefRenderPhoneLinks')) {
    /**
     * Render slash-separated phone numbers as separate clickable tel: links.
     */
    function kefRenderPhoneLinks(string $rawPhone, string $linkClass = ''): string {
        $parts = array_filter(array_map('trim', explode('/', $rawPhone)));
        if (empty($parts)) {
            return '';
        }
        $escape = static function (string $val): string {
            return htmlspecialchars($val, ENT_QUOTES, 'UTF-8');
        };
        $rendered = [];
        foreach ($parts as $num) {
            $digits = preg_replace('/[^0-9+]/', '', $num);
            if ($digits !== '' && $digits[0] !== '+') {
                $digits = '+' . $digits;
            }
            $clsAttr = $linkClass !== '' ? ' class="' . $escape($linkClass) . '"' : '';
            $rendered[] = '<a href="tel:' . $escape($digits) . '"' . $clsAttr . '>' . $escape($num) . '</a>';
        }
        return implode(' / ', $rendered);
    }
}

if (!function_exists('kefStripPhpFromSingleUrl')) {
    /**
     * Convert an internal public .php URL to an extensionless clean URL while preserving queries and hashes.
     */
    function kefStripPhpFromSingleUrl(string $url): string {
        if ($url === '' || $url[0] === '#' || stripos($url, 'mailto:') === 0 || stripos($url, 'tel:') === 0 || stripos($url, 'javascript:') === 0) {
            return $url;
        }
        if (strpos($url, '://') !== false && stripos($url, 'krishnaeducationfoundation.edu.np') === false) {
            $host = $_SERVER['HTTP_HOST'] ?? '';
            if ($host === '' || stripos($url, $host) === false) {
                return $url;
            }
        }
        if (preg_match('~(?:^|/)(jaiswal|api|uploads|includes|assets|cache)(?:/|$)~i', $url) ||
            preg_match('~(?:^|/)(submit_form|logout|setup|check_status|jaiswal@krishna|403|404|500)\.php(?=$|\?|#)~i', $url)) {
            return $url;
        }
        $cleaned = preg_replace_callback(
            '~(^|/)index\.php(?=$|\?|#)~i',
            static function (array $m): string {
                return $m[1] === '' ? './' : $m[1];
            },
            $url
        );
        if (!is_string($cleaned)) {
            return $url;
        }
        $cleaned = preg_replace('~([a-zA-Z0-9_-]+)\.php(?=$|\?|#)~', '$1', $cleaned);
        if (!is_string($cleaned)) {
            return $url;
        }
        if ($cleaned === './?') {
            return '?';
        }
        return $cleaned;
    }
}

if (!function_exists('kefStripPhpUrlsFromHtml')) {
    /**
     * Output-buffer filter rewriting internal public .php links inside HTML href/action attributes.
     */
    function kefStripPhpUrlsFromHtml(string $html): string {
        if ($html === '' || stripos($html, '.php') === false) {
            return $html;
        }
        $result = preg_replace_callback(
            '~\b(href|action)\s*=\s*(["\'])([^"\']*?\.php(?:\?[^"\']*)?(?:#[^"\']*)?)\2~i',
            static function (array $m): string {
                return $m[1] . '=' . $m[2] . kefStripPhpFromSingleUrl($m[3]) . $m[2];
            },
            $html
        );
        return is_string($result) ? $result : $html;
    }
}
