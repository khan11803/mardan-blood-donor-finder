-- Mardan Blood Donor Finder v4 — database (donor verification)
-- WARNING: re-importing drops tables and wipes data.
CREATE DATABASE IF NOT EXISTS blood_donor CHARACTER SET utf8mb4;
USE blood_donor;
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS donor_reports;
DROP TABLE IF EXISTS notifications;
DROP TABLE IF EXISTS donation_history;
DROP TABLE IF EXISTS blood_camps;
DROP TABLE IF EXISTS blood_requests;
DROP TABLE IF EXISTS donors;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','donor','requester') NOT NULL DEFAULT 'donor',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE donors (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL UNIQUE,
  name VARCHAR(100) NOT NULL,
  blood_group ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') NOT NULL,
  area VARCHAR(60) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  age INT NOT NULL,
  gender ENUM('Male','Female') NOT NULL DEFAULT 'Male',
  last_donation_date DATE NULL,
  is_available TINYINT(1) NOT NULL DEFAULT 1,
  verification_status ENUM('pending','verified','rejected') NOT NULL DEFAULT 'pending',
  email VARCHAR(120) NULL UNIQUE,
  cnic_last4 CHAR(4) NULL,
  id_note VARCHAR(255) NULL,
  admin_note VARCHAR(255) NULL,
  document_path VARCHAR(255) NULL,
  document_hash CHAR(64) NULL,
  selfie_path VARCHAR(255) NULL,
  selfie_hash CHAR(64) NULL,
  document_ahash CHAR(64) NULL,
  selfie_ahash CHAR(64) NULL,
  face_detected TINYINT(1) NULL,
  auto_score INT NOT NULL DEFAULT 0,
  verification_reason VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_group_area (blood_group, area),
  INDEX idx_phone (phone),
  INDEX idx_verification (verification_status),
  UNIQUE KEY uk_document_hash (document_hash),
  UNIQUE KEY uk_selfie_hash (selfie_hash),
  CONSTRAINT fk_donor_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE blood_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  requester_id INT NULL,
  patient_name VARCHAR(100) NOT NULL,
  blood_group ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') NOT NULL,
  area VARCHAR(60) NOT NULL,
  hospital VARCHAR(120) NOT NULL,
  contact_phone VARCHAR(20) NOT NULL,
  units_needed INT NOT NULL DEFAULT 1,
  urgency ENUM('normal','urgent','critical') NOT NULL DEFAULT 'urgent',
  needed_by DATE NULL,
  note TEXT,
  status ENUM('open','fulfilled','closed') NOT NULL DEFAULT 'open',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_request_user FOREIGN KEY (requester_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE donation_history (
  id INT AUTO_INCREMENT PRIMARY KEY,
  donor_id INT NOT NULL,
  donation_date DATE NOT NULL,
  hospital VARCHAR(120) NOT NULL DEFAULT 'Mardan Medical Complex',
  units INT NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_history_donor FOREIGN KEY (donor_id) REFERENCES donors(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  donor_id INT NOT NULL,
  request_id INT NULL,
  title VARCHAR(150) NOT NULL,
  message VARCHAR(255) NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_notif_donor FOREIGN KEY (donor_id) REFERENCES donors(id) ON DELETE CASCADE,
  CONSTRAINT fk_notif_request FOREIGN KEY (request_id) REFERENCES blood_requests(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE donor_reports (
  id INT AUTO_INCREMENT PRIMARY KEY,
  donor_id INT NOT NULL,
  reporter_name VARCHAR(100) NOT NULL DEFAULT 'Anonymous',
  reason VARCHAR(255) NOT NULL,
  status ENUM('open','reviewed') NOT NULL DEFAULT 'open',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_report_donor FOREIGN KEY (donor_id) REFERENCES donors(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE blood_camps (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  location VARCHAR(150) NOT NULL,
  area VARCHAR(60) NOT NULL,
  camp_date DATE NOT NULL,
  description VARCHAR(255) NOT NULL DEFAULT '',
  organizer VARCHAR(120) NOT NULL DEFAULT '',
  contact_phone VARCHAR(20) NOT NULL DEFAULT '',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO users (id, username, password_hash, role) VALUES
(1,'admin','CHANGE_ME_BCRYPT_HASH','admin'),
(2,'donor1','CHANGE_ME_BCRYPT_HASH','donor'),
(3,'requester1','CHANGE_ME_BCRYPT_HASH','requester');

INSERT INTO donors (user_id,name,blood_group,area,phone,age,gender,last_donation_date,is_available) VALUES
(NULL,'Ahmed Khan','AB+','Mardan City','0300-0000001',42,'Male',CURDATE() - INTERVAL 118 DAY,1),
(NULL,'Fatima Noor','B+','Sheikh Maltoon','0300-0000002',33,'Female',CURDATE() - INTERVAL 146 DAY,1),
(NULL,'Bilal Ahmad','B-','Baghdada','0300-0000003',43,'Male',CURDATE() - INTERVAL 178 DAY,1),
(NULL,'Hira Shahid','O+','Par Hoti','0300-0000004',42,'Female',NULL,1),
(NULL,'Usman Ali','A+','Toru','0300-0000005',23,'Male',CURDATE() - INTERVAL 220 DAY,1),
(NULL,'Maryam Bibi','A+','Takht Bhai','0300-0000006',29,'Female',CURDATE() - INTERVAL 78 DAY,1),
(NULL,'Hamza Yousaf','B-','Katlang','0300-0000007',33,'Male',CURDATE() - INTERVAL 111 DAY,1),
(NULL,'Ayesha Khan','AB-','Rustam','0300-0000008',39,'Female',NULL,1),
(NULL,'Shahzeb Khan','AB+','Gujrat','0300-0000009',32,'Male',CURDATE() - INTERVAL 350 DAY,1),
(NULL,'Zainab Bibi','A+','Charsadda Road','0300-0000010',44,'Female',CURDATE() - INTERVAL 166 DAY,0),
(NULL,'Imranullah','O+','Nowshera Road','0300-0000011',34,'Male',CURDATE() - INTERVAL 394 DAY,1),
(NULL,'Mahnoor Fatima','AB+','Mardan City','0300-0000012',46,'Female',CURDATE() - INTERVAL 35 DAY,1),
(NULL,'Ali Raza','B+','Sheikh Maltoon','0300-0000013',27,'Male',CURDATE() - INTERVAL 119 DAY,1),
(NULL,'Amina Khan','A-','Baghdada','0300-0000014',26,'Female',CURDATE() - INTERVAL 400 DAY,1),
(NULL,'Hassan Shah','B+','Par Hoti','0300-0000015',23,'Male',CURDATE() - INTERVAL 365 DAY,1),
(NULL,'Sana Tariq','A-','Toru','0300-0000016',35,'Female',NULL,1),
(NULL,'Zain Ul Abidin','O+','Takht Bhai','0300-0000017',36,'Male',CURDATE() - INTERVAL 317 DAY,1),
(NULL,'Hafsa Ahmad','A+','Katlang','0300-0000018',29,'Female',CURDATE() - INTERVAL 71 DAY,1),
(NULL,'Fahad Iqbal','A-','Rustam','0300-0000019',30,'Male',CURDATE() - INTERVAL 354 DAY,1),
(NULL,'Iqra Bibi','O+','Gujrat','0300-0000020',31,'Female',NULL,0),
(NULL,'Waqas Ahmad','B+','Charsadda Road','0300-0000021',52,'Male',CURDATE() - INTERVAL 345 DAY,1),
(NULL,'Nimra Shah','O+','Nowshera Road','0300-0000022',20,'Female',CURDATE() - INTERVAL 217 DAY,1),
(NULL,'Shahid Afridi','AB-','Mardan City','0300-0000023',34,'Male',CURDATE() - INTERVAL 343 DAY,1),
(NULL,'Alina Khan','A+','Sheikh Maltoon','0300-0000024',27,'Female',CURDATE() - INTERVAL 40 DAY,1),
(NULL,'Nasir Khan','O-','Gujrat','0300-0000025',46,'Male',CURDATE() - INTERVAL 254 DAY,1),
(NULL,'Rabia Basri','B+','Katlang','0300-0000026',42,'Female',CURDATE() - INTERVAL 156 DAY,1),
(NULL,'Tariq Aziz','O+','Par Hoti','0300-0000027',33,'Male',CURDATE() - INTERVAL 396 DAY,1),
(NULL,'Shazia Bibi','O-','Gujrat','0300-0000028',33,'Female',NULL,1),
(NULL,'Adnan Sami','B+','Sheikh Maltoon','0300-0000029',22,'Male',CURDATE() - INTERVAL 264 DAY,1),
(NULL,'Kiran Fatima','B-','Sheikh Maltoon','0300-0000030',51,'Female',CURDATE() - INTERVAL 34 DAY,0),
(NULL,'Kamran Shah','A+','Gujrat','0300-0000031',27,'Male',CURDATE() - INTERVAL 219 DAY,1),
(NULL,'Mehwish Ali','B+','Rustam','0300-0000032',45,'Female',NULL,1),
(NULL,'Arslan Khan','O-','Nowshera Road','0300-0000033',46,'Male',CURDATE() - INTERVAL 334 DAY,1),
(NULL,'Sidra Khan','B+','Mardan City','0300-0000034',25,'Female',CURDATE() - INTERVAL 150 DAY,1),
(NULL,'Danish Ali','A-','Par Hoti','0300-0000035',31,'Male',CURDATE() - INTERVAL 166 DAY,1),
(NULL,'Anum Shah','A+','Katlang','0300-0000036',30,'Female',CURDATE() - INTERVAL 16 DAY,1),
(NULL,'Salman Khan','AB+','Rustam','0300-0000037',25,'Male',CURDATE() - INTERVAL 142 DAY,1),
(NULL,'Fiza Ahmad','O-','Par Hoti','0300-0000038',29,'Female',CURDATE() - INTERVAL 204 DAY,1),
(NULL,'Adeel Ahmad','B+','Katlang','0300-0000039',22,'Male',CURDATE() - INTERVAL 294 DAY,1),
(NULL,'Laiba Khan','B-','Toru','0300-0000040',48,'Female',NULL,0),
(NULL,'Junaid Khan','A+','Baghdada','0300-0000041',31,'Male',CURDATE() - INTERVAL 391 DAY,1),
(NULL,'Eman Fatima','A-','Gujrat','0300-0000042',22,'Female',CURDATE() - INTERVAL 68 DAY,1),
(NULL,'Faisal Shah','AB-','Gujrat','0300-0000043',52,'Male',CURDATE() - INTERVAL 136 DAY,1),
(NULL,'Noor Ul Ain','O+','Baghdada','0300-0000044',23,'Female',NULL,1),
(NULL,'Rizwan Ali','B+','Katlang','0300-0000045',26,'Male',CURDATE() - INTERVAL 412 DAY,1),
(NULL,'Areeba Khan','AB+','Sheikh Maltoon','0300-0000046',45,'Female',CURDATE() - INTERVAL 256 DAY,1),
(NULL,'Asad Ullah','O+','Toru','0300-0000047',32,'Male',CURDATE() - INTERVAL 297 DAY,1),
(NULL,'Hadia Shah','AB+','Baghdada','0300-0000048',38,'Female',CURDATE() - INTERVAL 8 DAY,1),
(NULL,'Nouman Khan','B-','Rustam','0300-0000049',25,'Male',CURDATE() - INTERVAL 354 DAY,1),
(NULL,'Maha Ahmad','O-','Toru','0300-0000050',27,'Female',CURDATE() - INTERVAL 284 DAY,0),
(NULL,'Irfan Ahmad','O+','Toru','0300-0000051',29,'Male',CURDATE() - INTERVAL 408 DAY,1),
(NULL,'Zoya Khan','AB-','Nowshera Road','0300-0000052',52,'Female',NULL,1),
(NULL,'Sajid Ali','O+','Nowshera Road','0300-0000053',25,'Male',CURDATE() - INTERVAL 149 DAY,1),
(NULL,'Aiman Bibi','A+','Gujrat','0300-0000054',28,'Female',CURDATE() - INTERVAL 50 DAY,1),
(NULL,'Naveed Khan','A+','Par Hoti','0300-0000055',35,'Male',CURDATE() - INTERVAL 121 DAY,1),
(NULL,'Iqra Shah','A+','Sheikh Maltoon','0300-0000056',46,'Female',NULL,1),
(NULL,'Talha Shah','A-','Takht Bhai','0300-0000057',27,'Male',CURDATE() - INTERVAL 377 DAY,1),
(NULL,'Samina Khan','O+','Katlang','0300-0000058',19,'Female',CURDATE() - INTERVAL 374 DAY,1),
(NULL,'Umair Ahmad','O+','Mardan City','0300-0000059',42,'Male',CURDATE() - INTERVAL 315 DAY,1),
(NULL,'Nadia Bibi','O-','Baghdada','0300-0000060',21,'Female',CURDATE() - INTERVAL 52 DAY,0);
UPDATE donors SET user_id=2 WHERE id=1;
-- Verification seed: most donors verified, 6 pending for admin-approval demo
UPDATE donors SET verification_status='verified';
UPDATE donors SET verification_status='pending', id_note='Student card shown at camp (demo)' WHERE id IN (55,56,57,58,59,60);
UPDATE donors SET cnic_last4='1234' WHERE id=1;
UPDATE donors SET auto_score=100,verification_reason='Seed verified donor' WHERE verification_status='verified';
UPDATE donors SET auto_score=50,verification_reason='Pending: admin check needed' WHERE verification_status='pending';

INSERT INTO blood_requests (requester_id,patient_name,blood_group,area,hospital,contact_phone,units_needed,urgency,needed_by,note,status) VALUES
(3,'Muhammad Ilyas','O+','Mardan City','Mardan Medical Complex','0300-0000061',2,'critical',CURDATE()+INTERVAL 1 DAY,'Surgery tomorrow morning, please help.','open'),
(NULL,'Zainab Bibi','A+','Sheikh Maltoon','DHQ Hospital Mardan','0300-0000062',1,'urgent',CURDATE()+INTERVAL 2 DAY,'Delivery case.','open'),
(NULL,'Abdul Rehman','B+','Takht Bhai','THQ Takht Bhai','0300-0000063',3,'urgent',CURDATE()+INTERVAL 3 DAY,'Accident patient.','open'),
(NULL,'Sajid Ali','O-','Katlang','Katlang Hospital','0300-0000064',1,'critical',CURDATE()+INTERVAL 1 DAY,'Rare group needed urgently.','open'),
(NULL,'Shazia Bibi','AB+','Baghdada','DHQ Hospital Mardan','0300-0000065',2,'normal',CURDATE()+INTERVAL 5 DAY,'Planned operation.','open'),
(3,'Old Patient','A+','Mardan City','Mardan Medical Complex','0300-0000066',1,'normal',CURDATE()-INTERVAL 10 DAY,'Completed case.','fulfilled'),
(NULL,'Closed Case','B-','Rustam','Rustam Hospital','0300-0000067',1,'urgent',CURDATE()-INTERVAL 3 DAY,'Family arranged donor.','closed');

INSERT INTO donation_history (donor_id,donation_date,hospital,units)
SELECT id,last_donation_date,'Mardan Medical Complex',1 FROM donors WHERE last_donation_date IS NOT NULL;
INSERT INTO donation_history (donor_id,donation_date,hospital,units) VALUES
(1,CURDATE()-INTERVAL 260 DAY,'DHQ Hospital Mardan',1),
(2,CURDATE()-INTERVAL 180 DAY,'Mardan Medical Complex',1);

INSERT INTO blood_camps (title,location,area,camp_date,description,organizer,contact_phone) VALUES
('UET Mardan Blood Donation Camp','UET Mardan Main Hall','Mardan City',CURDATE()+INTERVAL 7 DAY,'Students and teachers welcome. Bring CNIC.','UET Mardan Blood Society','0300-0000068'),
('Sheikh Maltoon Community Camp','Community Center Sheikh Maltoon','Sheikh Maltoon',CURDATE()+INTERVAL 14 DAY,'Free blood group testing for all donors.','Sheikh Maltoon Community Committee','0300-0000069'),
('Takht Bhai Hospital Camp','THQ Takht Bhai','Takht Bhai',CURDATE()+INTERVAL 21 DAY,'Help build emergency blood stock.','THQ Hospital Takht Bhai','0300-0000070'),
('Mardan City Mega Camp','Mardan Sports Complex','Mardan City',CURDATE()+INTERVAL 30 DAY,'City-wide voluntary donation drive.','Pakistan Red Crescent Mardan','0300-0000061');
