<?php
/**
 * Judo Tora Ryu (柔道 虎流) Grading Syllabus — Data Model
 * Aligned with Kodokan Judo and Judo Australia (JA) national frameworks,
 * and cross-mapped for compatibility with state and university club standards.
 * Includes ordered Japanese recitation requirements (U13+), Advanced Grade
 * Kata distinction tracks (Kodomo-no-Kata, Nage-no-Kata, Katame-no-Kata, Ju-no-Kata),
 * complete Gokyo-no-Waza, Katame-Waza, Terminology, and Kodokan 67 Throw video markers.
 */
declare(strict_types=1);

/** The Three Core Judo Mottos */
function judo_mottos(): array {
    return [
        'seiryoku' => [
            'kanji' => '精力善用',
            'romaji' => "Seiryoku Zen'yō",
            'english' => 'Maximum Efficiency, Minimum Effort',
            'meaning' => 'The best use of physical and mental energy for a worthwhile purpose.',
            'author' => 'Jigoro Kano (Shihan, 1860–1938)',
        ],
        'jita' => [
            'kanji' => '自他共栄',
            'romaji' => 'Jita Kyōei',
            'english' => 'Mutual Welfare and Benefit',
            'meaning' => 'Cooperation, mutual respect, and working together to improve society.',
            'author' => 'Jigoro Kano (Shihan, 1860–1938)',
        ],
        'fukuda' => [
            'kanji' => '剛く 優しく 美しく',
            'romaji' => 'Tsuyoku, Yasashiku, Utsukushiku',
            'english' => 'Be Strong, Be Gentle, Be Beautiful',
            'meaning' => 'The timeless motto of martial and personal harmony in judo and life.',
            'author' => 'Keiko Fukuda (Shihan, 10th Dan US / 9th Dan Kodokan, 1913–2013)',
        ],
    ];
}

