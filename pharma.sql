-- PharmaPlus — Database Schema
-- Designed for Online Pharmacy Ordering System

CREATE DATABASE IF NOT EXISTS pharma;
USE pharma;

-- 1. Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Categories Table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- 2a. Sub-Categories Table
CREATE TABLE IF NOT EXISTS sub_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 3. Brands Table
CREATE TABLE IF NOT EXISTS brands (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- 4. Products Table (Medicines)
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    stock INT DEFAULT 0,
    image VARCHAR(255),
    prescription_required BOOLEAN DEFAULT FALSE,
    category_id INT,
    subcategory_id INT,
    brand_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (subcategory_id) REFERENCES sub_categories(id) ON DELETE SET NULL,
    FOREIGN KEY (brand_id) REFERENCES brands(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 5. Cart Table
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 6. Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('Pending', 'Approved', 'Delivered', 'Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 7. Order Items Table
-- NOTE: product_id must be NULL to allow ON DELETE SET NULL FK constraint
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 8. Prescriptions Table
CREATE TABLE IF NOT EXISTS prescriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_id INT,
    image_path VARCHAR(255) NOT NULL,
    status ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Pending',
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 11. Blogs Table
CREATE TABLE IF NOT EXISTS blogs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    category VARCHAR(100) NOT NULL DEFAULT 'Health Today',
    excerpt TEXT,
    content LONGTEXT,
    author VARCHAR(100) DEFAULT 'PharmaPlus Team',
    image VARCHAR(255),
    read_time INT DEFAULT 5,
    views INT DEFAULT 0,
    status ENUM('Published','Draft') DEFAULT 'Published',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Sample Blog Posts
INSERT INTO blogs (title, slug, category, excerpt, author, image, read_time, views, status) VALUES
('10 Foods That Naturally Lower Blood Sugar', '10-foods-lower-blood-sugar', 'Chronic Ailments', 'Discover how everyday foods can help manage diabetes naturally without medication.', 'Dr. Priya Sharma', 'assets/img/blog1.jpg', 6, 1240, 'Published'),
('How to Read a Medicine Label Correctly', 'how-to-read-medicine-label', 'Health Today', 'Understanding dosage, expiry dates, and warnings on medicine packaging can save lives.', 'Dr. Rahul Mehta', 'assets/img/blog2.jpg', 4, 987, 'Published'),
('5 Home Remedies for Acidity Relief', '5-home-remedies-acidity', 'Home Remedies', 'Simple kitchen ingredients that provide fast relief from acid reflux and heartburn.', 'Dr. Anita Patel', 'assets/img/blog3.jpg', 5, 2340, 'Published'),
('Best Exercises for a Healthy Heart', 'best-exercises-healthy-heart', 'Wellness', 'Cardiologists recommend these simple exercises to strengthen your heart and reduce risk.', 'Dr. Suresh Kumar', 'assets/img/blog4.jpg', 7, 1876, 'Published'),
('Understanding Your Cholesterol Report', 'understanding-cholesterol-report', 'Research & Insights', 'A complete guide to reading your lipid profile and what the numbers mean for you.', 'Dr. Priya Sharma', 'assets/img/blog5.jpg', 8, 654, 'Published'),
('Monsoon Health Tips: Stay Safe This Season', 'monsoon-health-tips', 'Lifestyle', 'Essential precautions to keep infections, dengue, and typhoid at bay during rains.', 'PharmaPlus Team', 'assets/img/blog6.jpg', 5, 3201, 'Published'),
('Everything About Vitamin D Deficiency', 'vitamin-d-deficiency-guide', 'Conditions', 'Symptoms, causes, tests, and treatment options for the most common deficiency in India.', 'Dr. Rahul Mehta', 'assets/img/blog6.jpg', 9, 2145, 'Published'),
('A Founder''s Vision: Healthcare for Everyone', 'founders-vision-healthcare', 'Founders Desk', 'How PharmaPlus started with a mission to make quality medicines accessible to all.', 'CEO, PharmaPlus', 'assets/img/blog1.jpg', 6, 432, 'Published'),
('Managing Stress in the Modern World', 'managing-stress-modern-world', 'Mental Wellness', 'Practical strategies for reducing anxiety and improving mental well-being in daily life.', 'Dr. Anita Patel', 'assets/img/blog2.jpg', 7, 1543, 'Published'),
('Baby''s First Year: Vaccination Schedule', 'baby-vaccination-schedule', 'Baby Care', 'Complete guide to all vaccines your infant needs in the first 12 months.', 'Dr. Suresh Kumar', 'assets/img/blog3.jpg', 6, 2890, 'Published'),
('Women''s Health: PCOS Explained Simply', 'pcos-explained', 'Women''s Health', 'Clear answers to the most common questions about Polycystic Ovary Syndrome.', 'Dr. Priya Sharma', 'assets/img/blog4.jpg', 8, 3456, 'Published'),
('Top 7 Superfoods for Immunity', 'top-superfoods-immunity', 'Wellness', 'Nutritional powerhouses that boost your immune system and fight infections naturally.', 'PharmaPlus Team', 'assets/img/blog5.jpg', 5, 4120, 'Published');

-- 9. Coupons Table
CREATE TABLE IF NOT EXISTS coupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    discount_percent DECIMAL(5, 2) NOT NULL,
    min_order_value DECIMAL(10, 2) DEFAULT 0.00,
    max_discount DECIMAL(10, 2) DEFAULT 0.00,
    expiry_date DATE,
    status ENUM('Active', 'Expired', 'Disabled') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 10. Offers Table (For Banners)
CREATE TABLE IF NOT EXISTS offers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    subtitle VARCHAR(255),
    image_path VARCHAR(255),
    link_url VARCHAR(255),
    status ENUM('Active', 'Inactive') DEFAULT 'Active'
) ENGINE=InnoDB;

-- ==========================================
-- SAMPLE DATA SEEDING
-- ==========================================

-- Categories
INSERT INTO categories (name) VALUES 
('Personal Care'), 
('Healthcare Devices'), 
('Vitamins & Supplements'), 
('Diabetes Care');

-- Sub-Categories
INSERT INTO sub_categories (category_id, name) VALUES 
(1, 'Skin Care'), 
(1, 'Hair Care'), 
(2, 'Oxygen Supplies'), 
(2, 'Oximeters'), 
(3, 'Multi Vitamins'), 
(4, 'Glucometers');

-- Brands
INSERT INTO brands (name) VALUES 
('Sun Pharma'), 
('Cipla'), 
('Himalaya'), 
('Cetaphil'), 
('Dr. Reddy\'s'), 
('Johnson\'s'), 
('MuscleBlaze'),
('Accu-Check');

-- Products
INSERT INTO products (name, description, price, stock, image, prescription_required, category_id, subcategory_id, brand_id) VALUES 
('Metformin 500mg Tablets', 'Used to treat type 2 diabetes.', 85.00, 500, 'assets/img/product.png', 1, 4, NULL, 1),
('Vitamin C 1000mg', 'Immunity booster.', 199.00, 1000, 'assets/img/product.png', 0, 3, 5, 3),
('Paracetamol 650mg', 'Pain reliever.', 28.00, 2000, 'assets/img/product.png', 0, 1, NULL, 2),
('Cetaphil Cream', 'Moisturizer for sensitive skin.', 399.00, 150, 'assets/img/product.png', 0, 1, 1, 4),
('Omeprazole 20mg', 'Reduces stomach acid.', 55.00, 300, 'assets/img/product.png', 1, 1, NULL, 5),
('Baby Powder 200g', 'Gentle talc-free baby powder.', 145.00, 400, 'assets/img/product.png', 0, 1, 1, 6),
('Whey Protein 1kg', 'Muscle building supplement.', 1299.00, 80, 'assets/img/product.png', 0, 3, NULL, 7);

-- Coupons
INSERT INTO coupons (code, discount_percent, min_order_value, max_discount, expiry_date) VALUES 
('HEALTH10', 10.00, 500.00, 200.00, '2026-12-31'),
('SAVE50', 50.00, 1000.00, 500.00, '2026-06-30'),
('FIRSTPHARMA', 20.00, 0.00, 150.00, '2026-12-31');

-- Offers
INSERT INTO offers (title, subtitle, image_path) VALUES 
('Flat 20% Off', 'On all Healthcare Devices', 'assets/img/hero.png'),
('Monsoon Sale', 'Vitamins & Supplements starting at ₹99', 'assets/img/hero.png');
