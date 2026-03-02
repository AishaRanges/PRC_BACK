-- Table: adminusers
CREATE TABLE adminusers (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    admin_email VARCHAR(100) NOT NULL UNIQUE,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role_id INT NOT NULL, -- 1=Admin, 2=Staff
    status_id INT NOT NULL DEFAULT 1, -- 1=Active, 0=Inactive
    last_logged_in DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: users (for general system users, if needed)
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role_id INT NOT NULL, -- 3=General User, etc.
    status_id INT NOT NULL DEFAULT 1, -- 1=Active, 0=Inactive
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: officials
CREATE TABLE officials (
    official_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    designation VARCHAR(100) NOT NULL,
    signature_path VARCHAR(255),
    status_id INT NOT NULL DEFAULT 1, -- 1=Active, 0=Inactive
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
