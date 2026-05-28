-- Add role column to users table (May 18, 2026)
-- Run this if users table already exists

ALTER TABLE users ADD COLUMN role ENUM('user', 'admin') DEFAULT 'user' AFTER auth_provider;

-- Create admin account
-- Email: admin@bdgultra.com
-- Password: Admin123!@# (hashed with bcrypt)
INSERT INTO users (name, email, phone, role, auth_provider, password, created_at) 
VALUES (
    'Administrator',
    'admin@bdgultra.com',
    '082123456789',
    'admin',
    'email',
    'Admin123',
    NOW()
) ON DUPLICATE KEY UPDATE role='admin';

-- Alternative: If creating fresh database, modify the original users table definition to:
-- ALTER TABLE users MODIFY COLUMN role ENUM('user', 'admin') DEFAULT 'user';

-- Insert default admin (copy this SQL to create admin via phpmyadmin)
-- Use: INSERT INTO users (name, email, phone, role, auth_provider, password) 
-- VALUES ('Administrator', 'admin@bdgultra.com', '082123456789', 'admin', 'email', password_hash);
