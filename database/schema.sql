-- Desa Marga Mulya — skema basis data
-- MySQL 8.0+ / MariaDB 10.6+
-- Semua konten situs publik dibaca dari tabel di bawah ini.

SET NAMES utf8mb4;
SET time_zone = '+07:00';

CREATE DATABASE IF NOT EXISTS desa_marga_mulya
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE desa_marga_mulya;

DROP TABLE IF EXISTS berkas;
DROP TABLE IF EXISTS layanan;
DROP TABLE IF EXISTS pesan;
DROP TABLE IF EXISTS agenda;
DROP TABLE IF EXISTS potensi;
DROP TABLE IF EXISTS umkm;
DROP TABLE IF EXISTS galeri;
DROP TABLE IF EXISTS berita;
DROP TABLE IF EXISTS statistik;
DROP TABLE IF EXISTS aparatur;
DROP TABLE IF EXISTS halaman;
DROP TABLE IF EXISTS pengaturan;
DROP TABLE IF EXISTS users;

-- Sesi disimpan di basis data agar tetap sah di hosting serverless, tempat
-- sistem berkas tidak dibagi antar-instance.
CREATE TABLE sesi (
  id         CHAR(128) PRIMARY KEY,
  data       MEDIUMTEXT NOT NULL,
  diperbarui INT UNSIGNED NOT NULL,
  INDEX idx_diperbarui (diperbarui)
) ENGINE=InnoDB;

CREATE TABLE users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama          VARCHAR(80)  NOT NULL,
  email         VARCHAR(160) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  peran         ENUM('admin','editor') NOT NULL DEFAULT 'editor',
  dibuat_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE pengaturan (
  kunci      VARCHAR(60) PRIMARY KEY,
  nilai      TEXT NOT NULL,
  keterangan VARCHAR(160) NOT NULL DEFAULT ''
) ENGINE=InnoDB;

CREATE TABLE halaman (
  id      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug    VARCHAR(60) NOT NULL UNIQUE,
  judul   VARCHAR(160) NOT NULL,
  isi     MEDIUMTEXT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE aparatur (
  id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama           VARCHAR(120) NOT NULL,
  jabatan        VARCHAR(120) NOT NULL,
  jenis_kelamin  ENUM('L','P') NOT NULL DEFAULT 'L',
  pendidikan     VARCHAR(40)  NOT NULL DEFAULT '',
  status         VARCHAR(40)  NOT NULL DEFAULT 'Aktif',
  urutan         SMALLINT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

-- Statistik desa dikelompokkan per tema (grup). Dipakai untuk peta lahan,
-- grafik kependudukan, pertanian, dan tabel data desa.
CREATE TABLE statistik (
  id      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  grup    VARCHAR(40)  NOT NULL,
  label   VARCHAR(120) NOT NULL,
  nilai   DECIMAL(14,2) NOT NULL DEFAULT 0,
  satuan  VARCHAR(20)  NOT NULL DEFAULT '',
  catatan VARCHAR(160) NOT NULL DEFAULT '',
  sumber  VARCHAR(200) NOT NULL DEFAULT '',
  urutan  SMALLINT NOT NULL DEFAULT 0,
  INDEX idx_grup (grup, urutan)
) ENGINE=InnoDB;

CREATE TABLE berita (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug       VARCHAR(160) NOT NULL UNIQUE,
  judul      VARCHAR(200) NOT NULL,
  ringkasan  VARCHAR(320) NOT NULL DEFAULT '',
  isi        MEDIUMTEXT NOT NULL,
  kategori   VARCHAR(60)  NOT NULL DEFAULT 'Kabar Desa',
  gambar     VARCHAR(255) NOT NULL DEFAULT '',
  gambar_kredit VARCHAR(200) NOT NULL DEFAULT '',
  penulis    VARCHAR(80)  NOT NULL DEFAULT 'Admin Desa',
  sumber     VARCHAR(255) NOT NULL DEFAULT '',
  status     ENUM('terbit','draf') NOT NULL DEFAULT 'draf',
  terbit_at  DATETIME NOT NULL,
  dibuat_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_terbit (status, terbit_at)
) ENGINE=InnoDB;

CREATE TABLE galeri (
  id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  judul     VARCHAR(160) NOT NULL,
  kategori  VARCHAR(60)  NOT NULL DEFAULT 'Kegiatan',
  gambar    VARCHAR(255) NOT NULL,
  keterangan VARCHAR(255) NOT NULL DEFAULT '',
  kredit    VARCHAR(200) NOT NULL DEFAULT '',
  tanggal   DATE NOT NULL,
  urutan    SMALLINT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE umkm (
  id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama      VARCHAR(160) NOT NULL,
  pemilik   VARCHAR(120) NOT NULL DEFAULT '',
  kategori  VARCHAR(60)  NOT NULL DEFAULT 'Kuliner',
  deskripsi VARCHAR(600) NOT NULL DEFAULT '',
  harga     VARCHAR(80)  NOT NULL DEFAULT '',
  kontak    VARCHAR(60)  NOT NULL DEFAULT '',
  alamat    VARCHAR(160) NOT NULL DEFAULT '',
  gambar    VARCHAR(255) NOT NULL DEFAULT '',
  unggulan  TINYINT(1) NOT NULL DEFAULT 0,
  urutan    SMALLINT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE potensi (
  id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama      VARCHAR(160) NOT NULL,
  kategori  VARCHAR(60)  NOT NULL DEFAULT 'Pertanian',
  ringkasan VARCHAR(320) NOT NULL DEFAULT '',
  deskripsi TEXT NOT NULL,
  angka     VARCHAR(40) NOT NULL DEFAULT '',
  satuan    VARCHAR(40) NOT NULL DEFAULT '',
  gambar    VARCHAR(255) NOT NULL DEFAULT '',
  urutan    SMALLINT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

-- Kartu bergambar di beranda. Isi, gambar, dan tautannya dikelola lewat CMS.
CREATE TABLE kartu (
  id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  judul     VARCHAR(120) NOT NULL,
  keterangan VARCHAR(200) NOT NULL DEFAULT '',
  gambar    VARCHAR(255) NOT NULL DEFAULT '',
  kredit    VARCHAR(200) NOT NULL DEFAULT '',
  tautan    VARCHAR(160) NOT NULL DEFAULT '/',
  urutan    SMALLINT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE agenda (
  id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  judul     VARCHAR(200) NOT NULL,
  tanggal   DATE NOT NULL,
  waktu     VARCHAR(60) NOT NULL DEFAULT '',
  lokasi    VARCHAR(160) NOT NULL DEFAULT '',
  deskripsi VARCHAR(600) NOT NULL DEFAULT ''
) ENGINE=InnoDB;

CREATE TABLE berkas (
  id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama      VARCHAR(180) NOT NULL,
  mime      VARCHAR(90)  NOT NULL,
  ukuran    INT UNSIGNED NOT NULL DEFAULT 0,
  isi       MEDIUMBLOB NOT NULL,
  dibuat_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE layanan (
  id      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama    VARCHAR(160) NOT NULL,
  syarat  TEXT NOT NULL,
  durasi  VARCHAR(60) NOT NULL DEFAULT '',
  biaya   VARCHAR(60) NOT NULL DEFAULT 'Gratis',
  urutan  SMALLINT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE pesan (
  id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama      VARCHAR(120) NOT NULL,
  email     VARCHAR(160) NOT NULL DEFAULT '',
  telepon   VARCHAR(40)  NOT NULL DEFAULT '',
  subjek    VARCHAR(160) NOT NULL,
  isi       TEXT NOT NULL,
  dibuat_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  dibaca    TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB;
