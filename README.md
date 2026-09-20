# GlowTrust – Trusted Skincare Reviews & Recommendations

GlowTrust is a PHP/MySQL web application for browsing skincare products, getting recommendations based on skin type, reading and leaving product reviews, keeping a personal wishlist, and managing a personal skincare routine. It also includes a separate admin panel for managing products, reviews, and wishlists.

## Features

**User side**
- Registration and login with hashed passwords (`password_hash` / `password_verify`)
- Skin-type-based product recommendations (`recommendation.php`)
- Product search & filtering by name, type, or skin type (`pro.php`)
- Product detail pages with average rating and customer reviews (`review.php`)
- Wishlist — add and view saved products (`wishlist.php`)
- User profile with edit support (`profile.php`, `edit_profile.php`)
- Daily skincare routine form (`routine_form.php`, `show_routine.php`)
- User satisfaction survey (`survey.php`)
- Role selection screen for User vs Admin (`welcome.php`)

**Admin side**
- Separate admin registration/login (`admin_reg.php`, `admin_login.php`)
- Admin dashboard to view and delete reviews, and view wishlist entries (`admin_dashboard.php`)
- Add new products with image upload (`add_product.php`)

## Tech Stack

- PHP (procedural, `mysqli`)
- MySQL
- HTML/CSS (a separate stylesheet per page: `style.css`, `style1.css` … `style13.css`, `styles.css`, `style_admin.css`)
- Sessions (`session_start()`) for auth state

## Database Schema (inferred from queries)

Create a database named `glowtrust project` (or update `database.php` to match) with the following tables:

```sql
CREATE TABLE user (
  ID INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  skin_type VARCHAR(50) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

CREATE TABLE admin (
  A_ID INT AUTO_INCREMENT PRIMARY KEY,
  admin_name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

CREATE TABLE products (
  P_ID INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  type VARCHAR(100),
  skin_type VARCHAR(50),
  image_path VARCHAR(255)
);

CREATE TABLE review (
  review_ID INT AUTO_INCREMENT PRIMARY KEY,
  P_id INT NOT NULL,
  user_ID INT NOT NULL,
  rating INT NOT NULL,
  comment TEXT,
  date DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (P_id) REFERENCES products(P_ID),
  FOREIGN KEY (user_ID) REFERENCES user(ID)
);

CREATE TABLE wishlist (
  ID INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255),
  P_name VARCHAR(255),
  wish TEXT,
  user_ID INT NOT NULL,
  FOREIGN KEY (user_ID) REFERENCES user(ID)
);
```

> Note: This schema is reconstructed from the SQL used across the PHP files, since no `.sql` dump was included in the project. Column names/types should be double-checked against your actual database if one already exists.

## Setup

1. Install a local PHP + MySQL stack (e.g. XAMPP).
2. Copy this project folder into your server's web root (e.g. `htdocs/`).
3. Create the database and tables using the schema above (or your existing dump).
4. Update `database.php` if your DB credentials differ from the defaults:
   ```php
   $db_server = "localhost";
   $db_user   = "root";
   $db_pass   = "";
   $db_name   = "glowtrust project";
   ```
5. Make sure the `uploads/` folder is writable by the web server (used by `add_product.php` for product images).
6. Visit `welcome.php` in your browser to choose User or Admin, then register/login.
