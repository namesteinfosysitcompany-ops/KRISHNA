<?php
/**
 * Shared Study Abroad Requirements Data & Responsive UI Renderers
 * For Krishna Education Foundation (KEF) — Frontend Display Layer
 */

if (!function_exists('h')) {
    function h($s) {
        return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('kefGetCountryBannerVisual')) {
    function kefGetCountryBannerVisual(string $code, string $basePath = '/'): string {
        $map = [
            'AU'  => 'assets/images/world/australia.jpg',
            'CA'  => 'assets/images/world/canada.jpg',
            'UK'  => 'assets/images/world/uk.jpg',
            'US'  => 'assets/images/world/usa.jpg',
            'USA' => 'assets/images/world/usa.jpg',
            'BD'  => 'assets/images/world/bangladesh.jpg',
            'EU'  => 'assets/images/world/europe.jpg',
            'IN'  => 'assets/images/world/india.jpg',
        ];
        $rel = $map[strtoupper(trim($code))] ?? 'assets/images/world/uk.jpg';
        $full = __DIR__ . '/../' . $rel;
        if (file_exists($full)) {
            return $basePath . $rel;
        }
        return $basePath . 'assets/images/services/university.jpg';
    }
}

if (!function_exists('kefGetAllDestinationProfiles')) {
    function kefGetAllDestinationProfiles(): array {
        static $profiles = null;
        if ($profiles !== null) {
            return $profiles;
        }

        $nepalGeneralAcademicDocs = [
            'Valid Nepali Passport (minimum 12–18 months remaining validity) and Citizenship Certificate copy',
            'SEE / 10th Grade Marksheet, Character Certificate, and Pass Certificate',
            '+2 / 12th Grade Academic Transcript, Provisional, Character, and Migration Certificates',
            'Bachelor’s Degree Certificate, Consolidated Transcripts, and Semester Marksheets (for Postgraduate applicants)',
            'Updated Academic & Work Curriculum Vitae (CV) with gap justification letters (if applicable)',
            '2–3 Academic / Employer Letters of Recommendation (LoR) on official institutional letterhead',
            'Recent digital passport-sized photographs meeting biometric visa photo size specifications',
        ];

        $nepalGeneralFinanceNocDocs = [
            'MoEST No Objection Certificate (NOC) generated online after receiving university offer letter',
            'Proof of Sufficient Liquid Funds: Grade "A" Nepali Commercial Bank Balance Certificate & 3–6 Month Statement',
            'Education Loan Sanction Letter & Disbursement Schedule (accepted from approved Grade "A" Nepali banks)',
            'Sponsor Income Source Documents: Salary slips, business audit, rental agreements & Ward Office Income Verification',
            'Family Relationship Verification Certificate issued by Local Ward Office (with official English translation)',
            'Tax Clearance Certificate from Inland Revenue Department (IRD) / Ward Office for latest fiscal year',
            'Certified Statement of Purpose (SOP) / Genuine Student (GS) Essay explaining study plan & return intent',
        ];

        $kefSupportServices = [
            ['title' => '1. Personalized Career & Course Counseling', 'text' => 'One-on-one counseling at our Biratnagar center to match your +2/Bachelor grades, career objectives, and family budget with high-employability programs abroad.'],
            ['title' => '2. University Shortlisting & Direct Applications', 'text' => 'Strategic shortlisting across public and top-ranked universities with fee-waiver checks, LoR/SOP formatting, and error-free online application lodgement.'],
            ['title' => '3. IELTS, PTE, TOEFL & SAT Preparation', 'text' => 'Structured preparation classes, weekly mock computer-lab exams, and writing/speaking feedback sessions so you clear university band scores in your first attempt.'],
            ['title' => '4. Scholarship & Financial Waiver Filing', 'text' => 'Dedicated applications for early-bird bursaries, academic merit discounts (15%–100%), and government-funded fellowship seats where eligible.'],
            ['title' => '5. Financial Audit, Bank Balance & MoEST NOC Support', 'text' => 'Step-by-step verification of sponsor income, tax clearance, Ward Office relationship certificates, Grade "A" education loans, and online MoEST NOC processing.'],
            ['title' => '6. Genuine Student (GS) / Visa Interview Coaching', 'text' => 'Simulated GS interviews (Australia/UK credibility, US F-1 visa officer mock sessions) focused on clear academic articulation and financial transparency.'],
            ['title' => '7. Student Health Cover, GIC & Forex Guidance', 'text' => 'Assistance arranging OSHC, UK IHS, GIC certificates, tuition TT transfers, and student health insurance compliance prior to visa filing.'],
            ['title' => '8. Pre-Departure Briefing, Flights & Arrival Support', 'text' => 'Comprehensive orientation covering accommodation options, banking, TFN/SIN/NI setup, part-time work rights compliance, and airport pickup coordination.'],
        ];

        $profiles = [
            'AU' => [
                'code' => 'AU',
                'name' => 'Australia',
                'select_value' => 'Australia',
                'detail_url' => 'study-in-australia.php',
                'visa_label' => 'Student Visa (Subclass 500)',
                'min_english' => 'IELTS 6.0–6.5 / PTE 50–58',
                'min_gpa' => 'GPA 2.6+ (+2) / 55%+ (PG)',
                'intakes_short' => 'Feb, Jul & Nov',
                'tuition_short' => 'AUD 25,000 – 45,000 / yr',
                'living_short' => 'AUD 29,710 / yr',
                'work_short' => '48 hrs / fortnight',
                'post_study_short' => '2 – 4 Yrs (Subclass 485)',
                'hero_badge' => 'CRICOS Registered • Subclass 500 Support',
                'eligibility_intro' => 'Nepali applicants must satisfy both Australian university academic entry standards and Department of Home Affairs Student Visa (Subclass 500) conditions — including the Genuine Student (GS) requirement, CoE confirmation, financial capacity, and OSHC.',
                'eligibility_bullets' => [
                    'Full-time enrolment offer and electronic Confirmation of Enrolment (CoE) from a CRICOS-registered Australian institution.',
                    'Pass the Genuine Student (GS) requirement by clearly addressing study motivation, ties to Nepal, and career value of the degree.',
                    'Demonstrate financial capacity covering 12 months of living expenses (AUD 29,710), first-year tuition, and return airfare (~AUD 2,000).',
                    'Meet English language minimums (generally IELTS 6.0 overall for UG, 6.5 overall for PG, or equivalent PTE Academic / TOEFL iBT).',
                    'Purchase Overseas Student Health Cover (OSHC) covering the entire duration of the student visa prior to lodgement.',
                    'Complete Biometrics collection and Health Examination with an immigration-approved panel clinic in Nepal.',
                    'Hold a valid MoEST No Objection Certificate (NOC) before foreign currency tuition transfer and departure.',
                    'If under 18 years old, provide a signed Confirmation of Appropriate Accommodation and Welfare (CAAW).',
                ],
                'academic_criteria' => [
                    ['Criteria', 'Undergraduate (Bachelor)', 'Postgraduate (Master)', 'VET / Diploma Pathway'],
                    ['Academic Qualification', 'NEB +2 or A-Levels equivalent', 'Recognized 3- or 4-year Bachelor degree', '+2 or SEE with foundation pathway'],
                    ['Minimum GPA / Marks', 'GPA 2.60+ (55%–65%+); Nursing/Engg higher', '55%–65%+ / 2.5–3.0 CGPA (course dependent)', 'GPA 2.20–2.50+ (varies by college)'],
                    ['Acceptable Study Gap', 'Up to 1.5–2 years with verified work/study proof', 'Up to 4–5 years with continuous work/tax proof', 'Up to 2 years with genuine justification'],
                    ['English Proficiency', 'IELTS 6.0 (min 5.5) • PTE 50+ • TOEFL 60+', 'IELTS 6.5 (min 6.0) • PTE 58+ • TOEFL 79+', 'IELTS 5.5–6.0 • PTE 46–50+'],
                    ['Financial Proof (Annual)', '1st Yr Tuition + AUD 29,710 living + airfare', '1st Yr Tuition + AUD 29,710 living + airfare', '1st Yr Tuition + AUD 29,710 living'],
                    ['Health Insurance', 'Compulsory OSHC (~AUD 650–850 / yr)', 'Compulsory OSHC (~AUD 650–850 / yr)', 'Compulsory OSHC (~AUD 650 / yr)'],
                ],
                'documents' => [
                    'academic' => $nepalGeneralAcademicDocs,
                    'english' => [
                        'Valid IELTS Academic (6.0–7.0), PTE Academic (50–65+), or TOEFL iBT test report form (valid 2 years)',
                        'Portfolio of design/architecture projects (for Creative Arts / Architecture programs)',
                        'Employment Reference Letters on company letterhead with PAN/tax proof (essential for Master’s & gap explanation)',
                        'CoE Issuance prerequisites: Signed Student Acceptance Agreement and initial tuition deposit receipt',
                    ],
                    'finance' => array_merge($nepalGeneralFinanceNocDocs, [
                        'Genuine Student (GS) Written Responses (4 structured short answers covering background, course choice, and future benefits)',
                        'Annual Income Proof for Sponsors (most Australian Level-1/2 universities prefer steady verifiable family annual income)',
                    ]),
                    'visa' => [
                        'Confirmation of Enrolment (CoE) with CRICOS course & provider codes',
                        'Overseas Student Health Cover (OSHC) Policy Certificate (Bupa, Allianz, Medibank, NIB, or ahm)',
                        'HAP ID & Panel Clinic Medical Clearance Certificate (IOM Kathmandu / Norvic)',
                        'Biometrics Appointment Receipt (VFS Global Kathmandu) & Nepal Police Clearance Certificate',
                    ],
                ],
                'cost_table' => [
                    ['Cost Category', 'Undergraduate (UG)', 'Postgraduate (PG)', 'VET / Diploma'],
                    ['Annual Tuition Fees', 'AUD 26,000 – 45,000', 'AUD 28,000 – 50,000', 'AUD 14,000 – 24,000'],
                    ['DHA Living Requirement', 'AUD 29,710 / year', 'AUD 29,710 / year', 'AUD 29,710 / year'],
                    ['OSHC Health Cover', 'AUD 650 – 850 / yr', 'AUD 650 – 850 / yr', 'AUD 600 – 800 / yr'],
                    ['Books, Visa & Setup', 'AUD 2,000 – 2,800', 'AUD 2,000 – 2,800', 'AUD 1,800 – 2,500'],
                    ['Estimated Year-1 Budget', 'AUD 58,000 – 78,000', 'AUD 60,000 – 83,000', 'AUD 46,000 – 56,000'],
                ],
                'cities' => [
                    ['city' => 'Sydney, NSW', 'cost' => 'AUD 2,400 – 3,000 / mo', 'note' => 'Global financial hub; higher housing rents offset by vibrant hospitality, IT, and healthcare part-time roles.'],
                    ['city' => 'Melbourne, VIC', 'cost' => 'AUD 2,100 – 2,800 / mo', 'note' => 'Australia’s top student city with Group of Eight research campuses, extensive tram transit, and strong Nepali community.'],
                    ['city' => 'Brisbane, QLD', 'cost' => 'AUD 1,800 – 2,400 / mo', 'note' => 'Warm subtropical weather, lower rent than Sydney, and fast-growing engineering and health employment corridor.'],
                    ['city' => 'Adelaide, SA', 'cost' => 'AUD 1,650 – 2,200 / mo', 'note' => 'Classified as a regional hub offering extra post-study work extensions and generous state merit scholarships.'],
                    ['city' => 'Perth, WA', 'cost' => 'AUD 1,700 – 2,300 / mo', 'note' => 'Strong mining, civil, and energy engineering market alongside regional post-study visa incentives.'],
                ],
                'gov_scholarship' => [
                    'title' => 'Australia Awards & Destination Australia Scholarships',
                    'badge' => 'Govt. Funded / Regional Grants',
                    'desc' => 'Covers full or partial tuition fees, return airfare, establishment allowance, and living stipends (up to AUD 15,000/yr under Destination Australia for regional campuses) for outstanding Nepali students.',
                ],
                'uni_scholarships' => [
                    ['name' => 'University of Sydney International', 'badge' => 'Up to AUD 40k', 'uni' => 'University of Sydney', 'desc' => 'Vice-Chancellor’s & faculty merit bursaries for high-achieving UG and PG entrants.'],
                    ['name' => 'Melbourne International UG', 'badge' => '25% – 100% Off', 'uni' => 'University of Melbourne', 'desc' => 'Automatic merit consideration at application for top +2/A-Level academic achievers.'],
                    ['name' => 'Monash International Merit', 'badge' => 'AUD 10,000 / yr', 'uni' => 'Monash University', 'desc' => 'Annual tuition grant (up to AUD 50,000 total) awarded based on academic record and statement.'],
                    ['name' => 'Griffith Remarkable Scholarship', 'badge' => '50% Tuition Waiver', 'uni' => 'Griffith University', 'desc' => 'Halves tuition fees across the duration of eligible bachelor’s and master’s programs.'],
                    ['name' => 'UQ International Excellence', 'badge' => '25% Tuition Off', 'uni' => 'University of Queensland', 'desc' => 'Merit-based reduction across business, IT, and science coursework degrees.'],
                    ['name' => 'Deakin & La Trobe Vice-Chancellor', 'badge' => '20% – 30% Off', 'uni' => 'Deakin / La Trobe / ECU', 'desc' => 'Accessible international bursaries widely awarded to qualifying Nepali +2 and bachelor graduates.'],
                ],
                'top_universities' => [
                    ['name' => 'University of Sydney', 'city' => 'Sydney, NSW', 'tag' => 'Go8 • Global Top 20'],
                    ['name' => 'Monash University', 'city' => 'Melbourne, VIC', 'tag' => 'Pharmacy, Engg & IT'],
                    ['name' => 'University of Queensland', 'city' => 'Brisbane, QLD', 'tag' => 'Research & Biotechnology'],
                    ['name' => 'Deakin University', 'city' => 'Melbourne & Geelong', 'tag' => 'IT, Business & Nursing'],
                    ['name' => 'Macquarie University', 'city' => 'Sydney, NSW', 'tag' => 'Accounting, Data & Finance'],
                    ['name' => 'Edith Cowan University', 'city' => 'Perth, WA', 'tag' => 'Cybersecurity & Health'],
                ],
                'intakes' => [
                    ['title' => 'Semester 1 (February Intake — Primary)', 'text' => 'Largest intake offering the full catalog of undergraduate, postgraduate, nursing, and engineering programs across Australia. Recommended application deadline: October–November prior year.'],
                    ['title' => 'Semester 2 (July Intake — Major)', 'text' => 'Second major intake available across almost all Australian universities. Recommended application deadline: March–April for smooth GS assessment, CoE issuance, and visa lodgement.'],
                    ['title' => 'Semester 3 / Trimester (October – November)', 'text' => 'Ideal for fast-track IT, Business, Accounting, and Hospitality degrees at multi-trimester institutions (Griffith, Deakin, UTS, Kaplan, Torrens).'],
                    ['title' => 'Application Timeline Checklist for Nepali Applicants', 'text' => 'Begin IELTS/PTE prep and university shortlisting at least 5–6 months ahead so GS document verification, sponsor income audits, and MoEST NOC complete comfortably before intake.'],
                ],
                'apply_steps' => [
                    ['title' => 'Shortlist CRICOS Course & Campus', 'text' => 'Consult with KEF advisors in Biratnagar to choose accredited courses aligned with your +2/Bachelor stream and budget.'],
                    ['title' => 'Pass English & Academic Checks', 'text' => 'Verify GPA thresholds and obtain required IELTS Academic or PTE Academic band scores through KEF coaching.'],
                    ['title' => 'Submit University Application', 'text' => 'Lodge applications with verified transcripts, SOP, CV, and scholarship forms to secure your Conditional/Full Offer.'],
                    ['title' => 'Clear GS & Financial Assessment', 'text' => 'Complete university Genuine Student (GS) interview, submit verified income/loan proofs, pay tuition deposit, and obtain CoE.'],
                    ['title' => 'Obtain MoEST NOC & OSHC', 'text' => 'Collect your No Objection Certificate from MoEST, purchase OSHC, and finalize health checkups and police clearance.'],
                    ['title' => 'Lodge Subclass 500 & Biometrics', 'text' => 'File visa on ImmiAccount with KEF review, complete VFS biometrics in Kathmandu, and attend our pre-departure briefing.'],
                ],
                'post_study' => [
                    ['label' => 'Temporary Graduate (Subclass 485)', 'title' => 'Temporary Graduate Visa (Subclass 485)', 'text' => 'Provides 2 years of full-time post-study work rights after a Bachelor’s or coursework Master’s degree, and 3+ years for PhD or eligible regional graduates (bonus 1–2 years in Adelaide, Perth, Hobart, Darwin, or Gold Coast).'],
                    ['label' => 'Regional Bonus & Priority Sectors', 'title' => 'Regional Study Advantages & Priority Occupations', 'text' => 'Studying and working in designated regional hubs (South Australia, Western Australia, Queensland regional corridors) grants extra migration points and extended post-study work validity for Nurses, Engineers, Teachers, and IT graduates.'],
                    ['label' => 'Skilled Migration (189 / 190 / 491)', 'title' => 'General Skilled Migration (Subclass 189, 190 & 491)', 'text' => 'Graduates whose qualifications match Australia’s Core Skills Occupation List can complete a Professional Year / skill assessment and gain points through Australian study, work experience, and state nomination.'],
                    ['label' => 'Employer Sponsored (Subclass 482)', 'title' => 'Skills in Demand (Subclass 482) Sponsorship', 'text' => 'Accredited Australian employers can sponsor high-performing international graduates into full-time specialist roles, creating an employer-backed transition toward long-term residency.'],
                ],
                'services' => $kefSupportServices,
            ],

            'CA' => [
                'code' => 'CA',
                'name' => 'Canada',
                'select_value' => 'Canada',
                'detail_url' => 'study-in-canada.php',
                'visa_label' => 'Canada Study Permit (IRCC / PAL)',
                'min_english' => 'IELTS 6.0–6.5 / PTE 60+',
                'min_gpa' => '60%–70%+ / GPA 2.7+',
                'intakes_short' => 'Sept, Jan & May',
                'tuition_short' => 'CAD 17,000 – 38,000 / yr',
                'living_short' => 'CAD 20,635 / yr',
                'work_short' => 'Up to 24 hrs / wk',
                'post_study_short' => 'Up to 3 Yrs PGWP',
                'hero_badge' => 'DLI Institutions • PGWP & Express Entry Aligned',
                'eligibility_intro' => 'To secure a Canadian Study Permit from Nepal, applicants need a Letter of Acceptance (LOA) from a Designated Learning Institution (DLI), a Provincial/Territorial Attestation Letter (PAL/TAL where applicable), proof of first-year tuition plus IRCC’s CAD 20,635+ living funds, and valid English scores.',
                'eligibility_bullets' => [
                    'Hold an official Letter of Acceptance (LOA) from an IRCC-approved Designated Learning Institution (DLI).',
                    'Obtain a Provincial or Territorial Attestation Letter (PAL/TAL) issued through your Canadian province/institution.',
                    'Demonstrate financial sufficiency for 1st-year tuition plus CAD 20,635 minimum annual living expenses (plus travel costs).',
                    'Satisfy English proficiency requirements (IELTS Academic 6.0–6.5 overall with no band < 6.0, or PTE / TOEFL equivalent).',
                    'Provide a well-structured Statement of Purpose (SOP) showing logical progression from previous studies and home ties to Nepal.',
                    'Undergo upfront Immigration Medical Examination (IME) by an IRCC panel physician and provide Nepal Police Clearance.',
                    'Hold a valid MoEST No Objection Certificate (NOC) before tuition remittance and visa filing.',
                    'Verify Post-Graduation Work Permit (PGWP) field-of-study eligibility rules for non-degree diploma vs degree programs.',
                ],
                'academic_criteria' => [
                    ['Criteria', 'Undergraduate / Bachelor', 'Postgraduate / Master', 'PGWP-Aligned Diploma'],
                    ['Academic Qualification', 'NEB +2 or A-Levels equivalent', '4-Yr Bachelor (or 3-Yr + PG Diploma)', '+2 pass with solid core subject scores'],
                    ['Minimum Academic Score', '65%–75%+ (Top Unis 75%+)', '65%–75%+ / 2.8+ CGPA; GMAT for top MBA', '60%+ with no major backlogs'],
                    ['Acceptable Study Gap', 'Up to 1.5–2 years with clear documentation', 'Up to 4–5 years with verified employment', 'Up to 2–3 years with work proof'],
                    ['English Proficiency', 'IELTS 6.5 (min 6.0) • PTE 60+ • TOEFL 86+', 'IELTS 6.5–7.0 • PTE 60–65 • TOEFL 90+', 'IELTS 6.0–6.5 (no band < 6.0)'],
                    ['Living Cost Proof', 'CAD 20,635 / yr + 1st-yr tuition paid/held', 'CAD 20,635 / yr + 1st-yr tuition paid/held', 'CAD 20,635 / yr + tuition deposit'],
                    ['PAL / TAL Required', 'Yes (most provinces unless exempt)', 'Master’s / PhD now require PAL (check current IRCC quota)', 'Yes, issued post tuition deposit'],
                ],
                'documents' => [
                    'academic' => $nepalGeneralAcademicDocs,
                    'english' => [
                        'Official IELTS Academic, PTE Academic, or TOEFL iBT score card matching university/college sub-score cutoffs',
                        'GRE or GMAT score report (required by select Canadian business schools and research engineering departments)',
                        'Updated Résumé & 2 Academic/Employer Reference Letters (essential for Master’s & MBA admission)',
                    ],
                    'finance' => array_merge($nepalGeneralFinanceNocDocs, [
                        'First-Year Tuition Fee Payment Receipt & Official DLI Provincial Attestation Letter (PAL)',
                        'Guaranteed Investment Certificate (GIC) or Canadian Bank Deposit / Grade "A" Liquid Education Loan & 4–6 Month Statements',
                    ]),
                    'visa' => [
                        'Official DLI Letter of Acceptance (LOA) with DLI number and Provincial Attestation Letter (PAL)',
                        'Upfront Immigration Medical Exam (IME) Information Sheet (eMedical)',
                        'IRCC Study Permit Forms (IMM 1294, IMM 5645 Family Information), Police Clearance & VFS Biometrics Letter',
                    ],
                ],
                'cost_table' => [
                    ['Cost Category', 'Undergraduate Degree', 'Postgraduate / Master', 'College Diploma'],
                    ['Annual Tuition Fees', 'CAD 22,000 – 38,000', 'CAD 20,000 – 36,000', 'CAD 15,500 – 21,000'],
                    ['IRCC Living Requirement', 'CAD 20,635 / year', 'CAD 20,635 / year', 'CAD 20,635 / year'],
                    ['Provincial Health Cover', 'CAD 750 – 1,100 / yr', 'CAD 750 – 1,100 / yr', 'CAD 750 – 1,100 / yr'],
                    ['Books & Transit Pass', 'CAD 1,500 – 2,200', 'CAD 1,500 – 2,200', 'CAD 1,200 – 1,800'],
                    ['Estimated Year-1 Budget', 'CAD 44,500 – 61,500', 'CAD 42,500 – 59,500', 'CAD 38,000 – 44,500'],
                ],
                'cities' => [
                    ['city' => 'Toronto / GTA, ON', 'cost' => 'CAD 1,900 – 2,600 / mo', 'note' => 'Canada’s financial and tech powerhouse; extensive co-op internships in banking, IT, and healthcare.'],
                    ['city' => 'Vancouver, BC', 'cost' => 'CAD 2,000 – 2,700 / mo', 'note' => 'Mild Pacific climate with thriving film/media, logistics, hospitality, and computer science employers.'],
                    ['city' => 'Calgary & Edmonton, AB', 'cost' => 'CAD 1,450 – 1,950 / mo', 'note' => 'Lower taxes (no PST), affordable housing, and strong energy/civil engineering & business markets.'],
                    ['city' => 'Montreal, QC', 'cost' => 'CAD 1,400 – 1,900 / mo', 'note' => 'World-class AI research hubs (McGill/Concordia) alongside budget-friendly student neighborhoods.'],
                    ['city' => 'Halifax & Winnipeg', 'cost' => 'CAD 1,300 – 1,750 / mo', 'note' => 'Smaller Atlantic/Prairie cities prized for friendly Provincial Nominee (PNP) pathways and low rents.'],
                ],
                'gov_scholarship' => [
                    'title' => 'Vanier Canada Graduate & Provincial Entrance Awards',
                    'badge' => 'National Research & Merit',
                    'desc' => 'High-achieving Master’s, PhD, and direct-entry Bachelor students qualify for federal fellowships, provincial graduate awards, and co-op salary placements that offset living expenses.',
                ],
                'uni_scholarships' => [
                    ['name' => 'University of Toronto International Scholar', 'badge' => 'CAD 10,000 – 100%', 'uni' => 'University of Toronto', 'desc' => 'Need and merit recognition for exceptional high-school academic leaders.'],
                    ['name' => 'UBC International Major Entrance', 'badge' => 'Up to Full Tuition', 'uni' => 'University of British Columbia', 'desc' => 'Renewable entrance scholarship awarded to incoming international bachelor scholars.'],
                    ['name' => 'Waterloo Co-op Paid Work Terms', 'badge' => 'CAD 10k–18k / Term', 'uni' => 'University of Waterloo', 'desc' => 'Earn substantial paid tech/engineering wages across alternating study and co-op semesters.'],
                    ['name' => 'Dalhousie & Memorial Merit Grants', 'badge' => 'CAD 2,500 – 15,000', 'uni' => 'Atlantic Universities', 'desc' => 'Accessible renewable entrance awards paired with comparatively lower base tuition rates.'],
                    ['name' => 'Seneca, Humber & George Brown Bursaries', 'badge' => 'CAD 1,500 – 4,000', 'uni' => 'Ontario Public Colleges', 'desc' => 'Entrance grants based on IELTS and +2 performance for PGWP-eligible degree programs.'],
                    ['name' => 'University of Alberta Gold Standard', 'badge' => 'Up to CAD 9,000', 'uni' => 'University of Alberta', 'desc' => 'Automatic admission scholarships evaluated from top 5%–15% GPA applicants.'],
                ],
                'top_universities' => [
                    ['name' => 'University of Toronto', 'city' => 'Toronto, ON', 'tag' => 'Engineering, AI & Rotman'],
                    ['name' => 'University of British Columbia', 'city' => 'Vancouver, BC', 'tag' => 'Data Science & Business'],
                    ['name' => 'University of Alberta', 'city' => 'Edmonton, AB', 'tag' => 'Engineering & Nursing'],
                    ['name' => 'Seneca Polytechnic / Humber', 'city' => 'Toronto, ON', 'tag' => 'Co-op Degrees & Diplomas'],
                    ['name' => 'Dalhousie University', 'city' => 'Halifax, NS', 'tag' => 'CS, Ocean & Health Sciences'],
                    ['name' => 'Conestoga / Fanshawe College', 'city' => 'Ontario Hubs', 'tag' => 'Applied Trades & Healthcare'],
                ],
                'intakes' => [
                    ['title' => 'Fall Intake (September — Primary)', 'text' => 'Widest seat availability, full scholarship pools, and highest co-op program choice. Start applications 8–10 months ahead to guarantee Provincial Attestation Letter (PAL) turnaround.'],
                    ['title' => 'Winter Intake (January — Major)', 'text' => 'Popular second option for IT, Engineering, Management, and Diploma programs. Apply by July–August of the preceding year.'],
                    ['title' => 'Summer / Spring Intake (May — Selective)', 'text' => 'Available primarily at public polytechnics and select universities for diploma, BBA, and nursing bridge seats.'],
                    ['title' => 'PAL Quota & Visa Lead Time Advisory', 'text' => 'Because PAL allocations and IRCC processing can take 6–12 weeks, KEF recommends finalizing your DLI application and tuition deposit 4–6 months prior to class start.'],
                ],
                'apply_steps' => [
                    ['title' => 'Verify DLI & PGWP Eligibility', 'text' => 'Confirm both institutional DLI standing and current PGWP program compliance with KEF Canada counselors.'],
                    ['title' => 'Apply Early & Reserve Seats', 'text' => 'Submit transcripts, SOP, and English scores ahead of university scholarship & program quotas.'],
                    ['title' => 'Pay Deposit & Receive PAL', 'text' => 'Accept your Offer Letter, transfer the required deposit via MoEST NOC, and obtain your LOA + PAL.'],
                    ['title' => 'Arrange Financial Proof / GIC', 'text' => 'Secure your GIC/liquid bank funds (CAD 20,635+), tax clearance, and sponsor income certificates.'],
                    ['title' => 'Complete Upfront IME Medical', 'text' => 'Book an IRCC panel medical examination and prepare police clearance & family forms.'],
                    ['title' => 'File IRCC Study Permit & Fly', 'text' => 'Submit Study Permit online via GCKey/IRCC portal, complete VFS biometrics, and plan pre-departure arrival.'],
                ],
                'post_study' => [
                    ['label' => 'Post-Graduation Work Permit (PGWP)', 'title' => 'Post-Graduation Work Permit (PGWP)', 'text' => 'Allows graduates from eligible Canadian degree and qualifying public DLI programs to work full-time in Canada for up to 3 years depending on program length.'],
                    ['label' => 'Canadian Experience Class (CEC)', 'title' => 'Express Entry – Canadian Experience Class', 'text' => 'One year of skilled Canadian work experience on a PGWP unlocks priority draws under Express Entry’s Canadian Experience Class for Permanent Residency.'],
                    ['label' => 'Provincial Nominee Programs (PNP)', 'title' => 'Provincial Nominee Pathways (OINP, BCPNP, AAIP, SINP)', 'text' => 'Provinces offer dedicated International Graduate streams with lower CRS score barriers or job-offer paths in healthcare, engineering, and skilled tech fields.'],
                    ['label' => 'Spousal & Further Research Options', 'title' => 'Master’s / PhD Spousal Support & Pathways', 'text' => 'Master’s and doctoral students enjoy broad spousal open work permit eligibility and funded TA/RA campus career stepping stones.'],
                ],
                'services' => $kefSupportServices,
            ],

            'UK' => [
                'code' => 'UK',
                'name' => 'United Kingdom',
                'select_value' => 'UK',
                'detail_url' => 'study-in-uk.php',
                'visa_label' => 'UK Student Route Visa (CAS)',
                'min_english' => 'IELTS 6.0 / PTE 54+ / MOI',
                'min_gpa' => '55%–60%+ (+2 / Bachelor)',
                'intakes_short' => 'Sept & Jan (May select)',
                'tuition_short' => '£13,000 – £24,000 / yr',
                'living_short' => '£1,023 – £1,334 / mo (9 mos)',
                'work_short' => '20 hrs / wk (term)',
                'post_study_short' => '2 Yrs Graduate Route',
                'hero_badge' => '3-Year Bachelor’s • 1-Year Master’s • CAS Guidance',
                'eligibility_intro' => 'Nepali students applying for a UK Student Route Visa require a Confirmation of Acceptance for Studies (CAS) from a licensed Student Sponsor university, 28 consecutive days of mature maintenance funds in an approved bank, Tuberculosis (TB) clearance, and Immigration Health Surcharge (IHS) payment.',
                'eligibility_bullets' => [
                    'Hold an Unconditional Offer and official Confirmation of Acceptance for Studies (CAS) from a UKVI-licensed university.',
                    'Score 70 points under the UK Points-Based System (50 CAS, 10 Financial Maintenance, 10 English Proficiency).',
                    'Maintain 1st-year remaining tuition + 9 months of living funds (£1,334/mo Inside London or £1,023/mo Outside London) untouched for at least 28 consecutive days before visa submission.',
                    'Hold funds in a UKVI-compliant Nepali financial institution (Grade "A" commercial banks verified for UKVI) or an approved education loan letter.',
                    'Pass English proficiency (IELTS UKVI 6.0–6.5, PTE, Oxford ELLT, or university internal English assessment / NEB +2 Grade Waiver where accepted).',
                    'Clear the UKVI Pre-Departure Tuberculosis (TB) Screening Test at an approved clinic in Kathmandu (IOM / Norvic).',
                    'Pass the University Credibility Interview prior to CAS issuance, clearly explaining your course modules and career plan.',
                    'Obtain a MoEST No Objection Certificate (NOC) and pay Immigration Health Surcharge (IHS) prior to visa appointment.',
                ],
                'academic_criteria' => [
                    ['Criteria', 'Undergraduate (3 Years)', 'Postgraduate (1-Yr Master)', 'International Foundation / Pre-Master'],
                    ['Academic Qualification', 'NEB +2 (or A-Levels)', '3-Yr or 4-Yr Recognized Bachelor', '+2 Pass (Foundation) / Bachelor Pass (Pre-Master)'],
                    ['Minimum Academic Score', '55%–65%+ (GPA 2.4–2.8+); higher for Russell Group', '55%–60%+ (2nd Division+) from recognized uni', '50%–55%+ overall'],
                    ['Acceptable Study Gap', 'Up to 2 years (clearly explained)', 'Up to 5–7 years with verified work experience', 'Up to 3 years with justification'],
                    ['English Language Options', 'IELTS UKVI 6.0 (5.5) • PTE 59 • NEB English Waiver (select unis)', 'IELTS 6.0–6.5 (5.5) • PTE 59–62 • MOI / Internal Test (select unis)', 'IELTS UKVI 4.5–5.5 (mandatory UKVI for pre-sessional)'],
                    ['28-Day Maintenance Funds', '£1,334/mo (London) / £1,023/mo (Outside) × 9 mos + Balance Tuition', '£1,334/mo (London) / £1,023/mo (Outside) × 9 mos + Balance Tuition', 'Same 9-month UKVI maintenance rule'],
                    ['Credibility & TB Test', 'University Pre-CAS Interview + UKVI TB Test', 'University Pre-CAS Interview + UKVI TB Test', 'UKVI TB Test + CAS Interview'],
                ],
                'documents' => [
                    'academic' => $nepalGeneralAcademicDocs,
                    'english' => [
                        'IELTS for UKVI Academic / PTE Academic UKVI / LanguageCert SELT, or NEB +2 English Certificate (70%+ Grade B+/A for MOI-accepting universities)',
                        'Medium of Instruction (MOI) letter on official college letterhead for eligible UK universities waiving external IELTS',
                        'Pre-CAS Credibility Interview preparation sheet (KEF conducts mandatory 1-on-1 mock credibility interviews)',
                    ],
                    'finance' => array_merge($nepalGeneralFinanceNocDocs, [
                        'UKVI 28-Consecutive-Day Mature Bank Balance & Statement (dated within 31 days prior to visa application) — in student or parents’ name',
                        'Parental Consent Letter + Birth Certificate / Ward Relationship Certificate if funds are held in parents’ bank account',
                    ]),
                    'visa' => [
                        'Confirmation of Acceptance for Studies (CAS) number & statement issued after tuition deposit & credibility clearance',
                        'Valid UKVI Tuberculosis (TB) Clearance Certificate from IOM Kathmandu or Norvic International Hospital',
                        'Immigration Health Surcharge (IHS) payment confirmation reference & UKVI online visa fee receipt',
                    ],
                ],
                'cost_table' => [
                    ['Cost Category', 'Undergraduate (3 Yrs)', 'Postgraduate (1 Yr)', 'London Campuses (+25%)'],
                    ['Annual Tuition Fees', '£13,500 – £18,500', '£14,500 – £22,500', '£16,500 – £26,000'],
                    ['UKVI 9-Mo Living Proof', '£9,207 (Outside London)', '£9,207 (Outside London)', '£12,006 (Inside London)'],
                    ['IHS Health Cover', '£776 / year (student rate)', '£776 / year (approx £1,164 for 1.5-yr visa)', '£776 / year'],
                    ['Visa Fee & TB Test', '~£490 Visa + NPR 9,000 TB', '~£490 Visa + NPR 9,000 TB', '~£490 Visa + TB Test'],
                    ['Estimated Year-1 Budget', '£23,500 – £29,000', '£24,500 – £33,000', '£29,500 – £39,000'],
                ],
                'cities' => [
                    ['city' => 'London (Greater London)', 'cost' => '£1,350 – £1,650 / mo', 'note' => 'Global business, finance, and law center with vast part-time job diversity and top employers.'],
                    ['city' => 'Manchester & Leeds', 'cost' => '£850 – £1,150 / mo', 'note' => 'Major Northern Powerhouse tech and media hubs with lower rents than London and top Russell Group unis.'],
                    ['city' => 'Birmingham & Coventry', 'cost' => '£800 – £1,050 / mo', 'note' => 'Fastest-growing Midlands engineering, automotive, and healthcare corridors very popular with Nepali students.'],
                    ['city' => 'Edinburgh & Glasgow', 'cost' => '£850 – £1,150 / mo', 'note' => 'Historic Scottish excellence known for data science, fintech, renewable energy, and welcoming campus towns.'],
                    ['city' => 'Chester, Northampton & Bedfordshire', 'cost' => '£720 – £950 / mo', 'note' => 'Budget-friendly UK partner cities offering generous scholarships, accessible entry criteria, and supportive student hubs.'],
                ],
                'gov_scholarship' => [
                    'title' => 'GREAT Scholarships & Chevening Fellowships',
                    'badge' => 'UK Govt / British Council',
                    'desc' => 'Chevening provides full funding for future leaders pursuing 1-year UK Master’s degrees, while British Council GREAT Scholarships award £10,000+ tuition reductions across participating UK partner universities.',
                ],
                'uni_scholarships' => [
                    ['name' => 'University of Chester Bursaries', 'badge' => '£1,000 – £3,000 Off', 'uni' => 'University of Chester', 'desc' => 'Automatic international merit and early-deposit discounts keeping annual PG fees highly affordable.'],
                    ['name' => 'Hertfordshire Chancellor’s Award', 'badge' => 'Up to £4,000 Off', 'uni' => 'University of Hertfordshire', 'desc' => 'Tuition reduction for strong +2 and Bachelor applicants plus early-payment bursaries.'],
                    ['name' => 'Coventry Academic Excellence', 'badge' => '£2,000 – £4,000 Off', 'uni' => 'Coventry University', 'desc' => 'Merit scholarships awarded to South Asian students across engineering, business, and computing.'],
                    ['name' => 'West London International Ambassador', 'badge' => 'Up to £5,000 Off', 'uni' => 'University of West London', 'desc' => 'Support for ambitious students studying business, hospitality, cybersecurity, and nursing in London.'],
                    ['name' => 'Northampton International Scholarship', 'badge' => 'Up to 30% Tuition Off', 'uni' => 'University of Northampton', 'desc' => 'Merit-based reduction applicable to full-time taught undergraduate and postgraduate degrees.'],
                    ['name' => 'Bedfordshire Vice-Chancellor Award', 'badge' => '£1,000 – £4,000 Off', 'uni' => 'University of Bedfordshire', 'desc' => 'Substantial early-bird and merit discounts lowering tuition barriers near London Luton corridor.'],
                ],
                'top_universities' => [
                    ['name' => 'University of Chester', 'city' => 'Chester, North West England', 'tag' => 'Business, Health & Computing'],
                    ['name' => 'University of Hertfordshire', 'city' => 'Hatfield (Near London)', 'tag' => 'CS, AI & Aerospace Engg'],
                    ['name' => 'Coventry University', 'city' => 'Coventry & London', 'tag' => 'Automotive, IT & MBA'],
                    ['name' => 'University of West London', 'city' => 'London (Ealing & Brentford)', 'tag' => 'Law, Hospitality & Tech'],
                    ['name' => 'University of Northampton', 'city' => 'Northampton, Midlands', 'tag' => 'Nursing, MBA & Data'],
                    ['name' => 'University of Bedfordshire', 'city' => 'Luton & Bedford (Near London)', 'tag' => 'Project Mgmt & Public Health'],
                ],
                'intakes' => [
                    ['title' => 'September Intake (Autumn — Primary)', 'text' => 'Main UK academic intake offering every UG and PG course, full campus housing, and maximum scholarship allocations. Apply by March–June.'],
                    ['title' => 'January Intake (Winter — Major Secondary)', 'text' => 'Widely available across KEF partner universities (Coventry, Hertfordshire, UWL, Chester, Bedfordshire) for Business, IT, Health, and Engineering. Apply by August–October.'],
                    ['title' => 'May / April Intake (Flexible Postgraduate)', 'text' => 'Selected UK universities offer spring entry points specifically for MBA, MSc International Business, and Computing degrees to minimize study gaps.'],
                    ['title' => 'Crucial 28-Day Bank Hold Scheduling', 'text' => 'Financial maintenance funds MUST sit untouched in an approved bank for 28+ consecutive days prior to visa lodgement—KEF prepares this timeline right after Conditional Offer issuance.'],
                ],
                'apply_steps' => [
                    ['title' => 'Select University & Check IELTS Waiver', 'text' => 'Match your NEB/Bachelor grades with KEF partner UK universities and check whether an MOI/NEB English waiver applies.'],
                    ['title' => 'Submit Application & SOP', 'text' => 'Apply free of application fee across selected UK partner institutions to secure Conditional or Unconditional Offers.'],
                    ['title' => 'Fulfill Conditions & Deposit', 'text' => 'Clear pending grades/references, pay the CAS tuition deposit via MoEST NOC, and initiate the 28-day UKVI fund hold.'],
                    ['title' => 'Pass Pre-CAS Credibility Interview', 'text' => 'Practice with KEF specialists and pass your university video interview to receive your official CAS Statement.'],
                    ['title' => 'Complete TB Test & IHS Fee', 'text' => 'Complete UKVI TB screening in Kathmandu, calculate IHS coverage, and verify your 28-day bank statement.'],
                    ['title' => 'Apply UKVI Visa & Receive BRP/eVisa', 'text' => 'Lodge online UK Student Route application, attend VFS biometrics, receive your digital eVisa/vignette, and fly!'],
                ],
                'post_study' => [
                    ['label' => 'UK Graduate Route (2 Years PSW)', 'title' => 'UK Graduate Route Visa (2–3 Years Work)', 'text' => 'Allows bachelor’s and master’s graduates to remain and work in the UK in any industry at any skill level for 2 years (3 years for PhD) without employer sponsorship.'],
                    ['label' => 'Skilled Worker Visa Transition', 'title' => 'Skilled Worker Sponsorship Route', 'text' => 'During or after your Graduate Route period, UK licensed employers can sponsor you onto the Skilled Worker Visa (counting toward 5-year Indefinite Leave to Remain).'],
                    ['label' => 'NHS & Health Care Worker Visa', 'title' => 'Health & Care Worker Fast-Track Route', 'text' => 'High-demand roles across nursing, public health, biomedical sciences, and allied healthcare qualify for reduced visa fees, IHS exemptions, and fast employer sponsorship.'],
                    ['label' => '1-Year Master’s Career ROI Advantage', 'title' => 'Accelerated 1-Year Master’s Degree Economics', 'text' => 'Completing a full British Master’s in just 12 months cuts a full year of tuition and living costs while entering the UK job market sooner than 2-year degree tracks.'],
                ],
                'services' => $kefSupportServices,
            ],

            'USA' => [
                'code' => 'USA',
                'name' => 'United States (USA)',
                'select_value' => 'US',
                'detail_url' => 'study-in-usa.php',
                'visa_label' => 'US F-1 Academic Student Visa',
                'min_english' => 'IELTS 6.0 / TOEFL 71 / Duolingo 105',
                'min_gpa' => 'GPA 2.60+ (+2) / 2.75+ (PG)',
                'intakes_short' => 'Fall (Aug) & Spring (Jan)',
                'tuition_short' => 'USD 14,000 – 45,000 / yr',
                'living_short' => 'USD 12,000 – 18,000 / yr',
                'work_short' => '20 hrs / wk (On-Campus)',
                'post_study_short' => '12–36 Mos OPT + STEM',
                'hero_badge' => '4,000+ Accredited Institutions • Generous Merit Aid',
                'eligibility_intro' => 'Studying in the United States on an F-1 Visa requires acceptance from a SEVP-certified US university issuing Form I-20, verified liquid financial sponsorship for Year-1 net cost, I-901 SEVIS fee payment, DS-160 submission, and a confident Embassy consular interview in Kathmandu.',
                'eligibility_bullets' => [
                    'Admission offer and official signed Form I-20 from a SEVP-certified US university or community college.',
                    'Demonstrate liquid financial support (bank balance / education loan / assistantship / scholarship) equal to or exceeding the Year-1 total deficit shown on Form I-20.',
                    'Submit English proficiency via IELTS (6.0–6.5), TOEFL iBT (70–90+), PTE (53–60+), or Duolingo English Test (105–120+).',
                    'Submit Digital SAT / ACT (for many selective UG merit scholarships) or GRE / GMAT where required by graduate departments.',
                    'Pay the I-901 SEVIS Fee ($350) and accurately complete Online Nonimmigrant Visa Form DS-160 prior to embassy interview.',
                    'Articulate genuine academic goals, university fit, financial sponsor background, and non-immigrant intent during the US Embassy F-1 visa interview.',
                    'Secure MoEST No Objection Certificate (NOC) before tuition transfers or departure from Nepal.',
                ],
                'academic_criteria' => [
                    ['Criteria', 'Undergraduate (4-Yr BS/BA)', 'Graduate (MS / MBA / PhD)', 'Community College (2+2 Transfer)'],
                    ['Academic Qualification', 'NEB +2 / A-Levels / IB', '16-yr or accepted 15-yr 4-Yr/3-Yr Bachelor', 'NEB +2 Pass'],
                    ['Minimum Academic GPA', 'GPA 2.60–3.50+ (3.2+ boosts Merit Aid)', '2.75–3.20+ CGPA (research focus / GMAT MBA)', 'GPA 2.30–2.50+ (Open access)'],
                    ['Standardized Tests', 'SAT (1150–1450+ unlocks big merit scholarships!)', 'GRE / GMAT (many STEM programs waive or weight strongly)', 'Usually NOT required'],
                    ['English Proficiency', 'IELTS 6.0–6.5 • DET 105–115 • TOEFL 72+', 'IELTS 6.5–7.0 • DET 115+ • TOEFL 80–90+', 'IELTS 5.5–6.0 • DET 95–100'],
                    ['Affidavit & Financial Proof', '1-Year I-20 Net Cost (Tuition - Scholarship + Living)', '1-Year I-20 Net Cost (after GA/TA/RA award)', 'Lower I-20 Deficit (~USD 18,000–24,000 total)'],
                    ['Visa Requirement', 'Form I-20 + SEVIS I-901 + DS-160 + Consular Interview', 'Form I-20 + SEVIS I-901 + DS-160 + Interview', 'Form I-20 + SEVIS + Interview'],
                ],
                'documents' => [
                    'academic' => $nepalGeneralAcademicDocs,
                    'english' => [
                        'Official IELTS Academic, TOEFL iBT, PTE Academic, or Duolingo English Test score dispatched electronically to US universities',
                        'College Board Digital SAT Score Report (strongly recommended for 40%–100% UG Merit Scholarships in the US)',
                        'GRE / GMAT Score Report + 3 Academic/Professional LoRs & Research Statement of Purpose (for MS/PhD)',
                    ],
                    'finance' => array_merge($nepalGeneralFinanceNocDocs, [
                        'US University Affidavit of Financial Support Form signed by Parent/Sponsor matching Bank Balance Certificate',
                        'Graduate Assistantship (GA/TA/RA) or Merit Scholarship Award Letter showing net I-20 reduction',
                    ]),
                    'visa' => [
                        'Original / Signed Form I-20 Certificate of Eligibility issued by the SEVP-certified US University',
                        'Form DS-160 Confirmation Page & I-901 SEVIS Payment Receipt ($350)',
                        'US Embassy Interview Appointment Letter (CGI Portal) + Visa Fee Receipt ($185)',
                    ],
                ],
                'cost_table' => [
                    ['Cost Category', 'State Public University (UG)', 'Graduate / Master (MS/MBA)', 'Community College (2+2)'],
                    ['Annual Tuition (Before Aid)', 'USD 18,000 – 34,000', 'USD 20,000 – 42,000', 'USD 8,500 – 12,500'],
                    ['Typical Merit Scholarship', 'USD 5,000 – 18,000 / yr', 'USD 4,000 – Full GA Stipend', 'USD 1,000 – 3,000'],
                    ['Living & Dorm / Meal Plan', 'USD 11,500 – 16,500', 'USD 12,000 – 17,500', 'USD 10,000 – 14,000'],
                    ['University Health Insurance', 'USD 1,400 – 2,200', 'USD 1,500 – 2,400', 'USD 1,200 – 1,800'],
                    ['Estimated Net I-20 Deficit', 'USD 24,000 – 38,000', 'USD 26,000 – 44,000', 'USD 19,500 – 27,000'],
                ],
                'cities' => [
                    ['city' => 'Dallas–Houston–Arlington, TX', 'cost' => 'USD 1,100 – 1,500 / mo', 'note' => 'Large Nepali student network, zero state income tax, and affordable STEM-heavy public universities (UTA, UTD, Texas State).'],
                    ['city' => 'Chicago & Midwest Hubs (OH, KS, MO)', 'cost' => 'USD 1,000 – 1,450 / mo', 'note' => 'Lower rent costs alongside generous in-state tuition waivers for international students meeting GPA/SAT tiers.'],
                    ['city' => 'Boston, MA & New York Corridor', 'cost' => 'USD 1,800 – 2,500 / mo', 'note' => 'Premier global academic ecosystems for computer science, biotech, finance, and Wall Street/startup internships.'],
                    ['city' => 'Monroe, Troy & Southern Campuses', 'cost' => 'USD 850 – 1,200 / mo', 'note' => 'Highly popular among Nepali UG students thanks to ultra-affordable net tuition (~$6k–$12k/yr after scholarships) at ULM, Troy, Southeastern, etc.'],
                    ['city' => 'San Jose & Seattle Tech Hubs', 'cost' => 'USD 1,700 – 2,400 / mo', 'note' => 'Unmatched proximity to Silicon Valley and Fortune 500 headquarters for 3-year STEM OPT engineering careers.'],
                ],
                'gov_scholarship' => [
                    'title' => 'US Merit Scholarships, In-State Waivers & Funded GA/TA/RA',
                    'badge' => '30%–100% Tuition + Stipend',
                    'desc' => 'US universities combine automatic GPA/SAT merit scholarships, Non-Resident Tuition Waivers (charging low in-state fees), and funded Graduate Assistantships (GA/TA/RA) covering full MS/PhD tuition plus monthly stipends.',
                ],
                'uni_scholarships' => [
                    ['name' => 'University of Texas at Arlington (Maverick)', 'badge' => 'Out-of-State Waiver', 'uni' => 'UT Arlington, Texas', 'desc' => 'Scholarship winners qualify for drastically lower in-state Texas tuition rates plus annual stipend awards.'],
                    ['name' => 'University of Louisiana Monroe (ULM)', 'badge' => 'Up to 100% Waiver', 'uni' => 'ULM / Southeastern / MSU', 'desc' => 'Tiered Academic Achievement Awards based on +2 GPA & SAT reducing annual tuition below $7,000.'],
                    ['name' => 'Arizona State University (New American)', 'badge' => 'USD 10k–16k / yr', 'uni' => 'Arizona State University', 'desc' => 'Merit scholarships awarded across software engineering, AI, supply chain, and global management.'],
                    ['name' => 'University of South Florida (Green & Gold)', 'badge' => 'Up to USD 12k / yr', 'uni' => 'USF Tampa, Florida', 'desc' => 'Presidential & Directors merit awards heavily lowering bachelor tuition costs for high-GPA Nepali applicants.'],
                    ['name' => 'Graduate Teaching & Research Assistantships', 'badge' => 'Tuition + $1.2k–$2.5k/mo', 'uni' => 'Public US Universities', 'desc' => 'Master’s and PhD STEM/Business applicants assist professors/labs in exchange for tuition waivers and salaries.'],
                    ['name' => 'Need-Based Private Liberal Arts Aid', 'badge' => 'Up to Full Need Met', 'uni' => 'Top US Liberal Arts Colleges', 'desc' => 'CSS Profile institutions providing comprehensive need-plus-merit financial aid packages for top scorers.'],
                ],
                'top_universities' => [
                    ['name' => 'University of Texas at Arlington', 'city' => 'Arlington, Texas', 'tag' => 'STEM, Nursing & Architecture'],
                    ['name' => 'Arizona State University', 'city' => 'Tempe, Arizona', 'tag' => '#1 Innovation • CS & Engg'],
                    ['name' => 'University of South Florida', 'city' => 'Tampa, Florida', 'tag' => 'Public Health, IT & Finance'],
                    ['name' => 'University of Louisiana Monroe', 'city' => 'Monroe, Louisiana', 'tag' => 'Top Merit Affordability'],
                    ['name' => 'Troy University & MSU', 'city' => 'Alabama / Minnesota', 'tag' => 'Global Business & Scholarships'],
                    ['name' => 'Northeastern / UMass Systems', 'city' => 'Massachusetts', 'tag' => 'Co-op Tech & Biotech MS'],
                ],
                'intakes' => [
                    ['title' => 'Fall Intake (August — Main & Best for Scholarships)', 'text' => 'Over 80% of US Merit Scholarships and Graduate Assistantships target the Fall semester. Begin shortlisting & SAT/IELTS 9–12 months prior; priority scholarship deadlines fall Nov–Feb.'],
                    ['title' => 'Spring Intake (January — Secondary Major)', 'text' => 'Solid selection of bachelor’s and master’s programs across Texas, Midwest, Florida, and California public universities. Target applications July–September.'],
                    ['title' => 'Summer Intake (May — Selective / Transfer)', 'text' => 'Available primarily for English bridge pathways, community colleges, and select MBA/MS programs.'],
                    ['title' => 'Visa Slot & Embassy Mock Prep', 'text' => 'You can attend an F-1 visa interview up to 365 days before your I-20 start date. Early I-20 clearance gives ample time for KEF’s intensive 1-on-1 Embassy mock sessions.'],
                ],
                'apply_steps' => [
                    ['title' => 'Take SAT / GRE & IELTS / DET', 'text' => 'Target strong English + Digital SAT/GRE scores at KEF to unlock Out-of-State Tuition Waivers and scholarships.'],
                    ['title' => 'Apply to Balanced University List', 'text' => 'Submit applications across Dream, Target, and Safe SEVP-certified campuses before priority scholarship cutoffs.'],
                    ['title' => 'Compare Aid & Receive Form I-20', 'text' => 'Submit sponsor Affidavit & Bank Statement to receive your signed official Form I-20 showing net expenses.'],
                    ['title' => 'Pay I-901 SEVIS & File DS-160', 'text' => 'Complete accurate DS-160 Nonimmigrant forms, pay SEVIS ($350) and MRV Visa ($185) fees, and book Embassy slot.'],
                    ['title' => 'Master F-1 Consular Mock Sessions', 'text' => 'Practice crisp, confident 2-minute F-1 consular answers with KEF Biratnagar USA specialists.'],
                    ['title' => 'Collect MoEST NOC & Depart', 'text' => 'Upon visa approval, apply for MoEST NOC, finalize health immunizations & dorm check-in, and fly (up to 30 days pre-start).'],
                ],
                'post_study' => [
                    ['label' => '12-Month OPT Work Permit', 'title' => 'Optional Practical Training (OPT — 12 Months)', 'text' => 'Every F-1 graduate completing an associate’s, bachelor’s, master’s, or doctoral degree receives 12 months of full-time authorized US work experience directly in their major.'],
                    ['label' => '36-Month STEM OPT Extension', 'title' => '24-Month STEM OPT Extension (36 Months Total)', 'text' => 'Graduates in DHS-designated STEM fields (CS, Data Science, Engineering, Quantitative Finance, Biotech) can extend OPT by 24 additional months — providing 3 full years of US career experience.'],
                    ['label' => 'CPT During Degree Study', 'title' => 'Curricular Practical Training (CPT Internships)', 'text' => 'Full-time paid off-campus summer internships and co-ops directly related to your curriculum can be authorized before graduation through CPT.'],
                    ['label' => 'H-1B & Sponsored Pathways', 'title' => 'H-1B Specialty Occupation & Research Pathways', 'text' => 'Three years of STEM OPT allow graduates multiple H-1B sponsorship cycles with US technology, engineering, healthcare, and corporate employers.'],
                ],
                'services' => $kefSupportServices,
            ],

            'BD' => [
                'code' => 'BD',
                'name' => 'Bangladesh',
                'select_value' => 'Bangladesh',
                'detail_url' => 'study-abroad-detail.php?code=BD',
                'visa_label' => 'SAARC Student Visa & DGHS Medical Clearance',
                'min_english' => 'English Medium Curriculum (NEB PCB)',
                'min_gpa' => 'CEE Pass + Aggregated GPA ≥ 7.0 (SEE +2)',
                'intakes_short' => 'Nov – Feb Annual Admission',
                'tuition_short' => 'USD 34,000 – 48,000 (Full 5-Yr MBBS)',
                'living_short' => 'USD 150 – 250 / mo',
                'work_short' => '1-Yr Clinical Internship',
                'post_study_short' => 'NMC Nepal Licensing / USMLE / PLAB',
                'hero_badge' => 'BMDC & NMC Nepal Approved • SAARC Quota Seats',
                'eligibility_intro' => 'Bangladesh is a premier medical destination for Nepali students pursuing MBBS & BDS in English-medium, NMC-recognized institutions with identical clinical disease patterns and zero language barrier in hospital training.',
                'eligibility_bullets' => [
                    'Must pass Nepal Medical Education Commission (MEC) CEE Entrance Examination with qualifying merit rank and obtain MEC Eligibility Certificate.',
                    'Combined SEE (10th) + NEB +2 (12th) Science GPA must meet Bangladesh DGHS minimum (typically ≥ 7.0 out of 10 combined, with Biology GPA ≥ 3.5 / 60%+ in PCB).',
                    'Year of passing +2 must comply with DGHS current admission window (typically not exceeding 1–2 years gap prior to admission cycle).',
                    'Minimum age 17 years at enrollment with certified Equivalency Certificate issued through Bangladesh Ministry / Embassy.',
                    'Valid Nepali Passport, MEC Eligibility Letter, MoEST NOC, and SAARC Student Visa issued by the Embassy of Bangladesh in Kathmandu.',
                ],
                'academic_criteria' => [
                    ['Criteria', 'MBBS Program (5 + 1 Yr)', 'BDS Dental (4 + 1 Yr)', 'Allied Health / Pharmacy'],
                    ['Academic Qualification', 'NEB +2 Science (Physics, Chemistry, Biology)', 'NEB +2 Science (PCB)', '+2 Science / Diploma'],
                    ['Minimum GPA / Score', 'Combined SEE + +2 GPA ≥ 7.0 (Bio ≥ 3.5)', 'Combined GPA ≥ 7.0 (Bio ≥ 3.5)', 'Min GPA 2.60+'],
                    ['Mandatory Exam', 'MEC CEE Qualified + Eligibility Certificate', 'MEC CEE Qualified + Eligibility Certificate', 'University Selection Test'],
                    ['Medium of Instruction', '100% English (BMDC / WHO Curriculum)', '100% English Curriculum', 'English'],
                    ['Tuition Payment Schedule', 'Installments across 5 academic years', 'Installments across 4 years', 'Semester installments'],
                ],
                'documents' => [
                    'academic' => [
                        'SEE / 10th Grade Marksheet & Certificate (attested for DGHS Equivalency)',
                        'NEB +2 Science Transcript, Provisional, Migration & Character Certificates (attested by MoFA Nepal)',
                        'Valid Nepali Passport (minimum 2 years validity) & 12 passport-sized color photos',
                        'Nepal Medical Education Commission (MEC) CEE Scorecard & Official Eligibility Certificate',
                    ],
                    'english' => [
                        'IELTS/PTE NOT required — entire MBBS/BDS curriculum is delivered in English',
                        'DGHS Foreign Student Online Application Equivalency Slip (KEF processes DGME equivalence calculation accurately)',
                    ],
                    'finance' => [
                        'Initial Booking Deposit & First-Year Tuition Telegraphic Transfer (TT) via Nepal Bank following MoEST NOC',
                        'MoEST No Objection Certificate (NOC) backed by MEC Eligibility Certificate & Offer Letter',
                        'Sponsor / Parent Financial Statement & Relationship Proof for TT bank processing',
                    ],
                    'visa' => [
                        'Official Medical College Seat Confirmation & DGHS Foreign Quota Approval Letter',
                        'Student Visa Application & Clearance via Embassy of Bangladesh, Kathmandu',
                        'Medical Fitness Certificate & Immunization Proof prior to campus joining',
                    ],
                ],
                'cost_table' => [
                    ['Cost Category', 'Govt Medical College (SAARC Quota)', 'Top Private Medical (Dhaka)', 'Private Outside Dhaka'],
                    ['Full 5-Yr Tuition Fee', 'SAARC Merit (~USD 0–5,000 total)', 'USD 40,000 – 48,000 total', 'USD 34,000 – 41,000 total'],
                    ['Hostel & Mess Food', 'USD 80 – 140 / mo', 'USD 150 – 230 / mo', 'USD 120 – 190 / mo'],
                    ['Admission & Misc', 'USD 1,200 – 2,000', 'USD 2,000 – 3,500', 'USD 1,800 – 3,000'],
                ],
                'cities' => [
                    ['city' => 'Dhaka (Capital)', 'cost' => 'USD 180 – 260 / mo', 'note' => 'Hosts top BMDC medical colleges (Dhaka National, Holy Family, Green Life, Anwer Khan) with huge clinical patient flow.'],
                    ['city' => 'Chattogram (Chittagong)', 'cost' => 'USD 140 – 210 / mo', 'note' => 'Affordable port city with reputable medical colleges and warm Nepali student associations.'],
                    ['city' => 'Sylhet & Rajshahi', 'cost' => 'USD 120 – 180 / mo', 'note' => 'Quiet academic hubs featuring respected regional medical campuses (North East, Jalalabad Ragib-Rabeya, Barind).'],
                ],
                'gov_scholarship' => [
                    'title' => 'SAARC Merit Quota (Government Medical Colleges)',
                    'badge' => 'Highly Subsidized Govt Seats',
                    'desc' => 'High-ranking Nepali MEC CEE scholars nominated via Ministry of Foreign Affairs / MEC can access near-free tuition in prestigious Bangladeshi Government Medical Colleges.',
                ],
                'uni_scholarships' => [
                    ['name' => 'Installment Fee Waiver Plans', 'badge' => 'Flexible 5-Yr Split', 'uni' => 'BMDC Private Colleges', 'desc' => 'Structured installment schedules avoid heavy single upfront financial burdens.'],
                    ['name' => 'Early CEE Merit Seat Reservation', 'badge' => 'Priority Hostel Wing', 'uni' => 'Dhaka & Sylhet Campuses', 'desc' => 'Secures direct confirmed admission seats before private quota capacities fill out.'],
                ],
                'top_universities' => [
                    ['name' => 'Dhaka National Medical College', 'city' => 'Dhaka', 'tag' => 'High Clinical Flow • NMC Approved'],
                    ['name' => 'Holy Family Red Crescent Medical', 'city' => 'Dhaka', 'tag' => 'Premier Dhaka Medical Campus'],
                    ['name' => 'North East Medical College', 'city' => 'Sylhet', 'tag' => 'Popular Among Nepali Students'],
                    ['name' => 'Bangladesh Medical College', 'city' => 'Dhanmondi, Dhaka', 'tag' => 'Oldest Private Medical College'],
                    ['name' => 'Green Life & Enam Medical College', 'city' => 'Dhaka Division', 'tag' => 'Modern Teaching Hospitals'],
                    ['name' => 'Chittagong Ma-O-Shishu Medical', 'city' => 'Chattogram', 'tag' => 'BMDC & WHO Listed'],
                ],
                'intakes' => [
                    ['title' => 'Annual Medical Admission Cycle (Nov – Feb)', 'text' => 'Triggered shortly after Nepal’s MEC CEE Merit Result & Bangladesh HSC/DGHS Equivalency Portal opening. Apply via KEF immediately after CEE publication to reserve limited foreign seats.'],
                    ['title' => 'Document Attestation & DGHS Processing Window', 'text' => 'Takes 3–5 weeks for NEB, MoFA Nepal attestation, DGME equivalency fee submission, and official college confirmation.'],
                ],
                'apply_steps' => [
                    ['title' => 'Verify CEE & GPA Equivalency', 'text' => 'Check your combined SEE + +2 GPA score (≥ 7.0) and Biology marks with KEF medical advisors.'],
                    ['title' => 'Attest Academic Certificates', 'text' => 'Complete NEB, Ministry of Education, and Ministry of Foreign Affairs (MoFA) attestation in Kathmandu.'],
                    ['title' => 'Submit DGHS Foreign Application', 'text' => 'Select top NMC-listed colleges and file your official online DGHS foreign seat allotment.'],
                    ['title' => 'Receive Seat Offer & MoEST NOC', 'text' => 'Obtain MEC Eligibility + MoEST NOC before remitting your initial seat booking fee via bank TT.'],
                    ['title' => 'Collect SAARC Student Visa', 'text' => 'Submit college invitation, bank draft receipt, and passport to Bangladesh Embassy in Kathmandu.'],
                    ['title' => 'On-Campus Hostel Join & Brief', 'text' => 'Travel via direct Biratnagar/Kathmandu flight to Dhaka with KEF senior student arrival support.'],
                ],
                'post_study' => [
                    ['label' => '1-Year Paid Internship & NMC', 'title' => 'Internship & Nepal Medical Council Licensing', 'text' => 'Following 5 years of MBBS studies, students complete clinical internship training and appear smoothly in Nepal Medical Council (NMC) licensing examinations given overlapping South Asian clinical cases.'],
                    ['label' => 'MD / MS Residency & Global Exams', 'title' => 'USMLE, PLAB & PG Specialization Paths', 'text' => 'Bangladesh BMDC degrees are WDOMS-listed, enabling graduates to sit Nepal’s PG MECEE as well as international USMLE, PLAB (UK), and AMC (Australia) medical pathways.'],
                ],
                'services' => $kefSupportServices,
            ],

            'EU' => [
                'code' => 'EU',
                'name' => 'Europe (Schengen & Germany)',
                'select_value' => 'Europe',
                'detail_url' => 'study-abroad-detail.php?code=EU',
                'visa_label' => 'Schengen National Student Visa (Type-D)',
                'min_english' => 'IELTS 6.0–6.5 / PTE 58+',
                'min_gpa' => '60%–75%+ (+2 +1 Yr / Bachelor)',
                'intakes_short' => 'Winter (Sept/Oct) & Summer (Mar/Apr)',
                'tuition_short' => '€0 – €14,000 / yr',
                'living_short' => '€9,000 – €11,904 / yr (Blocked Account)',
                'work_short' => '20 hrs / wk (140 full days/yr)',
                'post_study_short' => '18 Months Job-Seeker / EU Blue Card',
                'hero_badge' => 'Zero/Low Public Tuition • 29 Schengen Countries',
                'eligibility_intro' => 'Studying in Europe (Germany, France, Netherlands, Nordic countries, Austria, Finland, and Malta) gives Nepali students world-leading engineering, business, and research programs with public tuition ranging from €0 to affordable European tiers and unified Schengen mobility.',
                'eligibility_bullets' => [
                    'Hold an Admission Letter from an accredited European public or private university.',
                    'Note Germany UG entry rule: NEB +2 students usually need 1 year of Bachelor in Nepal OR completion of German Studienkolleg before direct Bachelor entry (or 4-year Bachelor for Master’s).',
                    'Open a Blocked Account (Sperrkonto — e.g., €11,904/yr for Germany via Expatrio/Coracle) or equivalent host-country financial guarantee.',
                    'Meet English proficiency (IELTS 6.0–6.5 / TOEFL 80+) for English-taught degrees, or B1/B2 local language where required.',
                    'Obtain Statutory/Private Schengen Health Insurance covering arrival and degree enrollment.',
                    'Attest academic documents (Notary / MoFA / Embassy Legalization or Uni-Assist evaluation) + MoEST NOC.',
                ],
                'academic_criteria' => [
                    ['Criteria', 'Undergraduate Entry', 'Postgraduate / Master', 'Studienkolleg / Foundation'],
                    ['Academic Qualification', 'NEB +2 + 1st Yr Bachelor completed (Germany) OR Direct +2 (Finland, Netherlands, Malta, France)', '4-Yr Recognized Bachelor degree', 'NEB +2 Pass (min 60%–70%)'],
                    ['Minimum Score', '65%–75%+ academic consistency', '65%–75%+ (strong major GPA)', '60%+ with German A2/B1 (for DE)'],
                    ['English Proficiency', 'IELTS 6.0–6.5 • PTE 58+', 'IELTS 6.5 (no < 6.0) • PTE 60+', 'German B1 (or IELTS 5.5 for English track)'],
                    ['Financial / Blocked Account', '€11,904 (DE) or €8,000–€11,000/yr living proof', '€11,904 (DE) or host-nation blocked deposit', 'Same Blocked Account rule'],
                    ['Post-Study Stay', '12–18 Months Job-Seeker Residence Permit', '12–18 Months Job-Seeker + Blue Card', 'Pathway to full Bachelor'],
                ],
                'documents' => [
                    'academic' => $nepalGeneralAcademicDocs,
                    'english' => [
                        'Official IELTS Academic (6.0–6.5), PTE Academic, or TOEFL iBT scorecard',
                        'Goethe-Institut German A2/B1 Certificate (only if applying for German-taught or Studienkolleg tracks)',
                        'Uni-Assist VPD (Preliminary Review Documentation) or APS verification certificate where applicable',
                    ],
                    'finance' => array_merge($nepalGeneralFinanceNocDocs, [
                        'Official European Blocked Account Confirmation (e.g., €11,904 via Expatrio/Fintiba/Coracle for Germany)',
                        'Tuition Payment Proof + MoEST NOC for foreign currency remittance',
                    ]),
                    'visa' => [
                        'University Admission Offer + Signed National Visa (Type-D) Application Form',
                        'Embassy Interview Appointment & Biometrics Confirmation (German Embassy Kathmandu / VFS Global)',
                        'Comprehensive Travel + Student Health Insurance (Incoming Coverage)',
                    ],
                ],
                'cost_table' => [
                    ['Cost Category', 'Germany Public Unis', 'Nordic / Netherlands / France', 'Private Applied Universities'],
                    ['Annual Tuition Fees', '€0 – €350 semester fee (Baden-Württemberg €3,000)', '€8,000 – €15,000', '€6,500 – €12,500'],
                    ['Living Blocked Deposit', '€11,904 / year', '€9,000 – €13,000 / year', '€8,500 – €11,904 / year'],
                    ['Health Insurance', '€1,300 – €1,500 / yr', '€700 – €1,200 / yr', '€800 – €1,300 / yr'],
                ],
                'cities' => [
                    ['city' => 'Munich & Berlin, Germany', 'cost' => '€950 – €1,350 / mo', 'note' => 'Global automotive, robotics, AI startups, and public engineering universities (TUM, TU Berlin) with semester-only admin fees.'],
                    ['city' => 'Paris & Lyon, France', 'cost' => '€900 – €1,300 / mo', 'note' => 'Leading global business schools (Grande Écoles), CAF housing subsidies for students, and vibrant culinary/luxury management.'],
                    ['city' => 'Helsinki, Finland & Netherlands', 'cost' => '€850 – €1,200 / mo', 'note' => '95%+ English-proficient societies offering cutting-edge tech, ICT, and renewable energy degrees.'],
                ],
                'gov_scholarship' => [
                    'title' => 'DAAD Fellowships, Erasmus+ & Eiffel Excellence Awards',
                    'badge' => 'Tuition-Free + Monthly Stipend',
                    'desc' => 'Public German education eliminates base tuition altogether, while DAAD and Erasmus Mundus awards pay full multi-country European tuition plus €934–€1,400 monthly living stipends.',
                ],
                'uni_scholarships' => [
                    ['name' => 'German Public Zero-Tuition Advantage', 'badge' => '€0 Tuition Fee', 'uni' => 'TU Munich, RWTH, TU Berlin', 'desc' => 'Only €150–€350 per semester student union & public transit ticket fee across Germany’s state universities.'],
                    ['name' => 'Early-Bird Business & Tech Bursaries', 'badge' => '20% – 50% Waiver', 'uni' => 'SRH, Arden Berlin, TBS France', 'desc' => 'Merit scholarships lowering tuition across accredited English-medium applied universities.'],
                ],
                'top_universities' => [
                    ['name' => 'Technical University of Munich (TUM)', 'city' => 'Munich, Germany', 'tag' => 'Top EU Engineering & AI'],
                    ['name' => 'RWTH Aachen & TU Berlin', 'city' => 'Germany', 'tag' => 'Mechanical & Data Sciences'],
                    ['name' => 'University of Helsinki / Aalto', 'city' => 'Helsinki, Finland', 'tag' => 'ICT & Sustainable Tech'],
                    ['name' => 'SKEMA / Rennes School of Business', 'city' => 'France', 'tag' => 'Triple-Accredited Management'],
                    ['name' => 'SRH Berlin / GISMA University', 'city' => 'Berlin, Germany', 'tag' => 'English-Taught Business & Tech'],
                    ['name' => 'University of Malta / European Hubs', 'city' => 'Schengen Zone', 'tag' => 'English Curriculum & EU Access'],
                ],
                'intakes' => [
                    ['title' => 'Winter / Autumn Intake (September / October — Primary)', 'text' => 'Primary European public university intake (deadlines typically Jan–May for Uni-Assist). Start preparation 10 months ahead due to embassy appointment queues.'],
                    ['title' => 'Summer / Spring Intake (March / April — Secondary)', 'text' => 'Offered at applied universities and select MS engineering/business schools (apply Aug–Nov).'],
                ],
                'apply_steps' => [
                    ['title' => 'Evaluate Qualification & Country Match', 'text' => 'Check whether direct Bachelor/Master entry or Studienkolleg fits your NEB +2 / Bachelor transcript.'],
                    ['title' => 'Clear IELTS & German (if needed)', 'text' => 'Prepare IELTS 6.0–6.5 or German basics at KEF Biratnagar well before application deadlines.'],
                    ['title' => 'File Uni-Assist / University Portals', 'text' => 'Prepare attested academic dossiers, European-style CV, and motivation letters accurately.'],
                    ['title' => 'Open Blocked Account & Health Cover', 'text' => 'Transfer living deposit into a German/EU Blocked Account and arrange incoming Schengen health insurance.'],
                    ['title' => 'Book Embassy Appointment & NOC', 'text' => 'Apply for Embassy Kathmandu interview slot early while securing your MoEST No Objection Certificate.'],
                    ['title' => 'Land, Register City & Explore 29 Countries', 'text' => 'Complete local Rathaus address registration upon arrival and convert your initial visa into a multi-year Residence Permit.'],
                ],
                'post_study' => [
                    ['label' => '18-Month Job-Seeker Residence', 'title' => '12–18 Months Post-Study Job Search Visa', 'text' => 'Graduates in Germany receive an 18-month residence extension (12 months in France/Nordics) with full unrestricted work privileges while securing graduate roles.'],
                    ['label' => 'EU Blue Card Fast-Track PR', 'title' => 'EU Blue Card & Rapid Permanent Settlement', 'text' => 'Signing an engineering, IT, or specialized salary contract grants access to the EU Blue Card — unlocking permanent residency pathways in as little as 21–33 months.'],
                ],
                'services' => $kefSupportServices,
            ],
        ];

        $profiles['US'] = $profiles['USA'];
        return $profiles;
    }
}

if (!function_exists('kefRenderStudyAbroadConsultSection')) {
    /**
     * Reusable Deep Crimson Consultation & Direct Inquiry Block (wired to submit_form.php?action=contact)
     */
    function kefRenderStudyAbroadConsultSection(string $countryName = 'Study Abroad', string $countrySelectVal = 'Australia', string $basePath = '/', array $siteSettings = []): void {
        $phoneText = $siteSettings['contact_phone'] ?? '+977-9907765812 / 977-9700519638';
        $emailText = $siteSettings['contact_email'] ?? 'info.kefnepal@gmail.com';
        $addressText = $siteSettings['office_address'] ?? 'College Road, Biratnagar, Morang Nepal (Opposite side of Sikhshadeep college)';
        ?>
        <section id="country-consultation" class="kef-sa-consult-band py-5">
            <div class="container py-3">
                <div class="row g-4 g-lg-5 align-items-center">
                    <div class="col-lg-6 text-white">
                        <span class="badge bg-white bg-opacity-10 text-warning border border-white border-opacity-20 rounded-pill px-3 py-2 mb-3" style="font-size: 11px;">
                            <i class="fa-solid fa-headset me-1"></i> Biratnagar Advisory Desk
                        </span>
                        <h2 class="fw-bold text-white display-6 mb-3">Speak With a <?= h($countryName) ?> Visa &amp; Admission Specialist</h2>
                        <p class="text-white-50 mb-4" style="line-height: 1.7;">
                            Book a free profile evaluation, document audit, or scholarship eligibility check with Krishna Education Foundation in Biratnagar. No processing surprises — 100% transparent fee guidance.
                        </p>

                        <div class="d-flex flex-column gap-3 mb-4">
                            <div class="kef-sa-consult-step">
                                <span class="kef-sa-step-pill">01</span>
                                <div>
                                    <h6 class="fw-bold text-white mb-1">Submit Your Profile &amp; Preferences</h6>
                                    <p class="text-white-50 small mb-0">Share your latest academic level, IELTS/PTE status, and preferred <?= h($countryName) ?> course.</p>
                                </div>
                            </div>
                            <div class="kef-sa-consult-step">
                                <span class="kef-sa-step-pill">02</span>
                                <div>
                                    <h6 class="fw-bold text-white mb-1">Document, Financial &amp; Scholarship Audit</h6>
                                    <p class="text-white-50 small mb-0">Our counselors check GPA match, bank/loan structure, and maximum scholarship eligibility within 24 hours.</p>
                                </div>
                            </div>
                            <div class="kef-sa-consult-step">
                                <span class="kef-sa-step-pill">03</span>
                                <div>
                                    <h6 class="fw-bold text-white mb-1">Offer Letter, MoEST NOC &amp; Visa Lodgement</h6>
                                    <p class="text-white-50 small mb-0">Visit us at <?= h($addressText) ?> or connect directly over phone &amp; WhatsApp.</p>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-3 align-items-center small text-white-50">
                            <span><i class="fa-solid fa-phone text-warning me-1"></i> <?= h($phoneText) ?></span>
                            <span><i class="fa-solid fa-envelope text-warning me-1"></i> <?= h($emailText) ?></span>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="bg-white p-4 p-md-5 rounded-4 shadow-lg">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div>
                                    <h4 class="fw-bold text-primary mb-1">Book Free Counseling</h4>
                                    <p class="text-muted small mb-0">Fast counselor callback from our Biratnagar team</p>
                                </div>
                                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 fw-semibold" style="font-size: 11px;">100% Free</span>
                            </div>

                            <form class="kef-inline-consult-form" data-endpoint="<?= h($basePath) ?>submit_form.php">
                                <input type="hidden" name="csrf_token" value="<?= h($_SESSION['csrf_token'] ?? '') ?>">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold text-dark">Full Name <span class="text-danger">*</span></label>
                                        <input type="text" name="full_name" class="form-control" placeholder="e.g. Aarav Koirala" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold text-dark">Mobile / WhatsApp <span class="text-danger">*</span></label>
                                        <input type="text" name="phone_number" class="form-control" placeholder="+977 98XXXXXXXX" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold text-dark">Email Address <span class="text-danger">*</span></label>
                                        <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold text-dark">Target Destination</label>
                                        <select name="country" class="form-select">
                                            <?php
                                            $destOpts = ['Australia' => 'Australia', 'Canada' => 'Canada', 'UK' => 'United Kingdom', 'US' => 'USA', 'Bangladesh' => 'Bangladesh', 'Europe' => 'Europe', 'India' => 'India'];
                                            foreach ($destOpts as $val => $lbl):
                                                $sel = (strcasecmp($val, $countrySelectVal) === 0) ? 'selected' : '';
                                            ?>
                                                <option value="<?= h($val) ?>" <?= $sel ?>><?= h($lbl) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold text-dark">City / District</label>
                                        <input type="text" name="address" class="form-control" placeholder="e.g. Biratnagar, Morang">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold text-dark">Intended Course / IELTS Score</label>
                                        <input type="text" name="course" class="form-control" placeholder="e.g. B.Sc IT / IELTS 6.5">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-semibold text-dark">Questions / Academic Background</label>
                                        <textarea name="message" rows="3" class="form-control" placeholder="Share your +2/Bachelor GPA, preferred intake, or scholarship questions..."></textarea>
                                    </div>
                                    <div class="col-12">
                                        <div class="kef-inline-form-status alert py-2 px-3 small mb-2" style="display: none;"></div>
                                        <button type="submit" class="btn btn-kef-asymmetric w-100 py-2 fw-bold">
                                            <i class="fa-solid fa-paper-plane me-2"></i>Send Inquiry to <?= h($countryName) ?> Desk
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }
}

if (!function_exists('kefRenderStudyAbroadConsultScript')) {
    function kefRenderStudyAbroadConsultScript(): void {
        ?>
        <script>
        (function() {
            if (window.__kefSaUiBound) return;
            window.__kefSaUiBound = true;

            document.addEventListener('click', function(e) {
                var tabBtn = e.target.closest('[data-kef-post-tab]');
                if (tabBtn) {
                    var wrap = tabBtn.closest('.kef-poststudy-wrap');
                    if (!wrap) return;
                    var targetKey = tabBtn.getAttribute('data-kef-post-tab');
                    wrap.querySelectorAll('[data-kef-post-tab]').forEach(function(b) {
                        var active = (b === tabBtn);
                        b.classList.toggle('active', active);
                        b.setAttribute('aria-selected', active ? 'true' : 'false');
                    });
                    wrap.querySelectorAll('[data-kef-post-panel]').forEach(function(p) {
                        p.style.display = (p.getAttribute('data-kef-post-panel') === targetKey) ? 'block' : 'none';
                    });
                }

                var docTabBtn = e.target.closest('[data-kef-doc-tab]');
                if (docTabBtn) {
                    var docWrap = docTabBtn.closest('.kef-doc-checklist-wrap');
                    if (!docWrap) return;
                    var docKey = docTabBtn.getAttribute('data-kef-doc-tab');
                    docWrap.querySelectorAll('[data-kef-doc-tab]').forEach(function(b) {
                        b.classList.toggle('active', b === docTabBtn);
                    });
                    docWrap.querySelectorAll('[data-kef-doc-panel]').forEach(function(p) {
                        p.style.display = (p.getAttribute('data-kef-doc-panel') === docKey) ? 'block' : 'none';
                    });
                }
            });

            document.querySelectorAll('.kef-inline-consult-form').forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    var btn = form.querySelector('button[type="submit"]');
                    var statusBox = form.querySelector('.kef-inline-form-status');
                    var origHtml = btn ? btn.innerHTML : '';
                    if (btn) {
                        btn.disabled = true;
                        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i>Sending Inquiry...';
                    }
                    if (statusBox) {
                        statusBox.style.display = 'none';
                        statusBox.className = 'kef-inline-form-status alert py-2 px-3 small mb-2';
                    }

                    var fd = new FormData(form);
                    fd.append('action', 'contact');
                    var endpoint = form.getAttribute('data-endpoint') || '/submit_form.php';

                    fetch(endpoint, { method: 'POST', body: fd })
                        .then(function(res) { return res.json(); })
                        .then(function(data) {
                            if (btn) {
                                btn.disabled = false;
                                btn.innerHTML = origHtml;
                            }
                            if (data && data.success) {
                                form.reset();
                                var modalEl = document.getElementById('successModal');
                                if (modalEl && window.bootstrap && bootstrap.Modal) {
                                    new bootstrap.Modal(modalEl).show();
                                } else if (statusBox) {
                                    statusBox.classList.add('alert-success');
                                    statusBox.textContent = data.message || 'Your inquiry has been submitted successfully.';
                                    statusBox.style.display = 'block';
                                }
                            } else if (statusBox) {
                                statusBox.classList.add('alert-danger');
                                statusBox.textContent = (data && data.message) ? data.message : 'Please check required fields and try again.';
                                statusBox.style.display = 'block';
                            }
                        })
                        .catch(function() {
                            if (btn) {
                                btn.disabled = false;
                                btn.innerHTML = origHtml;
                            }
                            if (statusBox) {
                                statusBox.classList.add('alert-danger');
                                statusBox.textContent = 'Connection error. Please try again or call our Biratnagar desk.';
                                statusBox.style.display = 'block';
                            }
                        });
                });
            });
        })();
        </script>
        <?php
    }
}

