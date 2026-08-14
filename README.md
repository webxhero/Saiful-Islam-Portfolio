# Premium PHP Backend & WordPress Developer Portfolio

Production-ready, highly polished personal portfolio and digital product marketplace website for **Saiful Islam** (Senior PHP Backend Engineer & WordPress Specialist).

Built using **Pure Modular PHP 8+**, HTML5, CSS3, Vanilla ES6 JavaScript, and responsive modern web design principles (75–80% White/Warm Cream background, Royal Indigo `#FF6200` accents, Plus Jakarta Sans & Inter typography).

---

## ⚡ Features & Capabilities

- **Pure PHP Architecture**: Zero complex node/npm build dependencies. Fast execution, modular template includes (`includes/header.php`, `navbar.php`, `footer.php`, `functions.php`).
- **Interactive Developer IDE Hero Visual**: Custom PHP code snippet card with floating technology pill badges and smooth micro-animations.
- **Dynamic Projects Showcase & Case Studies**: Filterable portfolio grid (`projects.php`) with deep-dive detail pages (`project-details.php?id=...`).
- **Commercial WordPress Themes & Plugins Marketplace**: Dedicated product catalog (`products.php`) with license pricing, version badges, sales counters, live demo links, and sales pages (`product-details.php?id=...`).
- **Detailed Services & Capabilities**: Breakdown of 6 core developer offerings with deliverables checklists and FAQ accordion (`services.php`).
- **Secure PHP Form Handling**: Contact page (`contact.php`) featuring:
  - CSRF Token verification (`generate_csrf_token()`, `verify_csrf_token()`)
  - Anti-Spam Honeypot protection
  - Input sanitization (`e()`, `sanitize_input()`)
  - Validation error alerts & success state banners
- **MySQL Database Ready**: Data models are loaded from `config/config.php` with built-in array fallbacks, structured so they can seamlessly be linked to a MySQL database via PDO.
- **Glassmorphic Sticky Navbar**: Header with scroll detection blur and responsive mobile drawer navigation.

---

## 📁 Directory Structure

```text
d:\Learn Coding\saiful portfolio\
├── index.php                 # Main Homepage
├── about.php                 # About Me & Experience Page
├── services.php              # Full Services Breakdown & FAQ
├── projects.php              # Filterable Portfolio Showcase
├── products.php              # WordPress Themes & Plugins Marketplace
├── contact.php               # Contact Form with PHP Processing & Validation
├── project-details.php       # Dynamic Project Case Study Template
├── product-details.php       # Dynamic Theme & Plugin Sales Page Template
├── config/
│   └── config.php            # Site configuration, constants, & mock data arrays
├── includes/
│   ├── header.php            # HTML head, SEO tags, stylesheet link
│   ├── navbar.php            # Sticky header navigation bar & mobile toggle
│   ├── footer.php            # Footer section & script imports
│   └── functions.php         # Security, CSRF, XSS sanitization, & SVG icon engine
├── assets/
│   ├── css/
│   │   └── style.css         # Complete Design System stylesheet
│   ├── js/
│   │   └── main.js           # Navbar scroll, mobile menu, code copy, filters
│   └── images/               # Project mockups and product visual assets
└── README.md                 # Project Documentation & Setup Guide
```

---

## 🚀 How to Run Locally

You can run this portfolio locally on your machine using PHP's built-in web server. No Apache/Nginx or Node compilation required.

### 1. Prerequisites
Ensure you have **PHP 7.4+** or **PHP 8.x** installed on your system.

To check your PHP version:
```bash
php -v
```

### 2. Launch Local PHP Development Server
Open your terminal inside the project directory (`d:\Learn Coding\saiful portfolio`) and execute:

```bash
php -S 127.0.0.1:8000
```

### 3. Open in Browser
Visit [http://127.0.0.1:8000](http://127.0.0.1:8000) or [http://localhost:8000](http://localhost:8000) in any modern web browser.

---

## 🗄️ Connecting to MySQL (Optional)

To connect this website to a live MySQL database:
1. Open `config/config.php`.
2. Update the `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` constants.
3. Uncomment the `$pdo` PDO connection block.
4. Replace the array queries in `functions.php` (e.g. `get_project_by_id()`) with SQL `$pdo->prepare()` queries.

---

## 👤 Author Information

- **Name**: Saiful Islam
- **Role**: PHP Backend Developer & WordPress Specialist
- **Email**: hello@saifulislam.dev
- **Location**: Dhaka, Bangladesh (Available Globally)
- **Copyright**: © 2026 Saiful Islam. All rights reserved.
