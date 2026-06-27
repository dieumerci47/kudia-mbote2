-- ============================================================
--  Corrige les mots de passe du seed (placeholders non valides).
--  Apres import : tous les comptes ont le mot de passe « password ».
--  Import : phpMyAdmin > kudia_mbote > Importer, ou :
--    mysql -u root kudia_mbote < db/fix_passwords.sql
-- ============================================================
USE kudia_mbote;
UPDATE utilisateurs SET mot_de_passe = '$2y$10$AmO3sJYwbPO4n8C/T5S4PuL1BQaIYdi6gLukwqgF.y3sWyDuUvj0i';
