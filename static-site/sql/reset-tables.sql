-- À utiliser une seule fois si des tables de ce module (devis/factures/
-- projets/formulaires) existent déjà dans une version incomplète ou
-- incohérente (colonnes manquantes, erreur de clé étrangère...), et
-- qu'elles ne contiennent encore aucune donnée à garder.
--
-- Supprime uniquement les 15 tables créées par schema.sql, sans toucher
-- à aucune autre table de la base. Exécute ce fichier dans l'onglet SQL
-- de phpMyAdmin, PUIS réimporte sql/schema.sql pour tout recréer proprement.

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS
  form_response_answers,
  form_responses,
  form_questions,
  forms,
  project_steps,
  projects,
  invoice_payments,
  invoice_items,
  invoices,
  quote_items,
  quotes,
  document_counters,
  company_settings,
  clients,
  members;

SET FOREIGN_KEY_CHECKS = 1;
