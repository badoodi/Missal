-- À utiliser une seule fois si des tables de ce module (devis/factures/
-- projets/formulaires) existent déjà dans une version incomplète ou
-- incohérente (colonnes manquantes, erreur de clé étrangère...), et
-- qu'elles ne contiennent encore aucune donnée à garder.
--
-- Supprime uniquement les 15 tables créées par schema.sql, sans toucher
-- à aucune autre table de la base. Exécute ce fichier dans l'onglet SQL
-- de phpMyAdmin, PUIS réimporte sql/schema.sql pour tout recréer proprement.

DROP TABLE IF EXISTS form_response_answers;
DROP TABLE IF EXISTS form_responses;
DROP TABLE IF EXISTS form_questions;
DROP TABLE IF EXISTS forms;
DROP TABLE IF EXISTS project_steps;
DROP TABLE IF EXISTS projects;
DROP TABLE IF EXISTS invoice_payments;
DROP TABLE IF EXISTS invoice_items;
DROP TABLE IF EXISTS invoices;
DROP TABLE IF EXISTS quote_items;
DROP TABLE IF EXISTS quotes;
DROP TABLE IF EXISTS document_counters;
DROP TABLE IF EXISTS company_settings;
DROP TABLE IF EXISTS clients;
DROP TABLE IF EXISTS members;