/** Complete Grade List */
function grades(): array {
    static $grades = null;
    if ($grades) return $grades;

    $grades = [
        'foundations' => [
            'slug' => 'foundations',
            'level' => 0,
            'name' => 'Foundations & Etiquette (6th Kyu / Rokkyu)',
            'japanese' => '六級 · 入門 · 礼法',
            'belt' => 'White Belt',
            'belt_color' => '#E8EEEC',
            'belt_text' => '#0D1E1C',
            'min_time' => 'Introductory',
            'points_required' => 0,
            'equivalency' => 'Equates to Judo Australia (JA) & Senior Club 6th Kyu / Introductory Standard',
            'advanced_criteria' => 'Kids / Juniors: Demonstrate Kodomo-no-Kata Prologue & Set 1 (Ukemi, Tai-sabaki, Ayumi-ashi) for Advanced Foundation recognition.',
            'purpose' => 'Dojo knowledge, breakfalls (ukemi), posture, mechanics of a throw, and core philosophy.',
            'intro' => 'Every judoka begins with fundamentals: safety on the tatami, dojo etiquette, breaking balance, and the three guiding maxims of Judo.',
            'sections' => [
                'principles' => [
                    'title' => 'Philosophy & Principles',
                    'intro' => 'The philosophical foundation upon which all technical judo is built.',
                    'items' => [
                        'f01' => ['label' => '精力善用 · Seiryoku Zen\'yo — Maximum efficiency, minimum effort', 'sub' => 'Explain the principle and demonstrate efficiency in technique.'],
                        'f02' => ['label' => '自他共栄 · Jita Kyōei — Mutual welfare and benefit', 'sub' => 'Understanding judo as a mutual learning partnership with Uke.'],
                        'f03' => ['label' => '剛く 優しく 美しく — Be strong, be gentle, be beautiful (Keiko Fukuda)', 'sub' => 'The balance of martial firmness, technical softness, and aesthetic grace.'],
                    ],
                ],
                'history' => [
                    'title' => 'History & Kodokan Knowledge',
                    'intro' => 'Fundamental history and terminology every judoka should know.',
                    'items' => [
                        'f04' => ['label' => 'Who founded Judo?', 'sub' => 'Jigoro Kano (1882) in Tokyo, Japan.'],
                        'f05' => ['label' => 'What was the first school and its meaning?', 'sub' => 'The Kodokan ("Place for studying the way").'],
                        'f06' => ['label' => 'The three mechanics of a throw', 'sub' => 'Kuzushi (break balance) → Tsukuri (fit in/position) → Kake (execute throw).'],
                    ],
                ],
                'ukemi' => [
                    'title' => 'Breakfalls (Ukemi) — The Lifeline of Judo',
                    'intro' => 'Absolute safety and mastery of taking falls on the mat without injury.',
                    'items' => [
                        'f07' => ['label' => 'Ushiro Ukemi — Back breakfall', 'sub' => 'Chin to chest, hands slap at 45 degrees, head never touches the tatami.'],
                        'f08' => ['label' => 'Yoko Ukemi — Side breakfall (Left & Right)', 'sub' => 'Leg positioning, arm slap timing, torso angle.'],
                        'f09' => ['label' => 'Mae Ukemi — Front breakfall', 'sub' => 'Forearms and palms absorb impact, head turned to side, toes grounded.'],
                        'f10' => ['label' => 'Mae Mawari Ukemi / Zenpo Kaiten — Rolling breakfall (Left & Right)', 'sub' => 'Smooth shoulder roll along the wheel of the body.'],
                    ],
                ],
                'movement' => [
                    'title' => 'Movement, Posture & Balance',
                    'intro' => 'Standing control, footwork, and directional unbalancing.',
                    'items' => [
                        'f11' => ['label' => 'Happo no Kuzushi — The Eight Points of Balance', 'sub' => 'Front, back, left, right, and four 45-degree diagonal angles.'],
                        'f12' => ['label' => 'Posture — Shizentai (Natural) & Jigotai (Defensive)', 'sub' => 'Balanced stance with relaxed shoulders and active core.'],
                        'f13' => ['label' => 'Footwork — Ayumi ashi, Tsugi ashi, Suri ashi', 'sub' => 'Normal walking, following foot, and gliding mat walking.'],
                        'f14' => ['label' => 'Tai Sabaki — Body movement and pivoting', 'sub' => '90°, 180°, and 360° rotational control with proper balance.'],
                    ],
                ],
                'etiquette' => [
                    'title' => 'Dojo Etiquette & Judogi Care',
                    'intro' => 'Proper respect and maintenance of personal gear.',
                    'items' => [
                        'f15' => ['label' => 'Reiho — Ritsu Rei (Standing bow) and Za Rei (Kneeling bow)', 'sub' => 'Correct angle, eye line, and respect for dojo, sensei, and partner.'],
                        'f16' => ['label' => 'Wearing, folding, and care of the Judogi', 'sub' => 'Cleanliness, left lapel over right, neat packing.'],
                        'f17' => ['label' => 'Tying the Obi (Belt)', 'sub' => 'Square knot with equal tail lengths.'],
                    ],
                ],
            ],
        ],

        '5th-kyu' => [
            'slug' => '5th-kyu',
            'level' => 1,
            'name' => '5th Kyu (Go-Kyu)',
            'japanese' => '五級 · 黄帯',
            'belt' => 'Yellow Belt',
            'belt_color' => '#E5A918',
            'belt_text' => '#1A180E',
            'min_time' => 'Minimum 3–6 months',
            'points_required' => 0,
            'equivalency' => 'Equates to Judo Australia (JA) & Senior Club 5th Kyu (Go-Kyu)',
            'previous_gokyo_plus' => 'Foundations (6th Kyu — Ukemi, Posture & Movement) plus Dai-Ikkyo (1st Gokyo Group)',
            'advanced_criteria' => 'Kids: Kodomo-no-Kata Sets 1–2 · Teens & Seniors: Nage-no-Kata Opening Reiho + 1st technique (Uki Otoshi) with unprompted Dai-Ikkyo recitation.',
            'purpose' => 'Foundations plus Dai-Ikkyo (1st Gokyo Group) throws in traditional sequence, first groundwork holds, and basic defense.',
            'intro' => 'The first colored rank. Emphasis is on clean unbalancing (kuzushi), reciting and performing Dai-Ikkyo in classical order, basic hold-downs, and dojo fundamentals.',
            'sections' => [
                'recitation' => [
                    'title' => 'Traditional Recitation & Advanced Track',
                    'intro' => 'When the assessor or panel calls "Now perform the required Go-Kyu", U13+ judoka recite each throw in Japanese and execute in exact traditional order without prompting.',
                    'items' => [
                        '5k:recite_order' => ['label' => 'Unprompted Sequential Recitation of Dai-Ikkyo (1st Group — 8 Throws)', 'sub' => 'U13, Teens & Adults: Recite Japanese name and perform each throw in order (1. De Ashi Harai → 8. Seoi Nage). Under-13 Kids: Assessor may call the throw and assist with left/right sides.'],
                        '5k:adv_kata' => ['label' => '[Advanced Grade Option] Kodomo-no-Kata (Kids Sets 1–2) or Intro Nage-no-Kata (U13+/Seniors)', 'sub' => 'Optional Advanced distinction track. If a student does not pass the Advanced component, they still receive Standard 5th Kyu with constructive examiner feedback.'],
                    ],
                ],
                'throws' => [
                    'title' => 'Throwing Techniques (Nage Waza — Dai Ikkyo)',
                    'intro' => 'Demonstrate correct unbalancing, entry, and controlled throwing with safe fall for Uke.',
                    'items' => [
                        '5k:de_ashi_harai' => ['label' => '1. De Ashi Harai — Advanced Foot Sweep', 'sub' => 'Ashi-waza · Catch the leading advancing foot at the moment of weight transfer.'],
                        '5k:hiza_guruma' => ['label' => '2. Hiza Guruma — Knee Wheel', 'sub' => 'Ashi-waza · Propping at the knee cap while wheeling Uke over.'],
                        '5k:sasae_tsurikomi_ashi' => ['label' => '3. Sasae Tsurikomi Ashi — Propping Drawing Ankle Throw', 'sub' => 'Ashi-waza · Block the ankle, pull and lift with tsurite and hikite.'],
                        '5k:uki_goshi' => ['label' => '4. Uki Goshi — Floating Hip', 'sub' => 'Koshi-waza · Half hip entry with arm around Uke\'s back, rapid twist.'],
                        '5k:osoto_gari' => ['label' => '5. O Soto Gari — Major Outer Reaping', 'sub' => 'Ashi-waza · Drive Uke onto their right heel, deep step, high reap.'],
                        '5k:o_goshi' => ['label' => '6. O Goshi — Major Hip Throw', 'sub' => 'Koshi-waza · Deep belt or back grip, bend knees below center of gravity, hoist.'],
                        '5k:ouchi_gari' => ['label' => '7. Ouchi Gari — Major Inner Reaping', 'sub' => 'Ashi-waza · Open Uke\'s legs, reap inner leg with hooked foot and chest drive.'],
                        '5k:seoi_nage' => ['label' => '8. Seoi Nage — Shoulder Throw', 'sub' => 'Te-waza · Morote or Ippon grip, deep low entry, pivot on balls of feet.'],
                    ],
                ],
                'groundwork' => [
                    'title' => 'Groundwork (Katame Waza)',
                    'intro' => 'Pins, escapes, and basic ground control.',
                    'items' => [
                        '5k:hold1' => ['label' => 'Two (2) Hold Downs (Osaekomi-waza)', 'sub' => 'e.g. Kesa-gatame and Yoko-shiho-gatame with proper chest-to-chest weight.'],
                        '5k:esc1' => ['label' => 'One (1) Escape from each of the two hold downs', 'sub' => 'Bridge, shrimp, creating space, and reclaiming guard.'],
                        '5k:pass1' => ['label' => 'One (1) Moving past the legs (Guard pass)', 'sub' => 'Under-hook or knee-cut passing drill.'],
                        '5k:turn1' => ['label' => 'One (1) Turnover against prone/turtle opponent', 'sub' => 'Half-Nelson, gut wrench, or lapel turnover.'],
                        '5k:lock1' => ['label' => 'One (1) Armlock (Kansetsu-waza)', 'sub' => 'e.g. Ude-hishigi-juji-gatame (Cross armlock). Safety tap protocol.'],
                        '5k:strangle1' => ['label' => 'One (1) Strangle (Shime-waza)', 'sub' => 'e.g. Okuri-eri-jime or Nami-juji-jime with controlled pressure.'],
                    ],
                ],
                'general' => [
                    'title' => 'Skills & General Knowledge',
                    'intro' => 'Attendance, hygiene, and terminology.',
                    'items' => [
                        '5k:ukemi' => ['label' => 'Ukemi Proficiency', 'sub' => 'Smooth rolling breakfall from standing and high side breakfalls.'],
                        '5k:belt' => ['label' => 'Belt Tying & Gi Presentation', 'sub' => 'Tying correctly under 20 seconds; immaculate judogi.'],
                        '5k:regular' => ['label' => 'Regular Dojo Training Attendance', 'sub' => 'Consistent mat hours recorded.'],
                        '5k:terms' => ['label' => 'Basic Japanese Terminology', 'sub' => 'Rei, Hajime, Matte, Ippon, Waza-ari, Osaekomi, Toketa.'],
                    ],
                ],
            ],
        ],

        '4th-kyu' => [
            'slug' => '4th-kyu',
            'level' => 2,
            'name' => '4th Kyu (Yon-Kyu)',
            'japanese' => '四級 · 橙帯',
            'belt' => 'Orange Belt',
            'belt_color' => '#E67E22',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Minimum 3–6 months after 5th Kyu',
            'points_required' => 0,
            'equivalency' => 'Equates to Judo Australia (JA) & Senior Club 4th Kyu (Yon-Kyu)',
            'previous_gokyo_plus' => 'Previous Belt Gokyu Plus — All 5th Kyu (Dai-Ikkyo) throws plus Dai-Nikyo (2nd Group)',
            'advanced_criteria' => 'Kids: Kodomo-no-Kata Sets 1–4 · Teens & Seniors: Nage-no-Kata 1st Set (Te-waza) preview as Tori.',
            'purpose' => 'Previous belt Gokyu (5th Kyu) plus Dai-Nikyo (2nd Group) throws in sequence, combinations, counters, and throw-to-groundwork transitions.',
            'intro' => 'Orange belt requires all previous belt Gokyu (5th Kyu · Dai-Ikkyo) plus Dai-Nikyo dynamic foot-sweeps, deep hip throws, and fluid linkups from standing attacks directly into ground control.',
            'sections' => [
                'recitation' => [
                    'title' => 'Traditional Recitation & Advanced Track',
                    'intro' => 'When asked to "Perform the required Yon-Kyu", U13+ judoka recite each throw in Japanese and execute in exact traditional order.',
                    'items' => [
                        '4k:recite_order' => ['label' => 'Unprompted Sequential Recitation of Dai-Nikyo (2nd Group — 8 Throws)', 'sub' => 'U13, Teens & Adults: Recite Japanese name and perform each throw in order (1. Ko Soto Gari → 8. Uchi Mata), plus recall of Dai-Ikkyo. Under-13 Kids: Prompted call permitted.'],
                        '4k:adv_kata' => ['label' => '[Advanced Grade Option] Kodomo-no-Kata (Kids Sets 1–4) or Nage-no-Kata Te-Waza Preview (U13+/Seniors)', 'sub' => 'Optional Advanced distinction track. Failure on the kata component still awards Standard 4th Kyu with examiner guidance.'],
                    ],
                ],
                'throws' => [
                    'title' => 'Throwing Techniques (Nage Waza — Previous Belt Gokyu Plus Dai-Nikyo)',
                    'intro' => 'Previous belt Gokyu (all 5th Kyu / Dai-Ikkyo throws) plus the eight 4th Kyu throws demonstrated with speed and control.',
                    'items' => [
                        '4k:prev_gokyo' => ['label' => 'Previous Belt Gokyu Plus — All 5th Kyu (Dai-Ikkyo) Throws', 'sub' => 'Maintain fluent demonstration of all 8 Dai-Ikkyo throws (De Ashi Harai through Seoi Nage) alongside Dai-Nikyo.'],
                        '4k:ko_soto_gari' => ['label' => '1. Ko Soto Gari — Minor Outer Reaping', 'sub' => 'Ashi-waza · Chop the heel from the outside while driving downward.'],
                        '4k:ko_uchi_gari' => ['label' => '2. Ko Uchi Gari — Minor Inner Reaping', 'sub' => 'Ashi-waza · Spoon the trailing heel from inside with foot arch.'],
                        '4k:koshi_guruma' => ['label' => '3. Koshi Guruma — Head / Loin Wheel', 'sub' => 'Koshi-waza · Arm around neck/shoulder, pivot hips through, wheel over hip.'],
                        '4k:tsurikomi_goshi' => ['label' => '4. Tsurikomi Goshi — Lifting Pulling Hip Throw', 'sub' => 'Koshi-waza · High lapel push-up, fishing-rod motion, hips under belt.'],
                        '4k:okuri_ashi_harai' => ['label' => '5. Okuri Ashi Harai — Following Foot / Sweeping Ankle Throw', 'sub' => 'Ashi-waza · Sweep both feet together sideways on lateral movement.'],
                        '4k:tai_otoshi' => ['label' => '6. Tai Otoshi — Body Drop', 'sub' => 'Te-waza · Hand throw with wide extended trip leg across Uke\'s shins.'],
                        '4k:harai_goshi' => ['label' => '7. Harai Goshi — Sweeping Hip Throw', 'sub' => 'Koshi-waza · Fit hip tight to Uke, sweep leg upward along outer thigh.'],
                        '4k:uchi_mata' => ['label' => '8. Uchi Mata — Inner Thigh Throw', 'sub' => 'Ashi-waza · Drive head and torso forward while reaping up inner thigh.'],
                    ],
                ],
                'groundwork' => [
                    'title' => 'Groundwork (Katame Waza)',
                    'intro' => 'Four pins, escapes, strangles, and throw-to-ground linkups.',
                    'items' => [
                        '4k:hold4' => ['label' => 'Four (4) Hold Downs (Osaekomi-waza)', 'sub' => 'e.g. Kesa-gatame, Kuzure-kesa, Yoko-shiho, Kami-shiho-gatame.'],
                        '4k:esc4' => ['label' => 'One (1) Escape from each of the four hold downs', 'sub' => 'Demonstrate correct timing and hip movement.'],
                        '4k:pass2' => ['label' => 'Two (2) Moving past the legs (Guard passes)', 'sub' => 'Torreando / bullfighter pass and double-under pass.'],
                        '4k:turn2' => ['label' => 'Two (2) Turnovers against turtle/prone opponent', 'sub' => 'Demonstrate two distinct entries.'],
                        '4k:trans2' => ['label' => 'Two (2) Transitions from throw directly to groundwork', 'sub' => 'One forward throw transition (e.g. Tai Otoshi → Kesa Gatame) and one rear throw transition (e.g. O Soto Gari → Kami Shiho).'],
                        '4k:locks2' => ['label' => 'Two (2) Armlocks (Kansetsu-waza)', 'sub' => 'e.g. Juji-gatame and Ude-garami.'],
                        '4k:strangles2' => ['label' => 'Two (2) Strangles (Shime-waza)', 'sub' => 'e.g. Hadaka-jime and Okuri-eri-jime.'],
                    ],
                ],
                'renraku_kaeshi' => [
                    'title' => 'Combinations & Counter Throws',
                    'intro' => 'Action-reaction combinations and tactical countering.',
                    'items' => [
                        '4k:combo1' => ['label' => 'One (1) Throw Combination (Renraku Waza)', 'sub' => 'e.g. Ouchi Gari into Tai Otoshi or O Soto Gari.'],
                        '4k:counter1' => ['label' => 'One (1) Throw Counter (Kaeshi Waza)', 'sub' => 'e.g. O Soto Gari countered with O Soto Gaeshi.'],
                    ],
                ],
                'rules' => [
                    'title' => 'Contest Rules & Knowledge',
                    'intro' => 'Score types, penalty awareness, and referee signals.',
                    'items' => [
                        '4k:rules' => ['label' => 'Contest Rules — Basic Understanding', 'sub' => 'Recognize scoring criteria (Ippon, Waza-ari, legacy Yuko/Koka) and penalties (Shido, Hansoku-make).'],
                        '4k:attendance' => ['label' => 'Regular Dojo Training & Etiquette', 'sub' => 'Active mat participation with good sportsmanship.'],
                    ],
                ],
            ],
        ],

        '3rd-kyu' => [
            'slug' => '3rd-kyu',
            'level' => 3,
            'name' => '3rd Kyu (San-Kyu)',
            'japanese' => '三級 · 緑帯',
            'belt' => 'Green Belt',
            'belt_color' => '#27AE60',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Min 6 months (Competition) / 9 months (Knowledge)',
            'points_required' => 30,
            'equivalency' => 'Equates to Judo Australia (JA) & Senior Club 3rd Kyu (San-Kyu)',
            'previous_gokyo_plus' => 'Previous Belt Gokyu Plus — All 5th & 4th Kyu (Dai-Ikkyo & Dai-Nikyo) throws plus Dai-Sankyo (3rd Group)',
            'advanced_criteria' => 'Kids: Full Kodomo-no-Kata (All 7 Sets) · Teens & Seniors: Nage-no-Kata 1st Set (Te-waza) + 2nd Set (Koshi-waza) or Katame-no-Kata Osaekomi Set.',
            'purpose' => 'Previous belt Gokyu (5th & 4th Kyu) plus Dai-Sankyo throws recited in order, Nage-no-Kata 1st set (Te-waza), right & left execution, pathway split.',
            'intro' => 'Green belt marks intermediate judo. Requires all previous belt Gokyu (5th & 4th Kyu) plus Dai-Sankyo. Judoka choose between Competition (min 6 months + 30 pts) or Knowledge (min 9 months) pathways and demonstrate formal Kata.',
            'sections' => [
                'recitation' => [
                    'title' => 'Traditional Recitation & Advanced Track',
                    'intro' => 'When asked to "Perform the required San-Kyu", U13+ judoka recite each throw in Japanese and execute in exact traditional order.',
                    'items' => [
                        '3k:recite_order' => ['label' => 'Unprompted Sequential Recitation of Dai-Sankyo (3rd Group — 8 Throws)', 'sub' => 'U13, Teens & Adults: Recite Japanese name and perform each throw in order (1. Ko Soto Gake → 8. Kata Guruma) on right and left sides.'],
                        '3k:adv_kata' => ['label' => '[Advanced Grade Option] Full Kodomo-no-Kata (Kids) or Katame-no-Kata Osaekomi Set (U13+/Seniors)', 'sub' => 'Optional Advanced distinction track beyond standard 1st set Nage-no-Kata.'],
                    ],
                ],
                'throws' => [
                    'title' => 'Throwing Techniques (Nage Waza — Previous Belt Gokyu Plus Dai-Sankyo)',
                    'intro' => 'Previous belt Gokyu (all 5th & 4th Kyu throws) plus Dai-Sankyo demonstrated on both right (migi) and left (hidari) sides with balance and speed.',
                    'items' => [
                        '3k:prev_gokyo' => ['label' => 'Previous Belt Gokyu Plus — All 5th & 4th Kyu (Dai-Ikkyo & Dai-Nikyo) Throws', 'sub' => 'Maintain fluent right & left execution of all 16 previous Gokyo throws alongside Dai-Sankyo.'],
                        '3k:ko_soto_gake' => ['label' => '1. Ko Soto Gake — Minor Outer Hook', 'sub' => 'Ashi-waza · Drive Uke straight back, hook calf and ankle.'],
                        '3k:tsuri_goshi' => ['label' => '2. Tsuri Goshi — Lifting Hip Throw', 'sub' => 'Koshi-waza · Grip back of belt, hoist Uke onto hip and rotate.'],
                        '3k:yoko_otoshi' => ['label' => '3. Yoko Otoshi — Side Drop', 'sub' => 'Yoko-sutemi-waza · Slide leg out sideways, drop weight to throw.'],
                        '3k:ashi_guruma' => ['label' => '4. Ashi Guruma — Leg Wheel', 'sub' => 'Ashi-waza · Extended trip across lower leg (not knee or ankle).'],
                        '3k:hane_goshi' => ['label' => '5. Hane Goshi — Spring Hip Throw', 'sub' => 'Koshi-waza · Fit hip, bend knee and spring upward against thigh and rib.'],
                        '3k:harai_tsurikomi_ashi' => ['label' => '6. Harai Tsurikomi Ashi — Sweeping Drawing Ankle Throw', 'sub' => 'Ashi-waza · Sweep ankle as Uke retreats.'],
                        '3k:tomoe_nage' => ['label' => '7. Tomoe Nage — Circular / Stomach Throw', 'sub' => 'Ma-sutemi-waza · Drop under Uke, place foot in lower abdomen, roll overhead.'],
                        '3k:kata_guruma' => ['label' => '8. Kata Guruma — Shoulder Wheel', 'sub' => 'Te-waza · Traditional squatting entry or contemporary drop entry.'],
                    ],
                ],
                'kata' => [
                    'title' => 'Nage-no-Kata (Forms of Throwing)',
                    'intro' => 'The formal demonstration of throwing principles.',
                    'items' => [
                        '3k:kata_te' => ['label' => '1st Set of Nage-no-Kata as Tori (Te-waza)', 'sub' => 'Uki Otoshi, Seoi Nage, Kata Guruma (Right & Left side with proper reiho).'],
                    ],
                ],
                'groundwork' => [
                    'title' => 'Groundwork (Katame Waza)',
                    'intro' => 'Six holds, escapes, turnovers, strangles, and armlocks.',
                    'items' => [
                        '3k:hold6' => ['label' => 'Six (6) Hold Downs (Osaekomi-waza) + 1 escape each', 'sub' => 'Add Tate-shiho-gatame and Kata-gatame to previous 4 holds.'],
                        '3k:legpass3' => ['label' => 'Three (3) Moving past the legs drills', 'sub' => 'Smooth pressure passing and foot sweeps against open guard.'],
                        '3k:turns3' => ['label' => 'Three (3) Turnovers against defensive opponent', 'sub' => 'Turnovers into distinct pins.'],
                        '3k:locks3' => ['label' => 'Three (3) Armlocks (Kansetsu-waza)', 'sub' => 'e.g. Juji-gatame, Ude-garami, Ude-gatame.'],
                        '3k:strangles3' => ['label' => 'Three (3) Strangles (Shime-waza)', 'sub' => 'e.g. Kata-ha-jime, Gyaku-juji-jime, Hadaka-jime.'],
                        '3k:trans3' => ['label' => 'Three (3) Throw to Groundwork Transitions', 'sub' => 'Forward and rear entries with instant pin or submission lock.'],
                    ],
                ],
                'combos' => [
                    'title' => 'Combinations & Counters (Both Sides)',
                    'intro' => 'Multi-technique attacks and defensive reactions.',
                    'items' => [
                        '3k:combos' => ['label' => 'Two (2) Throw Combinations (Renraku Waza)', 'sub' => 'Demonstrate fluid continuation without pause.'],
                        '3k:counters' => ['label' => 'Two (2) Throw Counters (Kaeshi Waza)', 'sub' => 'React and counter against common attacks.'],
                        '3k:bothsides' => ['label' => 'Right & Left Side Demonstration', 'sub' => 'Display technical proficiency throwing from both stances.'],
                    ],
                ],
            ],
        ],

        '2nd-kyu' => [
            'slug' => '2nd-kyu',
            'level' => 4,
            'name' => '2nd Kyu (Ni-Kyu)',
            'japanese' => '二級 · 青帯',
            'belt' => 'Blue Belt',
            'belt_color' => '#2980B9',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Min 6 months (Competition) / 9 months (Knowledge)',
            'points_required' => 50,
            'equivalency' => 'Equates to Judo Australia (JA) & Senior Club 2nd Kyu (Ni-Kyu)',
            'previous_gokyo_plus' => 'Previous Belt Gokyu Plus — All 5th, 4th & 3rd Kyu (Dai-Ikkyo to Dai-Sankyo) throws plus Dai-Yonkyo (4th Group)',
            'advanced_criteria' => 'Teens & Seniors: Katame-no-Kata Sets 1 & 2 (Osaekomi & Shime-waza) or Nage-no-Kata 3rd Set (Ashi-waza) early mastery.',
            'purpose' => 'Previous belt Gokyu (5th–3rd Kyu) plus Dai-Yonkyo throws recited in order, Nage-no-Kata 1st & 2nd sets (Te & Koshi waza), 8 hold downs, referee rules.',
            'intro' => 'Blue belt demands all previous belt Gokyu (5th, 4th & 3rd Kyu) plus Dai-Yonkyo sacrifice throws (sutemi-waza), unprompted recitation, and formal Koshi-waza kata as Tori.',
            'sections' => [
                'recitation' => [
                    'title' => 'Traditional Recitation & Advanced Track',
                    'intro' => 'When asked to "Perform the required Ni-Kyu", U13+ judoka recite each throw in Japanese and execute in exact traditional order.',
                    'items' => [
                        '2k:recite_order' => ['label' => 'Unprompted Sequential Recitation of Dai-Yonkyo (4th Group — 8 Throws)', 'sub' => 'U13, Teens & Adults: Recite Japanese name and perform each throw in order (1. Sumi Gaeshi → 8. Uki Otoshi) plus previous groups on command.'],
                        '2k:adv_kata' => ['label' => '[Advanced Grade Option] Katame-no-Kata Sets 1–2 or Nage-no-Kata Set 3 (Ashi-waza)', 'sub' => 'Optional Advanced distinction track. Standard 2nd Kyu is conferred if only standard requirements are met.'],
                    ],
                ],
                'throws' => [
                    'title' => 'Throwing Techniques (Nage Waza — Previous Belt Gokyu Plus Dai-Yonkyo)',
                    'intro' => 'Previous belt Gokyu (all 5th, 4th & 3rd Kyu throws) plus the Dai-Yonkyo eight throws.',
                    'items' => [
                        '2k:prev_gokyo' => ['label' => 'Previous Belt Gokyu Plus — All 5th, 4th & 3rd Kyu (Dai-Ikkyo to Dai-Sankyo) Throws', 'sub' => 'Demonstrate all 24 previous Gokyo throws cleanly on both sides alongside Dai-Yonkyo.'],
                        '2k:sumi_gaeshi' => ['label' => '1. Sumi Gaeshi — Corner Throw', 'sub' => 'Ma-sutemi-waza · Belt grip, sit underneath, lift with inner thigh hook to diagonal corner.'],
                        '2k:tani_otoshi' => ['label' => '2. Tani Otoshi — Valley Drop', 'sub' => 'Yoko-sutemi-waza · Counter or entry behind Uke\'s legs, slide leg out, drop to side.'],
                        '2k:hane_makikomi' => ['label' => '3. Hane Makikomi — Springing Outer Winding Throw', 'sub' => 'Yoko-sutemi-waza · Wrap Uke\'s arm, spring hip and commit entire body into rotation.'],
                        '2k:sukui_nage' => ['label' => '4. Sukui Nage — Scooping Throw', 'sub' => 'Te-waza · Scoop behind legs/thighs or contemporary legal variants.'],
                        '2k:utsuri_goshi' => ['label' => '5. Utsuri Goshi — Changing / Shifting Hip Throw', 'sub' => 'Koshi-waza · Counter against hip throw: hoist Uke, replace hips, throw forward.'],
                        '2k:o_guruma' => ['label' => '6. O Guruma — Major Wheel', 'sub' => 'Ashi-waza · Leg positioned across Uke\'s waist/upper thigh, whip upper body.'],
                        '2k:soto_makikomi' => ['label' => '7. Soto Makikomi — Outer Winding Throw', 'sub' => 'Yoko-sutemi-waza · Clamp arm under armpit, rotate and roll through across shoulders.'],
                        '2k:uki_otoshi' => ['label' => '8. Uki Otoshi — Floating Drop', 'sub' => 'Te-waza · Step back onto knee, two-hand pull unbalancing Uke forward into drop.'],
                    ],
                ],
                'kata' => [
                    'title' => 'Nage-no-Kata (Sets 1 & 2 as Tori)',
                    'intro' => 'Hand techniques and Hip techniques formal forms.',
                    'items' => [
                        '2k:kata_te_koshi' => ['label' => '1st & 2nd Sets of Nage-no-Kata as Tori', 'sub' => 'Te-waza (Uki Otoshi, Seoi Nage, Kata Guruma) & Koshi-waza (Uki Goshi, Harai Goshi, Tsurikomi Goshi) — both sides.'],
                    ],
                ],
                'groundwork' => [
                    'title' => 'Groundwork (Katame Waza)',
                    'intro' => 'Eight pins, escapes, turnovers, four armlocks, four strangles.',
                    'items' => [
                        '2k:hold8' => ['label' => 'Eight (8) Hold Downs (Osaekomi-waza) + 1 escape each', 'sub' => 'e.g. Include Kuzure-kami-shiho and Ushiro-kesa-gatame.'],
                        '2k:legpass4' => ['label' => 'Four (4) Moving past the legs drills', 'sub' => 'Comprehensive guard recovery and defense.'],
                        '2k:turns4' => ['label' => 'Four (4) Turnovers against defensive opponents', 'sub' => 'Sankaku turnover, rollover, and clock head controls.'],
                        '2k:locks4' => ['label' => 'Four (4) Armlocks (Kansetsu-waza)', 'sub' => 'e.g. Juji-gatame, Ude-garami, Ude-gatame, Hiza-gatame.'],
                        '2k:strangles4' => ['label' => 'Four (4) Strangles (Shime-waza)', 'sub' => 'e.g. Okuri-eri-jime, Kata-ha-jime, Sankaku-jime, Nami-juji-jime.'],
                        '2k:trans4' => ['label' => 'Four (4) Throw to Groundwork Transitions', 'sub' => 'Instantaneous follow-through on both front and rear attacks.'],
                    ],
                ],
                'tactics' => [
                    'title' => 'Combinations, Counters & Refereeing',
                    'intro' => 'Advanced contest tactics and referee rules.',
                    'items' => [
                        '2k:combos' => ['label' => 'Four (4) Throw Combinations (Renraku Waza)', 'sub' => 'Forward-to-rear and rear-to-forward linking sequences.'],
                        '2k:counters' => ['label' => 'Four (4) Throw Counters (Kaeshi Waza)', 'sub' => 'Timing counters against hip, leg, and sacrifice throws.'],
                        '2k:ref_rules' => ['label' => 'Basic Understanding of Referee Rules', 'sub' => 'Mat boundaries, golden score rules, non-combativity shido, illegal actions.'],
                    ],
                ],
            ],
        ],

        '1st-kyu' => [
            'slug' => '1st-kyu',
            'level' => 5,
            'name' => '1st Kyu (Ik-Kyu)',
            'japanese' => '一級 · 茶帯',
            'belt' => 'Brown Belt',
            'belt_color' => '#8E5836',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Min 6 months (Competition) / 9 months (Knowledge)',
            'points_required' => 100,
            'equivalency' => 'Equates to Judo Australia (JA) & Senior Club 1st Kyu (Ik-Kyu)',
            'previous_gokyo_plus' => 'Previous Belt Gokyu Plus — All 5th, 4th, 3rd & 2nd Kyu (Dai-Ikkyo to Dai-Yonkyo) throws plus Dai-Gokyo (5th Group)',
            'advanced_criteria' => 'Teens & Seniors: Complete all 5 sets of Nage-no-Kata or full Katame-no-Kata (15 techniques) for Advanced 1st Kyu distinction.',
            'purpose' => 'Previous belt Gokyu (5th–2nd Kyu) plus Dai-Gokyo throws recited in order, Nage-no-Kata sets 1–3 (Te, Koshi, Ashi), 10 hold downs, full contest refereeing.',
            'intro' => 'The highest Kyu grade. Brown belt requires all previous belt Gokyu (5th, 4th, 3rd & 2nd Kyu) plus Dai-Gokyo — completing the 40-throw Kodokan Gokyo syllabus alongside Nage-no-Kata.',
            'sections' => [
                'recitation' => [
                    'title' => 'Traditional Recitation & Advanced Track',
                    'intro' => 'When asked to "Perform the required Ik-Kyu", U13+ judoka recite each throw in Japanese and execute in exact traditional order.',
                    'items' => [
                        '1k:recite_order' => ['label' => 'Unprompted Sequential Recitation of Dai-Gokyo (5th Group — 8 Throws) & Previous Groups', 'sub' => 'U13, Teens & Adults: Recite Japanese name and perform each throw in order (1. O Soto Guruma → 8. Yoko Gake) plus any called group from Dai-Ikkyo to Dai-Yonkyo.'],
                        '1k:adv_kata' => ['label' => '[Advanced Grade Option] Full Nage-no-Kata (All 5 Sets) or Full Katame-no-Kata', 'sub' => 'Optional Advanced distinction track preparing the candidate directly for Shodan excellence.'],
                    ],
                ],
                'throws' => [
                    'title' => 'Throwing Techniques (Nage Waza — Previous Belt Gokyu Plus Dai-Gokyo)',
                    'intro' => 'Previous belt Gokyu (all 32 throws from 5th–2nd Kyu) plus the final eight throws of the Gokyo-no-Waza.',
                    'items' => [
                        '1k:prev_gokyo' => ['label' => 'Previous Belt Gokyu Plus — All 5th, 4th, 3rd & 2nd Kyu (Dai-Ikkyo to Dai-Yonkyo) Throws', 'sub' => 'Demonstrate all 32 previous Gokyo throws fluently on right & left sides alongside Dai-Gokyo.'],
                        '1k:osoto_guruma' => ['label' => '1. O Soto Guruma — Major Outer Wheel', 'sub' => 'Ashi-waza · Reaping leg hooks across both legs of Uke behind the knees.'],
                        '1k:uki_waza' => ['label' => '2. Uki Waza — Floating Throw', 'sub' => 'Yoko-sutemi-waza · Drop to side diagonally forward, pull Uke over floating foot.'],
                        '1k:yoko_wakare' => ['label' => '3. Yoko Wakare — Side Separation', 'sub' => 'Yoko-sutemi-waza · Slide body directly under Uke\'s feet, throw over chest.'],
                        '1k:yoko_guruma' => ['label' => '4. Yoko Guruma — Side Wheel', 'sub' => 'Yoko-sutemi-waza · Slide between Uke\'s legs sideways, circular wheel rotation.'],
                        '1k:ushiro_goshi' => ['label' => '5. Ushiro Goshi — Rear Hip Throw', 'sub' => 'Koshi-waza · Counter against hip throw: hoist Uke backwards from behind, plant and drop.'],
                        '1k:ura_nage' => ['label' => '6. Ura Nage — Rear Throw', 'sub' => 'Ma-sutemi-waza · Wrap Uke from side/rear, arch backwards, throw over shoulder.'],
                        '1k:sumi_otoshi' => ['label' => '7. Sumi Otoshi — Corner Drop', 'sub' => 'Te-waza · Unbalance to rear diagonal corner, hands drive Uke down without leg contact.'],
                        '1k:yoko_gake' => ['label' => '8. Yoko Gake — Side Hook', 'sub' => 'Yoko-sutemi-waza · Hook heel against instep, drop sideways to the mat.'],
                    ],
                ],
                'kata' => [
                    'title' => 'Nage-no-Kata (Sets 1, 2 & 3 as Tori)',
                    'intro' => 'Hand, Hip, and Foot/Leg techniques in classical kata.',
                    'items' => [
                        '1k:kata_1_2_3' => ['label' => '1st, 2nd & 3rd Sets of Nage-no-Kata as Tori', 'sub' => 'Te-waza (3), Koshi-waza (3), Ashi-waza (Okuri Ashi Harai, Sasae Tsurikomi Ashi, Uchi Mata) — flawlessly demonstrated right and left.'],
                    ],
                ],
                'groundwork' => [
                    'title' => 'Groundwork (Katame Waza)',
                    'intro' => 'Ten pins, five leg passes, five turnovers, five strangles, five armlocks.',
                    'items' => [
                        '1k:hold10' => ['label' => 'Ten (10) Hold Downs (Osaekomi-waza) + 1 escape each', 'sub' => 'All major Kodokan hold downs and variants.'],
                        '1k:pass5' => ['label' => 'Five (5) Moving past the legs drills', 'sub' => 'High speed, technical passing from standing, kneeling, and half-guard.'],
                        '1k:turns5' => ['label' => 'Five (5) Turnovers against prone/turtle opponent', 'sub' => 'Technical turnover mastery.'],
                        '1k:locks5' => ['label' => 'Five (5) Armlocks (Kansetsu-waza)', 'sub' => 'Including Waki-gatame, Hara-gatame, and Sankaku-gatame.'],
                        '1k:strangles5' => ['label' => 'Five (5) Strangles (Shime-waza)', 'sub' => 'Including Sankaku-jime, Koshi-jime, and Sode-guruma-jime.'],
                        '1k:trans5' => ['label' => 'Five (5) Throw to Groundwork Transitions', 'sub' => 'Seamless forward and rear entries with instant submission.'],
                    ],
                ],
                'tactics_ref' => [
                    'title' => 'Combinations, Counters & Officiating',
                    'intro' => 'Mastery of tactical judo and competition refereeing.',
                    'items' => [
                        '1k:combos6' => ['label' => 'Six (6) Throw Combinations (Renraku Waza)', 'sub' => 'Multi-angle technical combinations.'],
                        '1k:counters6' => ['label' => 'Six (6) Throw Counters (Kaeshi Waza)', 'sub' => 'Instinctive countering techniques.'],
                        '1k:referee' => ['label' => 'Understanding of Referee Rules & Hand Signals', 'sub' => 'Complete understanding of scoring, illegal grips, shido triggers, and penalties.'],
                    ],
                ],
            ],
        ],

        '1st-dan' => [
            'slug' => '1st-dan',
            'level' => 6,
            'name' => '1st Dan (Sho-Dan)',
            'japanese' => '初段 · 黒帯',
            'belt' => 'Black Belt',
            'belt_color' => '#1E272C',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Minimum 1 year as 1st Kyu',
            'points_required' => 100,
            'equivalency' => 'Equates to Judo Australia (JA) & Kodokan Shodan (1st Dan) Technical Standard',
            'advanced_criteria' => 'Demonstrate Katame-no-Kata or Ju-no-Kata in addition to full Nage-no-Kata, plus complete 40 Gokyo recitation in order without pause.',
            'purpose' => 'All 40 Gokyo throws recited in order, complete Nage-no-Kata (all 5 sets), referee paper, coaching qualification.',
            'intro' => 'The milestone of Shodan (Beginning Dan). A Black Belt has mastered all 40 Gokyo throws in sequence, complete Nage-no-Kata, competition refereeing, and teaching fundamentals.',
            'sections' => [
                'recitation' => [
                    'title' => 'Master Recitation & Advanced Track',
                    'intro' => 'Complete sequential mastery of the 40 Kodokan Gokyo throws in Japanese by group (Dai-Ikkyo through Dai-Gokyo).',
                    'items' => [
                        '1d:recite_all40' => ['label' => 'Unprompted Sequential Recitation & Demonstration of All 40 Gokyo Throws', 'sub' => 'Call and execute each throw across all 5 groups in canonical Kodokan order.'],
                        '1d:adv_kata' => ['label' => '[Advanced Grade Option] Secondary Kata Mastery (Katame-no-Kata or Ju-no-Kata)', 'sub' => 'Demonstrate a second formal Kodokan Kata alongside Nage-no-Kata for Advanced Shodan distinction.'],
                    ],
                ],
                'gokyo40' => [
                    'title' => 'Complete Gokyo-no-Waza (All 40 Throws)',
                    'intro' => 'Demonstrate proficiency in all 40 throws of the traditional Kodokan Gokyo.',
                    'items' => [
                        '1d:gokyo' => ['label' => 'All 40 Throws of Gokyo-no-Waza', 'sub' => 'Dai-Ikkyo (8), Dai-Nikyo (8), Dai-Sankyo (8), Dai-Yonkyo (8), Dai-Gokyo (8).'],
                        '1d:dynamics' => ['label' => 'Explain the dynamics of all 40 throws (Right & Left handed)', 'sub' => 'Breakdown of Kuzushi, Tsukuri, Kake, and biomechanics.'],
                    ],
                ],
                'kata' => [
                    'title' => 'Nage-no-Kata — All Five (5) Sets as Tori',
                    'intro' => 'Complete formal demonstration of the 15 techniques of Nage-no-Kata.',
                    'items' => [
                        '1d:kata_full' => ['label' => 'Complete Nage-no-Kata as Tori', 'sub' => 'Te-waza (3) · Koshi-waza (3) · Ashi-waza (3) · Ma-sutemi-waza (3) · Yoko-sutemi-waza (3). Both right and left sides with formal opening and closing reiho.'],
                    ],
                ],
                'groundwork' => [
                    'title' => 'Katame-Waza Mastery',
                    'intro' => 'Six hold downs, six strangles, six armlocks, plus turnovers and leg passes.',
                    'items' => [
                        '1d:katame' => ['label' => 'Six (6) Hold Downs, Six (6) Strangles, Six (6) Armlocks', 'sub' => 'Display effortless control, safety, and tap recognition.'],
                        '1d:ground_flow' => ['label' => 'Four (4) Turnovers and Four (4) Moving Past Legs', 'sub' => 'Smooth flow against resisting opponent.'],
                    ],
                ],
                'combos_counters' => [
                    'title' => 'Renraku Waza & Kaeshi Waza (8 Each)',
                    'intro' => 'Eight combinations and eight counters drawn from the Gokyo.',
                    'items' => [
                        '1d:renraku8' => ['label' => 'Eight (8) Renraku Waza (Combinations) from 1st Gokyo', 'sub' => 'Continuous attacking chains across multiple planes of movement.'],
                        '1d:kaeshi8' => ['label' => 'Eight (8) Kaeshi Waza (Counters) from 1st Gokyo', 'sub' => 'Immediate reversal of opponent\'s energy.'],
                    ],
                ],
                'shinmeisho' => [
                    'title' => 'Shinmeisho-no-Waza & Additional Techniques',
                    'intro' => 'Modern recognized and traditional non-Gokyo techniques.',
                    'items' => [
                        '1d:shinmeisho' => ['label' => 'Demonstrate Techniques from Shinmeisho-no-Waza', 'sub' => 'e.g. Morote Gari, Kuchiki Taoshi, Kibisu Gaeshi, Uchi Mata Sukashi, Ippon Seoi Nage, Sode Tsurikomi Goshi.'],
                        '1d:additional' => ['label' => 'Additional Unrecognized / Specialized Techniques', 'sub' => 'e.g. Seoi Otoshi, Yama Arashi, Ken Ken Uchi Mata, Hikkomi Gaeshi, Tawara Gaeshi.'],
                    ],
                ],
                'theory_coaching' => [
                    'title' => 'Refereeing, Coaching & Sporting Code',
                    'intro' => 'Official theoretical referee exam and coaching accreditation.',
                    'items' => [
                        '1d:referee_exam' => ['label' => 'Theoretical Refereeing Paper Completed & Passed', 'sub' => 'Written examination on IJF / JA contest rules.'],
                        '1d:coaching' => ['label' => 'Coaching Principles & Accreditation Completed', 'sub' => 'Demonstrate ability to explain and safely instruct techniques to students.'],
                        '1d:conduct' => ['label' => 'Judo Australia Sporting Code & Ethics Acknowledged', 'sub' => 'Exemplary dojo conduct, safety enforcement, and moral character.'],
                    ],
                ],
            ],
        ],
    ];

    return $grades;
}

