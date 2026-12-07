-- Optional: run in phpMyAdmin if the panel cannot create the table itself.
-- Login: admin / ChangeMe@123  (change it from Profile after first login)
CREATE TABLE IF NOT EXISTS admin_users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(60) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  last_login DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) CHARACTER SET utf8mb4;
INSERT IGNORE INTO admin_users (username, password_hash) VALUES ('admin', '$2y$10$egepZzAM8HPR6oOA8sS4MusvNBTkkb0EnVHi4BDZ4M2OMfN4s/OrK');
