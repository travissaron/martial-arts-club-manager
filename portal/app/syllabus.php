<?php
/**
 * Martial Arts Club Manager — Generic Whitelabel Template (MIT)
 *
 * Non-discipline-specific starter syllabus with placeholder ranks, principles,
 * techniques, and terminology. Edit this file to customise for any martial art
 * (e.g., Kung Fu, Hapkido, Muay Thai, Krav Maga, Boxing, Silat, Aikido, etc.).
 */
declare(strict_types=1);

/** Core Club Principles / Mottos (Placeholder — replace with your school's precepts) */
function judo_mottos(): array {
    return [
        'seiryoku' => [
            'kanji' => 'Principle 1',
            'romaji' => '[Core Maxim 1]',
            'english' => 'Replace with Your School\'s First Guiding Principle',
            'meaning' => 'Edit judo_mottos() in portal/app/syllabus.php to display your art\'s founding philosophy or dojo oath.',
            'author' => 'Your School / Founder',
        ],
        'jita' => [
            'kanji' => 'Principle 2',
            'romaji' => '[Core Maxim 2]',
            'english' => 'Mutual Respect & Safe Training',
            'meaning' => 'Customise this card with your club\'s culture, partner etiquette, or training motto.',
            'author' => 'Your Club Name',
        ],
        'fukuda' => [
            'kanji' => 'Principle 3',
            'romaji' => '[Core Maxim 3]',
            'english' => 'Steady Progress Through Discipline',
            'meaning' => 'Every student progresses at their own pace with consistent attendance and instructor feedback.',
            'author' => 'Your Club Name',
        ],
    ];
}

