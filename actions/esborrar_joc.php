<?php
// ============================================
// actions/esborrar_joc.php - Controlador: DELETE videojoc
// ============================================

require_once __DIR__ . '/../model/videojoc_db.php';

// Recollim l'ID passat per GET (des del botó "Eliminar" de la llista)
$id = intval($_GET['id'] ?? 0);

// Validem que l'ID sigui un enter positiu vàlid
if ($id > 0) {
    esborrarJoc($id);
}

// Tornem a la llista
header('Location: ../views/llista.php');
exit;
