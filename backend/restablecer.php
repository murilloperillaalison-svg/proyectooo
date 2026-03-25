<?php
require "conexion.php";

$token = $_GET['token'] ?? null;

if (!$token) {
  die("Token inválido");
}

$stmt = $pdo->prepare("
  SELECT * FROM password_resets
  WHERE token = ? AND used = 0 AND expires_at > NOW()
");
$stmt->execute([$token]);
$reset = $stmt->fetch();

if (!$reset) {
  die("Este enlace no es válido o ya fue utilizado.");
}
