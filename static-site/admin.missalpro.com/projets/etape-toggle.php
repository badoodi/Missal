<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /projets/'); exit; }
csrf_check();

$stepId = (int) ($_POST['step_id'] ?? 0);
$projectId = (int) ($_POST['project_id'] ?? 0);

$stmt = db()->prepare('SELECT done FROM mf_project_steps WHERE id = ? AND project_id = ?');
$stmt->execute([$stepId, $projectId]);
$step = $stmt->fetch();
if ($step) {
  db()->prepare('UPDATE mf_project_steps SET done = ? WHERE id = ?')->execute([$step['done'] ? 0 : 1, $stepId]);
}

header('Location: /projets/voir.php?id=' . $projectId);
exit;
