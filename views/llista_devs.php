<?php
// ============================================
// views/llista_devs.php - Vista: Taula de desenvolupadors
// ============================================

require_once __DIR__ . '/../model/desenvolupador_db.php';

$devs = obtenirTotsElsDevs();
?>
<?php include __DIR__ . '/header.php'; ?>

<div class="card">
    <div class="card-header">
        <h2>Llista de Desenvolupadors</h2>
        <a href="formulari_dev.php" class="btn btn-primary">+ Nou Desenvolupador</a>
    </div>

    <table class="taula">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>País</th>
                <th>Any Fundació</th>
                <th>Accions</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($devs)): ?>
            <tr>
                <td colspan="5" class="text-center">No hi ha desenvolupadors registrats.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($devs as $dev): ?>
            <tr>
                <td><?= htmlspecialchars($dev['id']) ?></td>
                <td><?= htmlspecialchars($dev['nom']) ?></td>
                <td><?= htmlspecialchars($dev['pais']) ?></td>
                <td><?= htmlspecialchars($dev['any_fundacio'] ?? '—') ?></td>
                <td class="accions">
                    <a href="../actions/esborrar_dev.php?id=<?= $dev['id'] ?>"
                       class="btn btn-danger"
                       onclick="return confirm('Segur? Els seus jocs quedaran sense desenvolupador.')">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/footer.php'; ?>
