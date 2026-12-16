<?php
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/config.php';
require __DIR__ . '/send-resend.php';
$team = require __DIR__ . '/team.php';

function fail_field($field) {
  http_response_code(400);
  echo json_encode(['ok' => false, 'error' => 'invalid_field', 'field' => $field]);
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['ok' => false, 'error' => 'method_not_allowed']);
  exit;
}

$body = json_decode(file_get_contents('php://input'), true);
if (!is_array($body)) fail_field('body');

$to = trim((string)($body['to'] ?? ''));
$name = trim((string)($body['name'] ?? ''));
$email = trim((string)($body['email'] ?? ''));
$subject = trim((string)($body['subject'] ?? ''));
$message = trim((string)($body['message'] ?? ''));

// Only ever deliver to a known team address — never trust an arbitrary
// client-supplied recipient, or this endpoint becomes an open mail relay.
if (!isset($team[$to])) fail_field('to');
if ($name === '') fail_field('name');
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) fail_field('email');
if ($subject === '') fail_field('subject');
if (mb_strlen($message) < 12) fail_field('message');

$result = send_resend_email(
  $to,
  CONTACT_FROM_EMAIL,
  $email,
  '[' . $subject . '] ' . $name,
  $message . "\n\n— " . $name . ' · ' . $email
);

if (!$result['ok']) {
  http_response_code(502);
  echo json_encode(['ok' => false, 'error' => 'send_failed']);
  exit;
}

echo json_encode(['ok' => true]);
