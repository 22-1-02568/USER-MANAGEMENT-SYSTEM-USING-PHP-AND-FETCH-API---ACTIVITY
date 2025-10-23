-- Create users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    firstname VARCHAR(50) NOT NULL,
    lastname VARCHAR(50) NOT NULL,
    is_admin BOOLEAN DEFAULT FALSE,
    password VARCHAR(255) NOT NULL,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_is_admin (is_admin)
);

-- Insert default admin user (username: Anonymous, password: testtest123)
INSERT INTO users (username, firstname, lastname, is_admin, password)
VALUES ('Anonymous', 'Anon', 'ymous', TRUE, '$2b$10$8pwFvM/47uu/0UXL9f5tZeCXdLKii/mEViBeUFKNJNjEF2rZIsJPG');
