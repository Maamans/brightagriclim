-- Run this ONLY if you already imported the database but admin login fails.
-- In phpMyAdmin: select agriconnect_sl → SQL tab → paste and run.

USE agriconnect_sl;

UPDATE users
SET password = '$2y$10$CjcsiCaXFzBoGo7Ht0THo.L6o11KHL4IvQITIAIC0Nib4NWR6Kh32'
WHERE email = 'admin@agriconnect.sl';

-- Login after running:
-- Email: admin@agriconnect.sl
-- Password: admin123
