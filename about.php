<?php
/**
 * about.php — About Us Page
 * Content aligned to: CHAPTER_1-3.pdf
 *
 * HOW TO ADD PHOTOS:
 * Place image files in images/team/ using these filenames:
 *   cyrel.jpg | andrea.jpg | rei.jpg | alex.jpg | grace.jpg | adviser.jpg
 * Recommended: square crop, 300×300 px minimum.
 * If a file is missing, the initials circle shows as fallback.
 */
$page_title = 'About Us';
$page_desc = 'Meet the five researchers behind the performance evaluation of oscilloscope setups in compliance with ISO/IEC 17025 and ISO/IEC 61010 standards.';
include 'topnav.php';

function has_photo(string $path): bool
{
  return file_exists($path);
}

/* ── Team Members (from PDF title page) ── */
$team = [
  [
    'initials' => 'AF',
    'name' => 'Alexandra E. Ferrer',
    'role' => 'Technical Writer',
    'desc' => 'Authors all thesis chapters, manages documentation, and ensures academic writing standards comply with RTU and engineering research guidelines.',
    'course' => 'BS Electronics Engineering, 4th Year',
    'photo' => 'images/team/alex.jpg',
  ],
  [
    'initials' => 'GG',
    'name' => 'Grace Angelie I. Gutierrez',
    'role' => 'Technical Writer',
    'desc' => 'Co-authors chapters and supports documentation, citation management, and literature synthesis for the review of related studies.',
    'course' => 'BS Electronics Engineering, 4th Year',
    'photo' => 'images/team/grace.jpg',
  ],
  [
    'initials' => 'CM',
    'name' => 'Cyrel Ann F. Mamba',
    'role' => 'Lead Researcher',
    'desc' => 'Oversees the overall research direction, coordinates team activities, and leads the experimental evaluation module development and data collection efforts.',
    'course' => 'BS Electronics Engineering, 4th Year',
    'photo' => 'images/team/cyrel.jpg',
  ],
  [
    'initials' => 'RR',
    'name' => 'Rei Porchei F. Rañeses',
    'role' => 'Data Analyst',
    'desc' => 'Leads statistical analysis using ANOVA and Kruskal–Wallis tests, interprets data, and visualizes comparative oscilloscope performance findings.',
    'course' => 'BS Electronics Engineering, 4th Year',
    'photo' => 'images/team/rei.png',
  ],
  [
    'initials' => 'AR',
    'name' => 'Andrea A. Richa',
    'role' => 'System Developer',
    'desc' => 'Responsible for the design and development of the ESP32-based oscilloscope prototype, including firmware in Arduino IDE and web-based dashboard.',
    'course' => 'BS Electronics Engineering, 4th Year',
    'photo' => 'images/team/andrea.jpg',
  ],
];

/* ── Adviser ── */
$adviser = [
  'initials' => 'WT',
  'name' => 'Dr. Wilfredo Timajo',
  'dept' => 'Thesis Adviser — Department of Electronics Engineering',
  'bio' => 'Dr. Timajo specializes in Electronics Engineering and provides expert methodological guidance throughout the research. With over 15 years of academic and research experience at Rizal Technological University, he ensures the academic integrity, ISO-standard compliance, and engineering validity of every phase of the study.',
  'photo' => 'images/team/adviser.jpg',
];
?>

<!-- ======================= ABOUT HERO ========================= -->
<section class="about-hero" aria-labelledby="aboutTitle">
    <div class="container">
        <span class="section-label">About the Team</span>
        <h1 class="section-title" id="aboutTitle">The Minds Behind the Research</h1>
        <p class="section-subtitle" style="margin:0 auto;">
            Five BS Electronics Engineering researchers from Rizal Technological University — Boni Campus,
            united by a commitment to rigorous, standards-based evaluation of oscilloscope technologies.
        </p>
    </div>
</section>

<!-- ======================= MISSION BOX ======================== -->
<section class="section" style="padding-top:72px;padding-bottom:72px;" aria-labelledby="missionTitle">
    <div class="container">
        <div class="mission-box fade-in">
            <div>
                <h2 id="missionTitle">Our Mission &amp; Purpose</h2>
                <p>
                    We aim to develop and validate an experimental evaluation module that compares the
                    performance of traditional, integrated, and ESP32-based oscilloscope setups using
                    ISO/IEC 17025 calibration criteria and ISO/IEC 61010 safety requirements.
                </p>
                <br>
                <p>
                    Our research provides data-driven insights to guide educators, students,
                    laboratory technicians, and academic institutions in selecting oscilloscope
                    setups that meet international measurement and safety standards — particularly
                    for educational and light industrial laboratory environments.
                </p>
            </div>
            <div class="mission-pillars" aria-label="Research pillars">
                <div class="pillar">
                    <div class="pillar-icon">📏</div>
                    <h4>Measurement Accuracy</h4>
                    <p>Waveform fidelity evaluated using ISO/IEC 17025 calibration traceability standards.</p>
                </div>
                <div class="pillar">
                    <div class="pillar-icon">🛡️</div>
                    <h4>Safety Compliance</h4>
                    <p>Hardware assessed against ISO/IEC 61010 electrical safety requirements.</p>
                </div>
                <div class="pillar">
                    <div class="pillar-icon">📊</div>
                    <h4>Comparative Rigor</h4>
                    <p>Statistical analysis via ANOVA and Kruskal–Wallis with Cronbach's Alpha for reliability.</p>
                </div>
                <div class="pillar">
                    <div class="pillar-icon">🎓</div>
                    <h4>Academic Impact</h4>
                    <p>Findings to guide curriculum, lab procurement, and instrumentation practices at RTU.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================== RESEARCH CONTEXT ======================== -->
