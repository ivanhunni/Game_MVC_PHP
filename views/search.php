<?php require __DIR__ . '/../components/header.php'; ?>
<section class="panel">
    <p class="eyebrow">Filter databázy</p>
    <h1>Hľadať hru</h1>

    <form method="POST" class="form inline-form">
        <label>Žáner
            <select name="genre">
                <option value="">-- ľubovoľný --</option>
                <?php foreach ($genres as $genre): ?>
                    <option value="<?= htmlspecialchars($genre) ?>" <?= ($_POST['genre'] ?? '') === $genre ? 'selected' : '' ?>><?= htmlspecialchars($genre) ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>Platforma
            <select name="platform">
                <option value="">-- ľubovoľná --</option>
                <?php foreach ($platforms as $platform): ?>
                    <option value="<?= htmlspecialchars($platform) ?>" <?= ($_POST['platform'] ?? '') === $platform ? 'selected' : '' ?>><?= htmlspecialchars($platform) ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <button class="btn primary" type="submit">Hľadať</button>
    </form>
</section>

<?php if ($results !== null): ?>
    <section class="results">
        <h2>Výsledky vyhľadávania</h2>
        <?php if (empty($results)): ?>
            <div class="empty-card">Neboli nájdené žiadne hry.</div>
        <?php else: ?>
            <div class="grid">
                <?php foreach ($results as $game): ?>
                    <article class="game-card">
                        <div class="card-top">
                            <h2><?= htmlspecialchars($game['name']) ?></h2>
                            <span class="rating"><?= (int) $game['rating'] ?>/10</span>
                        </div>
                        <div class="meta">
                            <span><?= htmlspecialchars($game['genre']) ?></span>
                            <span><?= htmlspecialchars($game['platform']) ?></span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>
<?php require __DIR__ . '/../components/footer.php'; ?>
