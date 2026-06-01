<?php require __DIR__ . '/../components/header.php'; ?>
<section class="panel narrow">
    <p class="eyebrow">Úprava záznamu</p>
    <h1>Upraviť hru</h1>

    <?php require __DIR__ . '/partials/errors.php'; ?>

    <form method="POST" class="form">
        <label>Názov hry
            <input type="text" name="name" required value="<?= htmlspecialchars($_POST['name'] ?? $game['name']) ?>">
        </label>

        <label>Žáner
            <select name="genre" required>
                <?php foreach ($genres as $genre): ?>
                    <?php $selectedGenre = $_POST['genre'] ?? $game['genre']; ?>
                    <option value="<?= htmlspecialchars($genre) ?>" <?= $selectedGenre === $genre ? 'selected' : '' ?>><?= htmlspecialchars($genre) ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>Platforma
            <select name="platform" required>
                <?php foreach ($platforms as $platform): ?>
                    <?php $selectedPlatform = $_POST['platform'] ?? $game['platform']; ?>
                    <option value="<?= htmlspecialchars($platform) ?>" <?= $selectedPlatform === $platform ? 'selected' : '' ?>><?= htmlspecialchars($platform) ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>Hodnotenie
            <input type="number" name="rating" min="1" max="10" required value="<?= htmlspecialchars($_POST['rating'] ?? $game['rating']) ?>">
        </label>

        <button class="btn primary" type="submit">Uložiť zmeny</button>
    </form>
</section>
<?php require __DIR__ . '/../components/footer.php'; ?>
