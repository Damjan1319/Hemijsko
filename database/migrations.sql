-- Create database if not exists (run manually if needed)
-- CREATE DATABASE IF NOT EXISTS ratarnik CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ratarnik;

CREATE TABLE IF NOT EXISTS users (
	id INT AUTO_INCREMENT PRIMARY KEY,
	username VARCHAR(50) NOT NULL UNIQUE,
	full_name VARCHAR(120) NOT NULL,
	role ENUM('seller','owner') NOT NULL DEFAULT 'seller',
	password_hash VARCHAR(255) NOT NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS customers (
	id INT AUTO_INCREMENT PRIMARY KEY,
	first_name VARCHAR(80) NOT NULL,
	last_name VARCHAR(80) NOT NULL,
	phone VARCHAR(30) NULL,
	jmbg VARCHAR(20) NOT NULL UNIQUE,
	created_by INT NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	INDEX idx_customers_name (last_name, first_name),
	CONSTRAINT fk_customers_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS products (
	id INT AUTO_INCREMENT PRIMARY KEY,
	name VARCHAR(150) NOT NULL,
	price DECIMAL(12,2) NOT NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS sales (
	id INT AUTO_INCREMENT PRIMARY KEY,
	customer_id INT NOT NULL,
	product_id INT NOT NULL,
	total_price DECIMAL(12,2) NOT NULL,
	num_installments INT NOT NULL,
	start_date DATE NOT NULL,
	status ENUM('active','paid') NOT NULL DEFAULT 'active',
	seller_id INT NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	CONSTRAINT fk_sales_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
	CONSTRAINT fk_sales_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT,
	CONSTRAINT fk_sales_seller FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS installments (
	id INT AUTO_INCREMENT PRIMARY KEY,
	sale_id INT NOT NULL,
	installment_no INT NOT NULL,
	due_date DATE NOT NULL,
	amount DECIMAL(12,2) NOT NULL,
	amount_paid DECIMAL(12,2) NOT NULL DEFAULT 0,
	status ENUM('pending','partial','paid') NOT NULL DEFAULT 'pending',
	paid_at DATETIME NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	UNIQUE KEY uniq_sale_no (sale_id, installment_no),
	CONSTRAINT fk_installments_sale FOREIGN KEY (sale_id) REFERENCES sales(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS payments (
	id INT AUTO_INCREMENT PRIMARY KEY,
	sale_id INT NOT NULL,
	user_id INT NOT NULL,
	amount DECIMAL(12,2) NOT NULL,
	paid_on DATE NOT NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	CONSTRAINT fk_payments_sale FOREIGN KEY (sale_id) REFERENCES sales(id) ON DELETE CASCADE,
	CONSTRAINT fk_payments_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed users (passwords: owner123, seller123)
INSERT INTO users (username, full_name, role, password_hash) VALUES
	('vlasnik', 'Vlasnik Sistema', 'owner', '$2y$10$7c0fUPD9hMHTqKyu6eDS/evq6r8C2qC4lW9v88hV47E2xIO2Q6g4u'),
	('prodavac', 'Milan Prodavac', 'seller', '$2y$10$zSPO2rTQm8x9C5sWl0S8YOS3sH5xTf5cYzXlKx1m7q9r2qf0s7yRa'); 