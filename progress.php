<?php
/**
 * progress.php — Progress Tracker Page
 * Content aligned to: CHAPTER_1-3.pdf
 * Research: Performance Evaluation of Integrated, Traditional, and
 * ESP32-Based Oscilloscope Setups — RTU Boni Campus
 */
$page_title = 'Progress';
$page_desc  = 'Detailed thesis progress timeline for the oscilloscope performance evaluation study at RTU.';
include 'topnav.php';

/* ── Timeline Phases (based on actual chapter content from PDF) ── */
$phases = [
  [
    'number'  => '01',
    'title'   => 'Proposal &amp; Title Defense',
    'date'    => 'September 2025',
    'status'  => 'done',
    'pct'     => 100,
    'desc'    => 'Thesis proposal submitted and defended before a panel of evaluators at the College of Engineering, RTU Boni Campus. Research title approved: "Performance Evaluation of Integrated, Traditional, and ESP32-Based Oscilloscope Setups in Compliance with ISO/IEC 17025 and ISO/IEC 61010 Standards."',
    'outputs' => ['Approved Proposal Document', 'Title Defense Certificate', 'Revised Research Framework'],
  ],
  [
    'number'  => '02',
    'title'   => 'Chapter 1 — Introduction',
    'date'    => 'October 2025',
    'status'  => 'revision',
    'pct'     => 80,
    'desc'    => 'Completed the introductory chapter covering the background of the study on oscilloscope types, statement of the problem, hypothesis (H₀ and H₁), IPO-based conceptual framework, scope and delimitations (March–June 2026), significance of the study, and definition of terms. Awaiting panel revisions.',
    'outputs' => ['Background of the Study', 'Statement of the Problem', 'Conceptual Framework (IPO Model)', 'Scope &amp; Delimitation', 'Definition of Terms'],
  ],
  [
    'number'  => '03',
    'title'   => 'Chapter 2 — Review of Related Literature',
    'date'    => 'November 2025',
    'status'  => 'revision',
    'pct'     => 80,
    'desc'    => 'Comprehensive review covering microcontroller-based oscilloscope architectures, performance benchmarking of low-cost vs. traditional oscilloscopes, ISO/IEC 17025 and IEC 61010 compliance, ADC calibration and signal conditioning, and educational/diagnostic use cases. Synthesis table completed. Revisions ongoing.',
    'outputs' => ['Literature Synthesis', 'Annotated Bibliography', 'Theoretical Framework', 'Research Gap Identification'],
  ],
  [
    'number'  => '04',
    'title'   => 'Chapter 3 — Methodology',
    'date'    => 'January – March 2026',
    'status'  => 'ongoing',
    'pct'     => 55,
    'desc'    => 'Experimental-comparative research method being applied. ESP32-based prototype is under construction using Arduino IDE with DMA-based data acquisition. GW INSTEK AFG-2225 function generator and test circuits are being configured. Purposive sampling (30 2nd-year ECE students + faculty) finalized. ISO/IEC 17025 calibration procedures and IEC 61010 safety layout being implemented.',
    'outputs' => ['ESP32 Prototype (In Progress)', 'Test Circuit Setup', 'Survey Questionnaire (ISO/IEC 25010)', 'Calibration Procedures Draft'],
  ],
  [
    'number'  => '05',
    'title'   => 'Chapter 4 — Results &amp; Discussion',
    'date'    => 'April – May 2026',
    'status'  => 'pending',
    'pct'     => 0,
    'desc'    => 'Pending data collection from laboratory testing of all three oscilloscope configurations under standardized signal conditions. Will present comparative results on measurement accuracy, response time, calibration stability, and safety compliance, supported by ANOVA or Kruskal–Wallis statistical analysis.',
    'outputs' => ['Comparative Performance Tables', 'Waveform Accuracy Data', 'Statistical Analysis Report', 'Survey Results Compilation'],
  ],
  [
    'number'  => '06',
    'title'   => 'Chapter 5 — Summary, Conclusions &amp; Recommendations',
    'date'    => 'May – June 2026',
    'status'  => 'pending',
    'pct'     => 0,
    'desc'    => 'Will synthesize all findings, draw conclusions on significant differences among oscilloscope setups, and provide evidence-based recommendations for educators, laboratory personnel, academic institutions, and instrumentation developers.',
    'outputs' => ['Executive Summary', 'Conclusions', 'Recommendations for Academic &amp; Lab Use', 'Reference Guide for Oscilloscope Selection'],
  ],
  [
    'number'  => '07',
    'title'   => 'Final Oral Defense',
    'date'    => 'July 2026',
    'status'  => 'pending',
    'pct'     => 0,
    'desc'    => 'Scheduled presentation of the completed thesis before the final evaluation panel at RTU College of Engineering. Includes submission of hard-bound copies, digital repository upload, and final panel-approved manuscript.',
    'outputs' => ['Final Bound Manuscript', 'Defense Presentation Deck', 'Panel-Approved Revisions'],
  ],
];

