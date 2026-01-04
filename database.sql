CREATE DATABASE booking_lapangan;
USE booking_lapangan;

-- USERS
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100),
  email VARCHAR(100),
  password VARCHAR(100),
  role ENUM('admin','user')
);

INSERT INTO users VALUES
(1,'Admin','admin@mail.com','admin','admin');

-- LAPANGAN
CREATE TABLE lapangan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100),
  deskripsi TEXT,
  harga INT,
  foto VARCHAR(100)
);

-- BOOKING
CREATE TABLE booking (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  lapangan_id INT,
  tanggal DATE,
  jam TIME,
  durasi INT,
  total INT,
  status VARCHAR(20)
);

CREATE TABLE pembayaran (
  id INT AUTO_INCREMENT PRIMARY KEY,
  booking_id INT,
  metode VARCHAR(50),
  bukti VARCHAR(100),
  status VARCHAR(30)
);
