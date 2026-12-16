<?php
// Configuration de connexion à la base de données MySQL (LWS : créée depuis
// l'espace client, section "Bases de données"). Renseigne ces 4 valeurs
// après avoir importé sql/schema.sql dans phpMyAdmin.

define('DB_HOST', 'localhost');
define('DB_NAME', 'missal_factures');
define('DB_USER', '');
define('DB_PASS', '');

// Nom affiché de l'entreprise sur les PDF (facture/devis) et emails.
define('COMPANY_NAME', 'Missal Studio');
define('COMPANY_ADDRESS', 'Dakar, Sénégal');
define('COMPANY_EMAIL', 'services@missalpro.com');
define('COMPANY_PHONE', '+221 77 544 70 82');

// Taux de TVA par défaut appliqué aux nouveaux devis/factures (modifiable par document).
define('DEFAULT_TAX_RATE', 18.00);
define('DEFAULT_CURRENCY', 'FCFA');
