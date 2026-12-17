-- À utiliser une seule fois si des tables de ce module (devis/factures/
-- projets/formulaires) existent déjà dans une version incomplète ou
-- incohérente (colonnes manquantes, erreur de clé étrangère...), et
-- qu'elles ne contiennent encore aucune donnée à garder.
--
-- Supprime uniquement les 16 tables créées par schema.sql (préfixées
-- "mf_"), sans toucher à aucune autre table de la base. Exécute ce
-- fichier dans l'onglet SQL de phpMyAdmin, PUIS réimporte sql/schema.sql
-- pour tout recréer proprement.

DROP TABLE IF EXISTS mf_events;
DROP TABLE IF EXISTS mf_form_response_answers;
DROP TABLE IF EXISTS mf_form_responses;
DROP TABLE IF EXISTS mf_form_questions;
DROP TABLE IF EXISTS mf_forms;
DROP TABLE IF EXISTS mf_project_steps;
DROP TABLE IF EXISTS mf_projects;
DROP TABLE IF EXISTS mf_invoice_payments;
DROP TABLE IF EXISTS mf_invoice_items;
DROP TABLE IF EXISTS mf_invoices;
DROP TABLE IF EXISTS mf_quote_items;
DROP TABLE IF EXISTS mf_quotes;
DROP TABLE IF EXISTS mf_document_counters;
DROP TABLE IF EXISTS mf_company_settings;
DROP TABLE IF EXISTS mf_clients;
DROP TABLE IF EXISTS mf_members;
