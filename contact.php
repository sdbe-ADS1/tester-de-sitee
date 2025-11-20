<?php
$title = "Contact";
require_once __DIR__."/partials/header.php";
require_once __DIR__."/config.php";
?>
<h1>Contact</h1>
<div class="grid" style="grid-template-columns: 1fr 1fr;">
  <div>
    <h3>Coordonnées</h3>
    <p>Adresse: <?= htmlspecialchars(BRAND_ADDRESS) ?></p>
    <p>Téléphone: <a href="tel:+<?= WHATSAPP_NUMBER ?>">+<?= WHATSAPP_NUMBER ?></a> (WhatsApp)</p>
    <p>Email: <a href="mailto:<?= htmlspecialchars(BRAND_EMAIL) ?>"><?= htmlspecialchars(BRAND_EMAIL) ?></a></p>
    <p>Horaires: <?= htmlspecialchars(OPENING_HOURS) ?></p>

    <h3>Réseaux sociaux</h3>
    <ul>
      <?php foreach (SOCIALS as $label=>$link): ?>
        <li><a href="<?= htmlspecialchars($link) ?>" target="_blank"><?= htmlspecialchars($label) ?></a></li>
      <?php endforeach; ?>
    </ul>
  </div>
  <div>
    <h3>Nous trouver</h3>
    <?= GOOGLE_MAPS_IFRAME ?>
  </div>
</div>
<?php require_once __DIR__."/partials/footer.php"; ?>
