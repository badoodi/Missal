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
