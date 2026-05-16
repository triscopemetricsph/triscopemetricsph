<?php
/**
 * footer.php — Shared footer across all pages
 * Usage: <?php include 'footer.php'; ?>
 */
$current_year = date('Y');
?>
<!-- ========================== FOOTER =========================== -->
<footer class="footer" role="contentinfo">
  <div class="container">

    <div class="footer-grid">

      <!-- Brand Column -->
      <div class="footer-brand">
        <div class="footer-logo">
          <img class="footer-logo-icon" src="images/logo/triscopemetrics.png" alt="Triscope Metrics PH logo"
            aria-hidden="true" />
          <div>
            <div class="footer-brand-name">Triscope Metrics PH</div>
            <div class="footer-brand-sub">Research </div>
          </div>
        </div>
        <p class="footer-desc">
          A transparent record of our thesis journey — from proposal to final defense —
          presented for academic accountability and community engagement.
        </p>
      </div>

      <!-- Quick Links -->
      <div class="footer-col">
        <h4>Quick Links</h4>
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="about.php">About Us</a></li>
          <li><a href="gallery.php">Gallery</a></li>
          <li><a href="progress.php">Progress</a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>
      </div>

      <!-- Project Info -->
      <div class="footer-col">
        <h4>Project Info</h4>
        <ul>
          <li><a href="#">Research Title</a></li>
          <li><a href="#">Institution</a></li>
          <li><a href="#">Course / Program</a></li>
          <li><a href="#">Academic Year 2024–2025</a></li>
          <li><a href="contact.php">Get In Touch</a></li>
        </ul>
      </div>

    </div><!-- /footer-grid -->

    <!-- Footer Bottom Bar -->
    <div class="footer-bottom">
      <p>&copy; <?php echo $current_year; ?> Triscope Metrics PH Research Team. All rights reserved.</p>
      <div class="footer-bottom-links">
        <a href="#">Privacy Policy</a>
        <a href="#">Disclaimer</a>
      </div>
    </div>

  </div>
</footer>
<!-- ============================================================= -->

<!-- JavaScript -->
<script src="js/main.js"></script>
</body>

</html>