/** Generic Rank / Level List (Placeholder — rename slugs, belts, and items for your art) */
function grades(): array {
    static $grades = null;
    if ($grades) return $grades;

    $grades = [
        'foundations' => [
            'slug' => 'foundations',
            'level' => 0,
            'name' => 'Level 1 — Foundations (Beginner)',
            'japanese' => 'Entry Rank / White Sash or Belt',
            'belt' => 'Level 1 (Beginner)',
            'belt_color' => '#E8EEEC',
            'belt_text' => '#0D1E1C',
            'min_time' => 'Introductory (0–3 months)',
            'points_required' => 0,
            'equivalency' => '[Placeholder] Entry-level club requirements',
            'purpose' => 'Club etiquette, safety fundamentals, basic stances, and introductory movements.',
            'intro' => 'Replace these placeholder items in portal/app/syllabus.php with your style\'s beginner curriculum.',
            'sections' => [
                'etiquette' => [
                    'title' => '[Section 1] Etiquette & Safety Fundamentals',
                    'intro' => 'Replace with your school\'s safety, uniform, and mat/floor etiquette.',
                    'items' => [
                        'g1_01' => ['label' => '[Placeholder 1.1] Club Etiquette, Bowing / Salute & Safety Rules', 'sub' => 'Edit in portal/app/syllabus.php.'],
                        'g1_02' => ['label' => '[Placeholder 1.2] Safe Falling, Stance & Footwork Basics', 'sub' => 'Add stance names and posture cues for your discipline.'],
                    ],
                ],
                'basics' => [
                    'title' => '[Section 2] Core Introductory Techniques',
                    'intro' => 'Replace with your first-level strikes, blocks, throws, or forms.',
                    'items' => [
                        'g1_03' => ['label' => '[Placeholder 1.3] Fundamental Technique A', 'sub' => 'Description, key cues, and target details.'],
                        'g1_04' => ['label' => '[Placeholder 1.4] Fundamental Technique B', 'sub' => 'Description, key cues, and target details.'],
                        'g1_05' => ['label' => '[Placeholder 1.5] Introductory Form / Pattern / Drill', 'sub' => 'Solo or partner drill requirement.'],
                    ],
                ],
            ],
        ],

        'level-2' => [
            'slug' => 'level-2',
            'level' => 1,
            'name' => 'Level 2 — Novice',
            'japanese' => 'Grade 2 / Coloured Belt or Sash',
            'belt' => 'Level 2 (Novice)',
            'belt_color' => '#E5A918',
            'belt_text' => '#1A180E',
            'min_time' => '3–6 months',
            'points_required' => 0,
            'equivalency' => '[Placeholder] Novice curriculum standard',
            'purpose' => 'Combining basic movements into 2–3 step drills and controlled partner work.',
            'intro' => 'Customise this rank with your novice-level techniques, forms, and partner drills.',
            'sections' => [
                'techniques' => [
                    'title' => '[Section 1] Novice Techniques & Combinations',
                    'intro' => 'Replace with your novice syllabus.',
                    'items' => [
                        'g2_01' => ['label' => '[Placeholder 2.1] Combination / Flow Drill A', 'sub' => 'Key coaching points.'],
                        'g2_02' => ['label' => '[Placeholder 2.2] Defensive Counter / Escape B', 'sub' => 'Key coaching points.'],
                        'g2_03' => ['label' => '[Placeholder 2.3] Form / Sequence 2', 'sub' => 'Key coaching points.'],
                    ],
                ],
            ],
        ],

        'level-3' => [
            'slug' => 'level-3',
            'level' => 2,
            'name' => 'Level 3 — Intermediate',
            'japanese' => 'Grade 3 / Intermediate Rank',
            'belt' => 'Level 3 (Intermediate)',
            'belt_color' => '#1F8A4D',
            'belt_text' => '#FFFFFF',
            'min_time' => '6–12 months',
            'points_required' => 0,
            'equivalency' => '[Placeholder] Intermediate curriculum standard',
            'purpose' => 'Timing, distance management, intermediate forms, and controlled sparring.',
            'intro' => 'Customise this rank with intermediate techniques, sparring criteria, or weapon/apparatus basics.',
            'sections' => [
                'intermediate' => [
                    'title' => '[Section 1] Intermediate Curriculum & Sparring',
                    'intro' => 'Replace with your intermediate syllabus.',
                    'items' => [
                        'g3_01' => ['label' => '[Placeholder 3.1] Intermediate Form / Set', 'sub' => 'Key coaching points.'],
                        'g3_02' => ['label' => '[Placeholder 3.2] Partner Application / Self-Defense Set', 'sub' => 'Key coaching points.'],
                        'g3_03' => ['label' => '[Placeholder 3.3] Controlled Sparring Assessment', 'sub' => 'Round count and safety expectations.'],
                    ],
                ],
            ],
        ],

        'level-4' => [
            'slug' => 'level-4',
            'level' => 3,
            'name' => 'Level 4 — Senior',
            'japanese' => 'Grade 4 / Senior Rank',
            'belt' => 'Level 4 (Senior)',
            'belt_color' => '#784826',
            'belt_text' => '#FFFFFF',
            'min_time' => '12+ months',
            'points_required' => 0,
            'equivalency' => '[Placeholder] Senior / Pre-Black Belt standard',
            'purpose' => 'Advanced combinations, teaching assistance, and pre-instructor readiness.',
            'intro' => 'Customise this rank with your senior syllabus before Black Belt / Instructor level.',
            'sections' => [
                'senior' => [
                    'title' => '[Section 1] Senior Techniques & Leadership',
                    'intro' => 'Replace with your senior syllabus.',
                    'items' => [
                        'g4_01' => ['label' => '[Placeholder 4.1] Advanced Form / Traditional Set', 'sub' => 'Key coaching points.'],
                        'g4_02' => ['label' => '[Placeholder 4.2] Multi-Attack Defense & Transitions', 'sub' => 'Key coaching points.'],
                    ],
                ],
            ],
        ],

        '1st-dan' => [
            'slug' => '1st-dan',
            'level' => 4,
            'name' => 'Level 5 — Black Belt / Instructor',
            'japanese' => 'Black Belt / Senior Instructor',
            'belt' => 'Black Belt / Instructor',
            'belt_color' => '#14171A',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Instructor / Senior Track',
            'points_required' => 0,
            'equivalency' => '[Placeholder] Black Belt / Instructor Standard',
            'purpose' => 'Full curriculum mastery, teaching hours, and club stewardship.',
            'intro' => 'Customise this rank with your Black Belt / Sifu / Instructor examination requirements.',
            'sections' => [
                'instructor' => [
                    'title' => '[Section 1] Mastery & Coaching',
                    'intro' => 'Replace with your top-level grading criteria.',
                    'items' => [
                        'g5_01' => ['label' => '[Placeholder 5.1] Complete Syllabus Demonstration', 'sub' => 'Forms, applications, and conditioning.'],
                        'g5_02' => ['label' => '[Placeholder 5.2] Assistant Coaching & Class Leadership', 'sub' => 'Leading warm-ups and mentoring junior students.'],
                    ],
                ],
            ],
        ],
    ];

    return $grades;
}

function all_belt_ranks(): array {
    return [
        'white' => 'Level 1 — Foundations (Beginner)',
        'level-2' => 'Level 2 — Novice',
        'level-3' => 'Level 3 — Intermediate',
        'level-4' => 'Level 4 — Senior',
        '1st-dan' => 'Level 5 — Black Belt / Instructor',
    ];
}

function grade_get(string $slug): ?array {
    if ($slug === 'white') $slug = 'foundations';
    if (preg_match('/^(?:[2-9]|10)th-dan$|^(?:2nd|3rd)-dan$/', $slug)) $slug = '1st-dan';
    return grades()[$slug] ?? null;
}

