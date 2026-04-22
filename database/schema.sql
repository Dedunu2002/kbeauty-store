-- =============================================
-- 🌸 HanBoSi Korean Fashion Store - Database
-- =============================================

CREATE DATABASE IF NOT EXISTS hanbosi_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hanbosi_store;

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    city VARCHAR(100),
    profile_pic VARCHAR(255) DEFAULT 'default-avatar.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Categories Table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products Table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(200) UNIQUE NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    sale_price DECIMAL(10,2) DEFAULT NULL,
    stock INT DEFAULT 0,
    sizes VARCHAR(255) DEFAULT NULL COMMENT 'Comma-separated: XS,S,M,L,XL',
    colors VARCHAR(255) DEFAULT NULL COMMENT 'Comma-separated color names',
    main_image VARCHAR(255),
    images TEXT COMMENT 'JSON array of image paths',
    is_featured TINYINT(1) DEFAULT 0,
    is_new TINYINT(1) DEFAULT 1,
    rating DECIMAL(3,2) DEFAULT 0,
    review_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Cart Table
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    size VARCHAR(20),
    color VARCHAR(50),
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Wishlist Table
CREATE TABLE wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_wishlist (user_id, product_id)
);

-- Orders Table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    status ENUM('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
    subtotal DECIMAL(10,2) NOT NULL,
    shipping_cost DECIMAL(10,2) DEFAULT 0,
    discount DECIMAL(10,2) DEFAULT 0,
    total DECIMAL(10,2) NOT NULL,
    shipping_name VARCHAR(100),
    shipping_address TEXT,
    shipping_city VARCHAR(100),
    shipping_phone VARCHAR(20),
    payment_method VARCHAR(50),
    payment_status ENUM('pending','paid','failed') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Order Items Table
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(200),
    quantity INT NOT NULL,
    size VARCHAR(20),
    color VARCHAR(50),
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- Reviews Table
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Coupons Table
CREATE TABLE coupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) UNIQUE NOT NULL,
    discount_type ENUM('percentage','fixed') DEFAULT 'percentage',
    discount_value DECIMAL(10,2) NOT NULL,
    min_order DECIMAL(10,2) DEFAULT 0,
    uses_left INT DEFAULT NULL,
    expires_at DATE,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =============================================
-- 🌸 Sample Data
-- =============================================

INSERT INTO categories (name, slug, description, image) VALUES
('Tops & Blouses', 'tops-blouses', 'Cute Korean-style tops and blouses', 'cat-tops.jpg'),
('Dresses', 'dresses', 'Flowy and adorable Korean dresses', 'cat-dresses.jpg'),
('Skirts', 'skirts', 'Trendy mini, midi and maxi skirts', 'cat-skirts.jpg'),
('Outerwear', 'outerwear', 'Cozy cardigans and stylish jackets', 'cat-outerwear.jpg'),
('Accessories', 'accessories', 'Hair clips, bags and jewelry', 'cat-accessories.jpg'),
('Sets & Co-ords', 'sets-coords', 'Matching Korean fashion sets', 'cat-sets.jpg');

INSERT INTO products (category_id, name, slug, description, price, sale_price, stock, sizes, colors, main_image, is_featured, is_new, rating, review_count) VALUES
(2, 'Cherry Blossom Slip Dress', 'cherry-blossom-slip-dress', 'A dreamy floral slip dress with delicate cherry blossom print. Perfect for spring outings and casual dates.', 4500.00, 3800.00, 45, 'XS,S,M,L', 'Pink,White,Lavender', 'dress-cherry.jpg', 1, 1, 4.8, 124),
(1, 'Puff Sleeve Lace Blouse', 'puff-sleeve-lace-blouse', 'Romantic puff-sleeve blouse with intricate lace details. A classic Korean feminine style staple.', 3200.00, NULL, 30, 'XS,S,M,L,XL', 'White,Cream,Baby Pink', 'blouse-puff.jpg', 1, 1, 4.6, 89),
(3, 'Pleated Pastel Midi Skirt', 'pleated-pastel-midi-skirt', 'Soft pleated midi skirt in gorgeous pastel shades. Effortlessly elegant and comfortable.', 3800.00, 2900.00, 60, 'XS,S,M,L', 'Mint,Lavender,Peach,Sky Blue', 'skirt-pleated.jpg', 1, 0, 4.9, 201),
(4, 'Oversized Knit Cardigan', 'oversized-knit-cardigan', 'Cozy oversized cardigan perfect for layering. A must-have in every Korean girl aesthetic wardrobe.', 5500.00, NULL, 25, 'S,M,L,XL', 'Cream,Pink,Grey,Sage', 'cardigan-knit.jpg', 1, 1, 4.7, 156),
(6, 'Floral Co-ord Set', 'floral-coord-set', 'Adorable matching top and skirt set with vintage floral pattern. Effortlessly chic.', 6800.00, 5500.00, 20, 'XS,S,M,L', 'Pink Floral,Blue Floral', 'set-floral.jpg', 1, 1, 4.5, 78),
(2, 'Kawaii Bear Hoodie Dress', 'kawaii-bear-hoodie-dress', 'Ultra cute hoodie dress with embroidered bear details. Comfy and adorable everyday look.', 4200.00, NULL, 35, 'S,M,L', 'Pink,Brown,Cream', 'dress-hoodie.jpg', 0, 1, 4.4, 67),
(1, 'Cottagecore Ruffle Top', 'cottagecore-ruffle-top', 'Dreamy ruffled top with delicate embroidery. Perfect for that soft cottagecore aesthetic.', 2800.00, 2200.00, 50, 'XS,S,M,L,XL', 'White,Sage Green,Lavender', 'top-ruffle.jpg', 0, 0, 4.3, 45),
(5, 'Pearl Hair Clip Set', 'pearl-hair-clip-set', 'Set of 6 elegant pearl hair clips. Complete your Korean aesthetic with these gorgeous accessories.', 1200.00, NULL, 100, NULL, 'Gold,Silver,Rose Gold', 'clips-pearl.jpg', 0, 1, 4.9, 312);

INSERT INTO coupons (code, discount_type, discount_value, min_order, uses_left, expires_at) VALUES
('WELCOME10', 'percentage', 10, 2000, 100, '2025-12-31'),
('SAKURA500', 'fixed', 500, 5000, 50, '2025-06-30'),
('NEWGIRL15', 'percentage', 15, 3000, 200, '2025-09-30');
