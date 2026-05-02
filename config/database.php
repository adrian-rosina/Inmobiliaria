<?php
/**
 * Conexión MySQL por defecto: XAMPP / entorno típico (root, sin contraseña, localhost).
 * Si necesitas otro usuario (p. ej. Mac + MariaDB Homebrew), copia
 * database.local.EJEMPLO.php a database.local.php y edítalo (ese archivo no se entrega).
 */
if (is_readable(__DIR__ . '/database.local.php')) {
    require __DIR__ . '/database.local.php';
} else {
    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'inmobiliaria');
}
