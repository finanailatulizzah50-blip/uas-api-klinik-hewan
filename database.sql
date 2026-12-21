CREATE DATABASE IF NOT EXISTS klinik_hewan
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE klinik_hewan;

DROP TABLE IF EXISTS visits;
DROP TABLE IF EXISTS pets;
DROP TABLE IF EXISTS owners;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  full_name VARCHAR(100) NOT NULL,
  role ENUM('resepsionis','dokter') NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT chk_username CHECK (CHAR_LENGTH(username) BETWEEN 3 AND 50)
) ENGINE=InnoDB;

CREATE TABLE owners (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NOT NULL UNIQUE,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT chk_owner_name CHECK (CHAR_LENGTH(name) BETWEEN 2 AND 100),
  CONSTRAINT chk_owner_phone CHECK (phone REGEXP '^[0-9 +()-]{8,20}$')
) ENGINE=InnoDB;

CREATE INDEX idx_owners_phone ON owners(phone);

CREATE TABLE pets (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  owner_id INT UNSIGNED NOT NULL,
  name VARCHAR(100) NOT NULL,
  species VARCHAR(50) NOT NULL,
  age_years DECIMAL(4,1) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_pets_owner FOREIGN KEY (owner_id) REFERENCES owners(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_pet_name CHECK (CHAR_LENGTH(name) BETWEEN 1 AND 100),
  CONSTRAINT chk_pet_age CHECK (age_years IS NULL OR age_years >= 0)
) ENGINE=InnoDB;

CREATE INDEX idx_pets_name ON pets(name);
CREATE INDEX idx_pets_owner ON pets(owner_id);

CREATE TABLE visits (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  pet_id INT UNSIGNED NOT NULL,
  complaint TEXT NOT NULL,
  urgency ENUM('rendah','sedang','darurat') NOT NULL DEFAULT 'rendah',
  ai_summary VARCHAR(500) NULL,
  ai_suggested_urgency ENUM('rendah','sedang','darurat') NULL,
  ai_reviewed TINYINT(1) NOT NULL DEFAULT 0,
  status ENUM('menunggu','diperiksa','selesai','batal') NOT NULL DEFAULT 'menunggu',
  cancellation_reason VARCHAR(255) NULL,
  cancelled_at DATETIME NULL,
  cancelled_by INT UNSIGNED NULL,
  arrived_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  status_updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by INT UNSIGNED NOT NULL,
  CONSTRAINT fk_visits_pet FOREIGN KEY (pet_id) REFERENCES pets(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_visits_creator FOREIGN KEY (created_by) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_visits_canceller FOREIGN KEY (cancelled_by) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_complaint CHECK (CHAR_LENGTH(complaint) BETWEEN 3 AND 5000)
) ENGINE=InnoDB;

CREATE INDEX idx_visits_status ON visits(status);
CREATE INDEX idx_visits_arrived ON visits(arrived_at);
CREATE INDEX idx_visits_urgency ON visits(urgency);
CREATE INDEX idx_visits_pet ON visits(pet_id);

INSERT INTO users (username,password_hash,full_name,role) VALUES
('admin','$2y$10$AhWwYQCLzdSEPDK7q5F8BOFSqHv5LRlqpeBFrL64YMLhEABABDS66','Carol Petugas','resepsionis'),
('dokter','$2y$10$AhWwYQCLzdSEPDK7q5F8BOFSqHv5LRlqpeBFrL64YMLhEABABDS66','Dokter Klinik','dokter');

INSERT IGNORE INTO owners (name,phone) VALUES
('Budi Santoso','081234567890'),
('Siti Rahma','085612345678'),
('Andi Pratama','082198765432');

INSERT INTO pets (owner_id,name,species,age_years) VALUES
((SELECT id FROM owners WHERE phone='081234567890'),'Milo','Kucing',3.0),
((SELECT id FROM owners WHERE phone='085612345678'),'Coco','Anjing',5.0),
((SELECT id FROM owners WHERE phone='082198765432'),'Nana','Kelinci',1.5),
((SELECT id FROM owners WHERE phone='081234567890'),'Milo','Kucing',2.0);

INSERT INTO visits (pet_id,complaint,urgency,ai_summary,ai_suggested_urgency,ai_reviewed,status,arrived_at,created_by) VALUES
((SELECT id FROM pets WHERE name='Milo' AND owner_id=(SELECT id FROM owners WHERE phone='081234567890') LIMIT 1),'Muntah sejak pagi dan tampak lemas','darurat','Hewan muntah dan tampak lemas sejak pagi.', 'darurat',1,'menunggu',NOW(),(SELECT id FROM users WHERE username='admin')),
((SELECT id FROM pets WHERE name='Coco' AND owner_id=(SELECT id FROM owners WHERE phone='085612345678') LIMIT 1),'Ingin memeriksa kuku dan perawatan rutin','rendah','Permintaan perawatan kuku rutin.', 'rendah',1,'menunggu',DATE_ADD(NOW(),INTERVAL 5 MINUTE),(SELECT id FROM users WHERE username='admin')),
((SELECT id FROM pets WHERE name='Nana' AND owner_id=(SELECT id FROM owners WHERE phone='082198765432') LIMIT 1),'Tidak nafsu makan selama sehari','sedang','Kelinci tidak nafsu makan selama satu hari.', 'sedang',1,'diperiksa',DATE_ADD(NOW(),INTERVAL -30 MINUTE),(SELECT id FROM users WHERE username='dokter')),
((SELECT id FROM pets WHERE name='Milo' AND owner_id=(SELECT id FROM owners WHERE phone='081234567890') LIMIT 1 OFFSET 1),'Kontrol kesehatan rutin','rendah','Kontrol kesehatan rutin.', 'rendah',1,'selesai',DATE_ADD(NOW(),INTERVAL -120 MINUTE),(SELECT id FROM users WHERE username='admin'));
