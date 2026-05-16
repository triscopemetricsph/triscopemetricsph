<?php
/**
 * contact.php — Contact Form Page
 * Content aligned to: CHAPTER_1-3.pdf
 * Research: Performance Evaluation of Oscilloscope Setups — RTU Boni Campus
 */
$page_title = 'Contact';
$page_desc  = 'Send a message to the Triscope Metrics PH research team at Rizal Technological University.';

/* ── Form Processing ── */
$alert       = null;
$form_values = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];
$form_errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  /* Sanitize */
  $name    = trim(strip_tags($_POST['name']    ?? ''));
  $email   = trim(strip_tags($_POST['email']   ?? ''));
  $subject = trim(strip_tags($_POST['subject'] ?? ''));
  $message = trim(strip_tags($_POST['message'] ?? ''));

  /* Honeypot check */
  $honeypot = trim($_POST['website'] ?? '');

  $form_values = compact('name', 'email', 'subject', 'message');

  /* Validate */
  if (empty($name))    $form_errors['name']    = 'Please enter your name.';
  if (empty($email))   $form_errors['email']   = 'Please enter your email address.';
  elseif (!filter_var($email, FILTER_VALIDATE_EMAIL))
                       $form_errors['email']   = 'Please enter a valid email address.';
  if (empty($message)) $form_errors['message'] = 'Please enter a message.';

  if (empty($form_errors) && empty($honeypot)) {
    /*
     * ── PRODUCTION: enable mail() below ──
     * $to      = 'triscopemetrics.ph@gmail.com';
     * $headers = "From: {$name} <{$email}>\r\nReply-To: {$email}\r\nContent-Type: text/plain; charset=UTF-8";
     * $body    = "Name: {$name}\nEmail: {$email}\nSubject: {$subject}\n\nMessage:\n{$message}";
     * mail($to, $subject ?: 'Triscope Metrics PH Inquiry', $body, $headers);
     */
    $alert = [
      'type'    => 'success',
      'message' => "Thank you, <strong>" . htmlspecialchars($name) . "</strong>! Your message has been received. We will get back to you within 1–2 business days.",
    ];
    $form_values = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];
  } else {
    $alert = [
      'type'    => 'error',
      'message' => 'Please correct the highlighted fields and try again.',
    ];
  }
}

include 'topnav.php';
?>

<!-- ====================== CONTACT HERO ========================= -->
<section class="contact-hero" aria-labelledby="contactTitle">
  <div class="container">
    <span class="section-label">Get In Touch</span>
    <h1 class="section-title" id="contactTitle">Contact the Research Team</h1>
    <p class="section-subtitle" style="margin:0 auto;">
      Have questions about our oscilloscope evaluation study, want to collaborate, or are you
      interested in the research findings? We'd love to hear from you.
    </p>
  </div>
</section>

