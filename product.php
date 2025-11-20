<?php
require_once __DIR__."/partials/header.php";
require_once __DIR__."/db.php";

$id = intval($_GET['id'] ?? 0);
$stm = db()->prepare("SELECT * FROM products WHERE id = ?");
$stm->execute([$id]);
$p = $stm->fetch();
if (!$p) { echo "<p>Produit introuvable.</p>"; require_once __DIR__."/partials/footer.php"; exit; }

$rv = db()->prepare("SELECT * FROM reviews WHERE product_id = ? ORDER BY created_at DESC LIMIT 20");
$rv->execute([$id]);
$reviews = $rv->fetchAll();
?>
<div class="product">
  <div>
    <img src="<?= htmlspecialchars($p['image_url'] ?: 'https://picsum.photos/seed/'.intval($p['id']).'/1200/800') ?>" alt="">
  </div>
  <div>
    <h1><?= htmlspecialchars($p['name']) ?></h1>
    <div class="price" style="font-size:22px;"><?= number_format($p['price'], 0, ',', ' ') ?> FCFA</div>
    <p><?= nl2br(htmlspecialchars($p['description'] ?: '')) ?></p>
    <form action="add_to_cart.php" method="post">
      <input type="hidden" name="id" value="<?= $p['id'] ?>">
      <button class="btn primary" type="submit">Ajouter au panier</button>
    </form>
  </div>
</div>

<h3 style="margin-top:24px;">Avis récents</h3>
<?php if (!$reviews): ?>
  <p>Pas encore d'avis.</p>
<?php else: ?>
  <table class="table">
    <tr><th>Note</th><th>Auteur</th><th>Commentaire</th><th>Date</th></tr>
    <?php foreach ($reviews as $r): ?>
      <tr>
        <td><?= intval($r['rating']) ?>/5</td>
        <td><?= htmlspecialchars($r['author'] ?: 'Anonyme') ?></td>
        <td><?= htmlspecialchars($r['comment'] ?: '') ?></td>
        <td><?= htmlspecialchars($r['created_at']) ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
<?php endif; ?>

<?php require_once __DIR__."/partials/footer.php"; ?>
