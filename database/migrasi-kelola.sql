-- Jalankan sekali di database "bookps" (fitur Kelola: tambah waktu bisa lebih dari 4 jam)
ALTER TABLE reservasi DROP CONSTRAINT IF EXISTS reservasi_durasi_check;
ALTER TABLE reservasi ADD CONSTRAINT reservasi_durasi_check CHECK (durasi BETWEEN 1 AND 14);