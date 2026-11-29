CREATE DATABASE IF NOT EXISTS besra_inventory
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

CREATE USER IF NOT EXISTS 'besra_user'@'localhost'
IDENTIFIED BY 'Besra2026Local';

ALTER USER 'besra_user'@'localhost'
IDENTIFIED BY 'Besra2026Local';

GRANT ALL PRIVILEGES ON besra_inventory.*
TO 'besra_user'@'localhost';

CREATE USER IF NOT EXISTS 'besra_user'@'127.0.0.1'
IDENTIFIED BY 'Besra2026Local';

ALTER USER 'besra_user'@'127.0.0.1'
IDENTIFIED BY 'Besra2026Local';

GRANT ALL PRIVILEGES ON besra_inventory.*
TO 'besra_user'@'127.0.0.1';

FLUSH PRIVILEGES;
