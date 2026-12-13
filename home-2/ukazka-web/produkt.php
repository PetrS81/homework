<?php
require __DIR__ . '/inc/hlavicka.php';
$produkt = Db::radek('SELECT * FROM produkty WHERE id = ?', (int)($_GET['id'] ?? 0));
?>
<h1><?= h($produkt['nazev']) ?></h1>
<p><?= h($produkt['popis']) ?></p>
<p class="cena"><?= cena($produkt['cena']) ?></p>
<h1>Doprava a platba</h1>
<p>Doručení do tří pracovních dnů, platba převodem.</p>
<?php require __DIR__ . '/inc/paticka.php';
