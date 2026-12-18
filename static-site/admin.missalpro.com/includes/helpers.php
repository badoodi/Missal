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

const EVENT_TYPE_LABELS = [
  'tache' => 'Tâche',
  'rendez_vous' => 'Rendez-vous',
  'projet' => 'Projet',
  'livraison' => 'Livraison',
];

const EVENT_TYPE_ICONS = [
  'tache' => '<path d="M9 11l2 2 4-4"/><rect x="3" y="3" width="18" height="18" rx="2"/>',
  'rendez_vous' => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
  'projet' => '<path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>',
  'livraison' => '<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/>',
];

const EVENT_DURATION_OPTIONS = [
  15 => '15 min', 30 => '30 min', 45 => '45 min', 60 => '1 h',
  90 => '1 h 30', 120 => '2 h', 180 => '3 h', 240 => '4 h',
];

// Reçoit un champ $_FILES, le valide (image PNG/JPG/WEBP, 4 Mo max) et le déplace
// vers $destDir (chemin absolu disque). Retourne le chemin web public (relatif à
// la racine du site, ex. "/uploads/avatars/xxx.png") ou null si aucun fichier envoyé.
function handle_upload(string $field, string $destDir, string $publicPrefix): ?string {
  if (empty($_FILES[$field]['name']) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
    return null;
  }
  if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
    throw new RuntimeException("Erreur lors de l'envoi du fichier.");
  }
  $allowed = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp'];
  $mime = mime_content_type($_FILES[$field]['tmp_name']);
  if (!isset($allowed[$mime])) {
    throw new RuntimeException('Format non supporté (PNG, JPG ou WEBP uniquement).');
  }
  if ($_FILES[$field]['size'] > 4 * 1024 * 1024) {
    throw new RuntimeException('Fichier trop volumineux (4 Mo max).');
  }
  $filename = $field . '-' . bin2hex(random_bytes(6)) . '.' . $allowed[$mime];
  $destPath = rtrim($destDir, '/') . '/' . $filename;
  if (!move_uploaded_file($_FILES[$field]['tmp_name'], $destPath)) {
    throw new RuntimeException("Impossible d'enregistrer le fichier.");
  }
  return rtrim($publicPrefix, '/') . '/' . $filename;
}

// Reçoit le contenu d'un <canvas> de signature (data URL "data:image/png;base64,...")
// et l'enregistre comme PNG vers $destDir. Retourne le chemin web public, ou null
// si $dataUrl n'est pas une data URL PNG valide (ex. champ vide : pas de nouvelle signature).
function save_signature_png(string $dataUrl, string $destDir, string $publicPrefix): ?string {
  $prefix = 'data:image/png;base64,';
  if (strpos($dataUrl, $prefix) !== 0) {
    return null;
  }
  $data = base64_decode(substr($dataUrl, strlen($prefix)));
  if ($data === false || strlen($data) < 100) {
    return null;
  }
  $filename = 'signature-' . bin2hex(random_bytes(6)) . '.png';
  $destPath = rtrim($destDir, '/') . '/' . $filename;
  if (!file_put_contents($destPath, $data)) {
    throw new RuntimeException("Impossible d'enregistrer la signature.");
  }
  return rtrim($publicPrefix, '/') . '/' . $filename;
}