<!-- ==================== CONTACT BODY ========================== -->
<section class="section" style="padding-top:72px;" aria-label="Contact information and form">
  <div class="container">
    <div class="contact-layout">

      <!-- Left: Contact Info -->
      <aside class="fade-in" aria-label="Contact details">
        <h2 style="font-family:'Playfair Display',serif;font-size:1.6rem;margin-bottom:14px;">Let's Connect</h2>
        <p style="color:var(--text-muted);font-size:.93rem;line-height:1.8;margin-bottom:36px;">
          Reach out for academic inquiries, feedback on the oscilloscope evaluation study,
          collaboration opportunities, or questions about our ISO-standard research methodology.
        </p>

        <!-- Email -->
        <div class="contact-detail">
          <div class="contact-detail-icon">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
              <polyline points="22,6 12,13 2,6"/>
            </svg>
          </div>
          <div>
            <p class="contact-detail-label">Email</p>
            <p class="contact-detail-value">triscopemetrics.ph@gmail.com</p>
          </div>
        </div>

        <!-- Location -->
        <div class="contact-detail">
          <div class="contact-detail-icon">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 1 1 18 0z"/>
              <circle cx="12" cy="10" r="3"/>
            </svg>
          </div>
          <div>
            <p class="contact-detail-label">Institution</p>
            <p class="contact-detail-value">
              Rizal Technological University<br>
              Boni Campus, Mandaluyong City, NCR
            </p>
          </div>
        </div>

        <!-- Department -->
        <div class="contact-detail">
          <div class="contact-detail-icon">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
              <polyline points="9 22 9 12 15 12 15 22"/>
            </svg>
          </div>
          <div>
            <p class="contact-detail-label">Department</p>
            <p class="contact-detail-value">College of Engineering<br>BS Electronics Engineering</p>
          </div>
        </div>

        <!-- Response Time -->
        <div class="contact-detail">
          <div class="contact-detail-icon">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <circle cx="12" cy="12" r="10"/>
              <polyline points="12 6 12 12 16 14"/>
            </svg>
          </div>
          <div>
            <p class="contact-detail-label">Response Time</p>
            <p class="contact-detail-value">Within 1–2 business days</p>
          </div>
        </div>

        <!-- Info box -->
        <div style="background:var(--primary-light);border:1px solid rgba(26,86,219,.15);border-radius:var(--radius-md);padding:20px 22px;margin-top:16px;">
          <p style="font-size:.85rem;color:var(--primary);line-height:1.7;">
            <strong>Note:</strong> This form is for academic and research-related inquiries only.
            For urgent matters regarding the study, contact our adviser Dr. Wilfredo Timajo
            directly through the Electronics Engineering Department at RTU.
          </p>
        </div>
      </aside>

      <!-- Right: Contact Form -->
      <div class="contact-form-wrap fade-in" style="animation-delay:.12s;">
        <h2 style="font-family:'Playfair Display',serif;font-size:1.5rem;margin-bottom:28px;">Send a Message</h2>

        <?php if ($alert): ?>
        <div class="alert alert-<?php echo $alert['type']; ?>" role="alert" aria-live="polite">
          <span aria-hidden="true"><?php echo $alert['type'] === 'success' ? '✅' : '⚠️'; ?></span>
          <span><?php echo $alert['message']; ?></span>
        </div>
        <?php endif; ?>

        <form id="contactForm" method="POST" action="contact.php" novalidate aria-label="Contact form">

          <div class="form-row">
            <div class="form-group">
              <label for="name">Full Name <span class="req" aria-hidden="true">*</span></label>
              <input type="text" id="name" name="name"
                placeholder="e.g. Juan Dela Cruz"
                value="<?php echo htmlspecialchars($form_values['name']); ?>"
                autocomplete="name" required
                class="<?php echo isset($form_errors['name']) ? 'error' : ''; ?>"
                aria-describedby="nameError" aria-required="true" />
              <span class="error-msg" id="nameError" role="alert">
                <?php echo htmlspecialchars($form_errors['name'] ?? ''); ?>
              </span>
            </div>

            <div class="form-group">
              <label for="email">Email Address <span class="req" aria-hidden="true">*</span></label>
              <input type="email" id="email" name="email"
                placeholder="e.g. juan@email.com"
                value="<?php echo htmlspecialchars($form_values['email']); ?>"
                autocomplete="email" required
                class="<?php echo isset($form_errors['email']) ? 'error' : ''; ?>"
                aria-describedby="emailError" aria-required="true" />
              <span class="error-msg" id="emailError" role="alert">
                <?php echo htmlspecialchars($form_errors['email'] ?? ''); ?>
              </span>
            </div>
          </div>

          <div class="form-group">
            <label for="subject">Subject</label>
            <input type="text" id="subject" name="subject"
              placeholder="e.g. Research Inquiry / Collaboration"
              value="<?php echo htmlspecialchars($form_values['subject']); ?>"
              aria-describedby="subjectError" />
            <span class="error-msg" id="subjectError" role="alert"></span>
          </div>

          <div class="form-group">
            <label for="message">Message <span class="req" aria-hidden="true">*</span></label>
            <textarea id="message" name="message"
              placeholder="Write your message here…" required
              class="<?php echo isset($form_errors['message']) ? 'error' : ''; ?>"
              aria-describedby="messageError"
              aria-required="true"><?php echo htmlspecialchars($form_values['message']); ?></textarea>
            <span class="error-msg" id="messageError" role="alert">
              <?php echo htmlspecialchars($form_errors['message'] ?? ''); ?>
            </span>
          </div>

          <!-- Honeypot -->
          <div style="display:none;" aria-hidden="true">
            <input type="text" name="website" tabindex="-1" autocomplete="off" />
          </div>

          <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:15px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <line x1="22" y1="2" x2="11" y2="13"/>
              <polygon points="22 2 15 22 11 13 2 9 22 2"/>
            </svg>
            Send Message
          </button>

          <p style="font-size:.78rem;color:var(--text-light);text-align:center;margin-top:14px;">
            Fields marked <span style="color:var(--accent);">*</span> are required.
            We respect your privacy and will never share your information.
          </p>

        </form>
      </div><!-- /contact-form-wrap -->

    </div>
  </div>
</section>

<!-- ==================== FAQ SECTION =========================== -->
<section style="background:var(--off-white);border-top:1px solid var(--light-gray);padding:80px 0;" aria-labelledby="faqTitle">
  <div class="container">
    <span class="section-label">Common Questions</span>
    <h2 class="section-title" id="faqTitle">Frequently Asked</h2>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;max-width:960px;" class="faq-grid">
      <?php
      $faqs = [
        ['Can I reference your research?',
         'Yes — please cite our work following APA 7th edition format. Contact us for the full citation details of our Capstone 1 study.'],
        ['Who are the respondents of your study?',
         '30 second-year BS Electronics Engineering students and selected faculty members of the Electronics Engineering Department at RTU Boni Campus.'],
        ['What oscilloscopes are being evaluated?',
         'The study evaluates three setups: GW INSTEK GDS-1102B (Traditional), FNIRSI 1014D (Integrated), and a custom ESP32-based oscilloscope built by the research team.'],
        ['What ISO standards are used?',
         'The study applies ISO/IEC 17025 for measurement accuracy and calibration competence, and ISO/IEC 61010 for electrical safety requirements.'],
        ['What statistical tests will be used?',
         'Data normality is checked via skewness and kurtosis. ANOVA is applied for normally distributed data; Kruskal–Wallis for non-normal. Internal consistency via Cronbach\'s Alpha.'],
        ['Who is your thesis adviser?',
         'Our research is guided by Dr. Wilfredo Timajo of the Department of Electronics Engineering, College of Engineering, Rizal Technological University.'],
      ];
      foreach ($faqs as $faq): ?>
      <div style="background:var(--white);border:1px solid var(--light-gray);border-radius:var(--radius-md);padding:24px 28px;box-shadow:var(--shadow-sm);" class="fade-in">
        <h3 style="font-size:.93rem;font-weight:600;margin-bottom:8px;"><?php echo htmlspecialchars($faq[0]); ?></h3>
        <p style="font-size:.86rem;color:var(--text-muted);line-height:1.7;"><?php echo htmlspecialchars($faq[1]); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<style>
@media(max-width:680px){
  .faq-grid { grid-template-columns:1fr !important; }
}
</style>

<?php include 'footer.php'; ?>
