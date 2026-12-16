-- database/migrasi-deskripsi-bilik.sql
-- Menambahkan kolom deskripsi pada tabel bilik dan mengisi nilai default

ALTER TABLE bilik ADD COLUMN IF NOT EXISTS deskripsi TEXT NULL;

UPDATE bilik
SET deskripsi = 'Bilik privat ber-AC dengan sofa gaming ergonomis empuk, pencahayaan ambient room LED yang bisa disesuaikan, dan audio jernih. Cocok untuk main santai maupun mabar kompetitif tanpa gangguan.'
WHERE deskripsi IS NULL OR TRIM(deskripsi) = '';
