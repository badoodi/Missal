-- Missal Studio — Gestion factures & devis
-- Schéma MySQL à importer une fois (phpMyAdmin / LWS) avant la mise en ligne du dashboard.
-- Charset utf8mb4 pour les accents français.
--
-- Toutes les tables sont préfixées par "mf_" (Missal Factures) : la base
-- MySQL de l'hébergement est partagée avec d'autres applications, et ce
-- préfixe évite tout conflit de nom avec leurs propres tables (ex. un
-- "clients" ou "invoices" déjà existant ailleurs dans la même base).

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS mf_members (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin', 'membre') NOT NULL DEFAULT 'membre',
  active TINYINT(1) NOT NULL DEFAULT 1,
  avatar_path VARCHAR(255) NULL,
  headline VARCHAR(160) NULL COMMENT 'Courte fonction affichée sous le nom (ex. "Designer & créatif")',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Si mf_members existait déjà avant l'ajout de ces 2 colonnes (import précédent
-- de ce schéma), cette ALTER les ajoute sans erreur ; sinon elle ne fait rien
-- puisqu'elles sont déjà dans la CREATE TABLE ci-dessus.
ALTER TABLE mf_members
  ADD COLUMN IF NOT EXISTS avatar_path VARCHAR(255) NULL,
  ADD COLUMN IF NOT EXISTS headline VARCHAR(160) NULL COMMENT 'Courte fonction affichée sous le nom (ex. "Designer & créatif")';