function all_belt_ranks(): array {
    return [
        'white' => 'White Belt / Foundations (or Non-Judo Trainer)',
        '5th-kyu' => 'Yellow Belt (5th Kyu / Gokyū)',
        '4th-kyu' => 'Orange Belt (4th Kyu / Yonkyū)',
        '3rd-kyu' => 'Green Belt (3rd Kyu / Sankyū)',
        '2nd-kyu' => 'Blue Belt (2nd Kyu / Nikyū)',
        '1st-kyu' => 'Brown Belt (1st Kyu / Ikkyū)',
        '1st-dan' => 'Black Belt (1st Dan / Shodan)',
        '2nd-dan' => 'Black Belt (2nd Dan / Nidan)',
        '3rd-dan' => 'Black Belt (3rd Dan / Sandan)',
        '4th-dan' => 'Black Belt (4th Dan / Yondan)',
        '5th-dan' => 'Black Belt (5th Dan / Godan)',
        '6th-dan' => 'Red & White Belt (6th Dan / Rokudan)',
        '7th-dan' => 'Red & White Belt (7th Dan / Shichidan)',
        '8th-dan' => 'Red & White Belt (8th Dan / Hachidan)',
        '9th-dan' => 'Red Belt (9th Dan / Kudan)',
        '10th-dan' => 'Red Belt (10th Dan / Jūdan)',
    ];
}

