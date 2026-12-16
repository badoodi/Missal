<?php
/**
 * Allowlist of addresses the "Contacter" button on the Studio team cards is
 * allowed to send to. The client only ever sends the address it already
 * displayed — this list is what stops someone from posting an arbitrary
 * "to" address at the endpoint and turning it into an open mail relay.
 */
return [
  'badara.diaw@missalpro.com' => ['name' => 'Badara Diaw'],
  'hawa.kome@missalpro.com' => ['name' => 'Hawa Kome'],
  'alamine.diaw@missalpro.com' => ['name' => 'Alamine Diaw'],
  'aissatou.ba@missalpro.com' => ['name' => 'Aïssatou Bâ'],
];
