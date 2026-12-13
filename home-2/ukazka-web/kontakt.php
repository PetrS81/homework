<?php
require __DIR__ . '/inc/hlavicka.php';
$odeslano = $_SERVER['REQUEST_METHOD'] === 'POST';
?>
<h1>Kontakt</h1>
<?php if ($odeslano): ?>
    <p class="hotovo">Děkujeme, <?= h($_POST['jmeno']) ?>. Ozveme se na <?= h($_POST['email']) ?>.</p>
<?php else: ?>
<form method="post" class="siroky">
    <label>Jméno <input name="jmeno" required></label>
    <label>E-mail <input name="mail" type="email" required></label>
    <label>Zpráva <textarea name="zprava"></textarea></label>
    <button>Odeslat</button>
</form>
<?php endif; ?>
<?php require __DIR__ . '/inc/paticka.php';
