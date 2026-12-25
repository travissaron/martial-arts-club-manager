<?php
/**
 * Martial Arts Club Manager — Generic Curriculum & Reference Libraries (MIT)
 *
 * Clean, discipline-agnostic starter libraries. Replace or extend these arrays
 * with your own art's principles, techniques, forms, and terminology.
 */
declare(strict_types=1);

function club_principles_and_etiquette(): array {
    return [
        'precepts' => [
            ['title' => 'Respect & Courtesy', 'desc' => 'Bow when entering and leaving the training floor; treat instructors, partners, and equipment with respect.'],
            ['title' => 'Discipline & Effort', 'desc' => 'Arrive on time, wear a clean uniform, and apply consistent effort in every drill.'],
            ['title' => 'Safety & Control', 'desc' => 'Protect your training partner at all times; match intensity to your partner\'s size, age, and experience.'],
            ['title' => 'Humility & Growth', 'desc' => 'Leave ego off the mat; focus on steady improvement over shortcuts.'],
        ],
        'etiquette' => [
            'Arrive 10 minutes early; keep nails trimmed and remove all jewellery before stepping onto the mat.',
            'Bow when entering or leaving the training area and before/after partner drills.',
            'Address instructors respectfully and acknowledge corrections promptly.',
            'Never practise sparring or high-risk techniques unsupervised.',
        ],
    ];
}

function club_core_techniques_library(): array {
    return [
        'stances_footwork' => [
            'title' => 'Stances, Posture & Footwork (Placeholder)',
            'items' => [
                ['name' => 'Ready / Neutral Stance', 'en' => 'Balanced, shoulder-width posture with knees slightly flexed', 'grade' => 'Level 1'],
                ['name' => 'Guard / Fighting Stance', 'en' => 'Staggered stance with hands protecting the head and ribs', 'grade' => 'Level 1'],
                ['name' => 'Stepping & Pivoting', 'en' => 'Advancing, retreating, and angling without crossing the feet', 'grade' => 'Level 2'],
            ],
        ],
        'striking_defence' => [
            'title' => 'Primary Techniques & Defence (Placeholder)',
            'items' => [
                ['name' => 'Straight Lead & Rear Techniques', 'en' => 'Clean alignment, hip rotation, and prompt guard recovery', 'grade' => 'Level 1'],
                ['name' => 'Basic Parries & Blocks', 'en' => 'Redirecting incoming attacks while maintaining balance', 'grade' => 'Level 1'],
                ['name' => '2-to-3 Count Combinations', 'en' => 'Linking primary attacks with defensive exits', 'grade' => 'Level 2'],
            ],
        ],
        'partner_control' => [
            'title' => 'Partner Drills & Control (Placeholder)',
            'items' => [
                ['name' => 'Distance & Timing Drills', 'en' => 'Controlled partner exchanges at safe range', 'grade' => 'Level 2'],
                ['name' => 'Clinch / Balance Breaking', 'en' => 'Off-balancing and safe posture control', 'grade' => 'Level 3'],
                ['name' => 'Applied Self-Defence Releases', 'en' => 'Escaping common grabs and creating space safely', 'grade' => 'Level 4'],
            ],
        ],
    ];
}

function club_forms_library(): array {
    return [
        ['name' => 'Form / Pattern 1 (Foundation)', 'meaning' => 'Core stances and straight-line mechanics', 'grade' => 'Level 1', 'focus' => 'Posture, balance, and clean turns.'],
        ['name' => 'Form / Pattern 2 (Intermediate)', 'meaning' => 'Linking blocks, footwork, and counters', 'grade' => 'Level 2–3', 'focus' => 'Rhythm, breathing, and transitions.'],
        ['name' => 'Form / Pattern 3 (Senior)', 'meaning' => 'Advanced combinations and practical application', 'grade' => 'Level 4–5', 'focus' => 'Power generation, timing, and partner application.'],
    ];
}

function club_sparring_and_conditioning(): array {
    return [
        'progression' => [
            ['grade' => 'Level 1–2', 'rounds' => '2–3 × 1.5 min controlled drills', 'notes' => 'Focus on guard, footwork, and light controlled contact.'],
            ['grade' => 'Level 3–4', 'rounds' => '4–6 × 2 min rounds', 'notes' => 'Consistent combinations, defensive recovery, and stamina.'],
            ['grade' => 'Level 5 / Black Belt', 'rounds' => '8+ × 2 min rounds', 'notes' => 'Tactical adaptability, composure under fatigue, and coaching leadership.'],
        ],
        'conditioning' => 'Scale push-ups, core work, squats, and bag/pad rounds to each student\'s age and fitness baseline.',
    ];
}

function club_officiating_and_coaching(): array {
    return [
        'rules' => [
            ['call' => 'Clean Score / Point', 'desc' => 'Decisive, controlled technique landing cleanly on a legal target.'],
            ['call' => 'Caution / Warning', 'desc' => 'Minor rules infraction, stepping out of bounds, or excessive contact where prohibited.'],
            ['call' => 'Penalty / Disqualification', 'desc' => 'Repeated infractions, unsportsmanlike conduct, or illegal strikes.'],
        ],
        'coaching' => 'Senior students (Level 4+) assist with warm-ups, beginner mentoring, and class safety under the Head Instructor.',
    ];
}

function adaptive_descriptions_library(): array {
    static $cache = null;
    if ($cache !== null) return $cache;
    $path = __DIR__ . '/data/adaptive-descriptions.json';
    if (!is_file($path)) {
        return $cache = ['meta' => [], 'pathways' => []];
    }
    $decoded = json_decode((string)file_get_contents($path), true);
    return $cache = is_array($decoded) ? $decoded : ['meta' => [], 'pathways' => []];
}

function all_technique_names(): array {
    $names = [];
    foreach (grades() as $g) {
        foreach ($g['sections'] as $sec) {
            foreach ($sec['items'] as $item) {
                $names[] = $item['label'];
            }
        }
    }
    foreach (club_core_techniques_library() as $cat) {
        foreach ($cat['items'] as $item) {
            $names[] = $item['name'] . ' — ' . $item['en'];
        }
    }
    foreach (club_forms_library() as $form) {
        $names[] = $form['name'];
    }
    return array_values(array_unique($names));
}