CREATE TABLE IF NOT EXISTS mf_clients (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(190) NOT NULL,
  company VARCHAR(190) NULL,
  email VARCHAR(190) NULL,
  phone VARCHAR(60) NULL,
  address TEXT NULL,
  notes TEXT NULL,
  created_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (created_by) REFERENCES mf_members(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS mf_quotes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  number VARCHAR(40) NOT NULL UNIQUE,
  client_id INT UNSIGNED NOT NULL,
  subject VARCHAR(255) NULL,
  status ENUM('brouillon', 'envoye', 'accepte', 'refuse', 'expire') NOT NULL DEFAULT 'brouillon',
  issue_date DATE NOT NULL,
  valid_until DATE NULL,
  currency VARCHAR(10) NOT NULL DEFAULT 'FCFA',
  apply_tax TINYINT(1) NOT NULL DEFAULT 1,
  tax_rate DECIMAL(5,2) NOT NULL DEFAULT 18.00,
  discount_type ENUM('none', 'percent', 'fixed') NOT NULL DEFAULT 'none',
  discount_value DECIMAL(14,2) NOT NULL DEFAULT 0,
  discount_amount DECIMAL(14,2) NOT NULL DEFAULT 0,
  subtotal DECIMAL(14,2) NOT NULL DEFAULT 0,
  tax_amount DECIMAL(14,2) NOT NULL DEFAULT 0,
  total DECIMAL(14,2) NOT NULL DEFAULT 0,
  notes TEXT NULL,
  converted_invoice_id INT UNSIGNED NULL,
  verification_token VARCHAR(64) NULL,
  created_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (client_id) REFERENCES mf_clients(id) ON DELETE RESTRICT,
  FOREIGN KEY (created_by) REFERENCES mf_members(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS mf_quote_items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  quote_id INT UNSIGNED NOT NULL,
  position SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  description VARCHAR(255) NOT NULL,
  quantity DECIMAL(10,2) NOT NULL DEFAULT 1,
  unit_price DECIMAL(14,2) NOT NULL DEFAULT 0,
  line_total DECIMAL(14,2) NOT NULL DEFAULT 0,
  FOREIGN KEY (quote_id) REFERENCES mf_quotes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS mf_invoices (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  number VARCHAR(40) NOT NULL UNIQUE,
  client_id INT UNSIGNED NOT NULL,
  quote_id INT UNSIGNED NULL,
  subject VARCHAR(255) NULL,
  is_proforma TINYINT(1) NOT NULL DEFAULT 0,
  status ENUM('brouillon', 'envoyee', 'payee', 'partiellement_payee', 'en_retard', 'annulee') NOT NULL DEFAULT 'brouillon',
  issue_date DATE NOT NULL,
  due_date DATE NULL,
  currency VARCHAR(10) NOT NULL DEFAULT 'FCFA',
  apply_tax TINYINT(1) NOT NULL DEFAULT 1,
  tax_rate DECIMAL(5,2) NOT NULL DEFAULT 18.00,
  discount_type ENUM('none', 'percent', 'fixed') NOT NULL DEFAULT 'none',
  discount_value DECIMAL(14,2) NOT NULL DEFAULT 0,
  discount_amount DECIMAL(14,2) NOT NULL DEFAULT 0,
  subtotal DECIMAL(14,2) NOT NULL DEFAULT 0,
  tax_amount DECIMAL(14,2) NOT NULL DEFAULT 0,
  total DECIMAL(14,2) NOT NULL DEFAULT 0,
  paid_amount DECIMAL(14,2) NOT NULL DEFAULT 0,
  deposit_percent DECIMAL(5,2) NULL,
  delivery_date DATE NULL,
  notes TEXT NULL,
  verification_token VARCHAR(64) NULL,
  created_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (client_id) REFERENCES mf_clients(id) ON DELETE RESTRICT,
  FOREIGN KEY (quote_id) REFERENCES mf_quotes(id) ON DELETE SET NULL,
  FOREIGN KEY (created_by) REFERENCES mf_members(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE mf_invoices
  ADD COLUMN IF NOT EXISTS delivery_date DATE NULL;

CREATE TABLE IF NOT EXISTS mf_invoice_items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  invoice_id INT UNSIGNED NOT NULL,
  position SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  description VARCHAR(255) NOT NULL,
  quantity DECIMAL(10,2) NOT NULL DEFAULT 1,
  unit_price DECIMAL(14,2) NOT NULL DEFAULT 0,
  line_total DECIMAL(14,2) NOT NULL DEFAULT 0,
  FOREIGN KEY (invoice_id) REFERENCES mf_invoices(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS mf_invoice_payments (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  invoice_id INT UNSIGNED NOT NULL,
  amount DECIMAL(14,2) NOT NULL,
  paid_at DATE NOT NULL,
  method VARCHAR(60) NULL,
  notes VARCHAR(255) NULL,
  created_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (invoice_id) REFERENCES mf_invoices(id) ON DELETE CASCADE,
  FOREIGN KEY (created_by) REFERENCES mf_members(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Réglages de l'entreprise (une seule ligne, id=1) : cachet, signature,
-- moyens de paiement et mention de pied de page réutilisés sur tous les documents.
CREATE TABLE IF NOT EXISTS mf_company_settings (
  id TINYINT UNSIGNED PRIMARY KEY DEFAULT 1,
  stamp_path VARCHAR(255) NULL,
  signature_path VARCHAR(255) NULL,
  signature_name VARCHAR(120) NULL,
  payment_instructions TEXT NULL,
  footer_mentions TEXT NULL,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO mf_company_settings (id, footer_mentions) VALUES (1, 'Merci pour votre confiance !')
  ON DUPLICATE KEY UPDATE id = id;

-- Compteurs de numérotation (un par type de document, par année)
CREATE TABLE IF NOT EXISTS mf_document_counters (
  doc_type VARCHAR(20) NOT NULL,
  year SMALLINT UNSIGNED NOT NULL,
  last_number INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (doc_type, year)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===================== Projets =====================

CREATE TABLE IF NOT EXISTS mf_projects (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(190) NOT NULL,
  client_id INT UNSIGNED NOT NULL,
  project_type VARCHAR(60) NULL,
  status ENUM('a_faire', 'en_cours', 'termine', 'annule') NOT NULL DEFAULT 'a_faire',
  currency VARCHAR(10) NOT NULL DEFAULT 'FCFA',
  initial_amount DECIMAL(14,2) NOT NULL DEFAULT 0,
  discount_type ENUM('none', 'percent', 'fixed') NOT NULL DEFAULT 'none',
  discount_value DECIMAL(14,2) NOT NULL DEFAULT 0,
  final_amount DECIMAL(14,2) NOT NULL DEFAULT 0,
  notes TEXT NULL,
  share_code VARCHAR(20) NOT NULL UNIQUE,
  created_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (client_id) REFERENCES mf_clients(id) ON DELETE RESTRICT,
  FOREIGN KEY (created_by) REFERENCES mf_members(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS mf_project_steps (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  project_id INT UNSIGNED NOT NULL,
  position SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  title VARCHAR(190) NOT NULL,
  description VARCHAR(255) NULL,
  done TINYINT(1) NOT NULL DEFAULT 0,
  FOREIGN KEY (project_id) REFERENCES mf_projects(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===================== Formulaires =====================

CREATE TABLE IF NOT EXISTS mf_forms (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(190) NOT NULL,
  description TEXT NULL,
  share_code VARCHAR(20) NOT NULL UNIQUE,
  created_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (created_by) REFERENCES mf_members(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS mf_form_questions (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  form_id INT UNSIGNED NOT NULL,
  position SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  question_text VARCHAR(255) NOT NULL,
  type ENUM('texte_court', 'texte_long', 'choix_unique', 'choix_multiple', 'oui_non', 'nombre', 'date') NOT NULL DEFAULT 'texte_court',
  options TEXT NULL COMMENT 'Options séparées par des retours à la ligne, pour choix_unique/choix_multiple',
  required TINYINT(1) NOT NULL DEFAULT 1,
  show_if_question_id INT UNSIGNED NULL COMMENT 'Question conditionnelle : affichée seulement si la question référencée a la valeur show_if_value',
  show_if_value VARCHAR(190) NULL,
  FOREIGN KEY (form_id) REFERENCES mf_forms(id) ON DELETE CASCADE,
  FOREIGN KEY (show_if_question_id) REFERENCES mf_form_questions(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS mf_form_responses (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  form_id INT UNSIGNED NOT NULL,
  respondent_name VARCHAR(190) NULL,
  respondent_email VARCHAR(190) NULL,
  submitted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (form_id) REFERENCES mf_forms(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS mf_form_response_answers (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  response_id INT UNSIGNED NOT NULL,
  question_id INT UNSIGNED NOT NULL,
  answer_text TEXT NULL,
  FOREIGN KEY (response_id) REFERENCES mf_form_responses(id) ON DELETE CASCADE,
  FOREIGN KEY (question_id) REFERENCES mf_form_questions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===================== Planning =====================

CREATE TABLE IF NOT EXISTS mf_events (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(190) NOT NULL,
  type ENUM('tache', 'rendez_vous', 'projet', 'livraison') NOT NULL DEFAULT 'tache',
  event_date DATE NOT NULL,
  event_time TIME NULL,
  duration_minutes SMALLINT UNSIGNED NULL,
  client_id INT UNSIGNED NULL,
  project_id INT UNSIGNED NULL,
  notes TEXT NULL,
  created_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_mf_events_date (event_date),
  FOREIGN KEY (client_id) REFERENCES mf_clients(id) ON DELETE SET NULL,
  FOREIGN KEY (project_id) REFERENCES mf_projects(id) ON DELETE SET NULL,
  FOREIGN KEY (created_by) REFERENCES mf_members(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