if (!function_exists('kefRenderCountryRequirementsSuite')) {
    /**
     * Complete Destination Requirement Architecture shared across Australia, Canada, UK, USA, BD, EU pages.
     */
    function kefRenderCountryRequirementsSuite(string $countryCode, string $basePath = '/', array $siteSettings = [], bool $showTopUniversities = true): void {
        $profiles = kefGetAllDestinationProfiles();
        $codeKey = strtoupper(trim($countryCode));
        if (!isset($profiles[$codeKey])) {
            return;
        }
        $p = $profiles[$codeKey];
        $uid = strtolower($p['code']);
        ?>
        <!-- Quick Jump Navigation Strip -->
        <section class="kef-sa-quickjump-bar bg-white border-bottom sticky-md-top-offset">
            <div class="container">
                <div class="kef-sa-jump-scroll py-2">
                    <a href="#eligibility-requirements" class="kef-sa-jump-pill"><i class="fa-solid fa-clipboard-check me-1"></i>Eligibility &amp; GPA</a>
                    <a href="#document-checklist" class="kef-sa-jump-pill"><i class="fa-solid fa-folder-open me-1"></i>Document Checklist</a>
                    <a href="#costs-living" class="kef-sa-jump-pill"><i class="fa-solid fa-coins me-1"></i>Tuition &amp; Living Cost</a>
                    <a href="<?= $showTopUniversities ? '#explore-country-universities' : '#scholarships-universities' ?>" class="kef-sa-jump-pill"><i class="fa-solid fa-building-columns me-1"></i>Explore Universities</a>
                    <a href="#scholarships-universities" class="kef-sa-jump-pill"><i class="fa-solid fa-award me-1"></i>Scholarships</a>
                    <a href="#intakes-apply" class="kef-sa-jump-pill"><i class="fa-solid fa-calendar-check me-1"></i>Intakes &amp; Apply</a>
                    <a href="#post-study" class="kef-sa-jump-pill"><i class="fa-solid fa-briefcase me-1"></i>Post-Study &amp; PR</a>
                    <a href="#country-consultation" class="kef-sa-jump-pill kef-sa-jump-cta"><i class="fa-solid fa-comments me-1"></i>Free Counseling</a>
                </div>
            </div>
        </section>

        <!-- 1. Visa Eligibility & Academic Entry Criteria Table -->
        <section id="eligibility-requirements" class="py-5 bg-white border-top border-light">
            <div class="container py-3">
                <div class="text-center max-w-800 mx-auto mb-5">
                    <span class="kef-eyebrow">Official Admission &amp; Visa Criteria</span>
                    <h2 class="section-title mb-3">Eligibility &amp; Entry Requirements for <?= h($p['name']) ?></h2>
                    <p class="text-muted mb-0" style="line-height: 1.7;"><?= h($p['eligibility_intro']) ?></p>
                </div>

                <!-- Core Visa Conditions Card -->
                <div class="bg-light rounded-4 p-4 p-md-5 border mb-5">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <h3 class="fw-bold text-primary fs-4 mb-0">
                            <i class="fa-solid fa-passport text-crimson me-2"></i><?= h($p['visa_label']) ?> Key Conditions
                        </h3>
                        <span class="badge bg-primary text-white rounded-pill px-3 py-2 fw-semibold" style="font-size: 11.5px;">Nepali Applicants</span>
                    </div>
                    <div class="row g-3 mt-1">
                        <?php foreach ($p['eligibility_bullets'] as $bullet): ?>
                            <div class="col-md-6">
                                <div class="d-flex align-items-start gap-3 bg-white p-3 rounded-3 border h-100">
                                    <i class="fa-solid fa-circle-check text-success mt-1 flex-shrink-0"></i>
                                    <span class="text-muted small mb-0" style="line-height: 1.55;"><?= h($bullet) ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Academic Criteria Matrix Table -->
                <div class="mb-2">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <h3 class="fw-bold text-primary fs-4 mb-0">Academic &amp; English Proficiency Requirements Table</h3>
                        <span class="text-muted small"><i class="fa-solid fa-arrows-left-right me-1 d-md-none"></i>Scroll horizontally on mobile</span>
                    </div>
                    <div class="kef-sa-table-wrap shadow-sm rounded-4 border bg-white">
                        <table class="table table-hover align-middle mb-0 kef-sa-table">
                            <thead>
                                <tr>
                                    <?php foreach ($p['academic_criteria'][0] as $colHead): ?>
                                        <th scope="col"><?= h($colHead) ?></th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_slice($p['academic_criteria'], 1) as $row): ?>
                                    <tr>
                                        <?php foreach ($row as $cIdx => $cell): ?>
                                            <td class="<?= $cIdx === 0 ? 'fw-semibold text-primary' : 'text-muted' ?>"><?= h($cell) ?></td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mt-3 px-2">
                        <span class="text-muted small">Need to meet English cutoffs? Prepare at KEF Biratnagar with mock tests.</span>
                        <div class="d-flex gap-2">
                            <a href="<?= h($basePath) ?>ielts.php" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">IELTS Classes</a>
                            <a href="<?= h($basePath) ?>pte.php" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">PTE Classes</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. Complete Document Checklist (Interactive Categorized Tabs) -->
        <section id="document-checklist" class="py-5 bg-cream">
            <div class="container py-3 kef-doc-checklist-wrap">
                <div class="text-center max-w-800 mx-auto mb-4">
                    <span class="kef-eyebrow">Complete Documentation Guide</span>
                    <h2 class="section-title mb-3">Required Documents for <?= h($p['name']) ?> Admission &amp; Visa</h2>
                    <p class="text-muted mb-0">Prepare every required academic, financial, MoEST NOC, and visa clearance document cleanly to avoid processing delays.</p>
                </div>

                <?php
                $docCategories = [
                    'academic' => ['label' => 'Academic & Identity', 'icon' => 'fa-graduation-cap'],
                    'english'  => ['label' => 'English & Admission Tests', 'icon' => 'fa-language'],
                    'finance'  => ['label' => 'Financial, Sponsor & NOC', 'icon' => 'fa-landmark'],
                    'visa'     => ['label' => 'Offer, Health & Visa Filing', 'icon' => 'fa-file-shield'],
                ];
                ?>
                <div class="d-flex flex-wrap justify-content-center gap-2 mb-4" role="tablist" aria-label="Document Checklist Categories">
                    <?php $firstDoc = true; foreach ($docCategories as $dKey => $dMeta): ?>
                        <button type="button"
                                class="kef-filter-pill <?= $firstDoc ? 'active' : '' ?>"
                                data-kef-doc-tab="<?= h($uid . '-' . $dKey) ?>">
                            <i class="fa-solid <?= h($dMeta['icon']) ?> me-2"></i><?= h($dMeta['label']) ?>
                        </button>
                    <?php $firstDoc = false; endforeach; ?>
                </div>

                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <?php $firstPanel = true; foreach ($docCategories as $dKey => $dMeta):
                            $items = $p['documents'][$dKey] ?? [];
                        ?>
                            <div class="bg-white rounded-4 p-4 p-md-5 border shadow-sm"
                                 data-kef-doc-panel="<?= h($uid . '-' . $dKey) ?>"
                                 style="display: <?= $firstPanel ? 'block' : 'none' ?>;">
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-3 mb-4 border-bottom">
                                    <h3 class="fw-bold text-primary fs-4 mb-0">
                                        <i class="fa-solid <?= h($dMeta['icon']) ?> text-crimson me-2"></i><?= h($dMeta['label']) ?>
                                    </h3>
                                    <span class="badge bg-light text-dark border px-3 py-2 rounded-pill"><?= count($items) ?> Key Items</span>
                                </div>
                                <div class="row g-3">
                                    <?php foreach ($items as $idx => $docItem): ?>
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-start gap-3 p-3 rounded-3 bg-light h-100">
                                                <span class="kef-sa-num-badge"><?= $idx + 1 ?></span>
                                                <span class="text-dark small mb-0" style="line-height: 1.55;"><?= h($docItem) ?></span>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php $firstPanel = false; endforeach; ?>

                        <div class="mt-4 p-3 p-md-4 bg-white rounded-4 border d-flex flex-wrap align-items-center justify-content-between gap-3 shadow-sm">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle bg-warning-subtle text-warning d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px;">
                                    <i class="fa-solid fa-file-circle-check fs-5 text-warning"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold text-primary mb-0">Need Document &amp; Bank Audit Help?</h6>
                                    <p class="text-muted small mb-0">Bring your +2/Bachelor transcripts to KEF Biratnagar for free verification &amp; MoEST NOC checklist review.</p>
                                </div>
                            </div>
                            <button type="button" class="btn btn-kef-asymmetric btn-sm px-4 py-2"
                                    data-bs-toggle="modal"
                                    data-bs-target="#scholarshipFormModal"
                                    data-country="<?= h($p['select_value']) ?>"
                                    data-title="<?= h($p['name']) ?> Document <span>Check</span>">
                                Book Document Audit <i class="fa-solid fa-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. Cost of Studying & Living Breakdown by City -->
        <section id="costs-living" class="py-5 bg-white">
            <div class="container py-3">
                <div class="text-center max-w-800 mx-auto mb-5">
                    <span class="kef-eyebrow">Budget &amp; Financial Planning</span>
                    <h2 class="section-title mb-3">Cost of Studying &amp; Living in <?= h($p['name']) ?></h2>
                    <p class="text-muted mb-0">Plan tuition, mandatory official living deposits, health insurance, and city-specific monthly budgets transparently before applying.</p>
                </div>

                <div class="kef-sa-table-wrap shadow-sm rounded-4 border bg-white mb-5">
                    <table class="table table-hover align-middle mb-0 kef-sa-table">
                        <thead>
                            <tr>
                                <?php foreach ($p['cost_table'][0] as $colHead): ?>
                                    <th scope="col"><?= h($colHead) ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($p['cost_table'], 1) as $rIdx => $row):
                                $isTotalRow = ($rIdx === count($p['cost_table']) - 2);
                            ?>
                                <tr class="<?= $isTotalRow ? 'table-light fw-bold' : '' ?>">
                                    <?php foreach ($row as $cIdx => $cell): ?>
                                        <td class="<?= $cIdx === 0 ? 'fw-semibold text-primary' : ($isTotalRow ? 'fw-bold text-crimson' : 'text-muted') ?>"><?= h($cell) ?></td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- City-by-City Living Expense Breakdown -->
                <div class="bg-light rounded-4 p-4 p-md-5 border">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
                        <div>
                            <h3 class="fw-bold text-primary fs-4 mb-1">Living Cost &amp; Part-Time Opportunity by Student City</h3>
                            <p class="text-muted small mb-0">Typical monthly living range (shared accommodation, groceries, transit, and utilities)</p>
                        </div>
                        <span class="badge bg-white text-primary border rounded-pill px-3 py-2 fw-semibold">
                            <i class="fa-solid fa-briefcase-clock text-crimson me-2"></i>Work Rights: <?= h($p['work_short']) ?>
                        </span>
                    </div>

                    <div class="row g-3">
                        <?php foreach ($p['cities'] as $cIdx => $cityInfo): ?>
                            <div class="col-lg-6">
                                <div class="bg-white p-3 p-md-4 rounded-4 border h-100 d-flex align-items-start gap-3">
                                    <span class="kef-sa-circle-num"><?= $cIdx + 1 ?></span>
                                    <div class="flex-grow-1">
                                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-1">
                                            <h5 class="fw-bold text-primary fs-6 mb-0"><?= h($cityInfo['city']) ?></h5>
                                            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 fw-bold" style="font-size: 11.5px;"><?= h($cityInfo['cost']) ?></span>
                                        </div>
                                        <p class="text-muted small mb-0" style="line-height: 1.55;"><?= h($cityInfo['note']) ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. Government & University Scholarships + Top Universities -->
        <section id="scholarships-universities" class="py-5 bg-cream">
            <div class="container py-3">
                <div class="text-center max-w-800 mx-auto mb-5">
                    <span class="kef-eyebrow">Funding Your Degree</span>
                    <h2 class="section-title mb-3">Scholarships &amp; Top Partner Universities in <?= h($p['name']) ?></h2>
                    <p class="text-muted mb-0">Reduce your tuition burden through national fellowships and automatic university merit waivers filed by KEF.</p>
                </div>

                <!-- Government / Featured National Scholarship Banner -->
                <div class="kef-sa-gov-card p-4 p-md-5 rounded-4 shadow-sm mb-4 text-white">
                    <div class="row align-items-center g-3">
                        <div class="col-lg-9">
                            <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-bold mb-2" style="font-size: 11px;">
                                <i class="fa-solid fa-star me-1"></i><?= h($p['gov_scholarship']['badge']) ?>
                            </span>
                            <h3 class="fw-bold text-white fs-4 mb-2"><?= h($p['gov_scholarship']['title']) ?></h3>
                            <p class="text-white-50 mb-0 small" style="line-height: 1.65;"><?= h($p['gov_scholarship']['desc']) ?></p>
                        </div>
                        <div class="col-lg-3 text-lg-end">
                            <button type="button" class="btn btn-light text-primary fw-bold rounded-pill px-4 py-2"
                                    data-bs-toggle="modal"
                                    data-bs-target="#scholarshipFormModal"
                                    data-country="<?= h($p['select_value']) ?>"
                                    data-title="Apply for <?= h($p['name']) ?> <span>Scholarship</span>">
                                Check Eligibility
                            </button>
                        </div>
                    </div>
                </div>

                <!-- University-Specific Scholarships Grid -->
                <h3 class="fw-bold text-primary fs-5 mb-3">University-Specific &amp; Merit Scholarships</h3>
                <div class="row g-3 g-md-4 mb-5">
                    <?php foreach ($p['uni_scholarships'] as $sch): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="bg-white p-4 rounded-4 border shadow-sm h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                        <h5 class="fw-bold text-primary fs-6 mb-0" style="line-height: 1.35;"><?= h($sch['name']) ?></h5>
                                        <span class="kef-sa-sch-pill flex-shrink-0"><?= h($sch['badge']) ?></span>
                                    </div>
                                    <div class="text-crimson fw-semibold small mb-2"><?= h($sch['uni']) ?></div>
                                    <p class="text-muted small mb-0" style="line-height: 1.55;"><?= h($sch['desc']) ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Popular Universities / Partner Hubs -->
                <?php if ($showTopUniversities && !empty($p['top_universities'])): ?>
                    <div id="explore-country-universities" class="bg-white rounded-4 p-4 p-md-5 border shadow-sm">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
                            <div>
                                <h3 class="fw-bold text-primary fs-4 mb-1">Explore Top Universities in <?= h($p['name']) ?></h3>
                                <p class="text-muted small mb-0">High-ranking institutions preferred by Nepali students for quality teaching and graduate employability</p>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="<?= h($basePath) ?>study-abroad.php#explore-universities" class="btn btn-light border btn-sm rounded-pill px-3 fw-semibold text-primary">
                                    Explore All Countries <i class="fa-solid fa-globe ms-1"></i>
                                </a>
                                <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold"
                                        data-bs-toggle="modal"
                                        data-bs-target="#scholarshipFormModal"
                                        data-country="<?= h($p['select_value']) ?>">
                                    Apply to Top Universities
                                </button>
                            </div>
                        </div>
                        <div class="row g-3">
                            <?php foreach ($p['top_universities'] as $uni): ?>
                                <div class="col-md-6 col-lg-4">
                                    <div class="p-3 rounded-3 bg-light border h-100 d-flex flex-column justify-content-between">
                                        <div>
                                            <div class="d-flex align-items-center gap-2 mb-1">
                                                <i class="fa-solid fa-building-columns text-crimson"></i>
                                                <h6 class="fw-bold text-primary mb-0"><?= h($uni['name']) ?></h6>
                                            </div>
                                            <div class="text-muted small mb-2"><i class="fa-solid fa-location-dot me-1"></i><?= h($uni['city']) ?></div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between gap-2 pt-2 border-top border-white">
                                            <span class="badge bg-white text-dark border rounded-pill" style="font-size: 11px;"><?= h($uni['tag']) ?></span>
                                            <button type="button" class="btn btn-link btn-sm p-0 fw-semibold text-primary text-decoration-none"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#scholarshipFormModal"
                                                    data-country="<?= h($p['select_value']) ?>"
                                                    data-college="<?= h($uni['name']) ?>">
                                                Inquire <i class="fa-solid fa-arrow-right small"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- 5. Intakes Timeline & Step-by-Step 6-Card Application Process -->
        <section id="intakes-apply" class="py-5 bg-white">
            <div class="container py-3">
                <!-- Intakes Accordion -->
                <div class="text-center max-w-800 mx-auto mb-4">
                    <span class="kef-eyebrow">Admission Windows</span>
                    <h2 class="section-title mb-2">When Are Intakes in <?= h($p['name']) ?> for Nepali Students?</h2>
                    <p class="text-muted small mb-0">Applying 4–8 months early maximizes seat selection, scholarship access, and visa approval timelines.</p>
                </div>

                <div class="row justify-content-center mb-5">
                    <div class="col-lg-10">
                        <div class="accordion accordion-flush border rounded-4 overflow-hidden shadow-sm" id="kefIntakesAcc<?= h($p['code']) ?>">
                            <?php foreach ($p['intakes'] as $iIdx => $intake):
                                $inId = 'intake_' . $uid . '_' . $iIdx;
                                $isOpen = ($iIdx === 0);
                            ?>
                                <div class="accordion-item border-bottom">
                                    <h3 class="accordion-header">
                                        <button class="accordion-button <?= $isOpen ? '' : 'collapsed' ?> fw-bold text-primary bg-white py-3"
                                                type="button" data-bs-toggle="collapse"
                                                data-bs-target="#<?= h($inId) ?>"
                                                aria-expanded="<?= $isOpen ? 'true' : 'false' ?>">
                                            <?= h($intake['title']) ?>
                                        </button>
                                    </h3>
                                    <div id="<?= h($inId) ?>" class="accordion-collapse collapse <?= $isOpen ? 'show' : '' ?>" data-bs-parent="#kefIntakesAcc<?= h($p['code']) ?>">
                                        <div class="accordion-body text-muted bg-white pt-0 pb-3" style="line-height: 1.7;">
                                            <?= h($intake['text']) ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- 6-Card Crimson-Accented Step-by-Step Application Roadmap -->
                <div class="text-center max-w-800 mx-auto mb-4 pt-2">
                    <span class="kef-eyebrow">Step-By-Step Process</span>
                    <h2 class="section-title mb-2">How to Apply to Study in <?= h($p['name']) ?> From Nepal</h2>
                    <p class="text-muted small mb-0">From your first counseling visit in Biratnagar to university arrival orientation</p>
                </div>

                <div class="row g-4">
                    <?php foreach ($p['apply_steps'] as $sIdx => $step): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="kef-sa-step-card h-100">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="badge bg-primary-subtle text-primary rounded-pill fw-bold px-3 py-1" style="font-size: 11px;">Step 0<?= $sIdx + 1 ?></span>
                                    <i class="fa-solid fa-arrow-trend-up text-crimson small"></i>
                                </div>
                                <h5 class="fw-bold text-primary fs-6 mb-2"><?= h($step['title']) ?></h5>
                                <p class="text-muted small mb-0" style="line-height: 1.6;"><?= h($step['text']) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- 6. Interactive Post-Study Opportunities & KEF Support Services -->
        <section id="post-study" class="py-5 bg-cream">
            <div class="container py-3">
                <!-- Interactive Post-Study Vertical Tabs -->
                <div class="text-center max-w-800 mx-auto mb-4">
                    <span class="kef-eyebrow">Career &amp; Migration Outlook</span>
                    <h2 class="section-title mb-2">Post-Study Opportunities in <?= h($p['name']) ?></h2>
                    <p class="text-muted small mb-0">Explore official post-study work rights, skilled pathways, and career progression after graduation.</p>
                </div>

                <div class="bg-white rounded-4 p-3 p-md-4 border shadow-sm mb-5 kef-poststudy-wrap">
                    <div class="row g-4 align-items-stretch">
                        <div class="col-lg-5">
                            <div class="d-flex flex-column gap-2" role="tablist">
                                <?php foreach ($p['post_study'] as $pIdx => $psItem):
                                    $pKey = $uid . '_ps_' . $pIdx;
                                ?>
                                    <button type="button"
                                            class="kef-sa-post-tab <?= $pIdx === 0 ? 'active' : '' ?>"
                                            data-kef-post-tab="<?= h($pKey) ?>"
                                            aria-selected="<?= $pIdx === 0 ? 'true' : 'false' ?>">
                                        <span><?= h($psItem['label']) ?></span>
                                        <i class="fa-solid fa-chevron-right small flex-shrink-0 ms-2"></i>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="col-lg-7 d-flex align-items-center">
                            <?php foreach ($p['post_study'] as $pIdx => $psItem):
                                $pKey = $uid . '_ps_' . $pIdx;
                            ?>
                                <div class="p-3 p-md-4 rounded-4 bg-light border w-100 h-100"
                                     data-kef-post-panel="<?= h($pKey) ?>"
                                     style="display: <?= $pIdx === 0 ? 'block' : 'none' ?>;">
                                    <span class="badge bg-primary text-white rounded-pill px-3 py-1 mb-2" style="font-size: 11px;">Career Pathway 0<?= $pIdx + 1 ?></span>
                                    <h4 class="fw-bold text-primary mb-3"><?= h($psItem['title']) ?></h4>
                                    <p class="text-muted mb-3" style="line-height: 1.75;"><?= h($psItem['text']) ?></p>
                                    <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold"
                                            data-bs-toggle="modal"
                                            data-bs-target="#scholarshipFormModal"
                                            data-country="<?= h($p['select_value']) ?>">
                                        Discuss Post-Study Alignment <i class="fa-solid fa-arrow-right ms-1"></i>
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Services Provided by Krishna Education Foundation -->
                <div class="text-center max-w-800 mx-auto mb-4 pt-2">
                    <span class="kef-eyebrow">End-to-End Consultancy</span>
                    <h2 class="section-title mb-2">Services Krishna Education Foundation Offers for <?= h($p['name']) ?></h2>
                    <p class="text-muted small mb-0">Comprehensive support from our College Road, Biratnagar advisory team</p>
                </div>

                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="accordion accordion-flush border rounded-4 overflow-hidden shadow-sm" id="kefServicesAcc<?= h($p['code']) ?>">
                            <?php foreach ($p['services'] as $svIdx => $srv):
                                $srvId = 'srv_' . $uid . '_' . $svIdx;
                            ?>
                                <div class="accordion-item border-bottom">
                                    <h3 class="accordion-header">
                                        <button class="accordion-button collapsed fw-semibold text-primary bg-white py-3"
                                                type="button" data-bs-toggle="collapse"
                                                data-bs-target="#<?= h($srvId) ?>"
                                                aria-expanded="false">
                                            <?= h($srv['title']) ?>
                                        </button>
                                    </h3>
                                    <div id="<?= h($srvId) ?>" class="accordion-collapse collapse" data-bs-parent="#kefServicesAcc<?= h($p['code']) ?>">
                                        <div class="accordion-body text-muted bg-white pt-0 pb-3" style="line-height: 1.65;">
                                            <?= h($srv['text']) ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <?php
        kefRenderStudyAbroadConsultSection($p['name'], $p['select_value'], $basePath, $siteSettings);
        kefRenderStudyAbroadConsultScript();
    }
}

