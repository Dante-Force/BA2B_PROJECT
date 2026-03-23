-- schema_updates.sql for PWEB_MR_TCHOUA e-commerce
-- Run: mysql -u root -p BA2B < PHP/PROJECT/DATABASE/schema_updates.sql

-- 1. Add is_admin to users (for dashboard roles)
ALTER TABLE users ADD COLUMN is_admin TINYINT(1) DEFAULT 0;

-- 2. Create category table
CREATE TABLE IF NOT EXISTS category (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);

-- 3. Create products table (depends on category)
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    category_id INT,
    FOREIGN KEY (category_id) REFERENCES category(id)
);

-- 4. Rename orders to cart and add product_id FK
RENAME TABLE orders TO cart;
ALTER TABLE cart ADD COLUMN product_id INT;
ALTER TABLE cart ADD FOREIGN KEY (product_id) REFERENCES products(id);

-- 5. Create payment table (child of cart)
CREATE TABLE IF NOT EXISTS payment (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cart_id INT NOT NULL,
    method VARCHAR(50) NOT NULL,
    status VARCHAR(50) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cart_id) REFERENCES cart(id)
);

-- 6. Insert categories
INSERT IGNORE INTO category (name) VALUES 
('Electronics'), ('Agriculture'), ('Marketing'), ('Career'), ('Creative');

-- 7. Insert existing products with categories (map logically)
INSERT INTO products (name, price, image, category_id) VALUES
('Smartphone Pro', 299.00, '../ASSETS/desk.png', (SELECT id FROM category WHERE name='Electronics')),
('Gaming Laptop', 799.00, '../ASSETS/im.jpg', (SELECT id FROM category WHERE name='Electronics')),
('Agri Inspector Tool', 149.00, '../ASSETS/desk2.png', (SELECT id FROM category WHERE name='Agriculture')),
('Marketing Kit IT', 199.00, '../ASSETS/im5.jpg', (SELECT id FROM category WHERE name='Marketing')),
('Career Guide Book', 29.00, '../ASSETS/lap.png', (SELECT id FROM category WHERE name='Career')),
('Creative IT Suite', 399.00, '../ASSETS/desk2.png', (SELECT id FROM category WHERE name='Creative')),
('Cap IT Tool', 89.00, '../ASSETS/desk2.png', (SELECT id FROM category WHERE name='Marketing')),
('Photo Gear Cpu', 249.00, '../ASSETS/im3.jpg', (SELECT id FROM category WHERE name='Electronics'));

-- Note: Migrate existing cart: UPDATE cart SET product_id = (SELECT id FROM products WHERE name LIKE CONCAT('%', product_name, '%')) WHERE product_id IS NULL;

-- Create test admin user (change password!)
-- INSERT INTO users (username, email, password, is_admin) VALUES ('admin', 'admin@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1); -- password: password
