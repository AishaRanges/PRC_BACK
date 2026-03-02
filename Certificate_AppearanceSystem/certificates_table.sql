-- Table for Certificate of Appearance encoding
DROP TABLE IF EXISTS certificates;
CREATE TABLE certificates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    position VARCHAR(100),
    office VARCHAR(150),
    purpose VARCHAR(255),
    date_issued DATE NOT NULL,
    signatory_name VARCHAR(100),
    signatory_position VARCHAR(100),
    signatory_office VARCHAR(100),
    signatory_signature TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
