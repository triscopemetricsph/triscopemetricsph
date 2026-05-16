<?php
/**
 * index.php — Home Page
 * Triscope Metrics PH — Thesis Progress Website
 * Content aligned to: "Performance Evaluation of Integrated, Traditional,
 * and ESP32-Based Oscilloscope Setups in Compliance with ISO/IEC 17025
 * and ISO/IEC 61010 Standards"
 */
$page_title = 'Home';
$page_desc = 'Performance Evaluation of Integrated, Traditional, and ESP32-Based Oscilloscope Setups in Compliance with ISO/IEC 17025 and ISO/IEC 61010 Standards — Rizal Technological University.';
include 'topnav.php';
?>

<!-- ======================= HERO SECTION ======================= -->
<section class="hero" aria-labelledby="heroTitle">
  <div class="container">
    <div class="hero-inner">

      <!-- Left: Copy -->
      <div class="hero-copy">
        <div class="hero-badge">
          <span class="hero-badge-dot" aria-hidden="true"></span>
          Capstone — Research in Progress
        </div>

        <h1 class="hero-title" id="heroTitle">
          Performance Evaluation of<br>
          <em>Integrated, Traditional &amp;<br>ESP32-Based</em><br>
          Oscilloscope Setups
        </h1>

        <p class="hero-sub">
          Evaluating measurement accuracy, calibration reliability, and safety compliance
          of three oscilloscope configurations in accordance with
          <strong>ISO/IEC&nbsp;17025</strong> and <strong>ISO/IEC&nbsp;61010</strong> standards
          at Rizal Technological University.
        </p>

        <div class="hero-actions">
          <a href="progress.php" class="btn btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
              stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M5 12h14M12 5l7 7-7 7" />
            </svg>
            View Progress
          </a>
          <a href="contact.php" class="btn btn-outline">Contact Us</a>
        </div>

        <!-- Stats Row -->
        <div class="hero-stats" role="list" aria-label="Key statistics">
          <div role="listitem">
            <div class="hero-stat-value">3</div>
            <div class="hero-stat-label">Oscilloscope Types</div>
          </div>
          <div role="listitem">
            <div class="hero-stat-value">5</div>
            <div class="hero-stat-label">Researchers</div>
          </div>
          <div role="listitem">
            <div class="hero-stat-value">2</div>
            <div class="hero-stat-label">ISO Standards</div>
          </div>
        </div>
      </div>

      <!-- Right: Research Phase Status Card -->
      <div class="hero-card" role="complementary" aria-label="Thesis phase overview">
        <img src="images/logo/triscopemetrics.png" alt="Triscope Metrics Logo" class="hero-logo"
          style="border-radius: 16px;"><br>
        <div class="hero-card-header">
          <div class="hero-card-icon">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <path d="M9 11l3 3L22 4" />
              <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
            </svg>
          </div>
          <div>
            <div class="hero-card-title">Research Phases</div>
            <div class="hero-card-sub">Academic Year 2025–2026</div>
          </div>
        </div>

        <div class="hero-card-phase">
          <span class="phase-label">Proposal &amp; Title Defense</span>
          <span class="phase-badge done">Completed</span>
        </div>
        <div class="hero-card-phase">
          <span class="phase-label">Chapter 1 — Introduction</span>
          <span class="phase-badge revision">Needs Revision</span>
        </div>
        <div class="hero-card-phase">
          <span class="phase-label">Chapter 2 — Review of Literature</span>
          <span class="phase-badge revision">Needs Revision</span>
        </div>
        <div class="hero-card-phase">
          <span class="phase-label">Chapter 3 — Methodology</span>
          <span class="phase-badge ongoing">Ongoing</span>
        </div>
        <div class="hero-card-phase">
          <span class="phase-label">Chapter 4 — Results &amp; Discussion</span>
          <span class="phase-badge pending">Pending</span>
        </div>
        <div class="hero-card-phase">
          <span class="phase-label">Chapter 5 — Conclusions</span>
          <span class="phase-badge pending">Pending</span>
        </div>
        <div class="hero-card-phase">
          <span class="phase-label">Final Oral Defense</span>
          <span class="phase-badge pending">Pending</span>
        </div>
      </div>

    </div><!-- /hero-inner -->
  </div>
