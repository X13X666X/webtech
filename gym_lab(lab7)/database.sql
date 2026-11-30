CREATE DATABASE IF NOT EXISTS gym_database CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gym_database;
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS comments, workout_participants, visits, workouts, client_memberships, workout_types, membership_types, trainers, clients, users;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE users (
 user_id INT AUTO_INCREMENT PRIMARY KEY,
 first_name VARCHAR(80) NOT NULL,
 last_name VARCHAR(80) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('user','admin') NOT NULL DEFAULT 'user',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE clients (
 client_id INT AUTO_INCREMENT PRIMARY KEY,
 first_name VARCHAR(80) NOT NULL,
 last_name VARCHAR(80) NOT NULL,
 phone VARCHAR(30) NOT NULL UNIQUE,
 email VARCHAR(190),
 birth_date DATE,
 registration_date DATE NOT NULL
) ENGINE=InnoDB;
CREATE TABLE trainers (
 trainer_id INT AUTO_INCREMENT PRIMARY KEY,
 first_name VARCHAR(80) NOT NULL,
 last_name VARCHAR(80) NOT NULL,
 specialization VARCHAR(120) NOT NULL,
 phone VARCHAR(30)
) ENGINE=InnoDB;
CREATE TABLE membership_types (
 membership_type_id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 duration_days INT NOT NULL,
 price DECIMAL(10,2) NOT NULL
) ENGINE=InnoDB;
CREATE TABLE client_memberships (
 client_membership_id INT AUTO_INCREMENT PRIMARY KEY,
 client_id INT NOT NULL,
 membership_type_id INT NOT NULL,
 start_date DATE NOT NULL,
 end_date DATE NOT NULL,
 status ENUM('active','expired','paused') NOT NULL DEFAULT 'active',
 FOREIGN KEY (client_id) REFERENCES clients(client_id) ON DELETE CASCADE,
 FOREIGN KEY (membership_type_id) REFERENCES membership_types(membership_type_id)
) ENGINE=InnoDB;
CREATE TABLE visits (
 visit_id INT AUTO_INCREMENT PRIMARY KEY,
 client_id INT NOT NULL,
 client_membership_id INT NOT NULL,
 visit_date DATETIME NOT NULL,
 duration_minutes INT NOT NULL,
 FOREIGN KEY (client_id) REFERENCES clients(client_id) ON DELETE CASCADE,
 FOREIGN KEY (client_membership_id) REFERENCES client_memberships(client_membership_id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE workout_types (
 workout_type_id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 description TEXT
) ENGINE=InnoDB;
CREATE TABLE workouts (
 workout_id INT AUTO_INCREMENT PRIMARY KEY,
 trainer_id INT NOT NULL,
 workout_type_id INT NOT NULL,
 workout_date DATETIME NOT NULL,
 duration_minutes INT NOT NULL,
 max_participants INT NOT NULL,
 FOREIGN KEY (trainer_id) REFERENCES trainers(trainer_id),
 FOREIGN KEY (workout_type_id) REFERENCES workout_types(workout_type_id)
) ENGINE=InnoDB;
CREATE TABLE workout_participants (
 workout_participant_id INT AUTO_INCREMENT PRIMARY KEY,
 workout_id INT NOT NULL,
 client_id INT NOT NULL,
 registration_date DATE NOT NULL,
 UNIQUE KEY unique_workout_client(workout_id,client_id),
 FOREIGN KEY (workout_id) REFERENCES workouts(workout_id) ON DELETE CASCADE,
 FOREIGN KEY (client_id) REFERENCES clients(client_id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE comments (
 comment_id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 body TEXT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO clients(first_name,last_name,phone,email,birth_date,registration_date) VALUES
('Іван','Петренко','0501112233','ivan@example.com','1998-04-12','2025-01-10'),
('Олена','Коваль','0672223344','olena@example.com','2001-07-23','2025-02-05'),
('Андрій','Мельник','0933334455','andrii@example.com','1995-11-02','2025-02-20'),
('Марія','Шевченко','0974445566','maria@example.com','2000-03-18','2025-03-01'),
('Олег','Бондар','0635556677','oleh@example.com','1997-09-09','2025-03-15');
INSERT INTO trainers(first_name,last_name,specialization,phone) VALUES
('Сергій','Литвин','Силові тренування','0509001001'),('Наталія','Романюк','Йога та мобільність','0509001002'),('Віктор','Гнатюк','Функціональний тренінг','0509001003');
INSERT INTO membership_types(name,duration_days,price) VALUES
('Стандарт на місяць',30,900),('Преміум на 3 місяці',90,2300),('Річний',365,8000),('Разове відвідування',1,150);
INSERT INTO client_memberships(client_id,membership_type_id,start_date,end_date,status) VALUES
(1,1,'2025-10-01','2025-10-31','expired'),(2,2,'2025-10-01','2025-12-30','active'),(3,1,'2025-11-01','2025-11-30','active'),(4,3,'2025-01-01','2025-12-31','active'),(5,4,'2025-11-15','2025-11-15','expired'),(1,2,'2025-11-01','2026-01-29','active'),(3,3,'2025-01-01','2025-12-31','active');
INSERT INTO visits(client_id,client_membership_id,visit_date,duration_minutes) VALUES
(1,1,'2025-10-05 10:00:00',60),(2,2,'2025-11-02 11:30:00',75),(3,3,'2025-11-03 17:00:00',50),(4,4,'2025-11-04 09:00:00',90),(5,5,'2025-11-15 13:00:00',45),(1,6,'2025-11-18 18:00:00',70),(3,7,'2025-11-20 16:00:00',80),(2,2,'2025-11-22 12:00:00',65);
INSERT INTO workout_types(name,description) VALUES
('Силове тренування','Тренування з обтяженнями'),('Йога','Розвиток гнучкості та балансу'),('Кардіо','Покращення витривалості'),('Функціональне','Комплексні рухові вправи');
INSERT INTO workouts(trainer_id,workout_type_id,workout_date,duration_minutes,max_participants) VALUES
(1,1,'2025-12-01 18:00:00',60,12),(2,2,'2025-12-02 09:00:00',50,15),(3,4,'2025-12-03 17:30:00',45,10),(1,3,'2025-12-04 19:00:00',40,14);
INSERT INTO workout_participants(workout_id,client_id,registration_date) VALUES
(1,1,'2025-11-25'),(1,2,'2025-11-25'),(2,3,'2025-11-26'),(2,4,'2025-11-26'),(3,1,'2025-11-27'),(3,5,'2025-11-27'),(4,2,'2025-11-28');
