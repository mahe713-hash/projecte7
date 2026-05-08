<?php
// ============================================
// views/formulari_joc.php - Vista: Formulari dual crear/editar videojoc
// ============================================

require_once __DIR__ . '/../model/videojoc_db.php';
require_once __DIR__ . '/../model/desenvolupador_db.php';

// Comprovem si estem en mode edició (s'ha passat un ID per GET)
$id   = intval($_GET['id'] ?? 0);
$joc  = null;
$mode = 'crear'; // per defecte

if ($id > 0) {
    // Mode edició: obtenim les dades actuals del joc
    $joc  = obtenirJocPerId($id);
    $mode = 'editar';
}

// Obtenim tots els devs per al <select>
$devs = obtenirTotsElsDevs();

// Títol dinàmic del formulari
$titolPagina = ($mode === 'editar') ? "Editar: " . htmlspecialchars($joc['titol']) : "Afegir un nou videojoc";
?>
<?php include __DIR__ . '/header.php'; ?>

<div class="card card-form">
    <h2><?= $titolPagina ?></h2>

    <!--
        El formulari envia les dades per POST a l'action desar_joc.php.
        Si estem editant, passem el camp ocult "id" per saber quin registre actualitzar.
    -->
    <form action="../actions/desar_joc.php" method="POST">

        <?php if ($mode === 'editar'): ?>
            <!-- Camp ocult: necessari per saber que és un UPDATE i quin ID actualitzar -->
            <input type="hidden" name="id" value="<?= $joc['id'] ?>">
        <?php endif; ?>

        <div class="form-group">
            <label for="titol">Títol del Videojoc:</label>
            <input type="text"
                   id="titol"
                   name="titol"
                   placeholder="Ex: Elden Ring"
                   value="<?= htmlspecialchars($joc['titol'] ?? '') ?>"
                   required>
        </div>

        <div class="form-group">
            <label for="genere">Gènere:</label>
            <input type="text"
                   id="genere"
                   name="genere"
                   placeholder="Ex: RPG, Acció..."
                   value="<?= htmlspecialchars($joc['genere'] ?? '') ?>"
                   required>
        </div>

        <div class="form-group">
            <label for="preu">Preu (€):</label>
            <input type="number"
                   id="preu"
                   name="preu"
                   step="0.01"
                   min="0"
                   placeholder="Ex: 59.99"
                   value="<?= htmlspecialchars($joc['preu'] ?? '') ?>"
                   required>
        </div>

        <div class="form-group">
            <label for="data_llancament">Data de Llançament:</label>
            <input type="date"
                   id="data_llancament"
                   name="data_llancament"
                   value="<?= htmlspecialchars($joc['data_llancament'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="id_desenvolupador">Desenvolupador:</label>
            <select id="id_desenvolupador" name="id_desenvolupador">
                <option value="">-- Selecciona un desenvolupador --</option>
                <?php foreach ($devs as $dev): ?>
                    <option value="<?= $dev['id'] ?>"
                        <?php
                        // Marquem l'opció seleccionada si estem editant
                        if (isset($joc['id_desenvolupador']) && $joc['id_desenvolupador'] == $dev['id']) {
                            echo 'selected';
                        }
                        ?>>
                        <?= htmlspecialchars($dev['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-full">
                <?= ($mode === 'editar') ? '💾 Guardar Canvis' : '🎮 Crear Videojoc' ?>
            </button>
            <a href="llista.php" class="btn-cancel">Cancel·lar</a>
        </div>

    </form>
</div>

<?php include __DIR__ . '/footer.php'; ?>
