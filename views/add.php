<?php require __DIR__ . '/../components/header.php'; ?>
<section class="panel narrow">
    <p class="eyebrow">Nový záznam</p>
    <h1>Pridať hru</h1>

    <?php require __DIR__ . '/partials/errors.php'; ?>

    <form method="POST" class="form">
        <label>Názov hry
            <input type="text" name="name" required placeholder="Napr. Cyber Storm">
        </label>

        <label>Žáner
            <select name="genre" required>
                <?php foreach ($genres as $genre): ?>
                    <option value="<?= htmlspecialchars($genre) ?>"><?= htmlspecialchars($genre) ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>Platforma
            <select name="platform" required>
                <?php foreach ($platforms as $platform): ?>
                    <option value="<?= htmlspecialchars($platform) ?>"><?= htmlspecialchars($platform) ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>Hodnotenie
            <input type="number" name="rating" min="1" max="10" required placeholder="1 - 10">
        </label>

        <button class="btn primary" type="submit">Pridať</button>
    </form>
</section>
<?php require __DIR__ . '/../components/footer.php'; ?>
