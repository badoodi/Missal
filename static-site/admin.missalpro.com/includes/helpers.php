<?php
// Aides partagées par les modules Projets et Formulaires.

function site_base_url(): string {
  $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
  $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
  return $scheme . '://' . $host;
}

// Adresse du site principal, pour tout lien public généré depuis l'admin
// (sous-domaine admin.missalpro.com) : vérification de document, suivi de
// projet, formulaire. Ne jamais utiliser site_base_url() pour ces liens,
// car il renverrait l'adresse du sous-domaine admin.
function public_base_url(): string {
  return defined('PUBLIC_SITE_URL') && PUBLIC_SITE_URL !== '' ? rtrim(PUBLIC_SITE_URL, '/') : site_base_url();
}

function generate_share_code(): string {
  $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // sans caractères ambigus (0/O, 1/I)
  $code = '';
  for ($i = 0; $i < 8; $i++) {
    $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
  }
  return $code;
}

function compute_discounted_amount(float $amount, string $discountType, float $discountValue): array {
  $discountAmount = 0.0;
  if ($discountType === 'percent') {
    $discountAmount = round($amount * (min(max($discountValue, 0), 100) / 100), 2);
  } elseif ($discountType === 'fixed') {
    $discountAmount = round(min(max($discountValue, 0), $amount), 2);
  }
  $final = round($amount - $discountAmount, 2);
  return [$discountAmount, $final];
}

const PROJECT_TYPES = ['Logo', 'Identité visuelle', 'Affiche / Flyer', 'Packaging', 'Réseaux sociaux', 'Print / Presse', 'UI / Web', 'Autre'];

const PROJECT_STATUS_LABELS = [
  'a_faire' => 'À faire',
  'en_cours' => 'En cours',
  'termine' => 'Terminé',
  'annule' => 'Annulé',
];

const FORM_QUESTION_TYPE_LABELS = [
  'texte_court' => 'Texte court',
  'texte_long' => 'Texte long',
  'choix_unique' => 'Choix unique',
  'choix_multiple' => 'Choix multiple',
  'oui_non' => 'Oui / Non',
  'nombre' => 'Nombre',
  'date' => 'Date',
];

const FORM_QUESTION_TYPE_ICONS = [
  'texte_court' => '<polyline points="4 7 4 4 20 4 20 7"/><line x1="9" y1="20" x2="15" y2="20"/><line x1="12" y1="4" x2="12" y2="20"/>',
  'texte_long' => '<line x1="21" y1="6" x2="3" y2="6"/><line x1="15" y1="12" x2="3" y2="12"/><line x1="17" y1="18" x2="3" y2="18"/>',
  'choix_unique' => '<circle cx="12" cy="12" r="9"/>',
  'choix_multiple' => '<path d="M9 11l2 2 4-4"/><rect x="3" y="3" width="18" height="18" rx="2"/>',
  'oui_non' => '<circle cx="12" cy="12" r="10"/><path d="M9 12l2 2 4-4"/>',
  'nombre' => '<line x1="4" y1="9" x2="20" y2="9"/><line x1="4" y1="15" x2="20" y2="15"/><line x1="10" y1="3" x2="8" y2="21"/><line x1="16" y1="3" x2="14" y2="21"/>',
  'date' => '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
];

const FORM_QUESTION_TYPE_PREVIEWS = [
  'texte_court' => 'Réponse courte du client',
  'texte_long' => 'Réponse longue du client',
  'choix_unique' => 'Un choix parmi les options',
  'choix_multiple' => 'Plusieurs choix possibles',
  'oui_non' => 'Oui ou Non',
  'nombre' => 'Valeur numérique',
  'date' => 'Une date',
];
