<?php
session_start();
require_once __DIR__."/db.php";
require_once __DIR__."/config.php";

if (!($_POST['confirm'] ?? null)) { header('Location: cart.php'); exit; }

$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');

$cart = $_SESSION['cart'] ?? [];
if (!$cart) { header('Location: cart.php'); exit; }

$ids = implode(',', array_map('intval', array_keys($cart)));
$rows = db()->query("SELECT id, name, price FROM products WHERE id IN ($ids)")->fetchAll();
$map = [];
foreach ($rows as $r) $map[$r['id']] = $r;

$lines = [];
$total = 0.0;
foreach ($cart as $pid=>$qty) {
  if (!isset($map[$pid])) continue;
  $p = $map[$pid];
  $line_total = $qty * floatval($p['price']);
  $total += $line_total;
  $lines[] = "{$p['name']} x{$qty} — ".number_format($line_total, 0, ',', ' ')." FCFA";
}
$summary = implode("\n", $lines);
$header = "Nouvelle commande ".BRAND_NAME.":%0A";
$payload = $header."%0A".$summary."%0A%0ATotal: ".number_format($total,0,',',' ')." FCFA%0A%0AClient: ".rawurlencode($name)."%0ATéléphone: ".rawurlencode($phone)."%0AAdresse: ".rawurlencode($address);
$url = "https://wa.me/".WHATSAPP_NUMBER."?text=".$payload;

unset($_SESSION['cart']);
header("Location: $url");
exit;