if (!function_exists('kefRenderExploreGlobalUniversitiesSection')) {
    /**
     * Searchable & Country-Filterable "Explore Partner Universities Worldwide" Directory
     */
    function kefRenderExploreGlobalUniversitiesSection(string $basePath = '/'): void {
        global $pdo;
        $profiles = kefGetAllDestinationProfiles();
        $orderedCodes = ['AU', 'USA', 'UK', 'CA', 'BD', 'EU'];

        $allUniversities = [];
        foreach ($orderedCodes as $code) {
            if (empty($profiles[$code]['top_universities'])) {
                continue;
            }
            $prof = $profiles[$code];
            foreach ($prof['top_universities'] as $uIdx => $uni) {
                $allUniversities[] = [
                    'country_code' => $code,
                    'country_name' => $prof['name'],
                    'select_value' => $prof['select_value'],
                    'guide_url'    => $basePath . $prof['detail_url'],
                    'tuition'      => $prof['tuition_short'],
                    'name'         => $uni['name'],
                    'city'         => $uni['city'],
                    'tag'          => $uni['tag'],
                    'featured'     => ($uIdx < 2),
                ];
            }
        }

        // Include top synced partner institutions from DB for India
        $indiaRows = [];
        if (isset($pdo) && $pdo) {
            try {
                $stmtIn = $pdo->query("SELECT id, name, city, region FROM institutions WHERE status = 'Active' ORDER BY is_top DESC, display_order ASC, id ASC LIMIT 6");
                $indiaRows = $stmtIn->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                $indiaRows = [];
            }
        }
        if (empty($indiaRows)) {
            $indiaRows = [
                ['id' => 0, 'name' => 'Galgotias University', 'city' => 'Greater Noida', 'region' => 'Uttar Pradesh'],
                ['id' => 0, 'name' => 'Sharda University', 'city' => 'Greater Noida', 'region' => 'Uttar Pradesh'],
                ['id' => 0, 'name' => 'Amity University Noida', 'city' => 'Noida', 'region' => 'Uttar Pradesh'],
                ['id' => 0, 'name' => 'Chandigarh University', 'city' => 'Mohali', 'region' => 'Punjab'],
            ];
        }
        foreach ($indiaRows as $iIdx => $ir) {
            $uId = (int)($ir['id'] ?? 0);
            $allUniversities[] = [
                'country_code' => 'IN',
                'country_name' => 'India',
                'select_value' => 'India',
                'guide_url'    => $uId > 0 ? ($basePath . 'college-detail.php?id=' . $uId) : ($basePath . 'study-in-india.php'),
                'tuition'      => 'INR 1L – 2.5L / yr',
                'name'         => $ir['name'],
                'city'         => trim(($ir['city'] ?? '') . (!empty($ir['region']) ? ', ' . $ir['region'] : ''), ', '),
                'tag'          => 'UGC & AICTE Partner • Scholarships',
                'featured'     => ($iIdx < 2),
            ];
        }

        $filterCountries = [
            'ALL' => 'All Destinations',
            'AU'  => 'Australia',
            'USA' => 'USA',
            'UK'  => 'United Kingdom',
            'CA'  => 'Canada',
            'BD'  => 'Bangladesh',
            'EU'  => 'Europe',
            'IN'  => 'India',
        ];
        ?>
        <!-- Explore Partner Universities Worldwide -->
        <section id="explore-universities" class="py-5 bg-white border-top border-light">
            <div class="container py-3">
                <div class="row align-items-end g-3 mb-4">
                    <div class="col-lg-8">
                        <span class="kef-eyebrow"><i class="fa-solid fa-building-columns"></i> University Finder</span>
                        <h2 class="section-title mb-2">Explore Top Universities Across Study Destinations</h2>
                        <p class="text-muted mb-0">Filter accredited partner universities by country, city, or subject focus — or inquire directly for scholarships and admission guidance.</p>
                    </div>
                    <div class="col-lg-4 d-flex justify-content-lg-end">
                        <a href="<?= h($basePath) ?>cities.php" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold btn-sm">
                            Explore All India Colleges <i class="fa-solid fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>

                <!-- Search & Country Filter Toolbar -->
                <div class="bg-light rounded-4 p-3 p-md-4 border mb-4">
                    <div class="row g-3 align-items-center mb-3">
                        <div class="col-lg-5">
                            <div class="input-group bg-white rounded-pill border px-2 py-1">
                                <span class="input-group-text bg-transparent border-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                                <input type="text" id="kefGlobalUniSearch" class="form-control border-0 bg-transparent shadow-none" placeholder="Search university, city, nursing, engineering..." style="font-size: 14px;">
                            </div>
                        </div>
                        <div class="col-lg-7 d-flex justify-content-lg-end align-items-center">
                            <span class="small text-muted fw-semibold" id="kefGlobalUniCount">Showing 14 Featured Universities (of <?= count($allUniversities) ?>)</span>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2" id="kefGlobalUniFilters" role="tablist" aria-label="Filter universities by country">
                        <?php $firstF = true; foreach ($filterCountries as $fCode => $fLabel): ?>
                            <button type="button"
                                    class="kef-filter-pill <?= $firstF ? 'active' : '' ?>"
                                    data-uni-country="<?= h($fCode) ?>">
                                <?= h($fLabel) ?>
                            </button>
                        <?php $firstF = false; endforeach; ?>
                    </div>
                </div>

                <!-- Universities Grid -->
                <div class="row g-3 g-md-4" id="kefGlobalUniGrid" data-expanded="0">
                    <?php foreach ($allUniversities as $uni):
                        $searchText = strtolower($uni['name'] . ' ' . $uni['city'] . ' ' . $uni['country_name'] . ' ' . $uni['tag']);
                        $initiallyHidden = empty($uni['featured']);
                    ?>
                        <div class="col-12 col-md-6 col-lg-4 kef-sa-uni-col <?= $initiallyHidden ? 'd-none' : '' ?>"
                             data-uni-country="<?= h($uni['country_code']) ?>"
                             data-uni-featured="<?= $uni['featured'] ? '1' : '0' ?>"
                             data-uni-search="<?= h($searchText) ?>">
                            <div class="kef-sa-uni-card h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 fw-bold" style="font-size: 11px;">
                                            <?= h($uni['country_name']) ?>
                                        </span>
                                        <span class="text-muted extra-small fw-semibold"><?= h($uni['tuition']) ?></span>
                                    </div>
                                    <h5 class="fw-bold text-primary fs-6 mb-1" style="line-height: 1.4;">
                                        <?= h($uni['name']) ?>
                                    </h5>
                                    <div class="text-muted small mb-2">
                                        <i class="fa-solid fa-location-dot text-crimson me-1"></i><?= h($uni['city']) ?>
                                    </div>
                                    <div class="mb-3">
                                        <span class="kef-sa-sch-pill"><?= h($uni['tag']) ?></span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between gap-2 pt-3 border-top">
                                    <a href="<?= h($uni['guide_url']) ?>" class="btn btn-light border btn-sm rounded-pill px-3 fw-semibold text-primary">
                                        Details <i class="fa-solid fa-arrow-right ms-1 small"></i>
                                    </a>
                                    <button type="button" class="btn btn-kef-asymmetric btn-sm px-3 py-1"
                                            data-bs-toggle="modal"
                                            data-bs-target="#scholarshipFormModal"
                                            data-country="<?= h($uni['select_value']) ?>"
                                            data-college="<?= h($uni['name']) ?>">
                                        Apply Now
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- No Search Match Message -->
                <div id="kefGlobalUniEmpty" class="text-center py-5 bg-light rounded-4 border mt-3" style="display: none;">
                    <i class="fa-solid fa-university text-muted fs-2 mb-2"></i>
                    <h5 class="fw-bold text-primary mb-1">No Matching Universities Found</h5>
                    <p class="text-muted small mb-3">Try another keyword or reset the destination filter — our counselors can shortlist from 400+ global campuses for your exact GPA.</p>
                    <button type="button" class="btn btn-kef-asymmetric btn-sm px-4" data-bs-toggle="modal" data-bs-target="#scholarshipFormModal">
                        Request Custom Shortlist
                    </button>
                </div>

                <!-- Show All Toggle (only shown on unfiltered ALL view) -->
                <div class="text-center mt-4" id="kefGlobalUniExpandWrap">
                    <button type="button" id="kefGlobalUniExpandBtn" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold">
                        <i class="fa-solid fa-layer-group me-2"></i>Show All <?= count($allUniversities) ?> Global Universities
                    </button>
                </div>
            </div>
        </section>

        <script>
        (function() {
            if (window.__kefGlobalUniBound) return;
            window.__kefGlobalUniBound = true;

            document.addEventListener('DOMContentLoaded', function() {
                var filterWrap = document.getElementById('kefGlobalUniFilters');
                var searchInput = document.getElementById('kefGlobalUniSearch');
                var grid = document.getElementById('kefGlobalUniGrid');
                var countEl = document.getElementById('kefGlobalUniCount');
                var emptyEl = document.getElementById('kefGlobalUniEmpty');
                var expandWrap = document.getElementById('kefGlobalUniExpandWrap');
                var expandBtn = document.getElementById('kefGlobalUniExpandBtn');
                if (!grid || !filterWrap) return;

                var activeCountry = 'ALL';
                var cards = grid.querySelectorAll('.kef-sa-uni-col');
                var totalCount = cards.length;

                function updateUniversityGrid() {
                    var q = searchInput ? searchInput.value.toLowerCase().trim() : '';
                    var isExpanded = grid.getAttribute('data-expanded') === '1';
                    var useFeaturedCap = (activeCountry === 'ALL' && q === '' && !isExpanded);

                    var visible = 0;
                    cards.forEach(function(card) {
                        var cCode = card.getAttribute('data-uni-country') || '';
                        var cFeat = card.getAttribute('data-uni-featured') === '1';
                        var cText = card.getAttribute('data-uni-search') || '';

                        var matchCountry = (activeCountry === 'ALL' || cCode === activeCountry);
                        var matchQuery = (q === '' || cText.indexOf(q) !== -1);
                        var matchCap = (!useFeaturedCap || cFeat);

                        var show = (matchCountry && matchQuery && matchCap);
                        card.classList.toggle('d-none', !show);
                        if (show) visible++;
                    });

                    if (countEl) {
                        if (useFeaturedCap) {
                            countEl.textContent = 'Showing ' + visible + ' Featured Universities (of ' + totalCount + ')';
                        } else {
                            countEl.textContent = 'Showing ' + visible + ' ' + (visible === 1 ? 'University' : 'Universities');
                        }
                    }
                    if (emptyEl) {
                        emptyEl.style.display = (visible === 0) ? 'block' : 'none';
                    }
                    if (expandWrap) {
                        expandWrap.style.display = (activeCountry === 'ALL' && q === '') ? 'block' : 'none';
                    }
                    if (expandBtn) {
                        expandBtn.innerHTML = isExpanded
                            ? '<i class="fa-solid fa-compress me-2"></i>Show Featured Highlights'
                            : '<i class="fa-solid fa-layer-group me-2"></i>Show All ' + totalCount + ' Global Universities';
                    }
                }

                filterWrap.addEventListener('click', function(e) {
                    var btn = e.target.closest('[data-uni-country]');
                    if (!btn) return;
                    activeCountry = btn.getAttribute('data-uni-country') || 'ALL';
                    filterWrap.querySelectorAll('[data-uni-country]').forEach(function(b) {
                        b.classList.toggle('active', b === btn);
                    });
                    updateUniversityGrid();
                });

                if (searchInput) {
                    searchInput.addEventListener('input', updateUniversityGrid);
                }

                if (expandBtn) {
                    expandBtn.addEventListener('click', function() {
                        var nowExpanded = grid.getAttribute('data-expanded') === '1';
                        grid.setAttribute('data-expanded', nowExpanded ? '0' : '1');
                        updateUniversityGrid();
                    });
                }
            });
        })();
        </script>
        <?php
    }
}

