<?php require __DIR__ . '/../components/header.php'; ?>
<section class="hero">
    <div>
        <p class="eyebrow">Prehľad databázy</p>
        <h1>Správa hier</h1>
        <p>Zobrazovanie, pridávanie, úprava, mazanie a triedenie videohier v databáze.</p>
    </div>
    <a class="btn primary" href="index.php?page=add">+ Pridať hru</a>
</section>

<div class="toolbar">
    <div class="sorts">
        <a href="index.php?page=home&sort=name&direction=ASC">Zoradiť podľa názvu</a>
        <a href="index.php?page=home&sort=rating&direction=DESC">Zoradiť podľa hodnotenia</a>
    </div>
    <?php if (!empty($games)): ?>
        <a class="btn danger" href="index.php?page=delete_all" onclick="return confirm('Naozaj chceš vymazať všetky hry?')">Vymazať všetky hry</a>
    <?php endif; ?>
</div>

<?php if (empty($games)): ?>
    <div class="empty-card">V databáze zatiaľ nie sú žiadne hry.</div>
<?php else: ?>
    <div class="grid">
        <?php foreach ($games as $game): ?>
            <article class="game-card">
                <div class="card-top">
                    <h2><?= htmlspecialchars($game['name']) ?></h2>
                    <span class="rating"><?= (int) $game['rating'] ?>/10</span>
                </div>
                <div class="meta">
                    <span><?= htmlspecialchars($game['genre']) ?></span>
                    <span><?= htmlspecialchars($game['platform']) ?></span>
                </div>
                <div class="actions">
                    <a class="btn small" href="index.php?page=edit&id=<?= (int) $game['id'] ?>">Upraviť hru</a>
                    <a class="btn small danger" href="index.php?page=delete&id=<?= (int) $game['id'] ?>" onclick="return confirm('Naozaj chceš vymazať túto hru?')">Vymazať hru</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/../components/footer.php'; ?>
