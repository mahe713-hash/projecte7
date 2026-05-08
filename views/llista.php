<?php
// ============================================
// views/llista.php - Vista: Taula de videojocs
// ============================================

// Carreguem el model per obtenir les dades
require_once __DIR__ . '/../model/videojoc_db.php';

// Cridem la funció del model que fa el SELECT amb JOIN
$jocs = obtenirTotsElsJocs();
?>
<?php include __DIR__ . '/header.php'; ?>

<div class="card">
    <div class="card-header">
        <h2>Catàleg complet de videojocs</h2>
        <a href="formulari_joc.php" class="btn btn-primary">+ Nou Videojoc</a>
    </div>

    <table class="taula">
        <thead>
            <tr>
                <th>ID</th>
                <th>Títol</th>
                <th>Gènere</th>
                <th>Preu</th>
                <th>Llançament</th>
                <th>Desenvolupador</th>
                <th>Accions</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($jocs)): ?>
            <tr>
                <td colspan="7" class="text-center">No hi ha videojocs registrats.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($jocs as $joc): ?>
            <tr>
                <td><?= htmlspecialchars($joc['id']) ?></td>
                <td><?= htmlspecialchars($joc['titol']) ?></td>
                <td><?= htmlspecialchars($joc['genere']) ?></td>
                <!-- number_format formata el decimal amb 2 decimals -->
                <td><?= number_format($joc['preu'], 2) ?> €</td>
                <td>
                    <?php
                    // Formatem la data de YYYY-MM-DD a DD/MM/YYYY
                    if ($joc['data_llancament']) {
                        $d = new DateTime($joc['data_llancament']);
                        echo $d->format('d/m/Y');
                    } else {
                        echo '—';
                    }
                    ?>
                </td>
                <td>
                    <?php if ($joc['nom_desenvolupador']): ?>
                        <span class="badge badge-dev"><?= htmlspecialchars($joc['nom_desenvolupador']) ?></span>
                    <?php else: ?>
                        <span class="badge badge-null">No assignat</span>
                    <?php endif; ?>
                </td>
                <td class="accions">
                    <!-- Passem l'ID per GET al formulari d'edició -->
                    <a href="formulari_joc.php?id=<?= $joc['id'] ?>" class="btn btn-edit">Editar</a>
                    <!-- Confirmació JS abans d'esborrar -->
                    <a href="../actions/esborrar_joc.php?id=<?= $joc['id'] ?>"
                       class="btn btn-danger"
                       onclick="return confirm('Segur que vols eliminar aquest joc?')">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/footer.php'; ?>
