<?php
$title = "Boutique";
require_once __DIR__."/partials/header.php";
require_once __DIR__."/db.php";

$q = trim($_GET['q'] ?? '');
$page = max(1, intval($_GET['page'] ?? 1));
$limit = PAGE_SIZE;
$offset = ($page - 1) * $limit;

if ($q !== '') {
  $stm = db()->prepare("SELECT SQL_CALC_FOUND_ROWS id, name, price, image_url FROM products WHERE name LIKE :q OR MATCH(name, description) AGAINST(:q2 IN BOOLEAN MODE) ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
  $like = '%'.$q.'%';
  $stm->bindValue(':q', $like);
  $stm->bindValue(':q2', $q);
} else {
  $stm = db()->prepare("SELECT SQL_CALC_FOUND_ROWS id, name, price, image_url FROM products ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
}
$stm->bindValue(':limit', $limit, PDO::PARAM_INT);
$stm->bindValue(':offset', $offset, PDO::PARAM_INT);
$stm->execute();
$rows = $stm->fetchAll();
$total = db()->query("SELECT FOUND_ROWS() AS t")->fetch()['t'] ?? 0;
$pages = max(1, ceil($total / $limit));
?>
<h1>Boutique</h1>
<?php if ($q !== ''): ?><p>Recherche: <strong><?= htmlspecialchars($q) ?></strong> — <?= intval($total) ?> résultat(s)</p><?php endif; ?>
<div class="grid">
<?php foreach ($rows as $p): ?>
  <div class="card">
    <img src="<?= htmlspecialchars($p['image_url'] ?: 'https://picsum.photos/seed/'.intval($p['id']).'/600/400') ?>" alt="">
    <h3><?= htmlspecialchars($p['name']) ?></h3>
    <div class="price"><?= number_format($p['price'], 0, ',', ' ') ?> FCFA</div>
    <a class="btn" href="<?= BASE_URL ?>/product.php?id=<?= $p['id'] ?>">Voir</a>
    <form action="add_to_cart.php" method="post" style="margin-top:8px;">
      <input type="hidden" name="id" value="<?= $p['id'] ?>">
      <button class="btn primary" type="submit">Ajouter au panier</button>
    </form>
  </div>
<?php endforeach; ?>
</div>
<div class="pagination" style="margin-top:12px;">
<?php for ($i=1; $i<=$pages; $i++): ?>
  <a href="?q=<?= urlencode($q) ?>&page=<?= $i ?>" <?= $i==$page?'style="font-weight:700"':'' ?>><?= $i ?></a>
<?php endfor; ?>
</div>
<?php require_once __DIR__."/partials/footer.php"; ?>
