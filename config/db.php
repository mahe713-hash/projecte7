<?php
// ============================================
// config/db.php - Connexió PDO a la base de dades
// ============================================

// Paràmetres de connexió (s'adapten a l'entorn Docker)
define('DB_HOST', 'db');          // Nom del servei a docker-compose.yml
define('DB_NAME', 'botiga');      // Nom de la base de dades
define('DB_USER', 'usuari');      // Usuari MySQL
define('DB_PASS', 'passwd1234');  // Contrasenya MySQL
define('DB_CHARSET', 'utf8mb4'); // Joc de caràcters

/**
 * Crea i retorna una connexió PDO a la base de dades.
 * Usa el patró Singleton per evitar múltiples connexions.
 *
 * @return PDO  Objecte de connexió a la BD
 */
function getDBConnection(): PDO {
    // Variable estàtica: es conserva entre crides a la funció
    static $pdo = null;

    if ($pdo === null) {
        // Cadena DSN (Data Source Name) per a MySQL/MariaDB
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

        // Opcions de PDO:
        // ERRMODE_EXCEPTION  -> llença excepcions en cas d'error SQL
        // DEFAULT_FETCH_MODE -> retorna files com arrays associatius
        // EMULATE_PREPARES   -> false = consultes preparades reals al servidor
        $opcions = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $opcions);
        } catch (PDOException $e) {
            // En producció mai mostris detalls de l'error a l'usuari
            die("Error de connexió a la base de dades: " . $e->getMessage());
        }
    }

    return $pdo;
}
