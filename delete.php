<?php
require_once "connection.php";

$id = (int)($_GET["id"] ?? 0);
if ($id > 0) {
  $stmt = $pdo->prepare("DELETE FROM journal_entries WHERE id = ?");
  $stmt->execute([$id]);
}
header("Location: index.php");
exit;