function grade_get(string $slug): ?array {
    if ($slug === 'white') $slug = 'foundations';
    if (preg_match('/^(?:[2-9]|10)th-dan$|^(?:2nd|3rd)-dan$/', $slug)) $slug = '1st-dan';
    return grades()[$slug] ?? null;
}

/** Map a user's belt_rank to the target next grade slug and current grade slug */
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

/** Complete Kodokan Gokyo-no-Waza List (40 Throws) in Canonical 1-8 Order
 *  Each throw includes:
 *   - kodokan_id: Official KODOKAN x IJF Academy standalone YouTube clip ID
 *   - clip_start / clip_end: Approximate start/end seconds capturing 1–2 angles of the throw cleanly
 *   - vid_time / full_end: Timestamp & approx end in the 1h50m Kodokan 67 Throws video (RTPxyhdy4qs)
 */
function gokyo_no_waza(): array {
    return [
        'ikkyo' => [
            'name' => 'Dai-Ikkyo (1st Group)',
            'grade' => '5th Kyu (Yellow)',
            'grade_slug' => '5th-kyu',
            'throws' => [
                ['order' => 1, 'name' => 'De Ashi Harai', 'kanji' => '出足払', 'type' => 'Ashi-waza', 'trans' => 'Advanced Foot Sweep', 'vid_time' => '0:53:13', 'kodokan_id' => '4BUUvqxi_Kk', 'clip_start' => 5, 'clip_end' => 13],
                ['order' => 2, 'name' => 'Hiza Guruma', 'kanji' => '膝車', 'type' => 'Ashi-waza', 'trans' => 'Knee Wheel', 'vid_time' => '0:48:02', 'kodokan_id' => 'JPJx9-oAVns', 'clip_start' => 4, 'clip_end' => 14],
                ['order' => 3, 'name' => 'Sasae Tsurikomi Ashi', 'kanji' => '支釣込足', 'type' => 'Ashi-waza', 'trans' => 'Propping Drawing Ankle Throw', 'vid_time' => '0:49:16', 'kodokan_id' => '699i--pvYmE', 'clip_start' => 5, 'clip_end' => 14],
                ['order' => 4, 'name' => 'Uki Goshi', 'kanji' => '浮腰', 'type' => 'Koshi-waza', 'trans' => 'Floating Hip', 'vid_time' => '0:33:21', 'kodokan_id' => 'bPKwtB4lyOQ', 'clip_start' => 4, 'clip_end' => 16],
                ['order' => 5, 'name' => 'Osoto Gari', 'kanji' => '大外刈', 'type' => 'Ashi-waza', 'trans' => 'Major Outer Reaping', 'vid_time' => '1:01:21', 'kodokan_id' => 'c-A_nP7mKAc', 'clip_start' => 5, 'clip_end' => 16],
                ['order' => 6, 'name' => 'O Goshi', 'kanji' => '大腰', 'type' => 'Koshi-waza', 'trans' => 'Major Hip', 'vid_time' => '0:31:42', 'kodokan_id' => 'yhu1mfy2vJ4', 'clip_start' => 5, 'clip_end' => 16],
                ['order' => 7, 'name' => 'Ouchi Gari', 'kanji' => '大内刈', 'type' => 'Ashi-waza', 'trans' => 'Major Inner Reaping', 'vid_time' => '1:12:59', 'kodokan_id' => '0itJFhV9pDQ', 'clip_start' => 5, 'clip_end' => 19],
                ['order' => 8, 'name' => 'Seoi Nage', 'kanji' => '背負投', 'type' => 'Te-waza', 'trans' => 'Shoulder Throw (Morote/Ippon)', 'vid_time' => '0:02:49', 'kodokan_id' => 'zIq0xI0ogxk', 'clip_start' => 5, 'clip_end' => 15],
            ],
        ],
        'nikyo' => [
            'name' => 'Dai-Nikyo (2nd Group)',
            'grade' => '4th Kyu (Orange)',
            'grade_slug' => '4th-kyu',
            'throws' => [
                ['order' => 1, 'name' => 'Ko Soto Gari', 'kanji' => '小外刈', 'type' => 'Ashi-waza', 'trans' => 'Minor Outer Reaping', 'vid_time' => '0:57:46', 'kodokan_id' => 'jeQ541ScLB4', 'clip_start' => 5, 'clip_end' => 15],
                ['order' => 2, 'name' => 'Ko Uchi Gari', 'kanji' => '小内刈', 'type' => 'Ashi-waza', 'trans' => 'Minor Inner Reaping', 'vid_time' => '1:17:03', 'kodokan_id' => '3Jb3tZvr9Ng', 'clip_start' => 5, 'clip_end' => 17],
                ['order' => 3, 'name' => 'Koshi Guruma', 'kanji' => '腰車', 'type' => 'Koshi-waza', 'trans' => 'Loin Wheel', 'vid_time' => '0:39:13', 'kodokan_id' => 'SU7Id6uVJ44', 'clip_start' => 5, 'clip_end' => 15],
                ['order' => 4, 'name' => 'Tsurikomi Goshi', 'kanji' => '釣込腰', 'type' => 'Koshi-waza', 'trans' => 'Lifting Pulling Hip', 'vid_time' => '0:35:45', 'kodokan_id' => 'McfzA0yRVt4', 'clip_start' => 5, 'clip_end' => 17],
                ['order' => 5, 'name' => 'Okuri Ashi Harai', 'kanji' => '送足払', 'type' => 'Ashi-waza', 'trans' => 'Sweeping Ankle Throw', 'vid_time' => '0:55:14', 'kodokan_id' => 'nw1ZdRjrdRI', 'clip_start' => 5, 'clip_end' => 22],
                ['order' => 6, 'name' => 'Tai Otoshi', 'kanji' => '体落', 'type' => 'Te-waza', 'trans' => 'Body Drop', 'vid_time' => '0:07:53', 'kodokan_id' => '4x6S3Q-Ktv8', 'clip_start' => 5, 'clip_end' => 15],
                ['order' => 7, 'name' => 'Harai Goshi', 'kanji' => '払腰', 'type' => 'Koshi-waza', 'trans' => 'Sweeping Hip', 'vid_time' => '0:40:13', 'kodokan_id' => 'qTo8HlAAkOo', 'clip_start' => 5, 'clip_end' => 15],
                ['order' => 8, 'name' => 'Uchi Mata', 'kanji' => '内股', 'type' => 'Ashi-waza', 'trans' => 'Inner Thigh Throw', 'vid_time' => '1:09:38', 'kodokan_id' => 'iUpSu5J-bgw', 'clip_start' => 5, 'clip_end' => 15],
            ],
        ],
        'sankyo' => [
            'name' => 'Dai-Sankyo (3rd Group)',
            'grade' => '3rd Kyu (Green)',
            'grade_slug' => '3rd-kyu',
            'throws' => [
                ['order' => 1, 'name' => 'Ko Soto Gake', 'kanji' => '小外掛', 'type' => 'Ashi-waza', 'trans' => 'Minor Outer Hook', 'vid_time' => '0:58:58', 'kodokan_id' => '8b6kY4s4zH4', 'clip_start' => 5, 'clip_end' => 15],
                ['order' => 2, 'name' => 'Tsuri Goshi', 'kanji' => '釣腰', 'type' => 'Koshi-waza', 'trans' => 'Lifting Hip Throw', 'vid_time' => '0:34:43', 'kodokan_id' => '51Htlp7xEvE', 'clip_start' => 5, 'clip_end' => 16],
                ['order' => 3, 'name' => 'Yoko Otoshi', 'kanji' => '横落', 'type' => 'Yoko-sutemi', 'trans' => 'Side Drop', 'vid_time' => '1:31:45', 'kodokan_id' => 'MnNG67pF_a0', 'clip_start' => 5, 'clip_end' => 19],
                ['order' => 4, 'name' => 'Ashi Guruma', 'kanji' => '足車', 'type' => 'Ashi-waza', 'trans' => 'Leg Wheel', 'vid_time' => '1:08:22', 'kodokan_id' => 'ROeayhvom9U', 'clip_start' => 5, 'clip_end' => 15],
                ['order' => 5, 'name' => 'Hane Goshi', 'kanji' => '跳腰', 'type' => 'Koshi-waza', 'trans' => 'Spring Hip Throw', 'vid_time' => '0:42:00', 'kodokan_id' => 'M9_7De6A1kk', 'clip_start' => 5, 'clip_end' => 15],
                ['order' => 6, 'name' => 'Harai Tsurikomi Ashi', 'kanji' => '払釣込足', 'type' => 'Ashi-waza', 'trans' => 'Sweeping Drawing Ankle Throw', 'vid_time' => '0:51:11', 'kodokan_id' => 'gGPXvWL8VbE', 'clip_start' => 5, 'clip_end' => 15],
                ['order' => 7, 'name' => 'Tomoe Nage', 'kanji' => '巴投', 'type' => 'Ma-sutemi', 'trans' => 'Stomach / Circular Throw', 'vid_time' => '1:22:17', 'kodokan_id' => '880WbHvHv6A', 'clip_start' => 5, 'clip_end' => 15],
                ['order' => 8, 'name' => 'Kata Guruma', 'kanji' => '肩車', 'type' => 'Te-waza', 'trans' => 'Shoulder Wheel', 'vid_time' => '0:10:39', 'kodokan_id' => 'cnHRhSy8yi4', 'clip_start' => 5, 'clip_end' => 19],
            ],
        ],
        'yonkyo' => [
            'name' => 'Dai-Yonkyo (4th Group)',
            'grade' => '2nd Kyu (Blue)',
            'grade_slug' => '2nd-kyu',
            'throws' => [
                ['order' => 1, 'name' => 'Sumi Gaeshi', 'kanji' => '隅返', 'type' => 'Ma-sutemi', 'trans' => 'Corner Throw', 'vid_time' => '1:25:28', 'kodokan_id' => '5VhduA5xkbA', 'clip_start' => 5, 'clip_end' => 20],
                ['order' => 2, 'name' => 'Tani Otoshi', 'kanji' => '谷落', 'type' => 'Yoko-sutemi', 'trans' => 'Valley Drop', 'vid_time' => '1:32:43', 'kodokan_id' => '3b9Me3Fohpk', 'clip_start' => 5, 'clip_end' => 16],
                ['order' => 3, 'name' => 'Hane Makikomi', 'kanji' => '跳巻込', 'type' => 'Yoko-sutemi', 'trans' => 'Outer Winding Spring', 'vid_time' => '1:43:15', 'kodokan_id' => '6CRBGLGz9j8', 'clip_start' => 5, 'clip_end' => 19],
                ['order' => 4, 'name' => 'Sukui Nage', 'kanji' => '掬投', 'type' => 'Te-waza', 'trans' => 'Scooping Throw', 'vid_time' => '0:16:24', 'kodokan_id' => 'vU6aJ2kFxoI', 'clip_start' => 5, 'clip_end' => 17],
                ['order' => 5, 'name' => 'Utsuri Goshi', 'kanji' => '移腰', 'type' => 'Koshi-waza', 'trans' => 'Changing Hip Throw', 'vid_time' => '0:43:50', 'kodokan_id' => '4pQd_bEnlf0', 'clip_start' => 5, 'clip_end' => 15],
                ['order' => 6, 'name' => 'O Guruma', 'kanji' => '大車', 'type' => 'Ashi-waza', 'trans' => 'Major Wheel', 'vid_time' => '1:07:27', 'kodokan_id' => 'SnZciTAY9vc', 'clip_start' => 5, 'clip_end' => 15],
                ['order' => 7, 'name' => 'Soto Makikomi', 'kanji' => '外巻込', 'type' => 'Yoko-sutemi', 'trans' => 'Outer Winding', 'vid_time' => '1:39:34', 'kodokan_id' => 'bWG9O1BVKtQ', 'clip_start' => 5, 'clip_end' => 25],
                ['order' => 8, 'name' => 'Uki Otoshi', 'kanji' => '浮落', 'type' => 'Te-waza', 'trans' => 'Floating Drop', 'vid_time' => '0:12:52', 'kodokan_id' => '6H5tmncOY4Q', 'clip_start' => 5, 'clip_end' => 17],
            ],
        ],
        'gokyo' => [
            'name' => 'Dai-Gokyo (5th Group)',
            'grade' => '1st Kyu (Brown)',
            'grade_slug' => '1st-kyu',
            'throws' => [
                ['order' => 1, 'name' => 'Osoto Guruma', 'kanji' => '大外車', 'type' => 'Ashi-waza', 'trans' => 'Major Outer Wheel', 'vid_time' => '1:04:50', 'kodokan_id' => '92KbCm6pQeI', 'clip_start' => 5, 'clip_end' => 15],
                ['order' => 2, 'name' => 'Uki Waza', 'kanji' => '浮技', 'type' => 'Yoko-sutemi', 'trans' => 'Floating Throw', 'vid_time' => '1:29:55', 'kodokan_id' => 'weVOpJ63gII', 'clip_start' => 5, 'clip_end' => 18],
                ['order' => 3, 'name' => 'Yoko Wakare', 'kanji' => '横分', 'type' => 'Yoko-sutemi', 'trans' => 'Side Separation', 'vid_time' => '1:35:14', 'kodokan_id' => 'bp1tscHlePI', 'clip_start' => 5, 'clip_end' => 29],
                ['order' => 4, 'name' => 'Yoko Guruma', 'kanji' => '横車', 'type' => 'Yoko-sutemi', 'trans' => 'Side Wheel', 'vid_time' => '1:38:19', 'kodokan_id' => 'MehP6I5cY2c', 'clip_start' => 5, 'clip_end' => 24],
                ['order' => 5, 'name' => 'Ushiro Goshi', 'kanji' => '後腰', 'type' => 'Koshi-waza', 'trans' => 'Rear Hip Throw', 'vid_time' => '0:45:09', 'kodokan_id' => 'ORIYstuxYT8', 'clip_start' => 5, 'clip_end' => 15],
                ['order' => 6, 'name' => 'Ura Nage', 'kanji' => '裏投', 'type' => 'Ma-sutemi', 'trans' => 'Rear Throw', 'vid_time' => '1:24:11', 'kodokan_id' => 'Fgi9b8DJ5sQ', 'clip_start' => 5, 'clip_end' => 16],
                ['order' => 7, 'name' => 'Sumi Otoshi', 'kanji' => '隅落', 'type' => 'Te-waza', 'trans' => 'Corner Drop', 'vid_time' => '0:14:23', 'kodokan_id' => 'lLU9wv52ni0', 'clip_start' => 5, 'clip_end' => 15],
                ['order' => 8, 'name' => 'Yoko Gake', 'kanji' => '横掛', 'type' => 'Yoko-sutemi', 'trans' => 'Side Hook', 'vid_time' => '1:36:22', 'kodokan_id' => 'tP1Sj1uDfSo', 'clip_start' => 5, 'clip_end' => 20],
            ],
        ],
    ];
}

