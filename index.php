<?php
$title = "Accueil";
require_once __DIR__."/partials/header.php";
require_once __DIR__."/db.php";

$stm = db()->prepare("SELECT id, name, price, image_url FROM products ORDER BY created_at DESC LIMIT 8");
$stm->execute();
$latest = $stm->fetchAll();
?>
<section class="hero">
  <div>
    <h1><?= htmlspecialchars(BRAND_SLOGAN) ?></h1>
    <p>Chez <?= htmlspecialchars(BRAND_NAME) ?>, la lingerie est une invitation à embrasser votre féminité. Découvrez nos collections raffinées, en boutique et en ligne.</p>
    <p><a class="btn primary" href="<?= BASE_URL ?>/shop.php">Découvrir la boutique</a></p>
    <p class="badge">Abidjan • Qualité • Élégance</p>
  </div>
  <img src="https://images.unsplash.com/photo-1548802673-380ab8ebc7b7?q=80&w=1200&auto=format&fit=crop" alt="Lingerie">
</section>

<h2 style="margin-top:24px;">Nouveautés</h2>
<div class="grid">
<?php foreach ($latest as $p): ?>
  <div class="card">
    <img src="<?= htmlspecialchars($p['image_url'] ?: 'https://picsum.photos/seed/'.intval($p['id']).'/600/400') ?>" alt="">
    <h3><?= htmlspecialchars($p['name']) ?></h3>
    <div class="price"><?= number_format($p['price'], 0, ',', ' ') ?> FCFA</div>
    <a class="btn" href="<?= BASE_URL ?>/product.php?id=<?= $p['id'] ?>">Voir</a>
  </div>
<?php endforeach; ?>
</div>
<?php require_once __DIR__."/partials/footer.php"; ?>
