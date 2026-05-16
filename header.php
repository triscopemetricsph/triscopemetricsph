<?php
/**
 * header.php — Reusable Page Hero Banner Component
 * ====================================================
 * Displays a professional section header beneath the top nav,
 * with page title, subtitle, breadcrumb trail, and an optional
 * accent badge. Each page sets variables before including this file.
 *
 * USAGE (place AFTER topnav.php, BEFORE page content):
 * -------------------------------------------------------
 *   <?php
 *     $header_label      = 'Our Research';          // small eyebrow label (optional)
 *     $header_title      = 'About the Team';        // main H1 — required
 *     $header_subtitle   = 'Meet the researchers…'; // subheading (optional)
 *     $header_breadcrumb = [                         // breadcrumb trail (optional)
 *       ['label' => 'Home',     'url' => 'index.php'],
 *       ['label' => 'About Us', 'url' => ''],        // empty url = current page
 *     ];
 *     $header_badge      = 'Academic Year 2024–2025'; // right-side pill (optional)
 *     $header_accent     = 'blue';                  // 'blue' (default) | 'red' | 'gray'
 *     include 'header.php';
 *   ?>
 * -------------------------------------------------------
 *
 * ALL variables are optional — safe to include with nothing preset.
 */

/* ── Defaults ── */
$header_label      = $header_label      ?? '';
$header_title      = $header_title      ?? 'ThesisHub';
$header_subtitle   = $header_subtitle   ?? '';
$header_breadcrumb = $header_breadcrumb ?? [];
$header_badge      = $header_badge      ?? '';
$header_accent     = $header_accent     ?? 'blue';   // 'blue' | 'red' | 'gray'

/* ── Accent colour map ── */
$accent_map = [
    'blue' => [
        'bg'     => 'linear-gradient(135deg, #eef4ff 0%, #f5f8ff 55%, #ffffff 100%)',
        'orb1'   => 'rgba(26,86,219,.08)',
        'orb2'   => 'rgba(26,86,219,.04)',
        'label'  => 'var(--primary)',
        'border' => 'rgba(26,86,219,.14)',
    ],
    'red'  => [
        'bg'     => 'linear-gradient(135deg, #fff2f2 0%, #fff7f7 55%, #ffffff 100%)',
        'orb1'   => 'rgba(192,57,43,.07)',
        'orb2'   => 'rgba(192,57,43,.04)',
        'label'  => 'var(--accent)',
        'border' => 'rgba(192,57,43,.14)',
    ],
    'gray' => [
        'bg'     => 'linear-gradient(135deg, #f2f3f7 0%, #f7f8fc 55%, #ffffff 100%)',
        'orb1'   => 'rgba(26,30,50,.06)',
        'orb2'   => 'rgba(26,30,50,.03)',
        'label'  => 'var(--text-muted)',
        'border' => 'rgba(26,30,50,.10)',
    ],
];

$accent = $accent_map[$header_accent] ?? $accent_map['blue'];

/* ── Build breadcrumb HTML ── */
$bc_html = '';
if (!empty($header_breadcrumb)) {
    $bc_parts = [];
    foreach ($header_breadcrumb as $idx => $crumb) {
        $label = htmlspecialchars($crumb['label'] ?? '');
        $url   = htmlspecialchars($crumb['url']   ?? '');
        $last  = ($idx === count($header_breadcrumb) - 1);

        if (!$last && $url) {
            $bc_parts[] = '<a href="' . $url . '" class="bc-link">' . $label . '</a>';
        } else {
            $bc_parts[] = '<span class="bc-current" aria-current="page">' . $label . '</span>';
        }
    }
    $bc_html = implode(
        '<span class="bc-sep" aria-hidden="true">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2.5"
                 stroke-linecap="round" stroke-linejoin="round">
              <polyline points="9 18 15 12 9 6"/>
            </svg>
        </span>',
        $bc_parts
    );
}
?>

<!-- ==================== PAGE HEADER BANNER ==================== -->
<section
    class="page-header"
    style="background: <?php echo $accent['bg']; ?>;"
    aria-labelledby="pageHeaderTitle"
