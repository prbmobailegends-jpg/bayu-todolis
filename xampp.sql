CREATE DATABASE todo_sederhana;
USE todo_sederhana;

CREATE TABLE daftar_tugas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_tugas VARCHAR(100) NOT NULL,
  status ENUM('Belum','Selesai') DEFAULT 'Belum',
  tanggal DATE
);