/** Official Kodokan Groundwork Library (Katame Waza) */
function katame_waza_library(): array {
    return [
        'osaekomi' => [
            'title' => 'Osaekomi Waza (Hold Down / Pinning Techniques)',
            'video_url' => 'https://youtu.be/-wWofHkMC7M',
            'techniques' => [
                ['name' => 'Kesa Gatame', 'kanji' => '袈裟固', 'trans' => 'Scarf Hold'],
                ['name' => 'Kuzure Kesa Gatame', 'kanji' => '崩袈裟固', 'trans' => 'Broken Scarf Hold'],
                ['name' => 'Yoko Shiho Gatame', 'kanji' => '横四方固', 'trans' => 'Side Four Quarters Hold'],
                ['name' => 'Kuzure Yoko Shiho Gatame', 'kanji' => '崩横四方固', 'trans' => 'Broken Side Four Quarters Hold'],
                ['name' => 'Kami Shiho Gatame', 'kanji' => '上四方固', 'trans' => 'Upper Four Quarters Hold'],
                ['name' => 'Kuzure Kami Shiho Gatame', 'kanji' => '崩上四方固', 'trans' => 'Broken Upper Four Quarters Hold'],
                ['name' => 'Ushiro Kesa Gatame', 'kanji' => '後袈裟固', 'trans' => 'Reverse Scarf Hold'],
                ['name' => 'Tate Shiho Gatame', 'kanji' => '縦四方固', 'trans' => 'Vertical Four Quarters Hold'],
                ['name' => 'Kuzure Tate Shiho Gatame', 'kanji' => '崩縦四方固', 'trans' => 'Broken Vertical Four Quarters Hold'],
                ['name' => 'Kata Gatame', 'kanji' => '肩固', 'trans' => 'Shoulder Hold'],
                ['name' => 'Makura Kesa Gatame', 'kanji' => '枕袈裟固', 'trans' => 'Pillow Scarf Hold'],
                ['name' => 'Mune Gatame', 'kanji' => '胸固', 'trans' => 'Chest Hold'],
                ['name' => 'Tate Sankaku Gatame', 'kanji' => '縦三角固', 'trans' => 'Vertical Triangle Hold'],
                ['name' => 'Kami Sankaku Gatame', 'kanji' => '上三角固', 'trans' => 'Upper Triangle Hold'],
                ['name' => 'Uki Gatame', 'kanji' => '浮固', 'trans' => 'Floating Hold'],
            ],
        ],
        'shime' => [
            'title' => 'Shime Waza (Strangle / Choking Techniques)',
            'video_url' => 'https://youtu.be/yvOMQl1Qmow',
            'techniques' => [
                ['name' => 'Nami Juji Jime', 'kanji' => '並十字絞', 'trans' => 'Normal Cross Lock (Gatame-no-Kata)'],
                ['name' => 'Gyaku Juji Jime', 'kanji' => '逆十字絞', 'trans' => 'Reverse Cross Lock (Gatame-no-Kata)'],
                ['name' => 'Kata Juji Jime', 'kanji' => '片十字絞', 'trans' => 'Half Cross Lock (Gatame-no-Kata)'],
                ['name' => 'Hadaka Jime', 'kanji' => '裸絞', 'trans' => 'Naked Strangle (Gatame-no-Kata)'],
                ['name' => 'Okuri Eri Jime', 'kanji' => '送襟絞', 'trans' => 'Sliding Lapel Lock (Gatame-no-Kata)'],
                ['name' => 'Kata Ha Jime', 'kanji' => '片羽絞', 'trans' => 'Single Wing Lock (Gatame-no-Kata)'],
                ['name' => 'Sankaku Jime', 'kanji' => '三角絞', 'trans' => 'Triangle Strangle (From Guard)'],
                ['name' => 'Yoko Sankaku Jime', 'kanji' => '横三角絞', 'trans' => 'Side Triangle Strangle (Turtle attack)'],
                ['name' => 'Ura Sankaku Jime', 'kanji' => '裏三角絞', 'trans' => 'Rear Triangle Strangle'],
                ['name' => 'Mae Hadaka Jime', 'kanji' => '前裸絞', 'trans' => 'Front Naked Strangle / Guillotine variant'],
                ['name' => 'Sode Guruma Jime', 'kanji' => '袖車絞', 'trans' => 'Sleeve Wheel / Ezekiel Strangle'],
                ['name' => 'Tsukkomi Jime', 'kanji' => '突込絞', 'trans' => 'Lapel Thrust Lock'],
                ['name' => 'Kata Te Jime', 'kanji' => '片手絞', 'trans' => 'One Hand Strangle'],
                ['name' => 'Ryo Te Jime', 'kanji' => '両手絞', 'trans' => 'Two Hand Strangle'],
                ['name' => 'Koshi Jime', 'kanji' => '腰絞', 'trans' => 'Hip Strangle (Clock choke entry)'],
            ],
        ],
        'kansetsu' => [
            'title' => 'Kansetsu Waza (Joint Lock / Armlock Techniques)',
            'video_url' => 'https://youtu.be/VHJ1M3htDnM',
            'techniques' => [
                ['name' => 'Ude Hishigi Juji Gatame', 'kanji' => '腕挫十字固', 'trans' => 'Cross Armlock (Gatame-no-Kata)'],
                ['name' => 'Ude Garami', 'kanji' => '腕緘', 'trans' => 'Entangled Armlock / Americana / Kimura (Gatame-no-Kata)'],
                ['name' => 'Ude Hishigi Ude Gatame', 'kanji' => '腕挫腕固', 'trans' => 'Straight Armlock (Gatame-no-Kata)'],
                ['name' => 'Ude Hishigi Hiza Gatame', 'kanji' => '腕挫膝固', 'trans' => 'Knee Armlock (Gatame-no-Kata)'],
                ['name' => 'Waki Gatame', 'kanji' => '脇固', 'trans' => 'Armpit Armlock (Applied standing/ground)'],
                ['name' => 'Ude Hishigi Hara Gatame', 'kanji' => '腕挫腹固', 'trans' => 'Stomach Armlock'],
                ['name' => 'Ude Hishigi Sankaku Gatame', 'kanji' => '腕挫三角固', 'trans' => 'Triangle Armlock'],
                ['name' => 'Kesa Garami', 'kanji' => '袈裟緘', 'trans' => 'Scarf Hold Armlock'],
                ['name' => 'Gyaku Juji Gatame', 'kanji' => '逆十字固', 'trans' => 'Reverse Cross Armlock'],
                ['name' => 'Ude Hishigi Ashi Gatame', 'kanji' => '腕挫脚固', 'trans' => 'Leg Armlock'],
                ['name' => 'Ude Hishigi Te Gatame', 'kanji' => '腕挫手固', 'trans' => 'Hand Armlock'],
                ['name' => 'Ohten Gatame', 'kanji' => '横転固', 'trans' => 'Rolling Armlock on Turtle'],
            ],
        ],
    ];
}

