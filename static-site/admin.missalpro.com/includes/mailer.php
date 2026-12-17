<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../api/config.php'; // fournit RESEND_API_KEY, CONTACT_FROM_EMAIL

/**
 * Envoie un email avec une pièce jointe PDF via l'API Resend.
 * Réutilise la même clé API que le formulaire de contact du site public.
 */
function send_document_email(string $to, string $subject, string $text, string $pdfContent, string $pdfFilename): array {
  $apiKey = defined('RESEND_API_KEY') ? RESEND_API_KEY : '';
  if ($apiKey === '') {
    return ['ok' => false, 'error' => 'not_configured'];
  }

  $payload = json_encode([
    'from' => CONTACT_FROM_EMAIL,
    'to' => [$to],
    'reply_to' => COMPANY_EMAIL,
    'subject' => $subject,
    'text' => $text,
    'attachments' => [[
      'filename' => $pdfFilename,
      'content' => base64_encode($pdfContent),
    ]],
  ]);

  $ch = curl_init('https://api.resend.com/emails');
  curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $payload,
    CURLOPT_HTTPHEADER => [
      'Authorization: Bearer ' . $apiKey,
      'Content-Type: application/json',
    ],
    CURLOPT_TIMEOUT => 20,
  ]);
  $response = curl_exec($ch);
  $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
  $curlErr = curl_error($ch);
  curl_close($ch);

  if ($curlErr || $status >= 300) {
    error_log('Resend send (attachment) failed: ' . ($curlErr ?: ('HTTP ' . $status . ' — ' . $response)));
    return ['ok' => false, 'error' => $curlErr ?: ('http_' . $status)];
  }

  return ['ok' => true];
}
