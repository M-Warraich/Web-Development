CREATE DATABASE IF NOT EXISTS rx_job_portal CHARACTER SET utf8mb4;
USE rx_job_portal;
CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL,email VARCHAR(150) NOT NULL UNIQUE,password VARCHAR(255) NOT NULL,role ENUM('admin','employer','seeker') NOT NULL,phone VARCHAR(30),created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE categories(id INT AUTO_INCREMENT PRIMARY KEY,category_name VARCHAR(100) NOT NULL UNIQUE,description VARCHAR(255));
CREATE TABLE jobs(id INT AUTO_INCREMENT PRIMARY KEY,employer_id INT NOT NULL,category_id INT,job_title VARCHAR(150) NOT NULL,company_name VARCHAR(150) NOT NULL,location VARCHAR(100) NOT NULL,salary VARCHAR(80),job_type ENUM('Full-time','Part-time','Contract','Internship','Remote') NOT NULL,description TEXT NOT NULL,requirements TEXT,status ENUM('pending','approved','rejected') DEFAULT 'pending',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY(employer_id) REFERENCES users(id) ON DELETE CASCADE,FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE SET NULL,INDEX(status,created_at));
CREATE TABLE applications(id INT AUTO_INCREMENT PRIMARY KEY,job_id INT NOT NULL,seeker_id INT NOT NULL,cv_file VARCHAR(255) NOT NULL,cover_letter TEXT,status ENUM('Pending','Shortlisted','Rejected','Accepted') DEFAULT 'Pending',applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
UNIQUE(job_id,seeker_id),FOREIGN KEY(job_id) REFERENCES jobs(id) ON DELETE CASCADE,FOREIGN KEY(seeker_id) REFERENCES users(id) ON DELETE CASCADE);
CREATE TABLE contact_messages(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100),email VARCHAR(150),subject VARCHAR(200),message TEXT,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
INSERT INTO users(name,email,password,role) VALUES
('Admin','admin@rxjobs.com','$2y$10$CrY.YhIAknrfiZF8cyxMTud5pypjgr.q9pEizBqiu91kBcdPd1azG','admin'),
('TechNova','employer@rxjobs.com','$2y$10$xblStY5cJy.NTVL8wWWsC.UDffdK0oPf4eq.qucabaLX8jG5XKVfm','employer'),
('Ali Khan','seeker@rxjobs.com','$2y$10$xblStY5cJy.NTVL8wWWsC.UDffdK0oPf4eq.qucabaLX8jG5XKVfm','seeker');
INSERT INTO categories(category_name) VALUES('IT & Software'),('Marketing'),('Finance'),('Education');
INSERT INTO jobs(employer_id,category_id,job_title,company_name,location,salary,job_type,description,status) VALUES
(2,1,'PHP Developer','TechNova','Lahore','PKR 90,000-120,000','Full-time','Build and maintain PHP web applications.','approved'),
(2,2,'Social Media Executive','TechNova','Gujranwala','PKR 50,000','Full-time','Plan and publish social media campaigns.','approved'),
(2,3,'Accounts Intern','TechNova','Karachi','PKR 30,000','Internship','Support the accounts team.','approved');
