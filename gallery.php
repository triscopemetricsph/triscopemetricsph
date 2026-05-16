<?php
/**
 * gallery.php — Gallery Page
 * Thesis Progress Website
 */
$page_title = 'Gallery';
$page_desc = 'Browse photos, mockups, and screenshots from our thesis research activities.';
include 'topnav.php';

/* ── Gallery Items ── */
$gallery_items = [
  [
    'id' => 1,
    'title' => 'Experiment Modules',
    'cat' => 'modules',
    'cat_label' => 'Modules',
    'thumb' => 'images/gallery/experiment.jpg',       // ← your thumbnail path
    'gdrive' => 'https://drive.google.com/drive/folders/1wFc82gRu9sKveoyc48Ji4Ylqqpje23jp?usp=drive_link',
  ],
  [
    'id' => 2,
    'title' => 'Proposal Defense Day',
    'cat' => 'activity',
    'cat_label' => 'Activity',
    'thumb' => 'images/gallery/proposal_defense.jpg',
    'gdrive' => 'https://drive.google.com/drive/folders/1eOlOuC-r_HEFzlBukVews_ZgSiK8rBBp?usp=drive_link',
  ],
  [
    'id' => 3,
    'title' => 'Database ERD Diagram',
    'cat' => 'diagram',
    'cat_label' => 'Diagram',
    'thumb' => 'images/gallery/erd-diagram.jpg',
    'gdrive' => 'https://drive.google.com/file/d/YOUR_FILE_ID_3/view',
  ],
  [
    'id' => 4,
    'title' => 'Team Brainstorming Session',
    'cat' => 'activity',
    'cat_label' => 'Activity',
    'thumb' => 'images/gallery/brainstorming.jpg',
    'gdrive' => 'https://drive.google.com/file/d/YOUR_FILE_ID_4/view',
  ],
  [
    'id' => 6,
    'title' => 'System Architecture',
    'cat' => 'diagram',
    'cat_label' => 'Diagram',
    'thumb' => 'images/gallery/architecture.jpg',
    'gdrive' => 'https://drive.google.com/file/d/YOUR_FILE_ID_6/view',
  ],
  [
    'id' => 7,
    'title' => 'Research Survey Forms',
    'cat' => 'activity',
    'cat_label' => 'Activity',
    'thumb' => 'images/gallery/survey-forms.jpg',
    'gdrive' => 'https://drive.google.com/file/d/YOUR_FILE_ID_7/view',
  ],
  [
    'id' => 9,
    'title' => 'Data Flow Diagram',
    'cat' => 'diagram',
    'cat_label' => 'Diagram',
    'thumb' => 'images/gallery/data-flow.jpg',
    'gdrive' => 'https://drive.google.com/file/d/YOUR_FILE_ID_9/view',
  ],
  [
    'id' => 10,
    'title' => 'Research Capsule',
    'cat' => 'paper',
    'cat_label' => 'paper',
    'thumb' => 'images/gallery/paper.jpg',
    'gdrive' => 'https://drive.google.com/file/d/1gMRDR-5sHvcXUEZMhJ5rgPx7m6weW6kU/view?usp=sharing',
  ],
  [
    'id' => 10,
    'title' => 'Chapter 1 to 3',
    'cat' => 'paper',
    'cat_label' => 'paper',
    'thumb' => 'images/gallery/paper2.jpg',
    'gdrive' => 'https://drive.google.com/file/d/177amsc_Ri7XMmFzK2LEGA46k3wT4NMLe/view?usp=sharing',
  ],
];

$filters = [
  'all' => 'All',
  'modules' => 'Modules',
  'diagram' => 'Diagrams',
  'activity' => 'Activities',
  'paper' => 'Papers',
];
?>

<!-- ====================== GALLERY HERO ========================= -->
<section class="gallery-hero" aria-labelledby="galleryTitle">
  <div class="container">
    <span class="section-label">Visual Documentation</span>
    <h1 class="section-title" id="galleryTitle">Research Gallery</h1>
    <p class="section-subtitle" style="margin:0 auto;">
      A curated collection of mockups, system screenshots, architecture diagrams, and
      behind-the-scenes activities from our thesis journey.
    </p>
  </div>
</section>

