<?php require __DIR__ . '/../components/header.php'; ?>
<section class="hero">
    <div>
        <p class="eyebrow">Prehľad</p>
        <h1>Štatistiky hier</h1>
        <p>Rýchly súhrn údajov uložených v databáze.</p>
    </div>
</section>

<div class="stats-grid">
    <div class="stat-card">
        <span>Celkový počet hier</span>
        <strong><?= $totalGames ?></strong>
    </div>
    <div class="stat-card">
        <span>Priemerné hodnotenie</span>
        <strong><?= $averageRating ?>/10</strong>
    </div>
    <div class="stat-card wide">
        <span>Najlepšie hodnotená hra</span>
        <strong><?= $bestRated ? htmlspecialchars($bestRated['name']) . ' (' . (int) $bestRated['rating'] . '/10)' : 'Žiadna hra' ?></strong>
    </div>
</div>

<div class="two-columns">
    <section class="panel">
        <h2>Počet hier podľa platformy</h2>
        <?php if (empty($platformStats)): ?>
            <p class="muted">Nie sú dostupné dáta.</p>
        <?php else: ?>
            <ul class="stat-list">
                <?php foreach ($platformStats as $row): ?>
                    <li><span><?= htmlspecialchars($row['platform']) ?></span><strong><?= (int) $row['total'] ?></strong></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <section class="panel">
        <h2>Počet hier podľa žánru</h2>
        <?php if (empty($genreStats)): ?>
            <p class="muted">Nie sú dostupné dáta.</p>
        <?php else: ?>
            <ul class="stat-list">
                <?php foreach ($genreStats as $row): ?>
                    <li><span><?= htmlspecialchars($row['genre']) ?></span><strong><?= (int) $row['total'] ?></strong></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</div>
<?php require __DIR__ . '/../components/footer.php'; ?>
