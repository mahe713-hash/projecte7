<?php
// ============================================
// views/formulari_dev.php - Vista: Formulari nou desenvolupador
// ============================================
?>
<?php include __DIR__ . '/header.php'; ?>

<div class="card card-form">
    <h2>Afegir un nou Desenvolupador</h2>

    <form action="../actions/desar_dev.php" method="POST">

        <div class="form-group">
            <label for="nom">Nom de l'empresa:</label>
            <input type="text"
                   id="nom"
                   name="nom"
                   placeholder="Ex: FromSoftware"
                   required>
        </div>

        <div class="form-group">
            <label for="pais">País d'origen:</label>
            <input type="text"
                   id="pais"
                   name="pais"
                   placeholder="Ex: Japó"
                   required>
        </div>

        <div class="form-group">
            <label for="any_fundacio">Any de Fundació:</label>
            <input type="number"
                   id="any_fundacio"
                   name="any_fundacio"
                   min="1800"
                   max="2030"
                   placeholder="Ex: 1994">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-full">➕ Crear Desenvolupador</button>
            <a href="llista_devs.php" class="btn-cancel">Cancel·lar</a>
        </div>

    </form>
</div>

<?php include __DIR__ . '/footer.php'; ?>
