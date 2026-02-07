-- Add permissions and role_permissions tables
CREATE TABLE IF NOT EXISTS permissions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL UNIQUE,
  description VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS role_permissions (
  role_id INT NOT NULL,
  permission_id INT NOT NULL,
  PRIMARY KEY (role_id, permission_id),
  FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
  FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE
);

-- seed basic permissions
INSERT IGNORE INTO permissions (name, description) VALUES
('users.manage', 'Create, edit, delete users'),
('packages.manage', 'Create, edit, delete packages'),
('bills.generate', 'Generate monthly bills'),
('payments.manage', 'Record and manage payments');

-- assign all permissions to admin role
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id FROM roles r JOIN permissions p ON 1=1 WHERE r.name = 'admin';