<!-- ==================== GALLERY SECTION ======================= -->
<section class="section" style="padding-top:72px;" aria-labelledby="galleryTitle">
  <div class="container">

    <!-- Filter Buttons -->
    <div class="gallery-filters" role="tablist" aria-label="Filter gallery by category">
      <?php foreach ($filters as $key => $label): ?>
        <button class="filter-btn <?php echo $key === 'all' ? 'active' : ''; ?>"
          data-filter="<?php echo htmlspecialchars($key); ?>" role="tab"
          aria-selected="<?php echo $key === 'all' ? 'true' : 'false'; ?>">
          <?php echo htmlspecialchars($label); ?>
        </button>
      <?php endforeach; ?>
    </div>

    <!-- Gallery Grid -->
    <div class="gallery-grid" role="list" id="galleryGrid">
      <?php foreach ($gallery_items as $item): ?>
        <figure class="gallery-item fade-in" data-category="<?php echo htmlspecialchars($item['cat']); ?>"
          role="listitem">

          <!-- Clickable thumbnail linking to Google Drive -->
          <a href="<?php echo htmlspecialchars($item['gdrive']); ?>" target="_blank" rel="noopener noreferrer"
            aria-label="Open <?php echo htmlspecialchars($item['title']); ?> in Google Drive" class="gallery-thumb-link"
            tabindex="0">

            <img src="<?php echo htmlspecialchars($item['thumb']); ?>"
              alt="<?php echo htmlspecialchars($item['title']); ?>" class="gallery-thumb" loading="lazy"
              onerror="this.parentElement.classList.add('img-error');this.style.display='none';this.parentElement.querySelector('.gallery-thumb-fallback').style.display='flex';" />

            <!-- Fallback shown when image fails to load -->
            <div class="gallery-thumb-fallback" style="display:none;" aria-hidden="true">
              <span>📷</span>
              <small>Image not found</small>
            </div>

            <!-- Hover Overlay -->
            <figcaption class="gallery-overlay">
              <h4><?php echo htmlspecialchars($item['title']); ?></h4>
              <span class="gallery-cat-badge"><?php echo htmlspecialchars($item['cat_label']); ?></span>
              <span class="gallery-open-hint">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                  stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                  aria-hidden="true">
                  <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                  <polyline points="15 3 21 3 21 9" />
                  <line x1="10" y1="14" x2="21" y2="3" />
                </svg>
                Open in Drive
              </span>
            </figcaption>
          </a>

        </figure>
      <?php endforeach; ?>
    </div>

    <!-- Note -->
    <p style="text-align:center;color:var(--text-light);font-size:.82rem;margin-top:40px;">
      Replace <code>YOUR_FILE_ID_N</code> in each <code>gdrive</code> entry with the real Google Drive file ID,
      and place your thumbnail images under <code>/images/gallery/</code>.
    </p>

  </div>
</section>

<!-- =================== EXTRA STYLES (add to your main CSS) =================== -->
<style>
  /* ── Thumbnail link wrapper ── */
  .gallery-thumb-link {
    display: block;
    position: relative;
    width: 100%;
    height: 100%;
    overflow: hidden;
    border-radius: inherit;
    text-decoration: none;
    color: inherit;
    background: var(--light-gray, #f0f0f0);
  }

  /* ── Thumbnail image ── */
  .gallery-thumb {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .45s cubic-bezier(.25, .46, .45, .94);
  }

  .gallery-thumb-link:hover .gallery-thumb,
  .gallery-thumb-link:focus-visible .gallery-thumb {
    transform: scale(1.07);
  }

  /* ── Fallback when img missing ── */
  .gallery-thumb-fallback {
    position: absolute;
    inset: 0;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-size: .8rem;
    color: var(--text-muted, #888);
    background: var(--light-gray, #f0f0f0);
  }

  .gallery-thumb-fallback span {
    font-size: 2.5rem;
  }

  /* ── Overlay (keep your existing styles, add these extras) ── */
  .gallery-overlay {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 6px;
    background: rgba(10, 10, 30, .62);
    backdrop-filter: blur(3px);
    opacity: 0;
    transition: opacity .3s ease;
    padding: 16px;
    text-align: center;
  }

  .gallery-thumb-link:hover .gallery-overlay,
  .gallery-thumb-link:focus-visible .gallery-overlay {
    opacity: 1;
  }

  .gallery-overlay h4 {
    color: #fff;
    font-size: 1rem;
    margin: 0;
  }

  .gallery-cat-badge {
    font-size: .72rem;
    font-weight: 600;
    letter-spacing: .06em;
    text-transform: uppercase;
    color: rgba(255, 255, 255, .75);
  }

  .gallery-open-hint {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    margin-top: 6px;
    font-size: .78rem;
    color: #fff;
    border: 1px solid rgba(255, 255, 255, .5);
    border-radius: 20px;
    padding: 4px 12px;
    transition: background .2s, border-color .2s;
  }

  .gallery-thumb-link:hover .gallery-open-hint {
    background: rgba(255, 255, 255, .18);
    border-color: rgba(255, 255, 255, .9);
  }

  /* ── Focus ring for keyboard nav ── */
  .gallery-thumb-link:focus-visible {
    outline: 3px solid var(--primary, #3b82f6);
    outline-offset: 2px;
  }
</style>

<!-- ==================== GALLERY CTA =========================== -->
<section style="background:var(--off-white);border-top:1px solid var(--light-gray);padding:72px 0;text-align:center;">
  <div class="container">
    <h2 style="font-family:'Playfair Display',serif;font-size:1.8rem;margin-bottom:14px;">Want to See More?</h2>
    <p style="color:var(--text-muted);max-width:460px;margin:0 auto 32px;">
      Follow our detailed progress timeline for a structured view of every milestone and deliverable.
    </p>
    <a href="progress.php" class="btn btn-primary">View Progress Timeline</a>
  </div>
</section>

<?php include 'footer.php'; ?>