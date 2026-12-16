<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: /admin/clients/');
  exit;
}
csrf_check();

$id = (int) ($_POST['id'] ?? 0);
try {
  $stmt = db()->prepare('DELETE FROM clients WHERE id = ?');
  $stmt->execute([$id]);
} catch (PDOException $e) {
  // Contrainte de clé étrangère : le client a des devis/factures liés.
  header('Location: /admin/clients/modifier.php?id=' . $id . '&error=lie');
  exit;
}

header('Location: /admin/clients/');
exit;