</section>

<!-- ====================== INTRO STRIP ========================= -->
<div class="intro-strip" aria-label="Project summary">
  <div class="container">
    <div class="intro-strip-inner">
      <p>
        <strong>Thesis Title:</strong>
        Performance Evaluation of Integrated, Traditional, and ESP32-Based Oscilloscope Setups
        in Compliance with ISO/IEC 17025 and ISO/IEC 61010 Standards
      </p>
      <a href="about.php" class="btn btn-outline"
        style="border-color:rgba(255,255,255,.4);color:#fff;background:rgba(255,255,255,.1);white-space:nowrap;">
        Meet the Team
      </a>
    </div>
  </div>
</div>


<!-- ==================== ABOUT SNAPSHOT ======================== -->
<section class="section" aria-labelledby="aboutSnap">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:72px;align-items:center;" class="about-snap-grid">

      <!-- Left -->
      <div class="fade-in">
        <span class="section-label">Our Research</span>
        <h2 class="section-title" id="aboutSnap">Bridging Measurement<br>Science &amp; Safety Standards</h2>
        <p class="section-subtitle">
          This study develops and validates an experimental evaluation module that compares
          the performance of traditional, integrated, and ESP32-based oscilloscope setups
          under internationally recognized ISO standards.
        </p>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:36px;">
          <?php
          $features = [
            ['⚡', 'Measurement Accuracy', 'Waveform fidelity tested against ISO/IEC 17025 calibration requirements.'],
            ['📐', 'Calibration Reliability', 'Traceability and repeatability verified using a calibrated function generator.'],
            ['🛡️', 'Safety Compliance', 'Hardware evaluated against ISO/IEC 61010 electrical safety requirements.'],
            ['📊', 'Comparative Analysis', 'ANOVA / Kruskal–Wallis statistical treatment for significant difference testing.'],
          ];
          foreach ($features as $f): ?>
            <div
              style="background:var(--off-white);border:1px solid var(--light-gray);border-radius:var(--radius-md);padding:20px;">
              <div style="font-size:1.4rem;margin-bottom:8px;"><?php echo $f[0]; ?></div>
              <h4 style="font-size:.88rem;font-weight:600;margin-bottom:4px;">
                <?php echo htmlspecialchars($f[1]); ?>
              </h4>
              <p style="font-size:.8rem;color:var(--text-muted);"><?php echo htmlspecialchars($f[2]); ?></p>
            </div>
          <?php endforeach; ?>
        </div>

        <a href="about.php" class="btn btn-primary">Learn More About Us</a>
      </div>

      <!-- Right: Project Details -->
      <div class="fade-in" style="animation-delay:.15s;">
        <div
          style="background:var(--white);border:1px solid var(--light-gray);border-radius:var(--radius-lg);padding:40px;box-shadow:var(--shadow-md);">
          <h3 style="font-family:'Playfair Display',serif;font-size:1.3rem;margin-bottom:24px;">Project
            Details</h3>
          <?php
          $details = [
            ['Institution', 'Rizal Technological University — Boni Campus'],
            ['College', 'College of Engineering'],
            ['Program', 'BS Electronics Engineering'],
            ['Adviser', 'Dr. Wilfredo Timajo'],
            ['Academic Year', '2025 – 2026'],
            ['Research Type', 'Experimental-Comparative / Applied Research'],
            ['Respondents', '30 ECE Students + Selected Faculty'],
            ['Standards Used', 'ISO/IEC 17025 · ISO/IEC 61010'],
          ];
          foreach ($details as $d): ?>
            <div
              style="display:flex;justify-content:space-between;padding:11px 0;border-bottom:1px solid var(--off-white);font-size:.86rem;">
              <span
                style="color:var(--text-muted);flex-shrink:0;padding-right:12px;"><?php echo htmlspecialchars($d[0]); ?></span>
              <span style="font-weight:500;text-align:right;"><?php echo htmlspecialchars($d[1]); ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- =================== OSCILLOSCOPE TYPES ===================== -->
