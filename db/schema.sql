-- ═══════════════════════════════════════════
--  TRANSIT DATABASE SCHEMA
--  Import this file in cPanel > phpMyAdmin
-- ═══════════════════════════════════════════

CREATE DATABASE IF NOT EXISTS transit_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE transit_db;

-- Admin users
CREATE TABLE IF NOT EXISTS admin_users (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Create the first administrator securely from /admin/setup.php after import.

-- Stations
CREATE TABLE IF NOT EXISTS stations (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name_ar     VARCHAR(200) NOT NULL,
  name_en     VARCHAR(200),
  address     VARCHAR(255),
  region      VARCHAR(100),
  city        VARCHAR(100),
  lat         DECIMAL(10,7) NOT NULL,
  lng         DECIMAL(10,7) NOT NULL,
  services    TEXT,
  map_url     VARCHAR(500),
  status      ENUM('active','inactive','coming') DEFAULT 'active',
  created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at  DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
CREATE INDEX idx_stations_status_region ON stations(status, region);
CREATE INDEX idx_stations_city ON stations(city);

-- Leasing units
CREATE TABLE IF NOT EXISTS leasing_units (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  station_id   INT,
  unit_code    VARCHAR(50),
  title_ar     VARCHAR(200),
  title_en     VARCHAR(200),
  category     VARCHAR(100),
  area         DECIMAL(8,2),
  price        DECIMAL(10,2),
  status       ENUM('available','rented','reserved') DEFAULT 'available',
  description  TEXT,
  image        VARCHAR(255),
  lat          DECIMAL(10,7),
  lng          DECIMAL(10,7),
  created_at   DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (station_id) REFERENCES stations(id) ON DELETE SET NULL
);
CREATE INDEX idx_units_status_category ON leasing_units(status, category);
CREATE INDEX idx_units_station ON leasing_units(station_id);

-- Site settings
CREATE TABLE IF NOT EXISTS settings (
  key_name  VARCHAR(100) PRIMARY KEY,
  value     TEXT,
  label     VARCHAR(200)
);

-- Customer contact, leasing and career requests
CREATE TABLE IF NOT EXISTS inquiries (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  type ENUM('contact','leasing','career') NOT NULL DEFAULT 'contact',
  name VARCHAR(150) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(50),
  subject VARCHAR(200),
  message TEXT,
  details TEXT,
  status ENUM('new','in_progress','closed') NOT NULL DEFAULT 'new',
  ip_hash CHAR(64),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_inquiries_status_created (status, created_at),
  INDEX idx_inquiries_type (type)
);

INSERT INTO settings (key_name, value, label) VALUES
('stations_count', '105', 'إجمالي المحطات'),
('active_stations', '88', 'المحطات النشطة'),
('regions_count', '9', 'عدد المناطق'),
('target_2028', '200', 'هدف 2028')
ON DUPLICATE KEY UPDATE key_name=key_name;
