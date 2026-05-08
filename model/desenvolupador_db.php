<?php
// ============================================
// model/desenvolupador_db.php - Consultes SQL de desenvolupadors
// ============================================

require_once __DIR__ . '/../config/db.php';

/**
 * Obté tots els desenvolupadors ordenats per nom.
 *
 * @return array
 */
function obtenirTotsElsDevs(): array {
    $pdo  = getDBConnection();
    $stmt = $pdo->query("SELECT * FROM desenvolupadors ORDER BY nom ASC");
    return $stmt->fetchAll();
}

/**
 * Obté un desenvolupador pel seu ID.
 *
 * @param int $id
 * @return array|false
 */
function obtenirDevPerId(int $id): array|false {
    $pdo  = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM desenvolupadors WHERE id = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch();
}

/**
 * Insereix un nou desenvolupador.
 * Consulta preparada → protecció contra SQL Injection.
 *
 * @param string $nom
 * @param string $pais
 * @param int    $anyFundacio
 * @return bool
 */
function inserirDev(string $nom, string $pais, int $anyFundacio): bool {
    $pdo = getDBConnection();

    $sql  = "INSERT INTO desenvolupadors (nom, pais, any_fundacio)
             VALUES (:nom, :pais, :any)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':nom',  $nom,         PDO::PARAM_STR);
    $stmt->bindValue(':pais', $pais,        PDO::PARAM_STR);
    $stmt->bindValue(':any',  $anyFundacio, PDO::PARAM_INT);

    return $stmt->execute();
}

/**
 * Elimina un desenvolupador per ID.
 * Gràcies al ON DELETE SET NULL de la FK, els jocs associats no s'eliminen.
 *
 * @param int $id
 * @return bool
 */
function esborrarDev(int $id): bool {
    $pdo  = getDBConnection();
    $stmt = $pdo->prepare("DELETE FROM desenvolupadors WHERE id = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    return $stmt->execute();
}
