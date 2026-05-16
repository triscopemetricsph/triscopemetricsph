# Triscope Metrics PH — Thesis Progress Website

A professional, corporate-style PHP website for presenting and tracking thesis research progress.

## 📁 Project Structure

```
/thesis_website
 ├── index.php        → Home page (hero, project snapshot, CTA)
 ├── about.php        → About Us (team, adviser, mission)
 ├── gallery.php      → Gallery (filterable image grid)
 ├── progress.php     → Progress tracker (timeline + progress bars)
 ├── contact.php      → Contact form (PHP handling, validation)
 ├── topnav.php       → Shared navigation header (PHP include)
 ├── footer.php       → Shared footer (PHP include)
 ├── css/
 │   └── style.css    → Main stylesheet (light theme, responsive)
 ├── js/
 │   └── main.js      → JavaScript (nav, animations, gallery filter, form)
 └── images/          → Place your image assets here
```

## ⚙️ Requirements

- PHP 7.4+ (or PHP 8.x recommended)
- A local server: **XAMPP**, **WAMP**, **MAMP**, or **Laragon**
- Any modern browser

## 🚀 Quick Start

1. **Copy** the `thesis_website/` folder into your server's web root:
   - XAMPP → `C:/xampp/htdocs/thesis_website/`
   - MAMP  → `/Applications/MAMP/htdocs/thesis_website/`

2. **Start** Apache from your control panel.

3. **Visit** in your browser:
   ```
   http://localhost/thesis_website/
   ```

## 🎨 Customization Guide

### Change thesis title & team info
- **index.php** — Update hero title, tagline, and project details table
- **about.php** — Edit `$team` array (name, role, description, course)
- **progress.php** — Edit `$phases` array (title, date, status, percentage, outputs)
- **footer.php** — Update institution name and links

### Add real gallery images
In `gallery.php`, replace the `<div class="gallery-placeholder">` block with:
```html
<img src="images/your-photo.jpg" alt="Description of the image" loading="lazy" />
```

### Enable email sending (contact form)
In `contact.php`, find the comment block and uncomment/configure `mail()`:
```php
$to      = 'your-email@institution.edu';
$headers = "From: {$name} <{$email}>\r\nReply-To: {$email}";
$body    = "Name: {$name}\nEmail: {$email}\n\nMessage:\n{$message}";
mail($to, $subject ?: 'Thesis Inquiry', $body, $headers);
```
For production, consider using **PHPMailer** with SMTP for reliability.

### Update progress percentages
In `progress.php`, edit each phase's `'pct'` value (0–100) and `'status'` (`done`, `ongoing`, or `pending`).

## 📋 Features

| Feature | Detail |
|---|---|
| PHP Includes | `topnav.php` and `footer.php` shared across all pages |
| Light Theme | White/gray palette, blue accent, no dark mode |
| Responsive | Mobile-friendly via CSS Grid + media queries |
| Timeline | Visual milestone tracker with status badges |
| Progress Bars | Animated fill with IntersectionObserver |
| Gallery Filter | JS-powered category filtering with fade animations |
| Contact Form | Server-side PHP validation + confirmation message |
| Sticky Nav | Scrolls with page, shadow deepens on scroll |
| Fade-in Animations | Scroll-triggered via IntersectionObserver |
| Accessibility | ARIA labels, roles, semantic HTML throughout |

## 🎓 Fonts Used

- **Playfair Display** — headings (elegant, editorial serif)
- **DM Sans** — body text (clean, legible sans-serif)
- Both loaded via Google Fonts CDN

## 📜 License

For academic and educational use. Customize freely for your thesis presentation.