<section class="section"
  style="padding-top:0;background:var(--off-white);border-top:1px solid var(--light-gray);border-bottom:1px solid var(--light-gray);"
  aria-labelledby="scopeTitle">
  <div class="container">
    <span class="section-label">Subjects of Evaluation</span>
    <h2 class="section-title" id="scopeTitle">Three Oscilloscope Configurations</h2>
    <p class="section-subtitle">
      Each setup is tested under identical signal conditions generated by a calibrated
      GW INSTEK AFG-2225 function generator.
    </p>

    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:28px;" class="scope-grid">
      <?php
      $scopes = [
        [
          'icon' => '🖥️',
          'type' => 'Traditional',
          'model' => 'GW INSTEK GDS-1102B',
          'desc' => 'Standalone Digital Storage Oscilloscope. Serves as the laboratory benchmark for precision and reliability.',
          'color' => 'var(--primary)',
          'bg' => 'var(--primary-light)',
        ],
        [
          'icon' => '📟',
          'type' => 'Integrated',
          'model' => 'FNIRSI 1014D',
          'desc' => 'Oscilloscope with built-in function generator. Compact all-in-one unit evaluated for combined performance.',
          'color' => '#0e7a50',
          'bg' => '#e6faf2',
        ],
        [
          'icon' => '🔌',
          'type' => 'ESP32-Based',
          'model' => 'Custom Prototype',
          'desc' => 'Microcontroller-based oscilloscope built by the researchers using ESP32, DMA-based ADC, and a TFT/web dashboard.',
          'color' => '#b45309',
          'bg' => '#fff6e0',
        ],
      ];
      foreach ($scopes as $i => $s): ?>
        <div class="fade-in"
          style="animation-delay:<?php echo $i * 0.1; ?>s;background:var(--white);border:1px solid var(--light-gray);border-radius:var(--radius-lg);padding:32px 28px;box-shadow:var(--shadow-sm);text-align:center;">
          <div
            style="width:64px;height:64px;background:<?php echo $s['bg']; ?>;border-radius:var(--radius-md);display:flex;align-items:center;justify-content:center;font-size:1.8rem;margin:0 auto 20px;"
            aria-hidden="true"><?php echo $s['icon']; ?></div>
          <p
            style="font-size:.72rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:<?php echo $s['color']; ?>;margin-bottom:6px;">
            <?php echo htmlspecialchars($s['type']); ?>
          </p>
          <h3 style="font-size:1rem;font-weight:700;margin-bottom:8px;">
            <?php echo htmlspecialchars($s['model']); ?>
          </h3>
          <p style="font-size:.84rem;color:var(--text-muted);line-height:1.7;">
            <?php echo htmlspecialchars($s['desc']); ?>
          </p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================== IPO FRAMEWORK =========================== -->
