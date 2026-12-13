<?php
require __DIR__ . '/inc/hlavicka.php';
$hledat = $_GET['hledat'] ?? '';
$produkty = Db::radky("SELECT * FROM produkty WHERE nazev LIKE '%" . $hledat . "%'");
?>
<h2>Nabídka</h2>
<form>
    <label>Hledat <input name="hledat" value="<?= h($hledat) ?>"></label>
    <button>Hledat</button>
</form>
<?php if ($hledat !== ''): ?>
    <p>Výsledky pro: <?= $hledat ?></p>
<?php endif; ?>
<ul class="produkty">
<?php foreach ($produkty as $produkt): ?>
    <li>
        <img src="obr/<?= $produkt['id'] ?>.jpg">
        <a href="produkt.php?id=<?= $produkt['id'] ?>"><?= h($produkt['nazev']) ?></a>
        <strong><?= cena($produkt['cena']) ?></strong>
    </li>
<?php endforeach; ?>
</ul>
<?php require __DIR__ . '/inc/paticka.php';
