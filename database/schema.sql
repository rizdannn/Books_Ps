-- Neo Rental PS (BOOKPS) - skema PostgreSQL
-- Jalankan sekali di database "bookps" (query editor / psql).

CREATE TABLE bilik (
    id      SERIAL PRIMARY KEY,
    nama    VARCHAR(30) NOT NULL UNIQUE,
    konsol  VARCHAR(3)  NOT NULL CHECK (konsol IN ('ps4', 'ps5')),
    tarif   INTEGER     NOT NULL CHECK (tarif > 0)
);

CREATE TABLE reservasi (
    id          SERIAL PRIMARY KEY,
    kode        VARCHAR(20) NOT NULL UNIQUE,
    bilik_id    INTEGER     NOT NULL REFERENCES bilik(id),
    nama        VARCHAR(60) NOT NULL,
    hp          VARCHAR(15) NOT NULL,
    tanggal     DATE        NOT NULL,
    jam_mulai   SMALLINT    NOT NULL CHECK (jam_mulai   BETWEEN 10 AND 23),
    jam_selesai SMALLINT    NOT NULL CHECK (jam_selesai BETWEEN 11 AND 24),
    durasi      SMALLINT    NOT NULL CHECK (durasi BETWEEN 1 AND 4),
    total       INTEGER     NOT NULL CHECK (total > 0),
    status      VARCHAR(10) NOT NULL DEFAULT 'dipesan' CHECK (status IN ('dipesan', 'selesai', 'batal')),
    dibuat      TIMESTAMP   NOT NULL DEFAULT now(),
    CHECK (jam_selesai > jam_mulai)
);

CREATE INDEX idx_reservasi_cek ON reservasi (bilik_id, tanggal);

INSERT INTO bilik (nama, konsol, tarif) VALUES
    ('Bilik 01', 'ps4', 10000),
    ('Bilik 02', 'ps4', 10000),
    ('Bilik 03', 'ps5', 15000),
    ('Bilik 04', 'ps5', 15000),
    ('Bilik 05', 'ps4', 10000),
    ('Bilik 06', 'ps5', 15000);