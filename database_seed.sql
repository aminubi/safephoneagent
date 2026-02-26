-- SafePhone Agent Certification Portal
-- Sample Data for Testing

-- Create super admin user (password: admin123)
INSERT INTO users (id, email, password, email_verified_at, created_at) VALUES
('550e8400-e29b-41d4-a716-446655440001', 'admin@safephone.com', '$2y$12$Cn/lKpHJfN2YSjvXI7Kereyo0KkEDNk1u6XVevPnF7qny3Mb905lC', NOW(), NOW());

-- Create test user (password: user123)
INSERT INTO users (id, email, password, email_verified_at, created_at) VALUES
('550e8400-e29b-41d4-a716-446655440002', 'user@example.com', '$2y$12$ux6Zm3qdjc89kyaBctJ7lepFuNUWIFT3BXO70oNxw7xP/0/p6jutC', NOW(), NOW());

-- Create profiles
INSERT INTO profiles (id, user_id, full_name, email, phone, state, lga, created_at) VALUES
('550e8400-e29b-41d4-a716-446655440011', '550e8400-e29b-41d4-a716-446655440001', 'System Administrator', 'admin@safephone.com', '+234-800-000-0000', 'Lagos', 'Ikeja', NOW()),
('550e8400-e29b-41d4-a716-446655440012', '550e8400-e29b-41d4-a716-446655440002', 'Test User', 'user@example.com', '+234-800-000-0001', 'Lagos', 'Victoria Island', NOW());

-- Assign roles
INSERT INTO user_roles (id, user_id, role, created_at) VALUES
('550e8400-e29b-41d4-a716-446655440021', '550e8400-e29b-41d4-a716-446655440001', 'super_admin', NOW()),
('550e8400-e29b-41d4-a716-446655440022', '550e8400-e29b-41d4-a716-446655440002', 'pending', NOW());

-- Create sample certification
INSERT INTO certifications (id, user_id, status, created_at) VALUES
('550e8400-e29b-41d4-a716-446655440031', '550e8400-e29b-41d4-a716-446655440002', 'pending_approval', NOW());

-- Create audit log
INSERT INTO audit_logs (id, performed_by, action, target_user_id, details, created_at) VALUES
('550e8400-e29b-41d4-a716-446655440041', '550e8400-e29b-41d4-a716-446655440001', 'system_initialized', NULL, '{"message": "System initialized"}', NOW());
