<?php
// ============================================
// actions/desar_joc.php - Controlador: INSERT o UPDATE de videojoc
// ============================================
// Aquest fitxer NOMÉS processa dades i redirigeix.
// No mostra cap HTML per pantalla.

require_once __DIR__ . '/../model/videojoc_db.php';

// Comprovem que la petició sigui POST (seguretat bàsica)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../views/llista.php');
    exit;
}

// Recollim i sanejem les dades del formulari
// trim() elimina espais al principi i final
$titol  = trim($_POST['titol']  ?? '');
$genere = trim($_POST['genere'] ?? '');
$preu   = floatval($_POST['preu'] ?? 0);     // floatval() converteix a decimal de forma segura
$data   = trim($_POST['data_llancament'] ?? '');

// id_desenvolupador pot ser buit (joc sense dev), en aquest cas posem NULL
$idDevRaw = $_POST['id_desenvolupador'] ?? '';
$idDev    = ($idDevRaw !== '' && $idDevRaw !== '0') ? intval($idDevRaw) : null;

// Validació mínima: camps obligatoris no buits
if ($titol === '' || $genere === '' || $preu <= 0) {
    // En un projecte real redirigiries amb un missatge d'error
    header('Location: ../views/formulari_joc.php?error=camps_buits');
    exit;
}

// Comprovem si és un UPDATE (formulari d'edició passa el camp 'id')
$id = intval($_POST['id'] ?? 0);

if ($id > 0) {
    // MODE EDICIÓ: actualitzem el registre existent
    actualitzarJoc($id, $titol, $genere, $preu, $data, $idDev);
} else {
    // MODE CREACIÓ: inserim un nou registre
    inserirJoc($titol, $genere, $preu, $data, $idDev);
}

// Redirigim a la llista de jocs un cop acabat
header('Location: ../views/llista.php');
exit;
