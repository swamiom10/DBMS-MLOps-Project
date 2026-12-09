-- Schema for the Student Notes Sharing System.
-- Loaded automatically by the MySQL container on first start.
-- To use it on XAMPP: create the database in phpMyAdmin, then import this file.

CREATE DATABASE IF NOT EXISTS student_notes_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_notes_db;

CREATE TABLE IF NOT EXISTS users (
  user_id    INT AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(100) NOT NULL,
  email      VARCHAR(150) NOT NULL UNIQUE,
  password   VARCHAR(255) NOT NULL,              -- password_hash() output
  role       VARCHAR(20)  NOT NULL DEFAULT 'student',   -- 'student' or 'admin'
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS subjects (
  subject_id   INT AUTO_INCREMENT PRIMARY KEY,
  subject_name VARCHAR(150) NOT NULL,
  semester     INT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS notes (
  note_id     INT AUTO_INCREMENT PRIMARY KEY,
  user_id     INT NOT NULL,
  subject_id  INT NOT NULL,
  title       VARCHAR(200) NOT NULL,
  description TEXT,
  file_path   VARCHAR(255) NOT NULL,
  status      ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  uploaded_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id)    REFERENCES users(user_id)       ON DELETE CASCADE,
  FOREIGN KEY (subject_id) REFERENCES subjects(subject_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ratings (
  rating_id  INT AUTO_INCREMENT PRIMARY KEY,
  user_id    INT NOT NULL,
  note_id    INT NOT NULL,
  rating     TINYINT NOT NULL,
  review     TEXT,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  -- one rating per user per note; rate.php relies on this for ON DUPLICATE KEY UPDATE
  UNIQUE KEY uq_user_note (user_id, note_id),
  CHECK (rating BETWEEN 1 AND 5),
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  FOREIGN KEY (note_id) REFERENCES notes(note_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS downloads (
  download_id   INT AUTO_INCREMENT PRIMARY KEY,
  user_id       INT NOT NULL,
  note_id       INT NOT NULL,
  downloaded_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  FOREIGN KEY (note_id) REFERENCES notes(note_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Sample subjects so the upload page has something to choose from
INSERT INTO subjects (subject_name, semester) VALUES
  ('Database Management Systems', 5),
  ('Operating Systems', 5),
  ('Computer Networks', 5),
  ('Software Engineering', 5),
  ('Data Structures', 3);
