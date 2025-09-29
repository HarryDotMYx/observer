-- Audit Logs Table
CREATE TABLE IF NOT EXISTS audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    action VARCHAR(255) NOT NULL,
    details TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Roles Table
CREATE TABLE IF NOT EXISTS roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    permissions JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- System Preferences Table
CREATE TABLE IF NOT EXISTS system_preferences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    preference_key VARCHAR(255) NOT NULL UNIQUE,
    preference_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Admin Settings Table
CREATE TABLE IF NOT EXISTS admin_settings (
    admin_id INT PRIMARY KEY,
    language VARCHAR(10) DEFAULT 'en',
    timezone VARCHAR(100) DEFAULT 'Asia/Kuala_Lumpur',
    email_notifications BOOLEAN DEFAULT true,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default system preferences
INSERT INTO system_preferences (preference_key, preference_value) VALUES
('site_title', 'SEDCO Staff Directory'),
('default_language', 'en'),
('default_timezone', 'Asia/Kuala_Lumpur'),
('email_notifications', 'true');

-- Insert default role
INSERT INTO roles (name, description, permissions) VALUES
('Administrator', 'Full system access', '{"all": true}');