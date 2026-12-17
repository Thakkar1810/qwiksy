# Qwiksy — Premix Flour Management & E-Commerce Platform

A full-stack **PHP + MySQL** e-commerce and premix flour management application built for **Shree Ram Flour Mill's Qwiksy brand**, featuring a responsive storefront, dark/light theme support, wishlist & cart management, recipes, customer reviews, invoice generation, and an administrative dashboard.

- **Live Preview (GitHub Pages):** [https://thakkar1810.github.io/qwiksy/](https://thakkar1810.github.io/qwiksy/)
- **Portfolio:** [https://thakkar1810.github.io/maitri-thakkar-portfolio/](https://thakkar1810.github.io/maitri-thakkar-portfolio/)

---

## Tech Stack

- **Frontend:** HTML5, CSS3, JavaScript (ES6+)
- **Backend:** PHP (Session & Token Authentication)
- **Database:** MySQL (`qwiksy_db.sql`)
- **Local Server:** WAMP Server / Apache + MySQL

## Key Features

- Customer authentication (`signup.php`, `login.php`, `auth.php`, password reset)
- Premix catalog with categories, badges, availability status, and Special Combo packs
- Shopping cart, delivery address management, payment checkout, and printable invoices
- Interactive Gujarati premix recipes (`recipes.php`) and verified customer reviews (`reviews.php`)
- Admin Dashboard (`AdminDashboard.php`, `Admin_product.php`, `Admin_Order.php`, `Admin_pending.php`, `Admin_user.php`, `Admin_Feedback.php`)

## Local WAMP Setup

1. Place this folder inside `C:\wamp\www\Qwiksy` (or `C:\wamp64\www\Qwiksy`).
2. Start **WAMP Server** (Apache & MySQL).
3. Open `http://localhost/phpmyadmin`, create/select `qwiksy_db`, and import `qwiksy_db.sql`.
4. Visit `http://localhost/Qwiksy/`.

*(Note: Seed rows in `qwiksy_db.sql` use sanitized demo customer credentials for public repository safety. `demo/index.html` powers the live static preview on GitHub Pages.)*
