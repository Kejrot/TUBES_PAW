CREATE DATABASE IF NOT EXISTS db_poultrystock
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE db_poultrystock;

CREATE TABLE IF NOT EXISTS users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('owner', 'admin', 'produksi') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS suppliers (
    id_supplier INT AUTO_INCREMENT PRIMARY KEY,
    nama_supplier VARCHAR(100) NOT NULL,
    alamat TEXT,
    no_telepon VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS bahan_baku (
    id_bahan INT AUTO_INCREMENT PRIMARY KEY,
    nama_bahan VARCHAR(100) NOT NULL,
    jenis_bahan VARCHAR(50) NOT NULL,
    satuan VARCHAR(20) NOT NULL,
    stok_ekor INT DEFAULT 0,
    stok_kg DECIMAL(12,2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS penerimaan (
    id_penerimaan INT AUTO_INCREMENT PRIMARY KEY,
    kode_penerimaan VARCHAR(30) NOT NULL UNIQUE,
    id_supplier INT NOT NULL,
    id_user INT NOT NULL,
    tanggal DATE NOT NULL,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_supplier) REFERENCES suppliers(id_supplier),
    FOREIGN KEY (id_user) REFERENCES users(id_user)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS detail_penerimaan (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_penerimaan INT NOT NULL,
    id_bahan INT NOT NULL,
    jumlah_diterima INT DEFAULT 0,
    berat_diterima DECIMAL(12,2) DEFAULT 0,
    FOREIGN KEY (id_penerimaan) REFERENCES penerimaan(id_penerimaan),
    FOREIGN KEY (id_bahan) REFERENCES bahan_baku(id_bahan)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS kematian_ayam (
    id_kematian INT AUTO_INCREMENT PRIMARY KEY,
    id_detail INT NOT NULL,
    jumlah_mati INT NOT NULL,
    tanggal_catat DATE NOT NULL,
    keterangan TEXT,
    FOREIGN KEY (id_detail) REFERENCES detail_penerimaan(id_detail)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS produk (
    id_produk INT AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(100) NOT NULL,
    kategori VARCHAR(50),
    satuan VARCHAR(20) DEFAULT 'kg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS produksi (
    id_produksi INT AUTO_INCREMENT PRIMARY KEY,
    kode_produksi VARCHAR(30) NOT NULL UNIQUE,
    id_user INT NOT NULL,
    tanggal DATE NOT NULL,
    target_produksi DECIMAL(12,2) DEFAULT 0,
    total_bahan DECIMAL(12,2) DEFAULT 0,
    total_hasil DECIMAL(12,2) DEFAULT 0,
    yield_produksi DECIMAL(8,2) DEFAULT 0,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id_user)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pemakaian_bahan_baku (
    id_pemakaian INT AUTO_INCREMENT PRIMARY KEY,
    id_produksi INT NOT NULL,
    id_bahan INT NOT NULL,
    jumlah_ekor INT DEFAULT 0,
    berat_kg DECIMAL(12,2) DEFAULT 0,
    FOREIGN KEY (id_produksi) REFERENCES produksi(id_produksi),
    FOREIGN KEY (id_bahan) REFERENCES bahan_baku(id_bahan)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS hasil_produksi (
    id_hasil INT AUTO_INCREMENT PRIMARY KEY,
    id_produksi INT NOT NULL,
    id_produk INT NOT NULL,
    berat_hasil DECIMAL(12,2) NOT NULL,
    kualitas ENUM('normal', 'menurun') DEFAULT 'normal',
    FOREIGN KEY (id_produksi) REFERENCES produksi(id_produksi),
    FOREIGN KEY (id_produk) REFERENCES produk(id_produk)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS kondisi_produk (
    id_kondisi INT AUTO_INCREMENT PRIMARY KEY,
    id_hasil INT NOT NULL,
    berat_produk DECIMAL(12,2) NOT NULL,
    kondisi ENUM('rusak', 'menurun') NOT NULL,
    alasan TEXT,
    status_penanganan ENUM(
        'menunggu', 'diolah_ulang', 'selesai', 'tidak_dapat_diolah'
    ) DEFAULT 'menunggu',
    tanggal_catat DATE NOT NULL,
    FOREIGN KEY (id_hasil) REFERENCES hasil_produksi(id_hasil)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pengolahan_ulang (
    id_pengolahan INT AUTO_INCREMENT PRIMARY KEY,
    id_kondisi INT NOT NULL,
    id_produk_tujuan INT NOT NULL,
    berat_awal DECIMAL(12,2) NOT NULL,
    berat_hasil_ulang DECIMAL(12,2) NOT NULL,
    tanggal DATE NOT NULL,
    keterangan TEXT,
    FOREIGN KEY (id_kondisi) REFERENCES kondisi_produk(id_kondisi),
    FOREIGN KEY (id_produk_tujuan) REFERENCES produk(id_produk)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS stok_produk (
    id_stok INT AUTO_INCREMENT PRIMARY KEY,
    id_produk INT NOT NULL,
    kualitas ENUM('normal', 'menurun') DEFAULT 'normal',
    jumlah_kg DECIMAL(12,2) DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unik_produk_kualitas (id_produk, kualitas),
    FOREIGN KEY (id_produk) REFERENCES produk(id_produk)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS riwayat_aktivitas (
    id_aktivitas INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NULL,
    aktivitas TEXT NOT NULL,
    tanggal_aktivitas TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id_user)
        ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO produk (nama_produk, kategori, satuan) VALUES
('Ayam Utuh', 'Utuh', 'kg'),
('Dada Ayam', 'Potongan', 'kg'),
('Paha Ayam', 'Potongan', 'kg'),
('Sayap Ayam', 'Potongan', 'kg'),
('Ceker Ayam', 'Potongan', 'kg'),
('Kepala Ayam', 'Potongan', 'kg');