<section class="section"
    style="padding-top:0;background:var(--off-white);border-top:1px solid var(--light-gray);border-bottom:1px solid var(--light-gray);"
    aria-labelledby="contextTitle">
    <div class="container">
        <span class="section-label">Study Overview</span>
        <h2 class="section-title" id="contextTitle">Research at a Glance</h2>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:28px;" class="context-grid fade-in">

            <!-- Hypothesis -->
            <div
                style="background:var(--white);border:1px solid var(--light-gray);border-radius:var(--radius-md);padding:28px 32px;box-shadow:var(--shadow-sm);">
                <h3 style="font-size:1rem;font-weight:700;margin-bottom:16px;">Hypothesis</h3>
                <div
                    style="margin-bottom:14px;padding:14px;background:var(--off-white);border-radius:var(--radius-sm);border-left:3px solid var(--primary);">
                    <p style="font-size:.82rem;font-weight:700;color:var(--primary);margin-bottom:4px;">H₀ — Null
                        Hypothesis</p>
                    <p style="font-size:.85rem;color:var(--text-muted);">There is <em>no</em> statistically significant
                        difference
                        among the three oscilloscope setups in terms of measurement accuracy, calibration reliability,
                        and safety
                        compliance.</p>
                </div>
                <div
                    style="padding:14px;background:var(--accent-light);border-radius:var(--radius-sm);border-left:3px solid var(--accent);">
                    <p style="font-size:.82rem;font-weight:700;color:var(--accent);margin-bottom:4px;">H₁ — Alternative
                        Hypothesis
                    </p>
                    <p style="font-size:.85rem;color:var(--text-muted);">There <em>is</em> a statistically significant
                        difference
                        among the oscilloscope setups based on the specified evaluation criteria.</p>
                </div>
            </div>

            <!-- Scope -->
            <div
                style="background:var(--white);border:1px solid var(--light-gray);border-radius:var(--radius-md);padding:28px 32px;box-shadow:var(--shadow-sm);">
                <h3 style="font-size:1rem;font-weight:700;margin-bottom:16px;">Scope &amp; Delimitation</h3>
                <?php
        $scope = [
          ['Study Site', 'RTU Boni Campus — Electronics Engineering Laboratory'],
          ['Respondents', '30 2nd-Year ECE Students + Selected Faculty Members'],
          ['Evaluation Criteria', 'Measurement Accuracy, Calibration Reliability, Safety'],
          ['Standards Applied', 'ISO/IEC 17025 · ISO/IEC 61010 · ISO/IEC 25010 (Survey)'],
          ['Timeline', 'March – June 2026'],
          ['Statistical Tests', 'ANOVA / Kruskal–Wallis + Cronbach\'s Alpha'],
        ];
        foreach ($scope as $s): ?>
                <div
                    style="display:flex;justify-content:space-between;gap:12px;padding:9px 0;border-bottom:1px solid var(--off-white);font-size:.84rem;">
                    <span style="color:var(--text-muted);flex-shrink:0;"><?php echo htmlspecialchars($s[0]); ?></span>
                    <span style="font-weight:500;text-align:right;"><?php echo htmlspecialchars($s[1]); ?></span>
                </div>
                <?php endforeach; ?>
            </div>

        </div><!-- /context-grid -->
    </div>
</section>

