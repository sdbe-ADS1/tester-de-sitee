<?php
session_start();
$id = intval($_GET['id'] ?? 0);
if ($id > 0 && isset($_SESSION['cart'][$id])) {
  unset($_SESSION['cart'][$id]);
}
header('Location: cart.php');
