ALTER TABLE reservasi DROP CONSTRAINT IF EXISTS reservasi_durasi_check;
ALTER TABLE reservasi ADD CONSTRAINT reservasi_durasi_check CHECK (durasi BETWEEN 1 AND 14);