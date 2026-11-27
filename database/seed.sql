--   user@user.com   / user123    role -> user
--   admin@admin.com / admin123   role -> admin
--
INSERT INTO users (email, password, role) VALUES
(
    'user@user.com',
    '$2y$12$ra9QZ5nqstq0fAyR09qQ0eRjlx.yIky1zgIOSmm8R1IUDuJ9pbQAi',
    'user'
),
(
    'admin@admin.com',
    '$2y$12$b9EtDtICN3Tpvkxeff/Ys.jTj4cVDCwdeH1u8QT8M.Vmeu.PNFkqe',
    'admin'
)
ON DUPLICATE KEY UPDATE
    password = VALUES(password),
    role = VALUES(role);
