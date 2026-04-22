# 🌸 HanBoSi Korean Fashion Store
### Complete Setup Guide

---

## 📁 Project Structure

```
hanbosi-store/
├── config/
│   └── db.php                  ← Database config & helpers
├── includes/
│   ├── header.php              ← Site header & navigation
│   ├── footer.php              ← Site footer & newsletter
│   └── product-card.php       ← Reusable product card component
├── assets/
│   ├── css/
│   │   └── style.css          ← All styles (pastel, Korean aesthetic)
│   ├── js/
│   │   └── main.js            ← All JavaScript functionality
│   └── images/
│       ├── products/          ← Product images go here
│       └── categories/        ← Category images go here
├── auth/
│   ├── login.php              ← Login page + handler
│   ├── register.php           ← Register page + handler
│   └── logout.php             ← Logout
├── api/
│   ├── cart.php               ← Cart AJAX API
│   ├── wishlist.php           ← Wishlist toggle API
│   ├── coupon.php             ← Coupon apply API
│   └── review.php             ← Submit review API
├── database/
│   └── schema.sql             ← Full MySQL database schema + sample data
├── index.php                  ← Homepage
├── shop.php                   ← Shop / product listing
├── product.php                ← Single product detail
├── cart.php                   ← Shopping cart
├── checkout.php               ← Checkout + order placement
├── order-success.php          ← Order confirmation
├── orders.php                 ← Order history
├── account.php                ← User profile
├── wishlist.php               ← Saved items
├── about.php                  ← About page
└── contact.php                ← Contact page
```

---

## ⚙️ Setup Instructions

### Step 1: Requirements
- PHP 7.4 or higher (PHP 8.x recommended)
- MySQL 5.7 or higher
- Apache/Nginx with mod_rewrite enabled
- XAMPP / WAMP / LAMP for local development

### Step 2: Database Setup
1. Open **phpMyAdmin** or MySQL CLI
2. Run the SQL file:
```sql
SOURCE /path/to/hanbosi-store/database/schema.sql;
```
Or import via phpMyAdmin → Import → select `schema.sql`

### Step 3: Configure Database
Open `config/db.php` and update:
```php
define('DB_HOST', 'localhost');      // Your MySQL host
define('DB_USER', 'root');           // Your MySQL username
define('DB_PASS', '');               // Your MySQL password
define('DB_NAME', 'hanbosi_store');  // Database name (keep as is)

define('SITE_URL', 'http://localhost/hanbosi-store'); // Your local URL
```

### Step 4: Place Project Files
Put the `hanbosi-store` folder in:
- **XAMPP**: `C:/xampp/htdocs/hanbosi-store`
- **WAMP**: `C:/wamp64/www/hanbosi-store`
- **Linux/Mac LAMP**: `/var/www/html/hanbosi-store`

### Step 5: Access the Site
Open your browser and go to:
```
http://localhost/hanbosi-store
```

---

## 🖼️ Adding Product Images

Place product images in `/assets/images/products/`

Filename must match the `main_image` field in the `products` table.

**Recommended image specs:**
- Size: 600×800px (3:4 ratio)
- Format: JPG or WebP
- Max size: 200KB per image

---

## 🌸 Default Sample Data

The SQL schema includes:
- **6 categories**: Tops, Dresses, Skirts, Outerwear, Accessories, Sets
- **8 sample products** with prices, ratings, and descriptions
- **3 coupon codes**:
  - `WELCOME10` — 10% off orders over Rs. 2,000
  - `SAKURA500` — Rs. 500 off orders over Rs. 5,000
  - `NEWGIRL15` — 15% off orders over Rs. 3,000

---

## 🔑 Features

### Customer Features
- 🛍️ Browse products by category, filter, and search
- 💗 Wishlist — save favorite products
- 🛒 Shopping cart with quantity controls
- 🏷️ Coupon code discounts
- 📦 Checkout with shipping details
- 💳 Multiple payment methods (COD, Card, Bank Transfer)
- 📋 Order history and tracking
- ⭐ Product reviews and ratings
- 👤 User account with profile editing
- 🔑 Secure login/register with password hashing

### UI/UX Features
- 🌸 Pastel Korean aesthetic design
- 📱 Fully responsive (mobile, tablet, desktop)
- ✨ Smooth animations and hover effects
- 🔍 Live search overlay
- 👁️ Quick view modal
- 🍞 Toast notifications
- 🔄 Scroll reveal animations
- 🎯 Mega dropdown navigation

---

## 🔧 Customization

### Change Site Name
In `config/db.php`:
```php
define('SITE_NAME', 'Your Store Name');
```

### Change Colors
In `assets/css/style.css`, update CSS variables:
```css
:root {
  --pink: #FFB7C5;          /* Main pink */
  --pink-deep: #FF85A1;     /* Deep accent pink */
  --lavender: #C8B4FA;      /* Lavender accent */
  /* ... etc */
}
```

### Add New Products (via PHP/MySQL)
```sql
INSERT INTO products (category_id, name, slug, description, price, sale_price, stock, sizes, colors, main_image, is_featured, is_new)
VALUES (1, 'My New Top', 'my-new-top', 'Description here', 2500.00, NULL, 50, 'XS,S,M,L', 'Pink,White', 'my-top.jpg', 1, 1);
```

---

## 🚀 Production Deployment

For live hosting (e.g. on Hostinger, SiteGround):
1. Upload all files via FTP/cPanel File Manager
2. Create MySQL database in cPanel
3. Import `schema.sql`
4. Update `config/db.php` with live credentials
5. Change `SITE_URL` to your live domain

---

## 📞 Support

For questions about this codebase, refer to the inline comments throughout the PHP files.

**Stack Used:**
- Frontend: HTML5, CSS3 (custom), JavaScript (Vanilla)
- Backend: PHP 8.x
- Database: MySQL with PDO
- Icons: Font Awesome 6
- Fonts: Playfair Display, DM Sans, Nanum Myeongjo

---

*Made with 💗 for Sri Lankan girls who love Korean fashion*
