-- GHURBO — database schema (v2: adds admin panel + payments + contact)
-- Import this fresh: it drops old tables first, so it's safe to re-run.

CREATE DATABASE IF NOT EXISTS ghurbo_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ghurbo_db;

DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS destinations;
DROP TABLE IF EXISTS contact_messages;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS admins;

CREATE TABLE users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE admins (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE destinations (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(120) NOT NULL,
    location    VARCHAR(120) NOT NULL,
    description TEXT,
    price       DECIMAL(10,2) NOT NULL,
    duration    VARCHAR(60) DEFAULT '3 Days, 2 Nights',
    rating      DECIMAL(2,1) DEFAULT 4.5,
    image       VARCHAR(255) DEFAULT 'hero.jpg',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE bookings (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    user_id        INT NOT NULL,
    destination_id INT NOT NULL,
    travel_date    DATE NOT NULL,
    guests         INT NOT NULL DEFAULT 1,
    total_price    DECIMAL(10,2) NOT NULL,
    status         ENUM('pending','confirmed','rejected','cancelled') DEFAULT 'pending',
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE
);

CREATE TABLE payments (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    booking_id   INT NOT NULL,
    amount       DECIMAL(10,2) NOT NULL,
    method       VARCHAR(40) DEFAULT 'Cash on Arrival',
    status       ENUM('pending','paid','refunded') DEFAULT 'pending',
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
);

CREATE TABLE contact_messages (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL,
    message    TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample destinations
INSERT INTO destinations (name, location, description, price, duration, rating, image) VALUES
('Cox''s Bazar Sea Retreat', 'Cox''s Bazar, Bangladesh', 'Wake up to the world''s longest natural sea beach. Includes a sunset boat ride and fresh seafood dinner.', 4500.00, '3 Days, 2 Nights', 4.7, 'hero.jpg'),
('Sundarbans Mangrove Expedition', 'Khulna, Bangladesh', 'A two-day boat safari through the mangrove forest, tracking wildlife along tidal creeks.', 6200.00, '2 Days, 1 Night', 4.6, 'hero.jpg'),
('Sylhet Tea Garden Trail', 'Sylhet, Bangladesh', 'Walk between rolling tea estates, visit Ratargul swamp forest, and stay in a garden bungalow.', 3800.00, '3 Days, 2 Nights', 4.5, 'hero.jpg'),
('Saint Martin Island Getaway', 'Saint Martin''s Island, Bangladesh', 'Snorkel the coral reef and camp under open sky on Bangladesh''s only coral island.', 5300.00, '3 Days, 2 Nights', 4.8, 'hero.jpg'),
('Bandarban Hill Trek', 'Bandarban, Bangladesh', 'Trek to Nilgiri and Boga Lake through the Chittagong Hill Tracts with a local guide.', 4100.00, '4 Days, 3 Nights', 4.6, 'hero.jpg'),
('Sajek Valley Cloud Retreat', 'Sajek, Rangamati, Bangladesh', 'Stay above the clouds in Sajek''s hillside cottages, with a sunrise viewpoint hike included.', 3600.00, '2 Days, 1 Night', 4.7, 'hero.jpg');

-- Default admin login: admin@ghurbo.com / admin123
INSERT INTO admins (name, email, password) VALUES
('Ghurbo Admin', 'admin@ghurbo.com', '$2b$10$bN2Z3oFzBWlIJTA.pX2Wr.PclNhVdVm.94wfEL..6w/95nK7ypFcW');
