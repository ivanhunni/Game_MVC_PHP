<?php require __DIR__ . '/../components/header.php'; ?>
<section class="panel narrow">
    <p class="eyebrow">Automatické dáta</p>
    <h1>Generátor hier</h1>
    <p class="muted">Zadaj počet hier, ktoré sa majú náhodne vygenerovať a uložiť do databázy.</p>

    <?php require __DIR__ . '/partials/errors.php'; ?>

    <form method="POST" class="form">
        <label>Počet hier
            <input type="number" name="count" min="1" max="1000" required placeholder="Napr. 10">
        </label>
        <button class="btn primary" type="submit">Vygenerovať</button>
    </form>
</section>
<?php require __DIR__ . '/../components/footer.php'; ?>
