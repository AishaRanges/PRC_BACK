-- Certificates table with certificate_no and foreign keys for generate_certificate.php
DROP TABLE IF EXISTS certificates;
DROP TABLE IF EXISTS inspections;
DROP TABLE IF EXISTS clinics;

CREATE TABLE clinics (
    id INT AUTO_INCREMENT PRIMARY KEY,
    clinic_name VARCHAR(150) NOT NULL
);

CREATE TABLE inspections (
    id INT AUTO_INCREMENT PRIMARY KEY,
    clinic_id INT NOT NULL,
    inspection_date DATE NOT NULL,
    inspection_time TIME NOT NULL,
    FOREIGN KEY (clinic_id) REFERENCES clinics(id)
);

CREATE TABLE certificates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    certificate_no VARCHAR(50) NOT NULL,
    inspection_id INT NOT NULL,
    -- You can add more fields as needed
    FOREIGN KEY (inspection_id) REFERENCES inspections(id)
);
