-- Base séparée pour les tests, pour que `php artisan test` sur MySQL ne vide pas la base de développement.
CREATE DATABASE IF NOT EXISTS bibnum_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
GRANT ALL PRIVILEGES ON bibnum_test.* TO 'bibnum'@'%';