/** Documents Library */
function documents(): array {
    return [
        'syllabus' => [
            'title' => 'Club Kyu & Dan Grading Syllabus',
            'category' => 'Syllabus Equivalency',
            'pdf' => 'Dojo-Grading-Syllabus.pdf',
            'desc' => 'Complete Kyu & Dan grading syllabus cross-mapped with Senior Club (UWA), Judo Australia, IJF, and Kodokan requirements.',
        ],
        'code_of_conduct' => [
            'title' => 'Dojo & Club Code of Conduct',
            'category' => 'Dojo Governance',
            'pdf' => 'Dojo-Code-of-Conduct.pdf',
            'desc' => 'Safety, mutual respect, anti-harassment, and dojo standards of behaviour (derived from the UWA Judo Club Code of Conduct).',
        ],
        'user_guide' => [
            'title' => 'Portal User Guide (Judoka, Sensei & Admin)',
            'category' => 'User Guide',
            'pdf' => 'Judo-Club-Manager-User-Guide.pdf',
            'desc' => 'Complete guide to using the syllabus checklists, fight & training logs, grading slips, kiosk mode, Sensei portal, and club settings.',
        ],
        'grading_policy' => [
            'title' => 'Judo Australia National Grading Policy',
            'category' => 'National Guidelines',
            'url' => 'https://www.ausjudo.com.au/grading',
            'desc' => 'Official Australian governing policy on time-in-grade, age divisions, and tournament points.',
        ],
        'black_belt' => [
            'title' => 'How to Earn a Black Belt in Australian Judo',
            'category' => 'National Guidelines',
            'url' => 'https://www.ausjudo.com.au/grading',
            'desc' => 'Judo Australia National Grades Commission guide to earning Shodan and above.',
        ],
        'definitions' => [
            'title' => 'Kodokan Definitions of Judo Techniques',
            'category' => 'Official Kodokan',
            'url' => 'https://www.kodokanjudoinstitute.org/en/waza/',
            'desc' => 'Official Kodokan terminology and taxonomy for throwing and grappling techniques.',
        ],
        'names' => [
            'title' => 'Names of Judo Techniques & Classification',
            'category' => 'Reference',
            'url' => 'https://www.kodokanjudoinstitute.org/en/waza/',
            'desc' => 'Quick reference classifying Nage-waza (standing/sacrifice) and Katame-waza.',
        ],
        'wa_grading' => [
            'title' => 'Western Australia State Grading Information',
            'category' => 'State Commission',
            'url' => 'https://www.judowa.org.au/',
            'desc' => 'Judo WA state grading seminar schedules, examiner prerequisites, and paperwork.',
        ],
        'kata_tournaments' => [
            'title' => 'Conduct of Kata Tournaments & Scoring',
            'category' => 'Kata',
            'url' => 'https://www.ijf.org/kata',
            'desc' => 'Rules, scoring criteria, and major/minor error deductions for Nage-no-Kata and Katame-no-Kata.',
        ],
    ];
}

