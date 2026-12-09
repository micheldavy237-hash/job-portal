CREATE DATABASE IF NOT EXISTS job_portal
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE job_portal;

CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('candidate','recruiter','admin') NOT NULL DEFAULT 'candidate',
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  description VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE candidates (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL UNIQUE,
  phone VARCHAR(30),
  location VARCHAR(150),
  title VARCHAR(150),
  skills TEXT,
  experience TEXT,
  cv_path VARCHAR(255),
  photo_path VARCHAR(255),
  bio TEXT,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE companies (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  description TEXT,
  website VARCHAR(255),
  address VARCHAR(255),
  logo VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE recruiters (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL UNIQUE,
  company_id INT UNSIGNED NOT NULL,
  position VARCHAR(150),
  phone VARCHAR(30),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE jobs (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  recruiter_id INT UNSIGNED NOT NULL,
  company_id INT UNSIGNED NOT NULL,
  category_id INT UNSIGNED NOT NULL,
  title VARCHAR(180) NOT NULL,
  description TEXT NOT NULL,
  requirements TEXT,
  location VARCHAR(150) NOT NULL,
  contract_type ENUM('CDI','CDD','Stage','Freelance','Alternance') NOT NULL,
  salary_min DECIMAL(12,2) NULL,
  salary_max DECIMAL(12,2) NULL,
  status ENUM('pending','approved','rejected','closed') DEFAULT 'pending',
  deadline DATE NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (recruiter_id) REFERENCES recruiters(id) ON DELETE CASCADE,
  FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
  FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB;

CREATE TABLE applications (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  candidate_id INT UNSIGNED NOT NULL,
  job_id INT UNSIGNED NOT NULL,
  cover_letter TEXT,
  status ENUM('pending','accepted','rejected') DEFAULT 'pending',
  applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_application (candidate_id, job_id),
  FOREIGN KEY (candidate_id) REFERENCES candidates(id) ON DELETE CASCADE,
  FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE favorites (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  candidate_id INT UNSIGNED NOT NULL,
  job_id INT UNSIGNED NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_favorite (candidate_id, job_id),
  FOREIGN KEY (candidate_id) REFERENCES candidates(id) ON DELETE CASCADE,
  FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE contact_messages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL,
  subject VARCHAR(180) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO users (name,email,password,role) VALUES
('Administrateur','admin@jobportal.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin'),
('Jean Candidat','candidate@example.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','candidate'),
('Marie Recruteur','recruiter@example.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','recruiter');

INSERT INTO candidates (user_id,phone,location,title,skills,experience,bio) VALUES
(2,'+237 600 00 00 01','Douala','Développeur Web','PHP, MySQL, JavaScript','2 ans d’expérience en développement web','Passionné par les solutions numériques modernes.');

INSERT INTO categories (name,description) VALUES
('Informatique','Métiers du développement, des réseaux et des données'),
('Finance','Banque, comptabilité et audit'),
('Marketing','Communication, publicité et vente'),
('Santé','Métiers médicaux et paramédicaux'),
('Education','Enseignement et formation');

INSERT INTO companies (name,description,website,address) VALUES
('Tech Cameroon','Entreprise spécialisée dans les solutions numériques.','https://example.com','Douala, Cameroun');

INSERT INTO recruiters (user_id,company_id,position,phone) VALUES
(3,1,'Responsable RH','+237 600 00 00 02');

INSERT INTO jobs (recruiter_id,company_id,category_id,title,description,requirements,location,contract_type,salary_min,salary_max,status,deadline) VALUES
(1,1,1,'Développeur PHP Full Stack','Rejoignez notre équipe pour développer des applications web modernes.','PHP 8, MySQL, JavaScript, HTML/CSS','Douala','CDI',250000,450000,'approved','2026-12-31'),
(1,1,1,'Assistant Marketing Digital','Accompagner les campagnes marketing en ligne de l’entreprise.','Community management, Canva, analyse KPI','Yaoundé','CDD',150000,220000,'approved','2026-12-31'),
(1,1,1,'Administrateur Réseau','Gérer l’infrastructure réseau et assurer sa sécurité.','Linux, réseaux, sécurité informatique','Douala','CDI',300000,500000,'approved','2026-12-31');
