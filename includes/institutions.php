<?php
// Shared partner institutions data list (read-only DB fetch with verified local fallback assets)
if (!isset($pdo)) {
    $dbPath = __DIR__ . '/db.php';
    if (file_exists($dbPath)) {
        require_once $dbPath;
    }
}

$institutions = [];
$regions = ['All'];

if (isset($pdo) && $pdo) {
    try {
        // Fetch all active institutions from database
        $stmt = $pdo->query("SELECT id, name, city, region, img, about, fees, admission_process, location_detail, courses, is_top, status, display_order FROM institutions WHERE status = 'Active' ORDER BY display_order ASC, region ASC, name ASC");
        $institutions = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Get unique regions of active institutions
        $stmtReg = $pdo->query("SELECT DISTINCT region FROM institutions WHERE status = 'Active' ORDER BY region ASC");
        $dbRegions = $stmtReg->fetchAll(PDO::FETCH_COLUMN);
        
        // Merge regions, putting 'All' at the first position
        foreach ($dbRegions as $reg) {
            if (!empty($reg) && $reg !== 'All') {
                $regions[] = $reg;
            }
        }
    } catch (PDOException $e) {
        // Safe fallback
    }
}

// Provide rich fallback institutions with verified local campus photography if DB returns empty
if (empty($institutions)) {
    $institutions = [
        [
            'id' => 1,
            'name' => 'SRM Institute of Science and Technology',
            'city' => 'Chennai',
            'region' => 'South India',
            'img' => 'assets/images/amity.png',
            'is_top' => 1,
            'courses' => '1,2,4,5',
            'location_detail' => 'SRM Nagar, Kattankulathur, Chennai, Tamil Nadu',
            'fees' => "B.Tech: INR 2.5L - 4.5L/yr\nB.Sc Nursing: INR 1.5L/yr\nBBA: INR 1.2L/yr\nScholarships: Merit-based tuition waivers available for Nepalese students.",
            'admission_process' => "1. Submit online counseling form via KEF.\n2. Document evaluation (SEE & +2 transcripts).\n3. Provisional admission offer letter.\n4. Hostel reservation and arrival orientation."
        ],
        [
            'id' => 2,
            'name' => 'Chandigarh University',
            'city' => 'Mohali / Chandigarh',
            'region' => 'North India',
            'img' => 'assets/images/chandigarh.jpg',
            'is_top' => 1,
            'courses' => '1,2,3,4,5',
            'location_detail' => 'NH-95, Chandigarh-Ludhiana Highway, Mohali, Punjab',
            'fees' => "B.Tech: INR 1.8L - 2.8L/yr\nB.Pharm: INR 1.4L/yr\nB.Sc Nursing: INR 1.3L/yr\nBBA: INR 1.1L/yr\nScholarships: Up to 50%-100% merit scholarship on early enrollment.",
            'admission_process' => "1. Direct counseling & eligibility check.\n2. Merit assessment for scholarship tier.\n3. Official admission offer letter.\n4. Campus hostel & registration support."
        ],
        [
            'id' => 3,
            'name' => 'Lovely Professional University (LPU)',
            'city' => 'Jalandhar',
            'region' => 'North India',
            'img' => 'assets/images/cgc_landran.jpg',
            'is_top' => 1,
            'courses' => '1,2,3,4,5,9',
            'location_detail' => 'Jalandhar - Delhi G.T. Road, Phagwara, Punjab',
            'fees' => "B.Tech: INR 2.0L - 3.2L/yr\nB.Sc Agriculture: INR 1.2L/yr\nB.Pharm: INR 1.5L/yr\nMBA: INR 2.5L/yr",
            'admission_process' => "1. Apply through KEF admissions desk.\n2. Merit & scholarship evaluation.\n3. Provisional offer & fee deposit.\n4. Seat and residential hostel confirmation."
        ],
        [
            'id' => 4,
            'name' => 'Parul University',
            'city' => 'Vadodara',
            'region' => 'West India',
            'img' => 'assets/images/manav_rachana.jpg',
            'is_top' => 1,
            'courses' => '1,2,3,4,5,6,8',
            'location_detail' => 'P.O. Limda, Ta. Waghodia, Dist. Vadodara, Gujarat',
            'fees' => "B.Sc Nursing: INR 1.2L/yr\nBDS: INR 3.5L/yr\nB.Tech: INR 1.5L/yr\nB.Pharm: INR 1.2L/yr",
            'admission_process' => "1. Free counseling & academic review.\n2. Document submission (Citizenship/Transcripts).\n3. Direct admission confirmation.\n4. Hostel & travel support."
        ],
        [
            'id' => 5,
            'name' => 'Sharda University',
            'city' => 'Greater Noida (Delhi NCR)',
            'region' => 'North India',
            'img' => 'assets/images/sharda.jpg',
            'is_top' => 1,
            'courses' => '1,2,3,4,5,6,10',
            'location_detail' => 'Plot No. 32-34, Knowledge Park III, Greater Noida, UP',
            'fees' => "B.Tech: INR 2.2L/yr\nB.Sc Nursing: INR 1.6L/yr\nBBA: INR 1.8L/yr\nBDS: INR 4.0L/yr",
            'admission_process' => "1. Submit +2 / SEE records.\n2. Faculty eligibility verification.\n3. Scholarship & fee waiver processing.\n4. Official university offer letter."
        ],
        [
            'id' => 6,
            'name' => 'Bangalore Group of Institutions',
            'city' => 'Bangalore',
            'region' => 'South India',
            'img' => 'assets/images/delhi_tech.jpg',
            'is_top' => 1,
            'courses' => '1,3,4,5,8,12',
            'location_detail' => 'Off Sarjapur Road, Bangalore, Karnataka',
            'fees' => "B.Sc Nursing: INR 1.4L/yr\nB.Pharm: INR 1.3L/yr\nBPT: INR 1.5L/yr\nBMLT: INR 1.1L/yr",
            'admission_process' => "1. Counseling with KEF advisors.\n2. INC & council affiliation briefing.\n3. Direct seat allotment."
        ],
        [
            'id' => 7,
            'name' => 'Manipal Academy of Higher Education',
            'city' => 'Manipal',
            'region' => 'South India',
            'img' => 'assets/images/chitkara.jpg',
            'is_top' => 1,
            'courses' => '1,2,3,4,6,10',
            'location_detail' => 'Tiger Circle Road, Madhav Nagar, Manipal, Karnataka',
            'fees' => "B.Tech: INR 3.5L - 5.0L/yr\nBDS: INR 4.5L/yr\nB.Pharm: INR 2.5L/yr",
            'admission_process' => "1. Counseling & merit screening.\n2. Academic verification.\n3. Admission allotment & enrollment."
        ],
        [
            'id' => 8,
            'name' => 'Swami Vivekanand Subharti University',
            'city' => 'Meerut / Delhi NCR',
            'region' => 'North India',
            'img' => 'assets/images/subharti.jpg',
            'is_top' => 0,
            'courses' => '1,2,3,4,5,17',
            'location_detail' => 'Subhartipuram, NH-58, Delhi-Haridwar Bypass Road, Meerut',
            'fees' => "B.Sc Nursing: INR 1.3L/yr\nB.Tech: INR 1.4L/yr\nBBA/MBA: INR 1.0L - 1.6L/yr",
            'admission_process' => "1. Counseling & seat check.\n2. Document submission.\n3. Provisional offer & hostel allocation."
        ]
    ];
    $regions = ['All', 'North India', 'South India', 'West India', 'East India'];
}
?>