function user_grade_context(string $beltRank): array {
    $all = array_keys(grades());
    if ($beltRank === 'white') {
        $currentSlug = 'foundations';
    } elseif (preg_match('/^(?:[2-9]|10)th-dan$|^(?:2nd|3rd)-dan$/', $beltRank)) {
        $currentSlug = '1st-dan';
    } elseif (isset(grades()[$beltRank])) {
        $currentSlug = $beltRank;
    } else {
        $currentSlug = 'foundations';
    }
    $idx = array_search($currentSlug, $all, true);
    if ($idx === false) $idx = 0;
    $nextSlug = ($idx < count($all) - 1) ? $all[$idx + 1] : $currentSlug;
    $prevSlug = ($idx > 0) ? $all[$idx - 1] : null;
    return [
        'current_slug' => $currentSlug,
        'current_grade' => grade_get($currentSlug),
        'next_slug' => $nextSlug,
        'next_grade' => grade_get($nextSlug),
        'prev_slug' => $prevSlug,
        'prev_grade' => $prevSlug ? grade_get($prevSlug) : null,
    ];
}

function gokyo_no_waza(): array {
    return [];
}

function katame_waza_library(): array {
    return [];
}

function documents(): array {
    return [
        [
            'slug' => 'club-syllabus',
            'title' => 'Club Grading Syllabus (Template)',
            'category' => 'Syllabus',
            'filename' => 'Dojo-Grading-Syllabus.pdf',
            'description' => 'Replace portal/docs/Dojo-Grading-Syllabus.pdf with your club\'s PDF syllabus.',
        ],
        [
            'slug' => 'code-of-conduct',
            'title' => 'Club Code of Conduct & Safety Policy',
            'category' => 'Club Policy',
            'filename' => 'Dojo-Code-of-Conduct.pdf',
            'description' => 'Replace portal/docs/Dojo-Code-of-Conduct.pdf with your club\'s policies.',
        ],
    ];
}

function judo_terminology(): array {
    return [
        ['jp' => 'Term 1', 'rom' => '[Native Term]', 'en' => 'Replace in judo_terminology() inside portal/app/syllabus.php'],
        ['jp' => 'Term 2', 'rom' => '[Instructor Title]', 'en' => 'e.g., Sifu / Kru / Coach / Sensei / Sabum'],
        ['jp' => 'Term 3', 'rom' => '[Training Hall]', 'en' => 'e.g., Kwoon / Dojo / Gym / Dojang'],
        ['jp' => 'Term 4', 'rom' => '[Form / Pattern]', 'en' => 'e.g., Taolu / Kata / Poomsae / Shadowboxing'],
        ['jp' => 'Term 5', 'rom' => '[Sparring]', 'en' => 'e.g., Sanda / Randori / Rolling / Sparring'],
    ];
}

function grade_total_items(string $slug): int {
    $g = grade_get($slug);
    if (!$g) return 0;
    $count = 0;
    foreach ($g['sections'] as $sec) {
        $count += count($sec['items']);
    }
    return $count;
}

function grade_progress_stats(int $userId, string $slug): array {
    $g = grade_get($slug);
    if (!$g) return ['done' => 0, 'failed' => 0, 'total' => 0, 'pct' => 0];
    $userProgress = user_progress_all($userId);
    $total = 0;
    $done = 0;
    $failed = 0;
    foreach ($g['sections'] as $sec) {
        foreach ($sec['items'] as $key => $item) {
            $total++;
            if (isset($userProgress[$key])) {
                if (($userProgress[$key]['status'] ?? 'passed') === 'failed') {
                    $failed++;
                } else {
                    $done++;
                }
            }
        }
    }
    $pct = $total > 0 ? (int)round(($done / $total) * 100) : 0;
    return ['done' => $done, 'failed' => $failed, 'total' => $total, 'pct' => $pct];
}

function overall_progress_stats(int $userId): array {
    $userProgress = user_progress_all($userId);
    $total = 0;
    $done = 0;
    $failed = 0;
    foreach (grades() as $g) {
        foreach ($g['sections'] as $sec) {
            foreach ($sec['items'] as $key => $item) {
                $total++;
                if (isset($userProgress[$key])) {
                    if (($userProgress[$key]['status'] ?? 'passed') === 'failed') {
                        $failed++;
                    } else {
                        $done++;
                    }
                }
            }
        }
    }
    $pct = $total > 0 ? (int)round(($done / $total) * 100) : 0;
    return ['done' => $done, 'failed' => $failed, 'total' => $total, 'pct' => $pct];
}
