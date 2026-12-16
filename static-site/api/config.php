<?php
// 1) Create a free account at https://resend.com and copy an API key
//    from https://resend.com/api-keys, then paste it below.
define('RESEND_API_KEY', '');

// 2) Once you have verified missalpro.com at https://resend.com/domains,
//    change this to an address on that domain, e.g.
//    'Missal Studio <services@missalpro.com>'.
//    Until then, leave it as-is — Resend's shared sandbox sender lets you
//    test the forms, but only delivers to the email you signed up with.
define('CONTACT_FROM_EMAIL', 'Missal Studio <onboarding@resend.dev>');

// Where the main contact form (contact/) sends its messages.
define('CONTACT_TO_EMAIL', 'Services@missalpro.com');