if (!function_exists('kefRenderStudyAbroadHubSections')) {
    /**
     * Remaining Study Abroad Requirements for study-abroad.php:
     * 1. Searchable Explore Universities Worldwide Directory
     * 2. Side-by-Side Destination Requirement Comparison Matrix Table
     * 3. Universal Nepali Student Document & MoEST NOC Checklist
     * 4. End-to-End Application Roadmap (DB $steps or enriched defaults)
     * 5. Unified Study Abroad FAQs
     * 6. Free Consultation Band
     */
    function kefRenderStudyAbroadHubSections(string $basePath = '/', array $dbSteps = [], array $siteSettings = []): void {
        kefRenderExploreGlobalUniversitiesSection($basePath);
        $profiles = kefGetAllDestinationProfiles();
        $hubCodes = ['AU', 'USA', 'UK', 'CA', 'BD', 'EU'];
        ?>
        <!-- Country Requirements Comparison Matrix -->
        <section id="destination-comparison" class="py-5 bg-cream border-top border-light">
            <div class="container py-3">
                <div class="text-center max-w-800 mx-auto mb-5">
                    <span class="kef-eyebrow">Side-By-Side Requirements</span>
                    <h2 class="section-title mb-3">Compare Study Abroad Requirements Across Top Destinations</h2>
                    <p class="text-muted mb-0">Compare English test requirements, academic entry thresholds, tuition budgets, work permits, and post-study options at a glance.</p>
                </div>

                <div class="kef-sa-table-wrap shadow-sm rounded-4 border bg-white">
                    <table class="table table-hover align-middle mb-0 kef-sa-table">
                        <thead>
                            <tr>
                                <th scope="col">Destination</th>
                                <th scope="col">Min GPA / Entry</th>
                                <th scope="col">English Proficiency</th>
                                <th scope="col">Main Intakes</th>
                                <th scope="col">Avg Tuition / Yr</th>
                                <th scope="col">Part-Time &amp; PSW</th>
                                <th scope="col" class="text-end">Requirements</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-bold text-primary">India</td>
                                <td class="text-muted">+2 / 50%–60%+ (CEE for Med)</td>
                                <td class="text-muted">Visa-Free • No IELTS Req.</td>
                                <td class="text-muted">June–July, Jan</td>
                                <td class="text-muted">INR 1L – 2.5L / yr</td>
                                <td class="text-muted">100+ UGC Partner Unis</td>
                                <td class="text-end"><a href="<?= h($basePath) ?>study-in-india.php" class="btn btn-outline-primary btn-sm rounded-pill px-3">Full Guide</a></td>
                            </tr>
                            <?php foreach ($hubCodes as $cCode):
                                if (!isset($profiles[$cCode])) continue;
                                $item = $profiles[$cCode];
                            ?>
                                <tr>
                                    <td class="fw-bold text-primary"><?= h($item['name']) ?></td>
                                    <td class="text-muted"><?= h($item['min_gpa']) ?></td>
                                    <td class="text-muted"><?= h($item['min_english']) ?></td>
                                    <td class="text-muted"><?= h($item['intakes_short']) ?></td>
                                    <td class="text-muted"><?= h($item['tuition_short']) ?></td>
                                    <td class="text-muted"><strong><?= h($item['work_short']) ?></strong><br><span class="extra-small"><?= h($item['post_study_short']) ?></span></td>
                                    <td class="text-end"><a href="<?= h($basePath . $item['detail_url']) ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3">Full Guide</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- General Document & MoEST NOC Checklist for Studying Abroad -->
        <section id="abroad-document-checklist" class="py-5 bg-white">
            <div class="container py-3">
                <div class="text-center max-w-800 mx-auto mb-5">
                    <span class="kef-eyebrow">Preparation Essentials</span>
                    <h2 class="section-title mb-3">Complete Document &amp; MoEST NOC Checklist</h2>
                    <p class="text-muted mb-0">Every Nepali student planning higher studies abroad prepares four core verification files reviewed step-by-step at KEF Biratnagar.</p>
                </div>

                <div class="row g-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="bg-light p-4 rounded-4 border shadow-sm h-100">
                            <div class="kef-sa-circle-icon bg-primary-subtle text-primary mb-3"><i class="fa-solid fa-graduation-cap"></i></div>
                            <h5 class="fw-bold text-primary fs-6 mb-3">1. Academic &amp; Identity</h5>
                            <ul class="list-unstyled small text-muted mb-0 d-flex flex-column gap-2">
                                <li><i class="fa-solid fa-check text-success me-2"></i>Valid Nepali Passport &amp; Citizenship</li>
                                <li><i class="fa-solid fa-check text-success me-2"></i>SEE &amp; +2 Transcript, Character, Migration</li>
                                <li><i class="fa-solid fa-check text-success me-2"></i>Bachelor Transcripts &amp; Degree (for PG)</li>
                                <li><i class="fa-solid fa-check text-success me-2"></i>Updated CV &amp; Gap Proofs (if any)</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="bg-light p-4 rounded-4 border shadow-sm h-100">
                            <div class="kef-sa-circle-icon bg-warning-subtle text-warning mb-3"><i class="fa-solid fa-language"></i></div>
                            <h5 class="fw-bold text-primary fs-6 mb-3">2. English &amp; Entrance</h5>
                            <ul class="list-unstyled small text-muted mb-0 d-flex flex-column gap-2">
                                <li><i class="fa-solid fa-check text-success me-2"></i>IELTS Academic (6.0–7.0) or PTE (50–65+)</li>
                                <li><i class="fa-solid fa-check text-success me-2"></i>TOEFL iBT / Duolingo (USA) or MOI (UK)</li>
                                <li><i class="fa-solid fa-check text-success me-2"></i>Digital SAT / GRE / GMAT (Scholarship Boost)</li>
                                <li><i class="fa-solid fa-check text-success me-2"></i>2–3 Letters of Recommendation (LoR)</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="bg-light p-4 rounded-4 border shadow-sm h-100">
                            <div class="kef-sa-circle-icon bg-success-subtle text-success mb-3"><i class="fa-solid fa-landmark"></i></div>
                            <h5 class="fw-bold text-primary fs-6 mb-3">3. Financial &amp; MoEST NOC</h5>
                            <ul class="list-unstyled small text-muted mb-0 d-flex flex-column gap-2">
                                <li><i class="fa-solid fa-check text-success me-2"></i>MoEST No Objection Certificate (NOC)</li>
                                <li><i class="fa-solid fa-check text-success me-2"></i>Grade "A" Bank Balance / Education Loan</li>
                                <li><i class="fa-solid fa-check text-success me-2"></i>Ward Income, Relationship &amp; Tax Clearance</li>
                                <li><i class="fa-solid fa-check text-success me-2"></i>Genuine Student (GS) / SOP Statement</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="bg-light p-4 rounded-4 border shadow-sm h-100">
                            <div class="kef-sa-circle-icon bg-danger-subtle text-danger mb-3"><i class="fa-solid fa-plane-departure"></i></div>
                            <h5 class="fw-bold text-primary fs-6 mb-3">4. Offer, Health &amp; Visa</h5>
                            <ul class="list-unstyled small text-muted mb-0 d-flex flex-column gap-2">
                                <li><i class="fa-solid fa-check text-success me-2"></i>CoE (AU), LOA+PAL (CA), CAS (UK), I-20 (US)</li>
                                <li><i class="fa-solid fa-check text-success me-2"></i>Health Insurance (OSHC, IHS, GIC, Blocked Acc)</li>
                                <li><i class="fa-solid fa-check text-success me-2"></i>Panel Medical Exam, TB Test &amp; Biometrics</li>
                                <li><i class="fa-solid fa-check text-success me-2"></i>Police Clearance Certificate &amp; Travel Briefing</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Study Abroad Step-by-Step Process (using DB $steps where provided + complete roadmap) -->
        <section class="py-5 bg-cream">
            <div class="container py-3">
                <div class="text-center max-w-800 mx-auto mb-5">
                    <span class="kef-eyebrow">Structured Journey</span>
                    <h2 class="section-title mb-3">How Your Global Admission Process Works</h2>
                    <p class="text-muted mb-0">From profile counseling in Biratnagar through test prep, scholarships, MoEST NOC, and visa grant.</p>
                </div>

                <?php
                $roadmap = !empty($dbSteps) ? $dbSteps : [
                    ['step' => 'Step 1', 'title' => 'Career Counseling & Destination Match', 'text' => 'Compare courses, entry cutoffs, tuition costs, and post-study career rules across Australia, UK, USA, Canada, India, Bangladesh, and Europe.'],
                    ['step' => 'Step 2', 'title' => 'IELTS / PTE / SAT Preparation', 'text' => 'Join targeted classes and weekly mock evaluations at KEF to hit university & scholarship band requirements.'],
                    ['step' => 'Step 3', 'title' => 'University Application & Scholarships', 'text' => 'File complete academic dossiers, SOP/GS essays, and scholarship waivers for swift Conditional & Full Offers.'],
                    ['step' => 'Step 4', 'title' => 'Financial Audit, NOC & Visa Grant', 'text' => 'Prepare compliant bank/loan papers, MoEST NOC, health insurance, biometrics, and mock visa interviews before flying.'],
                ];
                ?>
                <div class="row g-4">
                    <?php foreach ($roadmap as $rIdx => $rStep): ?>
                        <div class="col-md-6 col-lg-3">
                            <div class="kef-sa-step-card h-100">
                                <span class="badge bg-primary text-white rounded-pill px-3 py-1 mb-2" style="font-size: 11px;">
                                    <?= h($rStep['step'] ?? ('Step ' . ($rIdx + 1))) ?>
                                </span>
                                <h5 class="fw-bold text-primary fs-6 mb-2"><?= h($rStep['title'] ?? '') ?></h5>
                                <p class="text-muted small mb-0" style="line-height: 1.6;"><?= h($rStep['text'] ?? '') ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Unified Study Abroad FAQs -->
        <section class="py-5 bg-light">
            <div class="container py-3">
                <div class="text-center max-w-800 mx-auto mb-4">
                    <span class="kef-eyebrow">Common Questions Answered</span>
                    <h2 class="section-title mb-2">Study Abroad Frequently Asked Questions</h2>
                </div>
                <?php
                $hubFaqs = [
                    ['q' => 'What academic GPA and IELTS/PTE scores do Nepali students need to study abroad?', 'a' => 'For most Bachelor’s degrees, NEB +2 students need a GPA of 2.50–3.00+ (55%–70%+) alongside IELTS Academic 6.0 (or PTE 50–58+). Postgraduate Master’s tracks generally require a Bachelor’s score of 55%–65%+ with IELTS 6.5 (or PTE 58–62+). Studying in India requires no IELTS or student visa.'],
                    ['q' => 'Which countries allow Nepalese students to work part-time during studies?', 'a' => 'Australia permits up to 48 hours per fortnight during semester; the UK and USA permit up to 20 hours per week (on-campus in USA, unrestricted sectors in UK/EU); and Canada permits up to 24 hours per week off-campus during academic terms plus full-time hours during scheduled breaks.'],
                    ['q' => 'When and how do I apply for a Nepal Government No Objection Certificate (NOC)?', 'a' => 'You apply online through the MoEST NOC portal once you hold your official university Offer Letter, +2/Bachelor academic transcripts, and passport. MoEST approval is required by Nepali commercial banks before releasing tuition wire transfers (TT) or approving student education loans.'],
                    ['q' => 'Are education loans accepted instead of keeping liquid cash in a bank account?', 'a' => 'Yes. Approved Grade "A" Nepali commercial bank Education Loan sanction letters are widely accepted for Australia, Canada, USA, UK, and Europe admissions—provided collateral valuation, sponsor tax clearance, and disbursement terms follow the target embassy’s rules.'],
                    ['q' => 'Does Krishna Education Foundation charge counseling fees for Study Abroad guidance?', 'a' => 'Initial career counseling, university shortlisting, offer applications across partner universities, and scholarship eligibility checks at our Biratnagar office are 100% free with complete fee transparency.'],
                ];
                ?>
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="accordion accordion-flush border rounded-4 overflow-hidden shadow-sm" id="kefStudyAbroadHubFaqs">
                            <?php foreach ($hubFaqs as $fIdx => $fq): ?>
                                <div class="accordion-item border-bottom">
                                    <h3 class="accordion-header">
                                        <button class="accordion-button <?= $fIdx === 0 ? '' : 'collapsed' ?> fw-semibold text-primary bg-white py-3"
                                                type="button" data-bs-toggle="collapse"
                                                data-bs-target="#hubFaqCol<?= $fIdx ?>"
                                                aria-expanded="<?= $fIdx === 0 ? 'true' : 'false' ?>">
                                            <?= h($fq['q']) ?>
                                        </button>
                                    </h3>
                                    <div id="hubFaqCol<?= $fIdx ?>" class="accordion-collapse collapse <?= $fIdx === 0 ? 'show' : '' ?>" data-bs-parent="#kefStudyAbroadHubFaqs">
                                        <div class="accordion-body text-muted bg-white pt-0 pb-3" style="line-height: 1.7;">
                                            <?= h($fq['a']) ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <?php
        kefRenderStudyAbroadConsultSection('Study Abroad', 'Australia', $basePath, $siteSettings);
        kefRenderStudyAbroadConsultScript();
    }
}
