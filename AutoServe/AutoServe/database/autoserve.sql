CREATE DATABASE IF NOT EXISTS autoserve;
USE autoserve;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','staff') NOT NULL
);

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  description TEXT
);

CREATE TABLE services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  service_name VARCHAR(120) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  description TEXT
);

CREATE TABLE sales (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NULL,
  quantity INT NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  date DATETIME NOT NULL,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

CREATE TABLE inventory_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  action ENUM('stock_in','stock_out') NOT NULL,
  quantity INT NOT NULL,
  date DATETIME NOT NULL,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(120) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(40) NOT NULL,
  vehicle_type VARCHAR(80) NOT NULL,
  vehicle_model VARCHAR(120) NOT NULL,
  service VARCHAR(120) NOT NULL,
  booking_date DATE NOT NULL,
  notes TEXT,
  status VARCHAR(40) NOT NULL DEFAULT 'Pending'
);

INSERT INTO users (name,email,password,role) VALUES
('AutoServe Admin','admin@autoserve.local','$2y$12$sUaMd7EvgmYTQRaWCl.G.u25RfCx6DgwDqqoiEW8qLrTfB9lq5Ww2','admin'),
('AutoServe Staff','staff@autoserve.local','$2y$12$ytu50u.yonBhLdjJLCSQy.YlK5/Aqxx/dPljMe3XlMYOHpJPn4SPm','staff');

INSERT INTO products (name,price,stock,description) VALUES
('Engine Oil 5W-30',950.00,25,'Synthetic engine oil for sedans and SUVs.'),
('Oil Filter',320.00,40,'High-performance oil filter.'),
('Brake Fluid',280.00,30,'DOT 4 brake fluid.'),
('Air Filter',450.00,15,'Premium air intake filter.');

INSERT INTO services (service_name,price,description) VALUES
('Oil Change',1200.00,'Replace engine oil and inspect leakage points.'),
('Brake Check',900.00,'Inspect brake pads, rotor wear, and fluid level.'),
('General Tune-Up',1800.00,'Comprehensive checkup and tuning for performance.');

INSERT INTO bookings (customer_name,email,phone,vehicle_type,vehicle_model,service,booking_date,notes,status) VALUES
('Juan Dela Cruz','juan@example.com','09123456789','Sedan','Toyota Vios','Oil Change',CURDATE(),'Morning schedule preferred','Pending');