>
    <!-- Decorative orbs -->
    <div class="ph-orb ph-orb-1" style="background: radial-gradient(circle, <?php echo $accent['orb1']; ?> 0%, transparent 70%);" aria-hidden="true"></div>
    <div class="ph-orb ph-orb-2" style="background: radial-gradient(circle, <?php echo $accent['orb2']; ?> 0%, transparent 70%);" aria-hidden="true"></div>
    <!-- Subtle dot-grid texture -->
    <div class="ph-dots" aria-hidden="true"></div>

    <div class="container">
        <div class="ph-inner">

            <!-- ── Left block ── -->
            <div class="ph-left">

                <!-- Breadcrumb -->
                <?php if ($bc_html): ?>
                <nav class="ph-breadcrumb" aria-label="Breadcrumb">
                    <?php echo $bc_html; ?>
                </nav>
                <?php endif; ?>

                <!-- Eyebrow label -->
                <?php if ($header_label): ?>
                <p class="ph-label" style="color:<?php echo $accent['label']; ?>;border-color:<?php echo $accent['border']; ?>;">
                    <span class="ph-label-dot" style="background:<?php echo $accent['label']; ?>;" aria-hidden="true"></span>
                    <?php echo htmlspecialchars($header_label); ?>
                </p>
                <?php endif; ?>

                <!-- Main title -->
                <h1 class="ph-title" id="pageHeaderTitle">
                    <?php echo htmlspecialchars($header_title); ?>
                </h1>

                <!-- Subtitle -->
                <?php if ($header_subtitle): ?>
                <p class="ph-subtitle">
                    <?php echo htmlspecialchars($header_subtitle); ?>
                </p>
                <?php endif; ?>

            </div><!-- /ph-left -->

            <!-- ── Right block: optional badge + meta ── -->
            <div class="ph-right" aria-label="Page metadata">

                <!-- Badge pill -->
                <?php if ($header_badge): ?>
                <div class="ph-badge" style="border-color:<?php echo $accent['border']; ?>;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round"
                         stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                    <?php echo htmlspecialchars($header_badge); ?>
                </div>
                <?php endif; ?>

                <!-- Divider rule -->
                <div class="ph-rule" style="background:<?php echo $accent['border']; ?>;"></div>

                <!-- Static institution chip -->
                <div class="ph-chip">
                    <div class="ph-chip-icon" aria-hidden="true">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                            <polyline points="9 22 9 12 15 12 15 22"/>
                        </svg>
                    </div>
                    <div class="ph-chip-text">
                        <span class="ph-chip-label">Institution</span>
                        <span class="ph-chip-value">UP Diliman — BS IT</span>
                    </div>
                </div>

                <!-- Current page indicator -->
                <div class="ph-chip">
                    <div class="ph-chip-icon" aria-hidden="true">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <polyline points="14 2 14 8 20 8"/>
                        </svg>
                    </div>
                    <div class="ph-chip-text">
                        <span class="ph-chip-label">Current Page</span>
                        <span class="ph-chip-value"><?php echo htmlspecialchars($header_title); ?></span>
                    </div>
                </div>

            </div><!-- /ph-right -->

        </div><!-- /ph-inner -->
    </div>

    <!-- Bottom border accent line -->
    <div class="ph-bottom-line" aria-hidden="true"></div>
</section>
<!-- =========================================================== -->


<style>
/* ============================================================
   PAGE HEADER (header.php) — Scoped Styles
   These are self-contained so they don't conflict with
   the hero sections already defined in style.css.
   ============================================================ */

.page-header {
    position: relative;
    padding: 72px 0 68px;
    overflow: hidden;
    border-bottom: 1px solid var(--light-gray);
}

/* Decorative orbs */
.ph-orb {
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
}
.ph-orb-1 {
    width: 480px;
    height: 480px;
    top: -160px;
    right: -80px;
}
.ph-orb-2 {
    width: 280px;
    height: 280px;
    bottom: -100px;
    left: 5%;
}