/* ── Overview Counts ── */
$done_count     = count(array_filter($phases, fn($p) => $p['status'] === 'done'));
$revision_count = count(array_filter($phases, fn($p) => $p['status'] === 'revision'));
$ongoing_count  = count(array_filter($phases, fn($p) => $p['status'] === 'ongoing'));
$pending_count  = count(array_filter($phases, fn($p) => $p['status'] === 'pending'));
$overall_pct    = round(array_sum(array_column($phases, 'pct')) / count($phases));

/* ── Status Label Map ── */
$status_labels = [
  'done'     => 'Completed',
  'revision' => 'Needs Revision',
  'ongoing'  => 'Ongoing',
  'pending'  => 'Pending',
];
?>

<!-- ====================== PROGRESS HERO ======================= -->
<section class="progress-hero" aria-labelledby="progressTitle">
  <div class="container">
    <span class="section-label">Research Timeline</span>
    <h1 class="section-title" id="progressTitle">Thesis Progress Tracker</h1>
    <p class="section-subtitle" style="margin:0 auto;">
      A milestone-by-milestone view of our oscilloscope evaluation research journey —
      from title defense through final oral defense at Rizal Technological University.
    </p>
  </div>
</section>

<!-- =================== OVERVIEW CARDS ========================= -->
<section class="section" style="padding-top:72px;padding-bottom:56px;" aria-label="Progress overview statistics">
  <div class="container">

    <div class="progress-overview fade-in" style="grid-template-columns:repeat(4,1fr);">
      <div class="overview-card">
        <div class="overview-number" style="color:#0e7a50;"><?php echo $done_count; ?></div>
        <div class="overview-label">Completed</div>
      </div>
      <div class="overview-card">
        <div class="overview-number" style="color:#b45309;"><?php echo $revision_count; ?></div>
        <div class="overview-label">Needs Revision</div>
      </div>
      <div class="overview-card">
        <div class="overview-number" style="color:var(--primary);"><?php echo $ongoing_count; ?></div>
        <div class="overview-label">Ongoing</div>
      </div>
      <div class="overview-card">
        <div class="overview-number" style="color:var(--text-muted);"><?php echo $pending_count; ?></div>
        <div class="overview-label">Upcoming</div>
      </div>
    </div>

    <!-- Overall Progress Bar -->
    <div class="fade-in" style="background:var(--white);border:1px solid var(--light-gray);border-radius:var(--radius-md);padding:28px 32px;box-shadow:var(--shadow-sm);">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
        <div>
          <h3 style="font-size:.95rem;font-weight:600;margin-bottom:2px;">Overall Research Completion</h3>
          <p style="font-size:.78rem;color:var(--text-muted);">Capstone 1 · Academic Year 2025–2026 · RTU Boni Campus</p>
        </div>
        <span style="font-family:'Playfair Display',serif;font-size:1.6rem;font-weight:700;color:var(--primary);"><?php echo $overall_pct; ?>%</span>
      </div>
      <div class="progress-bar-wrap" style="height:10px;">
        <div class="progress-bar-fill ongoing" data-width="<?php echo $overall_pct; ?>" style="width:0;"
             role="progressbar" aria-valuenow="<?php echo $overall_pct; ?>" aria-valuemin="0" aria-valuemax="100"></div>
      </div>
      <div style="display:flex;gap:24px;margin-top:14px;flex-wrap:wrap;">
        <span style="font-size:.78rem;color:#0e7a50;font-weight:600;">● Completed: <?php echo $done_count; ?></span>
        <span style="font-size:.78rem;color:#b45309;font-weight:600;">● Needs Revision: <?php echo $revision_count; ?></span>
        <span style="font-size:.78rem;color:var(--primary);font-weight:600;">● Ongoing: <?php echo $ongoing_count; ?></span>
        <span style="font-size:.78rem;color:var(--text-muted);font-weight:600;">● Pending: <?php echo $pending_count; ?></span>
      </div>
    </div>

  </div>
</section>

