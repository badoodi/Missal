<?php
// Aide partagée pour le module Formulaires.

function parse_questions_from_post(array $post): array {
  $questions = [];
  foreach ($post['questions'] ?? [] as $raw) {
    $text = trim($raw['text'] ?? '');
    if ($text === '') continue;
    $type = $raw['type'] ?? 'texte_court';
    if (!array_key_exists($type, FORM_QUESTION_TYPE_LABELS)) $type = 'texte_court';
    $optionsRaw = trim($raw['options'] ?? '');
    $options = null;
    if (in_array($type, ['choix_unique', 'choix_multiple'], true) && $optionsRaw !== '') {
      $lines = array_values(array_filter(array_map('trim', explode("\n", $optionsRaw))));
      $options = $lines ? implode("\n", $lines) : null;
    }
    $questions[] = [
      'text' => $text,
      'type' => $type,
      'options' => $options,
      'required' => isset($raw['required']) ? 1 : 0,
      'depends_on_text' => trim($raw['depends_on_text'] ?? '') ?: null,
      'depends_on_value' => trim($raw['depends_on_value'] ?? '') ?: null,
    ];
  }
  return $questions;
}

/** Remplace toutes les questions d'un formulaire et résout les dépendances conditionnelles par texte. */
function save_form_questions(PDO $pdo, int $formId, array $questions): void {
  $pdo->prepare('DELETE FROM mf_form_questions WHERE form_id = ?')->execute([$formId]);

  $insertedIdsByText = [];
  $stmt = $pdo->prepare('INSERT INTO mf_form_questions (form_id, position, question_text, type, options, required) VALUES (?, ?, ?, ?, ?, ?)');
  foreach ($questions as $i => $q) {
    $stmt->execute([$formId, $i, $q['text'], $q['type'], $q['options'], $q['required']]);
    $questions[$i]['id'] = (int) $pdo->lastInsertId();
    if (!isset($insertedIdsByText[$q['text']])) {
      $insertedIdsByText[$q['text']] = $questions[$i]['id'];
    }
  }

  $updStmt = $pdo->prepare('UPDATE mf_form_questions SET show_if_question_id = ?, show_if_value = ? WHERE id = ?');
  foreach ($questions as $q) {
    if (!empty($q['depends_on_text']) && isset($insertedIdsByText[$q['depends_on_text']])) {
      $targetId = $insertedIdsByText[$q['depends_on_text']];
      if ($targetId !== $q['id']) {
        $updStmt->execute([$targetId, $q['depends_on_value'], $q['id']]);
      }
    }
  }
}
