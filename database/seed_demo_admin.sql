-- Demo administrator for LOCAL use / demos. Same Administrator role, but signs in without the email code.
-- Sign in with:  demo_admin  (or demo.admin@memolog.local)   password: DemoAdmin2026
-- The local app enables it automatically (APP_ENV=local). On a hosted site it only works when DEMO_ADMIN_ENABLED=1.
-- Do NOT run this on a live database: this password is public. On Railway use the DEMO_ADMIN_PASSWORD variable instead.
INSERT INTO users (role_id, full_name, username, email, password_hash, is_active)
SELECT role_id, 'Demo Administrator', 'demo_admin', 'demo.admin@memolog.local', '$2y$10$zCcc0niUDAmOLLD3CdSwt.pXZ8h7mvbjwfATh8QBssGrtSA49UPvG', TRUE
FROM roles WHERE role_name = 'Administrator'
ON CONFLICT (email) DO UPDATE SET password_hash = EXCLUDED.password_hash, is_active = TRUE;
