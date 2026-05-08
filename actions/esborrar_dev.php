<?php
// ============================================
// actions/esborrar_dev.php - Controlador: DELETE desenvolupador
// ============================================

require_once __DIR__ . '/../model/desenvolupador_db.php';

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    esborrarDev($id);
}

header('Location: ../views/llista_devs.php');
exit;
