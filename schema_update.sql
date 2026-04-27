-- Add authentication columns to existing tables (run if DB already exists)
ALTER TABLE patients ADD COLUMN password VARCHAR(255) NOT NULL DEFAULT '' AFTER email;
ALTER TABLE doctors ADD COLUMN password VARCHAR(255) NOT NULL DEFAULT '' AFTER email;

-- Example doctor login values (run once):
UPDATE doctors SET password = '$2y$10$e0NRtxImo0sAvQeQPVVzne9yxnQqJclJSjP7BXEqLB8p3B4CkQ1P2' WHERE email='john@example.com'; -- password: john123
UPDATE doctors SET password = '$2y$10$Znu0LV8ajílQkJwJ/t11UxOSdYq0/oYFcH9uZXpNCaV154Rvo/t/m' WHERE email='emily@example.com'; -- password: emily123
UPDATE doctors SET password = '$2y$10$d0pIwzZPFidGJK1yI29DvuO5WjN0kB1K4B2t0oAQpN9UTcHIkwt22' WHERE email='michael@example.com'; -- password: michael123

-- Example patient login values:
UPDATE patients SET password = '$2y$10$FMNUq5Vgk0kVxVo76sVQN.fKc3lywaJmIMgBQPMg/Dxv2ztW7oaM2' WHERE email='alice@example.com'; -- password: alice123
UPDATE patients SET password = '$2y$10$P7G9yctkTjcUZ0Yx9qzVJez6kKZVE6dREYcY/3OAeLtmbA8rR6XKG' WHERE email='bob@example.com'; -- password: bob123
