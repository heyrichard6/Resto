-- Create admin table
CREATE TABLE IF NOT EXISTS `admins` (
  `AdminID` int(11) NOT NULL AUTO_INCREMENT,
  `Username` varchar(50) NOT NULL UNIQUE,
  `Password` varchar(255) NOT NULL,  -- Using 255 for hash storage
  `Name` varchar(100) NOT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `LastLogin` datetime DEFAULT NULL,
  `CreatedAt` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`AdminID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert default admin user (password will be hashed in PHP)
-- Default credentials: username: admin, password: admin
INSERT INTO `admins` (`Username`, `Name`, `Password`) 
VALUES ('admin', 'Administrator', '$2y$10$8tPkytAYSGRvQREV/1UgwOw.mYwCrXCJR7qOdtLvS8GYIHekY7BGi');