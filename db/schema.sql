CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE
);
INSERT INTO users (name, email) VALUES ('Harram Mansoor Khan', 'fa23-bds-014@student.com');
