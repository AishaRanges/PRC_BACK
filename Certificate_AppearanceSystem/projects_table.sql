-- Basic projects table for certificate_appearance system
CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client VARCHAR(100) NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    payment_status VARCHAR(50), -- e.g., 'Paid', 'Unpaid', 'Pending'
    project_status VARCHAR(50), -- e.g., 'Ongoing', 'Completed', 'Cancelled'
    start_date DATE,
    end_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
