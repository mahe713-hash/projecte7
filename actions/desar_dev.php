<?php
// ============================================
// actions/desar_dev.php - Controlador: INSERT desenvolupador
// ============================================

require_once __DIR__ . '/../model/desenvolupador_db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../views/llista_devs.php');
    exit;
}

$nom         = trim($_POST['nom']          ?? '');
$pais        = trim($_POST['pais']         ?? '');
$anyFundacio = intval($_POST['any_fundacio'] ?? 0);

// Validació: nom i país obligatoris
if ($nom === '' || $pais === '') {
    header('Location: ../views/formulari_dev.php?error=camps_buits');
    exit;
}

inserirDev($nom, $pais, $anyFundacio);

header('Location: ../views/llista_devs.php');
exit;
