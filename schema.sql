-- Schema with demo data
DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS equipment;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(150),
  password VARCHAR(255) NOT NULL,
  role VARCHAR(30) DEFAULT 'staff',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE equipment (
  id INT AUTO_INCREMENT PRIMARY KEY,
  equipment_code VARCHAR(80) UNIQUE NOT NULL,
  name VARCHAR(150) NOT NULL,
  location VARCHAR(120) DEFAULT NULL,
  status VARCHAR(30) DEFAULT 'available',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT DEFAULT NULL,
  equipment_id INT DEFAULT NULL,
  source VARCHAR(30) DEFAULT 'web',
  action VARCHAR(30) NOT NULL,
  notes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (equipment_id) REFERENCES equipment(id)
);

INSERT INTO users (name, email, password, role) VALUES
('Administrator','admin@example.com','changeme','admin');

INSERT INTO users (name, email, password, role) VALUES
('Juan Dela Cruz','juan@example.com','changeme','staff'),
('Maria Santos','maria@example.com','changeme','staff'),
('Ana Reyes','ana@example.com','changeme','staff'),
('Mark Villanueva','mark@example.com','changeme','staff');

INSERT INTO equipment (equipment_code, name, location) VALUES
('EQ-0001','Electric Drill','Maintenance Room'),
('EQ-0002','Safety Helmet','Storage Cabinet'),
('EQ-0003','Hammer','Toolbox 3'),
('EQ-0004','Measuring Tape','Toolbox 1'),
('EQ-0005','Safety Gloves','PPE Drawer');
