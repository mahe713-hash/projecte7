<?php
// ============================================
// model/videojoc_db.php - Consultes SQL de videojocs
// ============================================

// Importem la funció de connexió PDO
require_once __DIR__ . '/../config/db.php';

/**
 * Obté tots els videojocs amb el nom del seu desenvolupador.
 * Usa LEFT JOIN per incloure jocs sense desenvolupador assignat.
 *
 * @return array  Llista de videojocs amb dades del desenvolupador
 */
function obtenirTotsElsJocs(): array {
    $pdo = getDBConnection();

    // LEFT JOIN: inclou videojocs encara que id_desenvolupador sigui NULL
    $sql = "SELECT v.id, v.titol, v.genere, v.preu, v.data_llancament,
                   d.nom AS nom_desenvolupador
            FROM videojocs v
            LEFT JOIN desenvolupadors d ON v.id_desenvolupador = d.id
            ORDER BY v.id ASC";

    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
}

/**
 * Obté un videojoc concret pel seu ID.
 * Utilitza consulta preparada per evitar injecció SQL.
 *
 * @param int $id  Identificador del videojoc
 * @return array|false  Dades del videojoc o false si no existeix
 */
function obtenirJocPerId(int $id): array|false {
    $pdo = getDBConnection();

    // Consulta preparada: el :id és un placeholder, mai s'interpreta com SQL
    $sql = "SELECT * FROM videojocs WHERE id = :id";
    $stmt = $pdo->prepare($sql);

    // Bindejam el valor amb el seu tipus (integer)
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetch();
}

/**
 * Insereix un nou videojoc a la base de dades.
 * Tots els paràmetres estan bindejats → protecció contra SQL Injection.
 *
 * @param string   $titol
 * @param string   $genere
 * @param float    $preu
 * @param string   $data       Format YYYY-MM-DD
 * @param int|null $idDev      ID del desenvolupador (pot ser NULL)
 * @return bool    true si s'ha inserit correctament
 */
function inserirJoc(string $titol, string $genere, float $preu, string $data, ?int $idDev): bool {
    $pdo = getDBConnection();

    $sql = "INSERT INTO videojocs (titol, genere, preu, data_llancament, id_desenvolupador)
            VALUES (:titol, :genere, :preu, :data, :idDev)";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':titol',  $titol,  PDO::PARAM_STR);
    $stmt->bindValue(':genere', $genere, PDO::PARAM_STR);
    $stmt->bindValue(':preu',   $preu);   // float, sense tipus específic PDO
    $stmt->bindValue(':data',   $data,   PDO::PARAM_STR);
    // NULL és vàlid per a camps opcionals (joc sense desenvolupador)
    $stmt->bindValue(':idDev',  $idDev,  $idDev === null ? PDO::PARAM_NULL : PDO::PARAM_INT);

    return $stmt->execute();
}

/**
 * Actualitza les dades d'un videojoc existent.
 *
 * @param int      $id
 * @param string   $titol
 * @param string   $genere
 * @param float    $preu
 * @param string   $data
 * @param int|null $idDev
 * @return bool
 */
function actualitzarJoc(int $id, string $titol, string $genere, float $preu, string $data, ?int $idDev): bool {
    $pdo = getDBConnection();

    $sql = "UPDATE videojocs
            SET titol = :titol, genere = :genere, preu = :preu,
                data_llancament = :data, id_desenvolupador = :idDev
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id',     $id,     PDO::PARAM_INT);
    $stmt->bindValue(':titol',  $titol,  PDO::PARAM_STR);
    $stmt->bindValue(':genere', $genere, PDO::PARAM_STR);
    $stmt->bindValue(':preu',   $preu);
    $stmt->bindValue(':data',   $data,   PDO::PARAM_STR);
    $stmt->bindValue(':idDev',  $idDev,  $idDev === null ? PDO::PARAM_NULL : PDO::PARAM_INT);

    return $stmt->execute();
}

/**
 * Elimina un videojoc per ID.
 *
 * @param int $id
 * @return bool
 */
function esborrarJoc(int $id): bool {
    $pdo = getDBConnection();

    $sql  = "DELETE FROM videojocs WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);

    return $stmt->execute();
}
