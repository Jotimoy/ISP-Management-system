-- Ensure permission 'view_audit_logs' exists and is assigned to admin role
INSERT INTO permissions (name, description)
SELECT 'view_audit_logs', 'Allows viewing the audit logs' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM permissions WHERE name='view_audit_logs');

INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id FROM roles r JOIN permissions p ON p.name='view_audit_logs'
WHERE r.name='admin';
