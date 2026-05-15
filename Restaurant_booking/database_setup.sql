
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin', 'chef') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE users MODIFY COLUMN role ENUM('user', 'admin', 'chef') DEFAULT 'user';


ALTER TABLE users ADD COLUMN phone VARCHAR(20) AFTER email;


CREATE TABLE IF NOT EXISTS restaurant_tables (
    id INT AUTO_INCREMENT PRIMARY KEY,
    table_label VARCHAR(50) NOT NULL,
    capacity INT NOT NULL,
    location ENUM('Main Hall', 'VIP', 'Patio', 'Group') NOT NULL,
    image VARCHAR(255),
    status ENUM('Available', 'Occupied', 'Reserved') DEFAULT 'Available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category ENUM('Local & Cultural Dishes', 'Continental & Fusion Dishes', 'Desserts', 'Drink', 'Food') NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE menu_items MODIFY COLUMN category ENUM('Local & Cultural Dishes', 'Continental & Fusion Dishes', 'Desserts', 'Drink', 'Food') NOT NULL;

CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    table_id INT NOT NULL,
    booking_datetime DATETIME NOT NULL,
    meal_type VARCHAR(50) NOT NULL,
    guests INT NOT NULL,
    special_requests TEXT,
    status ENUM('pending', 'confirmed', 'cancelled', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (table_id) REFERENCES restaurant_tables(id) ON DELETE CASCADE
);


ALTER TABLE bookings MODIFY COLUMN status ENUM('pending', 'confirmed', 'cancelled', 'completed') DEFAULT 'pending';

CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    username VARCHAR(100) NOT NULL,
    rating INT DEFAULT 5,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS pre_orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
    status ENUM('pending', 'confirmed', 'preparing', 'ready', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS pre_order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pre_order_id INT NOT NULL,
    menu_item_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pre_order_id) REFERENCES pre_orders(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE CASCADE
);


CREATE TABLE IF NOT EXISTS reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('chef_to_admin', 'admin_to_chef', 'general') DEFAULT 'general',
    priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
    status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    read_at TIMESTAMP NULL,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
);


CREATE TABLE IF NOT EXISTS kitchen_orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pre_order_id INT NOT NULL,
    chef_id INT,
    preparation_status ENUM('pending', 'in_progress', 'ready', 'served') DEFAULT 'pending',
    estimated_time INT DEFAULT 30, 
    actual_time INT NULL, 
    chef_notes TEXT,
    started_at TIMESTAMP NULL,
    completed_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pre_order_id) REFERENCES pre_orders(id) ON DELETE CASCADE,
    FOREIGN KEY (chef_id) REFERENCES users(id) ON DELETE SET NULL
);


CREATE TABLE IF NOT EXISTS notification_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    type ENUM('booking', 'order') NOT NULL,
    action ENUM('created', 'updated', 'cancelled', 'confirmed') NOT NULL,
    reference_id INT NOT NULL,
    email_sent BOOLEAN DEFAULT TRUE,
    sms_sent BOOLEAN DEFAULT TRUE,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);


INSERT INTO restaurant_tables (table_label, capacity, location) VALUES
('Table-1', 4, 'Main Hall'),
('Table-2', 4, 'Main Hall'),
('Table-3', 6, 'Main Hall'),
('Table-4', 4, 'Main Hall'),
('Table-5', 2, 'Main Hall'),
('Table-6', 4, 'Main Hall');

INSERT INTO restaurant_tables (table_label, capacity, location) VALUES
('VIP-1', 8, 'VIP'),
('VIP-2', 6, 'VIP'),
('VIP-3', 10, 'VIP');


INSERT INTO restaurant_tables (table_label, capacity, location) VALUES
('Patio-A', 4, 'Patio'),
('Patio-B', 4, 'Patio'),
('Patio-C', 2, 'Patio');


INSERT INTO restaurant_tables (table_label, capacity, location) VALUES
('Group-1', 12, 'Group'),
('Group-2', 15, 'Group');

INSERT INTO menu_items (name, category, price) VALUES
('Pasta', 'Food', 12.99),
('Pizza', 'Food', 15.99),
('Coffee', 'Drink', 3.99),
('Water', 'Drink', 1.99);


INSERT IGNORE INTO users (name, email, phone, password, role) VALUES
('Main Admin', 'admin@restaurant.com', '0911111111', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');


INSERT IGNORE INTO users (name, email, phone, password, role) VALUES
('Head Chef', 'chef@restaurant.com', '0912345678', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'chef');


INSERT IGNORE INTO users (name, email, phone, password, role) VALUES
('John Customer', 'user@restaurant.com', '0913333333', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');


CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    payment_reference VARCHAR(100) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    order_id INT NULL,
    booking_id INT NULL,
    payment_type ENUM('order', 'booking', 'deposit') NOT NULL,
    payment_method ENUM('telebirr', 'cbe', 'cash') NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    currency VARCHAR(3) DEFAULT 'ETB',
    status ENUM('pending', 'completed', 'failed', 'cancelled', 'expired') DEFAULT 'pending',
    transaction_id VARCHAR(255) NULL,
    payment_data JSON NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    expires_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES pre_orders(id) ON DELETE CASCADE,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
);