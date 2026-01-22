CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(255) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,

  role ENUM('admin','user') NOT NULL DEFAULT 'user',

  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


CREATE TABLE first_times (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,

  done_date DATE NOT NULL,
  title VARCHAR(255) NOT NULL,
  memo TEXT,

  feeling TINYINT NOT NULL,
  genre ENUM('日常','仕事・学び','こころ','表現・趣味') NOT NULL,
  is_public BOOLEAN NOT NULL DEFAULT 0,

  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL,

  CONSTRAINT fk_first_times_user
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE CASCADE
) ENGINE=InnoDB;

ALTER TABLE first_times
  ADD CONSTRAINT chk_feeling_range CHECK (feeling BETWEEN 1 AND 5);