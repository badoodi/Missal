<?php
/** Sends one email through the Resend HTTP API. Requires the cURL extension (enabled by default on LWS). */
function send_resend_email($to, $fromHeader, $replyTo, $subject, $text) {
  $apiKey = defined('RESEND_API_KEY') ? RESEND_API_KEY : '';
  if ($apiKey === '') {
    return ['ok' => false, 'error' => 'not_configured'];
  }

  $payload = json_encode([
    'from' => $fromHeader,
    'to' => [$to],
    'reply_to' => $replyTo,
    'subject' => $subject,
    'text' => $text,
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
    CURLOPT_TIMEOUT => 15,
  ]);
  $response = curl_exec($ch);
  $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
  $curlErr = curl_error($ch);
  curl_close($ch);

  if ($curlErr || $status >= 300) {
    error_log('Resend send failed: ' . ($curlErr ?: ('HTTP ' . $status . ' — ' . $response)));
    return ['ok' => false, 'error' => $curlErr ?: ('http_' . $status)];
  }

  return ['ok' => true];
}