<!-- ===================== TEAM SECTION ========================= -->
<section class="section" style="padding-top:72px;" aria-labelledby="teamTitle">
    <div class="container">
        <span class="section-label">Meet the Researchers</span>
        <h2 class="section-title" id="teamTitle">Our Research Team</h2>
        <p class="section-subtitle">
            Listed alphabetically as presented in the thesis title page, each member contributes
            a specialized role across all phases of the study.
        </p>

        <div class="team-grid">
            <?php foreach ($team as $i => $member): ?>
            <article class="team-card fade-in" style="animation-delay:<?php echo $i * 0.08; ?>s;"
                aria-label="<?php echo htmlspecialchars($member['name']); ?>">
                <?php if (has_photo($member['photo'])): ?>
                <div class="team-avatar team-avatar--photo">
                    <img src="<?php echo htmlspecialchars($member['photo']); ?>"
                        alt="Photo of <?php echo htmlspecialchars($member['name']); ?>" loading="lazy" />
                </div>
                <?php else: ?>
                <div class="team-avatar team-avatar--initials" aria-hidden="true">
                    <?php echo htmlspecialchars($member['initials']); ?>
                </div>
                <?php endif; ?>

                <h3 class="team-name"><?php echo htmlspecialchars($member['name']); ?></h3>
                <p class="team-role"><?php echo htmlspecialchars($member['role']); ?></p>
                <p style="font-size:.86rem;color:var(--text-muted);line-height:1.65;margin-bottom:14px;">
                    <?php echo htmlspecialchars($member['desc']); ?>
                </p>
                <p class="team-course"><?php echo htmlspecialchars($member['course']); ?></p>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- =================== ADVISER SECTION ======================== -->
<section class="section" style="padding-top:0;padding-bottom:100px;" aria-labelledby="adviserTitle">
    <div class="container">
        <span class="section-label">Faculty Adviser</span>
        <h2 class="section-title" id="adviserTitle">Research Guidance</h2>

        <div class="adviser-card fade-in">

            <?php if (has_photo($adviser['photo'])): ?>
            <div class="adviser-avatar adviser-avatar--photo">
                <img src="<?php echo htmlspecialchars($adviser['photo']); ?>"
                    alt="Photo of <?php echo htmlspecialchars($adviser['name']); ?>" loading="lazy" />
            </div>
            <?php else: ?>
            <div class="adviser-avatar adviser-avatar--initials" aria-hidden="true">
                <?php echo htmlspecialchars($adviser['initials']); ?>
            </div>
            <?php endif; ?>

            <div>
                <h3 style="font-family:'Playfair Display',serif;font-size:1.5rem;margin-bottom:6px;">
                    <?php echo htmlspecialchars($adviser['name']); ?>
                </h3>
                <p
                    style="color:var(--primary);font-size:.85rem;font-weight:600;text-transform:uppercase;letter-spacing:.07em;margin-bottom:14px;">
                    <?php echo htmlspecialchars($adviser['dept']); ?>
                </p>
                <p style="color:var(--text-muted);font-size:.93rem;line-height:1.75;max-width:680px;">
                    <?php echo htmlspecialchars($adviser['bio']); ?>
                </p>
                <p style="font-size:.82rem;color:var(--text-light);margin-top:12px;">
                    Rizal Technological University — Boni Campus · College of Engineering
                </p>
            </div>

        </div>
    </div>
</section>

<style>
/* ── Team avatar: photo variant ── */
.team-avatar--photo {
    background: var(--light-gray);
    padding: 0;
    overflow: hidden;
    border: 3px solid var(--light-gray);
    box-shadow: none;
    transition: border-color var(--transition), box-shadow var(--transition);
}

.team-avatar--photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center top;
    border-radius: 50%;
    display: block;
    transition: transform var(--transition);
}

.team-card:hover .team-avatar--photo {
    border-color: var(--primary);
    box-shadow: 0 0 0 4px var(--primary-light);
}

.team-card:hover .team-avatar--photo img {
    transform: scale(1.06);
}

/* ── Adviser card ── */
.adviser-card {
    background: var(--white);
    border: 1px solid var(--light-gray);
    border-radius: var(--radius-lg);
    padding: 48px;
    box-shadow: var(--shadow-md);
    display: grid;
    grid-template-columns: auto 1fr;
    gap: 40px;
    align-items: center;
}

.adviser-avatar {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    flex-shrink: 0;
    overflow: hidden;
}

.adviser-avatar--photo {
    border: 4px solid var(--light-gray);
    box-shadow: var(--shadow-md);
    transition: border-color var(--transition), box-shadow var(--transition);
}

.adviser-avatar--photo:hover {
    border-color: var(--primary);
    box-shadow: 0 0 0 6px var(--primary-light), var(--shadow-md);
}

.adviser-avatar--photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center top;
    display: block;
    border-radius: 50%;
    transition: transform var(--transition);
}

.adviser-avatar--photo:hover img {
    transform: scale(1.05);
}

.adviser-avatar--initials {
    background: var(--primary-light);
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Playfair Display', serif;
    font-size: 2.2rem;
    color: var(--primary);
    font-weight: 700;
}

@media(max-width:680px) {
    .adviser-card {
        grid-template-columns: 1fr;
        text-align: center;
        padding: 32px 24px;
        gap: 24px;
    }

    .adviser-avatar {
        margin: 0 auto;
    }

    .context-grid {
        grid-template-columns: 1fr !important;
    }
}
</style>

<?php include 'footer.php'; ?>