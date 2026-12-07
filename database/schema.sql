CREATE TABLE IF NOT EXISTS village_profile (
  id TINYINT UNSIGNED PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  district VARCHAR(120) NOT NULL,
  regency VARCHAR(120) NOT NULL,
  intro VARCHAR(350) NOT NULL,
  geography VARCHAR(350) NOT NULL,
  service_focus VARCHAR(350) NOT NULL,
  office_hours VARCHAR(180) NOT NULL,
  office_contact VARCHAR(180) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS destinations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(100) NOT NULL UNIQUE,
  name VARCHAR(140) NOT NULL,
  category ENUM('alam','budaya','lokal') NOT NULL,
  location VARCHAR(140) NOT NULL,
  summary VARCHAR(200) NOT NULL,
  description TEXT NOT NULL,
  route TEXT NOT NULL,
  tips TEXT NOT NULL,
  hours VARCHAR(120) NOT NULL,
  access_note VARCHAR(160) NOT NULL,
  image_file VARCHAR(100) NOT NULL,
  image_alt VARCHAR(180) NOT NULL,
  source_url VARCHAR(255) NOT NULL,
  featured TINYINT UNSIGNED NOT NULL DEFAULT 0,
  INDEX (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS officers (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(64) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS login_limits (
  address_hash CHAR(64) PRIMARY KEY,
  attempts INT UNSIGNED NOT NULL,
  window_start DATETIME NOT NULL,
  INDEX (window_start)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS residents (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nik CHAR(16) CHARACTER SET ascii COLLATE ascii_bin NOT NULL UNIQUE,
  name VARCHAR(120) NOT NULL,
  family_no CHAR(16) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  gender ENUM('L','P') NOT NULL,
  birth_date DATE NOT NULL,
  rt CHAR(3) NOT NULL,
  rw CHAR(3) NOT NULL,
  relationship ENUM('kepala','pasangan','anak','lainnya') NOT NULL,
  residence_status ENUM('tetap','sementara') NOT NULL,
  contact VARCHAR(25) NOT NULL,
  archived_at DATETIME NULL,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX (archived_at, rw, rt),
  INDEX (family_no)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS reports (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(120) NOT NULL,
  category ENUM('jalan','jembatan','lampu','fasilitas') NOT NULL,
  location VARCHAR(180) NOT NULL,
  rt CHAR(3) NOT NULL,
  rw CHAR(3) NOT NULL,
  urgency ENUM('rendah','sedang','tinggi') NOT NULL,
  description TEXT NOT NULL,
  reporter_name VARCHAR(120) NOT NULL,
  contact VARCHAR(100) NOT NULL,
  photo_mime VARCHAR(20) NULL,
  photo_data MEDIUMBLOB NULL,
  status ENUM('menunggu','diproses','selesai') NOT NULL DEFAULT 'menunggu',
  public_title VARCHAR(120) NOT NULL DEFAULT '',
  follow_up VARCHAR(800) NOT NULL DEFAULT '',
  updated_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (updated_by) REFERENCES officers(id),
  INDEX (status, category, id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
