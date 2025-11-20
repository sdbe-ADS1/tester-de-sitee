<?php
session_start();
require_once __DIR__."/partials/header.php";
require_once __DIR__."/db.php";

$cart = $_SESSION['cart'] ?? []; // [product_id => qty]
$items = [];
$total = 0.0;
if ($cart) {
  $ids = implode(',', array_map('intval', array_keys($cart)));
  $rows = db()->query("SELECT id, name, price FROM products WHERE id IN ($ids)")->fetchAll();
  $map = [];
  foreach ($rows as $r) $map[$r['id']] = $r;
  foreach ($cart as $pid=>$qty) {
    if (!isset($map[$pid])) continue;
    $line = $map[$pid];
    $line['qty'] = $qty;
    $line['line_total'] = $qty * floatval($line['price']);
    $items[] = $line;
    $total += $line['line_total'];
  }
}
?>
<h1>Panier</h1>
<?php if (!$items): ?>
  <p>Votre panier est vide.</p>
<?php else: ?>
  <table class="table">
    <tr><th>Produit</th><th>Prix</th><th>Qté</th><th>Total</th><th></th></tr>
    <?php foreach ($items as $it): ?>
      <tr>
        <td><?= htmlspecialchars($it['name']) ?></td>
        <td><?= number_format($it['price'], 0, ',', ' ') ?> FCFA</td>
        <td><?= intval($it['qty']) ?></td>
        <td><?= number_format($it['line_total'], 0, ',', ' ') ?> FCFA</td>
        <td><a class="btn" href="remove_from_cart.php?id=<?= $it['id'] ?>">Retirer</a></td>
      </tr>
    <?php endforeach; ?>
    <tr><th colspan="3" style="text-align:right">Total</th><th><?= number_format($total, 0, ',', ' ') ?> FCFA</th><th></th></tr>
  </table>

  <h3>Coordonnées de livraison</h3>
  <form action="whatsapp.php" method="post">
    <div class="row">
      <div><label>Nom</label><input required name="name" /></div>
      <div><label>Téléphone</label><input required name="phone" value="<?= htmlspecialchars(BRAND_PHONE_DISPLAY) ?>" /></div>
    </div>
    <label>Adresse de livraison</label>
    <textarea required name="address"><?= htmlspecialchars(BRAND_ADDRESS) ?></textarea>
    <input type="hidden" name="confirm" value="1">
    <button class="btn primary" type="submit">Confirmer via WhatsApp</button>
    <p class="warn" style="margin-top:8px;">Un message prérempli s’ouvrira dans WhatsApp vers la boutique.</p>
  </form>
<?php endif; ?>
<?php require_once __DIR__."/partials/footer.php"; ?>
