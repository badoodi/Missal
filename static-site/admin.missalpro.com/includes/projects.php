<?php
// Aide partagée pour le module Projets.

function parse_steps_from_post(array $post): array {
  $steps = [];
  foreach ($post['steps'] ?? [] as $raw) {
    $title = trim($raw['title'] ?? '');
    if ($title === '') continue;
    $steps[] = [
      'title' => $title,
      'description' => trim($raw['description'] ?? '') ?: null,
      'done' => isset($raw['done']) ? 1 : 0,
    ];
  }
  return $steps;
}

function save_project_steps(PDO $pdo, int $projectId, array $steps): void {
  $pdo->prepare('DELETE FROM mf_project_steps WHERE project_id = ?')->execute([$projectId]);
  $stmt = $pdo->prepare('INSERT INTO mf_project_steps (project_id, position, title, description, done) VALUES (?, ?, ?, ?, ?)');
  foreach ($steps as $i => $step) {
    $stmt->execute([$projectId, $i, $step['title'], $step['description'], $step['done'] ?? 0]);
  }
}

function project_progress(array $steps): int {
  if (!$steps) return 0;
  $done = 0;
  foreach ($steps as $s) if ($s['done']) $done++;
  return (int) round($done / count($steps) * 100);
}