<section class="section" aria-labelledby="ipoTitle">
  <div class="container">
    <span class="section-label">Conceptual Framework</span>
    <h2 class="section-title" id="ipoTitle">Input–Process–Output Model</h2>
    <p class="section-subtitle">
      The study uses an IPO model aligned with ISO/IEC 17025 and ISO/IEC 61010
      to structure the evaluation process.
    </p>

    <div style="display:grid;grid-template-columns:1fr auto 1fr auto 1fr;gap:0;align-items:start;"
      class="ipo-grid fade-in">

      <!-- INPUT -->
      <div
        style="background:var(--primary-light);border:1px solid rgba(26,86,219,.15);border-radius:var(--radius-md);padding:28px 24px;">
        <p
          style="font-size:.7rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:var(--primary);margin-bottom:16px;">
          INPUT</p>
        <?php $inputs = [
          'Oscilloscope Setups (Traditional, Integrated, ESP32-Based)',
          'Function Generator &amp; Test Circuits',
          'ISO/IEC 17025 Standards',
          'ISO/IEC 61010 Standards',
        ];
        foreach ($inputs as $item): ?>
          <div style="display:flex;gap:10px;align-items:flex-start;margin-bottom:12px;font-size:.84rem;">
            <span style="color:var(--primary);font-weight:700;flex-shrink:0;">→</span>
            <span><?php echo $item; ?></span>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Arrow -->
      <div style="display:flex;align-items:center;justify-content:center;padding:0 12px;padding-top:40px;">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2.5"
          stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M5 12h14M12 5l7 7-7 7" />
        </svg>
      </div>

      <!-- PROCESS -->
      <div
        style="background:var(--off-white);border:1px solid var(--light-gray);border-radius:var(--radius-md);padding:28px 24px;">
        <p
          style="font-size:.7rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:var(--text-muted);margin-bottom:16px;">
          PROCESS</p>
        <?php $processes = [
          'Development of Experimental Evaluation Module',
          'Application of ISO/IEC 17025 (Measurement Accuracy &amp; Calibration)',
          'Application of ISO/IEC 61010 (Safety Requirements)',
          'Performance Testing &amp; User Evaluation',
        ];
        foreach ($processes as $item): ?>
          <div style="display:flex;gap:10px;align-items:flex-start;margin-bottom:12px;font-size:.84rem;">
            <span style="color:var(--text-muted);font-weight:700;flex-shrink:0;">⚙</span>
            <span><?php echo $item; ?></span>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Arrow -->
      <div style="display:flex;align-items:center;justify-content:center;padding:0 12px;padding-top:40px;">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2.5"
          stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M5 12h14M12 5l7 7-7 7" />
        </svg>
      </div>

      <!-- OUTPUT -->
      <div style="background:#e6faf2;border:1px solid #c8f0df;border-radius:var(--radius-md);padding:28px 24px;">
        <p
          style="font-size:.7rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#0e7a50;margin-bottom:16px;">
          OUTPUT</p>
        <?php $outputs = [
          'Validated Experimental Evaluation Module',
          'Comparative Performance Results (Accuracy, Calibration, Safety)',
          'User Feedback from Survey Responses',
          'Summary of Recommendations &amp; Reference Guide',
        ];
        foreach ($outputs as $item): ?>
          <div style="display:flex;gap:10px;align-items:flex-start;margin-bottom:12px;font-size:.84rem;">
            <span style="color:#0e7a50;font-weight:700;flex-shrink:0;">✓</span>
            <span><?php echo $item; ?></span>
          </div>
        <?php endforeach; ?>
      </div>

    </div><!-- /ipo-grid -->
  </div>
</section>

<!-- =================== CALL TO ACTION ========================= -->
<section style="background:var(--primary);padding:80px 0;" aria-labelledby="ctaTitle">
  <div class="container" style="text-align:center;">
    <h2 id="ctaTitle"
      style="font-family:'Playfair Display',serif;font-size:clamp(1.8rem,4vw,2.6rem);color:#fff;margin-bottom:16px;">
      Follow Our Research Journey
    </h2>
    <p style="color:rgba(255,255,255,.75);font-size:1rem;max-width:540px;margin:0 auto 36px;">
      Track each milestone from proposal to final defense, explore our gallery of activities,
      or reach out with questions and collaboration opportunities.
    </p>
    <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;">
      <a href="progress.php" class="btn" style="background:#fff;color:var(--primary);border-color:#fff;">
        View Full Timeline
      </a>
      <a href="contact.php" class="btn" style="background:transparent;color:#fff;border-color:rgba(255,255,255,.45);">
        Send a Message
      </a>
    </div>
  </div>
</section>

<style>
  /* Status badge — revision variant */
  .phase-badge.revision {
    background: #fef3e2;
    color: #b45309;
  }

  @media(max-width:900px) {
    .scope-grid {
      grid-template-columns: 1fr 1fr !important;
    }

    .ipo-grid {
      grid-template-columns: 1fr !important;
    }

    .ipo-grid>div[style*="padding:0 12px"] {
      display: none !important;
    }
  }

  @media(max-width:680px) {
    .about-snap-grid {
      grid-template-columns: 1fr !important;
      gap: 40px !important;
    }

    .scope-grid {
      grid-template-columns: 1fr !important;
    }
  }
</style>

<?php include 'footer.php'; ?>