<!-- =================== TIMELINE ================================ -->
<section class="section" style="padding-top:0;" aria-label="Detailed timeline">
  <div class="container">
    <span class="section-label">Milestone Detail</span>
    <h2 class="section-title">Phase-by-Phase Breakdown</h2>

    <div class="timeline" role="list">
      <?php foreach ($phases as $i => $phase): ?>
      <div class="timeline-item" role="listitem">

        <!-- Timeline Dot -->
        <div class="timeline-dot <?php echo $phase['status']; ?>"
             aria-label="Phase <?php echo $i + 1; ?>: <?php echo $status_labels[$phase['status']]; ?>">
          <?php
            if ($phase['status'] === 'done')     echo '✓';
            elseif ($phase['status'] === 'revision') echo '!';
            elseif ($phase['status'] === 'ongoing') echo '▶';
            else echo '○';
          ?>
        </div>

        <div class="timeline-card">
          <div class="timeline-header">
            <div>
              <h3 class="timeline-title"><?php echo $phase['title']; ?></h3>
              <p class="timeline-date">
                <svg style="display:inline;width:13px;height:13px;stroke:var(--text-light);fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;vertical-align:middle;margin-right:4px;" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                <?php echo htmlspecialchars($phase['date']); ?>
              </p>
            </div>
            <span class="status-badge <?php echo $phase['status']; ?>">
              <?php echo $status_labels[$phase['status']]; ?>
            </span>
          </div>

          <p class="timeline-desc"><?php echo $phase['desc']; ?></p>

          <!-- Deliverables -->
          <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:18px;">
            <?php foreach ($phase['outputs'] as $output): ?>
            <span style="background:var(--off-white);border:1px solid var(--light-gray);border-radius:100px;padding:4px 14px;font-size:.78rem;color:var(--text-muted);font-weight:500;"><?php echo $output; ?></span>
            <?php endforeach; ?>
          </div>

          <!-- Progress Bar -->
          <div class="progress-bar-wrap">
            <div class="progress-bar-fill <?php echo $phase['status'] === 'revision' ? 'ongoing' : $phase['status']; ?>"
                 data-width="<?php echo $phase['pct']; ?>"
                 style="width:0;"
                 role="progressbar"
                 aria-valuenow="<?php echo $phase['pct']; ?>"
                 aria-valuemin="0"
                 aria-valuemax="100">
            </div>
          </div>
          <p class="progress-pct"><?php echo $phase['pct']; ?>% Complete</p>
        </div>

      </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<!-- =================== EVALUATION CRITERIA ==================== -->
<section style="background:var(--off-white);border-top:1px solid var(--light-gray);padding:80px 0;" aria-labelledby="criteriaTitle">
  <div class="container">
    <span class="section-label">ISO-Based Evaluation</span>
    <h2 class="section-title" id="criteriaTitle">Key Evaluation Criteria</h2>
    <p class="section-subtitle">All three oscilloscope configurations are assessed using these standardized metrics.</p>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:20px;" class="fade-in">
      <?php
      $criteria = [
        ['📐', 'Measurement Accuracy',    'Degree to which the displayed waveform matches the actual reference signal generated by the function generator.', 'ISO/IEC 17025'],
        ['⏱️', 'Response Time',           'Interval between signal input application and the appearance of the corresponding waveform on the oscilloscope display.', 'ISO/IEC 17025'],
        ['🔄', 'Calibration Reliability', 'Repeatability and traceability of measurements in accordance with documented calibration procedures.', 'ISO/IEC 17025'],
        ['🛡️', 'Safety Compliance',       'Equipment\'s ability to meet electrical safety requirements including protection from hazards.', 'ISO/IEC 61010'],
      ];
      foreach ($criteria as $c): ?>
      <div style="background:var(--white);border:1px solid var(--light-gray);border-radius:var(--radius-md);padding:24px 20px;box-shadow:var(--shadow-sm);">
        <div style="font-size:1.6rem;margin-bottom:12px;"><?php echo $c[0]; ?></div>
        <h3 style="font-size:.9rem;font-weight:700;margin-bottom:8px;"><?php echo htmlspecialchars($c[1]); ?></h3>
        <p style="font-size:.81rem;color:var(--text-muted);line-height:1.65;margin-bottom:12px;"><?php echo htmlspecialchars($c[2]); ?></p>
        <span style="font-size:.7rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--primary);background:var(--primary-light);padding:3px 10px;border-radius:100px;"><?php echo htmlspecialchars($c[3]); ?></span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<style>
/* Revision status dot */
.timeline-dot.revision {
  background: #b45309;
  box-shadow: 0 0 0 3px #fef3e2;
  color: #fff;
}
/* Revision badge */
.status-badge.revision {
  background: #fef3e2;
  color: #b45309;
}
/* 4-column overview on mobile */
@media(max-width:680px){
  .progress-overview[style*="repeat(4"] {
    grid-template-columns: repeat(2,1fr) !important;
  }
}
</style>

<?php include 'footer.php'; ?>