/** Complete Japanese Terminology Glossary */
function judo_terminology(): array {
    return [
        ['jp' => '礼', 'rom' => 'Rei', 'en' => 'Bow (Standing or Kneeling)'],
        ['jp' => '始め', 'rom' => 'Hajime', 'en' => 'Begin contest or drill'],
        ['jp' => '待て', 'rom' => 'Matte', 'en' => 'Stop / Pause action'],
        ['jp' => 'そのまま', 'rom' => 'Sono Mama', 'en' => 'Freeze / Do not move (groundwork)'],
        ['jp' => 'よし', 'rom' => 'Yoshi', 'en' => 'Continue action'],
        ['jp' => 'それまで', 'rom' => 'Sore Made', 'en' => 'End of contest or time'],
        ['jp' => '一本', 'rom' => 'Ippon', 'en' => 'Full point win (10 pts · immediate victory)'],
        ['jp' => '技あり', 'rom' => 'Waza-Ari', 'en' => 'Half point score (5 pts · two make Ippon)'],
        ['jp' => '有効', 'rom' => 'Yuko', 'en' => 'Legacy moderate score (3 pts in classical scoring)'],
        ['jp' => '効果', 'rom' => 'Koka', 'en' => 'Legacy minor score (1 pt in classical scoring)'],
        ['jp' => '指導', 'rom' => 'Shido', 'en' => 'Minor infringement penalty (1 pt to opponent in classical rules; 3 = Hansoku-make)'],
        ['jp' => '注意', 'rom' => 'Chui', 'en' => 'Legacy moderate penalty (3 pts / Yuko equivalent)'],
        ['jp' => '警告', 'rom' => 'Keikoku', 'en' => 'Legacy serious warning penalty (5 pts / Waza-ari equivalent)'],
        ['jp' => '反則負け', 'rom' => 'Hansoku-Make', 'en' => 'Disqualification (10 pts / Ippon equivalent)'],
        ['jp' => '判定', 'rom' => 'Hantei', 'en' => 'Referee & corner judges flag decision (1 pt)'],
        ['jp' => '抑え込み', 'rom' => 'Osaekomi', 'en' => 'Hold-down pin officially begun'],
        ['jp' => '解けた', 'rom' => 'Toketa', 'en' => 'Hold-down broken / escaped'],
        ['jp' => '取', 'rom' => 'Tori', 'en' => 'The person performing the technique'],
        ['jp' => '受', 'rom' => 'Uke', 'en' => 'The person receiving the technique'],
        ['jp' => '崩し', 'rom' => 'Kuzushi', 'en' => 'Unbalancing the opponent (1st phase of throw)'],
        ['jp' => '作り', 'rom' => 'Tsukuri', 'en' => 'Fitting into position (2nd phase of throw)'],
        ['jp' => '掛け', 'rom' => 'Kake', 'en' => 'Execution / completion of throw (3rd phase)'],
        ['jp' => '受身', 'rom' => 'Ukemi', 'en' => 'Breakfall / The art of safe falling'],
        ['jp' => '乱取', 'rom' => 'Randori', 'en' => 'Free practice / sparring'],
        ['jp' => '形', 'rom' => 'Kata', 'en' => 'Formal pre-arranged forms'],
        ['jp' => '打ち込み', 'rom' => 'Uchi-komi', 'en' => 'Repetitive technical entry drills without throwing'],
        ['jp' => '投げ込み', 'rom' => 'Nage-komi', 'en' => 'Repetitive throwing practice onto mats'],
        ['jp' => '道場', 'rom' => 'Dojo', 'en' => 'Place of the Way / Training hall'],
        ['jp' => '柔道着', 'rom' => 'Judogi', 'en' => 'Judo uniform (jacket, pants, belt)'],
        ['jp' => '帯', 'rom' => 'Obi', 'en' => 'Judo belt indicating rank'],
        ['jp' => '畳', 'rom' => 'Tatami', 'en' => 'Traditional straw or vinyl judo training mat'],
        ['jp' => '引き手', 'rom' => 'Hikite', 'en' => 'Pulling hand (usually gripping sleeve)'],
        ['jp' => '釣り手', 'rom' => 'Tsurite', 'en' => 'Lifting / fishing hand (gripping collar/lapel)'],
        ['jp' => '組手', 'rom' => 'Kumi-kata', 'en' => 'Gripping methods and engagements'],
        ['jp' => '八方の崩し', 'rom' => 'Happo-no-Kuzushi', 'en' => 'The Eight Directions of Unbalancing'],
        ['jp' => '体捌き', 'rom' => 'Tai-sabaki', 'en' => 'Body shifting / pivoting movement'],
        ['jp' => '自然体', 'rom' => 'Shizentai', 'en' => 'Natural standing posture'],
        ['jp' => '自護体', 'rom' => 'Jigotai', 'en' => 'Defensive posture (wide base, lowered hips)'],
        ['jp' => '右', 'rom' => 'Migi', 'en' => 'Right side'],
        ['jp' => '左', 'rom' => 'Hidari', 'en' => 'Left side'],
        ['jp' => '連絡技', 'rom' => 'Renraku-waza', 'en' => 'Combination techniques (chaining attacks)'],
        ['jp' => '返し技', 'rom' => 'Kaeshi-waza', 'en' => 'Counter-attack techniques'],
        ['jp' => '得意技', 'rom' => 'Tokui-waza', 'en' => 'Favorite / personal signature technique'],
        ['jp' => '投げ技', 'rom' => 'Nage-waza', 'en' => 'Throwing techniques (67 Kodokan throws)'],
        ['jp' => '固め技', 'rom' => 'Katame-waza', 'en' => 'Grappling techniques (pins, chokes, armlocks)'],
        ['jp' => '寝技', 'rom' => 'Ne-waza', 'en' => 'Ground fighting work'],
        ['jp' => '立ち技', 'rom' => 'Tachi-waza', 'en' => 'Standing techniques'],
        ['jp' => '段', 'rom' => 'Dan', 'en' => 'Black belt grade rank (1st Dan to 10th Dan)'],
        ['jp' => '級', 'rom' => 'Kyu', 'en' => 'Student belt rank below black belt (6th to 1st Kyu)'],
        ['jp' => '先生', 'rom' => 'Sensei', 'en' => 'Teacher / Instructor'],
        ['jp' => '先輩', 'rom' => 'Senpai', 'en' => 'Senior student / mentor'],
        ['jp' => '後輩', 'rom' => 'Kohai', 'en' => 'Junior student'],
    ];
}

/** Count total checklist items in a grade */
function grade_total_items(string $slug): int {
    $g = grade_get($slug);
    if (!$g) return 0;
    $count = 0;
    foreach ($g['sections'] as $sec) {
        $count += count($sec['items']);
    }
    return $count;
}

/** Calculate user completion percentage for a single grade (v of w requirements) */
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

/** Overall syllabus progress stats across all grades up to Shodan (x of y requirements) */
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
