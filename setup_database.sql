CREATE DATABASE IF NOT EXISTS uts_kbp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE uts_kbp;
CREATE TABLE IF NOT EXISTS pencatatan_zis (
    id          INT(10)         NOT NULL AUTO_INCREMENT PRIMARY KEY,
    Nama        VARCHAR(255)    NOT NULL,
    Kontak      VARCHAR(15)     NULL DEFAULT NULL,
    Alamat      TEXT            NULL DEFAULT NULL,
    Jenis_ZIS   ENUM('Infaq','Sedekah','Zakat Mal','Zakat Fitrah','Fidyah','Zakat Produktif') NOT NULL,
    Nominal     DECIMAL(15,2) UNSIGNED NOT NULL DEFAULT '0.00',
    Satuan      ENUM('Rupiah','Kg Beras') NOT NULL DEFAULT 'Rupiah',
    Tanggal     DATE            NOT NULL,
    status      ENUM('pending','verified') NOT NULL DEFAULT 'pending',
    created_by  INT(10)         NULL DEFAULT NULL,
    verified_by INT(10)         NULL DEFAULT NULL,
    verified_at TIMESTAMP       NULL DEFAULT CURRENT_TIMESTAMP,
    created_at  TIMESTAMP       NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB; 

CREATE TABLE IF NOT EXISTS pengeluaran_kas (
    id          INT(10)         NOT NULL AUTO_INCREMENT PRIMARY KEY,
    Tanggal     DATE            NOT NULL,
    Keterangan  VARCHAR(500)    NOT NULL,
    Nominal     DECIMAL(15,2) UNSIGNED NOT NULL DEFAULT '0.00',
    Kategori    VARCHAR(100)    NULL DEFAULT NULL COMMENT 'Opsional: Operasional, Renovasi, dll',
    status      ENUM('pending','verified') NOT NULL DEFAULT 'pending',
    created_by  INT(10)         NULL DEFAULT NULL,
    verified_by INT(10)         NULL DEFAULT NULL,
    verified_at TIMESTAMP       NULL DEFAULT NULL,
    created_at  TIMESTAMP       NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
 
CREATE TABLE IF NOT EXISTS penyerahan_zakat (
    id              INT(10)         NOT NULL AUTO_INCREMENT PRIMARY KEY,
    Tanggal         DATE            NOT NULL,
    Jenis_Zakat     ENUM('Zakat Mal','Zakat Fitrah','Zakat Produktif','Fidyah') NOT NULL,
    Penerima        VARCHAR(255)    NOT NULL COMMENT 'Nama BAZNAS / Asnaf / Lembaga',
    Keterangan      VARCHAR(500)    NULL DEFAULT NULL,
    Nominal         DECIMAL(15,2) UNSIGNED NOT NULL DEFAULT '0.00',
    Satuan          ENUM('Rupiah','Kg Beras') NOT NULL DEFAULT 'Rupiah',
    status          ENUM('pending','verified') NOT NULL DEFAULT 'pending',
    created_by      INT(10)         NULL DEFAULT NULL,
    verified_by     INT(10)         NULL DEFAULT NULL,
    verified_at     TIMESTAMP       NULL DEFAULT NULL,
    created_at      TIMESTAMP       NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS users (
    id         INT(10)      NOT NULL AUTO_INCREMENT,
    nama       VARCHAR(255) NOT NULL,
    username   VARCHAR(100) NOT NULL,
    password   VARCHAR(255) NOT NULL,
    role       ENUM('amil','bendahara','ketua') NOT NULL DEFAULT 'bendahara',
    is_active  TINYINT(1)   NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`) USING BTREE,
	UNIQUE INDEX `username` (`username`) USING BTREE
) ENGINE=InnoDB;

INSERT INTO users (nama, username, password, role) VALUES
(
    'Ibrahim Ahkam (Amil / Petugas Lapangan)',
    'amil01',
    '$thefrontliner1',
    'amil'
),
(
    'Ustad Hanan Al-Ayubi (Bendahara Masjid / Ketua UPZIS)',
    'bendahara',
    '$themanager1',
    'bendahara'
),
(
    'H. Muhammad Sulaiman (Ketua DKM)',
    'ketua',
    '$thesupervisor1',
    'ketua'
)
ON DUPLICATE KEY UPDATE username = username;