/* Dot-grid texture */
.ph-dots {
    position: absolute;
    inset: 0;
    background-image: radial-gradient(circle, var(--mid-gray) 1px, transparent 1px);
    background-size: 28px 28px;
    opacity: .25;
    pointer-events: none;
}

/* Layout */
.ph-inner {
    position: relative;
    z-index: 1;
    display: grid;
    grid-template-columns: 1fr auto;
    gap: 48px;
    align-items: center;
}

/* ── Left ── */
.ph-left {
    max-width: 680px;
}

/* Breadcrumb */
.ph-breadcrumb {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 4px;
    margin-bottom: 18px;
}
.bc-link {
    font-size: .78rem;
    font-weight: 500;
    color: var(--text-muted);
    transition: color var(--transition);
}
.bc-link:hover { color: var(--primary); }

.bc-sep {
    display: inline-flex;
    align-items: center;
    color: var(--text-light);
}

.bc-current {
    font-size: .78rem;
    font-weight: 600;
    color: var(--primary);
}

/* Eyebrow label */
.ph-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: .72rem;
    font-weight: 700;
    letter-spacing: .13em;
    text-transform: uppercase;
    border: 1px solid;
    border-radius: 100px;
    padding: 5px 14px;
    margin-bottom: 18px;
}

.ph-label-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    flex-shrink: 0;
    animation: phPulse 2s ease-in-out infinite;
}

@keyframes phPulse {
    0%, 100% { opacity:1; transform:scale(1); }
    50%       { opacity:.45; transform:scale(.7); }
}

/* Title */
.ph-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2rem, 4.5vw, 3rem);
    font-weight: 700;
    line-height: 1.18;
    color: var(--text-main);
    margin-bottom: 16px;
}

/* Subtitle */
.ph-subtitle {
    font-size: 1rem;
    color: var(--text-muted);
    line-height: 1.75;
    max-width: 580px;
}

/* ── Right ── */
.ph-right {
    display: flex;
    flex-direction: column;
    gap: 14px;
    min-width: 210px;
}

/* Badge pill */
.ph-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: var(--white);
    border: 1px solid;
    border-radius: var(--radius-sm);
    padding: 9px 16px;
    font-size: .8rem;
    font-weight: 600;
    color: var(--text-muted);
    box-shadow: var(--shadow-sm);
    white-space: nowrap;
}

/* Divider */
.ph-rule {
    height: 1px;
    border-radius: 1px;
}

/* Info chips */
.ph-chip {
    display: flex;
    align-items: center;
    gap: 12px;
    background: var(--white);
    border: 1px solid var(--light-gray);
    border-radius: var(--radius-sm);
    padding: 11px 16px;
    box-shadow: var(--shadow-sm);
    transition: box-shadow var(--transition);
}

.ph-chip:hover {
    box-shadow: var(--shadow-md);
}

.ph-chip-icon {
    width: 32px;
    height: 32px;
    background: var(--primary-light);
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary);
    flex-shrink: 0;
}

.ph-chip-text {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.ph-chip-label {
    font-size: .68rem;
    font-weight: 600;
    letter-spacing: .07em;
    text-transform: uppercase;
    color: var(--text-light);
}

.ph-chip-value {
    font-size: .83rem;
    font-weight: 600;
    color: var(--text-main);
}

/* Bottom accent line */
.ph-bottom-line {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg,
        var(--primary) 0%,
        rgba(26,86,219,.4) 50%,
        transparent 100%);
}

/* ── Responsive ── */
@media (max-width: 820px) {
    .ph-inner {
        grid-template-columns: 1fr;
        gap: 32px;
    }
    .ph-right {
        flex-direction: row;
        flex-wrap: wrap;
        min-width: 0;
    }
    .ph-rule { display: none; }
    .ph-badge,
    .ph-chip { flex: 1 1 auto; }
}

@media (max-width: 520px) {
    .page-header { padding: 56px 0 52px; }
    .ph-right { flex-direction: column; }
    .ph-badge,
    .ph-chip { width: 100%; }
}
</style>
